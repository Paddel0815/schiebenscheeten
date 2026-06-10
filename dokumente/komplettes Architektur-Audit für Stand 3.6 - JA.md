<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# komplettes Architektur-Audit für Stand 3.6 - JA

Ja — hier ist das **komplette Architektur-Audit für WowGallery Stand 3.6**. Mein Gesamturteil: Der Stand ist funktional deutlich reifer und operativ viel ernsthafter als die früheren Versionen, aber architektonisch ist das System noch **hybrid und unruhig**: gute Queue-/CLI-Ansätze sind vorhanden, doch zentrale Pfade laufen weiterhin synchron, Medienstatus ist semantisch zu dünn, und Rendering-/Admin-Logik ist zu stark verteilt.[^1]

## 1. Frontend

Das Frontend ist inzwischen klar leistungsfähiger, aber seine größte strukturelle Schwäche ist die **verteilte Medienlogik**. Thumbnail-URLs, Video-Fallbacks, Cover-Darstellung, `thumbnailpath`, Platzhalterverhalten und Lightbox-relevante Daten werden an mehreren Stellen zusammengesetzt, etwa im Cover Picker, in Frontend-Templates und implizit über die Medienzustände aus der Sync-Pipeline; dadurch drohen Inkonsistenzen, sobald ihr ein Detail am Medienmodell ändert.[^1]

Die kritischsten Ausfallkanten im Frontend sind:

- Ein Medium ohne gültiges Thumbnail landet je nach Pfad auf unterschiedlichem Fallback-Verhalten statt auf einer zentralen „Preview Policy“.[^1]
- Video und Bild werden im Datenmodell fast gleich behandelt, im UI aber unterschiedlich interpretiert; das erzeugt langfristig Sonderfälle bei Hover, Cover, Placeholder und Lightbox.[^1]
- Je mehr UX-Features in `wowgallery.js` landen, desto stärker wird die Datei zum Single Point of Failure für Justified Layout, Lazy Loading, Slider, Infinite Scroll und Lightbox-Verhalten.[^1]

Empfohlene Zielarchitektur:

- Einen zentralen **MediaViewModel/MediaRenderer** einführen, der für jedes Item exakt liefert: `isImage`, `isVideo`, `previewUrl`, `fullUrl`, `width`, `height`, `aspectRatio`, `hasPreview`, `canLightbox`, `captionHtml`.[^1]
- Keine Thumb-/Fallback-URL mehr direkt in Templates zusammensetzen; Templates sollen nur noch bereits aufbereitete Ausgabeobjekte rendern.[^1]
- `wowgallery.js` in Module trennen: Layout, Observer/Lazy, Interaction/Lightbox, Slider, Pagination. Sonst wird spätere Fehlersuche zu teuer.[^1]


## 2. Backend/Admin

Der Admin-Bereich ist funktional stark gewachsen und UX-seitig klar besser, aber seine größte Architekturschuld ist jetzt die **Überladung einzelner Edit-Screens**. Im Album-Edit laufen Formular, Queue-Status, Cover-Auswahl, Bildpflege, Sortierung, Bulk-Aktionen und Polling zusammen; das ist für Redakteure bequem, aber technisch hoch gekoppelt.[^1]

Die wichtigsten Risiken im Backend/Admin:

- Ein Fehler im Album-Edit-JS oder im Template kann gleich mehrere Admin-Funktionen lahmlegen, weil die Seite zu viel Verantwortung trägt.[^1]
- `CoverPickerField` lädt Bilder und baut Thumbnail-URLs selbst zusammen; damit lebt Fachlogik in einem FormField statt in einem dedizierten Admin-Medienservice.[^1]
- Sortierlogik ist auf mehrere Stellen verteilt, unter anderem in Admin-JS und Controller/Model-Pfaden; solche Doppelverantwortung endet oft in Race Conditions oder widersprüchlicher UI.[^1]

Empfohlene Zielarchitektur:

- Album-Edit in klar getrennte Admin-Widgets aufteilen: `AlbumFormPanel`, `SyncStatusPanel`, `CoverPanel`, `ImageManagerPanel`.[^1]
- Cover Picker und Bildliste über kleine JSON-Endpunkte mit serverseitig vorbereitetem ViewModel speisen, statt HTML plus Logik im Field selbst zu mischen.[^1]
- Alle Admin-Aktionen, die Medien manipulieren, auf gemeinsame Services routen; keine abweichenden Sonderpfade in FormFields, Models und Templates.[^1]


## 3. Queue/Sync

Hier liegt die wichtigste Verbesserung von 3.6, aber auch der gravierendste Widerspruch. Positiv: Es gibt jetzt echte Console-Commands für Discovery und Queue-Verarbeitung, `syncAll()` reiht Album-Jobs asynchron ein, `FOR UPDATE SKIP LOCKED` wird genutzt bzw. auf Fallback-Claiming zurückgegriffen, und Force-Rebuild arbeitet über Queue-Marker statt über sofortige Dateisystem-Operationen. Das ist ein klarer Schritt in Richtung belastbare Verarbeitung.[^1]

Der zentrale Architekturfehler bleibt jedoch: **Einzelalbum-Sync läuft weiterhin synchron über `AlbumsController::sync()` direkt in `SyncService::sync()`**. Damit existieren zwei Betriebsmodelle parallel: asynchron für Gesamtjobs, synchron für Einzeljobs. Solche hybriden Pfade führen zu unvorhersehbarem Verhalten, unterschiedlichen Fehlermustern und inkonsistenten Admin-Erwartungen.[^1]

Weitere Queue-/Sync-Risiken:

- `SyncImagesCommand::processJob()` macht bei `syncalbum` erneut einen direkten Discovery-Lauf über `SyncService::sync()`, statt Discovery und Verarbeitung als sauber getrennte Phasen zu behandeln.[^1]
- `forcerebuild` löscht Albumcache und queued anschließend Update-Jobs; funktional okay, aber ohne dedizierten Job-State für „rebuild in progress“ bleibt die Beobachtbarkeit begrenzt.[^1]
- `thumbgenerated` wird weiter als Schlüsselzustand verwendet, obwohl der reale Zustand komplexer ist: Bild vs. Video, Preview vorhanden vs. nur Original vorhanden, Fehler vs. pending vs. complete.[^1]

Empfohlene Zielarchitektur:

- `AlbumsController::sync()` ebenfalls nur noch Queue-/Discovery-Trigger machen, niemals direkte Verarbeitung.[^1]
- Sync in drei explizite Phasen teilen: `discover` -> `enqueue derivative jobs` -> `process derivatives`.[^1]
- Jobstatus erweitern um `claimed_at`, `started_at`, `finished_at`, `job_type`, `result_code`, `retry_after`, `payload`. So wird aus einer Warteschlange ein operativ steuerbares System.[^1]
- Medienzustände explizit modellieren: z. B. `sync_status`, `preview_status`, `preview_path`, `derivative_format`, `last_error`.[^1]


## 4. Datenmodell

Das Datenmodell ist besser als anfangs, aber noch zu sehr auf eine **einzige breite `wowgalleryimages`-Tabelle** zentriert. Diese Tabelle trägt Dateimetadaten, EXIF, Publishing, Sortierung, Thumbnail-Status und Medienart gleichzeitig; das funktioniert für kleine bis mittlere Installationen, wird aber mit Video, AVIF, Rebuilds und erweiterten Derivaten semantisch zu unscharf.[^1]

Kritische Modellschwächen:

- `thumbgenerated` ist als Bool zu grob; es bildet weder Fehlerzustände noch Mehrfachderivate noch Video-Preview-Sonderfälle sauber ab.[^1]
- `thumbnailpath` scheint optional und eher als Hilfswert zu leben, statt Teil einer systematisch modellierten Derivat-Tabelle zu sein.[^1]
- Queue-Daten enthalten `filename`, `jobtype`, `status`, `retrycount`, `workerid`, `priority`, `errormessage`; für robuste Recovery und Analyse fehlen aber strukturierte Payload- und Timestampschichten.[^1]

Empfohlene Zielarchitektur:

- `wowgalleryimages` auf Kernmetadaten reduzieren.[^1]
- Neue Tabelle `wowgallery_variants` oder `wowgallery_derivatives` einführen, z. B. mit `image_id`, `variant`, `format`, `path`, `width`, `height`, `status`, `generated_at`, `error_message`.[^1]
- Optional `wowgallery_media` oder ein klarer `media_type`-Ansatz für Bild/Video trennen, damit Frontend und Sync nicht überall mit MIME-Heuristiken arbeiten müssen.[^1]
- Für Queue eine robustere Payload-Struktur einführen, mindestens JSON-`payload` statt Bedeutungsüberladung von `filename = syncalbum` oder `filename = forcerebuild`.[^1]


## 5. Wartbarkeit

Wartbarkeit ist aktuell der Bereich mit der höchsten versteckten Langzeitgefahr. Positiv sind DTOs, Repository-Ansätze, Console Commands und der `ImageDeletionService`; das zeigt klaren Architekturwillen. Gleichzeitig ist die Umsetzung noch inkonsequent: Einige Teile arbeiten sauber serviceorientiert, andere weiterhin controller- oder template-lastig.[^1]

Die wichtigsten Wartbarkeitsprobleme:

- Zu viele Klassen instanziieren Abhängigkeiten selbst oder ziehen sie über den Container zur Laufzeit, statt strikt injiziert zu werden.[^1]
- Business-Regeln liegen teils in Repositories, teils in Services, teils in Feldern und Templates; dadurch wird die wahre Verantwortungsgrenze unscharf.[^1]
- Die UX-Verbesserungen haben die Template-Komplexität erhöht; ohne weitere Modularisierung wird jede neue Funktion exponentiell teurer.[^1]

Empfohlene Zielarchitektur:

- Strikte Trennung in `Application Services`, `Repositories`, `ViewModels`, `Render Helpers`.[^1]
- Keine Pfad-, Thumbnail- oder Preview-Logik mehr in FormFields und Templates.[^1]
- Console/Queue/HTTP sollen dieselben Services nutzen, aber nur unterschiedliche Entry Points sein.[^1]
- Ein kleiner Satz verbindlicher Invarianten sollte dokumentiert werden, etwa: „HTTP triggert nur Jobs“, „Templates rendern keine Medienpfade“, „Boolean-Status niemals für mehrstufige Medienzustände“.[^1]


## Priorität

Die härteste Priorisierung für Stand 3.6 wäre:


| Priorität | Punkt | Urteil |
| :-- | :-- | :-- |
| P1 | `AlbumsController::sync()` noch synchron | **muss weg** [^1] |
| P1 | Medienstatus nur über `thumbgenerated`/`thumbnailpath` | **architektonisch zu schwach** [^1] |
| P1 | Verteilte Medienlogik in Templates/Fields/JS | **zentralisieren** [^1] |
| P2 | Admin-Edit als überladener All-in-One-Screen | **modularisieren** [^1] |
| P2 | Queue-Payload und Jobbeobachtbarkeit zu dünn | **ausbauen** [^1] |
| P3 | DTO/Repository/Service-Linie noch inkonsequent | **bereinigen** [^1] |

Gesamturteil: **Stand 3.6 ist Go-fähig für Weiterentwicklung, aber nicht architektonisch abgeschlossen.** Die größten Risiken sind jetzt weniger „offene Bugs“ als semantische Unschärfen und Kopplung zwischen Queue, Medienmodell, Templates und Admin-UX.[^1]

Der nächste sinnvolle Schritt wäre ein **Zielbild 4.0**, das drei Dinge erzwingt: nur noch asynchrone Sync-Entry-Points, explizites Medien-/Derivatmodell und ein zentraler MediaRenderer für Frontend und Admin.[^1]

Soll ich daraus jetzt direkt eine **harte Maßnahmenliste P1/P2/P3 mit konkreten Dateinamen und Refactoring-Zielen** machen?

<div align="center">⁂</div>

[^1]: allcode_dump_block3.md

