import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const melderegisterDir = path.join(root, 'Melderegister');
const participantCsvPath = path.join(root, 'dist', 'rottlisten_2025_import_personen.csv');
const installSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'install.mysql.utf8.sql');
const seedSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'seed.rottlisten-2025-vollimport.mysql.utf8.sql');
const updateSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'updates', 'mysql', '0.2.2.sql');
const safeReportPath = path.join(root, 'dist', 'melderegister_verstorbene_sichere_treffer_20260507.csv');
const reviewReportPath = path.join(root, 'dist', 'melderegister_verstorbene_pruefen_20260507.csv');
const standaloneSqlPath = path.join(root, 'dist', 'melderegister_verstorbene_update_0.2.2.sql');

const archiveFile = fs.readdirSync(melderegisterDir)
  .filter((name) => name.toLowerCase().endsWith('.csv'))
  .map((name) => path.join(melderegisterDir, name))
  .find((file) => fs.readFileSync(file, 'utf8').includes('"Archiv";"Archiv-Daten in Auswertung einbeziehen"'));

if (!archiveFile) {
  throw new Error('Keine Archiv-/Verstorbenen-CSV im Melderegister-Ordner gefunden.');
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
  const tokens = String(value ?? '')
    .split(/[\s-]+/)
    .map(normalize)
    .filter(Boolean);

  return Array.from(new Set(tokens));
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

function parseParticipantsCsv(file) {
  const rows = parseCsv(fs.readFileSync(file, 'utf8'), ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());

  return rows.slice(1)
    .filter((row) => row.some((value) => String(value).trim() !== ''))
    .map((row) => Object.fromEntries(headers.map((header, index) => [header, row[index] ?? ''])));
}

function birthYearFromDate(value) {
  const match = String(value ?? '').match(/^(\d{2})\.(\d{2})\.(\d{4})$/);

  return match ? match[3] : '';
}

function firstNameMatches(participant, deceased) {
  const participantFirst = normalize(participant.firstname);
  const rufname = normalize(deceased.Rufname);
  const allNames = normalize(deceased.Vornamen);
  const tokens = new Set([...nameTokens(deceased.Rufname), ...nameTokens(deceased.Vornamen)]);

  return participantFirst !== ''
    && (participantFirst === rufname || participantFirst === allNames || tokens.has(participantFirst));
}

function sqlString(value) {
  return `'${String(value).replace(/'/g, "''")}'`;
}

function regexEscape(value) {
  return String(value).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function updateSeedSql(file, keys) {
  let sql = fs.readFileSync(file, 'utf8');
  let changed = 0;

  for (const key of keys) {
    const pattern = new RegExp(`(,\\s*[01]\\s*,\\s*)([01])(\\s*,\\s*'${regexEscape(key)}'\\s*,)`, 'g');
    let touched = false;
    sql = sql.replace(pattern, (match, before, current, after) => {
      touched = true;
      return `${before}1${after}`;
    });

    if (touched) {
      changed++;
    }
  }

  fs.writeFileSync(file, sql, 'utf8');

  return changed;
}

function updateParticipantCsv(file, keys) {
  const text = fs.readFileSync(file, 'utf8');
  const rows = parseCsv(text, ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());
  const keyIndex = headers.indexOf('person_key');
  const deceasedIndex = headers.indexOf('deceased');

  if (keyIndex < 0 || deceasedIndex < 0) {
    throw new Error('person_key/deceased-Spalten fehlen in der Personen-CSV.');
  }

  let changed = 0;

  for (const row of rows.slice(1)) {
    if (keys.has(row[keyIndex]) && row[deceasedIndex] !== '1') {
      row[deceasedIndex] = '1';
      changed++;
    }
  }

  const output = rows.map((row) => row.map(csvEscape).join(';')).join('\n');
  fs.writeFileSync(file, `${output}\n`, 'utf8');

  return changed;
}

function buildUpdateSql(keys) {
  const keyList = Array.from(keys).sort();
  const chunks = [];

  chunks.push('-- 0.2.2: Verstorbenen-Abgleich aus Melderegister-Archivliste vom 07.05.2026.');
  chunks.push('-- Trefferregel: Nachname + Rufname/Vorname + Geburtsjahr eindeutig.');
  chunks.push('START TRANSACTION;');
  chunks.push('');

  if (keyList.length > 0) {
    chunks.push('INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)');
    chunks.push('SELECT NULL, \'participant\', `p`.`id`, \'update\',');
    chunks.push('  CONCAT(\'{"id":\', `p`.`id`, \',"is_deceased":\', `p`.`is_deceased`, \',"notes":\', IF(`p`.`notes` IS NULL, \'null\', JSON_QUOTE(`p`.`notes`)), \',"modified":\', IF(`p`.`modified` IS NULL, \'null\', JSON_QUOTE(`p`.`modified`)), \',"modified_by":\', `p`.`modified_by`, \'}\'),');
    chunks.push('  CONCAT(\'{"id":\', `p`.`id`, \',"is_deceased":1,"notes":\', JSON_QUOTE(TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, \'Verstorben laut Melderegister-Abgleich 2026-05-07.\'))), \',"modified":\', JSON_QUOTE(CURRENT_TIMESTAMP), \',"modified_by":0}\'),');
    chunks.push('  CURRENT_TIMESTAMP, 0');
    chunks.push('FROM `#__schiebenscheeten_participants` AS `p`');
    chunks.push(`WHERE \`p\`.\`legacy_import_key\` IN (${keyList.map(sqlString).join(', ')})`);
    chunks.push('  AND `p`.`is_deceased` = 0;');
    chunks.push('');
    chunks.push('UPDATE `#__schiebenscheeten_participants`');
    chunks.push('SET `is_deceased` = 1,');
    chunks.push('    `notes` = TRIM(CONCAT(COALESCE(`notes`, \'\'), CASE WHEN COALESCE(`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, \'Verstorben laut Melderegister-Abgleich 2026-05-07.\')),');
    chunks.push('    `modified` = CURRENT_TIMESTAMP,');
    chunks.push('    `modified_by` = 0');
    chunks.push(`WHERE \`legacy_import_key\` IN (${keyList.map(sqlString).join(', ')})`);
    chunks.push('  AND `is_deceased` = 0;');
  } else {
    chunks.push('-- Keine neuen sicheren Treffer.');
  }

  chunks.push('');
  chunks.push('COMMIT;');
  chunks.push('');

  return chunks.join('\n');
}

const deceasedRows = rowsToObjects(parseCsv(fs.readFileSync(archiveFile, 'utf8'), ';'))
  .filter((row) => normalize(row.Geschlecht) === 'm')
  .map((row) => ({
    ...row,
    normLast: normalize(row.Familienname),
    birthYear: birthYearFromDate(row.Geburtsdatum),
  }));

const deceasedByLastYear = new Map();

for (const row of deceasedRows) {
  if (!row.normLast || !row.birthYear) {
    continue;
  }

  const key = `${row.normLast}|${row.birthYear}`;
  deceasedByLastYear.set(key, [...(deceasedByLastYear.get(key) ?? []), row]);
}

const participants = parseParticipantsCsv(participantCsvPath);
const safe = [];
const review = [];

for (const participant of participants) {
  const normLast = normalize(participant.lastname);
  const birthYear = String(participant.birth_year ?? '').trim();

  if (!normLast || !birthYear) {
    continue;
  }

  const candidates = deceasedByLastYear.get(`${normLast}|${birthYear}`) ?? [];

  if (!candidates.length) {
    continue;
  }

  const firstMatches = candidates.filter((candidate) => firstNameMatches(participant, candidate));

  const base = {
    person_key: participant.person_key,
    lastname: participant.lastname,
    firstname: participant.firstname,
    birth_year: participant.birth_year,
    current_rott_id: participant.current_rott_id,
    existing_deceased: participant.deceased,
    archive_hits_same_last_birth_year: candidates.length,
    matched_archive_rufname: firstMatches.map((item) => item.Rufname).join(' | '),
    matched_archive_birth_date: firstMatches.map((item) => item.Geburtsdatum).join(' | '),
  };

  if (firstMatches.length === 1) {
    safe.push({
      ...base,
      status: participant.deceased === '1' ? 'bereits_verstorben' : 'neu_markieren',
      reason: 'Nachname, Vorname/Rufname und Geburtsjahr eindeutig',
    });
  } else {
    review.push({
      ...base,
      status: firstMatches.length > 1 ? 'mehrdeutig' : 'namenspruefung',
      reason: firstMatches.length > 1
        ? 'Mehrere Archivtreffer mit passendem Vornamen/Rufnamen'
        : 'Nachname und Geburtsjahr passen, Vorname/Rufname nicht eindeutig',
      archive_rufnamen: candidates.map((item) => item.Rufname).join(' | '),
      archive_vornamen: candidates.map((item) => item.Vornamen).join(' | '),
      archive_birth_dates: candidates.map((item) => item.Geburtsdatum).join(' | '),
    });
  }
}

const safeHeaders = [
  'status',
  'reason',
  'person_key',
  'lastname',
  'firstname',
  'birth_year',
  'current_rott_id',
  'existing_deceased',
  'archive_hits_same_last_birth_year',
  'matched_archive_rufname',
  'matched_archive_birth_date',
];
const reviewHeaders = [
  'status',
  'reason',
  'person_key',
  'lastname',
  'firstname',
  'birth_year',
  'current_rott_id',
  'existing_deceased',
  'archive_hits_same_last_birth_year',
  'archive_rufnamen',
  'archive_vornamen',
  'archive_birth_dates',
];

writeCsv(safeReportPath, safe, safeHeaders);
writeCsv(reviewReportPath, review, reviewHeaders);

const newKeys = new Set(safe.filter((item) => item.status === 'neu_markieren').map((item) => item.person_key));
const safeKeys = new Set(safe.map((item) => item.person_key));
const csvChanged = updateParticipantCsv(participantCsvPath, safeKeys);
const seedChanged = updateSeedSql(seedSqlPath, safeKeys);
const installChanged = updateSeedSql(installSqlPath, safeKeys);
const updateSql = buildUpdateSql(newKeys);

fs.writeFileSync(updateSqlPath, updateSql, 'utf8');
fs.writeFileSync(standaloneSqlPath, updateSql, 'utf8');

const summary = {
  archiveFile: path.basename(archiveFile),
  archiveMaleRows: deceasedRows.length,
  participantRows: participants.length,
  safeMatches: safe.length,
  alreadyDeceased: safe.filter((item) => item.status === 'bereits_verstorben').length,
  newToMark: newKeys.size,
  reviewCandidates: review.length,
  participantCsvChangedRows: csvChanged,
  seedSqlChangedRows: seedChanged,
  installSqlChangedRows: installChanged,
  safeReportPath,
  reviewReportPath,
  updateSqlPath,
  standaloneSqlPath,
};

console.log(JSON.stringify(summary, null, 2));
