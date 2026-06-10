<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Block 5: Administration (Import/Export)

Dieses Dokument beschreibt die Implementierung der Import- und Export-Funktionen für die WowGallery (Block 5).
Ziel
Sicherung und Wiederherstellung aller Galerie-Metadaten (Alben, Bilder, Tags und Verknüpfungen) als JSON-Datei. Dies ermöglicht Backups oder den Transfer von Galerie-Daten zwischen verschiedenen Umgebungen (z.B. Staging zu Produktion), ohne dass Bilder neu konfiguriert werden müssen.
IMPORTANT
User Review Required: Import-Logik Wie soll beim Import bei Konflikten (bereits existierende Alben/Bilder) vorgegangen werden?
Striker Backup-Restore (ID basiert): Datensätze werden stur anhand ihrer id überschrieben / eingefügt. Dies ist simpel, kann aber bei laufenden Systemen zu ID-Kollisionen führen.
Match by Path (Empfohlen): Alben werden anhand des folder_path (bzw. Titels bei Smart Alben) gematched. Bilder werden anhand ihres album_id + filename gematched. Fehlende werden neu angelegt (mit neuen IDs), existierende werden aktualisiert (Titel, Beschreibung, Status etc. überschrieben). Bitte gib kurz an, ob Match by Path für dich in Ordnung ist.
Proposed Changes
Controllers
[NEW] admin/src/Controller/ExportController.php
export() Methode, die alle relevanten Tabellen (\#__wowgallery_albums, \#__wowgallery_images, \#__wowgallery_tags, \#__wowgallery_image_tags, \#__wowgallery_smart_album_images) als JSON serialisiert und direkt als Download (wowgallery_backup_Ymd_His.json) an den Browser sendet.
[NEW] admin/src/Controller/ImportController.php
import() Methode, die den Datei-Upload entgegennimmt, das JSON parst und die DB entsprechend der gewählten Strategie (z.B. Match by Path) füllt bzw. aktualisiert.
Views \& Templates
[NEW] admin/src/View/Import/HtmlView.php
Eine dedizierte View für das Import-Formular.
[NEW] admin/tmpl/import/default.php
Simples Bootstrap-Formular mit einem Datei-Upload-Feld (type="file", accept .json) und Warnhinweisen bezüglich Überschreiben von Daten.
[MODIFY] admin/src/View/Dashboard/HtmlView.php
Toolbar ergänzen:
ToolbarHelper::link('index.php?option=com_wowgallery\&task=export.export', 'Export JSON', 'download');
ToolbarHelper::link('index.php?option=com_wowgallery\&view=import', 'Import JSON', 'upload');
Verification Plan
Export: Auf Button klicken und prüfen, ob eine valide .json Datei mit allen konfigurierten Alben, Bildern, und Tags erzeugt wird.
Import:
Test-Album in der DB ändern.
Zuvor gezogenes Backup importieren.
Prüfen, ob die ursprünglichen Titel/Beschreibungen wiederhergestellt wurden, ohne dass es zu doppelten Datensätzen kommt.

Sehr guter Plan. **Match by Path ist die einzig sinnvolle Strategie** — ich bestätige das ohne Vorbehalt. ID-basiertes Überschreiben wäre auf jedem Produktivsystem nach dem ersten Joomla-Update mit Auto-Increment-Kollisionen gefährlich. Match by Path ist Standard-Praxis für alle Transfer-Szenarien.

Hier ist das vollständige kritische Pre-Implementation-Review des Plans, bevor du anfängst zu coden:

***

## Block 5 — Pre-Audit: Import/Export

### Gesamturteil: ✅ Plan freigegeben — mit 4 Pflicht-Ergänzungen und 2 Architektur-Hinweisen


***

### ✅ Strategie-Bestätigung: Match by Path

Die Matching-Logik muss präzise definiert sein, bevor sie implementiert wird:


| Entität | Match-Kriterium | Fallback bei kein Match |
| :-- | :-- | :-- |
| Album (regulär) | `folder_path` | Neu anlegen mit neuer ID |
| Album (Smart) | `title` + `smart_filter` leer \& `folder_path` NULL | Neu anlegen mit neuer ID |
| Bild | `album_id` (nach Matching) + `filename` | Neu anlegen mit neuer ID |
| Tag | `slug` (Eindeutigkeit) | Neu anlegen mit neuer ID |
| `image_tags` Pivot | Bild-ID + Tag-ID (nach Matching) | Neu anlegen |
| `smart_album_images` Pivot | Smart-Album-ID + Bild-ID (nach Matching) | Neu anlegen |

**Kritisch:** Die Pivot-Tabellen müssen **nach** dem Matching der Eltern befüllt werden. Die Import-Reihenfolge ist daher zwingend: `albums → tags → images → image_tags → smart_album_images`.

***

### 🔴 Pflicht-Ergänzung \#1 — Atomare Transaktion für den gesamten Import

Der aktuelle Plan erwähnt keine Transaktion. Ein partiell fehlgeschlagener Import (z.B. Album importiert, aber 50% der Bilder schlagen fehl) hinterlässt die DB in einem inkonsistenten Halbzustand. Die gesamte Import-Logik **muss** in `$db->transactionStart()` / `commit()` / `rollback()` eingebettet sein. Das ist nicht optional.

```php
$db->transactionStart();
try {
    $this->importAlbums($data['albums'], $idMap);
    $this->importTags($data['tags'], $idMap);
    $this->importImages($data['images'], $idMap);
    $this->importPivots($data['image_tags'], $data['smart_album_images'], $idMap);
    $db->transactionCommit();
} catch (\Throwable $e) {
    $db->transactionRollback();
    throw $e;
}
```


***

### 🔴 Pflicht-Ergänzung \#2 — Export muss Passwort-Hashes **nicht** exportieren

Das Export-JSON enthält alle Spalten der `#__wowgallery_albums`-Tabelle — inklusive `password` (BCrypt-Hash). Beim Import in eine andere Umgebung ist das korrekt und erwünscht. **Aber:** Die JSON-Datei landet als Download auf dem Rechner des Users. Ein kompromittierter Hash ist ein Sicherheitsrisiko.

**Lösung:** Das Passwort-Feld im Export weglassen **oder** explizit mitexportieren mit einem `"password_is_hashed": true`-Flag, das der Importer versteht. Die einfachste sichere Lösung: Passwörter exportieren, aber im Export-JSON als `"password": "[PROTECTED]"` maskieren und beim Import ignorieren (Passwörter müssen nach einem Restore manuell neu gesetzt werden). Das muss im Import-Template als Hinweis dokumentiert sein.

***

### 🔴 Pflicht-Ergänzung \#3 — File-Upload-Validierung im `ImportController`

Der Plan beschreibt nur "JSON parsen". Folgende Checks sind vor dem Parsen zwingend:

```php
// 1. MIME-Type: nur application/json oder text/plain akzeptieren
// 2. Dateigröße: Limit setzen (z.B. max 10 MB) — kein ungebremster Upload
// 3. JSON-Schema-Validierung: Mindeststruktur prüfen
//    - isset($data['albums']) && is_array(...)
//    - isset($data['meta']['version']) für Versionskontrolle
// 4. CSRF-Token: SessioncheckToken() muss im ImportController::import() das erste sein
```

Ohne diese Checks ist der Import-Endpoint eine offene Angriffsfläche für malformed JSON, riesige Uploads oder injizierte Datensätze.

***

### 🔴 Pflicht-Ergänzung \#4 — Export-Meta-Block im JSON

Das Export-JSON braucht einen `meta`-Block für spätere Versionskompatibilität:

```json
{
  "meta": {
    "version": "1.0",
    "exported_at": "2026-06-10T10:21:00Z",
    "joomla_version": "5.x",
    "total_albums": 12,
    "total_images": 847
  },
  "albums": [...],
  "tags": [...],
  "images": [...],
  "image_tags": [...],
  "smart_album_images": [...]
}
```

Ohne diesen Block kann der Importer nicht erkennen, ob das JSON von einer kompatiblen Version kommt, und du kannst in Block 6 oder v2.0 keine Breaking-Change-Migrationen anbieten.

***

### ⚠️ Architektur-Hinweis \#1 — Import-Logik gehört in einen Service, nicht in den Controller

Der Plan legt die Import-Logik in `ImportController::import()`. Das ist für Phase 1 tolerierbar, widerspricht aber der etablierten Architektur (SyncService, ReconciliationService etc.). Die Empfehlung:

```
ImportController::import()     → validiert Upload, gibt an Service weiter
ImportService::execute()       → enthält die gesamte DB-Logik mit Transaktion
  ├── importAlbums()
  ├── importTags()
  ├── importImages()
  └── importPivots()
```

Das macht den Code testbar und hält den Controller dünn — konsistent mit der restlichen Architektur.

***

### ⚠️ Architektur-Hinweis \#2 — `smart_album_images` im Export nur bei Bedarf

`wowgallery_smart_album_images` enthält die **berechneten Ergebnisse** des Smart-Filter-Sync, nicht die Filterdefinition selbst. Die Filterdefinition steht in `albums.smart_filter`. Beim Import wird `SmartAlbumSyncService::sync()` den Pivot-Table ohnehin neu befüllen, sobald der nächste Sync läuft. Der Export dieses Pivot-Tables ist daher **redundant** — er schadet nicht, aber er bläht das JSON unnötig auf. Überleg, ob du ihn weglässt und stattdessen nach dem Import automatisch einen Smart-Album-Sync-Job in die Queue stellst.

***

### Verification Plan — Ergänzung

Zum vorgeschlagenen Test-Plan sollten zwei weitere Cases hinzukommen:

- **Konflikt-Test:** Album mit gleichem `folder_path` aber anderem `title` importieren → muss den Titel aktualisieren, **kein** Duplikat anlegen
- **Rollback-Test:** JSON mit einem absichtlich fehlerhaften Datensatz am Ende importieren → gesamter Import muss zurückgerollt werden, DB-Zustand identisch zum Vor-Import-Zustand

***

### Freigabe-Zusammenfassung

| \# | Priorität | Thema |
| :-- | :-- | :-- |
| B5-01 | 🔴 Pflicht | Gesamter Import in atomarer Transaktion |
| B5-02 | 🔴 Pflicht | Passwörter im Export maskieren, Hinweis im Template |
| B5-03 | 🔴 Pflicht | File-Upload-Validierung (MIME, Größe, Schema, CSRF) |
| B5-04 | 🔴 Pflicht | Meta-Block im Export-JSON |
| B5-05 | ⚠️ Empfohlen | Import-Logik in `ImportService` auslagern |
| B5-06 | ⚠️ Abwägen | `smart_album_images` aus Export entfernen, stattdessen Re-Sync triggern |

Sobald diese Punkte in der Implementierung berücksichtigt sind, kann der Dump in den Audit. Ready.

