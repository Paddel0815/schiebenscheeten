import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const melderegisterDir = path.join(root, 'Melderegister');
const participantCsvPath = path.join(root, 'dist', 'rottlisten_2025_import_personen.csv');
const installSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'install.mysql.utf8.sql');
const seedSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'seed.rottlisten-2025-vollimport.mysql.utf8.sql');
const updateSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'updates', 'mysql', '0.2.3.sql');
const standaloneSqlPath = path.join(root, 'dist', 'melderegister_geburtsdaten_update_0.2.3.sql');
const safeReportPath = path.join(root, 'dist', 'melderegister_geburtsdaten_sichere_treffer_20260507.csv');
const reviewReportPath = path.join(root, 'dist', 'melderegister_geburtsdaten_pruefen_20260507.csv');
const pfingstdienstag = { year: 2026, month: 5, day: 26 };
const internalNote = 'SDP/260507';

const activeFile = fs.readdirSync(melderegisterDir)
  .filter((name) => name.toLowerCase().endsWith('.csv'))
  .map((name) => path.join(melderegisterDir, name))
  .find((file) => !fs.readFileSync(file, 'utf8').includes('"Archiv";"Archiv-Daten in Auswertung einbeziehen"'));

if (!activeFile) {
  throw new Error('Keine aktive Melderegister-CSV im Melderegister-Ordner gefunden.');
}

function parseCsv(text, delimiter = ';') {
  const rows = [];
  let row = [];
  let field = '';
  let quoted = false;

  for (let i = 0; i < text.length; i++) {
    const char = text[i];
    const next = text[i + 1];

    if (quoted) {
      if (char === '"' && next === '"') {
        field += '"';
        i++;
      } else if (char === '"') {
        quoted = false;
      } else {
        field += char;
      }
      continue;
    }

    if (char === '"') {
      quoted = true;
    } else if (char === delimiter) {
      row.push(field);
      field = '';
    } else if (char === '\n') {
      row.push(field);
      rows.push(row);
      row = [];
      field = '';
    } else if (char !== '\r') {
      field += char;
    }
  }

  if (field !== '' || row.length > 0) {
    row.push(field);
    rows.push(row);
  }

  return rows;
}

function rowsToObjects(rows) {
  const headerIndex = rows.findIndex((row) => row.includes('Anrede') && row.includes('Familienname'));

  if (headerIndex < 0) {
    throw new Error('Keine Melderegister-Kopfzeile gefunden.');
  }

  const headers = rows[headerIndex].map((value) => value.replace(/\u00a0/g, ' ').trim());

  return rows.slice(headerIndex + 1)
    .filter((row) => row.some((value) => String(value).trim() !== ''))
    .map((row) => Object.fromEntries(headers.map((header, index) => [header, row[index] ?? ''])));
}

function parseParticipantsCsv(file) {
  const rows = parseCsv(fs.readFileSync(file, 'utf8'), ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());

  return rows.slice(1)
    .filter((row) => row.some((value) => String(value).trim() !== ''))
    .map((row) => Object.fromEntries(headers.map((header, index) => [header, row[index] ?? ''])));
}

function normalize(value) {
  return String(value ?? '')
    .trim()
    .toLowerCase()
    .replace(/ä/g, 'ae')
    .replace(/ö/g, 'oe')
    .replace(/ü/g, 'ue')
    .replace(/ß/g, 'ss')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[^a-z0-9]/g, '');
}

function nameTokens(value) {
  return Array.from(new Set(String(value ?? '')
    .split(/[\s-]+/)
    .map(normalize)
    .filter(Boolean)));
}

function birthFromGermanDate(value) {
  const match = String(value ?? '').match(/^(\d{2})\.(\d{2})\.(\d{4})$/);

  if (!match) {
    return null;
  }

  return {
    day: Number(match[1]),
    month: Number(match[2]),
    year: Number(match[3]),
    iso: `${match[3]}-${match[2]}-${match[1]}`,
    german: value,
  };
}

function ageAt(birth, reference) {
  let age = reference.year - birth.year;

  if (birth.month > reference.month || (birth.month === reference.month && birth.day > reference.day)) {
    age--;
  }

  return age;
}

function firstNameMatches(participant, registryRow) {
	const participantFirst = normalize(participant.firstname);
	const registryRufname = normalize(registryRow.Rufname);
	const registryVornamen = normalize(registryRow.Vornamen);
  const registryTokens = new Set([...nameTokens(registryRow.Rufname), ...nameTokens(registryRow.Vornamen)]);
  const participantTokens = nameTokens(participant.firstname);

  return participantFirst !== ''
    && (
      participantFirst === registryRufname
      || participantFirst === registryVornamen
      || registryTokens.has(participantFirst)
		|| (participantTokens.length > 0 && participantTokens.every((token) => registryTokens.has(token)))
	);
}

function strictFirstNameMatches(participant, registryRow) {
	const participantFirst = normalize(participant.firstname);
	const registryRufname = normalize(registryRow.Rufname);
	const registryVornamen = normalize(registryRow.Vornamen);

	return participantFirst !== '' && (participantFirst === registryRufname || participantFirst === registryVornamen);
}

function hasLock(row) {
  return row
    && Object.entries(row).some(([key, value]) => key.startsWith('Sperre') && String(value ?? '').trim() !== '');
}

function residenceCity(row) {
  const ort = String(row.Ort ?? '').trim();
  const ortsteil = String(row.Ortsteil ?? '').trim();

  if (normalize(ort) === 'harpstedt') {
    return 'Harpstedt';
  }

  return ortsteil !== '' ? ortsteil : ort;
}

function csvEscape(value) {
  const text = String(value ?? '');

  if (/[;"\r\n]/.test(text)) {
    return `"${text.replace(/"/g, '""')}"`;
  }

  return text;
}

function writeCsv(file, rows, headers) {
  const lines = [headers.join(';')];

  for (const row of rows) {
    lines.push(headers.map((header) => csvEscape(row[header])).join(';'));
  }

  fs.writeFileSync(file, `${lines.join('\n')}\n`, 'utf8');
}

function updateParticipantCsv(file, updates) {
  const text = fs.readFileSync(file, 'utf8');
  const rows = parseCsv(text, ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());
  const keyIndex = headers.indexOf('person_key');
  const birthYearIndex = headers.indexOf('birth_year');
  const cityIndex = headers.indexOf('city');

  if (keyIndex < 0 || birthYearIndex < 0 || cityIndex < 0) {
    throw new Error('person_key/birth_year/city-Spalten fehlen in der Personen-CSV.');
  }

  let changedRows = 0;

  for (const row of rows.slice(1)) {
    const update = updates.get(row[keyIndex]);

    if (!update) {
      continue;
    }

    let rowChanged = false;

    if (row[birthYearIndex] !== String(update.birth_year)) {
      row[birthYearIndex] = String(update.birth_year);
      rowChanged = true;
    }

    if (update.city && row[cityIndex] !== String(update.city)) {
      row[cityIndex] = String(update.city);
      rowChanged = true;
    }

    if (rowChanged) {
      changedRows++;
    }
  }

  fs.writeFileSync(file, `${rows.map((row) => row.map(csvEscape).join(';')).join('\n')}\n`, 'utf8');

  return changedRows;
}

function sqlString(value) {
  return `'${String(value).replace(/'/g, "''")}'`;
}

function appendBirthBlock(file, marker, updates) {
  const sorted = Array.from(updates.values()).sort((a, b) => a.person_key.localeCompare(b.person_key, 'de'));
  const startMarker = `-- ${marker} START`;
  const endMarker = `-- ${marker} ENDE`;
  const values = sorted
    .map((item) => `(${sqlString(item.person_key)}, ${Number(item.birth_year)}, ${item.birth_date ? sqlString(item.birth_date) : 'NULL'}, ${sqlString(item.city)}, ${item.is_u21_birthdate ? 1 : 0})`)
    .join(',\n');
  const block = [
    startMarker,
    'CREATE TEMPORARY TABLE IF NOT EXISTS `#__schiebenscheeten_tmp_birth_registry` (',
    '  `legacy_import_key` varchar(191) NOT NULL,',
    '  `birth_year` smallint unsigned NOT NULL,',
    '  `birth_date` date DEFAULT NULL,',
    '  `city` varchar(120) NOT NULL,',
    '  `is_u21_birthdate` tinyint NOT NULL DEFAULT 0,',
    '  PRIMARY KEY (`legacy_import_key`)',
    ') ENGINE=Memory;',
    'DELETE FROM `#__schiebenscheeten_tmp_birth_registry`;',
    sorted.length > 0
      ? `INSERT INTO \`#__schiebenscheeten_tmp_birth_registry\` (\`legacy_import_key\`, \`birth_year\`, \`birth_date\`, \`city\`, \`is_u21_birthdate\`) VALUES\n${values};`
      : '-- Keine Geburtsdaten-Treffer.',
    'UPDATE `#__schiebenscheeten_participants` AS `p`',
    'INNER JOIN `#__schiebenscheeten_tmp_birth_registry` AS `tmp` ON `tmp`.`legacy_import_key` = `p`.`legacy_import_key`',
    'SET `p`.`birth_year` = `tmp`.`birth_year`,',
    '    `p`.`birth_date` = CASE WHEN `tmp`.`birth_date` IS NOT NULL THEN `tmp`.`birth_date` ELSE `p`.`birth_date` END,',
    '    `p`.`city` = CASE WHEN COALESCE(`p`.`city`, \'\') = \'\' OR `p`.`city` = \'Harpstedt\' OR `p`.`city` = `tmp`.`city` THEN `tmp`.`city` ELSE `p`.`city` END,',
    `    \`p\`.\`notes\` = CASE WHEN \`p\`.\`notes\` LIKE ${sqlString(`%${internalNote}%`)} THEN \`p\`.\`notes\` ELSE TRIM(CONCAT(COALESCE(\`p\`.\`notes\`, ''), CASE WHEN COALESCE(\`p\`.\`notes\`, '') = '' THEN '' ELSE '\\n' END, ${sqlString(internalNote)})) END,`,
    '    `p`.`modified` = CURRENT_TIMESTAMP,',
    '    `p`.`modified_by` = 0',
    'WHERE (`p`.`birth_year` IS NULL OR `p`.`birth_year` = `tmp`.`birth_year`)',
    '  AND (`p`.`birth_year` IS NULL',
    '    OR (`tmp`.`birth_date` IS NOT NULL AND `p`.`birth_date` IS NULL)',
    '    OR ((COALESCE(`p`.`city`, \'\') = \'\' OR `p`.`city` = \'Harpstedt\') AND `p`.`city` <> `tmp`.`city`));',
    'DROP TEMPORARY TABLE IF EXISTS `#__schiebenscheeten_tmp_birth_registry`;',
    endMarker,
    '',
  ].join('\n');
  let sql = fs.readFileSync(file, 'utf8');
  const pattern = new RegExp(`${startMarker.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}[\\s\\S]*?${endMarker.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}\\r?\\n?`);

  if (pattern.test(sql)) {
    sql = sql.replace(pattern, block);
  } else {
    sql = `${sql.replace(/\s+$/, '')}\n\n${block}`;
  }

  fs.writeFileSync(file, sql, 'utf8');
}

function buildUpdateSql(updates) {
  const sorted = Array.from(updates.values()).sort((a, b) => a.person_key.localeCompare(b.person_key, 'de'));
  const values = sorted
    .map((item) => `(${sqlString(item.person_key)}, ${Number(item.birth_year)}, ${item.birth_date ? sqlString(item.birth_date) : 'NULL'}, ${sqlString(item.city)}, ${item.is_u21_birthdate ? 1 : 0})`)
    .join(',\n');
  const lines = [
    '-- 0.2.3: Geburtsjahr-/Geburtsdatum-Abgleich aus aktiver Melderegisterliste vom 07.05.2026.',
    '-- Volles Geburtsdatum wird nur für U21-relevante Harpstedter gespeichert; sonst nur der Jahrgang.',
    '-- Trefferregel: eindeutiger Treffer über Nachname, Vorname/Rufname und vorhandenes oder eindeutig gefundenes Geburtsjahr.',
    'START TRANSACTION;',
    '',
    'CREATE TEMPORARY TABLE IF NOT EXISTS `#__schiebenscheeten_tmp_birth_registry` (',
    '  `legacy_import_key` varchar(191) NOT NULL,',
    '  `birth_year` smallint unsigned NOT NULL,',
    '  `birth_date` date DEFAULT NULL,',
    '  `city` varchar(120) NOT NULL,',
    '  `is_u21_birthdate` tinyint NOT NULL DEFAULT 0,',
    '  PRIMARY KEY (`legacy_import_key`)',
    ') ENGINE=Memory;',
    'DELETE FROM `#__schiebenscheeten_tmp_birth_registry`;',
    sorted.length > 0
      ? `INSERT INTO \`#__schiebenscheeten_tmp_birth_registry\` (\`legacy_import_key\`, \`birth_year\`, \`birth_date\`, \`city\`, \`is_u21_birthdate\`) VALUES\n${values};`
      : '-- Keine sicheren Treffer.',
    '',
    'INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)',
    'SELECT NULL, \'participant\', `p`.`id`, \'update\',',
    '  CONCAT(\'{"id":\', `p`.`id`, \',"birth_date":\', IF(`p`.`birth_date` IS NULL, \'null\', JSON_QUOTE(`p`.`birth_date`)), \',"birth_year":\', IF(`p`.`birth_year` IS NULL, \'null\', `p`.`birth_year`), \',"city":\', JSON_QUOTE(`p`.`city`), \',"notes":\', IF(`p`.`notes` IS NULL, \'null\', JSON_QUOTE(`p`.`notes`)), \',"modified":\', IF(`p`.`modified` IS NULL, \'null\', JSON_QUOTE(`p`.`modified`)), \',"modified_by":\', `p`.`modified_by`, \'}\'),',
    `  CONCAT('{"id":', \`p\`.\`id\`, ',"birth_date":', IF(\`tmp\`.\`birth_date\` IS NOT NULL, JSON_QUOTE(\`tmp\`.\`birth_date\`), IF(\`p\`.\`birth_date\` IS NULL, 'null', JSON_QUOTE(\`p\`.\`birth_date\`))), ',"birth_year":', \`tmp\`.\`birth_year\`, ',"city":', JSON_QUOTE(CASE WHEN COALESCE(\`p\`.\`city\`, '') = '' OR \`p\`.\`city\` = 'Harpstedt' OR \`p\`.\`city\` = \`tmp\`.\`city\` THEN \`tmp\`.\`city\` ELSE \`p\`.\`city\` END), ',"notes":', JSON_QUOTE(CASE WHEN \`p\`.\`notes\` LIKE ${sqlString(`%${internalNote}%`)} THEN \`p\`.\`notes\` ELSE TRIM(CONCAT(COALESCE(\`p\`.\`notes\`, ''), CASE WHEN COALESCE(\`p\`.\`notes\`, '') = '' THEN '' ELSE '\\n' END, ${sqlString(internalNote)})) END), ',"modified":', JSON_QUOTE(CURRENT_TIMESTAMP), ',"modified_by":0}'),`,
    '  CURRENT_TIMESTAMP, 0',
    'FROM `#__schiebenscheeten_participants` AS `p`',
    'INNER JOIN `#__schiebenscheeten_tmp_birth_registry` AS `tmp` ON `tmp`.`legacy_import_key` = `p`.`legacy_import_key`',
    'WHERE (`p`.`birth_year` IS NULL OR `p`.`birth_year` = `tmp`.`birth_year`)',
    '  AND (`p`.`birth_year` IS NULL',
    '    OR (`tmp`.`birth_date` IS NOT NULL AND `p`.`birth_date` IS NULL)',
    '    OR ((COALESCE(`p`.`city`, \'\') = \'\' OR `p`.`city` = \'Harpstedt\') AND `p`.`city` <> `tmp`.`city`));',
    '',
    'UPDATE `#__schiebenscheeten_participants` AS `p`',
    'INNER JOIN `#__schiebenscheeten_tmp_birth_registry` AS `tmp` ON `tmp`.`legacy_import_key` = `p`.`legacy_import_key`',
    'SET `p`.`birth_year` = `tmp`.`birth_year`,',
    '    `p`.`birth_date` = CASE WHEN `tmp`.`birth_date` IS NOT NULL THEN `tmp`.`birth_date` ELSE `p`.`birth_date` END,',
    '    `p`.`city` = CASE WHEN COALESCE(`p`.`city`, \'\') = \'\' OR `p`.`city` = \'Harpstedt\' OR `p`.`city` = `tmp`.`city` THEN `tmp`.`city` ELSE `p`.`city` END,',
    `    \`p\`.\`notes\` = CASE WHEN \`p\`.\`notes\` LIKE ${sqlString(`%${internalNote}%`)} THEN \`p\`.\`notes\` ELSE TRIM(CONCAT(COALESCE(\`p\`.\`notes\`, ''), CASE WHEN COALESCE(\`p\`.\`notes\`, '') = '' THEN '' ELSE '\\n' END, ${sqlString(internalNote)})) END,`,
    '    `p`.`modified` = CURRENT_TIMESTAMP,',
    '    `p`.`modified_by` = 0',
    'WHERE (`p`.`birth_year` IS NULL OR `p`.`birth_year` = `tmp`.`birth_year`)',
    '  AND (`p`.`birth_year` IS NULL',
    '    OR (`tmp`.`birth_date` IS NOT NULL AND `p`.`birth_date` IS NULL)',
    '    OR ((COALESCE(`p`.`city`, \'\') = \'\' OR `p`.`city` = \'Harpstedt\') AND `p`.`city` <> `tmp`.`city`));',
    '',
    'DROP TEMPORARY TABLE IF EXISTS `#__schiebenscheeten_tmp_birth_registry`;',
    '',
    'COMMIT;',
    '',
  ];

  return lines.join('\n');
}

const registryRows = rowsToObjects(parseCsv(fs.readFileSync(activeFile, 'utf8'), ';'))
  .map((row) => {
    const birth = birthFromGermanDate(row.Geburtsdatum);
    const age = birth ? ageAt(birth, pfingstdienstag) : null;

    return {
      ...row,
      birth,
      birthYear: birth ? String(birth.year) : '',
      age,
      normLast: normalize(row.Familienname),
      registryCity: residenceCity(row),
      isFleckenHarpstedt: normalize(row.Ort) === 'harpstedt',
      hasLock: hasLock(row),
    };
  })
  .filter((row) => normalize(row.Geschlecht) === 'm')
  .filter((row) => !String(row.Wohnungsart ?? '').toLowerCase().startsWith('frühere'))
  .filter((row) => row.birth && !row.hasLock);

const byLastYear = new Map();
const byLast = new Map();

for (const row of registryRows) {
  if (!row.normLast || !row.birthYear) {
    continue;
  }

  const keyYear = `${row.normLast}|${row.birthYear}`;
  byLastYear.set(keyYear, [...(byLastYear.get(keyYear) ?? []), row]);
  byLast.set(row.normLast, [...(byLast.get(row.normLast) ?? []), row]);
}

const participants = parseParticipantsCsv(participantCsvPath);
const safe = [];
const review = [];
const updates = new Map();

for (const participant of participants) {
  if (String(participant.deceased ?? '') === '1') {
    continue;
  }

  const normLast = normalize(participant.lastname);
  const participantYear = String(participant.birth_year ?? '').trim();

  if (!normLast) {
    continue;
  }

	const candidates = participantYear
		? (byLastYear.get(`${normLast}|${participantYear}`) ?? [])
		: (byLast.get(normLast) ?? []);
	const strictMatches = candidates.filter((candidate) => strictFirstNameMatches(participant, candidate));
	const fuzzyMatches = candidates.filter((candidate) => firstNameMatches(participant, candidate));
	const yearConflictCandidates = participantYear
		? (byLast.get(normLast) ?? []).filter((candidate) => strictFirstNameMatches(participant, candidate) && candidate.birthYear !== participantYear)
		: [];

	if (strictMatches.length === 1 && yearConflictCandidates.length === 0) {
		const match = strictMatches[0];
		const isU21Birthdate = match.isFleckenHarpstedt && match.age !== null && match.age >= 17 && match.age <= 20;
		const update = {
      person_key: participant.person_key,
      lastname: participant.lastname,
      firstname: participant.firstname,
      old_city: participant.city,
      city: match.registryCity,
      old_birth_year: participant.birth_year,
      birth_year: match.birthYear,
      birth_date: isU21Birthdate ? match.birth.iso : '',
      is_u21_birthdate: isU21Birthdate,
      registry_ort: match.Ort,
      registry_ortsteil: match.Ortsteil,
      age_pfingstdienstag_2026: match.age,
      status: participantYear ? 'jahrgang_bestaetigt' : 'jahrgang_ergaenzt',
			reason: participantYear
				? 'Jahrgang über Melderegister eindeutig bestätigt'
				: 'Jahrgang über eindeutigen Melderegistertreffer ergänzt',
			match_rule: participantYear
				? 'Nachname + vorhandener Jahrgang + exakt Rufname/Vornamen eindeutig'
				: 'Nachname + exakt Rufname/Vornamen eindeutig',
		};

		updates.set(update.person_key, update);
		safe.push(update);
	} else if (strictMatches.length > 1 || fuzzyMatches.length > 0 || yearConflictCandidates.length > 0) {
		const reviewMatches = [...strictMatches, ...fuzzyMatches, ...yearConflictCandidates]
			.filter((item, index, list) => list.findIndex((candidate) => candidate === item) === index);
		review.push({
			status: strictMatches.length > 1 ? 'mehrdeutig' : (yearConflictCandidates.length > 0 ? 'jahrgang_konflikt' : 'zu_unsicher'),
			reason: strictMatches.length > 1
				? 'Mehrere aktive Melderegistertreffer mit exakt passendem Rufnamen/Vornamen möglich'
				: (yearConflictCandidates.length > 0
					? 'Name passt exakt, aber vorhandener Jahrgang weicht vom Melderegister ab'
					: 'Nur unscharfer Namenstreffer; konservativ nicht übernehmen'),
			person_key: participant.person_key,
			lastname: participant.lastname,
			firstname: participant.firstname,
			old_birth_year: participant.birth_year,
			registry_birth_years: reviewMatches.map((item) => item.birthYear).join(' | '),
			registry_rufnamen: reviewMatches.map((item) => item.Rufname).join(' | '),
			registry_orte: reviewMatches.map((item) => item.Ort).join(' | '),
		});
	}
}

writeCsv(safeReportPath, safe, [
  'status',
  'reason',
  'person_key',
  'lastname',
  'firstname',
  'old_city',
  'city',
  'old_birth_year',
	'birth_year',
	'birth_date',
	'is_u21_birthdate',
	'registry_ort',
	'registry_ortsteil',
	'age_pfingstdienstag_2026',
	'match_rule',
]);
writeCsv(reviewReportPath, review, [
  'status',
  'reason',
  'person_key',
  'lastname',
  'firstname',
  'old_birth_year',
  'registry_birth_years',
  'registry_rufnamen',
  'registry_orte',
]);

const csvChanged = updateParticipantCsv(participantCsvPath, updates);
appendBirthBlock(installSqlPath, 'MELDEREGISTER GEBURTSDATEN 2026', updates);
appendBirthBlock(seedSqlPath, 'MELDEREGISTER GEBURTSDATEN 2026', updates);

const updateSql = buildUpdateSql(updates);
fs.writeFileSync(updateSqlPath, updateSql, 'utf8');
fs.writeFileSync(standaloneSqlPath, updateSql, 'utf8');

const summary = {
  activeFile: path.basename(activeFile),
  registryMaleActiveRows: registryRows.length,
  participantRows: participants.length,
  safeMatches: safe.length,
  birthYearAdded: safe.filter((row) => row.status === 'jahrgang_ergaenzt').length,
  birthYearConfirmed: safe.filter((row) => row.status === 'jahrgang_bestaetigt').length,
  u21BirthDates: safe.filter((row) => row.is_u21_birthdate).length,
  cityUpdates: safe.filter((row) => row.old_city !== row.city).length,
  reviewCandidates: review.length,
  participantCsvChangedRows: csvChanged,
  safeReportPath,
  reviewReportPath,
  updateSqlPath,
  standaloneSqlPath,
};

console.log(JSON.stringify(summary, null, 2));
