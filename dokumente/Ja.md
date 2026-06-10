<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Ja

Ja — hier ist die **harte Rest-Mängelliste für 3.7**, aufgeteilt in **muss vor Block 4**, **kann in Block 4**, **später**. Mein Maßstab ist nicht „funktioniert aktuell“, sondern „ist als wachsende Architektur stabil und eindeutig“.[^1]

## Muss vor Block 4

Das größte Muss ist die **Beseitigung der doppelten Wahrheit**. `wowgalleryimages` enthält weiter `thumbnailpath` und `thumbgenerated`, `ImageDto` trägt `thumbgenerated`, `ImageModel::save()` behandelt `thumbnailpath`, und `SyncImagesCommand` setzt `thumbgenerated = 1`, obwohl parallel `wowgalleryderivatives` mit `status`, `filepath`, `sourcehash` und `generatedat` eingeführt wurde. Diese Koexistenz erzeugt zwangsläufig widersprüchliche Zustände und muss vor dem nächsten Architekturblock entschieden werden: Entweder sind Derivate die einzige Wahrheit, oder ihr baut weiter auf Altlasten.[^1]

Ebenso kritisch ist, dass `syncalbum` noch kein reiner Discovery-Job ist. `DiscoverImagesCommand` ruft `SyncService::sync()` auf, und `SyncImagesCommand::processJob()` ruft bei `jobType = syncalbum` erneut `SyncService::sync()` auf; damit bleibt Discovery mit Queue-Erzeugung vermischt statt strikt als Phase 1 vor der eigentlichen Medienverarbeitung zu laufen. Vor Block 4 sollte `syncalbum` nur Dateisystem gegen DB abgleichen und dedizierte Bildjobs erzeugen, aber niemals selbst wieder der operative Work-Executor sein.[^1]

Drittes Muss: **Idempotenz für Bildjobs**. `addUniqueJob()` schützt nur `syncalbum` und `forcerebuild`, während `addJobsBatchExtended()` Batch-Jobs ohne harte Dubletten-Sperre einfügt. Bei wiederholter Discovery oder parallelen Läufen könnt ihr damit mehrere `processimage`-/`insert`-/`update`-Jobs für dieselbe Datei erzeugen; das ist vor Block 4 zu schließen, idealerweise über einen eindeutigen Job-Key oder einen Unique-Index auf einer normalisierten Payload-Signatur.[^1]

Viertes Muss: **alle Renderpfade müssen ausschließlich `ready`-Derivate verwenden**. Zwar existieren `MediaDerivativeResolver` und `MediaViewModel`, aber solange Legacy-Felder noch im Modell sind, ist nicht garantiert, dass jeder Codepfad dieselbe Policy nutzt. Vor Block 4 muss gelten: Listenansicht, Cover-Picker, Plugin, Modul und Component lesen nur Derivate mit eindeutigem Statusmodell; kein implizites Vertrauen mehr auf `thumbgenerated`.[^1]

Fünftes Muss: `clearCache()` ist noch zu grob. Der Controller leert weiterhin pauschal `media/com_wowgallery/cache`, während das neue Derivatmodell datei- und statusbasiert arbeitet. Das ist ein operativer Vorschlaghammer, der DB-Realität und Dateisystem-Realität wieder auseinanderziehen kann.[^1]

## Kann in Block 4

`CoverPickerField` ist funktional verbessert, aber architektonisch noch roh. Das Field baut `DerivativeRepository`, `MediaDerivativeResolver` und ein `fakeSettings`-Objekt direkt selbst und lädt „die ersten 50 Bilder“ synchron aus der DB; das ist okay für jetzt, sollte aber in Block 4 in einen echten Admin-ViewModel-/Service-Pfad migriert werden.[^1]

Die Queue selbst ist besser beobachtbar, aber noch nicht komplett ausgereift. `getPendingJobs()` arbeitet mit `FOR UPDATE SKIP LOCKED`, der Fallback nutzt aber ein weniger sicheres `workerid`-Claiming auf älteren MySQL-Versionen. Das ist kein Sofort-Blocker, sollte aber in Block 4 mit Claim-Token, Lease-Timeout und Heartbeat robuster werden.[^1]

Auch das Delete-Verhalten ist noch halb alt, halb neu. `ImageDeletionService` löscht weiterhin auf Basis von `thumbnailpath` plus heuristisch aufgebauten Legacy-Thumb-Pfaden, obwohl ihr mit `wowgalleryderivatives.filepath` jetzt eigentlich eine explizite Derivatquelle habt. In Block 4 sollte Löschen primär aus der Derivat-Tabelle gespeist werden und nur sekundär einen Legacy-Cleanup fahren.[^1]

Ebenfalls Block-4-Material: die DTO-Migration ist angefangen, aber nicht abgeschlossen. `AlbumDto` und `ImageDto` sind ein guter Schritt, doch solange `ImageDto` noch alte Thumbnail-Semantik mitträgt, transportiert ihr die Altarchitektur in die neue Schicht weiter.[^1]

## Später

`WowfolderlistField` ist bereits defensiver und begrenzt die Rekursionstiefe auf 3. Das ist für Shared Hosting pragmatisch und kein akuter P1-Punkt mehr, auch wenn ein späterer Wechsel auf einen gecachten Folder-Index eleganter wäre.[^1]

`DashboardModel::getCacheSize()` summiert weiterhin rekursiv Dateigrößen im Cache-Verzeichnis. Das kann bei sehr großen Installationen teuer werden, ist aber eher ein operatives Komfortproblem als ein architektonischer Showstopper.[^1]

`SyncService::scanFolder()` läuft weiter nicht rekursiv, was aktuell sogar eher stabilitätsfördernd als problematisch ist. Ein späteres rekursives Discovery-Modell wäre nur sinnvoll, wenn ihr dafür ein sauberes Root-Boundary-, Depth- und Performance-Konzept mitliefert.[^1]

`ImagesModel` und einige Repository-Queries sind noch eher klassisch-Joomla-schlicht und nicht maximal domain-getrieben. Das ist aufräumbar, aber nach den harten Wahrheits-, Queue- und Derivat-Themen klar nachrangig.[^1]

## Priorisierung

Hier ist die harte Reihenfolge, in der ich 3.7 absichern würde:

1. **Alt-Thumbnail-Modell stilllegen**: `thumbnailpath`/`thumbgenerated` aus Write- und Renderpfaden entfernen.[^1]
2. **`syncalbum` auf Discovery-only reduzieren**: keine verdeckte Vollverarbeitung mehr in `processJob()`.[^1]
3. **Idempotenz für Bildjobs einbauen**: kein mehrfaches Enqueue derselben Datei.[^1]
4. **Render-Policy zentralisieren**: nur `ready`-Derivate, überall.[^1]
5. **Delete/ClearCache auf Derivat-Tabelle umstellen** statt Legacy-Heuristiken.[^1]

## Entscheidung

Mein Urteil für 3.7 lautet deshalb: **Block 4 nur starten, wenn die fünf Muss-Punkte vorher sauber geschlossen werden**. Alles andere wäre riskant, weil ihr sonst auf einem hybriden Fundament weiterbaut und spätere Fehler dann nicht mehr lokal, sondern systemisch werden.[^1]

Wenn du willst, formuliere ich dir daraus jetzt direkt eine **präzise Block-4-Sperrliste mit konkreten Codeänderungen pro Datei**.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

