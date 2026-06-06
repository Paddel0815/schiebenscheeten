# Fachkonzept Einschreiben Schiebenscheeten Harpstedt

Stand: 2026-05-04

## Ziel

Die Joomla-Komponente `com_schiebenscheeten` soll die bisherige Excel-basierte Einschreibung fuer die Einschreiber vereinfachen. Kern ist eine schnelle Suche nach Teilnehmern, das Markieren der Teilnahme fuer ein Festjahr, Zahlung/Spende, Wettbewerbsauswahl und druckbare Kontrolllisten nach Rott und Wettbewerb. Die Komponente ist bewusst keine Vereinsverwaltung.

## Erkenntnisse aus den vorhandenen Listen

Ordner: `Rottliste 2025`

Vorhandene Arbeitsmappen:

- Einzelrotts: `Rott I.xlsx`, `Rott II.xlsx`, `Rott III.xlsx`, `Rott IIII.xlsx`
- Druckmappen: `Alle Rotts Druck 2025 - Alle.xlsx`, `- 1 - Kaiser.xlsx`, `- 2 - König.xlsx`, `- 4 - Gastpokal.xlsx`, `- U21.xlsx`

Die Tabellen enthalten jeweils ein Blatt `Alle Daten`. Die Spaltenstruktur ist im Kern:

- Jahres-Spalten `1999` bis `2027`: Teilnahmehistorie, markiert mit `x`
- `Beitrag + Spende`
- `Name`, `Vorname`, `Rott`
- historischer Wettbewerbscode: `1 Kaiserpokal`, `2 Königsscheibe`, `3 Kein Pokal`, `U21 Jugendpokal`; in den Daten kommt zusaetzlich `4` vor. Fuer die neue Anwendung gilt: `1 Kaiserpokal`, `2 Königsscheibe`, `3 Gastpokal`, `4 U21-Pokal`. Alter Code `3` wird nur als `ALT3` importiert.
- Status: `B` Buergerschuetze, `O` Offizier, `K` Korporal
- `Geschlecht`, `Jubiläum`, `verstorben`, `Aktive`
- `Jahrgang`, `Eintritt`, `Königsjahr`
- `40Jahre`, `50Jahre`, `60Jahre`, `Ehrungen`

Abgeleitetes Datenmodell:

- `rotts`: I. bis IV. Rott
- `competitions`: Kaiserpokal, Königsscheibe, Kein Pokal, U21 Jugendpokal, Gastpokal
- `participants`: zentrale Personen-DB, nicht mehr rottweise getrennt
- `registrations`: je Person und Festjahr die Einschreibung, Zahlung, Wettbewerb, Ausmarsch-/Band-Status und Historie
- `afterparty_registrations`: Teilnahme an der Nachfeier
- `shooting_entries` und `shooting_shots`: Schießlisten, normale Schüsse und Umschießen
- `imports`: Protokoll eingelesener Listen

## Fachregeln

- Das Einschreibe-Rott kommt vom eingeloggten Einschreiber.
- Ein Joomla-Benutzer gehoert genau zu einem Rott; Admins duerfen alles.
- Das aktuelle Rott einer Person ist das Rott der letzten Hauptfest-Einschreibung.
- Die Einschreibung ist jahresbezogen; eine Person darf pro Festjahr nur einmal eingeschrieben werden.
- Alte Excel-Jahresspalten werden als historische Registrierungen importiert.
- Wettbewerb `U21` wird als neuer Code `4` separat gefuehrt.
- Wettbewerb `3` steht kuenftig fuer Gastpokal/Gastkoenig.
- Der Gastkoenig-Wettbewerb setzt laut offizieller Website voraus, dass Teilnehmende morgens im Rott eingeschrieben und mit ausmarschiert sind.
- 17- bis 20-jaehrige schiessen U21.
- Königsscheibe setzt 21 Jahre am Pfingstdienstag, Wohnort Flecken Harpstedt, eigenen Hausstand und kein ehemaliger König voraus.

## Einschreiber-Ablauf

1. Der Admin setzt im Backend den aktiven Bestand: Testbestand oder Echtbetrieb des Kalenderjahres.
2. Teilnehmer ueber Name oder Vorname suchen.
3. Treffer pruefen: aktuelles Rott, Wohnort, Wettbewerb, aktiv/verstorben, Geburtsdatum/Jahrgang.
4. Zahlung und Spende erfassen.
5. Wettbewerb aus berechtigten Klartext-Optionen auswaehlen.
6. Teilnahme speichern. Die Liste zeigt danach sofort den Einschreibestatus.
7. Export/Druck nach Rott oder Wettbewerb erzeugen.

## Testbestand

Der Testbestand ist ein eigener Datenbestand fuer das gleiche Kalenderjahr. Uebungseinschreibungen, Schuesse und Live-Freigaben landen damit nicht im spaeteren Echtbetrieb. Die installierte Komponente legt fuer 2026 einen aktiven Testbestand und einen inaktiven Echtbetrieb an; der Admin kann nach den Proben den Echtbetrieb aktivieren.

## Live und Schiessen

Aus Einschreibungen entstehen Schiesslisten. Die Schießerfassung ist jedoch ein eigener Bereich fuer andere Personen an anderem Ort und Zeitpunkt. Ergebnisse koennen online erfasst, korrigiert und protokolliert werden. Live-Seiten fuer Websitebesucher aktualisieren sich alle 10 Sekunden und koennen pro Wettbewerb sofort, nach Freigabe oder gar nicht veroeffentlicht werden.

## Nachfeier

Die Nachfeier am Samstag nach Pfingsten bekommt eine eigene Einschreibung mit Betrag und Spende, aber ohne Wettbewerb.

## Offene Punkte fuer die naechste Ausbaustufe

- Exakte Drucklayouts iterativ aus den bisherigen Listen ableiten.
- Excel-Direktimport per PhpSpreadsheet oder bewusst CSV-Import aus Excel.
- Historische Excel-Dubletten beim Import vorschlagen, nicht automatisch zusammenfuehren.

## Quellen

- Harpstedter Buergerschuetzen: https://www.schiebenscheeten.de/
- Joomla Namespace-Dokumentation: https://manual.joomla.org/docs/next/general-concepts/namespaces/defining-your-namespace/
- Joomla Manifest-Dokumentation: https://manual.joomla.org/docs/next/building-extensions/install-update/installation/manifest/
