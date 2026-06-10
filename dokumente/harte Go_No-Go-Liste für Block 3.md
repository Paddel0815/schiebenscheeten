<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# harte Go/No-Go-Liste für Block 3

Ja. Hier ist die **harte Go/No-Go-Liste für Block 3** — ohne Schönreden.

**Kurzfassung:** Block 3 ist **Go mit Auflagen**, aber **nicht Full Go**. Es gibt wenige echte No-Go-Punkte; der Rest ist technische Restschuld, die man bewusst in Block 4/5 schieben kann.[^1]

## No-Go vor Block 4

Diese Punkte würde ich **vor Block 4 zwingend** erledigen.

- **`syncAll()` darf so nicht bleiben.** Die Aktion läuft im Admin-Webrequest synchron über alle Alben und ruft direkt `SyncService::sync()` auf; bei größeren Beständen ist das ein klassischer Timeout-/UX-Killer und widerspricht eurer Queue-/CLI-Strategie. Entweder `syncAll()` nur noch als Queue-Discovery ausführen oder im UI klar auf CLI/Scheduler umbiegen.[^1]
- **Video-Zustand ist semantisch unsauber modelliert.** Im Worker werden Videos auf `thumbgenerated = 1` gesetzt, obwohl gar kein echtes Thumbnail erzeugt wird; das verhindert zwar Skeleton-Hänger, aber vermischt „verarbeitet“ mit „Thumbnail vorhanden“. Ihr braucht mindestens eine saubere Trennung wie `thumbgenerated` vs. `haspreview` oder müsst die Frontendlogik explizit auf `mimetype`/`thumbnailpath` ausrichten.[^1]
- **Frontend-Rendering ist noch nicht konsistent genug, wenn Block 4 neue Features bringt.** Die Logik für Thumb-URLs, Video-Fallbacks, Cursor/Load-More und Layout-spezifische Ausgabe ist noch zu verteilt; wenn ihr darauf jetzt weitere Features stapelt, erzeugt ihr Bugs durch Divergenz statt durch fehlende Funktion. Vor Block 4 sollte mindestens das gemeinsame Medien-Markup bzw. die gemeinsame URL-/Fallback-Logik zentralisiert werden.[^1]


## Go mit Auflagen

Diese Punkte blockieren Block 4 nicht hart, sollten aber **sehr bald** angegangen werden.

- **Cover Picker ist funktional, aber noch keine geniale Admin-UX.** Er lädt die ersten 50 Bilder direkt in ein Feld, was für Desktop okay, aber nicht skalierbar genug ist; mittelfristig braucht ihr Modal, Suche, Paging und besseren Fokus auf schnelle Auswahl.[^1]
- **Dashboard ist noch eher Statistik-Board als Operations-Board.** Pending/Failed ist gut sichtbar, Retry gibt es, aber für echte Admin-UX fehlen Batch-Aktionen, Fehlergruppierung und direktere Handlungsführung. Das ist kein Blocker, aber klarer Ausbaukandidat.[^1]
- **CSS-/Template-Masse wächst gefährlich.** Die Galerie-CSS und die verteilten Templates funktionieren, aber jede weitere UX-Feinheit wird teurer; eine Schichtung in Base/Layout/Effects/Utilities bzw. Partials wäre bald sinnvoll.[^1]
- **`clearCache()` ist sehr grob.** Es löscht weiterhin den gesamten Cache hart per Admin-Aktion; funktional okay, aber operativ grobgranular. Langfristig braucht ihr albumweise oder variantenspezifische Invalidierung.[^1]


## Bereits ausreichend gut

Diese Punkte sehe ich in Block 3 **nicht mehr als Stopper**.

- **Queue-Status ist jetzt konsistent.** Worker, Dashboard und Failed-Job-Anzeige arbeiten mit `error`, nicht mehr mit konkurrierenden Zuständen wie `failed`.[^1]
- **Delete-Logik ist deutlich sauberer.** `ImagesController::delete()` gruppiert nach Album und delegiert an den `ImageDeletionService`, statt selbst quer DB- und Filesystem-Logik zu verteilen.[^1]
- **Passwort-Handling ist auf dem richtigen Weg.** Im `AlbumRepository` wird Passwort-Hashing nur dann angewendet, wenn noch kein Hash vorliegt, und leere Eingaben ändern bestehende Werte nicht.[^1]
- **`smartfilter` ist wenigstens serverseitig validiert.** Das JSON wird dekodiert, Feldnamen und Operatoren werden auf eine Allowlist begrenzt und invalides Material wird verworfen.[^1]
- **Video-Grundintegration ist vorhanden.** Der Worker erkennt `mp4`/`webm`, vermeidet `getimagesize()` auf Videos, und Admin-Views berücksichtigen `thumbnailpath` bzw. Video-Preview.[^1]


## Entscheidung

Meine harte Entscheidung wäre:


| Punkt | Urteil |
| :-- | :-- |
| Queue/Status | **Go** [^1] |
| Delete/Service-Struktur | **Go** [^1] |
| Passwort/Smart Filter | **Go** [^1] |
| `syncAll()` im Webrequest | **No-Go** [^1] |
| Video-Statusmodell | **No-Go light** — vor großem Ausbau bereinigen [^1] |
| Frontend-Template-Konsistenz | **Go mit Auflage**; vor Block 4 minimal zentralisieren [^1] |
| Admin UX | **Go mit Auflage** [^1] |

Unterm Strich: **Block 3 ist nur dann Go, wenn ihr `syncAll()` noch entschärft und den Video-Verarbeitungszustand sauber zieht.** Alles andere kann man bewusst als Restschuld tragen.[^1]

Soll ich dir daraus direkt eine **konkrete Fixliste „vor Block 4 heute noch“** machen — mit Dateiname, Methode und exakter Änderung?

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

