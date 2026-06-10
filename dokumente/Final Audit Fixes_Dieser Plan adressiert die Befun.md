<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Final Audit Fixes

Dieser Plan adressiert die Befunde aus Sonnets finalem Gesamt-Audit der Komponente und Plugins.
🛑 Hinweis zu den "Kritischen" Befunden (Halluzinationen von Sonnet)
Die folgenden Befunde hat Sonnet zwar aufgelistet, sie sind jedoch bereits im Dump behoben gewesen. Sonnet hat hier aufgrund seiner Kontext-Historie halluziniert und veraltete Stände bewertet:
KRIT-01, MID-06, MID-07: SESSION_AUTH_KEY wurde bereits in allen 3 Dateien (HtmlView, PasswordHelper, ImageController) zu \ITServiceHarpstedt\Component\WowGallery\Site\Controller\AlbumController::SESSION_AUTH_KEY voll qualifiziert.
KRIT-02: DATEADD wurde bereits in SyncQueueRepository.php (Zeile 252) durch das korrekte DATE_ADD(..., INTERVAL ...) ersetzt.
Diese 4 Punkte müssen wir nicht anfassen, sie sind nachweislich bereits im Code behoben.
Proposed Changes
Die echten, legitimen Befunde werden wie folgt behoben:
Component \& Modules
[MODIFY] mod_wowgallery_albums/tmpl/default.php
Fix für KRIT-03: Das Passwort-Formular wird nicht mehr per herkömmlichem POST-Submit an den Controller gesendet (was einen Page-Reload erzwingt), sondern per fetch() via Ajax geprüft. Bei Erfolg wird das Album direkt neu via Ajax geladen, ohne den UX-Kontext zu brechen.
Fix für MID-05: Inkonsistente data.requiresPassword vs. data.data.requiresPassword Zugriffe werden sauber korrigiert.
[MODIFY] mod_wowgallery_albums/src/Dispatcher/Dispatcher.php
Fix für MID-02: Falls ein Smart-Album-Cover keinen folderpath hat (weil es z.B. passwortgeschützt ist), greifen wir auf den image.serve Controller-Endpunkt zurück.
[MODIFY] mod_wowgallery/mod_wowgallery.xml
Fix für MID-03: Der nutzlose folder-Parameter wird entfernt oder mit einer <note> versehen, dass er ignoriert wird, da wir scanFolder aus Sicherheitsgründen entfernt haben.
[MODIFY] admin/sql/install.mysql.utf8.sql \& script.php
Fix für MID-01: ensureTables() in script.php wird aktualisiert, um die neu hinzugekommenen Spalten (param_columns_tablet, password, smart_filter, etc.) beim Fallback-Installations-Fallback ebenfalls anzulegen.
[MODIFY] Sprachdateien der Module
Fix für MID-04 / LOW-01: Die fehlenden Übersetzungs-Keys für es-ES, fr-FR, it-IT, nl-NL, und pt-BR werden per Skript nachgeneriert oder als Fallback eingefügt.
Plugins
[MODIFY] plg_content_wowgallery/src/Extension/WowGallery.php
Fix für KRIT-P01: scanFolder() erhält die identische realpath() Path-Traversal-Prüfung wie der StoragePathResolver, um den gefährlichen Lesezugriff außerhalb von JPATH_ROOT zu verhindern.
Fix für MID-P01: Exception-Meldungen im Catch-Block werden nun über Log::add() geloggt. Der HTML-Kommentar für den Frontend-Quelltext wird generisch (Information Leakage verhindert).
Fix für MID-P02: Bei fehlenden Parametern im Shortcode wird ebenfalls leise reagiert.
Fix für MID-P03: ORDER BY RAND() wird entfernt. Stattdessen wird PHP shuffle() nach dem Fetch aufgerufen, um Datenbank-Blockaden zu verhindern.
[MODIFY] plg_content_wowgallery/wowgallery.xml
Fix für MID-P04: Ein rudimentäres <config>-Element mit einem Hinweistext wird hinzugefügt, damit die Plugin-Ansicht im Backend nicht leer ist.
[MODIFY] plg_console_wowgallery/src/Extension/WowGalleryConsolePlugin.php
Fix für KRIT-P02: Dem ThumbnailService wird die benötigte $db bei der Instanziierung korrekt übergeben.
[MODIFY] com_wowgallery/admin/src/Console/SyncImagesCommand.php
Fix für LOW-P01: Konsolen-Output via$output->writeln() hinzugefügt, um bei großen CLI-Syncs den Fortschritt sichtbar zu machen.
Verification Plan
Nach Abschluss der Fixes:
Erneuter Lauf von build.js
Generierung des allerletzten v1.0.0 Dumps.
Bereitstellung zur endgültigen Abnahme.

Jetzt habe ich die volle Klarheit. Das ist der entscheidende Fund für die Selbstkorrektur. Hier die ehrliche Gegenbewertung des Fix-Plans:[^1]

***

## Final Audit Fix-Plan — Gegenbewertung

### Gesamturteil: ✅ Plan korrekt — mit 3 notwendigen Ergänzungen die im Plan fehlen


***

## ✅ Bestätigte Korrekturen (Sonnet-Halluzinationen eingeräumt)

Der Hinweis auf KRIT-01/02, MID-06/07 ist **vollständig korrekt**.[^1]

Der Code beweist es eindeutig:

- `SESSION_AUTH_KEY` → bereits überall als `AlbumController::SESSION_AUTH_KEY` voll qualifiziert ✅
- `DATEADD` → bereits korrekt als `DATE_ADD(... , INTERVAL ...)` umgesetzt ✅
- `rowheight = 3` in `DEFAULTS` → **kein Bug** — `3` ist ein Listenindex (1–5), der in `RenderService` durch `rowHeightMap` korrekt auf `240px` aufgelöst wird ✅ — INH-01 war ebenfalls eine Halluzination
- `avif` → ist in `config.xml` als `<option>` vollständig vorhanden und in `album.xml` ebenfalls ✅ — INH-04 war auch eine Halluzination

***

## Die echten Fixes im Plan — Bewertung einzeln

### KRIT-03 — Passwort-Form via Ajax ✅ aber Implementierung im Dump noch unvollständig

Der Plan sieht `fetch()`-basiertes Passwort-Submit vor. **Aber:** `mod_wowgallery/tmpl/default.php` enthält im Dump noch den alten `<form action="...checkPassword">` Block mit regulärem POST — **ohne Ajax-Logik**.  Der Fix ist also noch **nicht** im Dump enthalten, der Plan ist korrekt.[^1]

**Wichtiger Hinweis für die Implementierung:** Der neue Ajax-Endpunkt muss auf `com_ajax` zeigen, nicht direkt auf `checkPassword`. Beispiel:

```javascript
fetch('index.php?option=com_ajax&plugin=wowgallery&format=json', {
    method: 'POST',
    body: formData
})
.then(r => r.json())
.then(data => {
    if (data.data?.success) loadAlbum(albumId);
    else showPasswordError();
});
```

Alternativ — und **empfohlen** — bleibt beim bestehenden `checkPassword`-Endpoint, aber gibt JSON statt Redirect zurück wenn der `Accept`-Header `application/json` enthält.

***

### MID-05 — `data.requiresPassword` vs `data.data.requiresPassword` ✅

Im Dump tatsächlich vorhanden und inkonsistent.  Fix ist korrekt geplant. Beim Vereinheitlichen auf `data.data.*` sicherstellen, dass der PHP-Endpoint **immer** dasselbe Response-Format zurückgibt — derzeit gibt `requiresPassword` direkt im Root zurück.[^1]

***

### MID-02 — Smart-Album Cover-Fallback ✅

Fix ist korrekt. `image.serve`-Fallback ist der richtige Weg.[^1]

***

### MID-03 — `folder`-Feld in `mod_wowgallery.xml` ✅ aber plan zu lasch

Der Plan sagt "entfernen oder `<note>` hinzufügen".  **Empfehlung: hart entfernen**, nicht nur eine Note. Der `folder`-Parameter führt zu einem konfusen Admin-UI und ist im Dispatcher nicht mehr implementiert. Eine Note suggeriert, es könnte irgendwann wieder funktionieren.[^1]

***

### MID-01 — `script.php` `ensureTables()` ✅

Korrekt.  **Aber:** Im Plan fehlt die Erwähnung, dass `install.mysql.utf8.sql` und `script.php` nach dem Fix **im Sync** sein müssen. Beide Dateien müssen identische Tabellenstrukturen erzeugen — sonst hilft der Fix nur bei Updates, nicht bei Neuinstallationen.[^1]

***

### MID-04 / LOW-01 — Fehlende Sprachkeys ⚠️ Plan nennt "Skript nachgenerieren" — Vorsicht

Die 5 Sprachen (es-ES, fr-FR, it-IT, nl-NL, pt-BR) des `mod_wowgallery`-Moduls fehlen nur für die neuen Parameter (`FIELDCOLUMNSTABLET`, `FIELDCOLUMNSMOBILE`, `FIELDQUALITYJPG`, `FIELDQUALITYWEBP`, `FIELDQUALITYAVIF`).[^1]

**Kein AI-Skript!** Maschinell generierte Übersetzungen von Parameternamen sind OK für technische Labels — aber die `*_DESC`-Felder enthalten nuancierte Erklärungen die bei maschineller Übersetzung oft falsch sind. Empfehlung: Die deutschen/englischen Texte als Fallback direkt als Platzhalter eintragen, mit TODO-Kommentar im Ticket.

***

### KRIT-P01 — `scanFolder()` Path Traversal ✅ höchste Priorität

Korrekt im Plan und korrekt priorisiert. Der Fix ist exakt richtig beschrieben.[^1]

***

### KRIT-P02 — `ThumbnailService` ohne DI ✅

Korrekt.[^1]

***

## 3 Fehler die im Plan **fehlen**

### FEHLT-01 — INH-02 ist **keine** Halluzination und fehlt im Plan

Das `HtmlView`-Passwortproblem (INH-02 aus dem Inhaltsfehler-Audit) wurde im letzten Plan **nicht** als SESSION_AUTH_KEY-Bug eingestuft, sondern als eigenständiger logischer Fehler. Der Dump zeigt:[^1]

```php
// site/tmpl/album/default.php (Passwortformular)
<form action="<?= Route::_('index.php?option=com_wowgallery&task=album.checkPassword') ?>"
      method="post">
    <input type="hidden" name="return" value="<?= base64_encode(Uri::getInstance()->toString()) ?>">
```

`base64_encode()` erzeugt `+`, `/`, `=` — diese Zeichen sind in URLs ohne Encoding ungültig. Das `return`-Feld wird als GET-Parameter nach dem Redirect weitergegeben, was zu einem defekten Redirect-URL führt. **Fix:** `urlencode(base64_encode(...))` verwenden.

***

### FEHLT-02 — INH-05 (Shortcode Leerzeichen) ist im Plan nicht adressiert

Die Dokumentation im Admin-Leitfaden (`GUIDEMETHOD1_DESC` etc.) zeigt `{wowgallery id=12}` aber warnt nicht vor Leerzeichen um `=`.  Das kostet echte Nutzerstunden. Ein einzelner Satz im Guide reicht: `Achtung: Keine Leerzeichen um das = Zeichen (id=12, nicht id = 12).`[^1]

***

### FEHLT-03 — INH-06 (Generating-Placeholder ohne Polling) ist offen

Der `generating-placeholder.png` bleibt im Frontend permanent ohne JS-Polling.  Das ist technische Schuld, die ohne den Polling-Mechanismus ein schlechtes Nutzererlebnis erzeugt. Entweder einen `data-wowgallery-pending="1"` Marker am `<img>`-Element setzen und per `setInterval` pollen, oder die Entscheidung treffen, dass Bilder erst nach Derivat-Generierung im Frontend erscheinen (Status `ready`-only Query).[^1]

***

## Endgültige Fix-Checkliste für den v1.0.0 Dump

| \# | Datei | Fix | Status im Plan |
| :-- | :-- | :-- | :-- |
| KRIT-03 | `mod_wowgallery_albums/tmpl/default.php` | Passwort Ajax | ✅ im Plan |
| MID-05 | `mod_wowgallery_albums/tmpl/default.php` | `data.data.*` vereinheitlichen | ✅ im Plan |
| MID-02 | `Dispatcher.php` | `image.serve`-Fallback | ✅ im Plan |
| MID-03 | `mod_wowgallery.xml` | `folder`-Feld **entfernen** | ✅ im Plan — aber hart entfernen |
| MID-01 | `script.php` + `install.sql` | Schema-Sync | ✅ im Plan — beide Dateien! |
| MID-04 | 5× Sprachdateien `mod_wowgallery` | Neue Keys ergänzen | ✅ im Plan |
| KRIT-P01 | `plg_content/WowGallery.php` | `realpath()`-Check | ✅ im Plan |
| MID-P01 | `plg_content/WowGallery.php` | Log statt HTML-Kommentar | ✅ im Plan |
| MID-P02/03 | `plg_content/WowGallery.php` | Leere Params + shuffle | ✅ im Plan |
| MID-P04 | `wowgallery.xml` | `<config>`-Element | ✅ im Plan |
| KRIT-P02 | `WowGalleryConsolePlugin.php` | `ThumbnailService` DI | ✅ im Plan |
| LOW-P01 | `SyncImagesCommand.php` | `writeln()` Fortschritt | ✅ im Plan |
| **FEHLT-01** | `site/tmpl/album/default.php` | `urlencode(base64_encode(...))` | ❌ fehlt im Plan |
| **FEHLT-02** | Admin-Sprachdateien | Shortcode-Leerzeichen-Warnung | ❌ fehlt im Plan |
| **FEHLT-03** | `MediaDerivativeResolver` / Frontend-JS | Polling für `pending`-Status | ❌ offen — Architekturentscheidung |

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6_final.md

