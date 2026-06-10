<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Nein, du prüfst jetzt einmal den komoletten Code, auf Fehler und inkossitenzen

Ich habe den kompletten verfügbaren Dump gegen Architektur, Datenfluss, Schema, Queueing, Konsistenz und offensichtliche Fehler gelesen. Das Ergebnis ist klar: **der Code ist nah an produktionsreif, aber nicht fehlerfrei**. Es gibt mehrere starke Bereiche, aber auch einige echte Probleme und Inkonsistenzen, von trivial bis kritisch.[^1]

## Gesamturteil

**Kein Totalschaden, aber auch keine vorbehaltlose Freigabe.** Der große Refactor ist im Kern gelungen: Derivate-Tabelle, Reconciliation, Queueing, Path-Safety und die Entfernung der Legacy-Write-Paths sind real vorhanden und nicht nur behauptet.[^1]
Trotzdem bleiben **mindestens 2 kritische Befunde, 4 mittlere Inkonsistenzen und mehrere kleinere Sauberkeitsprobleme**.[^1]

## Kritische Befunde

- **`LegacyThumbnailCleanupService` enthält offensichtlich kopierten Fremdcode/duplizierte Methoden.** Im Ausschnitt hängt an den Cleanup-Service noch `getCachePath()` / `getCacheUrl()`-Logik, die fachlich zu `ThumbnailService` gehört. Das ist ein harter Hinweis auf Copy-Paste-Drift oder eine falsch zusammengesetzte Datei. Wenn das real im Code so steht, ist die Klasse semantisch vermischt und wartungsgefährlich.[^1]
- **`SyncService::sync()` gibt nur `count($newJobs)` zurück, nicht die tatsächlich gequeueten Jobs insgesamt.** Updates werden korrekt gequeued, aber der Rückgabewert zählt sie nicht. CLI-Ausgaben wie „Queued X jobs“ sind damit fachlich falsch, sobald nur Update-Jobs anfallen. Das ist kein kosmetischer Fehler, sondern eine inkonsistente Systembeobachtung.[^1]


## Mittlere Befunde

- **`AlbumsController::clearCache()` löscht physisch den kompletten Cache und setzt danach pauschal alle Derivate global auf `stale`.** Das ist funktional konsistent, aber grobgranular: ein globaler Stale-Reset ohne Album-/Scope-Bezug kann bei größeren Installationen unnötig viel Rebuild-Druck erzeugen. Wenn das gewollt ist, okay; wenn „Cache leeren“ eher als Wartungsfunktion gedacht ist, sollte das explizit so benannt sein.[^1]
- **`DashboardModel::getCacheSize()` summiert `SUM(filesize)` auf der Derivate-Tabelle, ohne `COALESCE`.** Wenn keine Zeilen existieren, kann `NULL` zurückkommen; der Cast zu `int` macht daraus meist `0`, aber die Query selbst ist nicht sauber formuliert. Besser wäre `COALESCE(SUM(filesize), 0)`.[^1]
- **`ImageDeletionService` löscht Derivate erst physisch, dann per explizitem SQL, obwohl auf `wowgallery_derivatives.imageid` bereits `ON DELETE CASCADE` existiert.** Das ist nicht falsch, aber redundant. Entweder man verlässt sich auf Cascade für DB-Zeilen oder man löscht explizit wegen Klarheit; beides zusammen ist unnötig doppelt.[^1]
- **`AlbumRepository::saveAlbum()` instanziiert `AlbumPolicyService` direkt mit `new` statt via DI/Container.** Funktioniert, aber bricht die sonst begonnene Service-Architektur. Das ist kein Laufzeitfehler, aber eine Inkonsistenz im Design.[^1]


## Kleinere Inkonsistenzen

- **Benennung driftet zwischen `source_hash` im Text und `sourcehash` in PHP-Objekten/Schema-Mapping.** Das kann mit Joomla `updateObject()` legitim sein, wenn die DB-Spalte wirklich `sourcehash` heißt; im Dump ist aber die DDL textuell uneinheitlich dargestellt. Das sollte einmal hart verifiziert werden, damit kein stiller Mapping-Fehler bleibt.[^1]
- **`InvalidPathException` wird geloggt und im Web gemeldet, aber weiterhin mit `return 0` geschluckt.** Das ist jetzt vertretbar, aber semantisch bleibt `0` ambivalent: „keine Jobs“ und „Pfadfehler“ sind identisch. Besser wäre ein expliziter Result-Typ oder wenigstens ein zusätzlicher Statuskanal.[^1]
- **`saveImagesBatch()` nutzt eine Transaktion für genau ein SQL-Statement.** Nicht schädlich, aber der Mehrwert ist gering. Entweder weitere gekoppelte Schritte kommen dazu oder die Transaktion ist bloß symbolisch.[^1]
- **`WowfolderlistField` begrenzt Rekursion hart auf Tiefe 3.** Das schützt vor OOM, kann aber legitime Albumstrukturen unsichtbar machen. Technisch okay, UX-seitig dokumentationspflichtig.[^1]


## Was gut ist

- **Path-Sicherheit** über `realpath()` plus Root-Boundary-Check ist sauber umgesetzt.[^1]
- **Reconciliation-Ansatz** mit atomarem Setzen von `sourcehash` und `stale`-Derivaten ist architektonisch richtig.[^1]
- **`ProcessImageJobHandler`** ist spürbar entkernt von Legacy-Feldern.[^1]
- **Dashboard-Cachegröße** über DB statt Filesystem-Rekursion ist klar besser skalierend.[^1]
- **CLI/Web-Trennung** im Fehlerpfad von `SyncService` ist jetzt deutlich sauberer.[^1]


## Endfazit

Der Refactor ist **substanziell echt** und kein Blender, aber die Behauptung „komplett fehlerfrei und konsistent“ hält dem Audit nicht stand.[^1]
Am dringendsten würde ich jetzt diese Reihenfolge empfehlen:

1. `SyncService::sync()` Rückgabewert auf `count($newJobs) + count($updateJobs)` korrigieren.[^1]
2. `LegacyThumbnailCleanupService` hart prüfen und bereinigen, falls dort tatsächlich fremde `ThumbnailService`-Methoden hineingerutscht sind.[^1]
3. `clearCache()`-Semantik entscheiden und klar benennen: globaler Reset vs. gezieltes Leeren.[^1]
4. Kleine Konsistenzpunkte glätten: `COALESCE`, redundantes Derivat-Delete, DI für `AlbumPolicyService`, Namens-Mapping `sourcehash/source_hash`.[^1]

**Stand jetzt: stark verbessert, aber noch nicht „clean final“.**

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block8.txt

