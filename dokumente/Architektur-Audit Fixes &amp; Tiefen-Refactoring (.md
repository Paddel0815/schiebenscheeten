<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Architektur-Audit Fixes \& Tiefen-Refactoring (Stand 3.7 -> Zielarchitektur)

Dieses Dokument enthält den maximal detaillierten, methodengenauen Umsetzungsplan für alle Befunde aus der Tiefenanalyse. Ziel ist es, das System aus der hybriden "Übergangsphase" (Legacy vs. Neumodell) in eine saubere, architektonisch beruhigte Endfassung zu überführen, bevor Block 4 (Galerie-Logik) startet.
User Review Required
WARNING
Dies ist ein massives Refactoring der Kernkomponenten. Es wird die Art und Weise, wie Bilder synchronisiert, gelöscht und verarbeitet werden, tiefgreifend umstrukturieren. Bitte das gesamte Dokument prüfen.
Wichtigste Entscheidungen für dich zur Freigabe:
Die Legacy-Felder (thumbnail_path, thumb_generated) fliegen restlos aus der DB.
SyncService wird aufgespalten und ist kein "God-Service" mehr.
Die Queue bekommt eine harte Idempotenz via dedupe_key.
Darf ich mit dieser massiven Umstrukturierung beginnen?

1. Alt-Thumbnail-Modell stilllegen (DB \& Model Layer)
Das Ziel ist die absolute Entfernung doppelter Wahrheiten. wowgallery_derivatives wird zur einzigen Source of Truth.
[MODIFY] admin/sql/install.mysql.utf8.sql
Tabelle \#__wowgallery_images: Drop der Spalten thumbnail_path und thumb_generated.
Tabelle \#__wowgallery_sync_queue: Hinzufügen von dedupe_key (CHAR 64, UNIQUE), claimed_until (DATETIME).
Tabelle \#__wowgallery_derivatives: Hinzufügen von Indizes auf status und (image_id, status).
[MODIFY] admin/src/Model/ImageModel.php \& admin/src/Dto/ImageDto.php \& admin/tmpl/image/edit.php
thumbnail_path und thumb_generated aus den DTOs entfernen.
Validierung und Speicherung für thumbnail_path in ImageModel::save() entfernen.
Speicherung der Tags in ImageModel::save() transaktional absichern (innerhalb der DB-Transaktion des Haupt-Updates).
Das XML-Formular admin/forms/image.xml um das Feld thumbnail_path erleichtern.
[MODIFY] site/src/Service/RenderService.php \& site/src/ViewModel/MediaViewModel.php
Fallback-Logiken für thumb_generated === 0 oder thumbnail_path komplett entfernen.
MediaViewModel liefert strikt nur URLs von Derivaten mit Status ready aus. Andernfalls wird ein sauberer (visueller) Fallback oder Platzhalter gerendert.
2. Queue-Struktur \& SyncQueueRepository
Die Queue muss absolut ausfallsicher, idempotent und robust gegen Race-Conditions werden.
[MODIFY] admin/src/Repository/SyncQueueRepository.php
addJobsBatchExtended():
Vor dem Insert wird für jeden Job ein Hash generiert: SHA256(album_id + job_type + filename). Dies wird der dedupe_key.
Die Datenbank erhält einen INSERT IGNORE (oder eine ON DUPLICATE KEY UPDATE Logik), um das mehrfache Einreihen desselben Jobs bei unglücklichen Discovery-Läufen physikalisch zu verhindern.
getPendingJobs():
Berücksichtigt zusätzlich retry_after <= NOW().
Ersetzt die einfache started_at Logik durch ein echtes Lease-Modell: claimed_until = NOW() + 5 Minutes. Jobs, deren Lease abgelaufen ist, können neu geclaimt werden.
Payload-Strukturierung: Statt freiem JSON wird eine strikte Struktur erwartet (z.B. Typisierung auf image_id, filename, operation).
3. Aufspaltung des God-Commands SyncImagesCommand
Der CLI-Worker darf keine Business-Entscheidungen (wie Discovery) mehr direkt orchestrieren. Er ist nur noch Dispatcher.
[MODIFY] admin/src/Console/SyncImagesCommand.php
Aufspaltung von processJob() in separate Handler-Methoden:
handleDiscoverAlbumJob(object \$job)
handleForceRebuildJob(object \$job)
handleProcessImageJob(object \$job)
Discovery-Delegation: handleDiscoverAlbumJob() führt nicht mehr den rekursiven SyncService::sync() aus, sondern ruft einen dedizierten, transaktionalen Discovery-Service auf.
Thumbnail-Generierung: Nach der Generierung im handleProcessImageJob() wird nicht mehr thumb_generated = 1 geschrieben. Der ThumbnailService schreibt stattdessen das Derivat in wowgallery_derivatives mit status = 'ready'.
4. Refactoring des SyncService
Der SyncService bündelt zu viele Domänen. Er wird in spezialisierte Klassen aufgeteilt.
[NEW] admin/src/Service/AlbumFilesystemScanner.php
Übernimmt nur die Funktion scanFolder() und vergleicht das Dateisystem. Gibt nur Listen von Dateinamen zurück.
[NEW] admin/src/Service/AlbumReconciliationService.php
Ersetzt die Kernaufgabe des alten SyncService.
Nimmt die Liste aus dem Scanner und den aktuellen DB-Stand.
Führt sofort die DB-Inserts/Updates für neue und geänderte Bilder durch.
Erstellt als Resultat ImageDelta-Objekte, die dann in die Queue als reine process_image Jobs (zum Berechnen der Derivate) gegeben werden.
[NEW] admin/src/Service/AlbumMetaUpdater.php
Übernimmt die isolierte Aufgabe, den image_count zu berechnen, nicht mehr gefundene Bilder auf published = 0 zu setzen und das last_sync Datum zu aktualisieren.
[NEW] admin/src/Service/StoragePathResolver.php
Übernimmt die sichere Zusammenstellung und Validierung von absoluten Pfaden (z.B. aus folder_path und filename). Verhindert Path-Traversal und rohe String-Konkatenation im Worker.
[MODIFY] admin/src/Service/SyncService.php
Wird zum reinen Facade/Coordinator für diese neuen Services, oder komplett aufgelöst.
5. Delete- \& Cache-Logik auf Derivate umstellen
Heuristiken für Dateipfade beim Löschen werden eliminiert.
[MODIFY] admin/src/Service/ImageDeletionService.php
deleteImages():
Sucht zuerst über DerivativeRepository alle Derivate (file_path) zu den betroffenen image_ids in der Datenbank.
Löscht die Derivat-Datensätze aus der DB (bzw. lässt dies durch CASCADE passieren, wenn das Image gelöscht wird).
Führt File::delete() ausschließlich für die Pfade aus, die in der DB registriert waren. Kein "Raten" von alten Naming-Conventions mehr.
Legacy Cleanup: Die Reste alter Naming-Conventions werden in einen einmaligen LegacyThumbnailCleanupService ausgelagert.
[MODIFY] admin/src/Controller/AlbumsController.php
clearCache():
Löscht nicht mehr den globalen Cache-Ordner pauschal ab.
Markiert stattdessen über das DerivativeRepository alle betroffenen Derivate als stale (oder deleted), was zu einer geordneten Neuerzeugung führt.
ACL-Härtung: Hinzufügen von strengen core.manage oder core.edit ACL-Checks an Endpunkten wie queueStatus(), retryJob(), und clearCache().
Command-Auslagerung: Refactoring großer Controller-Methoden in einen AlbumCommandService.
6. Zentralisierung der ViewModel-Abfragen
UI-Code darf keine Infrastruktur-Klassen mehr manuell "zusammenbauen".
[NEW] site/src/Service/MediaViewModelFactory.php
Erzeugt sauber injizierte MediaViewModel-Instanzen, ohne dass der Caller (wie ein Admin-Feld) Repositories und "Fake-Settings" initialisieren muss.
[MODIFY] admin/src/Field/CoverPickerField.php
Bezieht seine Bild-Thumbnails nicht mehr über manuell konfigurierte Repositories und Settings, sondern nutzt die MediaViewModelFactory.
URL-Routing und Normalisierung erfolgt zentral im ViewModel, nicht im HTML-Generator des Felds.
7. AlbumRepository, Policy-Kapselung \& Dashboard
Die Geschäftslogik muss aus dem Persistence-Layer raus, und Performance-Hacks müssen bereinigt werden.
[NEW] admin/src/Service/AlbumPolicyService.php
Übernimmt Passwort-Hashing, Smartfilter-Validierung und Security-Regeln beim Speichern eines Albums.
[MODIFY] admin/src/Repository/AlbumRepository.php
saveAlbum() wird von der Policy-Logik befreit und beschränkt sich auf reines DB-Insert/Update der vorbereiteten DTOs.
saveImagesBatch() erhält Transaktionsklammern und saubere Validierung (anstatt manueller CASE-Statements für hunderte Felder).
[MODIFY] admin/src/Model/DashboardModel.php
getCacheSize(): Traversiert nicht mehr rekursiv das Dateisystem (was auf großen Servern extrem teuer ist). Die Größe wird stattdessen performant über ein SUM(file_size) aus \#__wowgallery_derivatives berechnet.
Das Job-Dashboard wird um Informationen wie attempt_count, last_error_at und retry_after erweitert, um mehr operative Transparenz zu schaffen.
Verification Plan
Vollständiger Schema-Rollout: Nach der Anpassung darf das Frontend nicht kaputtgehen. Bilder ohne Derivate müssen entweder gar nicht oder als konfigurierter Platzhalter laden.
Sync-Flow Test: Upload neuer Bilder -> Sync im Backend drücken -> Queue wird durch CLI verarbeitet.
Idempotenz Test: Mehrfaches Drücken von Sync darf nicht zu tausenden redundanten Jobs für dasselbe Bild führen.
Delete Test: Löschen eines Bildes im Backend entfernt exakt die in der DB registrierten Derivate, aber nicht das Originalbild.

Der Gemini-Plan ist in der **Stoßrichtung überwiegend richtig**, aber in der vorliegenden Form noch nicht freigabereif. Er löst viele echte Probleme — Single Source of Truth für Derivate, harte Queue-Idempotenz, Zerlegung von `SyncImagesCommand`, Entfernen der Legacy-Felder, ACL-Härtung — aber er enthält auch mehrere riskante Verkürzungen, vor allem bei Migration, Queue-Semantik, DB-Rollout und der Reihenfolge der Umbauten.[^1]

## Was richtig ist

Die Entscheidung, `thumbnailpath` und `thumbgenerated` als doppelte Wahrheiten zu beenden, ist architektonisch korrekt, weil `wowgalleryimages` diese Felder aktuell noch parallel zu `wowgalleryderivatives` führt und genau daraus Inkonsistenzen entstehen. Ebenso ist die Forderung richtig, dass Frontend- und Admin-Rendering nur noch über Derivatstatus wie `ready` gehen und nicht mehr über Legacy-Fallbacks.[^1]

Auch die geplante Härtung der Queue geht in die richtige Richtung: Das aktuelle `SyncQueueRepository` dedupliziert `syncalbum` und `forcerebuild` nur grob und `addJobsBatchExtended()` fügt Bildjobs ohne harte Idempotenz ein, während `getPendingJobs()` zwar `FOR UPDATE SKIP LOCKED` und Fallback-Claiming kennt, aber noch kein Lease-Modell mit `claimed_until` besitzt. Die Aufspaltung von `SyncImagesCommand::processJob()` ist ebenfalls zwingend, weil diese Methode derzeit Discovery, Rebuild, Dateizugriff, DB-Upsert und Thumbnail-Erzeugung mischt.[^1]

Die Service-Zerlegung des alten `SyncService` ist fachlich sinnvoll, weil der bestehende Sync-Lauf aktuell Scan, Delta-Erkennung, Queueing, Unpublish, Cover-Autoselektion und Album-Meta in einer Klasse vereint. Ebenso ist die Kritik an `ImageDeletionService` korrekt, weil dort Dateipfade noch heuristisch aus Dateinamen und Legacy-Namenskonventionen zusammengesetzt werden, obwohl bereits eine Derivat-Tabelle vorhanden ist.[^1]

## Was gefährlich ist

Der größte Fehler im Gemini-Plan ist die Aussage, dass die Legacy-Felder „restlos“ aus der DB fliegen sollen, **ohne eine explizite Migrationsphase mit vollständiger Read-Path-Umstellung und Datenverifikation davor**. Im aktuellen Stand lesen und schreiben mehrere Codepfade diese Felder noch direkt: `ImageDto` enthält `thumbgenerated`, `ImageModel::save()` validiert `thumbnailpath`, `admin/forms/image.xml` hat das Feld, `admin/tmpl/image/edit.php` nutzt es für Videos, und `ImageDeletionService` liest `thumbnailpath` weiterhin aktiv aus `wowgalleryimages`. Ein sofortiger DB-Drop würde daher sehr wahrscheinlich Admin-Views und Löschlogik brechen.[^1]

Zweiter schwerer Punkt: Die vorgeschlagene Dedupe-Formel `SHA256(album_id + job_type + filename)` ist für einige Jobtypen zu grob und für andere zu eng. Im aktuellen System gibt es mindestens `syncalbum`, `forcerebuild` und bildbezogene Jobs mit Payload-JSON; wenn später `operation`, `image_id`, `variant`, `force`, `sourcehash` oder Format dazukommen, kollidieren Jobs mit demselben Dateinamen semantisch, obwohl sie fachlich verschieden sind. Eine belastbare `dedupe_key` muss auf **normalisiertem Payload + Jobtyp + Album + semantischer Operation** basieren, nicht nur auf `filename`.[^1]

Dritter Punkt: `claimed_until` ist richtig, aber der Plan unterschätzt die Komplexität des Claim-Modells. Das aktuelle Repository nutzt entweder `FOR UPDATE SKIP LOCKED` oder einen Fallback mit temporärem `workerid`; ein Lease-Modell muss sauber definieren, wann ein Job von `processing` zurück in einen reclaimbaren Zustand fällt, wie `attemptcount`, `retryafter`, `claimedat`, `startedat`, `finishedat` und `workerid` zusammenwirken und was bei halb verarbeiteten Jobs passiert. Nur `claimed_until` hinzuzufügen reicht nicht.[^1]

Vierter Punkt: `AlbumReconciliationService` soll laut Gemini „sofort die DB-Inserts/Updates“ für neue und geänderte Bilder durchführen und daraus `ImageDelta`-Objekte ableiten. Das ist grundsätzlich okay, aber nur dann, wenn **Derivative-Staleness** im selben fachlichen Modell sauber markiert wird. Der aktuelle Code hat bereits `sourcehash` in `wowgalleryimages` und `wowgalleryderivatives`, plus `markDerivativesStale()`. Wenn neue Hashes erkannt werden, müssen Derivate deterministisch auf `stale` oder `pending` gesetzt werden, sonst bleibt nach einer Discovery der DB-Zustand „neu“, während alte Renditions noch als `ready` herumliegen.[^1]

Fünfter Punkt: Die vorgeschlagene Änderung von `clearCache()` auf „alle Derivate stale markieren“ ist besser als globales Löschen, aber noch zu grob beschrieben. Im aktuellen Controller löscht `clearCache()` pauschal `media/com_wowgallery/cache`; ein Ersatz muss exakt festlegen, ob `stale` albumbezogen, global, imagebezogen oder variantbezogen gesetzt wird und wie der Worker danach geordnet regeneriert. Ohne diese Prozessdefinition entsteht nur ein neuer weicher Inkonsistenzzustand.[^1]

Sechster Punkt: `DashboardModel::getCacheSize()` per `SUM(filesize)` aus `wowgalleryderivatives` zu berechnen ist im Prinzip richtig, aber nur wenn `filesize` konsistent gepflegt wird und orphaned Files ausgeschlossen sind. Der aktuelle Code zählt tatsächlich die physisch vorhandenen Dateien im Cache-Verzeichnis; eine reine DB-Summe kann also operativ „schön“, aber falsch sein, wenn Filesystem und DB auseinanderlaufen.[^1]

## Was fehlt

Am gravierendsten fehlt dem Plan eine **explizite Phasenreihenfolge mit Kompatibilitätsfenster**. Ihr könnt nicht gleichzeitig DB-Felder droppen, Read-Paths umstellen, Worker umbauen und Delete-Logik neu verdrahten, ohne dazwischen jeweils einen lauffähigen Zwischenzustand zu definieren. Im aktuellen Code gibt es zu viele Legacy-Zugriffe, um den Umbau als Einzelschlag sicher zu machen.[^1]

Es fehlt außerdem ein sauberer Plan für die **Installer-/Migrationsebene**. Im vorliegenden Code gibt es `script.php` mit `ensureTables()` sowie SQL-Installskripte; ein harter Schema-Umbau braucht Update-SQL oder Installer-Migrationen, nicht nur Änderungen an `install.mysql.utf8.sql`, sonst werden bestehende Instanzen nicht korrekt migriert.[^1]

Weiterhin fehlt eine Entscheidung zur **Video-Sonderbehandlung**. Das Backend-Template `admin/tmpl/image/edit.php` verwendet bei Videos explizit `thumbnailpath` für Poster-Rendering. Wenn das Feld entfällt, braucht ihr eine neue Quelle für Video-Poster-Derivate oder eine klare Übergangslogik; sonst verliert der Admin-Preview für Videos sofort Funktionalität.[^1]

Außerdem fehlt eine klare Entscheidung, ob `wowgalleryderivatives` wirklich nur einen Datensatz pro `imageid + varianttype` haben soll, obwohl die Tabelle auch `format` enthält. Aktuell ist der Unique Key nur `(imageid, varianttype)`; Gemini möchte Status-/Read-Path-Härtung, adressiert aber dieses Modellproblem nicht. Wenn ein Bild später mehrere Formate pro Variante tragen soll, ist das Schema falsch; wenn genau ein Format zulässig ist, muss `format` als feste Policy behandelt werden.[^1]

## Bessere Reihenfolge

Die sichere Reihenfolge wäre **nicht** „DB sofort bereinigen“, sondern:

1. **Read-Paths zuerst vereinheitlichen**: `RenderService`, `MediaViewModel`, `CoverPickerField`, Admin-Preview und Delete-Logik müssen vollständig auf `DerivativeRepository` umgestellt werden, während Legacy-Felder noch existieren. So entsteht ein lauffähiger Zustand, in dem alte Spalten nicht mehr gebraucht, aber noch toleriert werden.[^1]
2. **Queue- und Worker-Modell härten**: `dedupe_key`, `claimed_until`, Payload-Normalisierung, `getPendingJobs()` mit Lease-Regeln, Zerlegung von `SyncImagesCommand`, saubere Jobtypen und Staleness-Übergänge einführen. Erst wenn die Verarbeitung stabil ist, lohnt sich das Entfernen alter Zustandsfelder.[^1]
3. **Reconciliation sauber extrahieren**: `AlbumFilesystemScanner`, `AlbumReconciliationService`, `AlbumMetaUpdater`, `StoragePathResolver` einführen und den alten `SyncService` auf Facade reduzieren.[^1]
4. **Legacy-Felder erst dann entfernen**, wenn kein Read-/Write-Pfad mehr darauf zugreift, inklusive Video-Preview, `ImageModel`, Form XML, Delete-Service und DTOs.[^1]
5. **Zum Schluss Schema-Cleanup**: Spalten drop, Legacy-Cleanup-Service einmalig ausführen, Dashboard auf DB-basierte Kennzahlen umstellen, globale Cache-Löschlogik entfernen.[^1]

## Mein Urteil zur Freigabe

Inhaltlich ist der Plan **zu etwa 70–80% richtig**, aber für eine sofortige Freigabe noch zu aggressiv formuliert. Besonders die Formulierungen „restlos aus der DB“, „Drop der Spalten“ und die knappe Dedupe-Definition würden in dieser Form zu früh zu viel zerstören.[^1]

Meine Empfehlung wäre deshalb:
**Ja zur Umstrukturierung, aber nein zur Freigabe in der aktuellen Reihenfolge und Detailtiefe.** Zuerst muss der Plan in eine migrationssichere 3-Phasen-Roadmap umgeschrieben werden: kompatibler Zwischenzustand, stabile Queue/Worker-Schicht, dann Schema-Cleanup.[^1]

Die drei zwingenden Korrekturen am Gemini-Plan wären:

- Legacy-Felder erst nach vollständiger Read-/Write-Entkopplung droppen.[^1]
- `dedupe_key` aus normalisiertem semantischem Payload statt nur `album_id + job_type + filename` bilden.[^1]
- Für `claimed_until`, `stale`, `retryafter` und Derivat-Regeneration einen vollständigen Zustandsautomaten definieren.[^1]

Wenn du willst, formuliere ich dir daraus jetzt die **korrigierte Freigabefassung als 3-Phasen-Umbauplan**, so dass du Gemini oder Codex eine präzisere, risikoärmere Umsetzungsvorgabe geben kannst.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

