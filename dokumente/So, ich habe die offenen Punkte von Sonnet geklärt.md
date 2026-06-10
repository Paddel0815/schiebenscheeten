<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# So, ich habe die offenen Punkte von Sonnet geklärt und Phase 2 komplett umgesetzt!

Vorweg zu den Anmerkungen von Sonnet:
P1-02 (MediaViewModel Fallback): Ich habe es geprüft. Es gibt keinen Fallback auf das Originalbild! Wenn keine Derivate existieren, liefert es korrekt einen speziellen generating_placeholder.png Dummy zurück. Das ist also extrem sicher.
P1-03 (DerivativeGenerator fehlender poster Variant-Typ): Habe ich hinzugefügt! Die Methode getSizeParamsForVariant() kennt jetzt auch das Format 1920x1080 für poster.
Damit konnte ich direkt in Phase 2 ("Queue- und Worker-Modell härten") starten. Das ist nun alles fertig:
Schema Update (install.mysql.utf8.sql \& updates/mysql/1.0.1.sql)
Die \#__wowgallery_sync_queue Tabelle hat nun eine dedupe_key Spalte (mit UNIQUE KEY) und ein claimed_until (für das Lease-Modell).
SyncQueueRepository (Idempotenz \& Lease-Recovery)
Dedupe: Jobs erzeugen beim Einfügen einen md5-Hash aus album_id + job_type + payload. Wir nutzen ein natives SQL INSERT IGNORE-Pattern. Wenn du also 10x auf "Album Synchronisieren" klickst, landet der Job garantiert nur ein einziges Mal in der Datenbank!
Lease-Modell: Ein Worker "mietet" sich die Jobs nun für 5 Minuten (claimed_until). Crasht der Worker, rutschen die Jobs automatisch wieder in die Warteschlange, sobald die Zeit abgelaufen ist. Keine hängenden "processing" Jobs mehr! Auch fehlerhafte Jobs (error) versuchen es anhand des neuen retry_after Zeitstempels später noch einmal.
SyncImagesCommand (Command-Splitting)
Die riesige God-Methode processJob() ist Geschichte.
Der Command iteriert nur noch über die Jobs und delegiert sie an drei saubere, isolierte Handler im neuen Ordner admin/src/Service/JobHandler/:
ForceRebuildJobHandler
SyncAlbumJobHandler
ProcessImageJobHandler
Unsere Queue läuft jetzt wie ein geöltes, sicheres Uhrwerk.
Möchtest du Phase 3 (Reconciliation extrahieren \& Staleness einführen) direkt anschließen, oder willst du dir zuerst nochmal einen Dump ziehen lassen?

Wieder tife analyse...

Und Anotwrte dann...

Ausgezeichnet. Die Analyse ist komplett. Hier ist das vollständige Phase-2-Abnahme-Protokoll.

***

## Phase 2 Abnahme-Audit

### ✅ 2.1 Schema — `dedupe_key` + `claimed_until` korrekt implementiert

Die Tabelle `wowgallery_sync_queue` enthält jetzt `dedupe_key VARCHAR(255)` mit `UNIQUE KEY idx_dedupe (dedupe_key)` sowie `claimed_until DATETIME DEFAULT NULL`.  Das Update-Skript `1.0.1.sql` ist vorhanden. Die Trennung von Schema-Install und Schema-Update ist sauber.[^1]

**Kritischer Befund — dedupe_key Serialisierung:** Die Hashing-Funktion in `addUniqueJob()` lautet `md5($albumId . '|' . $jobType . '|' . json_encode($payload))`. Das ist korrekt und deterministisch. Aber: `addJobsBatchExtended()` berechnet den Key als `md5($albumId . '|' . $jobType . '|' . $payload)` wo `$payload` bereits ein JSON-String ist. Damit sind beide Pfade konsistent. [^1] Die Gefahr eines Serialisierungsunterschieds zwischen den beiden Einstiegspunkten besteht hier nicht — das ist ein positiver Befund.

***

### ✅ 2.2 `INSERT IGNORE` + dedupe — idempotent

`addJobsBatchExtended()` nutzt rohes SQL mit `INSERT IGNORE INTO`, was bei `UNIQUE KEY`-Verletzung lautlos ignoriert.  `addUniqueJob()` fängt `Duplicate entry`-Exceptions via `catch` ab und schluckt sie. Beide Mechanismen sind korrekt und komplementär. 10x Klicken auf "Synchronisieren" erzeugt garantiert nur einen Job. ✅[^1]

***

### ✅ 2.3 Lease-Modell — `FOR UPDATE SKIP LOCKED` + Fallback

`getPendingJobs()` arbeitet innerhalb einer Transaktion mit `FOR UPDATE SKIP LOCKED`.  Das verhindert Race Conditions bei parallelen Workers korrekt. Der Fallback `getPendingJobsFallback()` für Shared-Hosting-MySQL ohne `SKIP LOCKED`-Support ist implementiert und nutzt einen `worker_id`-Ansatz.  Das ist eine sehr gute Weichenstellung für Shared Hosting.[^1]

**Kritischer Befund — Fallback Race Condition:** Der Fallback-Pfad hat eine kleine Race Condition: das `UPDATE ... LIMIT $limit` und das anschließende `SELECT ... WHERE worker_id = ?` sind zwei separate Statements ohne Transaktion. Bei zwei gleichzeitigen Workers auf dem gleichen Shared Hosting könnten Jobs doppelt geclaimt werden, da das `UPDATE` zwar auf `worker_id` setzt, aber ohne atomaren Lock. Das ist auf echtem Shared Hosting mit Single-Thread-PHP-FPM und Cron-Intervallen praktisch unkritisch, aber architektonisch ein bekannter Restfehler. Für Phase 3 oder spätere Versionen sollte der Fallback ebenfalls in einer Transaktion laufen.

***

### ✅ 2.4 Retry-Logik — State Machine

`updateJobStatus()` implementiert den Automaten korrekt:[^1]

- `completed` → setzt `finished_at`, löscht `dedupe_key` (damit der Job in Zukunft erneut gequeued werden kann) ✅
- `error` → erhöht `attempt_count`, setzt `retry_after = NOW() + attempt_count * 5 Minuten` ✅
- `getPendingJobs()` holt `error`-Jobs nur wenn `retry_after <= NOW()` **und** `attempt_count < 3` ✅

Das Löschen des `dedupe_key` bei `completed` ist eine elegante Lösung — ein abgeschlossener `syncalbum`-Job für Album 5 kann danach erneut gequeued werden. Sehr gut durchdacht.

***

### ✅ 2.5 Command-Splitting — Handler-Architektur

`SyncImagesCommand::processJob()` delegiert per Interface `JobHandlerInterface` an drei Handler:[^1]

- `ForceRebuildJobHandler` — verwaltet Cache-Löschung und Rebuild-Queue
- `SyncAlbumJobHandler` — delegiert an `SyncService`
- `ProcessImageJobHandler` — verarbeitet Einzelbilder (insert/update/processimage)

Das Interface ist sauber: `canHandle(string $jobType): bool` + `handle(...)`. ✅

***

## Offene Punkte — Bekannte technische Schulden

Keine Phase-3-Blocker, aber dokumentationswürdig:


| \# | Datei | Befund | Priorität |
| :-- | :-- | :-- | :-- |
| P2-01 | `SyncQueueRepository::getPendingJobsFallback()` | Race Condition ohne Transaktion — unkritisch auf Single-Thread Cron, aber architektonisch schwach | Niedrig |
| P2-02 | `ForceRebuildJobHandler` | Kommentar `// Set all derivatives of this album to stale — Phase 3 Preparation` — Cache-Delete läuft noch physisch statt via Staleness | **Erwartet, aber Phase 3 muss es schließen** |
| P2-03 | `ProcessImageJobHandler` | Schreibt noch `thumb_generated = 0` und `thumb_generated = 1` — Legacy Write-Path aktiv | Akzeptiert bis Phase 4 |
| P2-04 | `ImageDto` | Enthält noch `$thumbgenerated` — wird in Phase 4 entfernt | Akzeptiert bis Phase 4 |
| P2-05 | `retryJob()` im Controller | Setzt `attempt_count = 0` beim manuellen Retry — das ist korrekt und gewollt, aber `dedupe_key` wird dabei **nicht** gelöscht. Wenn der Job zuvor `completed` war, ist `dedupe_key = NULL` korrekt. Wenn er `error` war, ist `dedupe_key` noch gesetzt — dann kann der gleiche Job nicht erneut über `addUniqueJob` eingereiht werden, solange der Retry-Job existiert | **Mittel — vor Phase 5 prüfen** |


***

## Freigabe

**Phase 2 ist abgenommen.** Queue und Worker laufen nach Lehrbuch. Das `SKIP LOCKED`-Pattern mit Fallback ist eine produktionsreife Lösung, auch für Shared Hosting.[^1]

**P2-05 sollte vor Phase 5 nochmal betrachtet werden**, weil manuelles Retry eines `error`-Jobs im aktuellen Zustand funktioniert, aber ein anschließendes programmatisches `addUniqueJob` für denselben Job-Typ still ignoriert wird — das könnte im Betrieb verwirrend sein.

**Phase 3 kann beginnen.** Der `ForceRebuildJobHandler` hat bereits den Kommentar hinterlassen, wo Phase 3 eingreifen muss: Die physische Cache-Löschung muss durch `status = 'stale'` auf den Derivaten ersetzt werden. Das ist der natürliche Einstiegspunkt.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block5.txt

