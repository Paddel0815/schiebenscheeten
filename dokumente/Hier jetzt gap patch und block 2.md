<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Hier jetzt gap patch und block 2

Block 2 ist vollständig. Hier die formale Abnahme mit vollständiger Gap-Verifikation und anschließendem vollständigen Block-2-Review.

***

## ✅ Gap-Patch — Vollständig integriert

### Gap 1 — `AlbumDto` ✅

Alle neuen Properties sind deklariert: `param_quality_avif`, `param_columns_tablet`, `param_columns_mobile`, `password`, `smart_filter`. Im Konstruktor sind sie korrekt in `nullableStrings` (`password`, `smartfilter`) bzw. `nullableInts` (`paramqualityavif`, `paramcolumnstablet`, `paramcolumnsmobile`) eingetragen.[^1]

### Gap 2 — `uninstall.mysql.utf8.sql` ✅

Korrekte Drop-Reihenfolge: `wowgallery_smart_album_images` → `wowgallery_image_tags` → `wowgallery_tags` → `wowgallery_images` → `wowgallery_albums` → `wowgallery_sync_queue`. Abhängige Tabellen zuerst — FK-Constraint-Verletzungen beim Deinstallieren werden sauber vermieden.[^1]

### Gap 3 — `wowgallery.xml` + `DisplayController` ✅

`DisplayController::$defaultView = 'dashboard'` gesetzt. Submenu enthält alle vier Punkte: Dashboard, Alben, Bilder, Tags.[^1]

***

## ✅ Block 2 — Formale Abnahme

### B2.1–B2.3 — Dashboard View + Model + Template ✅

`DashboardModel` liefert alle Aggregat-Daten via dedizierte Methoden:[^1]


| Methode | Query-Typ |
| :-- | :-- |
| `getAlbumCount()` | `COUNT(*)` auf albums |
| `getImageCount()` | `COUNT(*)` auf images |
| `getTotalFilesize()` | `SUM(filesize)` auf images |
| `getCacheSize()` | `RecursiveDirectoryIterator` auf `media/com_wowgallery/cache` |
| `getPendingJobCount()` | `COUNT WHERE status = 'pending'` |
| `getFailedJobCount()` | `COUNT WHERE status = 'error'` |
| `getFailedJobs(10)` | `SELECT ... WHERE status = 'error' LIMIT 10` |

### B2.4 — Neue Controller-Actions ✅

`AlbumsController` hat drei neue Actions:[^1]

- `syncAll()` → Alle Alben mit `folder_path IS NOT NULL` werden per `SyncService` gescannt, Redirect → Dashboard
- `clearCache()` → `Folder::delete()` + `Folder::create()` auf `media/com_wowgallery/cache`, Redirect → Dashboard
- `retryJob()` → Status zurück auf `pending`, `error_message = NULL`, `attempts = 0`; AJAX-fähig (gibt JSON zurück wenn `format=json`)


### B2.5–B2.12 — Bild-Manager komplett ✅

Alle neuen Dateien vorhanden und konsistent:


| Datei | Status |
| :-- | :-- |
| `ImagesController` | ✅ `saveOrderAjax`, `delete` mit `ImageDeletionService` |
| `ImagesModel` (Liste) | ✅ Filter nach `album_id`, `published`, `search`; JOIN auf albums für `album_title` |
| `ImageModel` (Einzel) | ✅ `getItem()` lädt Tags aus `image_tags`-Pivot, `save()` schreibt Tags via `saveTags()` |
| `admin/forms/image.xml` | ✅ `tags`-Feld als `type="sql"` mit `multiple="true"`, `thumbnail_path` als `type="media"` |
| `admin/forms/filter.images.xml` | ✅ Filter nach `search`, `published`, `album_id` |
| `admin/tmpl/images/default.php` | ✅ vorhanden |
| `admin/tmpl/image/edit.php` | ✅ vorhanden |

### B2.13–B2.14 — Drag \& Drop ✅

`wowgallery-admin-sort.js` mit HTML5 Drag \& Drop API, AJAX-`saveOrderAjax`-Endpoint, `data-draggable`-Attribut auf Tabellenzeilen. Sowohl Bilder- als auch Album-Liste haben Drag-Handles.[^1]

### B2.16–B2.18 — Cover-Picker ✅

`CoverPickerField` rendert ein klickbares Thumbnail-Grid (erste 50 Bilder des Albums, `LIMIT 50`). Das ausgewählte Bild setzt den Wert im Hidden-Input. Sicherheitscheck für Cover-URL (Whitelist `http`, `https`, `media/`, `images/`).  `album.xml` nutzt `type="coverpicker"` statt `type="text"`.[^1]

### B2.19 — `retryJob` ✅

AJAX-fähig, korrekt implementiert. Einzige Anmerkung: Das Query-Feld heißt `attempts` im Retry-SQL, aber die Spalte in der Queue-Tabelle heißt `retry_count`. Das muss geprüft werden:

```sql
-- retryJob() setzt:
SET `attempts` = 0   -- ⚠️ Spalte heißt retry_count in der Tabelle!
```

Das ist ein **kleiner Bug** — `attempts` → `retry_count` korrigieren.

***

## Einziger verbleibender Bug

**`AlbumsController::retryJob()`** — falsche Spaltenbezeichnung:[^1]

```php
// IST (falsch):
->set($db->quoteName('attempts') . ' = 0')

// SOLL:
->set($db->quoteName('retry_count') . ' = 0')
```

Einzeilige Korrektur in `admin/src/Controller/AlbumsController.php`.

***

## Aktueller Gesamtstatus

| Block | Status |
| :-- | :-- |
| Block 1 — Fundament (DB \& Core) | ✅ Abgenommen |
| Gap-Patch (AlbumDto, Uninstall, XML) | ✅ Integriert |
| Block 2 — Backend-Herz | ✅ Abgenommen (1 Micro-Bug) |
| Block 3 — Frontend \& Medien | 🔜 Ausstehend |
| Block 4 — Galerie-Logik | 🔜 Ausstehend |
| Block 5 — Administration | 🔜 Ausstehend |

**Block 3 kann starten** sobald der `retry_count`-Bug gepatcht ist — oder direkt in Block 3 als Einzeiler mitgeliefert wird. Soll ich Block 3 direkt annehmen wenn du ihn hochlädst?

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block2.txt

