<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Und Inhaltiche Fehler?

Jetzt habe ich alles was ich brauche. Hier der vollständige **inhaltliche** Fehleraudit — ausschließlich fachliche/logische Falschheiten, keine Code-Stil-Fragen.[^1]

***

## Inhaltliche Fehler-Audit

### Gesamturteil: 6 inhaltliche Fehler, davon 2 mit direkter Auswirkung auf das Nutzerverhalten


***

## 🔴 Inhaltlich falsch — falsches Ergebnis im Betrieb

### INH-01 — `SettingsResolver::DEFAULTS`: `rowheight = 3` ist keine Pixelzahl — frontend bricht Justified-Layout

In den Defaults:[^1]

```php
private const DEFAULTS = [
    'rowheight' => 3,
    ...
];
```

Der `rowheight`-Parameter steuert die Zeilenhöhe im Justified-Layout (wie bei Google Photos). Dort erwartet das JavaScript einen **Pixelwert**, typischerweise `200`–`400`. Der Wert `3` ergibt im Frontend eine Zeilenhöhe von 3px — die Galerie rendert als fast unsichtbarer Strich.

Vermutlich war `3` ein Index-Wert aus einer alten Listbox (1=klein, 2=mittel, 3=groß) der nie in einen Pixelwert übersetzt wird. **Richtig wäre z.B. `250`** als Default-Pixelwert, oder der JS-Code muss explizit Indexwerte mappen (1→150, 2→250, 3→400).

***

### INH-02 — `HtmlView` (Site): `SESSION_AUTH_KEY` ohne Namespace — Passwortschutz wird **niemals** ausgelöst

In `HtmlView::display()`:[^1]

```php
$authKey = sprintf(SESSION_AUTH_KEY, $this->item->id);
$authorized = $session->get($authKey, false);
if (!$authorized) {
    $this->setLayout('password');
    return;
}
```

Das ist die dritte Stelle der `SESSION_AUTH_KEY`-Konstanten-Falschverwendung (aus KRIT-01 bekannt), aber mit einem **spezifisch inhaltlichen Effekt**: In PHP 8+ wirft das einen Fatal Error — in PHP 7.x wird der Key zu dem Literal-String `'SESSION_AUTH_KEY'` statt `'wowgallery.album.5.authorized'`. Das bedeutet: `$session->get('SESSION_AUTH_KEY', false)` gibt immer `false` zurück → das Layout wird **immer** auf `password` gesetzt, egal ob das Album überhaupt ein Passwort hat.

Konkretes Nutzererlebnis: Jedes Album mit gesetztem Passwort ist **permanent gesperrt** — auch nach korrekter Eingabe. `checkPassword()` schreibt den Auth-Key unter dem richtigen Namen, aber `HtmlView` liest unter dem falschen.

***

## 🟡 Inhaltlich irreführend — falsche Darstellung im UI oder falsche Dokumentation

### INH-03 — Admin-Hilfetext: `FIELDSIZE` nennt sich "Thumbnail Size **Fallback**" — ist aber in Wahrheit die generierte Derivative-Größe

In beiden `comwowgallery.ini` (en-GB und de-DE):[^1]

```
COMWOWGALLERY_FIELDSIZES="Small 200px"
COMWOWGALLERY_FIELDSIZE_DESC="Size of generated thumbnails. Used only as fallback for older browsers."
```

Der Begriff "Fallback" ist technisch falsch. Die `size`-Einstellung (`s`, `m`, `l`, `xl`) bestimmt die **tatsächlich generierte Derivative** — es gibt pro Bild nur eine Größe, kein Responsive-Set. Der Begriff "Fallback für ältere Browser" impliziert fälschlicherweise, dass es größere Versionen gibt die im `srcset` angeboten werden. Das Beschreibungsfeld muss korrigiert werden, um Admin-Verwirrung zu vermeiden.

***

### INH-04 — `mod_wowgallery.xml`: `qualityavif`-Feld vorhanden, aber `avif` fehlt in `SettingsResolver::DEFAULTS` `imageformat`-Validierung

In `SettingsResolver::castTypes()`:[^1]

```php
$validFormats = ['jpg', 'webp', 'avif'];
```

Korrekt. Aber in `SettingsResolver::DEFAULTS`:

```php
'imageformat' => 'jpg',
```

```
Und im Modul-XML hat `qualityavif` einen eigenen Parameter. Das Problem: Es gibt **kein `imageformat = avif`-Feld im Admin-Backend der Komponente** — nur `jpg` und `webp` sind als `<option>`-Elemente in der `config.xml` eingetragen. `avif` ist in der Validierung erlaubt, im UI aber nicht wählbar. Entweder fehlt die `<option>` in der `config.xml`, oder `avif` ist noch nicht produktionsreif und sollte aus der Validierung wieder raus. Diese Inkonsistenz führt dazu, dass AVIF-Qualität konfigurierbar ist, AVIF als Format aber nicht auswählbar.
```


***

### INH-05 — Shortcode-Doku im Backend zeigt `{wowgallery id=X}` — Plugin-Regex matcht auf `{wowgallery X}` (ohne Anführungszeichen)

Im Admin-Leitfaden (`COMWOWGALLERY_GUIDEMETHOD1_DESC`):[^1]

```
{wowgallery id=12}    → Zeigt Album 12
```

Das Plugin-Pattern `/{wowgallery(.*?)}/i` in Kombination mit `parseParams()` matcht auf:

```
{wowgallery id=12}          ✅ funktioniert
{wowgallery id="12"}        ✅ funktioniert  
{wowgallery 12}             ✅ wird per pregmatch als pure ID erkannt
{wowgallery id = 12}        ❌ Leerzeichen um = werden nicht geparst
```

Der Leitfaden dokumentiert keine Leerzeichen-Einschränkung. Nutzer die `{wowgallery id = 12}` (mit Leerzeichen um das `=`) eingeben bekommen stille Leere — kein Fehler, nur keine Galerie.

***

### INH-06 — `MediaDerivativeResolver::getPreviewUrl()`: Gibt `generating-placeholder.png` zurück statt Wartezustand zu signalisieren

```php
// NO ON-THE-FLY GENERATION
// If derivative doesn't exist, return a generic placeholder that signals "Generating..."
return $this->siteUrl . 'media/com_wowgallery/images/generating-placeholder.png';
```

Das Bild `generating-placeholder.png` existiert im Package.  **Aber:** Ohne einen JavaScript-Polling-Mechanismus der prüft wann die Derivate fertig sind, bleibt dieses Placeholder-Bild **permanent** stehen wenn der Queue-Worker nie läuft oder abstürzt. Der Nutzer sieht einen "Wird generiert..."-Hinweis der sich nie auflöst — und bekommt keinerlei Feedback ob er 2 Sekunden oder 2 Stunden warten muss.[^1]

Das ist kein reiner Code-Bug, aber ein inhaltlich irreführendes UX-Versprechen das ohne das Polling-JS nicht eingelöst werden kann.

***

## Zusammenfassung inhaltliche Fehler

| \# | Schwere | Ort | Inhaltlicher Fehler |
| :-- | :-- | :-- | :-- |
| INH-01 | 🔴 | `SettingsResolver::DEFAULTS` | `rowheight = 3` — Justified-Layout rendert 3px-Zeilen |
| INH-02 | 🔴 | `HtmlView::display()` | Passwortschutz **immer** aktiv durch falschen Session-Key — nie entsperrbar |
| INH-03 | 🟡 | `comwowgallery.ini` | Beschreibung "Fallback for older browsers" ist technisch falsch |
| INH-04 | 🟡 | `config.xml` + `SettingsResolver` | AVIF als Format validiert, aber nirgendwo im UI wählbar |
| INH-05 | 🟡 | Admin-Leitfaden (Sprachdatei) | Leerzeichen um `=` in Shortcode nicht dokumentiert, führt zu stiller Leere |
| INH-06 | 🟡 | `MediaDerivativeResolver` | Generating-Placeholder ohne Polling-JS bleibt permanent stehen |

**INH-01 und INH-02 müssen vor jedem ersten echten Produktionstest gefixt werden** — INH-01 macht den Justified-Layout de facto unbrauchbar, INH-02 macht passwortgeschützte Alben permanent unzugänglich.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6_final.md

