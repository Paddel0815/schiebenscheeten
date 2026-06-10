<img src="https://r2cdn.perplexity.ai/pplx-full-logo-primary-dark%402x.png" style="height:64px;margin-right:32px"/>

# Hier der Block 3 Dump, bitte wieder sehr kritisch analisieren...

Was mir immer sehr wichtig ist:
Frontend:
Mobile First - volle UX
Desktop View - maximale UX

Backend:
Eher Desktop First - Einfache aber geniale UX für den Admin...

Verstanden?

Ja, **verstanden**: Frontend muss kompromisslos mobile-first mit voller UX funktionieren, Desktop soll maximal stark sein; Backend darf klar desktop-first sein, aber administrativ extrem effizient, schnell erfassbar und reibungslos bedienbar. Genau unter dieser Brille ist Block 3 klar besser geworden, aber noch nicht „sauber durcharchitektonisch“ — vor allem bei Template-Konsistenz, Admin-UX-Lastigkeit und einigen Medien-/Responsive-Kanten.[^1]

## Frontend UX

Der stärkste Fortschritt in Block 3 ist die deutlich ausgebautere responsive Galerie: Grid, Masonry, Justified und Slider nutzen `srcset`, `sizes`, `picture`, Mobile-Breakpoints, Lazy Loading und teilweise AVIF/WebP-Fallbacks. Gleichzeitig ist die Frontend-Implementierung noch **inkonsistent zwischen den Layout-Templates**, und genau das wird auf Mobile und Desktop zu spürbaren UX-Unterschieden führen.[^1]

Kritische Punkte:

- Die Layout-Templates wirken nicht vollständig harmonisiert: In den Snippets tauchen teils `wowgallery-item-slider swiper-slide` in einem Masonry-/Layout-Kontext und an anderen Stellen `wowgallery-grid-items` innerhalb des Slider-Templates auf; solche Klassendrift ist kein kosmetischer Fehler, sondern führt zu CSS-/JS-Nebeneffekten, die auf Mobile besonders hässlich eskalieren.[^1]
- `buildSizes()` ist layoutabhängig, aber die Implementierung wirkt grob pauschalisiert, etwa mit `100vw` bzw. `calc(33.33vw - 12px)`; das reicht für „funktioniert“, aber nicht für maximale UX, weil reale Containerbreiten, Seitenleisten, Modulbreiten und verschachtelte Content-Bereiche nicht sauber abgebildet werden.[^1]
- Slider-Navigation blendet Controls per Hover ein (`.wowgallery-slider:hover .wowgallery-slider-nav`), was auf Touch-Geräten naturgemäß nicht existiert; zwar sind die Buttons da, aber das UX-Modell ist zu desktoplastig gedacht.[^1]
- Hover-Effekte wie `tilt`, `iris`, `flash`, `focus` und teils `blur` sind visuell stark, aber auf Mobile entweder irrelevant oder bei schwächeren Geräten unnötig teuer; aktuell sehe ich keine harte degradierende Strategie pro Eingabetyp/Geräteklasse, nur allgemeine CSS-Effekte.[^1]

Was ich sofort ändern würde:

- Alle vier Layout-Templates auf ein **einheitliches Card-Markup-Grundschema** bringen: Wrapper, Figure, Link, Thumb-Wrapper, Media, Caption, Actions. Dann nur layoutspezifische Container und Klassen variieren.[^1]
- `sizes` nicht generisch, sondern containerbewusst denken; zumindest pro Layout präziser, besser noch später mit Container-Query-Logik oder serverseitig berechneten realistischeren Breiten.[^1]
- Für Mobile klare Touch-UX definieren: Slider-Nav immer sichtbar oder kontextuell eingeblendet per Tap-State, Hover-Effekte auf coarse pointers reduzieren, Motion gezielt abschalten.[^1]
- Justified Layout auf kleinen Viewports noch aggressiver entschärfen; technisch funktioniert es, aber UX-seitig ist Grid/Masonry auf Mobile oft robuster als ein zu cleveres Row-Packing.[^1]


## Desktop UX

Desktop profitiert von den neuen Effekten, Lightbox-Daten und Layoutoptionen, aber aktuell ist die Experience eher „feature-rich“ als **perfekt kuratiert**. Für maximale UX auf großen Screens braucht ihr mehr Stringenz in Interaktion, Rhythmus und Informationshierarchie.[^1]

Kritische Punkte:

- Sehr viele Hover-Effekte sind auswählbar, aber nicht jeder passt zu jeder Layout-Art; `tilt` oder `iris` in Masonry/Justified kann schnell unruhig und billig wirken, besonders bei vielen Items. Das ist kein Codefehler, sondern ein UX-Qualitätsproblem.[^1]
- Caption-System `hover | below | none` ist gut, aber bei Desktop-Galerien mit vielen Bildern fehlt eine stärkere Typografie-/Spacing-Differenzierung; der CSS-Stand ist funktional, aber noch nicht „maximale UX“. [^1]
- Der Slider nutzt eine fixe Höhe über CSS-Variable (`--wowgallery-slider-height`), skaliert aber nur breakpointbasiert; auf sehr breiten Desktop-Ansichten kann das zu visuell verlorenen Slides oder unnötig kleinen Medien führen.[^1]
- `random + pagination` wird immerhin per Warning adressiert, aber UX-seitig bleibt das Verhalten fragwürdig; bei Load-More/Infinite plus Random verliert der Nutzer mentale Orientierung.[^1]

Was ich empfehlen würde:

- Hover-Effekte kuratieren und je Layout einschränken, nicht alles überall zulassen.[^1]
- Desktop-spezifische Verfeinerung der Caption-Zone: bessere Zeilenbegrenzung, Title/Description-Hierarchie, visuell stabilere Overlay-Höhen.[^1]
- Slider-Höhe dynamischer machen, idealerweise mit max/min clamp-Ansatz statt fixer Breakpoint-Sprünge.[^1]
- `random` bei Pagination nicht nur warnen, sondern je nach Modus hart unterbinden oder intern in einen stabilen Seed-Mechanismus überführen.[^1]


## Backend UX

Im Backend ist Block 3 funktional deutlich stärker, aber noch nicht auf dem Niveau „einfache, geniale Admin-UX“. Man sieht, dass viele Features da sind; man spürt aber auch, dass die Admin-Oberfläche noch **technisch zusammengesetzt** wirkt statt vollständig orchestriert.[^1]

Kritische Punkte:

- Das Dashboard zeigt Stats, Cache, Queue und Failed Jobs, aber die Informationsarchitektur ist noch zu technisch und nicht handlungsorientiert genug. Ein Admin will primär wissen: „Was ist kaputt? Was muss ich tun? Was ist zuletzt passiert?“ — nicht nur Zahlenkarten.[^1]
- `Failed Sync Jobs` als Tabelle mit Retry-Button ist gut, aber es fehlt ein klarer Job-Lebenszyklus im UI: Filter nach Status, Batch-Retry, Fehlergruppen, letzter Lauf, Albumbezug mit Direktlink, Ursache-Kategorien.[^1]
- `CoverPickerField` lädt weiterhin bildlastig direkt im Formular; das ist für Desktop administrierbar, aber nicht genial. Genial wäre ein schneller Medien-Picker mit Suche, Sortierung, Paginierung und sofortigem Preview.[^1]
- Das Bearbeiten von Bildern/Alben verteilt Information über mehrere Form-Sektionen, aber ohne klare Progressive Disclosure; für Admins auf Desktop darf viel Information da sein, aber nur dann, wenn sie exzellent gruppiert ist.[^1]

Was ich direkt verbessern würde:

- Dashboard stärker als **Operations Console** denken: „Zuletzt synchronisiert“, „Fehler seit 24h“, „Wartende Jobs“, „Cache groß/unkritisch“, „Aktionen“.[^1]
- Failed Jobs nicht nur anzeigen, sondern sauber managen: Retry selected, dismiss/resolved, filter by album, sort by newest, copy error, deep-link zur betroffenen Datei/Album.[^1]
- Cover Picker als Modal mit Lazy Loading und Suchfeld umbauen.[^1]
- Album-Form stärker in „Allgemein / Darstellung / Medienquelle / Schutz / Automatik / Erweitert“ staffeln, statt alles gleich schwergewichtig wirken zu lassen.[^1]


## Architekturkritik

Block 3 bringt sichtbare Fortschritte wie AVIF-Konfiguration, Video-Thumbnail-Konzept, responsive Parameter für Tablet/Mobile und stärkere Rendering-Helfer. Trotzdem sind noch einige strukturelle Probleme da, die euch später bei UX und Wartbarkeit ausbremsen werden.[^1]

Die größte Schwäche bleibt die **Template-Duplikation mit schleichender Divergenz**. Mehrere Layout-Dateien enthalten ähnliche Logik für Alt-Texte, `srcset`, `sizes`, Videozweige, Pagination, Lightbox-Attribute und Caption-Rendering; genau daraus entstehen die Inkonsistenzen, die ich oben beschrieben habe. Das muss mittelfristig in kleine Partial-Renderer oder Helper-Methoden aufgeteilt werden, sonst wird jede neue UX-Verbesserung viermal inkonsistent eingebaut.[^1]

Außerdem ist die CSS-Datei inzwischen sehr umfangreich und leistungsstark, aber auch ein Hotspot für Seiteneffekte. Wenn dieselbe Datei alle Layouts, Effekte, Slider, Skeletons, Load-More, Empty/Error States und Responsive-Regeln trägt, braucht ihr spätestens bald eine klarere Struktur nach „base / media / layouts / effects / utilities“, sonst wird Desktop- und Mobile-Tuning immer riskanter.[^1]

## Wichtigste Baustellen

Wenn ich Block 3 brutal priorisieren müsste, wären das diese fünf Punkte:

- Template-Konsistenz über alle vier Layouts erzwingen.[^1]
- Mobile Touch-UX explizit designen, nicht nur responsive CSS liefern.[^1]
- Backend-Dashboard von Statistik-Ansicht zu Admin-Operations-Ansicht weiterentwickeln.[^1]
- Cover-/Bild-Picker und Bildbearbeitung stärker auf Desktop-Produktivität optimieren.[^1]
- Rendering- und Caption-/Media-Logik aus den Templates in wiederverwendbare Bausteine herausziehen.[^1]

Wenn du willst, mache ich dir als Nächstes einen **Block-3-Audit nach 3 Bereichen**:

1. Frontend Mobile UX,
2. Frontend Desktop UX,
3. Backend Admin UX —
jeweils mit **konkreten Codebaustellen und exakten Änderungsprioritäten**.

<div align="center">⁂</div>

[^1]: wowgallery_allcode_block3.txt

