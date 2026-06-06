import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const reviewPath = path.join(root, 'dist', 'melderegister_manuelle_pruefliste_20260507.csv');
const participantCsvPath = path.join(root, 'dist', 'rottlisten_2025_import_personen.csv');
const installSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'install.mysql.utf8.sql');
const seedSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'seed.rottlisten-2025-vollimport.mysql.utf8.sql');
const distFullImportSqlPath = path.join(root, 'dist', 'rottlisten_2025_vollimport.mysql.utf8.sql');
const updateSqlPath = path.join(root, 'com_scheibenscheeten', 'admin', 'sql', 'updates', 'mysql', '0.2.5.sql');
const standaloneSqlPath = path.join(root, 'dist', 'melderegister_manuelle_a_update_0.2.5.sql');
const approvedCsvPath = path.join(root, 'dist', 'melderegister_manuelle_a_korrektur_20260507.csv');
const rejectedCsvPath = path.join(root, 'dist', 'melderegister_manuelle_a_nicht_uebernehmen_20260507.csv');
const noteBase = 'MPA/260507';

const blockedKeys = new Set([
  'p:meyer:stefan:RottIIII:Z142',
  'p:mahlstedt:juergen:RottII:Z148',
  'p:meyer:helmut:RottII:Z157',
  'p:meyer:andreas:RottII:Z168',
  'p:huebner:michael:RottII:Z101',
  'p:bahrs:christian:RottIIII:Z10',
]);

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

function sqlNullableString(value) {
  const text = String(value ?? '').trim();
  return text === '' ? 'NULL' : sqlString(text);
}

function sqlNullableInt(value) {
  const text = String(value ?? '').trim();
  return text === '' ? 'NULL' : String(Number(text));
}

function regexEscape(value) {
  return String(value).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function hasDataChange(row) {
  return (row.vorschlag_jahrgang && row.jahrgang_alt !== row.vorschlag_jahrgang)
    || (row.vorschlag_wohnort && row.wohnort_alt !== row.vorschlag_wohnort)
    || (row.vorschlag_wettbewerb && row.wettbewerb_alt !== row.vorschlag_wettbewerb)
    || String(row.vorschlag_geburtsdatum_u21 ?? '').trim() !== '';
}

function runtimeCompetition(row) {
  const old = String(row.wettbewerb_alt ?? '').trim();

  if (old !== 'ALT3') {
    return old;
  }

  const age = Number(row.alter_pfingstdienstag_2026);
  const oldCity = String(row.wohnort_alt ?? '').trim().toLowerCase();

  if (oldCity !== '' && oldCity !== 'harpstedt') {
    return '3';
  }

  if (Number.isFinite(age) && age >= 17 && age < 21) {
    return '4';
  }

  return '2';
}

function correctionFromRow(row) {
  const noteParts = [];

  if (row.vorschlag_jahrgang && row.jahrgang_alt !== row.vorschlag_jahrgang) {
    noteParts.push(`JG${row.vorschlag_jahrgang}`);
  }

  if (row.vorschlag_geburtsdatum_u21) {
    noteParts.push('GD-U21');
  }

  if (row.vorschlag_wohnort && row.wohnort_alt !== row.vorschlag_wohnort) {
    noteParts.push('WO');
  }

  if (row.vorschlag_wettbewerb && row.wettbewerb_alt !== row.vorschlag_wettbewerb) {
    noteParts.push(`${row.wettbewerb_alt}>${row.vorschlag_wettbewerb}`);
  }

  return {
    ...row,
    status: 'uebernehmen',
    old_runtime_competition: runtimeCompetition(row),
    note: `${noteBase} ${noteParts.join('+')}`,
  };
}

function updateParticipantCsv(file, corrections) {
  const rows = parseCsv(fs.readFileSync(file, 'utf8'), ';');
  const headers = rows[0].map((header) => String(header).replace(/^\uFEFF/, '').trim());
  const keyIndex = headers.indexOf('person_key');
  const birthYearIndex = headers.indexOf('birth_year');
  const cityIndex = headers.indexOf('city');
  const competitionIndex = headers.indexOf('competition_code');

  if (keyIndex < 0 || birthYearIndex < 0 || cityIndex < 0 || competitionIndex < 0) {
    throw new Error('person_key/birth_year/city/competition_code-Spalten fehlen in der Personen-CSV.');
  }

  let changed = 0;

  for (const row of rows.slice(1)) {
    const correction = corrections.get(row[keyIndex]);

    if (!correction) {
      continue;
    }

    let changedRow = false;

    if (correction.vorschlag_jahrgang && row[birthYearIndex] !== correction.vorschlag_jahrgang) {
      row[birthYearIndex] = correction.vorschlag_jahrgang;
      changedRow = true;
    }

    if (correction.vorschlag_wohnort && row[cityIndex] !== correction.vorschlag_wohnort) {
      row[cityIndex] = correction.vorschlag_wohnort;
      changedRow = true;
    }

    if (correction.vorschlag_wettbewerb && row[competitionIndex] !== correction.vorschlag_wettbewerb) {
      row[competitionIndex] = correction.vorschlag_wettbewerb;
      changedRow = true;
    }

    if (changedRow) {
      changed++;
    }
  }

  fs.writeFileSync(file, `${rows.map((row) => row.map(csvEscape).join(';')).join('\n')}\n`, 'utf8');

  return changed;
}

function tempTableSql(corrections) {
  const sorted = Array.from(corrections.values()).sort((a, b) => a.person_key.localeCompare(b.person_key, 'de'));
  const values = sorted
    .map((row) => [
      sqlString(row.person_key),
      sqlNullableInt(row.vorschlag_jahrgang),
      sqlNullableString(row.vorschlag_geburtsdatum_u21),
      sqlNullableString(row.vorschlag_wohnort),
      sqlNullableString(row.wohnort_alt),
      sqlNullableString(row.wettbewerb_alt),
      sqlNullableString(row.old_runtime_competition),
      sqlNullableString(row.vorschlag_wettbewerb),
      sqlString(row.note),
    ])
    .map((items) => `(${items.join(', ')})`)
    .join(',\n');

  return [
    'CREATE TEMPORARY TABLE IF NOT EXISTS `#__schiebenscheeten_tmp_manual_a_registry` (',
    '  `legacy_import_key` varchar(191) NOT NULL,',
    '  `birth_year` smallint unsigned DEFAULT NULL,',
    '  `birth_date` date DEFAULT NULL,',
    '  `city` varchar(120) DEFAULT NULL,',
    '  `old_city` varchar(120) DEFAULT NULL,',
    '  `old_competition` varchar(12) DEFAULT NULL,',
    '  `old_runtime_competition` varchar(12) DEFAULT NULL,',
    '  `new_competition` varchar(12) DEFAULT NULL,',
    '  `note_code` varchar(80) NOT NULL,',
    '  PRIMARY KEY (`legacy_import_key`)',
    ') ENGINE=Memory;',
    'DELETE FROM `#__schiebenscheeten_tmp_manual_a_registry`;',
    `INSERT INTO \`#__schiebenscheeten_tmp_manual_a_registry\` (\`legacy_import_key\`, \`birth_year\`, \`birth_date\`, \`city\`, \`old_city\`, \`old_competition\`, \`old_runtime_competition\`, \`new_competition\`, \`note_code\`) VALUES\n${values};`,
  ].join('\n');
}

function participantSetSql() {
  return [
    'SET `p`.`birth_year` = CASE WHEN `tmp`.`birth_year` IS NOT NULL AND (`p`.`birth_year` IS NULL OR `p`.`birth_year` = `tmp`.`birth_year`) THEN `tmp`.`birth_year` ELSE `p`.`birth_year` END,',
    '    `p`.`birth_date` = CASE WHEN `tmp`.`birth_date` IS NOT NULL AND (`p`.`birth_date` IS NULL OR `p`.`birth_date` = \'0000-00-00\') THEN `tmp`.`birth_date` ELSE `p`.`birth_date` END,',
    '    `p`.`city` = CASE WHEN `tmp`.`city` IS NOT NULL AND `tmp`.`city` <> \'\' AND (COALESCE(`p`.`city`, \'\') = \'\' OR `p`.`city` = `tmp`.`old_city` OR `p`.`city` = `tmp`.`city`) THEN `tmp`.`city` ELSE `p`.`city` END,',
    '    `p`.`notes` = CASE WHEN `p`.`notes` LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\') THEN `p`.`notes` ELSE TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`)) END,',
    '    `p`.`modified` = CURRENT_TIMESTAMP,',
    '    `p`.`modified_by` = 0',
  ].join('\n');
}

function participantWhereSql() {
  return [
    'WHERE (`tmp`.`birth_year` IS NOT NULL AND `p`.`birth_year` IS NULL)',
    '   OR (`tmp`.`birth_date` IS NOT NULL AND (`p`.`birth_date` IS NULL OR `p`.`birth_date` = \'0000-00-00\'))',
    '   OR (`tmp`.`city` IS NOT NULL AND `tmp`.`city` <> \'\' AND (COALESCE(`p`.`city`, \'\') = \'\' OR `p`.`city` = `tmp`.`old_city`) AND `p`.`city` <> `tmp`.`city`)',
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
      '  CONCAT(\'{"id":\', `p`.`id`, \',"birth_date":\', IF(`p`.`birth_date` IS NULL, \'null\', JSON_QUOTE(`p`.`birth_date`)), \',"birth_year":\', IF(`p`.`birth_year` IS NULL, \'null\', `p`.`birth_year`), \',"city":\', IF(`p`.`city` IS NULL, \'null\', JSON_QUOTE(`p`.`city`)), \',"notes":\', IF(`p`.`notes` IS NULL, \'null\', JSON_QUOTE(`p`.`notes`)), \'}\'),',
      '  CONCAT(\'{"id":\', `p`.`id`, \',"birth_date":\', IF(`tmp`.`birth_date` IS NULL, IF(`p`.`birth_date` IS NULL, \'null\', JSON_QUOTE(`p`.`birth_date`)), JSON_QUOTE(`tmp`.`birth_date`)), \',"birth_year":\', IF(`tmp`.`birth_year` IS NULL, IF(`p`.`birth_year` IS NULL, \'null\', `p`.`birth_year`), `tmp`.`birth_year`), \',"city":\', JSON_QUOTE(COALESCE(`tmp`.`city`, `p`.`city`)), \',"notes":\', JSON_QUOTE(TRIM(CONCAT(COALESCE(`p`.`notes`, \'\'), CASE WHEN COALESCE(`p`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`))), \'}\'),',
      '  CURRENT_TIMESTAMP, 0',
      'FROM `#__schiebenscheeten_participants` AS `p`',
      'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
      'INNER JOIN `#__schiebenscheeten_tmp_manual_a_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
      participantWhereSql() + ';',
      '',
    );
  }

  lines.push(
    'UPDATE `#__schiebenscheeten_participants` AS `p`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_manual_a_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    participantSetSql(),
    participantWhereSql() + ';',
    '',
  );

  if (withAudit) {
    lines.push(
      'INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)',
      'SELECT `reg`.`event_year`, \'registration\', `reg`.`id`, \'update\',',
      '  CONCAT(\'{"id":\', `reg`.`id`, \',"competition_code":\', JSON_QUOTE(`reg`.`competition_code`), \',"notes":\', IF(`reg`.`notes` IS NULL, \'null\', JSON_QUOTE(`reg`.`notes`)), \'}\'),',
      '  CONCAT(\'{"id":\', `reg`.`id`, \',"competition_code":\', JSON_QUOTE(`tmp`.`new_competition`), \',"notes":\', JSON_QUOTE(TRIM(CONCAT(COALESCE(`reg`.`notes`, \'\'), CASE WHEN COALESCE(`reg`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`))), \'}\'),',
      '  CURRENT_TIMESTAMP, 0',
      'FROM `#__schiebenscheeten_registrations` AS `reg`',
      'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `reg`.`participant_id`',
      'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
      'INNER JOIN `#__schiebenscheeten_tmp_manual_a_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
      'WHERE `reg`.`event_year` IN (2026, 11026)',
      '  AND `tmp`.`new_competition` IS NOT NULL',
      '  AND `reg`.`competition_code` <> `tmp`.`new_competition`',
      '  AND (`reg`.`competition_code` = `tmp`.`old_runtime_competition` OR `reg`.`competition_code` = `tmp`.`old_competition`);',
      '',
    );
  }

  lines.push(
    'UPDATE `#__schiebenscheeten_registrations` AS `reg`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `reg`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_manual_a_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `reg`.`competition_code` = `tmp`.`new_competition`,',
    '    `reg`.`notes` = CASE WHEN `reg`.`notes` LIKE CONCAT(\'%\', `tmp`.`note_code`, \'%\') THEN `reg`.`notes` ELSE TRIM(CONCAT(COALESCE(`reg`.`notes`, \'\'), CASE WHEN COALESCE(`reg`.`notes`, \'\') = \'\' THEN \'\' ELSE \'\\n\' END, `tmp`.`note_code`)) END,',
    '    `reg`.`modified` = CURRENT_TIMESTAMP,',
    '    `reg`.`modified_by` = 0',
    'WHERE `reg`.`event_year` IN (2026, 11026)',
    '  AND `tmp`.`new_competition` IS NOT NULL',
    '  AND `reg`.`competition_code` <> `tmp`.`new_competition`',
    '  AND (`reg`.`competition_code` = `tmp`.`old_runtime_competition` OR `reg`.`competition_code` = `tmp`.`old_competition`);',
    '',
  );

  if (withAudit) {
    lines.push(
      'INSERT INTO `#__schiebenscheeten_audit_log` (`event_year`, `entity_type`, `entity_id`, `action`, `before_json`, `after_json`, `created`, `created_by`)',
      'SELECT `se`.`event_year`, \'shooting_entry\', `se`.`id`, \'update\',',
      '  CONCAT(\'{"id":\', `se`.`id`, \',"competition_code":\', JSON_QUOTE(`se`.`competition_code`), \'}\'),',
      '  CONCAT(\'{"id":\', `se`.`id`, \',"competition_code":\', JSON_QUOTE(`tmp`.`new_competition`), \'}\'),',
      '  CURRENT_TIMESTAMP, 0',
      'FROM `#__schiebenscheeten_shooting_entries` AS `se`',
      'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `se`.`participant_id`',
      'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
      'INNER JOIN `#__schiebenscheeten_tmp_manual_a_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
      'WHERE `se`.`event_year` IN (2026, 11026)',
      '  AND `tmp`.`new_competition` IS NOT NULL',
      '  AND `se`.`competition_code` <> `tmp`.`new_competition`',
      '  AND (`se`.`competition_code` = `tmp`.`old_runtime_competition` OR `se`.`competition_code` = `tmp`.`old_competition`);',
      '',
    );
  }

  lines.push(
    'UPDATE `#__schiebenscheeten_shooting_entries` AS `se`',
    'INNER JOIN `#__schiebenscheeten_participants` AS `p` ON `p`.`id` = `se`.`participant_id`',
    'LEFT JOIN `#__schiebenscheeten_participants` AS `lp` ON `lp`.`id` = `p`.`live_participant_id`',
    'INNER JOIN `#__schiebenscheeten_tmp_manual_a_registry` AS `tmp` ON `tmp`.`legacy_import_key` = COALESCE(`lp`.`legacy_import_key`, `p`.`legacy_import_key`)',
    'SET `se`.`competition_code` = `tmp`.`new_competition`,',
    '    `se`.`modified` = CURRENT_TIMESTAMP,',
    '    `se`.`modified_by` = 0',
    'WHERE `se`.`event_year` IN (2026, 11026)',
    '  AND `tmp`.`new_competition` IS NOT NULL',
    '  AND `se`.`competition_code` <> `tmp`.`new_competition`',
    '  AND (`se`.`competition_code` = `tmp`.`old_runtime_competition` OR `se`.`competition_code` = `tmp`.`old_competition`);',
    '',
    'DROP TEMPORARY TABLE IF EXISTS `#__schiebenscheeten_tmp_manual_a_registry`;',
  );

  return lines.join('\n');
}

function buildUpdateSql(corrections) {
  return [
    '-- 0.2.5: Manuell bestaetigte A-Prueffaelle aus der erweiterten Melderegister-Pruefliste vom 07.05.2026.',
    '-- Nicht uebernommen: die vom Admin genannten Mehrfach-/Ausschlussfaelle. Notizen erhalten nur interne Pflegecodes wie MPA/260507 WO+4>3.',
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

const rows = objectsFromCsv(reviewPath).filter((row) => row.prioritaet === 'A' && hasDataChange(row));
const approved = [];
const rejected = [];

for (const row of rows) {
  let rejection = '';

  if (blockedKeys.has(row.person_key)) {
    rejection = 'vom Admin ausgeschlossen';
  }

  if (row.person_key === 'p:horstmann:werner:RottII:Z99' && row.vorschlag_jahrgang !== '1952') {
    rejection = 'Horstmann Werner: nur Rott-II/Jahrgang 1952 uebernehmen';
  }

  if (rejection) {
    rejected.push({ ...row, entscheidung: 'nicht_uebernehmen', begruendung: rejection });
  } else {
    approved.push(correctionFromRow(row));
  }
}

const duplicateApproved = approved
  .map((row) => row.person_key)
  .filter((key, index, list) => list.indexOf(key) !== index);

if (duplicateApproved.length > 0) {
  throw new Error(`Mehrdeutige uebernommene Schluessel: ${Array.from(new Set(duplicateApproved)).join(', ')}`);
}

const corrections = new Map(approved.map((row) => [row.person_key, row]));
const csvChangedRows = updateParticipantCsv(participantCsvPath, corrections);
const updateSql = buildUpdateSql(corrections);

fs.writeFileSync(updateSqlPath, updateSql, 'utf8');
fs.writeFileSync(standaloneSqlPath, updateSql, 'utf8');
appendInstallBlock(installSqlPath, 'MANUELLE A PRUEFLISTE 2026', corrections);
appendInstallBlock(seedSqlPath, 'MANUELLE A PRUEFLISTE 2026', corrections);
appendInstallBlock(distFullImportSqlPath, 'MANUELLE A PRUEFLISTE 2026', corrections);

writeCsv(approvedCsvPath, approved, [
  'status',
  'person_key',
  'nachname',
  'vorname',
  'rott',
  'jahrgang_alt',
  'vorschlag_jahrgang',
  'vorschlag_geburtsdatum_u21',
  'wohnort_alt',
  'vorschlag_wohnort',
  'wettbewerb_alt',
  'old_runtime_competition',
  'vorschlag_wettbewerb',
  'note',
  'pruefgrund',
]);

writeCsv(rejectedCsvPath, rejected, [
  'entscheidung',
  'begruendung',
  'person_key',
  'nachname',
  'vorname',
  'rott',
  'jahrgang_alt',
  'vorschlag_jahrgang',
  'wohnort_alt',
  'vorschlag_wohnort',
  'wettbewerb_alt',
  'vorschlag_wettbewerb',
  'pruefgrund',
]);

const summary = {
  reviewRowsWithChanges: rows.length,
  approved: approved.length,
  rejected: rejected.length,
  csvChangedRows,
  approvedCsvPath,
  rejectedCsvPath,
  updateSqlPath,
  standaloneSqlPath,
};

console.log(JSON.stringify(summary, null, 2));
