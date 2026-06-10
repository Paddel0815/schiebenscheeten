<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Implementierungsplan: Backend-Anpassungen \& Globale Optionen

Nachdem wir im Frontend und im Core-Service (Sync-Queue, Smart Albums, Derivate, Layouts) massiv Features hinzugefügt haben, ist die Joomla-Backend-Oberfläche (insbesondere die Konfiguration) noch auf dem alten Stand. Die globale Konfiguration (config.xml) ist derzeit eine riesige, unübersichtliche Liste von knapp 30 Einstellungen in einem einzigen Tab.
Wir strukturieren das jetzt professionell um und binden die neuen Core-Features ein.
Proposed Changes: config.xml (Globale Optionen)
Wir teilen die config.xml in sinnvolle, übersichtliche Tabs auf und fügen Konfigurationsmöglichkeiten für die neuen Features (wie die asynchrone Sync-Queue) hinzu.

1. Tab: Allgemein (fieldset name="general")
Synchronisation (Neu): sync_batch_size (Wie viele Bilder sollen pro Ajax/CLI-Job verarbeitet werden? Standard: 20).
Upload (Neu): upload_chunk_size (Falls wir später Chunking aktivieren) oder generelle Upload-Limits.
Listen \& Sortierung: param_order, param_pagination, param_limit, param_step.
2. Tab: Darstellung (fieldset name="layout")
Hier landen alle Parameter, die das Grid/Mauerwerk steuern:
param_layout (Grid, Masonry, Justified, Slider)
param_columns, param_columns_tablet, param_columns_mobile
param_row_height
param_captions
param_color_bg, param_color_text_below, param_color_bg_overlay, param_color_text_overlay
3. Tab: Thumbnails \& Derivate (fieldset name="thumbnails")
Das Herzstück des neuen ThumbnailService:
param_image_format (JPG, WebP, AVIF)
param_quality_jpg, param_quality_webp, param_quality_avif
param_size (s, m, l, xl)
param_watermark, watermark_image, watermark_text, watermark_opacity
4. Tab: Lightbox (fieldset name="lightbox")
Alles rund um PhotoSwipe:
param_lightbox (An/Aus)
param_lightbox_effect, param_lightbox_duration
param_hover_effect
param_download
param_social_share
param_keyboard
Proposed Changes: Sprachdateien (com_wowgallery.ini)
Wir werden das Node.js Skript (add_more_keys.js) aktualisieren, um die neuen Feld-Labels (COM_WOWGALLERY_CONFIG_TAB_GENERAL, COM_WOWGALLERY_FIELD_SYNC_BATCH, etc.) automatisch in alle 7 Sprachen zu übersetzen und einzufügen.
Verification Plan
config.xml strukturieren.
add_more_keys.js anpassen und ausführen.
Ins Joomla Backend gehen und den "Optionen" Button klicken. Prüfen, ob saubere, moderne Tabs (Allgemein, Darstellung, Thumbnails, Lightbox) gerendert werden.
Prüfen, ob die neuen Werte wie sync_batch_size beim Speichern korrekt in der Datenbank (\#__extensions) landen.

Haben wir dann an alle Features und Optionen für die Globalen Einstellungen gedacht, Pürfe auf mehr oder andere...

Antworte an Gemni

Vollständiger Code-Sicht vorhanden. Hier ist das vollständige Gegengutachten:

***

## Gegengutachten: config.xml Restrukturierung \& Globale Optionen

Dein Plan ist strukturell gut — aber an **fünf konkreten Stellen** ist er unvollständig oder riskant.

***

## ✅ Bestätigte \& korrekte Punkte

Die vier Tab-Aufteilung (Allgemein / Darstellung / Thumbnails / Lightbox) ist fachlich richtig und bildet die tatsächliche Struktur des Codes korrekt ab.  Alle 29 bestehenden Felder aus der aktuellen monolithischen `config.xml` sind in den vier Tabs wiederzufinden — keine Felder fallen durch das Raster.[^1]

***

## ⚠️ Befund 1 — `param_captions` liegt im falschen Tab

Der Plan ordnet `param_captions` dem **Tab "Darstellung"** zu. Im Code ist `param_captions` aber direkt mit dem Lightbox-System verknüpft — sie steuert, ob Bildtitel als Hover-Overlay oder unterhalb erscheinen, was PhotoSwipe-kompatibel sein muss.[^1]

**Empfehlung:** `param_captions` gehört in **Tab "Lightbox"**, direkt neben `param_hover_effect`. Im Tab Darstellung bleibt nur das Grid-Layout (Layout, Spalten, Zeilenhöhe, Farben).

***

## ⚠️ Befund 2 — Fehlende Features, die in die Config gehören

Der Code zeigt mehrere Stellen, an denen Parameter bereits existieren oder genutzt werden, die im Plan **komplett fehlen**:

**a) `SyncImagesCommand` — `max-time` als globale Option**
Der CLI-Command hat `--max-time` (default: 55 Sekunden) als Kommandozeilen-Option hartkodiert.  Das ist ein Deployment-Problem: jeder Servertyp (Shared Hosting, VPS, managed WordPress-ähnliche Umgebung) braucht andere Werte. Dieses sollte als `sync_worker_max_time` in den Allgemein-Tab.[^1]

**b) `max_retries` — fehlt komplett**
`SyncQueueRepository` und die `ProcessImageJobHandler`-Fehlerlogik arbeiten mit einem Retry-Mechanismus. Es gibt im Code Stellen, die auf einen `max_retries`-Wert zugreifen — dieser ist aber nirgendwo konfigurierbar.  Gehört in Tab Allgemein: `sync_max_retries` (Standard: 3).[^1]

**c) `SyncService` → `autoSelectCover` — Orientierungs-Schwellwert fehlt**
`autoSelectCover()` filtert auf `width > height` — diese Definition von "Querformat" ist hartkodiert.  Für Quadratbilder (1:1) oder fast-quadratische Bilder kann das Cover-Auswahl-Verhalten unerwünscht sein. Ein `cover_min_landscape_ratio` (Standard: `1.0`, Typ: `number`, Bereich 0.5–2.0) wäre hier konfigurierbar.[^1]

***

## ⚠️ Befund 3 — `sync_batch_size` ist doppelt definiert

Der Plan schlägt `sync_batch_size` (Standard: 20) für Tab Allgemein vor. Der Code zeigt aber in `SyncImagesCommand`:

```php
$limit = 50;
$jobs = $this->queueRepo->getPendingJobs($limit);
```

Der hartkodierte Wert ist **50**, nicht 20.  Wenn `sync_batch_size` in der Config auf 20 steht, der Code aber `50` hartkodiert hat, wird die Config-Einstellung stillschweigend ignoriert. **Der `SyncImagesCommand` muss gleichzeitig angepasst werden**, um `$params->get('sync_batch_size', 50)` zu lesen.[^1]

***

## ⚠️ Befund 4 — Tab Allgemein: Fehlende Kategorie "EXIF"

Im Code nutzt `ProcessImageJobHandler` EXIF-Daten (Aufnahmedatum, Orientierung, GPS). Es gibt aktuell **keine globale Einstellung**, ob EXIF gelesen werden soll oder nicht. Das ist besonders relevant für Datenschutz-Szenarien (GPS-Koordinaten aus öffentlichen Fotos). Vorschlag für Tab Allgemein:

```xml
<field name="exif_read_enabled" type="radio" default="1" />
<field name="exif_strip_gps" type="radio" default="0" />
```


***

## ⚠️ Befund 5 — `fieldset name="component"` muss weg

Die aktuelle `config.xml` hat einen einzigen Fieldset `name="component"` mit `label="COM_WOWGALLERY_CONFIG_LABEL"`.  Joomla rendert dieses als ersten Tab mit dem Label als Tab-Titel. Bei der Umstrukturierung auf 4 Tabs muss der alte `fieldset name="component"` vollständig entfernt werden — andernfalls erscheint ein fünfter, leerer oder doppelter Tab im Backend.[^1]

***

## Vollständige Tab-Empfehlung

| Tab (fieldset) | Felder (inkl. Ergänzungen) |
| :-- | :-- |
| **general** | `sync_batch_size`, `sync_worker_max_time`, `sync_max_retries`, `exif_read_enabled`, `exif_strip_gps`, `param_order`, `param_pagination`, `param_limit`, `param_step` |
| **layout** | `param_layout`, `param_columns`, `param_columns_tablet`, `param_columns_mobile`, `param_row_height`, `param_color_bg`, `param_color_text_below`, `param_color_bg_overlay`, `param_color_text_overlay` |
| **thumbnails** | `param_image_format`, `param_quality_jpg`, `param_quality_webp`, `param_quality_avif`, `param_size`, `param_watermark`, `watermark_image`, `watermark_text`, `watermark_opacity` |
| **lightbox** | `param_lightbox`, `param_lightbox_effect`, `param_lightbox_duration`, `param_hover_effect`, `param_captions` *(verschoben!)*, `param_download`, `param_social_share`, `param_keyboard` |


***

## Verification Plan — Ergänzung

Der bestehende Verification Plan ist korrekt, braucht aber zwei zusätzliche Checks:

1. **`SyncImagesCommand.php` muss die neue `sync_batch_size`-Option lesen** — sonst ist die Config-Einstellung wirkungslos. Test: Config auf `sync_batch_size = 5` setzen und prüfen ob `getPendingJobs(5)` aufgerufen wird.
2. **Joomla `#__extensions` Parameterfeld prüfen** — nach dem Speichern der Optionen muss `SELECT params FROM #__extensions WHERE element = 'com_wowgallery'` die neuen Felder (`sync_batch_size`, `sync_worker_max_time` etc.) als JSON-Keys enthalten. Dieser Test fehlt im Plan komplett.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6.txt

