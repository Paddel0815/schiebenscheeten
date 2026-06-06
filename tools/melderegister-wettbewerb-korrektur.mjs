import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const inputPath = path.join(root, 'dist', 'melderegister_wettbewerb_pruefung_20260507.csv');
const participantCsvPath = path.join(root, 'dist', 'rottlisten_2025_import_personen.csv');
const installSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'install.mysql.utf8.sql');
const seedSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'seed.rottlisten-2025-vollimport.mysql.utf8.sql');
const distFullImportSqlPath = path.join(root, 'dist', 'rottlisten_2025_vollimport.mysql.utf8.sql');
const updateSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'updates', 'mysql', '0.2.4.sql');
const standaloneSqlPath = path.join(root, 'dist', 'melderegister_wettbewerb_update_0.2.4.sql');
const appliedCsvPath = path.join(root, 'dist', 'melderegister_wettbewerb_korrektur_20260507.csv');
const noteBase = 'WPK/260507';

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

function csvEscape(value) {
  const text = String(value ?? '');

  if (/[;"\r\n]/.test(text)) {
    return `"${text.replace(/"/g, '""')}"`;
  }

  return text;
}

function objectsFromCsv(file) {
  const rows = parseCsv(fs.readFileSync(file, 'utf8'), ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());

  return rows.slice(1)
    .filter((row) => row.some((value) => String(value).trim() !== ''))
    .map((row) => Object.fromEntries(headers.map((header, index) => [header, row[index] ?? ''])));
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
  const competitionIndex = headers.indexOf('competition_code');

  if (keyIndex < 0 || competitionIndex < 0) {
    throw new Error('person_key/competition_code-Spalten fehlen in der Personen-CSV.');
  }

  let changed = 0;

  for (const row of rows.slice(1)) {
    const correction = corrections.get(row[keyIndex]);

    if (correction && row[competitionIndex] === correction.old_competition) {
      row[competitionIndex] = correction.new_competition;
      changed++;
    }
  }

  fs.writeFileSync(file, `${rows.map((row) => row.map(csvEscape).join(';')).join('\n')}\n`, 'utf8');

  return changed;
}

function tempTableSql(corrections) {
  const values = Array.from(corrections.values())
    .sort((a, b) => a.person_key.localeCompare(b.person_key, 'de'))
    .map((row) => `(${sqlString(row.person_key)}, ${sqlString(row.old_competition)}, ${sqlString(row.new_competition)}, ${sqlString(row.note)})`)
    .join(',\n');

  return [
    'CREATE TEMPORARY TABLE IF NOT EXISTS `#__schiebenscheeten_tmp_competition_registry` (',
    '  `legacy_import_key` varchar(191) NOT NULL,',
    '  `old_competition` varchar(12) NOT NULL,',
    '  `new_competition` varchar(12) NOT NULL,',
    '  `note_code` varchar(40) NOT NULL,',
    '  PRIMARY KEY (`legacy_import_key`)',
    ') ENGINE=Memory;',
    'DELETE FROM `#__schiebenscheeten_tmp_competition_registry`;',
    `INSERT INTO \`#__schiebenscheeten_tmp_competition_registry\` (\`legacy_import_key\`, \`old_competition\`, \`new_competition\`, \`note_code\`) VALUES\n${values};`,
  ].join('\n');
}

function appendInstallBlock(file, marker, corrections) {
  const startMarker = `-- ${marker} START`;
  const endMarker = `-- ${marker} ENDE`;
  const block = [
    startMarker,
    tempTableSql(corrections),
    'UPDATE `#__schiebenscheeten_participants` AS `p`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `p`.`notes` = CASE WHEN `p`.`notes` LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\') THEN `p`.`notes` ELSE TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`)) END,',
    '    `p`.`modified` = CURRENT_TIMESTAMP,',
    '    `p`.`modified_by` = 0',
    'WHERE `p`.`notes` IS NULL OR `p`.`notes` NOT LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\');',
    'UPDATE `#__schiebenscheeten_registrations` AS `reg`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `reg`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `reg`.`competition_code` = `tmp`.`new_competition`,',
    '    `reg`.`notes` = CASE WHEN `reg`.`notes` LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\') THEN `reg`.`notes` ELSE TRIM(CONCAT(COALESCE(`reg`.`notes`, \'\'), CASE WHEN COALESCE(`reg`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`)) END,',
    '    `reg`.`modified` = CURRENT_TIMESTAMP,',
    '    `reg`.`modified_by` = 0',
    'WHERE `reg`.`event_year` IN (2026, 11026)',
    '  AND `reg`.`competition_code` = `tmp`.`old_competition`;',
    'UPDATE `#__schiebenscheeten_shooting_entries` AS `se`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `se`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `se`.`competition_code` = `tmp`.`new_competition`,',
    '    `se`.`modified` = CURRENT_TIMESTAMP,',
    '    `se`.`modified_by` = 0',
    'WHERE `se`.`event_year` IN (2026, 11026)',
    '  AND `se`.`competition_code` = `tmp`.`old_competition`;',
    'DROP TEMPORARY TABLE IF EXISTS `#__schiebenscheeten_tmp_competition_registry`;',
    endMarker,
    '',
  ].join('\n');
  let sql = fs.readFileSync(file, 'utf8');
  const pattern = new RegExp(`${regexEscape(startMarker)}[\\s\\S]*?${regexEscape(endMarker)}\\r?\\n?`);

  sql = pattern.test(sql) ? sql.replace(pattern, block) : `${sql.replace(/\s+$/, '')}\n\n${block}`;
  fs.writeFileSync(file, sql, 'utf8');
}

function buildUpdateSql(corrections) {
  return [
    '-- 0.2.4: Wettbewerbskorrektur aus konservativer Wohnort-/Altersprüfung vom 07.05.2026.',
    '-- Notizen erhalten nur interne Pflegecodes wie WPK/260507 4>2.',
    'START TRANSACTION;',
    '',
    tempTableSql(corrections),
    '',
    'INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)',
    'SELECT NULL, \'participant\', `p`.`id`, \'update\',',
    '  CONCAT(\'{"id":\', `p`.`id`, \',"notes":\', IF(`p`.`notes` IS NULL, \'null\', JSON_QUOTE(`p`.`notes`)), \',"modified":\', IF(`p`.`modified` IS NULL, \'null\', JSON_QUOTE(`p`.`modified`)), \',"modified_by":\', `p`.`modified_by`, \'}\'),',
    '  CONCAT(\'{"id":\', `p`.`id`, \',"notes":\', JSON_QUOTE(TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`))), \',"modified":\', JSON_QUOTE(CURRENT_TIMESTAMP), \',"modified_by":0}\'),',
    '  CURRENT_TIMESTAMP, 0',
    'FROM `#__schiebenscheeten_participants` AS `p`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'WHERE `p`.`notes` IS NULL OR `p`.`notes` NOT LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\');',
    '',
    'UPDATE `#__schiebenscheeten_participants` AS `p`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `p`.`notes` = CASE WHEN `p`.`notes` LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\') THEN `p`.`notes` ELSE TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`)) END,',
    '    `p`.`modified` = CURRENT_TIMESTAMP,',
    '    `p`.`modified_by` = 0',
    'WHERE `p`.`notes` IS NULL OR `p`.`notes` NOT LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\');',
    '',
    'INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)',
    'SELECT `reg`.`event_year`, \'registration\', `reg`.`id`, \'update\',',
    '  CONCAT(\'{"id":\', `reg`.`id`, \',"competition_code":\', JSON_QUOTE(`reg`.`competition_code`), \',"notes":\', IF(`reg`.`notes` IS NULL, \'null\', JSON_QUOTE(`reg`.`notes`)), \',"modified":\', IF(`reg`.`modified` IS NULL, \'null\', JSON_QUOTE(`reg`.`modified`)), \',"modified_by":\', `reg`.`modified_by`, \'}\'),',
    '  CONCAT(\'{"id":\', `reg`.`id`, \',"competition_code":\', JSON_QUOTE(`tmp`.`new_competition`), \',"notes":\', JSON_QUOTE(TRIM(CONCAT(COALESCE(`reg`.`notes`, \'\'), CASE WHEN COALESCE(`reg`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`))), \',"modified":\', JSON_QUOTE(CURRENT_TIMESTAMP), \',"modified_by":0}\'),',
    '  CURRENT_TIMESTAMP, 0',
    'FROM `#__schiebenscheeten_registrations` AS `reg`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `reg`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'WHERE `reg`.`event_year` IN (2026, 11026)',
    '  AND `reg`.`competition_code` = `tmp`.`old_competition`;',
    '',
    'UPDATE `#__schiebenscheeten_registrations` AS `reg`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `reg`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `reg`.`competition_code` = `tmp`.`new_competition`,',
    '    `reg`.`notes` = CASE WHEN `reg`.`notes` LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\') THEN `reg`.`notes` ELSE TRIM(CONCAT(COALESCE(`reg`.`notes`, \'\'), CASE WHEN COALESCE(`reg`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`)) END,',
    '    `reg`.`modified` = CURRENT_TIMESTAMP,',
    '    `reg`.`modified_by` = 0',
    'WHERE `reg`.`event_year` IN (2026, 11026)',
    '  AND `reg`.`competition_code` = `tmp`.`old_competition`;',
    '',
    'INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)',
    'SELECT `se`.`event_year`, \'shooting_entry\', `se`.`id`, \'update\',',
    '  CONCAT(\'{"id":\', `se`.`id`, \',"competition_code":\', JSON_QUOTE(`se`.`competition_code`), \',"modified":\', IF(`se`.`modified` IS NULL, \'null\', JSON_QUOTE(`se`.`modified`)), \',"modified_by":\', `se`.`modified_by`, \'}\'),',
    '  CONCAT(\'{"id":\', `se`.`id`, \',"competition_code":\', JSON_QUOTE(`tmp`.`new_competition`), \',"modified":\', JSON_QUOTE(CURRENT_TIMESTAMP), \',"modified_by":0}\'),',
    '  CURRENT_TIMESTAMP, 0',
    'FROM `#__schiebenscheeten_shooting_entries` AS `se`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `se`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'WHERE `se`.`event_year` IN (2026, 11026)',
    '  AND `se`.`competition_code` = `tmp`.`old_competition`;',
    '',
    'UPDATE `#__schiebenscheeten_shooting_entries` AS `se`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `se`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_competition_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `se`.`competition_code` = `tmp`.`new_competition`,',
    '    `se`.`modified` = CURRENT_TIMESTAMP,',
    '    `se`.`modified_by` = 0',
    'WHERE `se`.`event_year` IN (2026, 11026)',
    '  AND `se`.`competition_code` = `tmp`.`old_competition`;',
    '',
    'DROP TEMPORARY TABLE IF EXISTS `#__schiebenscheeten_tmp_competition_registry`;',
    '',
    'COMMIT;',
    '',
  ].join('\n');
}

const input = objectsFromCsv(inputPath);
const corrections = new Map();
const applied = [];

for (const row of input) {
  const oldCompetition = String(row.wettbewerb_alt ?? '').trim();
  const newCompetition = String(row.wettbewerb_vorschlag ?? '').trim();

  if (!row.person_key || !oldCompetition || !newCompetition || oldCompetition === newCompetition) {
    continue;
  }

  const correction = {
    ...row,
    old_competition: oldCompetition,
    new_competition: newCompetition,
    note: `${noteBase} ${oldCompetition}>${newCompetition}`,
    status: 'umgesetzt',
  };

  corrections.set(row.person_key, correction);
  applied.push(correction);
}

const changedCsvRows = updateParticipantCsv(participantCsvPath, corrections);
const updateSql = buildUpdateSql(corrections);

fs.writeFileSync(updateSqlPath, updateSql, 'utf8');
fs.writeFileSync(standaloneSqlPath, updateSql, 'utf8');
appendInstallBlock(installSqlPath, 'WETTBEWERB WOHNORT ALTER 2026', corrections);
appendInstallBlock(seedSqlPath, 'WETTBEWERB WOHNORT ALTER 2026', corrections);
appendInstallBlock(distFullImportSqlPath, 'WETTBEWERB WOHNORT ALTER 2026', corrections);
writeCsv(appliedCsvPath, applied, [
  'status',
  'wechsel',
  'person_key',
  'lastname',
  'firstname',
  'rott',
  'wohnort_alt',
  'wohnort_neu',
  'alter_pfingstdienstag_2026',
  'old_competition',
  'new_competition',
  'note',
  'grund',
]);

const groups = new Map();

for (const row of applied) {
  groups.set(row.wechsel, (groups.get(row.wechsel) ?? 0) + 1);
}

console.log(JSON.stringify({
  corrections: applied.length,
  changedParticipantCsvRows: changedCsvRows,
  groups: Object.fromEntries(Array.from(groups.entries()).sort(([a], [b]) => a.localeCompare(b, 'de'))),
  appliedCsvPath,
  updateSqlPath,
  standaloneSqlPath,
}, null, 2));
