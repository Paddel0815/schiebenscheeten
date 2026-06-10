<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Architektur-Audit Fixes (Stand 3.6)

Bevor wir mit Block 4 starten, beheben wir die von Sonnet im Architektur-Audit aufgedeckten strukturellen Schwächen (P1 \& P2).
User Review Required
IMPORTANT
Neues Derivat-Modell: Die Einführung einer neuen Tabelle \#__wowgallery_derivatives ist ein massiver Eingriff in die Datenbank und das Rendering. Sollen Thumbnails weiterhin "on the fly" beim ersten Request generiert werden, oder sollen sie strikt vorab über den CLI/Queue-Worker generiert werden und nur bei Status ready in der DB ans Frontend ausgeliefert werden? Ich schlage vor, dass der HTTP-Fallback vorerst bleibt, er aber ebenfalls in die Derivat-Tabelle schreibt.
Proposed Changes
1. AlbumsController::sync() asynchron machen (P1)
[MODIFY] admin/src/Controller/AlbumsController.php
Die Methode sync() (für einzelne Alben) ruft nicht mehr direkt SyncService::sync() auf.
Stattdessen wird $this->syncQueueRepo->addSyncAlbumJob($albumId) aufgerufen und der Nutzer mit einer Erfolgsmeldung zurück zum Dashboard/Album geleitet.
Damit ist die hybride Sync-Logik beendet. Alles läuft über die Queue.
2. Medienstatus \& Derivatmodell (P1)
[MODIFY] admin/sql/install.mysql.utf8.sql
Neue Tabelle: \#__wowgallery_derivatives (id, image_id, variant_type [z.B. thumb_s, thumb_m, avif], format, file_path, width, height, status, error_message, created_at).
Die Spalte thumb_generated in \#__wowgallery_images wird perspektivisch ignoriert oder gelöscht.
[MODIFY] site/src/Service/ThumbnailService.php
Trägt nach erfolgreicher Generierung das Derivat in die neue Tabelle ein.
[MODIFY] site/src/Model/AlbumModel.php
Lädt beim Holen der Bilder (getItems()) direkt alle fertigen Derivate per JOIN (oder Subquery) mit, um N+1 Queries im Frontend zu vermeiden.
3. MediaViewModel / RenderService zentralisieren (P1)
[NEW] site/src/ViewModel/MediaViewModel.php
Kapselt die gesamte Logik für ein Bild: isImage(), isVideo(), getPreviewUrl(), getFullUrl(), getSrcset().
[MODIFY] admin/src/Field/CoverPickerField.php
Nutzt nun denselben MediaViewModel, anstatt Pfade (media/com_wowgallery/images/video_placeholder.png etc.) selbst zusammenzuschrauben.
4. Admin-Edit Modularisieren (P2)
[NEW] admin/tmpl/album/layouts/form.php
[NEW] admin/tmpl/album/layouts/sync_status.php
[NEW] admin/tmpl/album/layouts/image_manager.php
[MODIFY] admin/tmpl/album/edit.php
Das riesige Template wird in übersichtliche Joomla\CMS\Layout\LayoutHelper::render() Aufrufe aufgeteilt.
5. Queue-Payload \& Beobachtbarkeit ausbauen (P2)
[MODIFY] admin/sql/install.mysql.utf8.sql
\#__wowgallery_sync_queue erweitern um: payload (JSON), claimed_at, started_at, finished_at, result_code, retry_after.
[MODIFY] admin/src/Repository/SyncQueueRepository.php
Payload und neue Timestamps beim Pullen und Abschließen eines Jobs setzen.
Verification Plan
Einzelalbum-Sync Button im Backend klicken -> Album wird gequeued (Status Pending), kein Ladescreen mehr.
CLI-Worker starten -> Derivate werden in \#__wowgallery_derivatives geschrieben.
Frontend aufrufen -> Bilder laden aus den Derivat-Pfaden, Cover-Picker zeigt korrekte Vorschaubilder, alles über das MediaViewModel gerendert.

Anotworte

Dein Plan geht in die **richtige Richtung**, aber in der vorgeschlagenen Form würde ich ihn **nicht 1:1 freigeben**. Zwei Punkte sind klar **Go**, zwei sind **Go mit Korrekturen**, und beim Derivat-Modell gibt es eine harte Architekturentscheidung: **Kein „echter“ On-the-fly-Fallback mehr im normalen Frontend-Renderpfad**; wenn du einen Fallback behalten willst, dann nur als kontrollierten Recovery-Pfad, der ebenfalls in die Derivat-Tabelle schreibt und niemals stillschweigend im Seitenrequest riesige Bildverarbeitung startet.[^1]

## Harte Entscheidung

Für `#__wowgallery_derivatives` empfehle ich dieses Modell:

- **Primärmodell:** Derivate werden **vorab** über Queue/CLI generiert und erst bei `status = ready` regulär ausgeliefert.[^1]
- **HTTP-Fallback nur kontrolliert:** erlaubt nur für kleine/mittlere Einzelbilder oder Admin-/Recovery-Kontexte; der Fallback muss den Derivat-Datensatz schreiben bzw. aktualisieren und darf nicht bloß Datei plus implizite Logik erzeugen.[^1]
- **Kein stiller Frontend-Heavy-Fallback:** Das normale Frontend darf bei fehlendem Derivat nicht anfangen, 40-MP-Bilder synchron zu verarbeiten; sonst hebelst du das ganze P1-Ziel „alles läuft über Queue“ wieder aus.[^1]

Konkret heißt das: Im Frontend lieber **Placeholder + Queue-Anstoß + späterer Reload/Lazy Retry** als „unsichtbare Echtzeit-Generierung“. Der alte `thumb_generated`-Gedanke war genau deshalb zu schwach, weil er den Unterschied zwischen „bereit“, „fehlt“, „Fehler“, „in Arbeit“ und „Video ohne Bildthumb“ nicht sauber modelliert.[^1]

## Bewertung deiner 5 Punkte

### 1. `AlbumsController::sync()` asynchron machen

**Volles Go.** Das ist zwingend, weil `sync()` derzeit noch direkt `SyncService::sync()` aufruft und damit den alten hybriden Request-Pfad offen hält. Wenn ihr jetzt auf Queue umstellt, ist die Architektur an dieser Stelle endlich konsistent.[^1]

Wichtig ist nur: `sync()` darf nicht nur „Job anlegen“, sondern sollte **idempotent** sein. Wenn für dasselbe Album bereits ein `pending`- oder `processing`-`syncalbum`-Job existiert, darf kein zweiter gleicher Job entstehen. Sonst verschiebst du das Problem nur in die Queue.[^1]

### 2. Medienstatus \& Derivatmodell

**Go mit harter Präzisierung.** Die neue Tabelle ist richtig, aber bitte nicht als loses Zusatz-Logbuch neben `wowgalleryimages`, sondern als **neue Quelle der Wahrheit für alle Vorschauen/Varianten**. `thumbgenerated` sollte ab dann nur noch Übergangskompatibilität sein und nicht weiter als Logikanker dienen.[^1]

Ich würde die Tabelle etwas strenger schneiden als in deinem Vorschlag:

- `id`
- `image_id`
- `variant_type` (`thumb_s`, `thumb_m`, `thumb_l`, `thumb_xl`, `preview`, `avif`, `webp`)
- `format`
- `file_path`
- `width`
- `height`
- `file_size`
- `status` (`pending`, `processing`, `ready`, `error`, `stale`)
- `error_message`
- `created_at`
- `updated_at`
- `generated_at`
- `source_hash`

`source_hash` ist wichtig, damit ein Derivat als `stale` erkannt werden kann, wenn sich das Original ändert. Nur „Datei existiert“ reicht nicht.[^1]

Dein Vorschlag „HTTP-Fallback bleibt vorerst, schreibt aber ebenfalls in die Tabelle“ ist **nur dann akzeptabel**, wenn:

- der Fallback denselben Statusfluss nutzt,
- nur definierte Varianten generiert,
- Locking/Race-Prevention hat,
- und nicht auf jedem parallelen Request denselben Derivatjob erneut startet.[^1]


### 3. MediaViewModel / RenderService zentralisieren

**Volles Go, sogar Pflicht.** Genau diese Zentralisierung fehlt aktuell, weil Cover Picker, Templates und Sync-/Renderpfade Medienpfade und Spezialfälle selbst zusammensetzen. Ein `MediaViewModel` oder besser ein `MediaRepresentationFactory` plus `MediaViewModel` ist deshalb richtig.[^1]

Ich würde aber zwei Ebenen bauen:

- `MediaDerivativeResolver` für Datenbeschaffung aus DB/Dateisystem/Policy.[^1]
- `MediaViewModel` für templatefreundliche Ausgabe wie `getPreviewUrl()`, `getSrcset()`, `getPosterUrl()`, `isLightboxCapable()`.[^1]

`CoverPickerField` sollte **nicht direkt** das Site-ViewModel instanziieren, wenn das Namensraum-/Schichtgrenzen verwischt. Besser: ein gemeinsamer domainnaher Resolver-Service, den sowohl Site als auch Admin verwenden.[^1]

### 4. Admin-Edit modularisieren

**Klares Go.** Das große Album-Template ist bereits funktional mächtig, aber zu dicht und zu riskant. Eine Zerlegung in Layouts per `LayoutHelper::render()` ist genau richtig, weil sie UX nicht reduziert, aber die technische Wartbarkeit stark verbessert.[^1]

Wichtig ist nur: Nicht nur visuell splitten, sondern **View-Daten pro Layout sauber vorbereiten**. Wenn jedes Layout wieder quer auf globale Variablen, Inline-JS und Seiteneffekte zugreift, ist es nur kosmetische Modularisierung.[^1]

### 5. Queue-Payload \& Beobachtbarkeit

**Go mit Ergänzungen.** `payload`, `claimed_at`, `started_at`, `finished_at`, `result_code`, `retry_after` sind genau die Art Metadaten, die aktuell fehlen. Die Queue ist im jetzigen Stand funktional, aber noch zu dünn beobachtbar und semantisch zu überladen, etwa weil `filename = syncalbum` bzw. `forcerebuild` aktuell Bedeutung transportiert.[^1]

Ich würde zusätzlich prüfen:

- `job_key` oder dedizierte Eindeutigkeit gegen Dubletten, z. B. `(album_id, job_type, status-group)` oder Hash aus Payload.[^1]
- `attempt_count` statt nur `retrycount`, plus `last_error_at`.[^1]
- `worker_id` beibehalten; im aktuellen Stand existiert das bereits und ist für Claiming/Fallback wichtig.[^1]


## Was ich an deinem Plan ändern würde

Die wichtigste Korrektur: **Derivate nicht per JOIN roh in `AlbumModel::getItems()` aufblasen**, wenn ihr mehrere Varianten pro Bild ladet. Sonst vervielfachst du Zeilen oder baust komplizierte Aggregationen in SQL, die später unübersichtlich werden. Besser ist:

1. Bilder des Albums in einer Query laden.[^1]
2. Alle benötigten Derivate für diese Bild-IDs in **einer zweiten Sammelquery** laden.[^1]
3. Im PHP die Derivate nach `image_id + variant_type` mappen.[^1]

Das vermeidet N+1 **und** hält das Ergebnisobjekt sauber. Ein SQL-JOIN ist nur dann elegant, wenn du exakt eine Variante brauchst; für `srcset`, WebP/AVIF, Poster usw. wird das schnell hässlich.[^1]

Zweite Korrektur: `ThumbnailService` sollte nicht direkt nur „Datei erzeugen und DB schreiben“, sondern besser in zwei Verantwortungen getrennt werden:

- `DerivativeGenerator` erzeugt die Datei.[^1]
- `DerivativeRepository` schreibt/aktualisiert den Datensatz.[^1]

Sonst wandert wieder zu viel Infrastruktur- und Zustandslogik in einen Service.[^1]

Dritte Korrektur: `syncalbum`-Jobs sollten idealerweise **nur Discovery triggern**, nicht Discovery plus beliebige Folgeaktionen implizit vermischen. Im jetzigen System ruft auch der Queue-Pfad bei `jobType = syncalbum` erneut `SyncService::sync()` auf; wenn ihr jetzt sowieso umbaut, solltet ihr das sauber in `discover` und `generate derivatives` trennen.[^1]

## Meine Freigabe

Meine Antwort ist daher:

- **Ja zu P1/P2 vor Block 4.**[^1]
- **Ja zur Derivat-Tabelle.**[^1]
- **Nein zu einem ungebremsten normalen HTTP-On-the-fly-Fallback als Standardpfad.**[^1]
- **Ja zu einem kontrollierten Recovery-Fallback**, wenn er in dieselbe Derivat-State-Maschine schreibt und race-safe ist.[^1]
- **Ja zur Modularisierung des Admin-Edits.**[^1]
- **Ja zur Queue-Erweiterung**, aber mit Dubletten- und Observability-Logik.[^1]


## Konkrete Empfehlung

Ich würde euren Umsetzungsplan so festziehen:

1. `AlbumsController::sync()` -> nur `addSyncAlbumJob()` mit Dedupe.[^1]
2. Neue Tabelle `#__wowgallery_derivatives` als Source of Truth für Vorschauen/Varianten.[^1]
3. `thumbgenerated` nur noch Legacy-Kompatibilität, keine neue Logik mehr darauf bauen.[^1]
4. Frontend rendert regulär **nur `ready`-Derivate**; fehlt eines, dann Placeholder oder definierter Recovery-Pfad.[^1]
5. `AlbumModel` lädt Bilder + Derivate in zwei Sammelqueries, nicht über chaotische Mehrfach-JOINs.[^1]
6. Zentraler Resolver/ViewModel für Admin und Site.[^1]
7. Queue-Schema erweitern, Payload semantisch sauber machen, Dubletten verhindern.[^1]

**Kurz gesagt:** Dein Plan ist gut, aber ich würde ihn nur mit einem **strikten pre-generated-first Derivatmodell** freigeben. Alles andere reaktiviert die alte Architekturschuld durch die Hintertür.[^1]

Meine klare Empfehlung als Entscheidungsantwort: **umsetzen, aber den HTTP-Fallback nicht als normalen Renderpfad behandeln — nur als kontrollierte Ausnahme.**[^1]

<div align="center">⁂</div>

[^1]: allcode_dump_block3.md

