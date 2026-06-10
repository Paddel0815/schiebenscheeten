# WowGallery - Benutzerhandbuch

Willkommen zur **WowGallery**, einer modernen, performanten und mobil-optimierten Bildergalerie für Joomla 4 & 5.
Diese Erweiterung nutzt modernste Web-Technologien wie PhotoSwipe v5, CSS Grid/Masonry, automatische Thumbnails, WebP-Support und Schema.org JSON-LD SEO-Optimierung.

## 1. Das Konzept (Kaskadierung / Cascading)

WowGallery nutzt ein Kaskaden-System für alle Einstellungen (Sortierung, Limit, Layout, Wasserzeichen, Bildunterschriften etc.). Die Reihenfolge der Prioritäten ist:

1. **Shortcode / Modul** (Höchste Priorität, überschreibt alles)
2. **Album-Einstellungen** (Überschreibt die globalen Einstellungen)
3. **Globale Optionen** (Niedrigste Priorität, greift, wenn sonst nichts definiert ist)

**Wichtig:** Wenn du ein Wasserzeichen möchtest, aktiviere es am besten in den globalen Komponenten-Optionen. Du kannst es dann für einzelne Alben deaktivieren oder aktivieren.

## 2. Alben erstellen und synchronisieren

1. Gehe im Joomla Backend zu **Komponenten > WowGallery > Alben**.
2. Klicke auf **Neu**.
3. Wähle unter `Ordnerpfad` den gewünschten Ordner aus dem Joomla `images/`-Verzeichnis.
4. Lasse alle Einstellungen im Reiter "Darstellungs-Einstellungen" auf `(Vererbt)`, es sei denn, du willst für genau dieses Album eine Abweichung (z. B. ein anderes Layout).
5. Speichern und schließen.
6. Wähle das Album in der Liste aus und klicke oben auf **Synchronisieren**. 
   - Die Galerie durchsucht nun den Ordner nach neuen Bildern.
   - Es werden automatisch responsiven Thumbnails (`s, m, l, xl`) generiert (sowie Wasserzeichen angewendet, falls aktiviert).
   - Dieser Prozess passiert komplett im Hintergrund, du musst nichts weiter tun!

## 3. Bilder in Beiträgen anzeigen (Shortcodes)

Um ein Album in einem normalen Joomla-Beitrag anzuzeigen, schreibe einfach folgenden Shortcode in den Text-Editor:

`{wowgallery id=1}`
*(Zeigt das Album mit der ID 1 an)*

### Zusätzliche Parameter (Overrides)
Du kannst das Aussehen eines Albums nur für diesen einen Beitrag verändern, ohne das Album im Backend anzufassen:

- `{wowgallery id=1 layout="masonry"}` (Erzwingt das Pinterest-Layout)
- `{wowgallery id=1 columns=5 limit=10}` (Erzwingt 5 Spalten und zeigt maximal 10 Bilder an)
- `{wowgallery id=1 order="random"}` (Mischt die Bilder bei jedem Neuladen)

**Verfügbare Parameter:**
`layout` (grid, justified, masonry, slider), `columns` (2-6), `size` (s, m, l, xl), `lightbox` (1/0), `captions` (hover/below/none), `watermark` (1/0), `order` (filename, date_taken, random, ordering), `limit` (Zahl).

## 4. Wasserzeichen (Watermarks)

1. Lade dein Logo als transparentes PNG in die Medienverwaltung hoch.
2. Gehe in WowGallery zu **Optionen** (oben rechts).
3. Wähle bei `Wasserzeichen-Bild` dein PNG aus.
4. Stelle die Deckkraft (z. B. 40%) ein.
5. Speichern.

Damit das Wasserzeichen auf neue Bilder angewandt wird, muss im Album "Wasserzeichen: Ja" oder "(Vererbt)" stehen, wenn die globale Einstellung "Ja" ist.
Wenn du Bilder bereits hochgeladen hast und das Wasserzeichen *nachträglich* ändern möchtest, musst du in der Album-Übersicht auf das Album klicken und **Thumbnails neu erstellen** wählen.

## 5. Download-Button in der Lightbox

Der Download-Button ist standardmäßig in der Lightbox sichtbar, wenn er aktiviert wurde. Er erscheint am unteren Bildschirmrand als großer "Download"-Pill-Button, sobald ein Benutzer auf ein Bild klickt.

*© Patrick Manneck, IT-Service-Harpstedt*
