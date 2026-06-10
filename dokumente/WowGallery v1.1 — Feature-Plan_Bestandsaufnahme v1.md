<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# WowGallery v1.1 — Feature-Plan

Bestandsaufnahme v1.0
Die aktuelle v1.0 ist ein vollständiges, produktionsreifes Galerie-System mit:
BereichUmfang
Layouts
Grid, Justified, Masonry, Slider
Lightbox
PhotoSwipe v5 mit 5 Effekten (zoom, fade, slide, blossom, none)
Hover-Effekte
8 Varianten (zoom, grayscale, blur, lift, focus, tilt, iris, flash)
Thumbnails
4 Stufen (s/m/l/xl), GD + Imagick, Sharded Cache
Formate
JPG + WebP, konfigurierbare Qualität
Wasserzeichen
Bild + Text, nur auf l/xl
Sync
CLI-basierte Background-Queue mit atomarem Claiming
Frontend
Lazy Loading, Load More, Infinite Scroll, Keyboard-Nav
Extras
Social Share, Download, Schema.org JSON-LD, EXIF-Extraktion
Settings
3-stufige Kaskade (Global → Album → Menüpunkt)
Sprachen
DE, EN, ES, FR, IT, NL, PT-BR
NOTE
v1.0 deckt den Kernbedarf einer professionellen Bildergalerie bereits vollständig ab. v1.1 sollte sich auf Administrations-Komfort, Frontend-Interaktion und zukunftssichere Formate konzentrieren — keine Architektur-Umbauten.
Priorisierung
PrioritätFeatures
🔴 Must-Have

1. Admin-Dashboard · 2. Bild-Manager · 3. Drag \& Drop Sortierung · 4. AVIF-Support
🟡 Should-Have
2. Responsive Spalten · 6. Album-Cover-Picker · 7. Frontend-Filter · 8. Batch-Operationen
🟢 Nice-to-Have
3. Smarte Alben · 10. Video-Einbettung · 11. Passwortschutz · 12. Import/Export
🔴 Must-Have Features
4. Admin-Dashboard mit Sync-Monitor
Warum: Der Admin hat aktuell keine Übersicht über den Zustand seiner Galerie. Wie viele Bilder gibt es insgesamt? Wie groß ist der Cache? Gibt es fehlgeschlagene Sync-Jobs?
Umfang:
Neues Dashboard als Standard-View (view=dashboard) beim Öffnen der Komponente
Kacheln: Anzahl Alben, Anzahl Bilder, Cache-Größe (MB), Pending Jobs, Failed Jobs
Liste der letzten 10 fehlgeschlagenen Jobs mit Fehlermeldung und Retry-Button
Button „Cache komplett leeren" (mit Bestätigung)
Button „Alle Alben neu synchronisieren" (fügt force_rebuild-Jobs für alle ein)
Technischer Ansatz:
Neue View DashboardHtmlView + Template tmpl/dashboard/default.php
Dashboard-Model holt Aggregat-Daten per SQL (COUNT, SUM(filesize), Cache-Größe per RecursiveDirectoryIterator)
Submenu in wowgallery.xml erweitern: Dashboard als erster Menüpunkt
Betroffene Dateien:
AktionDatei
[NEW]
admin/src/View/Dashboard/HtmlView.php
[NEW]
admin/src/Model/DashboardModel.php
[NEW]
admin/tmpl/dashboard/default.php
[MODIFY]
wowgallery.xml (Submenu)
[MODIFY]
admin/src/Controller/AlbumsController.php (Retry-Action)
5. Bild-Manager (Admin-Bildbearbeitung)
Warum: Titel, Beschreibung und Alt-Text eines Bildes lassen sich aktuell nicht im Backend bearbeiten. Das Image-Record wird rein automatisch vom Sync angelegt — der Admin hat keinen Zugriff.
Umfang:
Neue Listenansicht view=images\&album_id=X zeigt alle Bilder eines Albums
Thumbnail-Vorschau (Größe s) in der Liste
Inline-Editing für: title, description (Alt-Text), published
Einzelansicht zum Bearbeiten mit Vorschau des Originalbilds
Veröffentlichen/Verstecken von Einzelbildern
Löschen einzelner Bilder (mit Thumbnail-Cleanup)
Technischer Ansatz:
Neue ImagesModel (Liste) + ImageModel (Einzelbild) im Admin
ImagesController mit save, delete, publish, unpublish
Thumbnail-Vorschau nutzt bestehenden ThumbnailService::getCacheUrl()
Lösch-Logik nutzt bestehenden ImageDeletionService
Betroffene Dateien:
AktionDatei
[NEW]
admin/src/View/Images/HtmlView.php
[NEW]
admin/src/View/Image/HtmlView.php
[NEW]
admin/src/Model/ImagesModel.php
[NEW]
admin/src/Model/ImageModel.php
[NEW]
admin/src/Controller/ImagesController.php
[NEW]
admin/tmpl/images/default.php
[NEW]
admin/tmpl/image/edit.php
[NEW]
admin/forms/image.xml
6. Drag \& Drop Sortierung
Warum: Die manuelle Sortierung (ordering-Feld) ist die Standardsortierung, aber es gibt keine UI dafür. Der Benutzer müsste Ordering-Zahlen manuell eingeben.
Umfang:
Im Bild-Manager (Feature 2) eine Drag-Handle-Spalte
Per AJAX wird die neue Reihenfolge gespeichert
Vanilla JS — kein externes Framework nötig (HTML5 Drag and Drop API)
Sortierung auch in der Album-Liste für Album-Reihenfolge
Technischer Ansatz:
Neues JS-Modul media/js/wowgallery-admin-sort.js
AJAX-Endpoint: task=images.saveOrder empfängt Array [{id: 5, ordering: 1}, ...]
Controller-Methode saveOrder() aktualisiert per Batch-UPDATE
data-draggable Attribute auf Tabellenzeilen
Betroffene Dateien:
AktionDatei
[NEW]
media/js/wowgallery-admin-sort.js
[MODIFY]
admin/tmpl/images/default.php (Drag-Handles)
[MODIFY]
admin/tmpl/albums/default.php (Drag-Handles)
[MODIFY]
admin/src/Controller/ImagesController.php (saveOrder)
[MODIFY]
admin/src/Controller/AlbumsController.php (saveOrder)
7. AVIF-Format-Support
Warum: AVIF bietet ~30% kleinere Dateien als WebP bei gleicher Qualität. PHP 8.1+ / GD unterstützt es nativ, Imagick ebenfalls. Alle modernen Browser (Chrome, Firefox, Safari 16+) unterstützen AVIF.
Umfang:
Neues Format avif neben jpg und webp in der Konfiguration
Qualitäts-Slider für AVIF (Default: 60, da AVIF-Qualitätsskala anders skaliert)
Fallback: Wenn imageavif() nicht verfügbar ist, wird auf WebP zurückgefallen
Feature-Detection im Installer/Dashboard
Technischer Ansatz:
ThumbnailService::generateSingleGD() — neuer case 'avif' mit imageavif()
ThumbnailService::generateSingleImagick() — \$imagick->setImageFormat('avif')
config.xml + album.xml — Option avif zur param_image_format-Liste
```
RenderService — <picture>-Element mit <source type="image/avif"> + JPG-Fallback
```

IMPORTANT
Das <picture>-Element mit Fallback wäre der sauberste Ansatz, erfordert aber eine Anpassung aller 4 Layout-Templates. Alternativ: Nur ein Format pro Album (einfacher, weniger Speicher).
Betroffene Dateien:
AktionDatei
[MODIFY]
admin/src/Service/ThumbnailService.php
[MODIFY]
admin/config.xml
[MODIFY]
admin/forms/album.xml
[MODIFY]
site/tmpl/layouts/grid.php
[MODIFY]
site/tmpl/layouts/justified.php
[MODIFY]
site/tmpl/layouts/masonry.php
[MODIFY]
site/tmpl/layouts/slider.php
🟡 Should-Have Features
5. Responsive Spaltenanzahl (Breakpoints)
Warum: Aktuell wird die Spaltenanzahl global gesetzt (z.B. 4 Spalten). Auf Mobilgeräten sind 4 Spalten viel zu eng. Der User hat keine Kontrolle über responsive Breakpoints.
Umfang:
Neue Felder: param_columns_tablet (Default: 2), param_columns_mobile (Default: 1)
CSS-Variablen --wowgallery-cols-tablet und --wowgallery-cols-mobile
Breakpoints: ≤1024px → Tablet, ≤640px → Mobile
Greift nur bei Grid und Masonry (Justified berechnet sich selbst, Slider ist 1-Bild)
Technischer Ansatz:
3 neue Felder in config.xml / album.xml (mit showon auf grid,masonry)
SettingsResolver propagiert die Werte
RenderService setzt die CSS-Variablen inline auf dem Container
CSS: @media-Queries nutzen die Variablen
Betroffene Dateien:
AktionDatei
[MODIFY]
admin/config.xml
[MODIFY]
admin/forms/album.xml
[MODIFY]
admin/sql/install.mysql.utf8.sql (neue Spalten)
[NEW]
admin/sql/updates/1.1.0.sql
[MODIFY]
site/src/Service/SettingsResolver.php
[MODIFY]
site/src/Service/RenderService.php
[MODIFY]
media/css/wowgallery.css
6. Visueller Album-Cover-Picker
Warum: Das cover_image-Feld ist aktuell ein Textfeld. Der Admin muss den Dateinamen manuell eingeben oder auf cover_auto=1 vertrauen.
Umfang:
Modal-Dialog im Album-Bearbeitungsformular
Zeigt alle synchronisierten Bilder des Albums als klickbares Grid
Klick setzt cover_image auf den gewählten Dateinamen
Vorschau des aktuellen Covers im Formular
Technischer Ansatz:
Custom Joomla Form Field CoverPickerField (extends FormField)
Rendert einen Button „Cover auswählen" + Modal
Modal lädt Bilder per AJAX (format=json\&task=images.list\&album_id=X)
Setzt den Wert im Hidden-Input per JS
Betroffene Dateien:
AktionDatei
[NEW]
admin/src/Field/CoverPickerField.php
[NEW]
media/js/wowgallery-cover-picker.js
[MODIFY]
admin/forms/album.xml (Feld-Typ ändern)
7. Frontend-Filter (Tags/Kategorien)
Warum: Bei großen Alben (100+ Bilder) fehlt dem Besucher die Möglichkeit, gezielt nach bestimmten Bildern zu suchen oder zu filtern.
Umfang:
Neue DB-Tabelle \#__wowgallery_tags + Pivot \#__wowgallery_image_tags
Admin: Tag-Verwaltung im Bild-Manager (Multi-Select)
Frontend: Filter-Leiste über der Galerie mit klickbaren Tag-Buttons
Filterung per JS (CSS-Klassen-Toggle) — kein Page-Reload
Optional: Suchfeld mit Freitext-Suche über Titel
Technischer Ansatz:
CSS-basierte Filterung: Jedes <figure> bekommt data-tags="tag1,tag2"
JS filtert per display: none auf nicht-matchende Items
Justified-Layout muss nach Filter-Änderung neu berechnet werden (CSS-Flex-Neuberechnung)
Bei Pagination/AJAX: Tags werden serverseitig gefiltert
WARNING
Die CSS-basierte Filterung funktioniert nur bei Pagination=none (alle Bilder geladen). Bei Load More/Infinite müsste serverseitig gefiltert werden. Dies erfordert eine Erweiterung der JsonView.
Betroffene Dateien:
AktionDatei
[NEW]
admin/sql/updates/1.1.0.sql (Tag-Tabellen)
[NEW]
admin/src/Model/TagsModel.php
[NEW]
admin/tmpl/tags/default.php
[MODIFY]
Alle 4 Layout-Templates (data-tags Attribut)
[NEW]
media/js/wowgallery-filter.js
[MODIFY]
media/css/wowgallery.css (Filter-Bar Styles)
[MODIFY]
site/src/View/Album/JsonView.php (Tag-Filter-Parameter)
8. Batch-Operationen
Warum: Ohne Bild-Manager gibt es keine Möglichkeit, mehrere Bilder gleichzeitig zu bearbeiten. Selbst mit Feature 2 wäre Einzelbild-Bearbeitung bei 500 Bildern mühsam.
Umfang:
Checkbox-Spalte in der Bildliste
Toolbar-Buttons: „Veröffentlichen", „Verstecken", „Löschen", „Tags zuweisen"
Bestätigungsdialoge für destruktive Aktionen
„Alle auswählen" / „Keine auswählen"
Technischer Ansatz:
Standard-Joomla-Pattern: checkAll() JS + <input type="checkbox" name="cid[]">
Controller-Methoden: publish(), unpublish(), delete() akzeptieren cid[]-Array
Joomla Toolbar API: ToolbarHelper::publishList(), etc.
Betroffene Dateien:
AktionDatei
[MODIFY]
admin/tmpl/images/default.php (Checkboxen + Toolbar)
[MODIFY]
admin/src/Controller/ImagesController.php (Batch-Methoden)
[MODIFY]
admin/src/Model/ImagesModel.php (Batch-Queries)
🟢 Nice-to-Have Features
9. Smarte Alben (Auto-Populate)
Warum: Automatisch befüllte Alben basierend auf EXIF-Daten (z.B. „Alle Bilder von 2024", „Alle Bilder mit Canon EOS R5"). Spart manuelle Sortierung bei großen Beständen.
Umfang:
Neues Album-Feld smart_filter (JSON) mit Regeln
Regeln: Datumsbereich, Kamera-Modell, Dateigröße, Dateiendung
Smarte Alben sind read-only (kein manuelles Hinzufügen/Entfernen)
Werden beim Sync automatisch aktualisiert
10. Video-Einbettung
Warum: Manche Alben enthalten neben Fotos auch kurze Videos. Aktuell werden diese beim Sync ignoriert.
Umfang:
Unterstützte Formate: MP4, WebM
Video-Thumbnail: Erstes Frame extrahieren (FFmpeg oder statisches Platzhalter-Bild)
In der Lightbox: Video-Player statt Bild
Im Grid/Masonry: Play-Icon-Overlay
CAUTION
FFmpeg-Abhängigkeit ist auf Shared-Hosting problematisch. Fallback: Manuell hochgeladenes Thumbnail-Bild als Platzhalter verwenden.
11. Passwortgeschützte Alben
Warum: Manche Alben sollen nur für bestimmte Personen zugänglich sein (z.B. private Familienfotos, Kundenaufträge).
Umfang:
Neues Feld password in \#__wowgallery_albums
Frontend: Passwort-Formular vor der Galerie
Session-basierte Freischaltung (einmal eingeben reicht pro Sitzung)
Keine Joomla-ACL-Integration nötig — simpler Zugangsschutz
12. Import/Export
Warum: Backup und Migration von Alben zwischen Installationen. Auch nützlich für Staging → Produktion.
Umfang:
Export: JSON-Datei mit Album-Metadaten + Bild-Metadaten (ohne Binärdaten)
Import: JSON hochladen → Alben + Bilder werden angelegt, Sync wird getriggert
Optional: ZIP-Export mit Thumbnails
Datenbankmigrationen (v1.1.0)
Alle Schema-Änderungen in einer einzigen Migrationsdatei:
sql
-- admin/sql/updates/1.1.0.sql
-- Responsive Spalten
ALTER TABLE `#__wowgallery_albums`
ADD COLUMN `param_columns_tablet` tinyint unsigned DEFAULT NULL AFTER `param_columns`,
ADD COLUMN `param_columns_mobile` tinyint unsigned DEFAULT NULL AFTER `param_columns_tablet`;
-- AVIF-Qualität
ALTER TABLE `#__wowgallery_albums`
ADD COLUMN `param_quality_avif` tinyint unsigned DEFAULT NULL AFTER `param_quality_webp`;
-- Tags
CREATE TABLE IF NOT EXISTS `#__wowgallery_tags` (
`id` int unsigned NOT NULL AUTO_INCREMENT,
`title` varchar(100) NOT NULL,
`alias` varchar(100) NOT NULL,
`published` tinyint NOT NULL DEFAULT 1,
PRIMARY KEY (`id`),
UNIQUE KEY `idx_alias` (`alias`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `#__wowgallery_image_tags` (
`image_id` int unsigned NOT NULL,
`tag_id` int unsigned NOT NULL,
PRIMARY KEY (`image_id`, `tag_id`),
CONSTRAINT `fk_wowgallery_imagetag_image`
FOREIGN KEY (`image_id`) REFERENCES `#__wowgallery_images` (`id`)
ON DELETE CASCADE,
CONSTRAINT `fk_wowgallery_imagetag_tag`
FOREIGN KEY (`tag_id`) REFERENCES `#__wowgallery_tags` (`id`)
ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Passwortschutz (Nice-to-Have)
ALTER TABLE `#__wowgallery_albums`
ADD COLUMN `password` varchar(255) DEFAULT NULL AFTER `published`;
Versionierung \& Reihenfolge
⚠️ Failed to render Mermaid diagram: Invalid mermaid header
gantt
title WowGallery v1.1 Entwicklungsplan
dateFormat  YYYY-MM-DD
axisFormat  %d.%m.

    section Must-Have
    Dashboard + Sync-Monitor        :m1, 2026-06-15, 3d
    Bild-Manager (Admin)            :m2, after m1, 5d
    Drag & Drop Sortierung          :m3, after m2, 2d
    AVIF-Support                    :m4, after m3, 3d
    
    section Should-Have
    Responsive Spalten              :s1, after m4, 2d
    Cover-Picker                    :s2, after s1, 2d
    Frontend-Filter / Tags          :s3, after s2, 4d
    Batch-Operationen               :s4, after s3, 2d
    
    section Nice-to-Have
    Smarte Alben                    :n1, after s4, 3d
    Video-Einbettung                :n2, after n1, 4d
    Passwortschutz                  :n3, after n2, 1d
    Import/Export                   :n4, after n3, 3d
    User Review Required
IMPORTANT
Priorisierung bestätigen: Sind die 4 Must-Have-Features die richtigen? Gibt es etwas, das du höher oder niedriger einstufen würdest?
IMPORTANT
AVIF-Strategie: Sollen wir <picture>-Elemente mit Fallback verwenden (mehr Speicher, perfekte Browser-Kompatibilität) oder einfach nur ein Format pro Album (weniger komplex)?
IMPORTANT
Scope: Soll v1.1 alle 12 Features enthalten, oder sollen die Nice-to-Have-Features auf v1.2 verschoben werden?
Open Questions
Bild-Manager: Soll der Bild-Manager als eigenständiger Menüpunkt im Submenu erscheinen, oder nur über die Album-Bearbeitung erreichbar sein?
Tags: Sollen Tags album-übergreifend sein (ein Tag gilt für alle Alben) oder album-spezifisch?
Video: Ist FFmpeg auf deinem Hosting verfügbar, oder sollen wir nur manuell hochgeladene Video-Thumbnails unterstützen?
Dashboard: Soll das Dashboard die neue Standard-Startseite der Komponente werden (statt der Album-Liste)?
Verifizierungsplan
Automatisierte Tests
PHP-Syntax-Check aller neuen Dateien: php -l
SQL-Migration gegen eine Test-Datenbank ausführen (idempotent)
AVIF-Feature-Detection testen (mit und ohne imageavif())
Manuelle Verifikation
Dashboard: Korrekte Zählung bei 0, 1 und 500+ Bildern
Drag \& Drop: Reihenfolge speichern, Frontend-Sortierung prüfen
AVIF: Fallback auf WebP/JPG bei älteren Browsern testen
Responsive Spalten: Grid bei 320px, 768px, 1024px, 1920px prüfen
Cover-Picker: Modal-Dialog auf verschiedenen Template-Frameworks testen (Cassiopeia, Astroid, Helix)

Antworte

Das ist ein sehr gut durchdachter Feature-Plan. Ich beantworte alle offenen Fragen präzise und gebe meine Empfehlung zu jedem Punkt.

***

## Antworten auf die offenen Fragen

### Priorisierung — Bestätigung mit einem Tausch

Die 4 Must-Haves sind grundsätzlich richtig. Ich würde jedoch **AVIF (Must-Have 4) mit Responsive Spalten (Should-Have 5) tauschen**:

**Responsive Spalten → Must-Have.** Auf Mobilgeräten sind 4 feste Spalten schlicht nicht benutzbar. Das ist ein funktionales Problem, das jeden Besucher trifft — nicht nur Browser-Exoten mit AVIF-Support. Die Implementierung ist auch deutlich einfacher (3 CSS-Variablen + 3 Felder).

**AVIF → Should-Have.** Der Mehrwert ist real (~30% Größenersparnis), aber der Druck ist gering: WebP wird bereits ausgeliefert, alle modernen Browser unterstützen es. AVIF ist eine Optimierung, keine Reparatur. Außerdem hängt es an der AVIF-Strategie-Entscheidung (siehe unten), die erst geklärt sein muss.

Neue Reihenfolge Must-Have: Dashboard → Bild-Manager → Drag \& Drop → Responsive Spalten.

***

### AVIF-Strategie — Klare Empfehlung

**`<picture>`-Element mit Fallback** ist die architektonisch richtige Entscheidung — aus einem konkreten Grund: Ein Format pro Album bedeutet, dass der Admin entscheiden muss. AVIF wird er wählen, weil es besser ist. Dann öffnet jemand das Album mit Safari 15 oder einem älteren Android-Browser → kaputte Bilder.

Das `<picture>`-Element ist genau dafür erfunden. Der Speicher-Overhead ist überschaubar:


| Strategie | Derivate pro Bild | Speicher bei 5.000 Bildern |
| :-- | :-- | :-- |
| Nur JPG | 4 | Baseline |
| JPG + WebP | 8 | ~2× |
| JPG + WebP + AVIF | 12 | ~2,5× (AVIF ist kleiner als WebP) |

Netto ist der Speichermehrwert durch AVIF's Kompressionseffizienz fast neutral. Die Template-Anpassung der 4 Layouts ist einmalig und nicht komplex:

```php
// Vorher (WebP-only):
<source type="image/webp" srcset="...">
<img src="...jpg">

// Nachher (mit AVIF):
<?php if ($supportsAvif): ?>
<source type="image/avif" srcset="...">
<?php endif; ?>
<source type="image/webp" srcset="...">
<img src="...jpg">
```

`$supportsAvif` = `function_exists('imageavif') || extension_loaded('imagick')` — wird einmalig im `RenderService` bestimmt und als Template-Variable übergeben.

***

### Scope — v1.1 vs. v1.2

**Nice-to-Have-Features (9–12) auf v1.2 verschieben.** Die Begründung ist technisch:

- **Smarte Alben** erfordern einen neuen Query-Engine-Layer im `SyncService` — das ist kein kleines Feature.
- **Video-Einbettung** hat eine ungelöste FFmpeg-Abhängigkeit auf Shared Hosting.
- **Passwortschutz** ist isoliert einfach, aber wenn er falsch implementiert ist (z.B. Thumbnail-URLs ohne Schutz), entsteht ein falsches Sicherheitsgefühl.
- **Import/Export** braucht eine saubere Migrations-API, die erst nach stabilem v1.1 definierbar ist.

v1.1 mit 8 Features ist schon ein ambitionierter Release. Sauber fertig ist besser als 12 Features mit technischen Schulden.

***

### Bild-Manager — Erreichbarkeit

**Beides.** Eigenständiger Menüpunkt UND über Album-Bearbeitung erreichbar — aber unterschiedlich kontextualisiert:

```
Submenu:
├── Dashboard          (Standard-Startseite)
├── Alben              (Album-Liste)
└── Bilder             (Album-übergreifende Bildliste, filterbar nach Album)
```

Im Album-Bearbeitungsformular gibt es zusätzlich einen direkten Button „Bilder dieses Albums verwalten →" mit `?view=images&album_id=X` als Link. Das ist das Standard-Joomla-Pattern (z.B. com_content → Artikel-Manager ist auch separat UND über Kategorie erreichbar).

***

### Tags — Album-übergreifend

**Album-übergreifend** — aus zwei Gründen:

1. Das Schema im Plan ist bereits album-übergreifend (`#__wowgallery_tags` ohne `album_id`). Das ist korrekt.
2. Album-spezifische Tags würden bedeuten, dass „Sonnenuntergang" in Album A und „Sonnenuntergang" in Album B zwei verschiedene Einträge sind — das skaliert nicht und macht Cross-Album-Filter unmöglich.

Der Nachteil (Tag-Pool wächst global) ist durch eine einfache `published`-Spalte und ein Tag-Management-View lösbar — was im Plan bereits vorhanden ist.

***

### Video — FFmpeg-Frage

Ohne direkten Hosting-Zugang: **Kein FFmpeg in v1.1.** Stattdessen manuell hochgeladenes Thumbnail-Bild als Pflichtfeld, wenn eine Video-Datei im Ordner liegt. Der Sync erkennt `.mp4`/`.webm` → legt einen Image-Record mit `mime_type = 'video/mp4'` an → Frontend zeigt Play-Icon-Overlay über dem manuellen Thumbnail.

Das ist ehrlicher als eine FFmpeg-Abhängigkeit, die auf Shared Hosting mit 50% Wahrscheinlichkeit fehlt.

***

### Dashboard als Standard-Startseite

**Ja.** Das ist das richtige UX-Pattern für eine Komponente dieser Komplexität. Die Album-Liste ist ein Verwaltungs-Werkzeug, kein Einstiegspunkt. Das Dashboard gibt dem Admin sofort Orientierung: Wie viele Bilder, wie groß der Cache, gibt es Fehler?

```xml
<!-- wowgallery.xml — Submenu anpassen -->
<submenu>
    <menu link="option=com_wowgallery&amp;view=dashboard">Dashboard</menu>
    <menu link="option=com_wowgallery&amp;view=albums">Alben</menu>
    <menu link="option=com_wowgallery&amp;view=images">Bilder</menu>
</submenu>
```

`DisplayController::$defaultView` von `albums` auf `dashboard` ändern.

***

## Finaler v1.1 Scope — Empfehlung

| \# | Feature | Entscheidung |
| :-- | :-- | :-- |
| 1 | Admin-Dashboard + Sync-Monitor | ✅ Must-Have |
| 2 | Bild-Manager | ✅ Must-Have |
| 3 | Drag \& Drop Sortierung | ✅ Must-Have |
| 4 | **Responsive Spalten** | ✅ Must-Have (tauscht mit AVIF) |
| 5 | Cover-Picker | ✅ Should-Have |
| 6 | Frontend-Filter / Tags | ✅ Should-Have |
| 7 | Batch-Operationen | ✅ Should-Have |
| 8 | **AVIF-Support** mit `<picture>`-Fallback | ✅ Should-Have (tauscht mit Responsive) |
| 9–12 | Smarte Alben, Video, Passwort, Import/Export | 🔜 v1.2 |

Sobald du die Entscheidungen bestätigst, kann ich mit der konkreten Implementierung der einzelnen Features beginnen — am sinnvollsten in der Reihenfolge Dashboard → Bild-Manager → Drag \& Drop → Responsive Spalten, da jedes Feature auf dem vorherigen aufbaut.

