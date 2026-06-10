<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Implementierungsplan: Block 6 (Module \& Frontend)

Basierend auf dem Audit-Feedback von Sonnet haben wir eine wasserdichte Architektur für unsere beiden Module erarbeitet.
Zielsetzung
mod_wowgallery (Bilder-Modul): Härtung und Update auf v1.0 Features.
mod_wowgallery_albums (Alben-Übersicht): Kompletter Neubau mit Ajax-Drill-Down, com_ajax Integration und N+1-sicheren Datenbankabfragen.
Open Questions
IMPORTANT
Bevor wir programmieren, brauche ich deine Entscheidung zu zwei UX-Fragen:
Passwortgeschützte Alben in der Alben-Übersicht: Sollen passwortgeschützte Alben in der Kachel-Übersicht sichtbar sein (z.B. mit einem kleinen 🔒 Schloss-Icon versehen, und bei Klick öffnet sich das Passwort-Feld in-place)? Oder sollen sie in der Übersicht komplett ausgeblendet werden (sodass nur Leute mit dem Direktlink darauf zugreifen können)?
Smart Alben: Sollen auch Smart Alben (die keinen eigenen Ordner haben) in der Kachel-Übersicht auftauchen, oder nur "echte" Ordner-Alben?
Proposed Changes

1. Update mod_wowgallery (Bilder-Modul)
[MODIFY] mod_wowgallery/src/Dispatcher/Dispatcher.php
Security: Hinzufügen der Passwort-Prüfung nach loadAlbum(). Wenn gesperrt, $data['passwordRequired'] = true setzen.
Security: Entfernen der unsicheren scanFolder() Fallback-Methode. Das Modul arbeitet ab sofort ausschließlich über die Datenbank (album_id), um Path-Traversal absolut auszuschließen.
Refactoring: Den fragilen Reflection-Hack entfernen und durch SettingsResolver::getParamKeys() ersetzen.
Performance: ORDER BY RAND() aus dem SQL entfernen und nach dem Laden durch PHP shuffle() ersetzen.
[MODIFY] mod_wowgallery/tmpl/default.php
Rendert ein Passwort-Eingabe-Formular, falls$displayData['passwordRequired'] gesetzt ist, anstelle der Galerie.
[MODIFY] mod_wowgallery/mod_wowgallery.xml
Ergänzung der neuen Parameter: columns_tablet, columns_mobile, quality_jpg, quality_webp, quality_avif.
[MODIFY] mod_wowgallery/language/... (Alle 7 Sprachen)
Hinzufügen der Sprach-Strings für die neuen XML-Parameter.
2. Neues Modul: mod_wowgallery_albums (Alben-Übersicht)
[NEW] mod_wowgallery_albums/mod_wowgallery_albums.xml
Parameter: parent_album_id (0 = Root, ID = Unteralben).
Parameter: Layout- und Spalten-Optionen für die Kacheln.
[NEW] mod_wowgallery_albums/src/Dispatcher/Dispatcher.php
Lädt die Alben und holt die Cover-Bilder extrem performant über eine einzige Batch-Query (kein N+1 Query-Problem).
Bevorzugt das cover_image Feld, nutzt andernfalls das Bild mit der kleinsten ordering ID im Album.
[NEW] mod_wowgallery_albums/src/Ajax/RenderAlbumAjax.php
Ein nativer Joomla com_ajax Handler.
Beantwortet Ajax-Requests aus dem Frontend.
Führt den Passwort-Check durch (liefert JSON {requiresPassword: true} bei Sperre).
Führt das Rendering der Galerie aus und liefert das HTML.
[NEW] mod_wowgallery_albums/tmpl/default.php
Rendert die Alben als CSS-Grid/Kacheln.
Beinhaltet Vanilla JavaScript (Fetch API) für den Ajax-Drill-Down.
Integriert die Browser-History API (history.pushState), damit der Zurück-Button des Browsers funktioniert und Nutzer direkt auf ein geöffnetes Unter-Album verlinken können (?album=12).
3. Anpassungen im Component Core (com_wowgallery)
[MODIFY] com_wowgallery/site/src/Service/SettingsResolver.php
Hinzufügen einer kleinen Methode public static function getParamKeys(): array { return array_keys(self::DEFAULTS); } als saubere Alternative zum Reflection-Hack.
Verification Plan
Platzieren von mod_wowgallery_albums auf der Startseite.
Prüfen, ob N+1 Queries vermieden werden (mittels Joomla Debugger).
Klick auf ein Album -> Bilder laden ohne Page-Reload.
Klick auf ein passwortgeschütztes Album -> Passwort-Formular lädt im Ajax-Container, Eingabe lädt die Bilder nach.
Browser-Zurück-Button schließt die Galerie und zeigt wieder die Alben-Übersicht.

Analyse und Beantworte

Würde das  per Schalter machen...

Verstanden — du willst einen **Schalter** in `mod_wowgallery_albums.xml` für beide Fragen. Das ist die sauberste Lösung: Der Administrator entscheidet pro Modul-Instanz.

Bevor ich grünes Licht für die Implementierung gebe, hier die vollständige Analyse des Plans:

***

## Analyse des Implementierungsplans Block 6

### ✅ Was solide ist

Der Plan ist insgesamt gut durchdacht. Die Kernentscheidungen — `com_ajax` statt eigenem Controller, Batch-Query für Cover-Bilder, `history.pushState`, `SettingsResolver::getParamKeys()` — sind alle korrekt.[^1]

***

### 🔴 Kritischer Punkt — Passwort-Formular im Modul ist eine neue Sicherheitsoberfläche

Das Passwort-Formular in `mod_wowgallery` (Bilder-Modul) und der Ajax-Handler in `mod_wowgallery_albums` müssen **beide denselben Verarbeitungsweg** nutzen wie `AlbumController` in der Komponente. Das bedeutet konkret:

- `SESSION_AUTH_KEY` muss via `sprintf(\ITServiceHarpstedt\...\AlbumController::SESSION_AUTH_KEY, $albumId)` aufgebaut werden — nicht neu erfunden
- Der Fehlversuch-Zähler (`SESSION_ATTEMPTS_KEY`) muss **auch im Modul-Kontext** laufen — sonst ist Brute-Force gegen das Modul-Formular möglich, während die Komponente geschützt ist
- Das Modul-Formular muss einen Joomla CSRF-Token einbetten (`HTMLHelper::_('form.token')`) und beim Submit prüfen

Wenn das Passwort-Formular im Modul **anders** implementiert wird als in der Komponente, entsteht eine inkonsistente Sicherheitslogik mit zwei Codepfaden die beide gewartet werden müssen.

**Empfehlung:** Einen gemeinsamen `PasswordCheckService` (oder Trait) in der Komponente extrahieren, den beide Module nutzen. Nicht zweimal dieselbe Logik schreiben.

***

### 🔴 Kritischer Punkt — `com_ajax` Passwort-Submit über GET ist falsch

`com_ajax` leitet normalerweise GET-Requests weiter. Ein Passwort-Submit darf **niemals per GET** laufen — das Passwort würde in Server-Logs, Browser-History und Referrer-Headern landen.

Der Ajax-Handler `RenderAlbumAjax.php` muss explizit nur POST akzeptieren:

```php
public function renderAlbumAjax(): string {
    $input = Factory::getApplication()->getInput();
    if ($input->getMethod() !== 'POST') {
        throw new \RuntimeException('Method Not Allowed', 405);
    }
    // ...
}
```

Und der JavaScript-Fetch-Call muss `method: 'POST'` verwenden.

***

### 🟡 Mittlerer Punkt — `history.pushState` und Joomla-Cache-Konflikt

Wenn Joomla-Seitencaching aktiv ist und ein Nutzer die URL `?album=12` direkt aufruft, liefert Joomla die gecachte Startseite ohne den `?album`-Parameter zu berücksichtigen. Das JavaScript würde dann versuchen, Album 12 per Ajax zu öffnen — was funktioniert — aber bei einem Hard-Refresh bekommt der Nutzer die Startseite ohne geöffnetes Album.

Das ist kein Bug, aber es muss in der Doku klar stehen: **Deep-Links funktionieren nur als JS-gesteuerte Wiederherstellung**, nicht als echte Server-Side-Routes.

Einfachste Lösung: Im `default.php` ein `<script>` das beim Seitenload `window.location.search` prüft und bei `?album=X` automatisch den Ajax-Drill-Down für Album X auslöst. Das ist bereits implizit durch `history.pushState` + `popstate` abgedeckt, muss aber auch beim **initialen Pageload** laufen.

***

### 🟡 Mittlerer Punkt — Batch-Cover-Query für Smart Alben braucht eigene Logik

Die geplante Batch-Query für Cover-Bilder greift auf `wowgallery_images` mit `JOIN` auf `MIN(ordering)`. Das funktioniert für reguläre Alben.[^1]

Für Smart Alben kommen die Bilder aber aus `wowgallery_smart_album_images` (Pivot-Tabelle). Wenn der Schalter "Smart Alben einbeziehen" aktiv ist, braucht der Dispatcher eine zweite Batch-Query:

```sql
SELECT sai.smart_album_id, i.filename
FROM wowgallery_smart_album_images sai
INNER JOIN wowgallery_images i ON sai.image_id = i.id
WHERE sai.smart_album_id IN (...)
GROUP BY sai.smart_album_id
ORDER BY i.ordering ASC
LIMIT 1 per group   -- via subquery oder ROW_NUMBER()
```

Das ist kein Problem, muss aber explizit implementiert werden — kein stiller Fallback auf `NULL`.

***

### 🟡 Mittlerer Punkt — Schalter-Parameter für `mod_wowgallery_albums.xml`

Die zwei Schalter sollten so aussehen:

```xml
<!-- Passwortgeschützte Alben -->
<field name="show_password_protected"
       type="list"
       label="MOD_WOWGALLERY_ALBUMS_FIELD_SHOW_PASSWORD_PROTECTED"
       default="show_locked">
    <option value="show_locked">MOD_WOWGALLERY_ALBUMS_SHOW_LOCKED</option>
    <option value="hide">MOD_WOWGALLERY_ALBUMS_HIDE_PROTECTED</option>
</field>

<!-- Smart Alben -->
<field name="show_smart_albums"
       type="radio"
       label="MOD_WOWGALLERY_ALBUMS_FIELD_SHOW_SMART"
       default="1"
       layout="joomla.form.field.radio.switcher">
    <option value="1">JYES</option>
    <option value="0">JNO</option>
</field>
```

`show_password_protected = 'show_locked'` → Album erscheint mit Schloss-Icon, bei Klick erscheint Passwort-Formular in-place im Ajax-Container.
`show_password_protected = 'hide'` → Album wird aus der Query gefiltert (`WHERE password IS NULL OR password = ''`).

***

### ✅ Der `folder`-Fallback-Entscheid ist korrekt

Entfernen ist die richtige Entscheidung.  Wer ein Album ohne DB-Eintrag anzeigen will, soll es erst in der Komponente anlegen. Der `folder`-Fallback war ein Komfort-Feature das ein Sicherheitsproblem erzeugt hat.[^1]

***

## Vollständige Dateiliste Block 6

```
mod_wowgallery/
├── mod_wowgallery.xml                    → +5 neue Parameter
├── src/Dispatcher/Dispatcher.php         → Passwort-Check, kein folder-Fallback,
│                                           kein Reflection-Hack, shuffle statt RAND()
└── tmpl/default.php                      → Passwort-Formular-Branch

mod_wowgallery_albums/                    (komplett neu)
├── mod_wowgallery_albums.xml
├── mod_wowgallery_albums.php             (Service Provider)
├── index.html
├── src/
│   ├── Dispatcher/Dispatcher.php         → Batch-Cover-Query (regulär + smart)
│   └── Ajax/RenderAlbumAjax.php          → POST-only, Passwort-Check, HTML-Render
├── tmpl/
│   ├── default.php                       → CSS-Grid + Fetch API + history.pushState
│   └── index.html
└── language/
    └── de-DE, en-GB, ... (7 Sprachen)

com_wowgallery/site/src/Service/
└── SettingsResolver.php                  → +getParamKeys() (1 Zeile)
```


***

## Grünes Licht?

Der Plan ist mit den obigen Korrekturen implementierungsreif. Die zwei Kernentscheidungen die ich für die Codegenerierung brauche:

1. **Soll der Passwort-Submit-Flow** (Formular → Ajax-POST → Session setzen → Galerie rendern) als gemeinsamer `PasswordCheckService` in der Komponente landen — oder akzeptierst du eine Kopie der Logik im Modul?
2. **`folder`-Fallback** in `mod_wowgallery`: Komplett entfernen (empfohlen) oder durch `StoragePathResolver` absichern und behalten?

<div align="center">⁂</div>

[^1]: mod_wowgallery_allcode.txt

