<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Ja

Ja — hier ist die **klassenweise Tiefenanalyse**. Der zentrale Befund vorweg: Die problematischsten Klassen sind nicht isoliert kaputt, sondern **greifen mit leicht unterschiedlichen Wahrheiten ineinander**. Genau deshalb wirken viele Dinge „eigentlich okay“, sind aber zusammen noch instabil.[^1]

## 1. SyncImagesCommand

`SyncImagesCommand` ist aktuell die **gefährlichste Klasse** im gesamten Paket, weil sie zu viele Verantwortungen bündelt: Job-Claiming, Album-Load, Settings-Cache, Sonderlogik für `forcerebuild`, Sonderlogik für `syncalbum`, Dateisystemzugriff, DB-Insert/Update, EXIF-Lesen und Thumbnail-Generierung. Das ist nicht nur ein Clean-Code-Thema, sondern ein echtes Stabilitätsrisiko, weil jeder neue Sonderfall genau hier landet.[^1]

### Konkrete Code-Probleme

- `processJob()` behandelt `forcerebuild`, `syncalbum` und Bildjobs in einer Methode; das ist ein klassischer God-Method-Kandidiat.[^1]
- Bei `jobType = syncalbum` wird erneut `SyncService::sync()` aufgerufen; damit ist der Queue-Job kein klarer Arbeitsauftrag, sondern ein Einstieg in einen weiteren Orchestrierungsprozess.[^1]
- Nach erfolgreicher Generierung wird `thumbgenerated = 1` gesetzt, obwohl parallel `wowgalleryderivatives` existiert.[^1]
- `fullPath` wird direkt aus `album->folderpath` und `filename` gebaut; das schafft einen operativen Angriffspunkt bzw. eine harte Abhängigkeit auf perfekte Vorvalidierung.[^1]
- `getMaxOrdering()` wird im Worker gecached, aber Ordering ist hier überhaupt eine Discovery-/Insert-Frage; beim Update-Pfad ist das Caching unnötig gekoppelt.[^1]


### Architekturelles Risiko

Die Klasse ist faktisch zugleich **Worker**, **Dispatcher**, **Importer**, **Rebuilder** und **Legacy-Bridge**. Dadurch bleibt sie schwer testbar und besonders anfällig für halbfertige Migrationen.[^1]

### Konkreter Refactor

- `processJob()` aufspalten in:
    - `handleDiscoverAlbumJob()`
    - `handleForceRebuildJob()`
    - `handleProcessImageJob()`[^1]
- `syncalbum` darf **nicht** wieder `SyncService::sync()` ausführen, sondern nur einen dedizierten Discovery-Handler aufrufen.[^1]
- `thumbgenerated` aus dieser Klasse komplett entfernen; Erfolg wird ausschließlich über `wowgalleryderivatives.status = ready` definiert.[^1]
- Dateisystemzugriff nur über einen `StoragePathResolver` oder `MediaStorageService`.[^1]


## 2. SyncService

`SyncService` ist funktional stark, aber architektonisch noch zu breit. Er scannt Ordner, lädt bestehende DB-Einträge, erkennt neue und geänderte Dateien, queued Jobs, markiert nicht mehr vorhandene Bilder als unpublished, auto-selektiert Cover und aktualisiert Album-Metadaten. Das ist bereits eine ganze Fachdomäne in einer Klasse.[^1]

### Konkrete Code-Probleme

- `sync()` ist zugleich Discovery, Delta-Berechnung, Queue-Enqueueing, Soft-Delete-Logik und Metadatenpflege.[^1]
- `loadExistingImages()` lädt alle Bilder eines Albums vollständig in Memory; bei großen Alben ist das noch okay-ish, skaliert aber nicht elegant.[^1]
- `getPendingFilenamesByAlbum()` betrachtet nur `pending`, nicht `processing`; damit kann Discovery unter Umständen Jobs nochmals erzeugen, wenn ein Worker bereits claimed hat.[^1]
- `unpublishImage()` und `updateAlbumMeta()` sind Seiteneffekte innerhalb des Syncs; das macht den Prozess weniger transparent und schwerer rücksetzbar.[^1]
- `scanFolder()` ist non-recursive und extension-basiert; das ist stabilitätsfreundlich, aber funktional nur halb explizit modelliert.[^1]


### Architekturelles Risiko

`SyncService` ist derzeit kein „Service“, sondern eher ein **Reconciliation-Orchestrator mit Nebenpflichten**. Genau deswegen ist der Übergang zur Queue-Architektur noch unsauber: Der Worker ruft einen Service auf, der selbst wieder fast eine Mini-Pipeline ist.[^1]

### Konkreter Refactor

- `SyncService` in drei Services trennen:
    - `AlbumFilesystemScanner`
    - `AlbumReconciliationService`
    - `AlbumMetaUpdater`[^1]
- `getPendingFilenamesByAlbum()` auf `pending + processing` erweitern oder durch dedupe keys ersetzen.[^1]
- Cover-Autoselektion nicht still im Discovery-Lauf machen, sondern als separaten Policy-Step.[^1]
- `sync()` sollte nur eine Liste von `ImageDelta`-Objekten erzeugen; Queue-Enqueueing dann in separatem Coordinator.[^1]


## 3. SyncQueueRepository

Das Repository ist besser geworden, aber in der Tiefe sieht man: Es ist noch kein wirklich belastbares Queue-Backend. Die größte Schwäche ist die fehlende harte **Idempotenz auf Bildjob-Ebene**.[^1]

### Konkrete Code-Probleme

- `addUniqueJob()` dedupliziert nur auf `albumid + jobtype + status in (pending, processing)`, nicht auf Payload-Inhalt.[^1]
- `addJobsBatchExtended()` inseriert Batch-Jobs blind als JSON-Payload und ohne dedupe key.[^1]
- `getPendingFilenamesByAlbum()` dekodiert JSON-Payloads in PHP, um Dateinamen herauszuziehen; das ist flexibel, aber strukturell schwach.[^1]
- `retryJob()` setzt `status = pending` und `attemptcount = 0`, aber ohne klare Prüfung auf maximale Retry-Zahl, Backoff oder lease expiry.[^1]
- `queueStatus()` ist vom Repository-Modell her zu simpel, weil der Controller nur `pending` abfragt statt echten Jobzustand.[^1]


### Architekturelles Risiko

Das Repository behandelt die Queue eher als flexible Jobablage statt als strikt modelliertes Verarbeitungssystem. Das rächt sich immer dann, wenn Parallelität, Wiederholungen oder Crash-Recovery wichtiger werden.[^1]

### Konkreter Refactor

- `dedupe_key` einführen, z. B. Hash aus `albumid + jobtype + normalized payload`.[^1]
- Eindeutigen Index für aktive Jobs einführen oder in Applikationslogik harte Sperre erzwingen.[^1]
- Payload typisieren: `image_id`, `filename`, `operation`, `requested_format`, statt freiem JSON-Sumpf.[^1]
- `getPendingJobs()` um `retryafter <= now()` ergänzen.[^1]
- `processing`-Claims mit Lease (`claimed_until`) statt nur `workerid`/Zeitstempeln.[^1]


## 4. ImageDeletionService

Die Klasse verrät sehr deutlich, wie stark die Legacy-Architektur noch nachwirkt. Sie löscht DB-Einträge und versucht dazu passende Dateiderivate über `thumbnailpath` und bekannte Cache-Muster zu finden. Das war früher sinnvoll, ist jetzt aber nicht mehr sauber.[^1]

### Konkrete Code-Probleme

- `deleteImages()` liest `filename` und `thumbnailpath` aus `wowgalleryimages`, nicht primär `wowgalleryderivatives`.[^1]
- Es werden mögliche Dateipfade über Namenskonventionen zusammengesetzt, inklusive alter Legacy-Doppelerweiterungen; das ist Heuristik statt Wahrheit.[^1]
- Löschen der Originale ist bewusst deaktiviert, was okay sein kann, aber der Workflow ist dann kein echtes Medien-Lifecycle-Management, sondern nur DB/Cache-Cleanup.[^1]
- `recalculateAlbumCount()` läuft nach dem Delete extra; bei großen Massenlöschungen ist das unnötig repetitiv.[^1]


### Architekturelles Risiko

Sobald Derivate offiziell aus `wowgalleryderivatives` kommen, ist jede Heuristik-basierte Löschlogik eine tickende Inkonsistenz. Ihr wisst ja bereits, welche Dateien zu einem Bild gehören — der Code rät trotzdem noch.[^1]

### Konkreter Refactor

- Vor Löschung alle Derivatpfade über `SELECT filepath FROM #__wowgallery_derivatives WHERE imageid IN (...)` laden.[^1]
- Zuerst Derivat-Datensätze löschen oder als deleted markieren, dann genau diese `filepath`s entfernen.[^1]
- Legacy-Heuristik in separaten `LegacyThumbnailCleanupService` auslagern, nur für Migration.[^1]
- Album-Counter per aggregierter Batch-Aktualisierung statt jedes Mal einzeln berechnen.[^1]


## 5. DerivativeRepository

Die Einführung dieser Klasse ist strategisch richtig, aber die Tiefe der neuen Welt ist noch nicht überall zu Ende gedacht. Das Repository ist die Basis für die neue Wahrheit, wird aber noch nicht kompromisslos als solche verwendet.[^1]

### Konkrete Code-Probleme

- `wowgalleryderivatives` hat zwar `status`, aber ich sehe keinen erzwungenen zentralen Read-Filter „nur ready“.[^1]
- `UNIQUE(imageid, varianttype)` ist gut, aber wenn `format` ein separates Feld ist, ist die Frage offen, ob pro Variante wirklich nur ein Format leben darf.[^1]
- Es gibt kein sichtbares Indexing auf `status` oder `imageid + status`, was bei vielen Derivaten später relevant werden kann.[^1]
- `sourcehash` pro Derivat ist nützlich, aber es fehlt eine klar sichtbare Regel, wann ein Derivat stale wird und wann Renderpfade stale strikt ignorieren.[^1]


### Architekturelles Risiko

Das Repository ist da, aber noch nicht die **unangefochtene Wahrheitsschicht**. Dadurch wird es eher ein neues Subsystem neben dem alten statt dessen Nachfolger.[^1]

### Konkreter Refactor

- `varianttype + format` als Modellentscheidung schärfen: entweder Unique auf beiden oder Format pro Album fest definieren.[^1]
- Methode `getReadyDerivativesForImages(array $ids)` als zentrale Query-API etablieren.[^1]
- Statusmaschine definieren: `pending`, `processing`, `ready`, `stale`, `error`, mit klaren Transitionen.[^1]
- Alte Thumbnailfelder anschließend read-only migrieren und später droppen.[^1]


## 6. RenderService / MediaDerivativeResolver / MediaViewModel

Der Resolver-Ansatz ist wahrscheinlich der wichtigste positive Schritt in 3.7. Genau hier entsteht die Chance, Rendering endlich von Dateisystemheuristik zu entkoppeln. Aber aktuell wirkt die Lösung noch nicht überall vollständig durchgezogen.[^1]

### Konkrete Code-Probleme

- `CoverPickerField` baut `MediaDerivativeResolver` selbst und arbeitet mit `fakeSettings`; das deutet darauf hin, dass die API noch nicht sauber genug gekapselt ist.[^1]
- Resolver/ViewModel existieren, aber Legacy-Felder sind im Restsystem noch verfügbar; dadurch ist nicht garantiert, dass jeder Renderpfad dieselbe Quelle benutzt.[^1]
- Die URL-Normalisierung liegt teils in UI-Code statt vollständig im ViewModel.[^1]
- Die Policy, welches Derivat bei fehlender Variante zurückfällt, ist nicht hart genug sichtbar und damit potenziell inkonsistent.[^1]


### Architekturelles Risiko

Wenn ihr nicht jetzt entscheidet, dass **jede** Vorschau, jedes `<picture>`, jede Admin-Kachel und jedes Plugin-Snippet durch dasselbe Media-API läuft, landet ihr wieder in Template-spezifischen Sonderfällen.[^1]

### Konkreter Refactor

- `MediaViewModelFactory` oder `GalleryMediaService` einführen, der Album-/Image-Objekte plus Settings auflöst.[^1]
- Kein UI-Code erzeugt mehr Resolver selbst.[^1]
- Nur `ready`-Derivate ausliefern, keine stillen Originalbild-Fallbacks in Grid-/Listing-Kontexten.[^1]
- URL-Erzeugung komplett in `MediaViewModel`, nicht im Field.[^1]


## 7. AlbumsController

Der Controller ist insgesamt brauchbar, aber beim tiefen Blick zeigt sich klassisches Joomla-Problem: zu viel operative Logik direkt im Controller und teils fehlende harte Capability-Grenzen.[^1]

### Konkrete Code-Probleme

- `sync()` und `forcesync()` bauen Repository-Instanzen direkt mit `new`.[^1]
- `queueStatus()` gibt JSON direkt aus und hat im gezeigten Ausschnitt keine explizite ACL-Prüfung.[^1]
- `retryJob()` setzt Jobs zurück, aber im gezeigten Ausschnitt ebenfalls ohne sichtbare ACL-Prüfung.[^1]
- `clearCache()` löscht global den Cache und ist ein viel zu grober operativer Endpunkt.[^1]
- `save()` speichert Album und danach separat Bilderdaten; ohne klare Gesamttransaktion können Album- und Bildänderungen auseinanderlaufen.[^1]


### Architekturelles Risiko

Der Controller wirkt noch zu sehr wie ein direkter Operator auf Repositories und Dateisystemfolgen, statt nur Befehle an Services zu delegieren.[^1]

### Konkreter Refactor

- `AlbumCommandService` einführen für `save`, `queueSync`, `queueForceRebuild`, `retryJob`, `clearDerivativeState`.[^1]
- Für `queueStatus()`, `retryJob()`, `clearCache()` explizite ACLs definieren, z. B. `core.manage`, `core.sync`, `core.rebuild`.[^1]
- JSON-Endpoints nur noch über `JsonResponse` und standardisierte Fehlercodes.[^1]
- `clearCache()` ersetzen durch „mark derivatives stale“ oder gezielten albumbezogenen Rebuild.[^1]


## 8. ImageModel

`ImageModel` zeigt besonders gut, wo alte Architektur weiterlebt. Solange dieses Model `thumbnailpath` akzeptiert, validiert und speichert, ist die Migration zur Derivat-Tabelle per Definition unvollständig.[^1]

### Konkrete Code-Probleme

- `admin/forms/image.xml` enthält weiter das Feld `thumbnailpath`.[^1]
- `ImageModel::save()` validiert `thumbnailpath` auf „kein URL, kein `..`“ statt das Feld generell auszubauen.[^1]
- Tags werden separat gespeichert, was okay ist, aber ohne sichtbare Transaktion über Hauptspeicherung plus Pivot-Updates.[^1]
- Das Model ist somit nicht nur Bildmetadaten-Editor, sondern weiterhin Eintrittspunkt für Legacy-Medienzustand.[^1]


### Architekturelles Risiko

Selbst wenn das Frontend später vollständig auf Derivate umgestellt ist, kann das Backend weiter Legacy-Zustand produzieren. Das ist besonders gefährlich, weil Admin-Masken oft lange unbemerkt alte Pfade offen halten.[^1]

### Konkreter Refactor

- `thumbnailpath` aus Form, Model und DB-Schreiblogik entfernen.[^1]
- Tagspeicherung transaktional mit Hauptspeicherung koppeln.[^1]
- Bild-Edit auf echte redaktionelle Metadaten reduzieren: Titel, Beschreibung, Tags, Published, Ordering.[^1]


## 9. AlbumRepository / AlbumsModel

Hier sieht man eine positive Richtung mit DTOs, aber auch noch eine zu starke Vermischung von Persistenz und Business-Regeln. `saveAlbum()` macht Passwort-Hashing, Smartfilter-Validierung und DB-Write in einem Zug. Das ist praktisch, aber konzeptionell zu viel für ein Repository.[^1]

### Konkrete Code-Probleme

- Passwort-Hashing im Repository statt in einem Policy-/Command-Service.[^1]
- Smartfilter-Validierung ebenfalls im Repository.[^1]
- `AlbumsModel` erstellt Repository und DeletionService selbst mit `new`; DI ist damit noch nicht konsequent.[^1]
- `saveImagesBatch()` baut CASE-Statements selbst zusammen; okay, aber ohne echte Validation Layer davor.[^1]


### Architekturelles Risiko

Repositories werden so zu halben Domain-Services. Das funktioniert eine Weile, erschwert aber spätere Tests, Refactors und Verantwortlichkeitsgrenzen.[^1]

### Konkreter Refactor

- `AlbumPolicyService` für Passwort-/Smartfilter-Regeln.[^1]
- Repository nur für Laden/Speichern.[^1]
- Model nur als Adapter zur Joomla-MVC-Welt, nicht als Konstrukteur echter Fachlogik.[^1]


## 10. DashboardModel / Admin-UX-Nebenpfade

Das ist kein P1-Bereich, aber tief betrachtet ein guter Frühindikator für spätere Skalierungsprobleme. `getCacheSize()` traversiert rekursiv alle Cache-Dateien und summiert `filesize()`. Auf einer kleinen Installation egal, auf einer großen langsam und unnötig teuer.[^1]

Auch `getFailedJobs()` ist brauchbar, aber operativ zu klein gedacht. Ihr habt mittlerweile genug Queue-Metadaten, um bessere Fehlerbilder zu zeigen, nutzt sie aber im Dashboard noch wenig.[^1]

### Konkreter Refactor

- Cachegröße nicht live berechnen, sondern periodisch cachen oder bei Jobabschluss fortschreiben.[^1]
- Jobdashboard um `processing`, `attemptcount`, `lasterrorat`, `retryafter`, `resultcode` erweitern.[^1]


## Schärfste methodische Einzelprobleme

Wenn ich es auf die **einzelnen problematischsten Methoden** herunterbreche, dann sind das:

- `SyncImagesCommand::processJob()` — zu viele Verantwortungen, zentrale Hybrid-Methode.[^1]
- `SyncService::sync()` — zu breite Orchestrierung mit Discovery, Queue, Meta, Cover, Unpublish.[^1]
- `SyncQueueRepository::addJobsBatchExtended()` — keine harte Idempotenz.[^1]
- `ImageDeletionService::deleteImages()` — heuristische Dateilöschung statt DB-definierter Derivatlöschung.[^1]
- `AlbumsController::clearCache()` — globaler Vorschlaghammer.[^1]
- `ImageModel::save()` — hält Legacy-Thumbnailwelt künstlich am Leben.[^1]


## Gesamturteil

Der Code ist in 3.7 **nicht chaotisch**, aber er ist noch **migrationsinstabil**. Das Problem ist nicht mangelnde Qualität einzelner Stellen, sondern dass zu viele Klassen noch Brücken zwischen alter und neuer Welt spielen. Genau diese Brücken sind jetzt die Hauptgefahr.[^1]

Die wichtigste strategische Erkenntnis lautet deshalb:
**Ihr braucht vor weiteren Features eine Konsolidierungsrunde, in der die neue Derivat-/Queue-Architektur zur einzigen Wahrheit gemacht wird.** Solange das nicht passiert, bleiben `SyncImagesCommand`, `SyncService`, `ImageDeletionService`, `AlbumsController` und `ImageModel` permanente Hotspots.[^1]

Als nächster sinnvoller Schritt wäre jetzt eine noch härtere Ebene: **Methode-für-Methode Refactor-Plan mit konkreten Dateinamen und Zielcode-Struktur**.[^1]

Soll ich dir das als **konkrete Umbau-Roadmap pro Datei und Methode** ausformulieren?

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

