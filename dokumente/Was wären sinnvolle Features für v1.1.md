<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Was wären sinnvolle Features für v1.1

Basierend auf dem kompletten Architektur- und Code-Review der gesamten Session — hier ist eine priorisierte v1.1-Roadmap, die auf den tatsächlichen Lücken und natürlichen Erweiterungspunkten aufbaut.

***

## WowGallery v1.1 — Feature-Roadmap

### Priorität 1 — Betrieb \& Stabilität (sofortiger Mehrwert)

**Queue-Dashboard im Backend**
Der Betreiber hat aktuell keine Sicht auf den Zustand der Sync-Queue. Ein einfaches Admin-View `com_wowgallery/view=queue` mit Echtzeit-Polling (der `queueStatus`-Endpoint ist bereits vorhanden) zeigt pending/processing/error-Jobs, Retry-Zähler und die letzten Fehlermeldungen.[^1]

**Retry-Mechanismus für fehlgeschlagene Jobs**
`retry_count` und `error_message` sind bereits in der Queue-Tabelle vorhanden — aber die Retry-Logik fehlt noch.  Im `SyncImagesCommand` ergänzen:[^1]

```php
// Bei Status 'error' und retry_count < 3 → zurück auf 'pending'
if ($job->retry_count < 3) {
    $this->queueRepo->requeueJob($job->id);
} else {
    $this->queueRepo->markAsFailed($job->id); // dauerhaft failed
}
```

**Cron-Job-Dokumentation + Joomla Scheduler Task**
Joomla 5 hat einen eingebauten Scheduler (`com_scheduler`). Ein registrierter `TaskPlugin` (`plg_task_wowgallery`) könnte `wowgallery:sync` direkt aus dem Joomla-Backend heraus per Zeitplan ausführen — ohne externen Cron-Zugang auf dem Server.[^1]

***

### Priorität 2 — Frontend-Qualität

**Lazy-Load mit `IntersectionObserver` statt nur `loading="lazy"`**
Das native `loading="lazy"` ist korrekt gesetzt, aber für Masonry/Justified-Layouts, die Bilder erst nach JS-Layout-Berechnung positionieren, ist ein `IntersectionObserver`-basiertes Nachladen präziser. CLS-Score verbessert sich messbar.[^1]

**`fetchpriority="high"` für LCP-Kandidat**
Das erste sichtbare Bild in der Galerie sollte `fetchpriority="high"` und kein `loading="lazy"` erhalten. Aktuell wird das erste Bild nicht explizit ausgezeichnet:

```php
// RenderService — erstes Bild gesondert markieren
$isFirst = ($index === 0);
$fetchPriority = $isFirst ? ' fetchpriority="high"' : '';
$loading = $isFirst ? '' : ' loading="lazy"';
```

**AVIF als zusätzliches Derivat-Format**

```
GD unterstützt AVIF ab PHP 8.1 mit `imageavif()`. Imagick schon länger. Ein drittes Format neben JPG/WebP würde die Payload für moderne Browser weiter reduzieren. Neuer `<source>`-Slot im `<picture>`-Element:
```

```html
<source type="image/avif" srcset="...">
<source type="image/webp" srcset="...">
<img src="...jpg">
```

Neuer Konfigurationsparameter `param_image_format_avif` + ein viertes Derivat pro Bild.[^1]

***

### Priorität 3 — User-Experience

**Session-Seed für `random`-Reihenfolge (Option B aus dem letzten Review)**
Pagination bei `random` ist jetzt korrekt deaktiviert (Option A). v1.1 kann Option B nachliefern: Session-gebundener Seed → stabile Shuffle-Reihenfolge pro Besuch, Pagination wieder kompatibel:

```php
$seed = $session->get('wowgallery_seed_' . $albumId) ?: random_int(1, 99999);
$session->set('wowgallery_seed_' . $albumId, $seed);
srand($seed);
usort($images, fn() => rand() - rand());
```

**Bild-Metadaten-Overlay in der Lightbox**
PhotoSwipe 5 hat eine Caption-API. EXIF-Daten (`exif_camera`, `exif_date_taken`) sind in der DB vorhanden  — sie werden aktuell aber nicht in die Lightbox-Captions übergeben. Ein Toggle `param_lightbox_exif` würde Kamera und Datum optional einblenden.[^1]

**Sub-Album-Navigation**
Die `parent_id`-Spalte in `#__wowgallery_albums` ist bereits im Schema vorhanden  und das `AlbumDto` enthält `parentId` — aber die Frontend-View hat noch keine Hierarchie-Navigation. Eine Breadcrumb-Leiste `Album > Sub-Album` und eine Sub-Album-Grid-Ansicht wären der natürliche nächste Schritt.[^1]

***

### Priorität 4 — Developer Experience

**PHPUnit-Tests für Kernservices**
`SyncService`, `ThumbnailService` und `RenderService` sind durch Dependency Injection bereits testbar. Eine Test-Suite mit Mock-Dateisystem (`vfsStream`) würde zukünftige Refactorings absichern.[^1]

**Update-SQL-Migrationsskripte**
Für den Übergang von v1.0.0 → v1.1 braucht es `update/1.1.0.mysql.utf8.sql` — z.B. für das optionale AVIF-Format oder den `random_weight`-Spalten-Kandidat. Das Installer-Framework ist mit `methodupgrade` bereits korrekt aufgesetzt.[^1]

***

### Zusammenfassung nach Impact/Aufwand

| Feature | Impact | Aufwand |
| :-- | :-- | :-- |
| Retry-Mechanismus | Hoch | Gering |
| Joomla Scheduler Task | Hoch | Mittel |
| Queue-Dashboard | Mittel | Mittel |
| `fetchpriority` für LCP | Hoch | Gering |
| Session-Seed für `random` | Mittel | Gering |
| EXIF in Lightbox-Caption | Mittel | Gering |
| Sub-Album-Navigation | Hoch | Hoch |
| AVIF-Format | Mittel | Mittel |
| PHPUnit-Tests | Hoch (langfristig) | Hoch |

Der schnellste v1.1-Release wäre: **Retry + fetchpriority + EXIF-Caption + Session-Seed** — alle vier haben geringen Aufwand und sofortigen Mehrwert für Endnutzer und Betreiber.

<div align="center">⁂</div>

[^1]: WowGallery_AllCode_For_Perplexity.txt

