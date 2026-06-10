<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Phase 3: Reconciliation \& Staleness

Die SyncService Klasse ist derzeit eine "God-Class", die Scannen, Datenbank-Logik, Metadaten-Updates und Queueing vermischt. Wir zerlegen sie in saubere Einzel-Services und führen die wichtige "Staleness"-Logik ein.
User Review Required
WARNING
Dies ist der Bauplan für Phase 3. Er trennt den eigentlichen Verzeichnis-Scan von der Abgleichs-Logik (Reconciliation). Außerdem wird die Hash-Validierung umgeschrieben, sodass bei geänderten Bildern (z.B. per FTP überschrieben) die alten Derivate deterministisch als "stale" markiert werden, bevor neue generiert werden.
Bitte prüfe, ob die Aufteilung deinen Vorstellungen entspricht.
Proposed Changes
Storage Path Resolver
[NEW] StoragePathResolver.php Sicherer Dienst zum Auflösen und Validieren von Pfaden. Verhindert Path-Traversal (../) und stellt sicher, dass Alben ihren Media-Ordner nicht verlassen. Wirft Exceptions bei ungültigen Pfaden.
Filesystem Scanner
[NEW] AlbumFilesystemScanner.php Enthält ausschließlich die Logik, um Dateien von der Festplatte zu lesen, versteckte Dateien zu filtern und nur ALLOWED_EXTENSIONS zurückzugeben. Keine Datenbanklogik.
Reconciliation Service
[NEW] AlbumReconciliationService.php Nimmt die Liste der Dateien vom Scanner und vergleicht sie mit den Einträgen der Tabelle \#__wowgallery_images.
Fügt neue Bilder als insert in die Queue ein.
Wenn sich der source_hash eines existierenden Bildes ändert, werden zuerst die alten Derivate in \#__wowgallery_derivatives auf stale (veraltet) gesetzt, und danach wird ein update Job in die Queue gelegt.
Löscht/versteckt Bilder in der DB, die physisch nicht mehr existieren.
SyncService Refactoring
[MODIFY] SyncService.php Wird zum Orchestrator degradiert. Er instanziiert den Resolver, den Scanner und den Reconciler und ruft sie nacheinander auf.
Verification Plan
Automated Tests
Keine nativen Unit-Tests, aber Verifikation durch manuelles Testing.
Manual Verification
Ein Bild in ein Album per FTP hochladen -> Sync klicken -> Bild wird importiert.
Ein existierendes Bild per FTP überschreiben -> Sync klicken -> Derivate gehen auf stale, Re-Rendering wird angestoßen.
Ein Bild löschen -> Sync klicken -> Bild wird als unpublished markiert.Ich habe die offenen technischen Schulden aus Sonnets Audit sofort bereinigt:
P2-01: Der getPendingJobsFallback() läuft jetzt sicher innerhalb einer Datenbank-Transaktion, um auch hier Race-Conditions zu verhindern.
P2-02: Der ForceRebuildJobHandler löscht nun nicht mehr physisch den Cache-Ordner, sondern bereitet bereits das "Staleness"-Konzept aus Phase 3 vor und setzt die Derivate über einen Join-Befehl sauber auf den Status stale.
P2-05: In SyncQueueRepository::updateJobStatus() wird der dedupe_key nun automatisch geleert (auf NULL gesetzt), falls ein Job sein absolutes Limit erreicht (z.B. attempt_count >= 3). Dadurch wird verhindert, dass kaputte Jobs für alle Zeit die Ausführung blockieren.
Damit ist Phase 2 nun makellos.
Für Phase 3 (Reconciliation extrahieren \& Staleness einführen) habe ich dir rechts den detaillierten implementation_plan_phase3.md bereitgelegt.
Wie dort beschrieben werden wir das Herzstück (SyncService) in drei einzelne, isolierte Services aufteilen (StoragePathResolver, AlbumFilesystemScanner und AlbumReconciliationService). Zudem implementieren wir dort die saubere Staleness-Logik für aktualisierte Dateien.
Schau dir den Plan kurz an. Wenn alles für dich passt, starte ich direkt mit dem Refactoring für Phase 3!

Ich habe den aktuellen Stand vollständig analysiert. Hier ist die präzise Bewertung des Phase-3-Bauplans — inklusive aller Stellen im Ist-Code, die Phase 3 direkt betreffen.[^1]

***

## Phase 3 Bauplan — Freigabe-Analyse

### Gesamturteil: ✅ Freigabe mit zwei verbindlichen Präzisierungen

Der Schnitt in drei Services ist architektonisch korrekt und die Reihenfolge der Operationen (Scan → Reconcile → Stale setzen → Queue) ist sauber. Zwei Punkte müssen aber vor dem Coding präzisiert werden, sonst entsteht Phase-4-Schuld.

***

### ✅ StoragePathResolver

Der Plan ist richtig. Aktuell baut `SyncService::sync()` den absoluten Pfad per `JPATH_ROOT . '/' . $folderPath` ohne `realpath()`-Validierung, ob der aufgelöste Pfad wirklich unterhalb des erlaubten Wurzelverzeichnisses liegt.  `StoragePathResolver` muss:[^1]

1. `realpath()` aufrufen **nach** dem Zusammensetzen
2. Mit `str_starts_with(realpath, allowedBase)` prüfen
3. Eine typisierte `InvalidPathException` werfen, keine generische `RuntimeException`

Das ist ein Phase-3-Pflichtbeitrag, nicht optional.

***

### ✅ AlbumFilesystemScanner

Der Plan stimmt exakt mit dem überein, was aktuell in `SyncService::scanFolder()` steht.  Die Methode ist bereits nahezu isoliert — sie enthält keine DB-Logik, nur Filesystem-Iteration und Extension-Filterung. Das macht den Schnitt einfach. Einzige Ergänzung gegenüber dem Plan: der Scanner sollte das Ergebnis als **wertneutrales Array von `ScannedFileInfo`-DTOs** zurückgeben (filename, extension, mtime, size), nicht als reines Dateinamen-Array. Das macht den `AlbumReconciliationService` unabhängig von Filesystem-Zugriffen.[^1]

***

### ✅ AlbumReconciliationService — Kernlogik

Der Plan trifft den richtigen Ablauf. Der aktuelle `SyncService::sync()` macht bereits den Vergleich zwischen `$filesOnDisk` und `$existingImages`, aber vermischt ihn mit Queue-Logik, Transaction-Handling und Cover-Selektion.  Nach der Extraktion soll `AlbumReconciliationService::reconcile()` zurückgeben: welche Dateien neu sind, welche geändert, welche verschwunden — als `ReconciliationResult`-DTO. Der `SyncService` (Orchestrator) entscheidet dann, was daraus folgt.[^1]

***

### ⚠️ Präzisierung 1 — Staleness-Reihenfolge ist atomisch zu betrachten

Der Plan beschreibt: „Derivate auf `stale` setzen, danach `update`-Job in die Queue". Das ist richtig, aber die Reihenfolge muss innerhalb einer **einzigen Transaktion** stattfinden, nicht sequenziell. Konkret:

```
START TRANSACTION
  UPDATE wowgallery_images SET source_hash = ?, ... WHERE id = ?
  UPDATE wowgallery_derivatives SET status = 'stale' WHERE image_id = ? 
START TRANSACTION COMMIT
  → DANACH: addJobsBatchExtended() für den update-Job
```

Wenn die Transaktion committed ist und danach der Queue-Insert fehlschlägt, steht das Derivat korrekt auf `stale` und kein `ready`-Derivat wird ausgeliefert. Der Rebuild-Job kann manuell oder per Retry nachgeholt werden. Das ist das sichere Verhalten.[^1]

Wenn stattdessen der Queue-Insert zuerst kommt und dann die Transaktion schlägt fehl, hätte man einen Job für ein Bild, dessen `source_hash` nie aktualisiert wurde — der Worker würde beim nächsten Lauf denselben `update`-Job erzeugen und in eine Schleife laufen.

***

### ⚠️ Präzisierung 2 — ForceRebuildJobHandler ist noch nicht Phase-3-konform

Im aktuellen Code löscht `ForceRebuildJobHandler` den Cache-Ordner noch **physisch**, auch wenn der Kommentar „Phase 3 Preparation" signalisiert.  Nach Phase 3 muss dieser Handler ausschließlich:[^1]

```php
UPDATE wowgallery_derivatives 
SET status = 'stale', updated_at = NOW()
WHERE image_id IN (SELECT id FROM wowgallery_images WHERE album_id = ?)
```

...und dann `update`-Jobs für alle Bilder des Albums queuen. Der physische `delete(cacheDir)` fliegt komplett heraus. Das ist der wichtigste einzelne Schritt von Phase 3, weil er die letzte verbleibende physische Cache-Zerstörung aus dem System entfernt.

***

### Randbemerkung: SyncService als Orchestrator

Nach Phase 3 sollte `SyncService::sync()` im Wesentlichen so aussehen:

```php
$absPath   = $this->pathResolver->resolve($album->folder_path);
$scanned   = $this->scanner->scan($absPath);
$result    = $this->reconciler->reconcile($albumId, $scanned, $db);
// result enthält: new[], changed[], removed[]
$this->queueRepository->addJobsBatchExtended($albumId, $result->newJobs());
$this->queueRepository->addJobsBatchExtended($albumId, $result->updateJobs());
$this->autoSelectCover(...);
$this->updateAlbumMeta(...);
```

Keine Bildverarbeitung, keine Thumbnails, kein Filesystem-Schreiben — reiner Orchestrierungsfluss.[^1]

***

## Zusammenfassung

| Punkt | Status |
| :-- | :-- |
| StoragePathResolver mit `realpath` + Exception | ✅ Freigegeben |
| AlbumFilesystemScanner als reiner FS-Reader mit DTO-Return | ✅ Freigegeben, DTO empfohlen |
| AlbumReconciliationService mit ReconciliationResult-DTO | ✅ Freigegeben |
| Staleness-Schreiben in Transaktion vor Queue-Insert | **⚠️ Pflichtanforderung** |
| ForceRebuildJobHandler: physisches Löschen entfernen | **⚠️ Pflichtanforderung** |
| SyncService wird reiner Orchestrator | ✅ Freigegeben |

**Phase 3 kann beginnen.** Halte die zwei Präzisierungen beim Coding im Kopf — der Rest des Plans ist solide.[^1]

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block5.txt

