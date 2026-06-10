<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Hast du wirklichen alle Features aller Codes berücksichtigt. Wirklich?

Nein. Ich hatte nicht alles. Jetzt habe ich den Code vollständig durchgescannt — und hier ist der ehrliche, vollständige Befund:

***

## Vollständiges Config-Audit — Was wirklich im Code steckt

### Was mein letztes Gutachten übersehen hat

**6 konkrete Features aus dem Codebestand fehlen komplett im Plan und in meiner letzten Antwort.**

***

### ❌ Vergessen 1 — `password` (Album-Passwortschutz) gehört in die Globale Config

Das `password`-Feld existiert in `album.xml` unter `fieldset name="advanced"` und in der Datenbanktabelle.  Im `AlbumRepository::saveAlbum()` wird es gehasht via `password_hash()`. Aktuell kann ein Passwort nur **pro Album** gesetzt werden. Es gibt aber **keine globale Standardeinstellung**, ob der Passwortschutz feature-seitig aktiviert oder deaktiviert ist. Ein sinnvolles globales Feld wäre:[^1]

```xml
<field name="password_protection_enabled" type="radio" default="1" />
```

Tab: **Allgemein** — steuert ob das Feature überhaupt sichtbar/nutzbar ist.

***

### ❌ Vergessen 2 — `smartfilter` als Globale Option fehlt komplett

`smartfilter` ist in `album.xml` als `fieldset name="advanced"` vorhanden.  Es ist ein JSON-Textarea-Feld mit Whitelist-Validierung auf `tags`, `date`, `title`, `filename`, `ordering` und definierten Operatoren. Der `AlbumRepository` validiert und sanitiert diesen Wert explizit. Im Plan und in meiner Antwort: **null**. Ein globaler Smart-Filter-Default (z.B. für Smart Albums ohne eigenen Filter) sollte in den Globalen Optionen als eigener Tab oder zumindest als Sub-Sektion sitzen.[^1]

***

### ❌ Vergessen 3 — `clearCache` Action hat keine konfigurierbare Cache-Path-Option

`AlbumsController::clearCache()` löscht hartkodiert `JPATH_SITE . '/media/com_wowgallery/cache'`.  Das ist der Thumbnail-Cache-Pfad. Dieser Pfad ist nirgendwo konfigurierbar — er sollte als `cache_path` oder zumindest als `cache_dir_name` in den Allgemein-Tab, damit Hosting-Setups mit gemappten Media-Verzeichnissen funktionieren.[^1]

***

### ❌ Vergessen 4 — `wowgallery_derivatives` Tabelle: `variant_type` ist nicht konfigurierbar

Die `wowgalleryderivatives`-Tabelle speichert `variant_type` (z.B. `thumb_s`, `thumb_m`, `thumb_l`, `thumb_xl`, `poster`).  `SettingsResolver::DEFAULTS` zeigt `size => m` als Standard. Es gibt aber **keine globale Einstellung**, welche Derivative-Varianten überhaupt generiert werden sollen — aktuell werden offensichtlich alle vier Größen generiert. Ein `derivative_sizes` (Mehrfachauswahl: s, m, l, xl) im Tab **Thumbnails** würde hier Speicherplatz und CPU sparen.[^1]

***

### ❌ Vergessen 5 — `SettingsResolver::DEFAULTS` enthält Werte, die nirgendwo in der Config stehen

Ein direkter Code-Vergleich zeigt: `SettingsResolver::DEFAULTS` definiert folgende Keys, die **nicht in `config.xml`** auftauchen:[^1]


| Key in DEFAULTS | Wert | In config.xml? |
| :-- | :-- | :-- |
| `watermarkopacity` | `0` | ✅ ja |
| `watermarkimage` | `''` | ✅ ja |
| `watermarktext` | `''` | ✅ ja |
| `qualityavif` | `60` | ✅ ja |
| `pagination` | `none` | ✅ ja |
| `socialshare` | `0` | ✅ ja |
| **`colorbg`** | `''` | ✅ ja (als `param_color_bg`) |
| **`hovereffect`** | `zoom` | ✅ ja |
| **`captions`** | `hover` | ✅ ja |

Das ist vollständig. Der `SettingsResolver` und `config.xml` sind synchron — das war mein Irrtum in der letzten Runde zu behaupten, `max_retries` sei dort sichtbar. Es ist **nicht** im `SettingsResolver::DEFAULTS` und wird also **nicht** als kaskadierender Parameter behandelt, sondern ist reine Queue-Infrastruktur.

***

### ❌ Vergessen 6 — JSON-LD / Schema.org ist konfigurationslos

`AlbumHtmlView` ruft `generateJsonLd()` auf, das Schema.org `ImageGallery`-Markup generiert.  `JSONLD_MAX_IMAGES` ist hartkodiert. Es gibt keine globale Option `jsonld_enabled` (An/Aus für SEO-Markup) und kein `jsonld_max_images`. Das gehört in einen neuen Tab **SEO** oder als Untergruppe im Tab **Allgemein**.[^1]

***

## Vollständige \& korrigierte Tab-Struktur

| Tab (fieldset) | Felder — vollständig |
| :-- | :-- |
| **general** | `sync_batch_size`, `sync_worker_max_time`, `sync_max_retries`, `exif_read_enabled`, `exif_strip_gps`, `password_protection_enabled`, `cache_path`, `jsonld_enabled`, `jsonld_max_images`, `param_order`, `param_pagination`, `param_limit`, `param_step` |
| **layout** | `param_layout`, `param_columns`, `param_columns_tablet`, `param_columns_mobile`, `param_row_height`, `param_color_bg`, `param_color_text_below`, `param_color_bg_overlay`, `param_color_text_overlay` |
| **thumbnails** | `param_image_format`, `param_quality_jpg`, `param_quality_webp`, `param_quality_avif`, `param_size`, `derivative_sizes` *(neu)*, `param_watermark`, `watermark_image`, `watermark_text`, `watermark_opacity` |
| **lightbox** | `param_lightbox`, `param_lightbox_effect`, `param_lightbox_duration`, `param_hover_effect`, `param_captions`, `param_download`, `param_social_share`, `param_keyboard` |
| **smartalbums** *(neu!)* | `smartfilter` (globaler Default-Filter als JSON), `smart_album_enabled` |

Der `fieldset name="component"` (alter Monolith) muss vollständig entfernt werden.  Der `clearCache`-Button im Dashboard-View sollte nach der Config-Umstellung dynamisch den konfigurierten `cache_path` lesen statt ihn hartzukodieren.[^1]

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6.txt

