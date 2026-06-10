<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Und auch alle Plugins

Vollständig erfasst. Jetzt der komplette Plugin-Audit — `plg_content_wowgallery` und `plg_console_wowgallery`.[^1]

***

## Plugin-Audit — Vollständige Analyse

### Gesamturteil: ✅ Freigabe mit 2 Pflicht-Fixes und 5 weiteren Befunden


***

## 🔴 Kritische Befunde

### KRIT-P01 — `plg_content_wowgallery`: `scanFolder()` ist ein offener Directory-Traversal-Vektor

**Das ist der gefährlichste Bug im gesamten Codebase.**[^1]

```php
// WowGallery.php (Content Plugin)
} elseif (!empty($rawParams['folder'])) {
    $settings = SettingsResolver::resolve(null, $rawParams);
    $images = $this->scanFolder($rawParams['folder']);
}
```

`scanFolder()` nimmt den `folder`-Parameter direkt aus dem Shortcode im Artikel. Jeder Redakteur der einen Artikel schreiben darf, kann diesen Shortcode einbetten:

```
{wowgallery folder=../../administrator/components/com_config}
```

**Der Unterschied zu `StoragePathResolver`:** Der `SyncService` nutzt jetzt korrekt `realpath()` + `str_starts_with(JPATH_ROOT)`. Aber `scanFolder()` im Content-Plugin ist der **alte, ungepatchte Pfad** — ohne jegliche Path-Traversal-Prüfung.

`scanFolder()` macht intern:

```php
$fullPath = JPATH_ROOT . '/' . ltrim($folderPath, '/');
if (!is_dir($fullPath)) return [];
```

`ltrim` entfernt nur führende Slashes. Ein Pfad wie `../../etc/passwd` wird zu `/var/www/html/../../etc/passwd` — und `is_dir` prüft nur ob es ein Verzeichnis ist, nicht ob es innerhalb von `JPATH_ROOT` liegt.

**Fix — exakt wie `StoragePathResolver`:**

```php
private function scanFolder(string $folderPath): array {
    $fullPath = realpath(JPATH_ROOT . '/' . ltrim($folderPath, '/'));
    if ($fullPath === false || !str_starts_with($fullPath, realpath(JPATH_ROOT))) {
        return []; // Silently reject — no error to avoid info leakage
    }
    if (!is_dir($fullPath)) return [];
    // ... rest of method
}
```


***

### KRIT-P02 — `plg_console_wowgallery`: Instanziiert `ThumbnailService` direkt — ohne DI

```php
// WowGalleryConsolePlugin.php  onConsoleInit()
$thumbService = new ThumbnailService();
```

`ThumbnailService` benötigt intern eine Datenbankverbindung — die wird aber nicht übergeben, weil die Instanziierung ohne Dependency Injection erfolgt.  Das funktioniert nur wenn `ThumbnailService` intern `Factory::getContainer()->get(DatabaseInterface::class)` aufruft — was ein versteckter Service-Locator-Aufruf ist und die testability komplett zerstört.[^1]

Im gleichen `onConsoleInit()` wird `$db` korrekt aus dem Container geholt und explizit an `SyncImagesCommand` übergeben — aber `ThumbnailService` bekommt ihn nicht. Das ist eine Inkonsistenz, die im Refactoring entstanden ist.

**Fix:**

```php
$db = Factory::getContainer()->get(DatabaseInterface::class);
$thumbService = new ThumbnailService($db);
$app->addCommand(new SyncImagesCommand($db, $thumbService));
```


***

## 🟡 Mittlere Befunde

### MID-P01 — `plg_content_wowgallery`: Exception wird in HTML-Kommentar geschrieben — Information Leakage

```php
catch (\Exception $e) {
    return '<!-- WowGallery Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' -->';
}
```

Auch wenn `htmlspecialchars` Injection verhindert, enthält der Kommentar **interne Stack-Informationen** (Dateiname, Zeile, SQL-Fehlertext) im HTML-Quellcode.  Jeder Besucher der den Seitenquelltext öffnet sieht das.[^1]

**Fix für Production:**

```php
catch (\Exception $e) {
    Log::add('WowGallery Error: ' . $e->getMessage(), Log::ERROR, 'com_wowgallery');
    return '<!-- WowGallery: Gallery could not be rendered -->';
}
```


***

### MID-P02 — `plg_content_wowgallery`: Regex-Pattern matcht auf `{wowgallery}` ohne Parameter → null-Zugriff

Das Pattern ist laut Code `/{wowgallery(.*?)}/i`. Bei einem leeren Match (`{wowgallery}`) ist `$matches[^1]` ein leerer String.  `parseParams('')` gibt `[]` zurück. Danach:[^1]

```php
$albumId = !empty($rawParams['id']) ? (int)$rawParams['id'] : null;
$albumAlias = !empty($rawParams['alias']) ? $rawParams['alias'] : null;
```

Alle drei Zweige sind `null`/leer → Fallback auf den letzten `else`-Zweig → `return '<!-- WowGallery Missing id or folder parameter -->'`. Das ist eigentlich korrekt behandelt — **aber:** der Kommentar ist im Quelltext sichtbar (siehe MID-P01). Kein echtes Problem, aber inkonsistent mit dem Error-Handling.

***

### MID-P03 — `plg_content_wowgallery`: `loadImages()` hat kein `ORDER BY RAND()` Limit-Problem

In `loadImages()` im Content-Plugin:[^1]

```php
case 'random':
    $query->order('RAND()');
    break;
```

Für Alben mit 10.000+ Bildern lädt `ORDER BY RAND()` alle Rows, sortiert sie komplett und gibt dann das Limit zurück. Das ist ein bekannter MySQL-Performance-Killer. Das Modul (`RenderAlbumAjax`) löst das korrekt via PHP-`shuffle()` nach dem Laden — das Content-Plugin nicht.

**Fix (konsistent mit Modul-Implementierung):**

```php
case 'random':
    // Don't use ORDER BY RAND() — fetch all, shuffle in PHP
    // (handled after loadImages call)
    break;
```

Und nach `loadImages()`:

```php
if ($settings->order === 'random') shuffle($images);
```


***

### MID-P04 — `plg_content_wowgallery` XML: `folder`-Feld in XML, Plugin-Code wirft keinen Warning

In `plg_content_wowgallery.xml` gibt es keinen Config-Tab für Plugin-Parameter — das Plugin hat keine Admin-Oberfläche.  Das ist korrekt so. **Aber:** Das XML sollte trotzdem ein `<config>`-Element mit einem Hinweis-Text haben, der erklärt dass dieses Plugin keine Konfiguration hat. Ohne es sieht der Admin im Plugin-Manager eine leere Seite ohne Erklärung.[^1]

***

### LOW-P01 — `plg_console_wowgallery`: `SyncImagesCommand` — kein Fortschrittsbalken bei vielen Alben

Der `SyncImagesCommand` syncronisiert alle Alben sequentiell ohne Fortschritts-Output.  Bei 200+ Alben gibt es keine Rückmeldung ob der Command noch läuft. Das ist ein UX-Problem für den CLI-Betrieb, kein funktionaler Bug — aber für v1.0 sollte zumindest ein `$output->writeln()` pro Album vorhanden sein.[^1]

***

## Komplette Plugin-Befundübersicht

| \# | Schwere | Plugin | Datei | Befund |
| :-- | :-- | :-- | :-- | :-- |
| KRIT-P01 | 🔴 | `plg_content_wowgallery` | `WowGallery.php` | `scanFolder()` — Directory Traversal, kein `realpath()`-Check |
| KRIT-P02 | 🔴 | `plg_console_wowgallery` | `WowGalleryConsolePlugin.php` | `new ThumbnailService()` ohne DI/DB-Injektion |
| MID-P01 | 🟡 | `plg_content_wowgallery` | `WowGallery.php` | Exception-Message im HTML-Kommentar → Information Leakage |
| MID-P02 | 🟡 | `plg_content_wowgallery` | `WowGallery.php` | `{wowgallery}` ohne Parameter — HTML-Kommentar im Quelltext sichtbar |
| MID-P03 | 🟡 | `plg_content_wowgallery` | `WowGallery.php` | `ORDER BY RAND()` — Performance-Problem bei großen Alben |
| MID-P04 | 🟡 | `plg_content_wowgallery` | `wowgallery.xml` | Kein `<config>`-Element → leere Plugin-Admin-Seite ohne Erklärung |
| LOW-P01 | 🟢 | `plg_console_wowgallery` | `SyncImagesCommand` | Kein `writeln()`-Fortschritt bei CLI-Sync |


***

## Kombinierte Gesamtübersicht aller offenen Befunde (Block 6 + Plugins)

| \# | Schwere | Paket | Befund |
| :-- | :-- | :-- | :-- |
| KRIT-01 | 🔴 | Komponente | `SESSION_AUTH_KEY` unqualifiziert (3 Stellen) |
| KRIT-02 | 🔴 | Komponente | `DATEADD` statt `DATE_ADD` (4. Mal!) |
| KRIT-03 | 🔴 | `mod_wowgallery_albums` | Passwort-Submit verlässt Ajax-Kontext |
| KRIT-P01 | 🔴 | `plg_content_wowgallery` | Directory Traversal in `scanFolder()` |
| KRIT-P02 | 🔴 | `plg_console_wowgallery` | `ThumbnailService` ohne DB-Injektion |
| MID-01..07 | 🟡 | Komponente | (aus letztem Audit, s.o.) |
| MID-P01..04 | 🟡 | Plugins | (s.o.) |

**KRIT-P01 muss als allerhöchste Priorität gefixt werden** — das ist der einzige Befund im gesamten Audit der eine aktive Sicherheitslücke für alle Redakteure darstellt, nicht nur für Administratoren.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6_final.md

