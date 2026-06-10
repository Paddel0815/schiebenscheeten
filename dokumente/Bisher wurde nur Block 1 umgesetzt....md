<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Bisher wurde nur Block 1 umgesetzt...

Perfekt — Block 1 ist vollständig und korrekt umgesetzt. Hier ist die formale Abnahme mit einer Gap-Analyse was noch fehlt.[^1]

***

## ✅ Block 1 — Formale Abnahme

### B1.1 — Neue Spalten in `#__wowgallery_albums` ✅

`param_quality_avif`, `param_columns_tablet`, `param_columns_mobile`, `password`, `smart_filter` sind alle korrekt in `install.mysql.utf8.sql` eingetragen.[^1]

### B1.2 + B1.3 — Tag-Tabellen ✅

`#__wowgallery_tags` und `#__wowgallery_image_tags` mit korrekten FK-Constraints und `ON DELETE CASCADE`.[^1]

### B1.4 (Option A) — `#__wowgallery_smart_album_images` ✅

Pivot-Tabelle mit `(smart_album_id, image_id)` als zusammengesetztem PK, FK auf beide Quelltabellen.[^1]

### B1.5 — `#__wowgallery_images.thumbnail_path` ✅

Neues Feld `thumbnail_path varchar(500)` für Video-Thumbnails ist in der Images-Tabelle.[^1]

### B1.6 + B1.7 — `config.xml` + `album.xml` ✅

Alle neuen Felder korrekt eingebunden: `param_quality_avif` (Range, default 60, showon=avif), `param_columns_tablet/mobile` (List, showon=grid,masonry), `password` (typepassword), `smart_filter` (textarea, filterraw).[^1]

### B1.8 — `SettingsResolver` ✅

`DEFAULTS`-Array enthält `qualityavif => 60`, `columnstablet => 2`, `columnsmobile => 1`. `castTypes()` hat `qualityavif` in der intKeys-Liste. Validierung hat `avif` in `validFormats`.[^1]

### B1.9 — `AlbumDto` ✅

Das DTO hat aber eine **kleine Lücke** — `param_columns_tablet`, `param_columns_mobile`, `param_quality_avif`, `password` und `smart_filter` sind in der DB, aber im `AlbumDto` noch nicht als Properties deklariert.  Das wird für Block 2 (Album-Formular speichern) relevant.[^1]

***

## Gap-Analyse: Was fehlt vor Block 2

Zwei Punkte müssen in Block 1 noch nachgezogen werden, bevor Block 2 stabil werden kann:

**Gap 1 — `AlbumDto` unvollständig**

```php
// admin/src/Dto/AlbumDto.php — fehlende Properties
public ?int $param_columns_tablet;
public ?int $param_columns_mobile;
public ?int $param_quality_avif;
public ?string $password;          // raw, wird im Model gehasht
public ?string $smart_filter;      // JSON-String
```

Dazu im Konstruktor die entsprechenden Zuweisungen in `$nullableInts` bzw. `$nullableStrings` ergänzen.

**Gap 2 — `uninstall.mysql.utf8.sql` unvollständig**
Die Deinstallation droppt nur 3 Tabellen — die 3 neuen Tabellen fehlen:[^1]

```sql
-- admin/sql/uninstall.mysql.utf8.sql — ergänzen:
DROP TABLE IF EXISTS `#__wowgallery_smart_album_images`;
DROP TABLE IF EXISTS `#__wowgallery_image_tags`;
DROP TABLE IF EXISTS `#__wowgallery_tags`;
-- Reihenfolge: Abhängige zuerst!
```

**Gap 3 — `wowgallery.xml` Submenu**
Das Manifest hat aktuell nur den Alben-Menüpunkt, aber noch kein Dashboard und keine Bilder-Verwaltung:[^1]

```xml
<!-- wowgallery.xml — Submenu auf Ultimate v1.0 erweitern: -->
<submenu>
    <menu link="option=com_wowgallery&amp;view=dashboard">Dashboard</menu>
    <menu link="option=com_wowgallery&amp;view=albums">Alben</menu>
    <menu link="option=com_wowgallery&amp;view=images">Bilder</menu>
    <menu link="option=com_wowgallery&amp;view=tags">Tags</menu>
</submenu>
```

Und `DisplayController::$defaultView` von `albums` auf `dashboard` ändern.

***

## Bereit für Block 2

Sobald die 3 Gaps geschlossen sind, ist das Fundament komplett dicht. Block 2 baut darauf auf:


| Nächste Dateien | Inhalt |
| :-- | :-- |
| `admin/src/View/Dashboard/HtmlView.php` | Dashboard-Einstieg |
| `admin/src/Model/DashboardModel.php` | Aggregat-Queries |
| `admin/tmpl/dashboard/default.php` | Kacheln + Job-Liste |
| `admin/src/View/Images/HtmlView.php` | Bildliste mit Thumbnails |
| `admin/src/Model/ImagesModel.php` | Liste + Batch-Queries |
| `admin/src/Controller/ImagesController.php` | save/delete/publish/saveOrder |
| `admin/tmpl/images/default.php` | Checkboxen + Drag-Handles |
| `media/js/wowgallery-admin-sort.js` | HTML5 DnD + AJAX |

Sollen die 3 Gaps direkt in Block 1 nachgepatcht werden, oder startest du Block 2 als komplettes neues Paket und lässt die Gaps dort mit einfließen?

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block1.txt

