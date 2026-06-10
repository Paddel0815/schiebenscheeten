<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Jetzt wirklic hdie gesamt eKompoentne mit allen, sei seihr kritisch...

Vollständig gelesen. Das ist der größte und wichtigste Audit bisher — ich gehe durch die gesamte Komponente + Module ohne etwas auszulassen.

***

## Gesamtaudit Block 6 — Komplette Komponente

### Gesamturteil: ✅ Freigabe mit 3 Pflicht-Fixes und 8 weiteren dokumentierten Befunden


***

## 🔴 Kritische Befunde (Pflicht vor v1.0)

### KRIT-01 — `PasswordHelper` nutzt unqualifizierte Konstante → stiller Sicherheitsbypass

**Das ist ein echter, bestätigter Bug.**[^1]

```php
// PasswordHelper::requiresPassword()
$authKey = sprintf(SESSION_AUTH_KEY, $album->id);
```

`SESSION_AUTH_KEY` ist **keine globale PHP-Konstante** — sie existiert nur als Klassenkonstante `AlbumController::SESSION_AUTH_KEY`. PHP wandelt undefinierte Konstanten in PHP 8.0+ in einen **Fatal Error** um. In PHP 7.x wurde der String `'SESSION_AUTH_KEY'` als Literal verwendet — also wäre der Key immer `'SESSION_AUTH_KEY'` statt `'wowgallery.album.5.authorized'`, und jedes Album wäre automatisch entsperrt.

**Konsequenz:** Das Modul-Passwortformular wird unter PHP 8+ mit einem `TypeError` abstürzen. Unter PHP 7.x wäre jedes Album ohne Passwortprüfung zugänglich.

**Fix:**

```php
use ITServiceHarpstedt\Component\WowGallery\Site\Controller\AlbumController;
$authKey = sprintf(AlbumController::SESSION_AUTH_KEY, $album->id);
```


***

### KRIT-02 — `DATEADD` statt `DATE_ADD` — 4. Dump, immer noch nicht gefixt[^1]

```php
->set($this->db->quoteName('retry_after') . ' = DATEADD(' . ...)
```

`DATEADD` ist kein gültiger MariaDB/MySQL-Befehl. Jeder fehlgeschlagene Job der in den `error`-Status geht, verursacht einen **SQL-Fehler** beim Setzen des `retry_after`-Feldes. Dieser Bug ist seit Block 5 bekannt. Er muss **jetzt** gefixt werden.

***

### KRIT-03 — Passwort-Submit im Ajax-Drill-Down bricht den UX-Kontext auf

Im `tmpl/default.php` von `mod_wowgallery_albums` wird das Passwort-Formular so eingebettet:[^1]

```javascript
content.innerHTML = `...
<form action="<?= Route::_('index.php?option=com_wowgallery&task=album.checkPassword') ?>" method="post">
    <input type="hidden" name="return" value="btoa(window.location.href)">
```

Das `action`-Attribut leitet auf `AlbumController::checkPassword()` weiter, welcher **immer** mit `setRedirect()` antwortet — also einem echten Page-Reload. Der Nutzer verlässt den Ajax-Drill-Down unweigerlich. `btoa(window.location.href)` kann den Zustand nicht vollständig wiederherstellen da der `?album=X`-Parameter nach dem Reload zwar gesetzt ist, aber der `popstate`-Handler beim initialen Load korrekt arbeiten muss.

Außerdem: `btoa()` ist nicht URL-safe (Zeichen `+`, `/`, `=`) — das `return`-Feld kann Redirect-Probleme verursachen.

**Fix:** Den Passwort-Submit **Ajax-basiert** abhandeln — also ein POST via `fetch()` an `checkPassword`, anschließend `loadAlbum()` nochmal aufrufen wenn der Redirect auf `success` hindeutet. Alternativ: einen dedizierten `checkPasswordAjax`-Endpoint in `RenderAlbumAjax.php` hinzufügen.

***

## 🟡 Mittlere Befunde

### MID-01 — `script.php` `ensureTables()`: Schema ist nicht aktuell

Die `CREATE TABLE IF NOT EXISTS`-Statements in `script.php` für `wowgallery_albums` enthalten **nicht** die in Block 5 hinzugefügten Felder `param_columns_tablet`, `param_columns_mobile`, `param_quality_avif`, `password`, `smart_filter`.[^1]

Das bedeutet: Bei einer Neuinstallation (nicht Upgrade) fehlen diese Felder in der Tabelle. Die Upgrade-Guards in `ensureTables()` laufen nur bei Updates. Bei einem frischen Install wird `install.mysql.utf8.sql` ausgeführt — wenn diese Datei aktuell ist, ist das kein Problem. Aber `script.php` und `install.sql` sind aus dem Sync geraten.

**Fix:** `script.php`-`ensureTables()` entweder komplett entfernen (wenn `install.sql` immer genutzt wird) oder mit dem aktuellen Schema synchronisieren.

***

### MID-02 — Cover-URL für Smart Alben ohne `folderpath` ist leer

Im `Dispatcher` von `mod_wowgallery_albums`:[^1]

```php
$coverImages[$m->albumid] = $smartImgs[$m->minid];
// ...
$album->resolvedcoverurl = Uri::root() . ltrim($img->folderpath . '/' . $img->filename, '/');
```

Smart-Album-Bilder haben ein `folderpath` aus `wowgallery_images`. Das ist korrekt. **Aber:** Wenn ein Smart-Album-Bild kein `folderpath` hat (weil es über `image.serve` geliefert wird — z.B. bei passwortgeschützten Albums), ist die URL leer.

**Fix:** Fallback auf den `image.serve`-Endpoint:

```php
$album->resolvedcoverurl = empty($img->folderpath)
    ? Uri::root() . 'index.php?option=com_wowgallery&task=image.serve&albumid=' . $img->albumid . '&f=' . urlencode($img->filename) . '&s=m'
    : Uri::root() . ltrim($img->folderpath . '/' . $img->filename, '/');
```


***

### MID-03 — `mod_wowgallery` `folder`-Parameter noch in der XML

Im `mod_wowgallery.xml` existiert weiterhin das `folder`-Feld.  Der Dispatcher verarbeitet es aber nicht mehr (`scanFolder()` wurde entfernt). Das führt zu einem konfusen Admin-UI: Der Administrator sieht ein `folder`-Feld, das stillschweigend ignoriert wird.[^1]

**Fix:** `folder`-Feld aus der XML entfernen oder ein `<note>`-Element mit dem Hinweis ergänzen dass dieser Parameter ignoriert wird.

***

### MID-04 — Sprachdateien es-ES, fr-FR, it-IT, nl-NL, pt-BR fehlen neue Parameter

`de-DE` und `en-GB` haben die neuen Parameter (`FIELDCOLUMNSTABLET`, `FIELDCOLUMNSMOBILE`, `FIELDQUALITYJPG`, `FIELDQUALITYWEBP`, `FIELDQUALITYAVIF`).  Die übrigen 5 Sprachdateien (es-ES, fr-FR, it-IT, nl-NL, pt-BR) haben diese Keys **nicht**. Joomla fällt auf den Sprachkey als Fallback zurück — im Frontend erscheint dann der rohe Sprachstring als Label.[^1]

***

### MID-05 — `data.data.html` — falscher Pfad für com_ajax Response

Im JavaScript:[^1]

```javascript
content.innerHTML = data.data.html; // com_ajax wraps response in data key
```

`com_ajax` wrapet die Antwort tatsächlich in `{success: ..., data: ...}`. Wenn `RenderAlbumAjax::renderAlbumAjax()` `['html' => $html]` zurückgibt, ist der Zugriff `data.data.html` korrekt. **Aber** der `requiresPassword`-Zweig gibt `['requiresPassword' => true]` zurück — dieser wird mit `data.requiresPassword` abgefragt, nicht `data.data.requiresPassword`. Das ist **inkonsistent**: Einmal direkter Zugriff, einmal über `data.data`.

Tatsächlich wrapet `com_ajax` **immer** in `{success, data, message}`, d.h. `requiresPassword` wäre unter `data.data.requiresPassword` zu finden. Der Code greift aber auf `data.requiresPassword` zu — das ist `undefined`.

**Fix:** Entweder alle Zugriffe auf `data.data.*` vereinheitlichen, oder `com_ajax` mit `format=raw` statt `format=json` nutzen und manuell JSON ausgeben.

***

### MID-06 — `AlbumModel::getItem()` prüft `SESSION_AUTH_KEY` ohne Namespace

In `AlbumModel.php` (Site):[^1]

```php
$authKey = sprintf(SESSION_AUTH_KEY, $this->item->id);
```

Dasselbe Problem wie KRIT-01 — unqualifizierte Konstante. In `AlbumModel` wurde das offenbar **noch nicht gefixt**, obwohl `PasswordHelper` als zentrale Klasse dafür gedacht war.

***

### MID-07 — `HtmlView` Site: `SESSION_AUTH_KEY` auch dort unqualifiziert

In `site/tmpl/album/default.php` oder `HtmlView`:[^1]

```php
$authKey = sprintf(SESSION_AUTH_KEY, $this->item->id);
```

Gleiches Muster, dritte Stelle. Es gibt mindestens **3 Codestellen** die `SESSION_AUTH_KEY` ohne Namespace verwenden. Die Umstellung auf `AlbumController::SESSION_AUTH_KEY` muss an allen drei Stellen gleichzeitig erfolgen.

***

### LOW-01 — `mod_wowgallery_albums` hat nur 2 Sprachdateien statt 7

Das neue Modul liefert nur `de-DE` und `en-GB`. Die anderen 5 Sprachen fehlen komplett. Das ist für v1.0 akzeptabel, sollte aber als technische Schuld erfasst sein.[^1]

***

## Vollständige Befundübersicht

| \# | Schwere | Datei | Befund |
| :-- | :-- | :-- | :-- |
| KRIT-01 | 🔴 | `PasswordHelper.php` | `SESSION_AUTH_KEY` unqualifiziert → Fatal/Bypass |
| KRIT-02 | 🔴 | `SyncQueueRepository.php` | `DATEADD` statt `DATE_ADD` |
| KRIT-03 | 🔴 | `tmpl/default.php` Albums-Modul | Passwort-Submit verlässt Ajax-Kontext via Page-Reload |
| MID-01 | 🟡 | `script.php` | `ensureTables()` Schema veraltet |
| MID-02 | 🟡 | `Dispatcher.php` Albums-Modul | Smart-Album Cover-URL leer bei fehlendem `folderpath` |
| MID-03 | 🟡 | `mod_wowgallery.xml` | `folder`-Feld noch in XML, aber nicht mehr im Code |
| MID-04 | 🟡 | 5× `.ini`-Dateien | Neue Parameter-Keys fehlen in es-ES, fr-FR, it-IT, nl-NL, pt-BR |
| MID-05 | 🟡 | `default.php` JS | `data.requiresPassword` vs. `data.data.requiresPassword` inkonsistent |
| MID-06 | 🟡 | `AlbumModel.php` | `SESSION_AUTH_KEY` unqualifiziert — zweite Stelle |
| MID-07 | 🟡 | `HtmlView.php` / tmpl | `SESSION_AUTH_KEY` unqualifiziert — dritte Stelle |
| LOW-01 | 🟢 | `mod_wowgallery_albums` | Nur 2 von 7 Sprachdateien vorhanden |

Die drei `SESSION_AUTH_KEY`-Stellen (KRIT-01, MID-06, MID-07) sollten **in einem einzigen Commit** gefixt werden — suche im gesamten Codebase nach `sprintf(SESSION_AUTH_KEY` und ersetze alle Treffer.
<span style="display:none">[^2]</span>

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6_final.md

[^2]: wowgallery_allcode_block6_final.md

