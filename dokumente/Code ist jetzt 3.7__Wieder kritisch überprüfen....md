<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Code ist jetzt 3.7

Wieder kritisch überprüfen...

Stand 3.7 ist **klar besser** als 3.6 und beseitigt mehrere echte P1-Schwächen, aber er ist noch **nicht architektonisch beruhigt**. Die gute Nachricht: Der Sync-Einstieg für Einzelalben ist jetzt asynchron, ein echtes Derivat-Modell existiert, `MediaDerivativeResolver` ist eingeführt, und die Queue wurde beobachtbarer gemacht. Die schlechte Nachricht: Es gibt noch immer ein paar **harte Inkonsistenzen zwischen Alt- und Neumodell**, und genau diese Übergangszonen sind jetzt die gefährlichsten Stellen.[^1]

## Was jetzt wirklich besser ist

`AlbumsController::sync()` queued nun korrekt über `addSyncAlbumJob()` statt direkt `SyncService::sync()` im Request auszuführen. Damit ist der schlimmste hybride HTTP-Sync-Pfad für Einzelalben beseitigt und die Architektur konsistenter als in 3.6.[^1]

Auch das neue Queue-Schema ist ein echter Fortschritt. `payload`, `attemptcount`, `claimedat`, `startedat`, `finishedat`, `lasterrorat`, `retryafter` und `resultcode` machen die Queue deutlich beobachtbarer und operativ brauchbarer, während `addUniqueJob()` immerhin gegen einfache Dubletten bei `syncalbum` und `forcerebuild` absichert.[^1]

Das größte Plus in der Rendering-Schicht ist die Einführung von `wowgalleryderivatives`, `DerivativeRepository` und `MediaDerivativeResolver`. Damit ist erstmals ein sauberer Ansatz vorhanden, Derivate als eigene Datenquelle zu behandeln statt Preview-Logik nur über `thumbnailpath` und `thumbgenerated` zu tragen.[^1]

## Harte Restprobleme

Der größte verbliebene Architekturbruch ist: **Das Altsystem lebt weiter parallel zum Neusystem.** `wowgalleryimages` enthält weiterhin `thumbnailpath` und `thumbgenerated`, `SyncImagesCommand` setzt `thumbgenerated` noch aktiv, und die Derivat-Tabelle ist zwar da, aber die alte Semantik wurde nicht konsequent entwertet. Das ist kein kosmetisches Problem, sondern eine klassische Migrationsfalle: Zwei Wahrheiten gleichzeitig führen früher oder später zu widersprüchigem Renderverhalten.[^1]

Zweiter harter Punkt: Der Queue-/Sync-Pfad ist noch nicht vollständig sauber getrennt. `SyncImagesCommand::processJob()` behandelt `jobType = syncalbum` weiterhin, indem es wieder `SyncService::sync()` aufruft; das ist zwar jetzt CLI-basiert und nicht mehr HTTP-basiert, aber Discovery und Verarbeitung bleiben weiterhin gekoppelt statt streng phasengetrennt. Für die Betriebsstabilität ist das besser als vorher, aber noch nicht die saubere Zielarchitektur.[^1]

Dritter Punkt: Das Derivatmodell ist eingeführt, aber die **Source of Truth ist noch nicht hart genug definiert**. Solange `thumbgenerated`, `thumbnailpath` und `wowgalleryderivatives` nebeneinander leben und Codepfade teils auf dem einen, teils auf dem anderen basieren, bleibt das System migrationsfragil.[^1]

## Kritische Detailbefunde

`CoverPickerField` ist verbessert und verwendet nun den Resolver plus `MediaViewModel`, was genau die richtige Richtung ist. Gleichzeitig erzeugt der Field-Code weiterhin Infrastruktur direkt selbst, etwa `new DerivativeRepository($db)` und `new MediaDerivativeResolver($repo)` mit einem `fakeSettings`-Objekt; das ist funktional okay, aber architektonisch noch kein sauberer shared service.[^1]

`SyncQueueRepository::addUniqueJob()` verhindert Dubletten für bestimmte Jobtypen, aber `addJobsBatchExtended()` scheint weiterhin einfache Batch-Inserts ohne vergleichbar harte Idempotenz pro Datei-/Payload-Kombination zu machen. Das bedeutet: Bei Bildjobs könnt ihr noch immer Mehrfacheinträge erzeugen, wenn Discovery unter ungünstigen Bedingungen mehrfach läuft oder Race Conditions auftreten.[^1]

`getPendingJobs()` mit `FOR UPDATE SKIP LOCKED` plus Fallback ist gut gedacht, aber der Fallback auf select-then-update mit temporärer `workerid` ist naturgemäß weniger sicher. Auf älteren MySQL-Versionen bleibt also eine Restwahrscheinlichkeit für Doppelclaims oder unsaubere Parallelität bestehen, gerade auf Shared Hosting mit mehreren Cron-/CLI-Starts.[^1]

## Datenmodell

Das neue Datenmodell ist der richtige strategische Schritt, aber noch im **Übergangsmodus**. `wowgalleryderivatives` hat die richtigen Grundfelder wie `varianttype`, `format`, `filepath`, `status`, `sourcehash`, `generatedat` und `updatedat`; das ist deutlich näher an einem belastbaren Medienmodell.[^1]

Trotzdem ist das System noch nicht zu Ende migriert, weil `wowgalleryimages` weiterhin Thumbnail-bezogene Felder trägt und der Code diese alten Felder noch aktualisiert. Solange das so ist, müsst ihr mit subtilen Fehlern rechnen, etwa wenn ein Derivat `stale` ist, aber `thumbgenerated = 1` noch irgendwo „fertig“ signalisiert.[^1]

Positiv ist, dass `MediaDerivativeResolver::resolveForImages()` alle Derivate für geladene Bild-IDs gesammelt holt. Das ist genau der richtige Weg gegen N+1 im Frontend und deutlich besser als unkontrollierte JOIN-Konstruktionen.[^1]

## Frontend und Rendering

Im Site-Code ist die Richtung jetzt deutlich sauberer. `AlbumsModel`/`AlbumModel` laden Bilder und übergeben sie an den Resolver, wodurch das Frontend näher an einem echten ViewModel-Ansatz ist.[^1]

Aber auch hier bleibt der Übergang sichtbar: Der Resolver existiert, gleichzeitig tragen Models und Services noch alte Zustandsannahmen mit. Wenn irgendein Template, Legacy-Helper oder Fallback intern noch `thumbnailpath` oder `thumbgenerated` priorisiert, bekommt ihr inkonsistente Preview-Ausgabe je nach Codepfad.[^1]

Außerdem sehe ich noch keinen Beleg, dass die Policy „Frontend rendert nur `ready`-Derivate“ jetzt wirklich überall hart durchgesetzt wird. Das neue Modell ist da, aber entscheidend ist nicht die Tabelle allein, sondern ob jeder Renderpfad dieselbe Regel benutzt.[^1]

## Gesamturteil

Meine kritische Einordnung für 3.7:


| Bereich | Urteil |
| :-- | :-- |
| Einzelalbum-Sync asynchron | **deutlich verbessert / Go** [^1] |
| Queue-Observability | **verbessert / Go** [^1] |
| Derivat-Tabelle eingeführt | **strategisch richtig / Go** [^1] |
| Alte Thumbnail-Semantik entfernt | **noch nicht sauber / No-Go light** [^1] |
| Discovery vs. Verarbeitung getrennt | **noch nicht sauber / P1 offen** [^1] |
| Resolver/ViewModel-Zentralisierung | **deutlich besser, aber noch nicht vollständig** [^1] |

## Meine harte Kritik

3.7 ist **kein Fehlwurf**, im Gegenteil: Das ist der erste Stand, der architektonisch nach echter Stabilisierung aussieht. Aber genau jetzt dürft ihr nicht zu früh zufrieden sein, weil ihr in der gefährlichsten Phase seid — **Migrations-Hybridphase**.[^1]

Die größten Restrisiken vor Block 4 sind deshalb nicht mehr „fehlende Features“, sondern:

- doppelte Wahrheiten zwischen `thumbgenerated`/`thumbnailpath` und `wowgalleryderivatives`,[^1]
- noch nicht vollständig phasengetrennter Queue-/Sync-Flow,[^1]
- und unvollständige Idempotenz für Batch-Bildjobs.[^1]

**Meine Entscheidung:** 3.7 ist **Go mit letzten harten Aufräumarbeiten**, aber noch kein „alles sauber, Block 4 blind starten“.[^1]

Die drei wichtigsten letzten Fixes vor Block 4 wären:

1. `thumbgenerated` und `thumbnailpath` endgültig aus allen entscheidenden Render-/Statuspfaden herausnehmen.[^1]
2. `syncalbum` strikt als Discovery-Job behandeln, nicht als indirekten Vollverarbeitungsjob im Worker.[^1]
3. Batch-Bildjobs in der Queue idempotent machen, nicht nur Album-/Force-Jobs.[^1]

Wenn du willst, mache ich als Nächstes eine **harte Rest-Mängelliste für 3.7: „muss vor Block 4“, „kann in Block 4“, „später“**.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

