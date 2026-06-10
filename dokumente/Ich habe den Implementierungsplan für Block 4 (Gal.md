<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Ich habe den Implementierungsplan für Block 4 (Galerie-Logik) geladen und zur Überprüfung bereitgestellt.

Darin geht es um drei Hauptthemen:
Passwortschutz für Alben
Smart Alben (Bilder automatisch via Filter zuweisen)
Tags (Bilder taggen und Frontend Filter-Bar)
Wichtiges Design-Detail zum Passwortschutz: Ein passwortgeschütztes Layout verhindert, dass jemand ohne Passwort die Bildergalerie sieht. Da die echten Bilder (und Caches) aber im Ordner media/com_wowgallery/ oder images/ liegen, könnte jemand, der den direkten Datei-Pfad errät (oder den Link weitergeschickt bekommt), die Bilder theoretisch trotzdem direkt im Browser aufrufen.
Meine Frage an dich, bevor wir starten: Sollen wir eine Image-Proxy-Route in Joomla bauen? Das würde bedeuten, dass die Bild-URLs im Frontend nicht direkt auf die .jpg Datei zeigen, sondern z.B. auf index.php?option=com_wowgallery\&task=album.serveImage\&id=123. Der Server prüft dann vor dem Ausliefern der echten Bilddaten, ob der User das Passwort eingegeben hat. Das ist extrem sicher, kostet aber minimal Performance beim Ausliefern der Bilder.
Oder reicht dir der reine "Layout-Schutz", sodass man die Galerie-Ansicht nicht ohne Passwort betreten kann?
Schau dir den Plan in Ruhe an. Wenn alles passt (und du dich für eine Richtung beim Proxy entschieden hast), gib mir einfach dein "Go"!

WowGallery Ultimate v1.0 - Block 4: Galerie-Logik
Dieser Block implementiert die erweiterten Frontend- und Galerie-Logiken: Passwortschutz, Smart-Alben (dynamische Bildzuweisung per Filter) und Tagging (inklusive client- und serverseitigem Filter).
User Review Required
IMPORTANT
Sicherheitsentscheidung bei geschützten Alben: Wenn ein Album per Passwort geschützt ist, dürfen die Thumbnails und Originalbilder nicht erratbar sein. Momentan werden die direkten Datei-URLs ausgeliefert. Sollen wir in Block 4 auch eine Image-Proxy-Route (index.php?option=com_wowgallery\&task=album.serveImage\&id=...) einbauen, die vor Auslieferung der Datei die Passwort-Session prüft? Ohne diesen Proxy sind die Bilder erreichbar, wenn jemand den genauen kryptischen Pfad kennt.
Proposed Changes
Passwortschutz (B4.1 - B4.3)
[MODIFY] site/src/Controller/AlbumController.php
display(): Überprüft, ob das Album ein Passwort hat. Wenn ja, wird geprüft, ob in der User-Session (wowgallery.album.{id}.authorized) ein Flag existiert. Ist dies nicht der Fall, wird der View auf password umgeleitet.
[NEW] checkPassword(): Nimmt den POST-Request aus dem Passwortformular entgegen. Führt password_verify() gegen den in der DB gehashten Wert aus (in Block 3 implementiert). Bei Erfolg wird die Session gesetzt und zurück zum Album umgeleitet.
[NEW] site/tmpl/album/password.php
Ein sauberes Formular zur Eingabe des Passworts (Cassiopeia-Style).
Smart Alben (B4.4 - B4.6)
Ein Smart Album besitzt keinen eigenen physischen Ordner (folder_path IS NULL), sondern generiert seinen Inhalt über Regeln (smart_filter).
[MODIFY] admin/src/Service/SyncService.php
Erweiterung der Sync-Logik: Wenn folder_path leer ist und smart_filter existiert, löst der Sync keinen Filesystem-Scan aus. Stattdessen liest er alle existierenden Bilder anderer Alben und gleicht sie mit dem smart_filter ab.
Gefundene Matches werden in der neuen Pivot-Tabelle \#__wowgallery_smart_album_images gespeichert.
[MODIFY] site/src/Service/RenderService.php
Bei der Datenbankabfrage für Frontend-Bilder (getImages() etc.) wird bei einem Smart Album über die Tabelle \#__wowgallery_smart_album_images auf \#__wowgallery_images gejoined.
Tagging \& Filterung (B4.7 - B4.14)
[NEW] admin/src/Model/TagsModel.php / TagModel.php
[NEW] admin/src/Controller/TagsController.php
[NEW] admin/tmpl/tags/default.php
Verwaltung der Tags im Backend (Name, Alias).
[MODIFY] admin/tmpl/image/edit.php
Hinzufügen einer Multiple-Select-Box, in der man Tags für ein Bild auswählen kann (gespeichert in \#__wowgallery_image_tags).
[MODIFY] Layout-Templates (grid, justified, masonry, slider)

```
Jedes <figure>/<div> erhält das Attribut data-tags="tag-alias1,tag-alias2".
```

[NEW] media/js/wowgallery-filter.js
Rendert eine Filter-Leiste (.wg-filter-bar) oberhalb der Galerie.
Bei Klick auf einen Tag werden Bilder ohne diesen Tag per JS (CSS display: none) ausgeblendet.
Bei justified Layouts triggert dies einen Recalculate der Zeilenhöhen.
[MODIFY] site/src/View/Album/JsonView.php
Wenn Load More aktiv ist, muss der aktive Filter (Tag) im AJAX-Request mitgesendet werden, damit die DB direkt nur die passenden nächsten Bilder lädt.
Verification Plan
Passwort: Versuch, ein passwortgeschütztes Album direkt per URL aufzurufen -> Formular erscheint. Falsches Passwort -> Fehler. Richtiges Passwort -> Galerie.
Smart Alben: Filter-JSON anlegen (z.B. Dateigröße > 1MB oder Kameramodell XY) -> Sync auslösen -> Nur passende Bilder sind im Frontend zu sehen.
Tags: Bilder im Backend taggen, Frontend aufrufen, Filterbuttons klicken -> Bilder werden sanft ausgeblendet und Layout (z.B. Justified) berechnet sich korrekt neu.
Load More: Mit aktivem Tag auf "Load More" klicken -> nur Bilder mit diesem Tag werden nachgeladen.

Das ist ein sehr durchdachter Plan. Lass mich die Proxy-Frage direkt und klar beantworten, bevor ich den Rest des Plans reviewe.

## Empfehlung: Image-Proxy — Ja, aber gezielt

**Kein genereller Proxy für alle Bilder** — das würde Performance kosten, ohne Mehrwert für öffentliche Alben. **Aber: Für passwortgeschützte Alben ist der Proxy nicht optional, er ist architektonisch zwingend.**[^1]

Hier ist die Begründung:

- Der Shard-Pfad (`media/com_wowgallery/cache/{albumId}/{ab}/{cd}/m_bildname.webp`) ist zwar nicht erratbar, aber er ist **nicht geheim** — er steckt im HTML-Quellcode der geschützten Seite, sobald jemand den Link bekommt oder per DevTools schaut
- Joomla-Sessions laufen ab, Bild-URLs bleiben aber ewig gültig — ein geteilter Link funktioniert also dauerhaft
- EXIF-Daten im Original können sensible Geo-Koordinaten enthalten

**Empfohlene Lösung: Bedingter Proxy nur für geschützte Alben**

```
index.php?option=com_wowgallery&task=album.serveImage&id=IMAGE_ID&size=m
```

Der Controller prüft `$session->get('wowgallery.album.{albumId}.authorized')` und streamt das Bild mit korrekten Cache-Headern direkt. Öffentliche Alben liefern weiterhin direkte Datei-URLs — kein Performance-Verlust im Normalfall.

***

## Plan-Review Block 4

### B4.1–B4.3 Passwortschutz ✅ mit einem Ergänzungspunkt

Der Session-Flag-Ansatz (`wowgallery.album.{id}.authorized`) ist der richtige Weg für Joomla.  Folgendes muss zusätzlich berücksichtigt werden:[^1]

- **Brute-Force-Schutz fehlt im Plan.** `checkPassword()` sollte nach 5 Fehlversuchen einen kurzen Timeout setzen (z.B. Session-Counter + `sleep(2)`) oder den Joomla Login-Flood-Check nutzen
- **`password_verify()` ist korrekt**, aber die Umleitung nach Erfolg muss via `Redirect` mit CSRF-Token erfolgen, kein direktes `header()`-Aufruf
- **Der `serveImage`-Task** gehört in einen eigenen Controller (`ImageController`) oder zumindest in eine eigene `task`-Methode, die sauber von `display()` getrennt ist


### B4.4–B4.6 Smart Alben ⚠️ ein konzeptionelles Problem

Der Plan sieht vor, dass `SyncService` bei `folder_path IS NULL` stattdessen den `smart_filter` auswertet. **Das vermischt zwei völlig verschiedene Konzepte in derselben Methode.**[^1]

Besser: Ein dedizierter `SmartAlbumSyncService`, der von `SyncService` gar nicht aufgerufen wird, sondern einen eigenen Job-Typ bekommt (`smartalbum`). Gründe:

- Smart-Album-Refresh ist nicht an Filesystem-Events gebunden, sondern an Bild-Änderungen in anderen Alben
- Das vermeidet, dass `SyncService` konditionalen Code mit `if ($album->folder_path === null)` bekommt
- Die `#__wowgallery_smart_album_images`-Tabelle existiert bereits im Schema ✅

**Zusätzlich fehlend:** Eine Strategie für Wann wird ein Smart Album refreshed? Optionen: bei jedem Sync aller Alben, manuell, oder getriggert wenn ein Bild geändert/hinzugefügt wird. Das muss entschieden werden.

### B4.7–B4.14 Tagging \& Filterung ✅ sauber geplant

Die `data-tags`-Attribute im Template und das clientseitige Ausblenden via JS ist die richtige Wahl für Performance.  Drei Detailpunkte:[^1]

- **Justified-Layout-Recalculate** ist der schwierigste Part — der Plan erwähnt es, aber nicht wie. Das erfordert, dass `wowgallery-filter.js` nach dem Ausblenden ein Custom Event (`wowgallery:filter`) dispatcht, auf das der Justified-Layout-Code hört
- **Load More + aktiver Tag:** Der `tag`-Parameter muss im AJAX-Request als `filter[tag]` mitgegeben werden, und `JsonView` muss den JOIN auf `#__wowgallery_image_tags` entsprechend aufbauen. Das ist korrekt geplant, aber die Implementierung muss darauf achten, dass Pagination-Offset und Tag-Filter **zusammen** korrekt zählen — sonst fehlen Bilder oder erscheinen doppelt
- **Tag-Alias im Frontend:** Der `data-tags`-Wert sollte den Alias nutzen (URL-safe), nicht den Titel — das ist im Plan impliziert aber nicht explizit

***

## Mein Go mit Auflagen

**Go für Block 4** — mit diesen Festlegungen vor dem Start:

1. **Image-Proxy: Ja, aber nur für geschützte Alben** — `serveImage`-Task, Session-Check, eigener Controller-Block[^1]
2. **Brute-Force-Schutz** in `checkPassword()` einbauen (Session-Counter)
3. **Smart Alben via eigenem Service** `SmartAlbumSyncService` + eigenem Job-Typ `smartalbum` — nicht als `if`-Zweig in `SyncService`
4. **Refresh-Strategie für Smart Alben** festlegen (Empfehlung: manuell + bei globalem Sync aller Alben)
5. **Justified-Recalculate via Custom Event** implementieren

Was entscheidest du bei Punkt 4 — manuell, automatisch bei jedem globalen Sync, oder beides?

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block12.txt

