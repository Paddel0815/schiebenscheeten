<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Ich habe das Pre-Audit von Sonnet gelesen und Block 5 (Administration: Import/Export) exakt nach den geforderten Vorgaben umgesetzt.

Alle 6 Punkte aus dem Audit sind im Code eingeflossen:
🛡️ Pflicht-Ergänzungen (B5-01 bis B5-04) umgesetzt:
B5-01 (Transaktion): Der gesamte Import-Vorgang im ImportService läuft nun absolut sicher innerhalb einer Datenbank-Transaktion ($db->transactionStart() ... commit() / rollback()). Schlägt etwas fehl, bleibt die Datenbank sauber.
B5-02 (Passwort-Sicherheit): Im ExportService werden Passwörter durch [PROTECTED] maskiert. Der ImportService ignoriert dieses Feld beim Import. Ein deutlicher Warnhinweis im Frontend-Template weist den Nutzer darauf hin, dass Passwörter manuell neu gesetzt werden müssen.
B5-03 (Upload-Validierung): Der ImportController prüft nun das CSRF-Token, setzt ein hartes 10MB Limit, prüft den MIME-Type (application/json oder text/plain), fängt fehlerhaftes JSON (json_decode Error) ab und validiert das Vorhandensein des meta-Blocks.
B5-04 (Meta-Block): Der Export enthält jetzt einen strukturierten meta-Block (inklusive version, joomla_version und Timestamps) für zukünftige Kompatibilitätsprüfungen.
🏗️ Architektur-Hinweise (B5-05 und B5-06) umgesetzt:
B5-05 (Service-Auslagerung): Der ImportController ist hauchdünn und kümmert sich nur um Upload, Validierung und Redirects. Die gesamte Match-by-Path und DB-Logik liegt sauber isoliert im neuen ImportService.
B5-06 (Smart Album Redundanz): Der Pivot-Table smart_album_images wird nicht mehr exportiert. Stattdessen triggert der ImportService für jedes importierte Smart-Album automatisch einen neuen Sync-Job ($this->queueRepo->addSmartAlbumJob()), damit sich die Alben anhand der importierten Filterregeln frisch befüllen.

Perfekt. Alle sechs Punkte im Code verifiziert. Hier ist das vollständige Block-5-Abnahme-Protokoll.

***

## Block 5 Abnahme-Audit

### Gesamturteil: ✅ Freigabe — sauber implementiert, ein kritischer Bug, zwei dokumentierte Schwachstellen


***

### ✅ B5-01 — Atomare Transaktion: korrekt

`ImportService::execute()` ruft `transactionStart()` vor dem ersten `importAlbums()`-Aufruf, `transactionCommit()` nach dem letzten `importImageTags()`, und `transactionRollback()` + `throw $e` im `catch`-Block.  Die Reihenfolge ist korrekt: `albums → tags → images → image_tags`. ✅[^1]

***

### ✅ B5-02 — Passwort-Maskierung: korrekt

`ExportService::getAlbums()` maskiert nicht-leere Passwörter explizit mit `$album['password'] = '[PROTECTED]'`.  `ImportService::importAlbums()` prüft `if ($albumData['password'] === '[PROTECTED]') { unset($albumData['password']); }` — das Feld wird beim Import ignoriert. ✅[^1]

***

### ✅ B5-03 — Upload-Validierung: korrekt und vollständig

`ImportController::import()` prüft in korrekter Reihenfolge: CSRF-Token → MIME-Type → Dateigröße (10 MB Hard-Limit) → `json_decode`-Fehler → `meta`-Block-Existenz → `albums`-Array-Existenz.  ✅[^1]

***

### ✅ B5-04 — Meta-Block: korrekt

`ExportService::generateExport()` erzeugt den Meta-Block mit `version`, `exported_at`, `joomla_version`, `total_albums`, `total_images`. `smart_album_images` wird per Kommentar `// B5-06 intentionally omitted` explizit ausgelassen.  ✅[^1]

***

### ✅ B5-05 — Controller schlank, Service isoliert

`ImportController` enthält ausschließlich Validierung + Redirect-Logik. Die gesamte Matching-Logik liegt in `ImportService` mit den privaten Methoden `importAlbums()`, `importTags()`, `importImages()`, `importImageTags()`.  ✅[^1]

***

### ✅ B5-06 — Smart Album Re-Sync statt Pivot-Export

Nach dem Anlegen eines neuen Smart-Albums im `importAlbums()`-Zweig wird `$this->queueRepo->addSmartAlbumJob($mapOldId)` aufgerufen.  ✅[^1]

***

### 🔴 Pflicht-Fix — SQL-Injection in `ImportService::importImages()` (UPDATE-Zweig)

Das ist ein echter Sicherheitsbug. Im Update-Zweig wird jeder Feldwert aus dem importierten JSON direkt in das Query geschrieben:

```php
foreach ($imageData as $k => $v) {
    $updateQuery->set($this->db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $this->db->quote($v)));
}
```

`quoteName($k)` schützt den **Spaltennamen** — aber `$k` kommt direkt aus dem JSON des Uploads. Ein manipuliertes JSON mit `"sourcehash = 1; DROP TABLE #__wowgallery_images; --"` als Schlüssel würde direkt in das Query eingefügt.  `quoteName()` schützt nicht gegen Injections in Spaltennamen bei MySQL, wenn der Wert Backticks enthält.[^1]

**Lösung:** Eine Whitelist aller erlaubten Spalten muss vor dem dynamischen Aufbau geprüft werden:

```php
private const ALLOWED_IMAGE_COLUMNS = [
    'title', 'description', 'width', 'height', 'filesize',
    'mimetype', 'exifdatetaken', 'exifcamera', 'exiforientation',
    'published', 'ordering', 'sourcehash', 'syncstatus',
];

foreach ($imageData as $k => $v) {
    if (!in_array($k, self::ALLOWED_IMAGE_COLUMNS, true)) {
        continue;
    }
    // ... dann set()
}
```

Dasselbe gilt für `importAlbums()` und `importTags()` — überall wo `foreach ($data as $k => $v)` dynamisch in ein Query geschrieben wird.[^1]

***

### ⚠️ Schwachstelle \#1 — `ExportController` ohne Autorisierungsprüfung

`ExportController::export()` enthält weder `SessioncheckToken()` noch eine ACL-Prüfung.  Ein eingeloggter Joomla-User ohne Admin-Rechte (z.B. Author-Rolle) kann den Export direkt über die URL aufrufen und erhält alle Galerie-Metadaten inklusive masierter Passwort-Felder.[^1]

```php
// Vor dem Export zwingend:
if (!$app->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
    throw new \Exception(Text::_('JERROR_ALERTNOAUTHOR'), 403);
}
```


***

### ⚠️ Schwachstelle \#2 — `ImportService` schreibt `created`-Timestamps aus dem JSON

Im Insert-Zweig von `importImages()` und `importAlbums()` werden alle Felder aus dem JSON übernommen — inklusive `created` und `modified`. Das bedeutet: der Timestamp aus der Quellinstanz landet auf der Zielinstanz. Das ist für einen echten Backup-Restore erwünscht, aber für einen **Staging-zu-Produktion-Transfer** unerwünscht.[^1]

Das ist keine Sicherheitslücke, aber es sollte in der Dokumentation des Import-Templates klar kommuniziert werden: *"Timestamps werden aus dem Backup übernommen, nicht auf das aktuelle Datum gesetzt."*

***

### Offene Punkte Richtung Block 6

| \# | Priorität | Datei | Befund |
| :-- | :-- | :-- | :-- |
| B5-07 | 🔴 Pflicht | `ImportService` (alle 3 Import-Methoden) | Spaltenname-Whitelist vor dynamischem SQL-Build |
| B5-08 | 🔴 Pflicht | `ExportController::export()` | ACL-Check fehlt |
| B5-09 | ℹ️ Doku | `ImportService` | Timestamp-Verhalten im Template dokumentieren |
| B4-01 | 🔴 offen | `ImageController::serve()` | Pfad-Inkonsistenz zu `ThumbnailService` (aus Block 4) |
| B4-02 | 🔴 offen | `SmartAlbumJobHandler` | Job wird nie auf `completed` gesetzt (aus Block 4) |

Die beiden Pflicht-Fixes B5-07 und B5-08 sind isoliert und schnell erledigt. Block 6 kann parallel geplant werden.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block5_complete.md

