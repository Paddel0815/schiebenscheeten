import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const melderegisterDir = path.join(root, 'Melderegister');
const participantCsvPath = path.join(root, 'dist', 'rottlisten_2025_import_personen.csv');
const safeReportPath = path.join(root, 'dist', 'melderegister_geburtsdaten_sichere_treffer_20260507.csv');
const outputPath = path.join(root, 'dist', 'melderegister_manuelle_pruefliste_20260507.csv');
const pfingstdienstag = { year: 2026, month: 5, day: 26 };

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
      dp[i][j] = Math.min(
        dp[i - 1][j] + 1,
        dp[i][j - 1] + 1,
        dp[i - 1][j - 1] + cost,
      );
    }
  }

  return dp[left.length][right.length];
}

function lastNameScore(participant, registry) {
  if (!participant.normLast || !registry.normLast) {
    return { score: 0, reason: 'Nachname fehlt' };
  }

  if (participant.normLast === registry.normLast) {
    return { score: 45, reason: 'Nachname exakt' };
  }

  const distance = levenshtein(participant.normLast, registry.normLast);

  if (distance === 1 && Math.min(participant.normLast.length, registry.normLast.length) >= 5) {
    return { score: 37, reason: 'Nachname sehr ähnlich' };
  }

  if (
    Math.min(participant.normLast.length, registry.normLast.length) >= 6
    && (participant.normLast.includes(registry.normLast) || registry.normLast.includes(participant.normLast))
  ) {
    return { score: 32, reason: 'Nachname enthalten' };
  }

  return { score: 0, reason: 'Nachname passt nicht' };
}

function firstNameScore(participant, registry) {
  const participantFirst = normalize(participant.firstname);
  const registryRufname = normalize(registry.Rufname);
  const registryVornamen = normalize(registry.Vornamen);
  const registryTokens = new Set([...nameTokens(registry.Rufname), ...nameTokens(registry.Vornamen)]);
  const participantTokens = nameTokens(participant.firstname);

  if (!participantFirst) {
    return { score: 0, reason: 'Vorname fehlt' };
  }

  if (participantFirst === registryRufname || participantFirst === registryVornamen) {
    return { score: 35, reason: 'Vorname/Rufname exakt' };
  }

  if (participantTokens.length > 0 && participantTokens.every((token) => registryTokens.has(token))) {
    return { score: 32, reason: 'alle Vornamen-Teile enthalten' };
  }

  if (registryTokens.has(participantFirst)) {
    return { score: 30, reason: 'Vorname als Teilname enthalten' };
  }

  if (
    participantFirst.length >= 4
    && (registryRufname.includes(participantFirst) || registryVornamen.includes(participantFirst))
  ) {
    return { score: 26, reason: 'Vorname in Rufname/Vornamen enthalten' };
  }

  if (participantTokens.some((token) => token.length >= 4 && registryTokens.has(token))) {
    return { score: 24, reason: 'ein Vornamen-Teil passt' };
  }

  if (participantFirst[0] && (registryRufname.startsWith(participantFirst[0]) || registryVornamen.startsWith(participantFirst[0]))) {
    return { score: 10, reason: 'nur Anfangsbuchstabe passt' };
  }

  return { score: 0, reason: 'Vorname passt nicht' };
}

function suggestedCompetition(participant, registry) {
  if (String(participant.king_year ?? '').trim() !== '') {
    return '1';
  }

  if (registry.isFleckenHarpstedt && registry.age !== null && registry.age >= 17 && registry.age < 21) {
    return '4';
  }

  if (!registry.isFleckenHarpstedt && (registry.age === null || registry.age >= 17)) {
    return '3';
  }

  return '2';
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

const registryRows = rowsToRegistryObjects(parseCsv(fs.readFileSync(activeFile, 'utf8'), ';'))
  .map((row) => {
    const birth = birthFromGermanDate(row.Geburtsdatum);

    return {
      ...row,
      birth,
      birthYear: birth ? String(birth.year) : '',
      age: birth ? ageAt(birth, pfingstdienstag) : null,
      normLast: normalize(row.Familienname),
      registryCity: residenceCity(row),
      isFleckenHarpstedt: normalize(row.Ort) === 'harpstedt',
      hasLock: hasLock(row),
    };
  })
  .filter((row) => normalize(row.Geschlecht) === 'm')
  .filter((row) => !String(row.Wohnungsart ?? '').toLowerCase().startsWith('frühere'))
  .filter((row) => row.birth && !row.hasLock);

const safeKeys = new Set(
  fs.existsSync(safeReportPath)
    ? objectsFromCsv(safeReportPath).map((row) => row.person_key).filter(Boolean)
    : [],
);

const participants = objectsFromCsv(participantCsvPath)
  .filter((row) => String(row.deceased ?? '') !== '1')
  .filter((row) => !safeKeys.has(row.person_key))
  .map((row) => ({
    ...row,
    normLast: normalize(row.lastname),
    birthYear: String(row.birth_year ?? '').trim(),
  }));

const reviewRows = [];

for (const participant of participants) {
  const candidates = [];

  for (const registry of registryRows) {
    const last = lastNameScore(participant, registry);

    if (last.score === 0) {
      continue;
    }

    const first = firstNameScore(participant, registry);

    if (first.score === 0) {
      continue;
    }

    let yearScore = 0;
    let yearReason = 'Jahrgang in Rottliste fehlt';

    if (participant.birthYear && participant.birthYear === registry.birthYear) {
      yearScore = 20;
      yearReason = 'Jahrgang passt';
    } else if (!participant.birthYear) {
      yearScore = 14;
    } else {
      const difference = Math.abs(Number(participant.birthYear) - Number(registry.birthYear));
      yearScore = difference === 1 ? -8 : -28;
      yearReason = `Jahrgang weicht ab (${participant.birthYear} / ${registry.birthYear})`;
    }

    const baseScore = last.score + first.score + yearScore;
    const include =
      baseScore >= 78
      || (last.score >= 45 && first.score >= 35)
      || (last.score >= 45 && participant.birthYear === registry.birthYear && first.score >= 10)
      || (participant.birthYear === registry.birthYear && last.score >= 37 && first.score >= 24);

    if (!include) {
      continue;
    }

    const proposedCompetition = suggestedCompetition(participant, registry);
    const hints = [];

    if (participant.birthYear && participant.birthYear !== registry.birthYear) {
      hints.push('Jahrgang prüfen');
    }

    if ((participant.city ?? '') !== registry.registryCity) {
      hints.push('Wohnort prüfen');
    }

    if ((participant.competition_code ?? '') !== proposedCompetition) {
      hints.push('Wettbewerb prüfen');
    }

    if (registry.isFleckenHarpstedt && registry.age !== null && registry.age >= 17 && registry.age < 21) {
      hints.push('U21 Harpstedt');
    }

    candidates.push({
      entscheidung: '',
      prioritaet: baseScore >= 92 ? 'A' : (baseScore >= 82 ? 'B' : 'C'),
      score: baseScore,
      pruefgrund: [last.reason, first.reason, yearReason].join(' / '),
      person_key: participant.person_key,
      rott: participant.current_rott_id,
      nachname: participant.lastname,
      vorname: participant.firstname,
      jahrgang_alt: participant.birth_year,
      wohnort_alt: participant.city,
      wettbewerb_alt: participant.competition_code,
      melde_nachname: registry.Familienname,
      melde_rufname: registry.Rufname,
      melde_vornamen: registry.Vornamen,
      melde_geburtsdatum: registry.Geburtsdatum,
      melde_jahrgang: registry.birthYear,
      melde_wohnort: registry.registryCity,
      melde_ort: registry.Ort,
      melde_ortsteil: registry.Ortsteil,
      alter_pfingstdienstag_2026: registry.age,
      vorschlag_jahrgang: registry.birthYear,
      vorschlag_geburtsdatum_u21: registry.isFleckenHarpstedt && registry.age !== null && registry.age >= 17 && registry.age < 21 ? registry.birth.iso : '',
      vorschlag_wohnort: registry.registryCity,
      vorschlag_wettbewerb: proposedCompetition,
      hinweis: hints.join(' | '),
    });
  }

  candidates
    .sort((a, b) => b.score - a.score || a.melde_jahrgang.localeCompare(b.melde_jahrgang, 'de'))
    .slice(0, 3)
    .forEach((candidate) => reviewRows.push(candidate));
}

reviewRows.sort((a, b) =>
  a.prioritaet.localeCompare(b.prioritaet, 'de')
  || b.score - a.score
  || a.nachname.localeCompare(b.nachname, 'de')
  || a.vorname.localeCompare(b.vorname, 'de')
  || a.melde_jahrgang.localeCompare(b.melde_jahrgang, 'de'));

writeCsv(outputPath, reviewRows, [
  'entscheidung',
  'prioritaet',
  'score',
  'pruefgrund',
  'person_key',
  'rott',
  'nachname',
  'vorname',
  'jahrgang_alt',
  'wohnort_alt',
  'wettbewerb_alt',
  'melde_nachname',
  'melde_rufname',
  'melde_vornamen',
  'melde_geburtsdatum',
  'melde_jahrgang',
  'melde_wohnort',
  'melde_ort',
  'melde_ortsteil',
  'alter_pfingstdienstag_2026',
  'vorschlag_jahrgang',
  'vorschlag_geburtsdatum_u21',
  'vorschlag_wohnort',
  'vorschlag_wettbewerb',
  'hinweis',
]);

const summary = {
  activeFile: path.basename(activeFile),
  registryRows: registryRows.length,
  skippedSafeParticipantKeys: safeKeys.size,
  participantRowsChecked: participants.length,
  reviewRows: reviewRows.length,
  priorityA: reviewRows.filter((row) => row.prioritaet === 'A').length,
  priorityB: reviewRows.filter((row) => row.prioritaet === 'B').length,
  priorityC: reviewRows.filter((row) => row.prioritaet === 'C').length,
  outputPath,
};

console.log(JSON.stringify(summary, null, 2));
