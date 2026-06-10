<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Block 6: Joomla Module (Frontend-Integration)

Dieses Dokument beschreibt die Umsetzung der Module für WowGallery. Da die Kern-Komponente (com_wowgallery) mit Block 5 nun vollständig gehärtet und funktional ist, müssen wir sicherstellen, dass die Frontend-Module diesen Funktionsumfang (Passwörter, AVIF, Breakpoints, Ajax) optimal abbilden.
User Review Required
IMPORTANT
Architektur-Entscheidung: 1 oder 2 Module? Sollen wir ein komplett neues Modul mod_wowgallery_albums für die Alben-Übersicht (mit Ajax-Drill-Down) erstellen, oder möchtest du, dass wir das bestehende mod_wowgallery um einen Modus-Schalter ("Zeige Bilder" vs. "Zeige Alben-Übersicht") erweitern? Empfehlung: Zwei getrennte Module (mod_wowgallery und mod_wowgallery_albums). Das hält die XML-Konfigurationen und die Code-Basis sauber, da ein Alben-Modul andere Parameter braucht (z.B. "Welche Alben-Ebene?") als ein Bilder-Modul.
Proposed Changes

1. Update bestehendes Modul (mod_wowgallery)
Dieses Modul zeigt weiterhin direkt die Bilder eines bestimmten Albums an.
[MODIFY] mod_wowgallery/mod_wowgallery.xml
Ergänzung der neuen Parameter für Responsive Columns (columns_tablet, columns_mobile).
Ergänzung der neuen Parameter für Bildqualität (quality_jpg, quality_webp, quality_avif).
(Die Wasserzeichen-Detailparameter können wir weglassen, wenn wir sagen, dass das Modul immer die Settings des Albums erbt).
[MODIFY] mod_wowgallery/src/Dispatcher/Dispatcher.php
Passwort-Schutz: Aktuell lädt das Modul die Bilder und rendert sie direkt über den RenderService. Wenn das ausgewählte Album ein Passwort hat, würde das Modul dieses aktuell umgehen! Wir müssen im Dispatcher prüfen: Hat das Album ein Passwort? Wenn ja, und die Session hat den Auth-Key nicht, rendern wir nicht die Bilder, sondern ein Passwort-Formular (bzw. einen Hinweis-Text).
2. Neues Modul (mod_wowgallery_albums)
Ein brandneues Modul für die Startseite, um Alben-Kacheln mit Cover-Bildern anzuzeigen.
[NEW] mod_wowgallery_albums/mod_wowgallery_albums.xml
Parameter: parent_album_id (Zeige alle Unteralben von X, oder 0 für Root-Alben).
Parameter: layout (z.B. Grid-Cards).
Parameter: columns (Desktop, Tablet, Mobile).
[NEW] mod_wowgallery_albums/src/Dispatcher/Dispatcher.php
Lädt alle relevanten Alben (wo published = 1 und evtl. parent_id = X).
Sucht pro Album das "Cover-Bild" (entweder das konfigurierte cover_image oder als Fallback das erste Bild des Albums).
[NEW] mod_wowgallery_albums/tmpl/default.php (Frontend)
Rendert ein ansprechendes CSS-Grid mit Album-Cards.
Ajax-Drill-Down: Klickt man auf ein Album, wird ein JavaScript-Fetch-Call ausgelöst. Dieser holt sich vom Server die fertige Bilder-Galerie und ersetzt die Kacheln sanft durch die echte WowGallery. Ein "Zurück"-Button bringt die Kacheln wieder zurück.
3. Anpassungen in com_wowgallery (für Ajax)
Damit der Ajax-Drill-Down funktioniert, muss die Komponente einen reinen HTML-Block (ohne Joomla-Template drumherum) liefern können.
[NEW] com_wowgallery/site/src/Controller/AjaxController.php (oder in AlbumController)
Neuer Task album.renderAjax.
Nimmt eine album_id entgegen, prüft Rechte/Passwörter und gibt exakt den HTML-String zurück, den der RenderService erzeugt.
Verification Plan
mod_wowgallery mit einem passwortgeschützten Album auf der Startseite platzieren -> Es darf keine Bilder zeigen, ohne das Passwort.
Neues Modul mod_wowgallery_albums platzieren.
Auf eine Album-Kachel klicken -> Bilder müssen per Ajax flüssig reinladen.
"Zurück"-Button klicken -> Alben-Übersicht ist wieder da.

Brainstroming

Das ist ein solider Architektur-Plan. Bevor ich in die Detailplanung gehe, möchte ich den Plan kritisch durchdenken und einige wichtige Punkte ergänzen bzw. hinterfragen.

***

## Architektur-Review Block 6

### ✅ Grundentscheidung: 2 Module — bestätigt

Die Empfehlung ist korrekt.  `mod_wowgallery` (Bilder-Modul) und `mod_wowgallery_albums` (Alben-Übersicht) haben fundamental verschiedene Parameter-Sets und Rendering-Logiken. Ein Modus-Schalter in einem Modul würde XML-Felder mit `showon`-Conditions aufblähen und die Dispatcher-Logik verschmutzen. **Zwei Module ist die saubere Entscheidung.**[^1]

***

## Kritische Ergänzungen zum Plan

### 🔴 Problem 1 — Ajax-Drill-Down und Passwortschutz (nicht im Plan adressiert)

Der Plan erwähnt den Passwortschutz für `mod_wowgallery`, aber **nicht** für den Ajax-Drill-Down in `mod_wowgallery_albums`. Das ist ein Sicherheitsloch:

Ein passwortgeschütztes Album erscheint als Kachel in der Alben-Übersicht → Nutzer klickt → Ajax-Request an `AjaxController::renderAjax()` → wenn dort nicht geprüft wird, ob die Session den `SESSION_AUTH_KEY` hat, werden die Bilder **ohne Passwort** geliefert.

**Konsequenz:** `AjaxController::renderAjax()` muss dieselbe Passwort-Prüfung durchlaufen wie `AlbumController::display()`. Wenn das Album ein Passwort hat und die Session nicht autorisiert ist, gibt der Ajax-Endpoint **kein HTML zurück, sondern ein JSON mit `{"requiresPassword": true, "albumId": X}`**. Das Frontend zeigt dann ein Passwort-Formular in-place (im Drill-Down-Container), kein Page-Reload.

***

### 🔴 Problem 2 — Ajax-Endpoint ist ein CSRF-Risiko

Ein GET-basierter `renderAjax`-Endpoint ohne Token-Prüfung ist für Cross-Site-Request-Forgery anfällig, wenn er je schreibende Operationen bekommt. Aktuell ist er lesend — aber der Endpoint muss trotzdem gegen Enumeration geschützt sein. Empfehlung: Den Endpoint nur für eingeloggte User **oder** mit einem Joomla-`com_ajax`-kompatiblen Nonce absichern. Alternativ: Joomla's eingebautes `com_ajax` als Routing-Layer nutzen statt eines eigenen Controllers — das gibt Nonce-Handling gratis.

***

### 🟡 Problem 3 — Cover-Bild-Logik im Dispatcher ist N+1-Query-gefährdet

```
Für jedes Album: SELECT first image WHERE album_id = X
```

Bei 20 Alben auf der Startseite = 21 Queries (1 für Alben + 20 für Cover-Bilder). Der Plan beschreibt das implizit, aber es muss eine **einzige Batch-Query** sein:

```sql
SELECT i.album_id, i.filename
FROM wowgallery_images i
INNER JOIN (
    SELECT album_id, MIN(ordering) AS min_order
    FROM wowgallery_images
    WHERE published = 1
    GROUP BY album_id
) first ON i.album_id = first.album_id AND i.ordering = first.min_order
WHERE i.album_id IN (1, 2, 3, ...)
```

Dann wird das `cover_image`-Feld des Albums priorisiert, und nur falls `NULL`, das erste Bild aus der Batch-Query genommen. Kein Loop, kein N+1.

***

### 🟡 Problem 4 — Ajax-Drill-Down: Browser-History und Deep-Links

Der Plan beschreibt den Drill-Down als reines DOM-Swap ohne History-API. Das bedeutet:

- Browser-Zurück-Button funktioniert nicht (geht zur vorherigen Seite, nicht zur Alben-Übersicht)
- Die URL ändert sich nicht → kein Share-Link auf ein spezifisches Album möglich
- Page-Refresh wirft den Nutzer aus dem Drill-Down heraus

**Empfehlung:** `history.pushState({ albumId: X }, '', '?album=' + albumId)` beim Drill-Down aufrufen und `popstate`-Event abfangen um zurückzunavigieren. Kostet 10 Zeilen JavaScript und löst alle drei Probleme.

***

### 🟡 Problem 5 — `mod_wowgallery` Parameter-Vererbung: Was passiert bei Konflikt?

Der Plan sagt: "Das Modul erbt die Settings des Albums." Das ist richtig als Default, aber ein Modul-Administrator möchte manchmal das Album mit anderen Einstellungen einbetten (z.B. nur 2 Spalten statt der Album-Standard-3). Deshalb braucht jeder Override-Parameter ein **dreistufiges Cascading**:

```
Modul-Parameter → Album-Parameter → Globale Komponenten-Parameter
```

Das ist exakt dasselbe `SettingsResolver`-Pattern, das in der Komponente bereits existiert.  Der Dispatcher sollte `SettingsResolver::resolve($album, $moduleParams)` aufrufen, nicht direkt die Album-Settings nutzen.[^1]

***

### 🟢 Gute Entscheidung — `com_ajax` vs. eigener Controller

Der Plan schlägt einen eigenen `AjaxController` vor. **Besser:** Joomla's `com_ajax`-System nutzen:

```
index.php?option=com_ajax&module=wowgallery_albums&method=renderAlbum&albumId=X&format=raw
```

Das gibt folgendes gratis:

- CSRF-Token via Joomla-Standard
- Kein eigener Routing-Code in der Komponente
- Der Ajax-Handler lebt im Modul (`src/Ajax/`) — Separation of Concerns bleibt sauber
- Kein Eingriff in `com_wowgallery` nötig für den Ajax-Aufruf

Der einzige Nachteil: `com_ajax`-Module-Methoden müssen `public` sein und die Signatur einhalten. Das ist kein Problem.

***

## Empfohlene finale Architektur

```
mod_wowgallery/
├── mod_wowgallery.xml          (+ columns_tablet, columns_mobile, quality_*)
├── src/Dispatcher/Dispatcher.php
│   ├── Passwort-Check via SESSION_AUTH_KEY
│   ├── SettingsResolver::resolve($album, $moduleParams)
│   └── Rendert Passwort-Formular oder Galerie
└── tmpl/default.php

mod_wowgallery_albums/
├── mod_wowgallery_albums.xml   (parent_album_id, columns, layout)
├── src/Dispatcher/Dispatcher.php
│   ├── Alben laden (published=1, parent_id=X)
│   └── Cover-Bilder via Batch-Query
├── src/Ajax/RenderAlbumAjax.php   ← com_ajax Handler
│   ├── Passwort-Prüfung via SESSION_AUTH_KEY
│   ├── Bei Sperre: JSON {requiresPassword: true}
│   └── Bei Freigabe: HTML via RenderService
└── tmpl/
    ├── default.php              (Album-Kacheln + JS für Drill-Down)
    └── _album_gallery.php       (Partial für Ajax-Response)
```


***

## Offene Fragen vor der Implementierung

Zwei Entscheidungen, die den Code maßgeblich beeinflussen:

1. **Passwortgeschützte Alben in der Alben-Übersicht:** Sollen sie in `mod_wowgallery_albums` überhaupt als Kachel erscheinen (mit Schloss-Icon), oder komplett ausgeblendet werden? Beides ist vertretbar — aber es muss eine einheitliche Entscheidung sein.
2. **Smart Alben in der Alben-Übersicht:** Sollen Smart Alben (die kein `folderpath` haben) in `mod_wowgallery_albums` ebenfalls als Kacheln erscheinen? Die Cover-Bild-Logik ist für Smart Alben anders (kein Ordner, Bilder kommen aus der Pivot-Tabelle `wowgallery_smart_album_images`).

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block5_final.md

