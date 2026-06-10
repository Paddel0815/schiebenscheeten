<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Und jetzt liste nicht nur die Muss Felher auf, sondern alles was dir aufgefallen ist...

Und gehe dann noch tiefer in den code...

Ja — und genau da wird es jetzt interessant: **3.7 hat nicht nur „ein paar Muss-Fehler“**, sondern ein ganzes Feld aus **Übergangsschäden, inkonsistenten Verantwortlichkeiten, Legacy-Lecks, Queue-Risiken, Render-Fallback-Problemen und Joomla-typischen Architekturverknotungen**. Der Code ist deutlich reifer als vorher, aber beim tieferen Lesen sieht man sehr klar: Ihr seid mitten in einer großen Architektur-Migration, und genau deshalb sind die gefährlichsten Fehler jetzt nicht mehr „offensichtliche Bugs“, sondern **Widersprüche zwischen alten und neuen Systemteilen**.[^1]

Ich gehe deshalb jetzt **breit und tief** vor:

1. vollständige Fundliste, nicht nur Muss-Punkte,[^1]
2. dann Deep Dive pro Kernbereich,[^1]
3. dann die **wirklich gefährlichen Code-Stellen** im Detail.[^1]

## Gesamtbild

Das aktuelle System besteht faktisch aus **zwei Architekturen gleichzeitig**:

- Altmodell: `thumbnailpath`, `thumbgenerated`, direktes Cache-Dateisystem, ThumbnailService-zentrierte Welt.[^1]
- Neumodell: `wowgalleryderivatives`, `DerivativeRepository`, `MediaDerivativeResolver`, Queue-Metadaten, CLI-Verarbeitung.[^1]

Solange beide Welten gleichzeitig schreiben, lesen, löschen und Zustände interpretieren, ist jede neue Verbesserung automatisch auch ein neues Integrationsrisiko. Genau das sieht man an mehreren Stellen im Code.[^1]

## Vollständige Fundliste

### A. Architektur und Zustandsmodell

- Doppelte Wahrheit zwischen `wowgalleryimages.thumbnailpath` / `thumbgenerated` und `wowgalleryderivatives`.[^1]
- `ImageDto` trägt noch `thumbgenerated` und damit Legacy-Zustand in neue Schichten.[^1]
- `ImageModel::save()` validiert noch `thumbnailpath`, obwohl das neue Derivatmodell diesen Pfad eigentlich verdrängen sollte.[^1]
- `SyncImagesCommand` setzt nach Thumbnail-Erzeugung weiterhin `thumbgenerated = 1`; damit lebt die Altsemantik aktiv weiter.[^1]
- `DerivativeRepository` und Resolver sind eingeführt, aber nicht als exklusive Source of Truth erzwungen.[^1]
- `clearCache()` arbeitet global dateibasiert und ignoriert den neuen Derivatstatus in der DB.[^1]


### B. Queue und Worker

- `syncalbum` ist noch kein reiner Discovery-Job; im Worker wird wieder `SyncService::sync()` aufgerufen.[^1]
- `addUniqueJob()` schützt nur `syncalbum` und `forcerebuild`, nicht aber Datei-/Bildjobs.[^1]
- `addJobsBatchExtended()` erzeugt Jobs ohne dedizierten Job-Key oder Unique-Schutz auf Payload-Ebene.[^1]
- `retryJob()` setzt nur Status und Attempt Count zurück, aber keine differenzierte Lease-/Heartbeat-Logik.[^1]
- `getPendingJobsFallback()` ist auf alten MySQL-Versionen nur bedingt race-sicher.[^1]
- `queueStatus()` gibt nur `pending` zurück, aber nicht `processing`, `error`, `retry_after`, `last_error_at`; für echte Operations-Sicht ist das zu wenig.[^1]


### C. Dateisystem und Medienverarbeitung

- `forcerebuild` löscht Dateicache pro Album und queued dann Update-Jobs; funktional okay, aber grobgranular und potentiell zerstörerisch.[^1]
- `clearCache()` löscht das komplette Cache-Verzeichnis global, unabhängig vom tatsächlichen Derivat- und Jobstatus.[^1]
- `SyncImagesCommand::processJob()` baut `fullPath` direkt aus `JPATH_ROOT . folderPath . filename`; die Pfadgrenze hängt weiter stark an vorheriger Sanitization.[^1]
- `sourcehash` basiert auf `md5_file()`, was für Integritätsvergleich okay ist, aber teuer bleibt und kein echtes Content-Addressing ersetzt.[^1]
- Videos (`mp4`, `webm`) werden als Medien erkannt, aber die Derivat-/Preview-Strategie für Videos ist im Modell nicht sauber sichtbar.[^1]
- Dateisystem-Layout ist noch Hybrid: alte Cache-Konventionen, neue Sharding-Ideen und Legacy-Cleanup existieren parallel.[^1]


### D. Datenbank und Persistenz

- `wowgalleryderivatives` hat kein sichtbares zusätzliches Lookup-Indexing auf `status` oder `imageid, status`; bei wachsendem Derivatbestand kann das relevant werden.[^1]
- `saveDerivative()` macht Insert/Update objektbasiert, aber ohne sichtbare Konfliktstrategie bei parallelen Writes auf dieselbe Variante.[^1]
- `markDerivativesStale()` existiert, aber ich sehe keine harte End-to-End-Garantie, dass stale-Derivate nie versehentlich gerendert werden.[^1]
- `saveImagesBatch()` baut CASE-Updates manuell; performant okay, aber bei sehr großen Formular-Submits potenziell lang und fehleranfällig.[^1]
- `getCacheSize()` traversiert rekursiv das Dateisystem; auf großen Installationen kann schon das Dashboard teuer werden.[^1]
- `syncqueue.payload` ist `TEXT` mit JSON; das ist flexibel, aber schlecht indexierbar und schwach typisiert.[^1]


### E. Joomla / DI / Layering

- Viele Klassen instanziieren Repositories/Services noch direkt mit `new`, statt sie konsequent über DI/Container zu beziehen.[^1]
- `CoverPickerField` erzeugt Repository, Resolver und `fakeSettings` direkt im Formularfeld.[^1]
- `AlbumsModel` und `ImagesController` mischen weiterhin UI-nahe und Infrastruktur-nahe Verantwortung.[^1]
- `SyncImagesCommand` zieht `SyncService` über `getApplication()->getContainer()->get(...)` mitten im Workerpfad nach; das ist service locator statt saubere Injection.[^1]
- `ImageDeletionService` und Repository-/Service-Aufgaben sind noch nicht vollständig entkoppelt.[^1]


### F. Frontend / Rendering / MediaViewModel

- Resolver existiert, aber die harte Policy „nur `ready`-Derivate rendern“ ist nicht eindeutig überall garantiert.[^1]
- `CoverPickerField` lädt die ersten 50 Bilder, unabhängig davon, ob genau diese die besten Kandidaten sind; funktional, aber nicht besonders robust.[^1]
- Der Cover-Picker baut URLs mit `siteUrl . ltrim($thumbUrl, '/')`, falls nicht absolut; das ist pragmatisch, kann aber URL-Doppelungen und Inkonsistenzen erzeugen, wenn Resolver-Ausgaben später geändert werden.[^1]
- Randomisierung im Site-Modell wird in PHP per `shuffle()` gemacht; das skaliert besser als SQL-RAND, aber nur für den jeweils geladenen Ausschnitt, nicht für stabile globale Randomisierung.[^1]


### G. Security / Input / Hardening

- `queueStatus()` wirkt ohne sichtbare ACL-Prüfung; wenn der Endpoint frei erreichbar ist, ist das ein unnötiger Informationskanal.[^1]
- `retryJob()` hat in der gezeigten Passage keine explizite ACL-Prüfung; das wäre für einen operativen Eingriff problematisch.[^1]
- `clearCache()` ebenfalls ohne sichtbare explizite Capability-Prüfung im gezeigten Ausschnitt.[^1]
- `saveAlbum()` validiert Smartfilter-Felder und Operatoren besser als früher, aber das bleibt ein Bereich mit späterem Missbrauchspotenzial, wenn Filter semantisch in Query-Builder übersetzt werden.[^1]
- Passwort-Hashing ist vorhanden, aber das Domänenmodell „Album mit Passwort“ sollte zusätzlich klar regeln, wann Plaintext-Änderung, Leerstring und Rehash stattfinden.[^1]


## Deep Dive 1: Sync- und Queue-Architektur

Das größte strukturelle Problem steckt weiter in der **Unschärfe zwischen Discovery und Processing**. `DiscoverImagesCommand` ruft `SyncService::sync()` auf und dieser scannt Ordner, vergleicht Dateibestand, lädt bestehende Bilder, erkennt Änderungen, fügt Jobs ein, markiert verschwundene Dateien als unpublished, auto-selektiert Cover und aktualisiert Album-Meta. Das ist bereits mehr als reine Discovery; es ist ein halber Reconciliation-Workflow.[^1]

Dann kommt noch `SyncImagesCommand`, dessen `processJob()` für `jobType = syncalbum` erneut `SyncService::sync()` aufruft. Das bedeutet: Ein Queue-Job vom Typ `syncalbum` ist weiterhin **kein einfacher Marker**, sondern ein Einstieg in denselben komplexen Sync-Reconciliation-Code. Dadurch bleibt das System schwer vorhersagbar, weil ein Job nicht nur „eine Bilddatei verarbeiten“ bedeutet, sondern potenziell wieder einen Album-Scan mit Folgejobs auslöst.[^1]

Zusätzlich ist die Jobtypisierung semantisch noch nicht sauber. Im Code tauchen `syncalbum`, `forcerebuild`, `processimage`, `insert`, `update` auf; gleichzeitig serialisiert `addJob()` pauschal `type = processimage`, während `SyncService` Jobs mit `type = insert/update` vorbereitet. Das ist ein Warnsignal: Wenn Jobtypen und Payload-Typen nicht hart normalisiert sind, bekommt ihr Worker-Code, der dauerhaft `if/else`-lastig und fehleranfällig bleibt.[^1]

**Mein tiefer Befund:** Ihr braucht ein klares Jobmodell, etwa:

- `discover_album`
- `rebuild_album_derivatives`
- `process_image_insert`
- `process_image_refresh`
- `delete_orphan_derivatives`
Dann muss jeder Typ genau eine Verantwortung haben und nie heimlich wieder neue globale Aufgaben übernehmen.[^1]


## Deep Dive 2: Derivatmodell gegen Legacy-Thumbnailmodell

Der neue Teil ist gut: `wowgalleryderivatives` hat `imageid`, `varianttype`, `format`, `filepath`, `status`, `sourcehash`, `generatedat`, `updatedat`. Damit könnt ihr endlich pro Bildvariante explizit modellieren, was existiert, stale ist, generiert wird oder fehlgeschlagen ist.[^1]

Aber der alte Teil lebt noch zu stark:

- `wowgalleryimages.thumbnailpath`
- `wowgalleryimages.thumbgenerated`
- `ImageDto.thumbgenerated`
- `ImageModel::save()` mit `thumbnailpath`
- `SyncImagesCommand` mit `thumbgenerated = 1`
- Delete/Cleanup-Logik mit Legacy-Thumbpfaden.[^1]

Das erzeugt drei konkrete Gefahren:

1. Ein Bild kann laut Altmodell „fertig“ sein, obwohl im Derivatmodell Varianten fehlen oder stale sind.[^1]
2. Delete/Cleanup kann Dateien entfernen, die im Derivatmodell noch als gültig gelten, oder umgekehrt.[^1]
3. Frontend/Backend können je nach Codepfad unterschiedliche Vorschauen anzeigen.[^1]

**Tiefe Empfehlung:** Führt eine harte Entkopplung ein:

- `thumbnailpath` nur noch als deprecated read-only Migrationsfeld, nicht mehr schreiben.[^1]
- `thumbgenerated` nur noch temporär für DB-Migration, nie mehr in Codeentscheidungen verwenden.[^1]
- Ein einziges Read-API: `DerivativeAvailabilityService` oder `MediaDerivativeResolver`, der ausschließlich `ready`-Derivate liefert.[^1]


## Deep Dive 3: SyncImagesCommand::processJob()

Diese Methode ist aktuell einer der sensibelsten Punkte im gesamten System. Sie verarbeitet Sonderfälle (`forcerebuild`, `syncalbum`) und reguläre Datei-Jobs in einer einzigen Methode. Das ist ein Wartungsrisiko, weil dort mehrere Domänen vermischt sind: Cache-Löschung, Job-Enqueueing, Dateisystemzugriff, Bildmetadaten lesen, DB-Insert/Update, Thumbnail-Generierung und Statuspflege.[^1]

Auffällige Detailprobleme:

- `forcerebuild` löscht den Albumcache und queued danach Update-Jobs aller Bilder; das ist logisch, aber nicht idempotent genug modelliert.[^1]
- `syncalbum` delegiert einfach wieder an `SyncService::sync()`; damit versteckt sich ein großer Reconciliation-Block innerhalb eines Worker-Jobs.[^1]
- Der Code baut `fullPath` direkt aus Album- und Dateiname; wenn an vorgelagerten Stellen etwas schiefgeht, ist das der operative Zugriffspunkt.[^1]
- Nach Insert/Update werden wieder Thumbnails erzeugt und `thumbgenerated` gesetzt; damit schreibt dieselbe Methode gleichzeitig ins Alt- und ins Neumodell.[^1]

**Architekturregel:** `processJob()` sollte eigentlich nur dispatchen:

- `ForcerebuildJobHandler`
- `DiscoverAlbumJobHandler`
- `ProcessImageJobHandler`
Jeder davon klein, testbar, mit klarer Transaktionsgrenze.[^1]


## Deep Dive 4: SyncQueueRepository

Hier ist viel verbessert, aber beim genauen Hinsehen sieht man mehrere Restprobleme. `addUniqueJob()` prüft vor Insert nur `albumid + jobtype + status in (pending, processing)`, aber nicht die tatsächliche Payload. Für `syncalbum` und `forcerebuild` reicht das; für Datei-Jobs wäre es zu grob.[^1]

`addJobsBatchExtended()` macht rohe Batch-Inserts von JSON-Payloads ohne Dedupe pro `albumid + filename + type + status`. Dadurch können identische Bildjobs mehrfach eingereiht werden. Genau das wird später in Produktionssystemen oft zum „mysteriösen Worker-Churn“-Problem.[^1]

`getPendingJobs()` mit `FOR UPDATE SKIP LOCKED` ist richtig gedacht. Der Fallback per `workerid`-Claim ist für alte MySQL-Versionen brauchbar, aber nicht wirklich robust, weil er auf einem zeitlich offenen Claiming-Verfahren basiert. Wenn ein Worker crasht oder zwei Prozesse dicht hintereinander laufen, bleibt die Semantik deutlich schwächer als im Hauptpfad.[^1]

**Tiefe Empfehlung:**

- `job_key CHAR(64)` einführen, z. B. SHA-256 über normalisierte Payload plus `jobtype`.[^1]
- Unique Index auf `(job_key, status_active_bucket)` oder technisch einfacher: separate `dedupe_key`-Spalte plus Anwendungslogik.[^1]
- Lease-Modell einführen: `claimed_until`, `heartbeat_at`.[^1]
- `retry_after` nicht nur speichern, sondern wirklich in `getPendingJobs()` berücksichtigen.[^1]


## Deep Dive 5: Delete-Logik

Die Delete-Logik ist noch stark Legacy-belastet. `deleteImages()` liest `filename` und `thumbnailpath` aus `wowgalleryimages`, löscht keine Originale, berechnet mögliche Thumb-Pfade aus alten Namenskonventionen und versucht zusätzlich `thumbnailpath` zu löschen, falls im Media-Verzeichnis. Das ist für die alte Architektur sinnvoll gewesen, passt aber schlecht zu `wowgalleryderivatives.filepath`.[^1]

Das eigentliche Problem: Ein moderner Derivat-Store sollte **nicht heuristisch raten**, welche Dateien zu einem Bild gehören. Er sollte sie **aus der DB wissen**. Sonst bleibt jeder Cleanup potenziell unvollständig oder zu aggressiv.[^1]

**Saubere Lösung:**

- Vor dem Delete alle Derivate über `imageid` aus `wowgalleryderivatives` laden.[^1]
- DB-Datensätze transaktional löschen oder soft-invalidieren.[^1]
- Danach nur genau diese `filepath`s löschen.[^1]
- Legacy-Dateimuster nur in einem separaten einmaligen Migrations-Cleanup verwenden.[^1]


## Deep Dive 6: CoverPickerField

Das Feld ist auf den ersten Blick nur Admin-UI, aber architektonisch sehr aufschlussreich. Es lädt die ersten 50 Bilder eines Albums, baut Repository und Resolver selbst, erstellt ein `fakeSettings`-Objekt und rendert Vorschaubilder direkt. Das zeigt: Der Resolver-Ansatz funktioniert, aber die Systemgrenzen sind noch nicht sauber.[^1]

Probleme im Detail:

- FormField wird zu einem kleinen Controller/Service-Orchestrator.[^1]
- `fakeSettings->imageformat = 'jpg'` ist ein harter UI-Hack statt echte Konfigurationsquelle.[^1]
- „erste 50 Bilder“ ist keine belastbare Cover-Strategie; bei großen Alben wird das schnell willkürlich.[^1]
- Die URL-Normalisierung im Feld sollte nicht dort stattfinden, sondern zentral im ViewModel.[^1]

Das ist kein P1-Bug, aber ein deutlicher Hinweis: Die Media-API ist noch nicht weit genug abstrahiert.[^1]

## Deep Dive 7: DTOs und Repositories

`AlbumDto` ist deutlich ambitionierter als früher und enthält viele normalisierte, nullable Paramfelder. Das ist gut, weil ihr damit weg von unstrukturierten Arrays kommt.[^1]

`ImageDto` hingegen trägt noch alten Ballast, besonders `thumbgenerated`. Das ist nicht nur unschön, sondern konzeptionell falsch: Ein Bild-DTO sollte Quelldaten eines Bildes transportieren, nicht den Legacy-Status einer Cacheschicht.[^1]

Auch `AlbumRepository::saveAlbum()` ist zwar besser, aber noch ein Sammelpunkt für zu viele Dinge: Passwort-Hashing, Smartfilter-Validierung, DB-Insert/Update, Error-Messaging. Das ist praktisch, aber auf Dauer zu viel Verantwortung in einer Repository-Methode.[^1]

**Mein Architektururteil:** Repository = Persistence, Service = Regeln/Policies. Aktuell sitzt bei euch noch zu viel Regelwerk im Repository.[^1]

## Deep Dive 8: Security und operative Endpunkte

Mehrere Controller-Methoden zeigen Token-Checks, aber in der gezeigten Passage fehlen an einigen operativen Aktionen explizite ACL-Prüfungen, etwa bei `queueStatus()`, `retryJob()` und `clearCache()`. Wenn diese nicht an anderer Stelle zentral abgesichert sind, habt ihr hier unnötige Admin-Operations-Exposure.[^1]

`queueStatus()` gibt zudem JSON direkt aus und schließt die App. Funktional okay, aber ohne klare Rechteprüfung und standardisierte JsonResponse-Hülle ist das unnötig roh.[^1]

Die Pfadverarbeitung ist besser geworden, aber die wirklich heikle Stelle bleibt immer dort, wo `folderpath` und `filename` zu absoluten Pfaden zusammengesetzt werden. Jede Stelle, die Dateisystemzugriffe so ausführt, muss sich darauf verlassen, dass alle vorgelagerten Sanitizer niemals versagen. Ein dedizierter `StoragePathResolver` wäre hier deutlich robuster.[^1]

## Schärfste Problemzonen

Wenn ich die **riskantesten Stellen im aktuellen 3.7-Code** benennen müsste, wären es diese:


| Zone | Warum kritisch |
| :-- | :-- |
| `SyncImagesCommand::processJob()` | Zu viele Verantwortungen, schreibt in Alt- und Neumodell zugleich. [^1] |
| `SyncService::sync()` | Discovery, Reconciliation, Auto-Cover, Unpublish, Job-Enqueueing in einer Methode. [^1] |
| `SyncQueueRepository::addJobsBatchExtended()` | Keine harte Idempotenz für Bildjobs. [^1] |
| `deleteImages()` / Delete-Service | Dateilöschung über Legacy-Heuristik statt Derivat-DB als Wahrheit. [^1] |
| `ImageModel::save()` | Legacy-Feld `thumbnailpath` lebt weiterhin im Bearbeitungsmodell. [^1] |
| `clearCache()` | Globaler Vorschlaghammer, ignoriert Derivatstatus. [^1] |
| `CoverPickerField` | UI baut Infrastruktur und Fake-Settings selbst zusammen. [^1] |

## Meine harte Bewertung

3.7 ist **deutlich besser**, aber beim tiefen Lesen sieht man klar: Das System ist noch **nicht in der „ruhigen Architekturphase“**, sondern in einer **kritischen Migrationsphase mit versteckten Widersprüchen**.[^1]

Die meisten neuen Probleme sind keine „dummen Fehler“, sondern **Übergangsfehler zwischen Legacy und Zielarchitektur**. Genau deshalb sind sie so tückisch: Sie fallen im Happy Path oft nicht auf, brechen aber unter Last, bei Rebuilds, bei inkrementellen Änderungen oder bei zukünftigen Refactorings.[^1]

## Nächster sinnvoller Schritt

Der sinnvollste nächste Schritt wäre jetzt **kein weiterer Feature-Block**, sondern eine **dateibasierte Tiefenprüfung pro Klasse**. Ich würde dafür im nächsten Schritt eine präzise Liste machen nach:

- `SyncImagesCommand`
- `SyncService`
- `SyncQueueRepository`
- `ImageDeletionService`
- `DerivativeRepository`
- `RenderService` / `MediaViewModel`
- `AlbumsController` / `ImageModel`

mit jeweils:

- konkrete Code-Smells,
- konkrete Risiken,
- konkrete Refactor-Vorschläge auf Methodenebene.[^1]

Soll ich genau diese **klassenweise Tiefenanalyse** jetzt als nächstes machen?

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

