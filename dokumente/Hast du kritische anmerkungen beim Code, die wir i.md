<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Hast du kritische anmerkungen beim Code, die wir in Block 3 gleich mit angehen können....

Lies den Code intensiv...

Ja — es gibt mehrere **kritische Punkte**, die ihr in Block 3 direkt mitziehen solltet. Der Code ist für Block 1/2 schon gut strukturiert, aber einige Dinge werden euch bei AVIF, Video, Passwortschutz und Frontend-Rendering sonst sofort auf die Füße fallen. Alle Punkte unten basieren auf dem aktuellen Stand aus `wowgallery_allcode_block2.txt`.[^1]

## Kritische Punkte

Der wichtigste Punkt ist eine **Status-Inkonsistenz in der Sync-Queue**: Teile des Codes arbeiten mit `status='error'`, andere mit `status='failed'`. `SyncImagesCommand` setzt Jobs bei Fehlern auf `error`, während `DashboardModel` fehlgeschlagene Jobs über `WHERE status = 'failed'` zählt und lädt; dadurch zeigt das Dashboard Fehlerjobs faktisch nicht korrekt an, und Retry-/Monitoring-Logik läuft auseinander. Das muss vor Block 3 auf **einen einzigen Statuswert** vereinheitlicht werden, idealerweise `error`, weil dieser bereits im Worker benutzt wird.[^1]

Der zweite kritische Punkt ist, dass `ImagesController::delete()` und `ImageDeletionService::deleteImages()` den gleichen Verantwortungsbereich doppelt abdecken, aber unterschiedlich arbeiten. Der Controller löscht pro Bild einzeln aus der DB und dekrementiert `image_count` blind um 1, während der Service bereits eine zentrale Löschlogik inklusive Thumbnail-Cleanup hat; das erzeugt Drift-Risiken bei Albumzählern, doppelter Business-Logik und späteren Erweiterungen wie Tags, Smart-Alben oder Video-Thumbnails. Block 3 sollte diese Löschung auf **eine einzige kanonische Löschroutine** konsolidieren.[^1]

Drittens ist die Bildpipeline noch nicht vorbereitet für AVIF und Video, obwohl die DB-Felder bereits da sind. `ThumbnailService` arbeitet aktuell erkennbar nur robust für `jpg`/`webp`; `ImageDeletionService` löscht ebenfalls nur diese beiden Formate, und `SyncService::ALLOWEDEXTENSIONS` enthält noch keine Videoformate. Wenn ihr Block 3 ohne sofortige Erweiterung dieser Low-Level-Listen baut, entstehen inkonsistente Dateien auf Disk und falsche UI-Annahmen im Admin.[^1]

## Sofort mitziehen

Diese Änderungen würde ich **verpflichtend** in Block 3 mit umsetzen:

- Queue-Status normalisieren: überall `pending`, `processing`, `completed`, `error`; `DashboardModel`, Retry-Queries und mögliche Sprachstrings angleichen.[^1]
- `ImagesController::delete()` auf `ImageDeletionService` delegieren, inklusive korrekter Neuberechnung von `image_count` statt `- 1` pro Datensatz.[^1]
- `ImageDeletionService` für neue Formate erweitern: `avif` zusätzlich zu `jpg`/`webp`, plus Entfernung manueller `thumbnail_path`-Dateien bei Videos, falls diese im WowGallery-Verzeichnis liegen.[^1]
- `SyncService::ALLOWEDEXTENSIONS` auf `mp4`, `webm` vorbereiten und den Scan-/Insert-Pfad so umbauen, dass Video-Dateien nicht versehentlich in `getimagesize()`/EXIF/GD laufen.[^1]
- `ThumbnailService` API jetzt schon auf `jpg|webp|avif` normieren; sonst baut ihr die AVIF-Unterstützung halb im Frontend und halb im Backend. [^1]


## Sicherheitsrelevante Punkte

Passwortschutz ist geplant, aber das Datenmodell ist aktuell gefährlich, wenn ihr es naiv umsetzt: `password` wird bereits in `album.xml` als `type="password"` und im DTO als String durchgereicht, aber im vorhandenen Repository-/Model-Code ist noch kein sicheres Hashing sichtbar. Wenn Block 3/4 das Frontend-Passwort einführt, ohne vorher das **Speichern nur als Hash** im Admin-Modell zu erzwingen, landet sehr leicht Klartext in der DB. Das muss in `saveAlbum()` bzw. Repository-Layer direkt eingebaut werden.[^1]

Ein weiterer Punkt ist `smart_filter` mit `filter="raw"` im Formular. Das ist für JSON legitim, aber nur dann sicher, wenn ihr beim Speichern strikt validiert: JSON decode, erlaubte Felder, erlaubte Operatoren, kein freies SQL, keine freie Feldnamenweitergabe. Sonst wird Block 4 später zu einer regelbasierten Injection-Maschine. Die Validierung sollte schon jetzt im Model vorbereitet werden, auch wenn Smart-Alben erst später vollständig kommen.[^1]

`CoverPickerField` baut Thumbnail-URLs über `index.php?option=com_wowgallery&task=album.thumbUrl&id=...&size=s` bzw. für Videos über `thumbnail_path`/Fallback zusammen. Bevor ihr in Block 3 Videos einführt, muss klar sein, dass `thumbnail_path` nur **interne Medienpfade** akzeptiert; sonst könnt ihr euch externe oder problematische Pfade ins Admin rendern. Die Feld- und Save-Validierung dafür sollte ihr direkt mit dem Video-Support bauen.[^1]

## Frontend- und Betriebsrisiken

`DashboardModel::getCacheSize()` nutzt `Folder::files(..., true, true)` und summiert anschließend `filesize()` über alle Treffer. Das funktioniert, skaliert aber bei großem Cache schlecht und wird mit AVIF plus Video-Platzhaltern eher teurer. Für Block 3 ist das noch kein Stopper, aber ihr solltet die Berechnung mindestens defensiv machen: Fehler bei nicht lesbaren Dateien ignorieren, symlink-sicher bleiben und Cache-Größe optional cachen.[^1]

`syncAll()` läuft aktuell wieder synchron im Webrequest über alle Alben und ruft `SyncService::sync()` direkt je Album auf. Das ist architektonisch derselbe alte Zeitbombenpfad, den ihr beim Thumbnail-Rebuild schon entschärft habt. Wenn Block 3 mehr Medienformate und mehr Dateitypen bringt, verschärft sich dieses Problem weiter; deshalb sollte `syncAll()` in Block 3 idealerweise ebenfalls nur Jobs erzeugen oder zumindest per CLI/Scheduler bevorzugt werden.[^1]

`CoverPickerField` lädt hart die ersten 50 Bilder eines Albums direkt beim Formular-Render. Das ist für kleine Alben ok, aber bei vielen Redakteuren oder großen Alben unnötig schwerfällig. Sobald Videos und weitere Derivate kommen, wäre ein AJAX-geladener Modal-Picker robuster als serverseitig alles ins Formular zu rendern.[^1]

## Konkrete Block-3-Checkliste

Ich würde Block 3 um diese sechs Punkte erweitern:

1. Queue-Status überall auf `error` vereinheitlichen.[^1]
2. `ImagesController::delete()` entschlacken und komplett auf `ImageDeletionService` umstellen.[^1]
3. `ImageDeletionService` für `avif` und `thumbnail_path` erweitern.[^1]
4. `SyncService` sauber in Bild- und Video-Pfade splitten, inklusive neuer erlaubter Extensions.[^1]
5. Passwortspeicherung im Album-Save sofort hashen, niemals unverändert persistieren.[^1]
6. `smart_filter` beim Speichern strikt als erlaubtes JSON-Schema validieren.[^1]

## Priorität

Wenn ihr nur die wirklich brennenden Dinge sofort mitnehmen wollt, dann diese drei zuerst:

- Queue-Status-Konsistenz.[^1]
- Löschlogik zentralisieren.[^1]
- Bild-/Video-/AVIF-Pipeline unten im Stack vorbereiten.[^1]

Das sind die Punkte, die Block 3 sonst technisch instabil machen. Wenn du willst, formuliere ich dir als Nächstes eine **konkrete Patch-Liste für Block 3** mit Dateiname → exakte Änderung → Begründung.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block2.txt

