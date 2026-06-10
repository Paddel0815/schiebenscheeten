<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# WowGallery "Ultimate v1.0" — Feature-Plan

Entscheidung: Wir bauen alle 12 Features (inkl. ehemals v1.2) direkt aus einem Guss in die v1.0 Codebasis ein. Da die Komponente noch nicht ausgeliefert wurde, sparen wir uns jegliche Legacy-Unterstützung und Update-Skripte.
Architektur-Vorteile der "Ultimate v1.0"
Keine Migrationsskripte: Alle neuen Tabellen (Tags) und Spalten (Passwort, AVIF, Breakpoints, Smart Filter) fließen direkt in die install.mysql.utf8.sql ein.
Saubere UI: Das neue Dashboard ist von Anfang an der Startbildschirm. Niemand muss sich umgewöhnen.
Synergien: Video-Support wird zusammen mit dem Bild-Manager gebaut. Passwortschutz wird zusammen mit der Datenbank-Erweiterung für Responsive Spalten eingebaut.
Die 12 Features der Ultimate v1.0
Wir setzen diese in logischen Blöcken um:
Block 1: Fundament (DB \& Core)
Datenbank \& XML-Formulare: Alle neuen DB-Spalten (password, smart_filter, param_columns_tablet, param_columns_mobile, param_quality_avif) und Tabellen (\#__wowgallery_tags, \#__wowgallery_image_tags) in install.mysql.utf8.sql eintragen. XML-Formulare (album.xml, config.xml) anpassen.
Block 2: Das neue Backend-Herz
Admin-Dashboard + Sync-Monitor: Neue Standard-Startseite mit Kacheln und Job-Übersicht.
Bild-Manager: Neue Backend-Liste zur album-übergreifenden Verwaltung (Titel, Beschreibung, Veröffentlichen). Inkl. Direktlink aus dem Album.
Drag \& Drop Sortierung: Vanilla-JS Implementierung im Bild-Manager und der Alben-Ansicht.
Batch-Operationen: Checkboxen für Veröffentlichen/Verstecken/Löschen im Bild-Manager.
Block 3: Frontend-Erlebnis \& Medien
Responsive Spalten: Breakpoints für Grid/Masonry über CSS-Variablen (--wowgallery-cols-tablet, --wowgallery-cols-mobile).

```
AVIF-Format-Support: <picture>-Element mit <source type="image/avif"> und JPG/WebP-Fallback in allen Layouts.
```

Video-Einbettung: .mp4 / .webm Support im Sync. Manuelles Thumbnail im Bild-Manager hochladbar. Play-Icon im Frontend.
Album-Cover-Picker: Modal-Dialog zur Bildauswahl direkt in der Album-Konfiguration.
Block 4: Galerie-Logik
Passwortgeschützte Alben: Passwort-Eingabe-Ansicht (Session-basiert) vor der eigentlichen Galerie, sofern ein Passwort gesetzt ist.
Frontend-Filter / Tags: Globales Tag-System zur Filterung von Bildern direkt in der Galerie (CSS-basiert für Pagination=none).
Smarte Alben (Auto-Populate): JSON-Feld für Filterregeln. Der SyncService scannt bei smarten Alben dynamisch Ordner/EXIF und weist Bilder automatisch zu.
Block 5: Administration
Import/Export: JSON-Sicherung und -Wiederherstellung der Album/Bild-Metadaten.
Datenbank-Schema (install.mysql.utf8.sql)
Alle Änderungen fließen direkt in den CREATE TABLE Block:
sql
CREATE TABLE IF NOT EXISTS `#__wowgallery_albums` (
-- ... bestehende felder ...
`password` varchar(255) DEFAULT NULL,
`smart_filter` text DEFAULT NULL,
`param_columns_tablet` tinyint unsigned DEFAULT NULL,
`param_columns_mobile` tinyint unsigned DEFAULT NULL,
`param_quality_avif` tinyint unsigned DEFAULT NULL,
-- ...
);
CREATE TABLE IF NOT EXISTS `#__wowgallery_tags` (
`id` int unsigned NOT NULL AUTO_INCREMENT,
`title` varchar(100) NOT NULL,
`alias` varchar(100) NOT NULL,
`published` tinyint NOT NULL DEFAULT 1,
PRIMARY KEY (`id`),
UNIQUE KEY `idx_alias` (`alias`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Und image_tags Mapping-Tabelle...
Umsetzung \& Verification
Verifizierungsplan:
Alle DB-Felder und Tabellen bei einer sauberen Neu-Installation müssen vorhanden sein.
Dashboard zeigt korrekte Zahlen.
AVIF <picture>-Markup wird im Frontend gerendert.
Ein Passwort-geschütztes Album blockiert die Anzeige (inkl. Thumbnails).
MP4-Videos im Quellordner erhalten den mime_type Video und rendern ein Play-Icon.
IMPORTANT
User Review: Der Plan ist nun maximal gebündelt. Wenn du das Go gibst, lege ich als nächstes unsere task.md Checkliste an und wir beginnen direkt mit Block 1 (Fundament) in den Code-Dateien!

Anotworte Antigravitiy

**Go. Der Plan ist solide — ein Guss, keine Legacy-Last, maximale Synergie.** Hier ist mein finales Alignment-Statement bevor wir in `task.md` und Block 1 einsteigen.

***

## Architektur-Alignment: Ultimate v1.0

### Drei technische Vorab-Entscheidungen die den Code prägen

**1. Passwort-Hashing — nie Plaintext**
`password`-Feld speichert ausschließlich `password_hash($input, PASSWORD_BCRYPT)`. Im Frontend-Controller: `password_verify($input, $album->password)`. Session-Key wird als `sha1(session_id() . $albumId)` gehasht — kein Klartext in der Session.[^1]

**2. Smart Filter — JSON-Schema jetzt festlegen**
Das `smart_filter`-Feld braucht ein definiertes Schema, sonst wird der `SyncService` unvorhersehbar:

```json
{
  "rules": [
    {"field": "exif_date_taken", "op": "between", "value": ["2024-01-01", "2024-12-31"]},
    {"field": "exif_camera",     "op": "contains", "value": "Canon"},
    {"field": "filesize",        "op": "lte",       "value": 10485760}
  ],
  "logic": "AND"
}
```

Operatoren: `eq`, `contains`, `between`, `gte`, `lte`. `logic`: `AND`/`OR`. Smarte Alben haben `folder_path = NULL` und `smart_filter IS NOT NULL` — das ist die Erkennungslogik im `SyncService`.[^1]

**3. Video — `mime_type`-basierte Render-Weiche**

```
Kein neues Feld. Der bestehende `mime_type`-Wert (`video/mp4`, `video/webm`) ist die einzige Erkennungslogik. `RenderService` prüft `str_starts_with($image->mime_type, 'video/')` — dann wird statt `<picture>` ein `<video>`-Element mit Play-Icon-Overlay gerendert. Das Thumbnail-Bild wird im `thumbnail_path`-Feld als manuell zugewiesener Pfad gespeichert.[^1]
```


***

## task.md — Vollständige Checkliste

```markdown
# WowGallery Ultimate v1.0 — Task Checklist

## BLOCK 1: Fundament (DB & Core)
- [ ] B1.1  install.mysql.utf8.sql — neue Spalten in #__wowgallery_albums
            (password, smart_filter, param_columns_tablet, param_columns_mobile,
             param_quality_avif, thumbnail_path für Video)
- [ ] B1.2  install.mysql.utf8.sql — Tabelle #__wowgallery_tags
- [ ] B1.3  install.mysql.utf8.sql — Tabelle #__wowgallery_image_tags
- [ ] B1.4  admin/forms/album.xml — neue Felder (Passwort, AVIF-Qualität,
             Tablet/Mobile-Spalten, Smart-Filter-JSON-Editor)
- [ ] B1.5  admin/config.xml — neue globale Defaults für AVIF, Breakpoints
- [ ] B1.6  site/src/Service/SettingsResolver.php — neue Felder propagieren
- [ ] B1.7  Verification: php -l alle neuen/geänderten Dateien
- [ ] B1.8  Verification: Fresh-Install SQL gegen Test-DB — alle Tabellen/Spalten vorhanden

## BLOCK 2: Backend-Herz
- [ ] B2.1  [NEW] admin/src/View/Dashboard/HtmlView.php
- [ ] B2.2  [NEW] admin/src/Model/DashboardModel.php
             (COUNT Alben/Bilder, SUM filesize, Cache-Größe, Pending/Failed Jobs)
- [ ] B2.3  [NEW] admin/tmpl/dashboard/default.php
             (Kacheln + Job-Liste + Retry-Button + "Cache leeren" + "Alle sync")
- [ ] B2.4  wowgallery.xml — Submenu: Dashboard als erster Punkt,
             DisplayController::$defaultView = 'dashboard'
- [ ] B2.5  [NEW] admin/src/View/Images/HtmlView.php (Bildliste)
- [ ] B2.6  [NEW] admin/src/View/Image/HtmlView.php (Einzelbild-Edit)
- [ ] B2.7  [NEW] admin/src/Model/ImagesModel.php (Liste, filterbar nach album_id)
- [ ] B2.8  [NEW] admin/src/Model/ImageModel.php (Einzelbild CRUD)
- [ ] B2.9  [NEW] admin/src/Controller/ImagesController.php
             (save, delete, publish, unpublish, saveOrder, batchPublish,
              batchUnpublish, batchDelete, batchTag)
- [ ] B2.10 [NEW] admin/tmpl/images/default.php
             (Thumbnails, Checkboxen, Drag-Handle, Toolbar)
- [ ] B2.11 [NEW] admin/tmpl/image/edit.php
             (Vorschau, Felder: title, description, published, tags, thumbnail_path)
- [ ] B2.12 [NEW] admin/forms/image.xml
- [ ] B2.13 [NEW] media/js/wowgallery-admin-sort.js
             (HTML5 DnD API, AJAX saveOrder für Bilder UND Alben)
- [ ] B2.14 admin/tmpl/albums/default.php — Drag-Handles ergänzen
- [ ] B2.15 admin/forms/album.xml — Direktlink "Bilder verwalten →" ergänzen
- [ ] B2.16 [NEW] admin/src/Field/CoverPickerField.php
- [ ] B2.17 [NEW] media/js/wowgallery-cover-picker.js
- [ ] B2.18 admin/forms/album.xml — cover_image Feld-Typ → CoverPickerField
- [ ] B2.19 AlbumsController.php — Retry-Action für fehlgeschlagene Jobs
- [ ] B2.20 Verification: Dashboard-Zähler bei 0, 1, 500+ Bilder korrekt
- [ ] B2.21 Verification: Drag & Drop speichert neue Reihenfolge persistent
- [ ] B2.22 Verification: Batch-Delete löscht Thumbnails (ImageDeletionService)
- [ ] B2.23 Verification: Cover-Picker-Modal öffnet sich in Cassiopeia

## BLOCK 3: Frontend-Erlebnis & Medien
- [ ] B3.1  site/src/Service/RenderService.php
             — CSS-Variablen --wowgallery-cols-tablet / -mobile am Container
- [ ] B3.2  media/css/wowgallery.css — @media-Queries für Tablet/Mobile-Spalten
- [ ] B3.3  site/src/Service/ThumbnailService.php
             — generateSingleGD(): case 'avif' mit imageavif() + Fallback auf WebP
             — generateSingleImagick(): setImageFormat('avif')
- [ ] B3.4  Alle 4 Layout-Templates (grid, justified, masonry, slider)
             — <picture> mit <source type="image/avif"> + <source type="image/webp"> + <img>
             — $supportsAvif via RenderService übergeben
- [ ] B3.5  site/src/Service/RenderService.php
             — Video-Render-Weiche: str_starts_with(mime_type, 'video/')
             — <figure class="wg-item wg-video"> mit <video> + Play-Icon-Overlay
- [ ] B3.6  admin/src/Service/SyncService.php / SyncImagesCommand
             — mp4/webm Dateien werden erkannt und als mime_type 'video/mp4' eingetragen
             — thumbnail_path bleibt NULL bis manuell im Bild-Manager gesetzt
- [ ] B3.7  media/css/wowgallery.css — .wg-play-overlay Styles
- [ ] B3.8  Verification: AVIF <picture>-Markup im Frontend-HTML vorhanden
- [ ] B3.9  Verification: imageavif() nicht verfügbar → Fallback auf WebP, kein Fehler
- [ ] B3.10 Verification: MP4 im Ordner → mime_type='video/mp4' in DB
- [ ] B3.11 Verification: Responsive Spalten bei 320px / 768px / 1024px korrekt

## BLOCK 4: Galerie-Logik
- [ ] B4.1  site/src/Controller/AlbumController.php
             — Passwort-Check vor display(): Session-Key prüfen
             — Bei Fehler: view=album_password rendern
- [ ] B4.2  [NEW] site/tmpl/album/password.php (Passwort-Formular)
- [ ] B4.3  site/src/Controller/AlbumController.php
             — checkPassword()-Action: password_verify(), Session setzen, redirect
- [ ] B4.4  admin/src/Service/SyncService.php
             — Smart-Album-Erkennung: folder_path IS NULL, smart_filter IS NOT NULL
             — SmartFilterEvaluator: JSON-Regeln gegen Image-Attribute prüfen
             — Zuweisung: Matching Images → album_id setzen (virtuelle Zuordnung
                via neue Spalte smart_album_id oder Pivot-Tabelle?)
- [ ] B4.5  install.mysql.utf8.sql — Entscheidung Smart Album Mapping:
             Pivot-Tabelle #__wowgallery_smart_album_images (smart_album_id, image_id)
             STATT direktes Überschreiben von album_id
- [ ] B4.6  site/src/Service/RenderService.php
             — Bei smart album: JOIN auf smart_album_images statt WHERE album_id
- [ ] B4.7  [NEW] admin/src/Model/TagsModel.php + TagModel.php
- [ ] B4.8  [NEW] admin/src/Controller/TagsController.php
- [ ] B4.9  [NEW] admin/tmpl/tags/default.php (Tag-Verwaltung)
- [ ] B4.10 admin/tmpl/image/edit.php — Multi-Select für Tags (image_tags Pivot)
- [ ] B4.11 Alle 4 Layout-Templates — data-tags="tag1,tag2" auf <figure>
- [ ] B4.12 [NEW] media/js/wowgallery-filter.js
             — Filter-Bar rendern, data-tags-basiertes show/hide
             — Justified-Layout nach Filter neu berechnen
- [ ] B4.13 media/css/wowgallery.css — .wg-filter-bar Styles
- [ ] B4.14 site/src/View/Album/JsonView.php — Tag-Filter-Parameter für Load More
- [ ] B4.15 Verification: Passwort-Album: Direktaufruf /galerie/album blockiert
- [ ] B4.16 Verification: Passwort-Album: Thumbnail-URLs ohne Session ebenfalls geschützt
- [ ] B4.17 Verification: Smart Album: Nur matching Bilder werden angezeigt
- [ ] B4.18 Verification: Tag-Filter mit Pagination=none funktioniert clientseitig
- [ ] B4.19 Verification: Tag-Filter mit Load More filtert serverseitig (JsonView)

## BLOCK 5: Administration
- [ ] B5.1  [NEW] admin/src/Controller/ExportController.php
             — export(): JSON-Output mit Album + Bild-Metadaten (ohne Binärdaten)
- [ ] B5.2  [NEW] admin/src/Controller/ImportController.php
             — import(): JSON validieren, Alben/Bilder anlegen, Sync-Jobs queuen
- [ ] B5.3  [NEW] admin/tmpl/export/default.php (Export-Dialog: Album-Auswahl)
- [ ] B5.4  [NEW] admin/tmpl/import/default.php (Import-Dialog: Upload + Vorschau)
- [ ] B5.5  wowgallery.xml — Export/Import als Toolbar-Buttons im Dashboard
- [ ] B5.6  Verification: Export-JSON ist valides JSON (json_decode Roundtrip)
- [ ] B5.7  Verification: Import einer exportierten JSON → identische Alben/Bilder in DB
- [ ] B5.8  Verification: Import mit korrupter JSON → saubere Fehlermeldung, kein DB-Schaden

## ABSCHLUSS
- [ ] Z1    php -l Syntax-Check aller PHP-Dateien
- [ ] Z2    install.mysql.utf8.sql Komplett-Test: DROP + CREATE + INSERT auf Test-DB
- [ ] Z3    Joomla Fresh-Install mit Extension: Alle Views erreichbar, kein 500-Fehler
- [ ] Z4    Alle 7 Sprach-Dateien (DE/EN/ES/FR/IT/NL/PT-BR): Keine fehlenden Keys
- [ ] Z5    Frontend: Grid / Justified / Masonry / Slider — alle 4 Layouts testen
- [ ] Z6    Passwort-Test: Geschütztes Album mit falschem und richtigem Passwort
- [ ] Z7    AVIF-Fallback: PHP ohne imageavif() → kein Fehler, WebP wird geliefert
- [ ] Z8    Smart Album: 3 Regeltypen (Datum, Kamera, Dateigröße) testen
- [ ] Z9    Video: MP4 im Ordner → Sync → Bild-Manager → Play-Icon im Frontend
- [ ] Z10   Import/Export Roundtrip: Export → löschen → Import → identisch
```


***

## Eine offene Architektur-Entscheidung — jetzt klären

**Smart Album Mapping** (Task B4.5) hat zwei Optionen:

**Option A — Pivot-Tabelle** `#__wowgallery_smart_album_images (smart_album_id, image_id)`

- Sauber: Ein Bild kann in mehreren Smart-Alben erscheinen
- Sync schreibt nur in die Pivot, nie in `album_id` der Originale
- Render-Query: `JOIN smart_album_images ON image_id = id`

**Option B — Direkt in `#__wowgallery_images`** neue Spalte `smart_album_ids` (JSON-Array)

- Einfacher: kein JOIN, aber denormalisiert
- Fehleranfälliger bei DELETE/REBUILD

**Empfehlung: Option A (Pivot).** Ein Bild kann realistisch in mehreren Smart-Alben erscheinen ("alle Bilder 2024" UND "alle Canon-Bilder"). Pivot löst das sauber.[^1]

***

**Sobald du die Smart-Album-Entscheidung bestätigst, starten wir mit Block 1 — `install.mysql.utf8.sql` und die XML-Formulare.** Oder soll ich direkt mit Option A als Annahme starten?

<div align="center">⁂</div>

[^1]: WowGallery_AllCode_For_Perplexity.txt

