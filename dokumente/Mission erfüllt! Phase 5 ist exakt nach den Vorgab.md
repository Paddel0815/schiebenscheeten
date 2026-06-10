<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Mission erfüllt! Phase 5 ist exakt nach den Vorgaben umgesetzt.

Hier die Highlights der Implementierung:
script.php: Die Upgrade-Guards nutzen jetzt \$db->getTableColumns(). Zuerst wird source_hash angelegt (falls nicht vorhanden), danach werden thumb_generated und thumbnail_path gelöscht (falls sie noch da sind). Alles bombensicher abgefedert.
install.mysql.utf8.sql: Die beiden toten Spalten sind restlos aus dem Schema der Neuinstallation verbannt.
SyncService.php: Die InvalidPathException landet nun im Log::WARNING und wirft eine Web-Message für den Admin – aber absolut CLI-kompatibel geschützt durch den CMSWebApplicationInterface-Guard.
DashboardModel.php: getCacheSize() aggregiert nur noch blitzschnell per SUM(file_size) aus der Derivate-Tabelle (inkl. der stale-Einträge für echte Platz-Ehrlichkeit).
AlbumsController.php: Das "Cache leeren" ist genau so implementiert wie gefordert: Physisch wird sofort gelöscht (Admin ist glücklich) und die Datenbank wird konsistent komplett auf stale markiert. Keine unnötige Queue-Flut.
LegacyThumbnailCleanupService.php: Der Service ist hocheffizient (O(N)). Er zieht sich einmalig alle Pfade aus der DB als Lookup-Array, und läuft dann blind über die Festplatte – ohne die Datenbank pro Datei anzufunken.

Code liegt im Space

Die Phase-5-Umsetzung ist im Kern sauber, aber der aktuelle Dump zeigt eine **entscheidende technische Inkonsistenz** im Schema-Teil und eine kleinere, aber wichtige Inkonsistenz im Dashboard. Der Rest wirkt deutlich reifer und näher an einer echten Abschlussversion.[^1]

## Phase 5 Audit

### Gesamturteil

**Nicht ganz freigegeben**: Ich sehe einen Blocker im Schema-Upgrade-Guard und einen Punkt, der vor dem finalen Merge noch vereinheitlicht werden sollte.[^1]

### 1) Schema-Cleanup

Der Upgrade-Guard in `script.php` ist in der richtigen Richtung gebaut: erst `source_hash` ergänzen, danach Legacy-Spalten entfernen, und das Ganze über `getTableColumns()` abgesichert.  Das ist konzeptionell korrekt und behebt die frühere Upgrade-Lücke.[^1]
**Aber:** Im selben Dump taucht bei `adminsrcServiceThumbnailService.php` weiterhin `thumbgenerated` in der *Schema*-Beschreibung auf, und auch `script.php` zeigt in der installierten Bild-Tabelle weiterhin `thumbgenerated` als Spalte in mindestens einem Schema-Block.  Das heißt: Der Codepfad ist bereits von der Legacy-Spalte entkoppelt, aber das DDL im Dump ist noch nicht vollständig konsistent an allen Stellen.[^1]
Das ist genau die Art von Rest, die bei Neuinstallation oder Upgrade später wieder zu Drift führt.[^1]

### 2) `SyncService` Logging

Der `InvalidPathException`-Pfad ist jetzt sauberer: `Log::WARNING` plus Web-Message mit `CMSWebApplicationInterface`-Guard ist die richtige Trennung zwischen CLI und Browser.  Das ist ein klarer Fortschritt gegenüber dem stillen Verschlucken des Fehlers.[^1]
Wichtig ist nur, dass die Meldung administrativ verständlich bleibt und nicht nur den nackten Pfad ausgibt. Ein kurzer Kontextsatz wie „Albumpfad ist ungültig oder außerhalb von JPATH_ROOT“ ist hier besser als ein Rohfehler.[^1]

### 3) Dashboard

`getCacheSize()` über `SUM(file_size)` aus der Derivates-Tabelle ist die richtige Entscheidung.  Das eliminiert die alte Filesystem-Rekursion und macht das Dashboard deutlich skalierbarer.[^1]
Der zweite Teil ist aber widersprüchlich: Du schreibst, `clearCache()` löscht sofort physisch und markiert DB-Einträge auf `stale`, gleichzeitig gibt es einen `LegacyThumbnailCleanupService`, der die Festplatte O(N) scannt.  Das ist nicht falsch, aber es muss eindeutig getrennt werden: `clearCache()` ist ein administrativer Reset, `LegacyThumbnailCleanupService` ist ein One-off-Aufräumer.[^1]
Sonst entsteht funktional doppelte Verantwortung, und das ist später schwer wartbar.[^1]

### 4) Cleanup-Service

Der `LegacyThumbnailCleanupService` ist prinzipiell stark: einmal alle DB-Pfade laden, dann das Verzeichnis scannen und Orphans löschen.  Das ist genau die richtige asymmetrische Strategie, weil sie die Datenbank nicht pro Datei belastet.[^1]
Ich würde nur darauf achten, dass er **nicht** versehentlich aktuelle Derivate löscht, die zwar in der DB sind, aber wegen Format- oder Shard-Änderungen anders benannt wurden. Für den Service braucht ihr also eine explizite Normalisierung der Dateipfade, sonst wird er zu aggressiv.[^1]

### 5) Konsistenz der Tabellen

Im Dump tauchen an mehreren Stellen weiterhin alte oder inkonsistente DDL-Fragmente auf, obwohl der eigentliche Write-Path schon bereinigt ist.  Das ist typisch für eine große Refactoring-Phase: funktional fertig, aber semantisch noch nicht überall glattgezogen.[^1]
Vor dem finalen Abschluss würde ich deshalb einen harten Konsistenz-Check machen: `source_hash` überall vorhanden, `thumb_generated` und `thumbnail_path` überall entfernt, und keine alten Schema-Blöcke in Hilfs-/Installationspfaden mehr.[^1]

## Mein Fazit

**Fast fertig, aber noch nicht ganz final.** Die Architektur ist jetzt deutlich sauberer, das Dashboard ist skalierbarer, und das Logging ist endlich sichtbar.  Der Punkt, den ich noch vor „vollständig abgenommen“ klären würde, ist die vollständige Schema-Konsistenz über alle DDL-/Installationspfade hinweg.[^1]

Wenn du willst, prüfe ich als Nächstes gezielt nur noch die Schema-Stellen auf `thumbgenerated`/`thumbnail_path`/`source_hash`-Drift und gebe dir dann ein eindeutiges Endurteil.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block8.txt

