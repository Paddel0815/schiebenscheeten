<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# forcesync im HTTP-Request bei großen Alben

⚠️ Akzeptabel, aber beobachten
description in Template — ungefiltert intentional
⚠️ Dokumentieren
random + Cursor-Pagination — instabile Seitenreihenfolge
⚠️ UI-Hinweis empfohlen

bitte einmal konkertisieren

Gerne — alle drei Punkte konkret ausgeführt, mit exaktem Code wo nötig.

***

## 1. `forcesync` im HTTP-Request

### Was passiert aktuell

```php
// AlbumsController::forcesync()
Folder::delete($cacheDir);                        // Alle Shards löschen
$newCount = $syncService->sync($album, $db, true); // force=true
```

`sync()` mit `force=true` iteriert über **alle Dateien** im Ordner, berechnet pro Datei `md5_file()` (Disk-I/O!), und schreibt alle als `job_type = 'update'` in die Queue — alles synchron im HTTP-Request.[^1]

Bei 5.000 Bildern à 20 MB = 100 GB Disk-Read im Request-Kontext. Auf Shared Hosting mit `max_execution_time = 30` → **garantierter Timeout**. Der Cache ist bereits gelöscht, die Queue nur halb gefüllt → **inkonsistenter Zwischenstand**, der schwer zu erkennen ist.

### Konkrete Lösung

```php
// AlbumsController::forcesync() — neuer Ansatz
public function forcesync(): void
{
    Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
    $app = Factory::getApplication();
    $id  = $this->input->getInt('id', 0);

    if ($id <= 0) {
        $this->setRedirect(...);
        return;
    }

    // Nur einen Queue-Marker-Job einfügen, kein Dateisystem-Zugriff hier
    $db   = $app->getContainer()->get(DatabaseInterface::class);
    $repo = new SyncQueueRepository($db);
    $repo->addForceRebuildJob($id); // job_type = 'force_rebuild', 1 Zeile

    $app->enqueueMessage(
        Text::_('COM_WOWGALLERY_FORCE_REBUILD_QUEUED'), 
        'success'
    );
    $this->setRedirect('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id);
}
```

```php
// SyncQueueRepository — neuer Marker-Job-Typ
public function addForceRebuildJob(int $albumId): void
{
    $now    = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    $record = (object)[
        'album_id'   => $albumId,
        'filename'   => '__force_rebuild__',   // Sentinel-Wert
        'job_type'   => 'force_rebuild',
        'status'     => 'pending',
        'priority'   => 1,                     // Höchste Priorität
        'created_at' => $now,
    ];
    $this->db->insertObject('#__wowgallery_syncqueue', $record);
}
```

```php
// SyncImagesCommand::processJob() — neuer Job-Typ behandeln
if ($job->job_type === 'force_rebuild') {
    // Cache-Verzeichnis dieses Albums löschen
    $cacheDir = JPATH_ROOT . '/media/com_wowgallery/cache/' . (int)$job->album_id;
    if (is_dir($cacheDir)) {
        Folder::delete($cacheDir);
    }
    // Alle Bilder des Albums als Update-Jobs queuen (im CLI-Kontext — kein Timeout)
    $images = $this->albumRepo->getImages((int)$job->album_id);
    $jobs   = array_map(fn($img) => ['filename' => $img->filename, 'type' => 'update'], $images);
    $this->queueRepo->addJobsBatchExtended((int)$job->album_id, $jobs);
    return; // Kein Thumbnail-Generate hier, folgt in den Update-Jobs
}
```

**Ergebnis:** HTTP-Request = 1 DB-Insert. CLI-Worker erledigt den Rest asynchron, mit Timeout-Schutz und Checkpointing.[^1]

***

## 2. `description` ungefiltert im Template

### Was passiert aktuell

```php
// tmpl/album/default.php (vereinfacht)
echo $this->item->description;
```

Das Feld ist im Formular als `filter="safehtml"` definiert — Joomla filtert beim Speichern. Im Template kommt also bereits gefiltertes HTML an, kein roher User-Input. Das ist intentional für Rich-Text-Beschreibungen.[^1]

### Das Problem — drei Kontexte, unterschiedliche Anforderungen

| Kontext | Erwartetes Format | Aktueller Stand |
| :-- | :-- | :-- |
| Frontend-Template (`default.php`) | HTML (formatiert) | ✅ korrekt, `safehtml` |
| JSON-LD (`generateJsonLd`) | Plain Text | ✅ `strip_tags()` + `htmlspecialchars()` |
| Module-Shortcode (`mod_wowgallery`) | HTML | ✅ korrekt |
| `AlbumDto::$description` → JSON-Response (`JsonView`) | HTML oder Text? | ⚠️ Unklar |

### Konkrete Lösung

Im `JsonView` (AJAX-Antwort) wird `description` mitgeliefert — das muss explizit als HTML-String markiert sein, damit kein künftiger Entwickler es versehentlich roh in einen JS-Kontext einbettet:

```php
// JsonView — explizite Kennzeichnung
echo json_encode([
    'success' => true,
    'html'    => $html,
    'cursor'  => $lastId,
    'hasMore' => count($images) >= $limit,
    // KEIN $album->description im JSON-Response — nicht benötigt
]);
```

Wenn `description` jemals in AJAX-Responses landen soll, dann nur als:

```php
'description_html'  => $album->description,              // für innerHTML-Einsatz
'description_plain' => strip_tags($album->description),  // für title, aria-label etc.
```


### Empfohlener Code-Kommentar im Template

```php
<?php
/**
 * SICHERHEITSHINWEIS: $this->item->description enthält HTML, das durch
 * Joomlas safehtml-Filter beim Speichern bereinigt wurde (XSS-Schutz).
 * Diesen Wert NIEMALS ungefiltert in JSON, JS-Strings, Attribute oder
 * JSON-LD einbetten — dafür strip_tags() + htmlspecialchars() verwenden.
 *
 * @see RenderService::generateJsonLd() für korrektes Escaping-Beispiel
 */
echo $this->item->description;
```

Das dokumentiert die Invariante für zukünftige Entwickler eindeutig.[^1]

***

## 3. `random` + Cursor-Pagination

### Was passiert aktuell

```php
// RenderService — random order
case 'random':
    $query->order($db->quoteName('id') . ' ASC');
    break;
// nach loadObjectList:
if ($order === 'random') {
    shuffle($images);
}
```

```php
// JsonView — cursor-basierte Continuation
$query->where($db->quoteName('id') . ' > ' . (int)$cursor);
$query->order($db->quoteName('id') . ' ASC');
```

**Das konkrete Problem:** Seite 1 liefert shuffled `[img7, img3, img15, ...]`. Der Cursor ist `15` (höchste ID dieser Batch). Seite 2 fragt `id > 15 ORDER BY id ASC` — dann `shuffle()`. Ergebnis: Bilder 1–15 kommen auf Seite 2 nie vor, können aber auch auf Seite 3 doppelt erscheinen, weil der Cursor keine Shuffle-Reihenfolge kennt.[^1]

### Konkrete Lösungen (nach Aufwand sortiert)

**Option A — Einfach: `random` deaktiviert Pagination (sofort umsetzbar)**

```php
// RenderService::render()
if ($settings->paramorder === 'random' && $settings->parampagination !== 'none') {
    // Random + Pagination ist architektionell inkonsistent.
    // Pagination wird für diesen Modus automatisch deaktiviert.
    $limit = self::HARD_CAP; // alle laden, kein load-more
    $pagination = 'none';
}
```

UI-Hinweis im Admin-Formular per `showon`-Attribut:

```xml
<!-- In admin.xml — field parampagination -->
<field name="parampagination" type="list" ...>
    <option value="none">...</option>
    <option value="loadmore">...</option>
    <option value="infinite">...</option>
</field>

<!-- Hinweisfeld — nur bei random+pagination sichtbar -->
<field name="random_pagination_notice" type="note"
       label=""
       description="COM_WOWGALLERY_RANDOM_PAGINATION_WARNING"
       showon="paramorder:random AND parampagination:loadmore,infinite"
       class="alert alert-warning" />
```

Sprachstring:

```ini
; de-DE
COM_WOWGALLERY_RANDOM_PAGINATION_WARNING="Hinweis: Zufällige Reihenfolge ist mit Pagination nicht kompatibel. Pagination wird automatisch deaktiviert."
```

**Option B — Professionell: Session-gebundener Seed (mittelfristig)**

```php
// RenderService — stabiler Seed pro Session+Album
$sessionKey = 'wowgallery_seed_' . $albumId;
$session    = Factory::getApplication()->getSession();
$seed       = $session->get($sessionKey) ?: random_int(1, 99999);
$session->set($sessionKey, $seed);

// PHP-seitiges deterministisches Shuffle:
srand($seed);
usort($images, fn() => rand() - rand());
```

Damit bleibt die Reihenfolge für eine Session konsistent — Load-More liefert keine Duplikate mehr, da der Seed gleich bleibt. Beim nächsten Seitenaufruf neuer Seed → neue Zufallsreihenfolge.[^1]

**Option C — Enterprise: Vorab berechnete random-Spalte**

```sql
ALTER TABLE #__wowgallery_images ADD COLUMN random_weight FLOAT DEFAULT NULL;
UPDATE #__wowgallery_images SET random_weight = RAND();
-- Täglicher Cron: UPDATE #__wowgallery_images SET random_weight = RAND() WHERE album_id = ?;
```

```php
case 'random':
    $query->order($db->quoteName('random_weight') . ' ASC');
    // Cursor-Pagination auf random_weight statt id möglich
    break;
```

Für eure aktuelle Zielgröße (100 Alben / 5.000 Bilder) ist **Option A** der richtige Schritt jetzt — ehrlich kommuniziert und ohne versteckte Bugs. Option B ist ein gutes v1.1-Feature, Option C erst ab wirklich großen Installationen sinnvoll.

<div align="center">⁂</div>

[^1]: allcode_wowgallery.txt

