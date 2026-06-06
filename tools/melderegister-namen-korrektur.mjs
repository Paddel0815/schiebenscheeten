import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const melderegisterDir = path.join(root, 'Melderegister');
const participantCsvPath = path.join(root, 'dist', 'rottlisten_2025_import_personen.csv');
const installSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'install.mysql.utf8.sql');
const seedSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'seed.rottlisten-2025-vollimport.mysql.utf8.sql');
const distFullImportSqlPath = path.join(root, 'dist', 'rottlisten_2025_vollimport.mysql.utf8.sql');
const updateSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'updates', 'mysql', '0.2.6.sql');
const standaloneSqlPath = path.join(root, 'dist', 'melderegister_namen_update_0.2.6.sql');
const approvedCsvPath = path.join(root, 'dist', 'melderegister_namen_korrektur_20260507.csv');
const reviewCsvPath = path.join(root, 'dist', 'melderegister_namen_pruefen_20260507.csv');
const noteBase = 'NPK/260507';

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

function objectsFromCsv(file) {
  const rows = parseCsv(fs.readFileSync(file, 'utf8'), ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());

  return rows.slice(1)
    .filter((row) => row.some((value) => String(value).trim() !== ''))
    .map((row) => Object.fromEntries(headers.map((header, index) => [header, row[index] ?? ''])));
}

function rowsToRegistryObjects(rows) {
  const headerIndex = rows.findIndex((row) => row.includes('Anrede') && row.includes('Familienname'));

  if (headerIndex < 0) {
    throw new Error('Keine Melderegister-Kopfzeile gefunden.');
  }

  const headers = rows[headerIndex].map((value) => value.replace(/\u00a0/g, ' ').trim());

  return rows.slice(headerIndex + 1)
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
    year: Number(match[3]),
    iso: `${match[3]}-${match[2]}-${match[1]}`,
    german: value,
  };
}

function hasLock(row) {
  return row
    && Object.entries(row).some(([key, value]) => key.startsWith('Sperre') && String(value ?? '').trim() !== '');
}

function levenshtein(a, b) {
  const left = String(a);
  const right = String(b);
  const dp = Array.from({ length: left.length + 1 }, () => Array(right.length + 1).fill(0));

  for (let i = 0; i <= left.length; i++) {
    dp[i][0] = i;
  }

  for (let j = 0; j <= right.length; j++) {
    dp[0][j] = j;
  }

  for (let i = 1; i <= left.length; i++) {
    for (let j = 1; j <= right.length; j++) {
      const cost = left[i - 1] === right[j - 1] ? 0 : 1;
      dp[i][j] = Math.min(dp[i - 1][j] + 1, dp[i][j - 1] + 1, dp[i - 1][j - 1] + cost);
    }
  }

  return dp[left.length][right.length];
}

function firstNameIsIdentityMatch(participantFirst, registryRow) {
  const dbFirst = normalize(participantFirst);
  const registryRufname = normalize(registryRow.Rufname);
  const registryVornamen = normalize(registryRow.Vornamen);
  const registryTokens = new Set([...nameTokens(registryRow.Rufname), ...nameTokens(registryRow.Vornamen)]);
  const dbTokens = nameTokens(participantFirst);

  return dbFirst !== ''
    && (
      dbFirst === registryRufname
      || dbFirst === registryVornamen
      || registryTokens.has(dbFirst)
      || (dbTokens.length > 0 && dbTokens.every((token) => registryTokens.has(token)))
    );
}

function shouldCorrectLastName(dbLast, registryLast) {
  const dbNorm = normalize(dbLast);
  const registryNorm = normalize(registryLast);

  if (!dbNorm || !registryNorm || dbLast === registryLast) {
    return false;
  }

  if (dbNorm === registryNorm) {
    return true;
  }

  const distance = levenshtein(dbNorm, registryNorm);

  return distance === 1 && Math.min(dbNorm.length, registryNorm.length) >= 5;
}

function shouldCorrectFirstName(dbFirst, registryRow) {
  const registryRufname = String(registryRow.Rufname ?? '').trim();
  const dbNorm = normalize(dbFirst);
  const registryNorm = normalize(registryRufname);

  if (!dbNorm || !registryNorm || dbFirst === registryRufname) {
    return false;
  }

  if (registryRufname.includes('-') || String(registryRow.Vornamen ?? '').trim().includes('-')) {
    return false;
  }

  if (/\s/.test(registryRufname) || /\s/.test(String(registryRow.Vornamen ?? '').trim())) {
    return false;
  }

  if (dbNorm === registryNorm) {
    return true;
  }

  const distance = levenshtein(dbNorm, registryNorm);

  return distance === 1 && Math.min(dbNorm.length, registryNorm.length) >= 5;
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

function sqlString(value) {
  return `'${String(value).replace(/'/g, "''")}'`;
}

function regexEscape(value) {
  return String(value).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function updateParticipantCsv(file, corrections) {
  const rows = parseCsv(fs.readFileSync(file, 'utf8'), ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());
  const keyIndex = headers.indexOf('person_key');
  const lastnameIndex = headers.indexOf('lastname');
  const firstnameIndex = headers.indexOf('firstname');

  if (keyIndex < 0 || lastnameIndex < 0 || firstnameIndex < 0) {
    throw new Error('person_key/lastname/firstname-Spalten fehlen in der Personen-CSV.');
  }

  let changed = 0;

  for (const row of rows.slice(1)) {
    const correction = corrections.get(row[keyIndex]);

    if (!correction) {
      continue;
    }

    let rowChanged = false;

    if (correction.new_lastname && row[lastnameIndex] !== correction.new_lastname) {
      row[lastnameIndex] = correction.new_lastname;
      rowChanged = true;
    }

    if (correction.new_firstname && row[firstnameIndex] !== correction.new_firstname) {
      row[firstnameIndex] = correction.new_firstname;
      rowChanged = true;
    }

    if (rowChanged) {
      changed++;
    }
  }

  fs.writeFileSync(file, `${rows.map((row) => row.map(csvEscape).join(';')).join('\n')}\n`, 'utf8');

  return changed;
}

function tempTableSql(corrections) {
  const sorted = Array.from(corrections.values()).sort((a, b) => a.person_key.localeCompare(b.person_key, 'de'));
  const values = sorted
    .map((row) => `(${sqlString(row.person_key)}, ${sqlString(row.old_lastname)}, ${sqlString(row.new_lastname)}, ${sqlString(row.old_firstname)}, ${sqlString(row.new_firstname)}, ${sqlString(row.note)})`)
    .join(',\n');

  return [
    'CREATE TEMPORARY TABLE IF NOT EXISTS `#__schiebenscheeten_tmp_name_registry` (',
    '  `legacy_import_key` varchar(191) NOT NULL,',
    '  `old_lastname` varchar(120) NOT NULL,',
    '  `new_lastname` varchar(120) NOT NULL,',
    '  `old_firstname` varchar(120) NOT NULL,',
    '  `new_firstname` varchar(120) NOT NULL,',
    '  `note_code` varchar(80) NOT NULL,',
    '  PRIMARY KEY (`legacy_import_key`)',
    ') ENGINE=Memory;',
    'DELETE FROM `#__schiebenscheeten_tmp_name_registry`;',
    `INSERT INTO \`#__schiebenscheeten_tmp_name_registry\` (\`legacy_import_key\`, \`old_lastname\`, \`new_lastname\`, \`old_firstname\`, \`new_firstname\`, \`note_code\`) VALUES\n${values};`,
  ].join('\n');
}

function updateSetSql() {
  return [
    'SET `p`.`lastname` = CASE WHEN `p`.`lastname` = `tmp`.`old_lastname` THEN `tmp`.`new_lastname` ELSE `p`.`lastname` END,',
    '    `p`.`firstname` = CASE WHEN `p`.`firstname` = `tmp`.`old_firstname` THEN `tmp`.`new_firstname` ELSE `p`.`firstname` END,',
    '    `p`.`notes` = CASE WHEN `p`.`notes` LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\') THEN `p`.`notes` ELSE TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`)) END,',
    '    `p`.`modified` = CURRENT_TIMESTAMP,',
    '    `p`.`modified_by` = 0',
  ].join('\n');
}

function whereSql() {
  return [
    'WHERE (`p`.`lastname` = `tmp`.`old_lastname` AND `tmp`.`new_lastname` <> `tmp`.`old_lastname`)',
    '   OR (`p`.`firstname` = `tmp`.`old_firstname` AND `tmp`.`new_firstname` <> `tmp`.`old_firstname`)',
    '   OR (`p`.`notes` IS NULL OR `p`.`notes` NOT LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\'))',
  ].join('\n');
}

function buildBlock(corrections, withAudit) {
  const lines = [
    tempTableSql(corrections),
    '',
  ];

  if (withAudit) {
    lines.push(
      'INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)',
      'SELECT NULL, \'participant\', `p`.`id`, \'update\',',
      '  CONCAT(\'{"id":\', `p`.`id`, \',"lastname":\', JSON_QUOTE(`p`.`lastname`), \',"firstname":\', JSON_QUOTE(`p`.`firstname`), \',"notes":\', IF(`p`.`notes` IS NULL, \'null\', JSON_QUOTE(`p`.`notes`)), \'}\'),',
      '  CONCAT(\'{"id":\', `p`.`id`, \',"lastname":\', JSON_QUOTE(CASE WHEN `p`.`lastname` = `tmp`.`old_lastname` THEN `tmp`.`new_lastname` ELSE `p`.`lastname` END), \',"firstname":\', JSON_QUOTE(CASE WHEN `p`.`firstname` = `tmp`.`old_firstname` THEN `tmp`.`new_firstname` ELSE `p`.`firstname` END), \',"notes":\', JSON_QUOTE(TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`))), \'}\'),',
      '  CURRENT_TIMESTAMP, 0',
      'FROM `#__schiebenscheeten_participants` AS `p`',
      'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
      'INNER JOIN `#__schiebenscheeten_tmp_name_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
      whereSql() + ';',
      '',
    );
  }

  lines.push(
    'UPDATE `#__schiebenscheeten_participants` AS `p`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_name_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    updateSetSql(),
    whereSql() + ';',
    '',
    'DROP TEMPORARY TABLE IF EXISTS `#__schiebenscheeten_tmp_name_registry`;',
  );

  return lines.join('\n');
}

function buildUpdateSql(corrections) {
  return [
    '-- 0.2.6: Sichere Namenskorrekturen gegen aktive Melderegisterliste vom 07.05.2026.',
    '-- Bindestrich- und Mehrfachvornamen werden nicht automatisch uebernommen; korrigiert werden nur sichere Schreibfehler.',
    'START TRANSACTION;',
    '',
    buildBlock(corrections, true),
    '',
    'COMMIT;',
    '',
  ].join('\n');
}

function appendInstallBlock(file, marker, corrections) {
  const startMarker = `-- ${marker} START`;
  const endMarker = `-- ${marker} ENDE`;
  const block = [
    startMarker,
    buildBlock(corrections, false),
    endMarker,
    '',
  ].join('\n');
  let sql = fs.readFileSync(file, 'utf8');
  const pattern = new RegExp(`${regexEscape(startMarker)}[\\s\\S]*?${regexEscape(endMarker)}\\r?\\n?`);

  sql = pattern.test(sql) ? sql.replace(pattern, block) : `${sql.replace(/\s+$/, '')}\n\n${block}`;
  fs.writeFileSync(file, sql, 'utf8');
}

const registryRows = rowsToRegistryObjects(parseCsv(fs.readFileSync(activeFile, 'utf8'), ';'))
  .map((row) => {
    const birth = birthFromGermanDate(row.Geburtsdatum);

    return {
      ...row,
      birth,
      birthYear: birth ? String(birth.year) : '',
      normLast: normalize(row.Familienname),
      hasLock: hasLock(row),
    };
  })
  .filter((row) => normalize(row.Geschlecht) === 'm')
  .filter((row) => !String(row.Wohnungsart ?? '').toLowerCase().startsWith('frühere'))
  .filter((row) => row.birth && !row.hasLock);

const participants = objectsFromCsv(participantCsvPath)
  .filter((row) => String(row.deceased ?? '') !== '1')
  .map((row) => ({
    ...row,
    normLast: normalize(row.lastname),
    birthYear: String(row.birth_year ?? '').trim(),
  }));

const corrections = new Map();
const review = [];

for (const participant of participants) {
  if (!participant.birthYear) {
    continue;
  }

  const candidates = registryRows.filter((row) =>
    row.birthYear === participant.birthYear
    && firstNameIsIdentityMatch(participant.firstname, row)
    && (
      normalize(participant.lastname) === row.normLast
      || levenshtein(normalize(participant.lastname), row.normLast) === 1
    ));

  const uniqueByPerson = candidates.length === 1 ? candidates[0] : null;

  if (!uniqueByPerson) {
    if (candidates.length > 1) {
      review.push({
        status: 'mehrdeutig',
        person_key: participant.person_key,
        lastname: participant.lastname,
        firstname: participant.firstname,
        birth_year: participant.birthYear,
        registry_names: candidates.map((row) => `${row.Familienname}, ${row.Rufname}`).join(' | '),
      });
    }

    continue;
  }

  const match = uniqueByPerson;
  const correctLast = shouldCorrectLastName(participant.lastname, match.Familienname);
  const correctFirst = shouldCorrectFirstName(participant.firstname, match);

  if (!correctLast && !correctFirst) {
    continue;
  }

  const newLast = correctLast ? String(match.Familienname).trim() : participant.lastname;
  const newFirst = correctFirst ? String(match.Rufname).trim() : participant.firstname;
  const parts = [];

  if (correctLast) {
    parts.push('NN');
  }

  if (correctFirst) {
    parts.push('VN');
  }

  corrections.set(participant.person_key, {
    status: 'uebernehmen',
    person_key: participant.person_key,
    old_lastname: participant.lastname,
    new_lastname: newLast,
    old_firstname: participant.firstname,
    new_firstname: newFirst,
    birth_year: participant.birthYear,
    registry_lastname: match.Familienname,
    registry_rufname: match.Rufname,
    registry_vornamen: match.Vornamen,
    reason: correctLast && correctFirst ? 'Nachname und Vorname eindeutig korrigierbar' : (correctLast ? 'Nachname eindeutig korrigierbar' : 'Vorname eindeutig korrigierbar'),
    note: `${noteBase} ${parts.join('+')}`,
  });
}

const changedCsvRows = updateParticipantCsv(participantCsvPath, corrections);
const updateSql = buildUpdateSql(corrections);

fs.writeFileSync(updateSqlPath, updateSql, 'utf8');
fs.writeFileSync(standaloneSqlPath, updateSql, 'utf8');
appendInstallBlock(installSqlPath, 'NAMENSKORREKTUR 2026', corrections);
appendInstallBlock(seedSqlPath, 'NAMENSKORREKTUR 2026', corrections);
appendInstallBlock(distFullImportSqlPath, 'NAMENSKORREKTUR 2026', corrections);

writeCsv(approvedCsvPath, Array.from(corrections.values()).sort((a, b) =>
  a.new_lastname.localeCompare(b.new_lastname, 'de') || a.new_firstname.localeCompare(b.new_firstname, 'de')
), [
  'status',
  'person_key',
  'old_lastname',
  'new_lastname',
  'old_firstname',
  'new_firstname',
  'birth_year',
  'registry_lastname',
  'registry_rufname',
  'registry_vornamen',
  'reason',
  'note',
]);

writeCsv(reviewCsvPath, review, [
  'status',
  'person_key',
  'lastname',
  'firstname',
  'birth_year',
  'registry_names',
]);

const summary = {
  activeFile: path.basename(activeFile),
  participantRows: participants.length,
  registryRows: registryRows.length,
  corrections: corrections.size,
  lastnameCorrections: Array.from(corrections.values()).filter((row) => row.old_lastname !== row.new_lastname).length,
  firstnameCorrections: Array.from(corrections.values()).filter((row) => row.old_firstname !== row.new_firstname).length,
  reviewRows: review.length,
  changedCsvRows,
  approvedCsvPath,
  reviewCsvPath,
  updateSqlPath,
  standaloneSqlPath,
};

console.log(JSON.stringify(summary, null, 2));
