<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Implementierungsplan: Shortcode Guide Redesign (guide.php)

Der aktuelle Shortcode-Guide (admin/layouts/components/wowgallery/guide.php) besteht hauptsächlich aus einer langen Tabelle. Um der enorm gewachsenen Architektur (Cascading Settings, AVIF, Responsive Columns) gerecht zu werden, bauen wir den Guide von Grund auf neu auf – mit einem extrem aufgeräumten, modernen UX-Fokus.
Proposed Changes

1. Struktur \& UX-Design (guide.php)
Wir verabschieden uns von der endlosen Tabelle und setzen stattdessen auf Bootstrap 5 Accordions oder grouped Cards, um die Parameter in logische Blöcke zu unterteilen.
Die neuen Kategorien werden sein:
🎨 Layout \& Raster (layout, columns, columns_tablet, columns_mobile, row_height)
🚀 Performance \& Formate (image_format, quality_jpg, quality_webp, quality_avif, size)
🎬 Lightbox \& Effekte (lightbox, lightbox_effect, hover_effect, lightbox_duration)
🧭 Ladeverhalten \& Sortierung (limit, step, pagination, order)
⚙️ Erweiterte Features (captions, download, social_share, watermark, keyboard, class)
2. Visuelle Erklärung der "Cascading Settings"
Wir fügen eine kleine, grafische Sektion (mit CSS Flexbox/Icons) ein, die das Vererbungsprinzip verdeutlicht: Globale Optionen ➡️ Album Optionen ➡️ Shortcode Overrides Das macht es für den Endnutzer sofort greifbar, dass der Shortcode immer "gewinnt".
3. Pro-Tips / FAQ Sektion
Eine neue, kleine Sektion, die wichtige Fragen klärt:
Smart Albums: Werden über die Album-ID eingebunden ({wowgallery id=1}). Der Shortcode selbst benötigt keinen smart_filter Parameter.
Passwortschutz: Wird im Backend auf dem Album gesetzt und greift automatisch auch im Shortcode (inkl. Inline-Passwort-Formular).
4. Language Keys Updates (de-DE.com_wowgallery.ini)
Für die neuen Kategorien und Parameter-Beschreibungen (wie AVIF und Tablet/Mobile-Spalten) werden neue Language-Keys angelegt:
COM_WOWGALLERY_GUIDE_CAT_LAYOUT
COM_WOWGALLERY_GUIDE_CAT_PERFORMANCE
usw.
Nach der Anpassung des PHP-Templates werden die Skripte update_keys.js und translate_keys.js ausgeführt, um die Übersetzungen auf alle 7 Sprachen auszurollen.
Verification Plan
Nach den Änderungen bauen wir das Paket neu (node build.js 1.0.0).
Wir testen das Guide-Modal im Backend, um sicherzustellen, dass die Bootstrap-Klassen korrekt greifen und das Layout aufgeräumt und mobil nutzbar ist.
Der Code-Dump wird abschließend aktualisiert.

Anotwrte Gemini

Ich habe nun den vollständigen `guide.php`-Code aus dem Dump. Damit kann ich präzise antworten.

***

## Review: Shortcode Guide Redesign (guide.php)

**Kurzfazit: Der Plan ist gut durchdacht und technisch korrekt vorbereitet. Der Ist-Zustand aus dem Dump zeigt exakt das Problem, das behoben werden soll — und liefert gleichzeitig wichtige Hinweise für die Umsetzung.**

***

## Ist-Stand im Dump (Baseline)

Der aktuelle `guide.php` besteht aus:[^1]

1. Drei gleichgroße Bootstrap-Cards für die 3 Shortcode-Methoden (gut, bleibt erhalten)
2. Einer einzigen **langen `<table>`** mit allen Parametern — darunter bereits `qualityjpg`, `qualitywebp`, aber **`qualityavif` fehlt noch** in der Tabelle, ebenso `columns_tablet` und `columns_mobile` komplett
3. Einer `alert-warning`-Box mit dem Prioritäts-Hinweis

Die Tabelle hat außerdem **hartcodierte deutsche Texte** (`Anzahl der Bild-Spalten wird im Slider/Justified ignoriert.`), die nicht über Language-Keys laufen — das ist ein bekanntes Altlast-Problem, das das Redesign konsequent löst.[^1]

***

## Bewertung der Proposed Changes

### 1. Accordion-Struktur ✅ — mit einem Hinweis

Bootstrap 5 Accordions sind die richtige Wahl für ein Backend-Modal, das bereits `modal-xl modal-dialog-scrollable` nutzt.  Die Kategorisierung ist logisch. **Ein Detailhinweis:** Das `guide.php` wird per `LayoutHelper::render()` in `guide.php` (Modal-Wrapper) eingebettet — das bedeutet, Bootstrap 5 ist garantiert verfügbar, kein zusätzlicher CDN-Load nötig.[^1]

**Empfehlung:** Das erste Accordion-Panel (`🎨 Layout & Raster`) standardmäßig `show` rendern, damit der Nutzer beim Öffnen des Modals nicht auf einen leeren Zustand trifft.

### 2. Cascading-Grafik ✅ — konkrete Umsetzung vorschlagen

Die Flexbox-Visualisierung ist eine starke UX-Idee. Da das Backend Joomla's Admin-Template (Atum) mit Bootstrap 5 nutzt, lässt sich das elegant mit bestehenden Utility-Klassen umsetzen — kein Custom-CSS nötig:[^1]

```html
<div class="d-flex align-items-center gap-2 my-3 p-3 bg-light rounded border">
  <span class="badge bg-secondary">Globale Optionen</span>
  <span class="icon-arrow-right text-muted"></span>
  <span class="badge bg-info">Album-Einstellungen</span>
  <span class="icon-arrow-right text-muted"></span>
  <span class="badge bg-success">Shortcode-Override ✓</span>
</div>
```

Das ist wartbar, barrierefrei und braucht keine neuen Language-Keys für die Grafik selbst.

### 3. Pro-Tips / FAQ ✅ — wichtiger Zusatz zu Smart Albums

Der Hinweis auf Smart Albums ist essenziell, da `smart_filter` im Shortcode nicht existiert und Nutzer das erwarten könnten. **Ergänzung empfohlen:** Auch die neue AVIF-Unterstützung sollte als Pro-Tip erwähnt werden (`quality_avif` nur wirksam wenn Server libheif/Imagick AVIF-Support hat).

### 4. Language Keys ⚠️ — Scope-Problem beachten

Die neuen `COM_WOWGALLERY_GUIDE_CAT_*`-Keys sind sinnvoll. **Wichtiger Hinweis:** Der aktuelle `guide.php` enthält **hartcodierte DE-Strings** (z.B. `"Sortierung Dateiname, EXIF-Datum, Zufall oder manuell im Backend."`) die nicht über Language-Keys laufen.  Diese müssen beim Redesign ebenfalls auf Keys umgestellt werden — sonst bleibt der Guide für alle Nicht-DE-Nutzer teilweise deutsch, obwohl 7 Sprachen unterstützt werden.[^1]

***

## Vollständige Key-Liste für `de-DE.com_wowgallery.ini`

| Key | DE-Wert |
| :-- | :-- |
| `COM_WOWGALLERY_GUIDE_CAT_LAYOUT` | `🎨 Layout & Raster` |
| `COM_WOWGALLERY_GUIDE_CAT_PERFORMANCE` | `🚀 Performance & Formate` |
| `COM_WOWGALLERY_GUIDE_CAT_LIGHTBOX` | `🎬 Lightbox & Effekte` |
| `COM_WOWGALLERY_GUIDE_CAT_LOADING` | `🧭 Ladeverhalten & Sortierung` |
| `COM_WOWGALLERY_GUIDE_CAT_ADVANCED` | `⚙️ Erweiterte Features` |
| `COM_WOWGALLERY_GUIDE_CASCADE_TITLE` | `Vererbungs-Prinzip` |
| `COM_WOWGALLERY_GUIDE_CASCADE_DESC` | `Shortcode-Parameter überschreiben immer Album- und Globaleinstellungen.` |
| `COM_WOWGALLERY_GUIDE_TIP_SMART` | `Smart Albums werden über ihre Album-ID eingebunden. Kein `smart_filter`-Parameter im Shortcode nötig.` |
| `COM_WOWGALLERY_GUIDE_TIP_PASSWORD` | `Passwortschutz wird am Album gesetzt und greift automatisch auch im Shortcode — inkl. Inline-Eingabeformular.` |
| `COM_WOWGALLERY_GUIDE_TIP_AVIF` | `AVIF-Qualität (`quality_avif`) ist nur wirksam, wenn der Server Imagick mit AVIF-Support bereitstellt.` |


***

## Verification-Plan — Ergänzung

Der manuelle Test sollte explizit auf **mobile Darstellung im Backend** (responsives Modal) prüfen — Joomla-Admins öffnen das Backend zunehmend auf Tablets. Das `modal-xl` mit `modal-dialog-scrollable` ist bereits korrekt konfiguriert,  aber Accordion-Panels auf `<768px` können bei langen `<code>`-Inhalten horizontal überlaufen. Ein gezielter Check bei 375px Viewport-Breite ist daher empfohlen.[^1]

**Freigabe für Umsetzung: ✅** — mit den genannten Ergänzungen (hartcodierte Strings ersetzen, AVIF-Tipp, erstes Panel `show`).

<div align="center">⁂</div>

[^1]: wowgallery_allcode_dump_1781102782053.txt

