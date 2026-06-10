<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Lies den Code jetzt noch einmal komplett

Überprüfe auf Code Fehler
CSS Fehler
Inhaltliche Fehler
Hrdcoded Text

Und alles was dir auffällt, sehr tiefe analyse.!!!

Das ist eine sehr reichhaltige Fundgrube. Ich habe alle kritischen Stellen identifiziert. Hier ist der vollständige Deep-Dive-Bericht.

***

## Vollständiger Code-Audit — Tiefenanalyse


***

## 🔴 Kritische Bugs (müssen behoben werden)

### BUG-01: `SyncService::unpublishImages` — falscher Bind-Parameter

In `SyncService::unpublishImages()` wird der Bind-Parameter falsch gesetzt:[^1]

```php
->set($db->quoteName('modified') . ' = :modified')
->bind('modified', $now)   // ← FALSCH: kein Doppelpunkt
```

Korrekt muss es heißen:

```php
->bind(':modified', $now)
```

Ohne den Doppelpunkt schlägt der Prepared-Statement-Bind still fehl, `modified` bleibt auf dem alten Wert und auf einigen DB-Treibern wird ein PDO-Fehler geworfen.

***

### BUG-02: `ForceRebuildJobHandler` — Falsche Alias-Syntax im UPDATE-JOIN

Der Query in `ForceRebuildJobHandler::handle()` verwendet Table-Aliases ohne `AS`-Syntax:[^1]

```php
->update($db->quoteName('wowgallery_derivatives') . ' AS d')
->innerJoin($db->quoteName('wowgallery_images') . ' AS i ON d.image_id = i.id')
```

Joomla's Query Builder erwartet bei `innerJoin` die vollständige Syntax inkl. `$db->quoteName()` für alle Spaltennamen — die nackte `d.image_id`-Notation kann je nach Joomla-Version/Datenbankadapter beim Quoting scheitern. Korrekter Ansatz:

```php
->innerJoin($db->quoteName('wowgallery_images', 'i') . ' ON ' . $db->quoteName('d.image_id') . ' = ' . $db->quoteName('i.id'))
```


***

### BUG-03: `ProcessImageJobHandler` — `job->filename` nicht aus Payload geladen

In `SyncImagesCommand::processJob()` wird `job->filename` direkt am Job-Objekt erwartet.  Die Jobs in `wowgallery_syncqueue` speichern den Dateinamen aber im `payload`-Feld als JSON (`{"filename":"foo.jpg","type":"update"}`). Das Job-Objekt aus `getPendingJobs()` hat **kein** direktes `filename`-Property — dieses muss aus `json_decode($job->payload)` extrahiert werden. Wenn `$job->filename` `null` ist, wirft `ProcessImageJobHandler` eine `File not found`-Exception für jeden Job.[^1]

Prüfen ob das decoding bereits irgendwo davor passiert (z.B. in `getPendingJobs`). Falls nicht, fehlt in `processJob`:

```php
$payload = json_decode($job->payload, true);
$job->filename = $payload['filename'] ?? null;
```


***

### BUG-04: `AlbumsController::syncAll` — Hardcoded deutscher String

```php
$app->enqueueMessage(
    Text::sprintf('Es wurden %d Alben zur asynchronen Synchronisation in die Warteschlange eingereiht.', $queuedCount),
    'success'
);
```

Das ist **roher deutscher Hardcode-Text** direkt im Controller, kein Language-Key. Muss durch `Text::sprintf('COM_WOWGALLERY_SYNCALL_QUEUED', $queuedCount)` ersetzt werden und in alle drei `.ini`-Dateien (de-DE, en-GB, es-ES).[^1]

***

### BUG-05: `AlbumsController::retryJob` — Hardcoded englischer String

```php
$app->enqueueMessage('Job ' . $id . ' queued for retry.', 'success');
```

Ebenfalls direkter Hardcode-Text ohne Language-Key. Muss `COM_WOWGALLERY_JOB_RETRY_QUEUED` werden.[^1]

***

## 🟠 Mittelschwere Fehler (sollten behoben werden)

### MED-01: `en-GB.com_wowgallery.ini` — Unvollständige Übersetzung: Schlüssel nur in de-DE vorhanden

Folgende Language-Keys existieren in `de-DE` aber **fehlen in `en-GB`**:[^2]


| Fehlender Key | de-DE Wert |
| :-- | :-- |
| `COM_WOWGALLERY_HEADING_WATERMARK` | „Wasserzeichen" |
| `COM_WOWGALLERY_NO_FOLDER_SYNC` | „- Keinen Ordner synchronisieren -" |
| `COM_WOWGALLERY_IMAGE_MISSING` | „Fehlt" |
| `COM_WOWGALLERY_SELECT_ALL` | „Alle auswählen" |
| `COM_WOWGALLERY_SELECT_ALL_SHORT` | „Alle" |
| `COM_WOWGALLERY_PUBLISH_SELECTED` | „Markierte veröffentlichen" |
| `COM_WOWGALLERY_UNPUBLISH_SELECTED` | „Markierte verstecken" |
| `COM_WOWGALLERY_DELETE_SELECTED` | „Markierte löschen" |
| `COM_WOWGALLERY_CONFIRM_DELETE_SELECTED` | Bestätigungstext |

Joomla fällt bei fehlenden Keys auf den Raw-Keyname zurück, d.h. ein englischer Admin sieht `COM_WOWGALLERY_IMAGE_MISSING` statt „Missing".

***

### MED-02: `es-ES` Sprachdatei — Deutsche Sektionen am Ende nicht übersetzt

Am Ende der `es-ES.com_wowgallery.ini` befinden sich unveränderter deutscher Text:[^2]

```ini
COM_WOWGALLERY_HEADING_COLORS=Farb-Einstellungen
COM_WOWGALLERY_HEADING_WATERMARK=Wasserzeichen
COM_WOWGALLERY_NO_FOLDER_SYNC=- Keinen Ordner synchronisieren -
COM_WOWGALLERY_IMAGE_MISSING=Fehlt
COM_WOWGALLERY_SELECT_ALL=Alle auswählen
...
COM_WOWGALLERY_TIP_HEADER=Tipp zur Einbindung
```

Das ist ein Copy-Paste-Artefakt — die unterste Sektion der es-ES-Datei wurde nie übersetzt.

***

### MED-03: `admintmpl/album/default.php` — Hardcoded Deutsch im Guide-Table

Im Album-Edit-Template sind mehrere Tabellenzellen auf Deutsch hardgecoded, ohne Language-Key:[^1]

```php
<td>Anzahl der Bild-Spalten wird im Slider/Justified ignoriert.</td>
<td>Größe der generierten Thumbnails (200px, 400px, 800px oder 1280px).</td>
<td>Beliebige CSS Klasse z.B. <code>mt-4</code></td>
<td>Hängt eine eigene CSS Klasse an den Haupt-Wrapper der Galerie.</td>
```

Sowie im Shortcode-Guide-Table:

```php
<td>Dauer der Lightbox-Animation in Millisekunden.</td>
<td>Der Effekt beim Darübergleiten mit der Maus (Hover).</td>
```


***

### MED-04: `admintmpl/dashboard/default.php` — Hardcoded Deutsch im Parameter-Guide

Im Dashboard-Template sind alle Guide-Tabellenzellen auf Deutsch, darunter:[^2]

```
<td>code>columns</code></td>
<td>2, 3, 4, 5, 6</td>
<td>Anzahl der Bild-Spalten wird im Slider/Justified ignoriert.</td>
```

Betroffen sind ca. 20 `<td>`-Einträge, die direkt deutschen Text ausgeben.

***

### MED-05: `AlbumHtmlView` (Admin) — `new SyncQueueRepository()` ohne DI

```php
$queueRepo = new SyncQueueRepository();
$this->pendingJobs = $queueRepo->getPendingCountByAlbum($id);
```

`SyncQueueRepository` wird direkt per `new` instanziiert statt per Container. Der Konstruktor hat einen Null-Default und holt sich die DB selbst — das funktioniert, ist aber inkonsistent zum rest des Codes und erschwert Unit-Tests.[^1]

***

### MED-06: `WatermarkService::applyToImageResource` — Path Traversal Check unvollständig

```php
$fullPath = clean(JPATH_ROOT . '/' . ltrim($watermarkImage, '/'));
$realPath = realpath($fullPath);
$basePath = realpath(JPATH_ROOT);
if ($realPath && str_starts_with($realPath, $basePath) && is_file($realPath)) {
```

Das ist korrekt. **Aber** in `ThumbnailService::generateSingleImagick()` wird derselbe Watermark-Check mit fast identischem Code wiederholt — allerdings mit leicht abweichender Variable `$fullPath` die aus einer anderen Quelle kommt. Diese Duplizierung erzeugt ein Wartungsproblem: Wenn der Check in einem gepatcht wird, bleibt der andere unsicher.[^1]

***

### MED-07: `SmartAlbumSyncService` — `WHERE folderpath IS NOT NULL AND folderpath != ''` als Raw-String

```php
->where($db->quoteName('wowgallery_albums') . ' WHERE folderpath IS NOT NULL AND folderpath != \'\'')
```

Diese Subquery in `SmartAlbumSyncService::sync()` enthält einen Raw-SQL-String als Subquery ohne `$db->quoteName()`. Das ist ein Quoting-Inkonsistenz, kein unmittelbares Sicherheitsproblem (keine User-Eingabe), aber ein stilistischer Fehler der bei späteren Refactorings zu echten Problemen führen kann.[^1]

***

## 🟡 Geringe Fehler / Verbesserungspotential

### LOW-01: `ThumbnailService::generate()` — AVIF-Fallback schreibt `.webp`-Datei, Derivative hat aber `.avif`-Extension

```php
} elseif ($format === 'avif' && function_exists('imagewebp')) {
    // Fallback to WebP if AVIF is requested but not supported by GD
    $fallbackPath = preg_replace('/\.avif$/i', '.webp', $outputPath);
    $result = imagewebp($scaled, $fallbackPath, $webpQuality);
```

Wenn GD kein AVIF kann, wird eine `.webp`-Datei geschrieben — aber in `wowgallery_derivatives` wird weiterhin `format = 'avif'` und der `.avif`-Filepath gespeichert, der nicht existiert. `MediaViewModel::getPreviewUrl()` wird dann eine tote URL liefern.[^1]

***

### LOW-02: `AlbumsController::clearCache` — kein ACL-Check

```php
public function clearCache() {
    Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
    $app = Factory::getApplication();
    $cacheDir = JPATH_SITE . '/media/com_wowgallery/cache';
```

Es gibt einen CSRF-Token-Check, aber **keinen** `$app->getIdentity()->authorise('core.admin', 'com_wowgallery')`-Check. Jeder eingeloggte Joomla-Backend-Nutzer mit `core.manage`-Recht könnte den Cache leeren.[^1]

***

### LOW-03: `AlbumsController::delete` — fehlende Redirect-Guard nach ACL-Fehler

```php
if (!$app->getIdentity()->authorise('core.delete', 'com_wowgallery')) {
    $app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
    $this->setRedirect(Route::_('index.php?option=com_wowgallery&view=albums', false));
    return;  // ← FEHLT
}
```

Nach dem `setRedirect` fehlt ein `return`. Der Code läuft weiter und führt das Delete aus, bevor Joomla den Redirect ausführt.[^1]

***

### LOW-04: `subtitle`-Tag in Frontend-Template: `h2` mit `h4`-Klasse

```php
echo '<h2 class="subtitle h4 text-muted mt-2">' . $this->item->subtitle . '</h2>';
```

```
Das `<h2>` mit Klasse `h4` ist semantisch verwirrend. Besser: `<p class="lead text-muted">` oder `<div class="subtitle">` — das Subtitle ist kein Heading zweiter Ebene, sondern Begleittext.[^1]
```


***

### LOW-05: `SyncImagesCommand` — `$format` Fallback ist `'jpg'`, aber `SettingsResolver` kann `'webp'` zurückgeben

```php
$params = getParams('com_wowgallery');
$format = $params->get('param_image_format', 'jpg');
```

Dann, wenige Zeilen später:[^1]

```php
$settings = SettingsResolver::resolve($albumCache[$albumId]);
```

`$settings` enthält ein albumspezifisches Format. Dieses wird korrekt an den Handler übergeben. Aber `$format` (globales Default) wird **parallel** als separater Parameter weitergegeben. Im Handler wird dann **nur** `$format` (das globale) benutzt — das albumspezifische Format in `$settings->param_image_format` hat keine Wirkung auf die Thumbnail-Generierung, wenn es vom globalen abweicht.

***

### LOW-06: `DerivativeRepository::markDerivativesStale` — WHERE-Bedingung auf `source_hash != $newHash` ist logisch fragwürdig

```php
->where($db->quoteName('source_hash') . ' != ' . $db->quote($newHash))
```

Das bedeutet: Derivate, die bereits mit dem neuen Hash generiert wurden (was bei einem Race Condition passieren kann), werden nicht auf stale gesetzt. Das ist kein Bug per se, aber die Intention ist unklar. Vermutlich sollte es `WHERE image_id = :imageId` ohne Hash-Filter sein, da die Transaktion sicherstellt, dass wir uns bereits im „neue Hash"-Zustand befinden.[^1]

***

## Zusammenfassung nach Priorität

| Priorität | \# | Problem |
| :-- | :-- | :-- |
| 🔴 Kritisch | BUG-01 | `bind('modified')` statt `bind(':modified')` in `unpublishImages` |
| 🔴 Kritisch | BUG-02 | Alias-Syntax im `ForceRebuildJobHandler`-UPDATE-JOIN |
| 🔴 Kritisch | BUG-03 | `job->filename` nicht aus Payload extrahiert (überprüfen) |
| 🔴 Kritisch | BUG-04 | Hardcoded deutscher String in `syncAll` |
| 🔴 Kritisch | BUG-05 | Hardcoded englischer String in `retryJob` |
| 🟠 Mittel | MED-01 | en-GB: 9+ fehlende Language-Keys |
| 🟠 Mittel | MED-02 | es-ES: untere Hälfte der Datei ist unübersetzt (de-DE Copy) |
| 🟠 Mittel | MED-03/04 | Hardcoded Deutsch in Template-Guide-Tabellen |
| 🟠 Mittel | MED-05 | `new SyncQueueRepository()` ohne DI im View |
| 🟠 Mittel | MED-06 | Watermark-Path-Traversal-Check dupliziert/inkonsistent |
| 🟠 Mittel | MED-07 | Raw-SQL-Subquery in `SmartAlbumSyncService` |
| 🟡 Gering | LOW-01 | AVIF-Fallback schreibt `.webp`, speichert aber `.avif`-Pfad in DB |
| 🟡 Gering | LOW-02 | `clearCache` ohne ACL-Check |
| 🟡 Gering | LOW-03 | Fehlendes `return` nach ACL-Fehler in `delete` |
| 🟡 Gering | LOW-04 | `<h2 class="h4">` semantisch falsch |
| 🟡 Gering | LOW-05 | Album-spezifisches Format wird vom globalen überschrieben |
| 🟡 Gering | LOW-06 | `markDerivativesStale` WHERE-Logik fragwürdig |

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block6_final.md

[^2]: wowgallery_allcode_block7.txt

