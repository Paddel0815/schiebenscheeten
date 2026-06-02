# Architektur & System-Spezifikation: Harpstedter Bürgerschützen

## Historie & Architektur-Konzept
Zu Beginn der Planungsphase für den Relaunch wurde ein neues Frontend für die "Harpstedter Bürgerschützen" entworfen (Joomla 6.1). 
Das wesentliche Architektur-Muster für dieses Projekt ist: Die öffentliche Webseite ist kein eigenständiges Content-Silo, sondern dient als **öffentliches Schaufenster ("Frontend") für das hochkomplexe Intranetsystem**.

Um perfekte Synergien zu schaffen und die Performance zu maximieren, **wurde die ursprüngliche monolithische Komponente aufgeteilt**.

## 1. Das Joomla Template (`tpl_schiebenscheeten`)
Das Template (`/tpl_schiebenscheeten`) steuert das öffentliche Gesicht im Corporate Design (Blau/Gold/Weiß). Es bringt **7 Layout-Optionen** mit:
1. **Frontpage:** Maximales Modul-Layout (Startseite).
2. **Dashboard:** App-ähnliches Tab-Menü & Sidebar für tiefe Vereinsstrukturen (Die Rotts & Die Prager).
3. **Classic Split:** 2-Spalten-Layout mit Sidebar (für Fließtexte, Historie, Vorstand).
4. **Gallery Grid:** Bildschirmfüllendes Raster ohne Sidebar (für Fotoalben).
5. **Fullwidth:** Volle Breite, zentriert (für formale Seiten wie Impressum, Kontakt).
6. **Chronik-Timeline:** Interaktives, vertikales Scroll-Layout für die Historie seit 1509.
7. **Festablauf-Programm:** Mobile-optimiertes Layout für das Pfingstprogramm mit aufklappbaren Tagen.

> **Feature: Saisonales Toggle-System**
> Alle Live-Module und Pfingst-Spezialseiten können global ein-/ausgeschaltet werden, damit die Webseite außerhalb der Saison sauber bleibt.

## 2. Die Kern-Komponenten (Aufteilung des Monolithen)
Anstatt alle öffentlichen Daten und hochsicheren Abrechnungsdaten in einem System zu bündeln, wird das System logisch in zwei Komponenten aufgespalten:

### A) Die Basis: `com_schiebenscheeten_core`
Diese sehr leichte Komponente kümmert sich ausschließlich um die Stammdaten, die auch die Öffentlichkeit interessieren.
- **Tabellen:** `rotts`, `participants` (Würdenträger), `events` (Festablauf), `strassen` (Rott-Finder).
- **Synergie:** Die Frontend-Module und das Template (Rott-Dashboard) müssen nur diesen schlanken Core laden. Keine Ladezeitverschwendung durch Buchhaltungs-Logiken.

### B) Das Fest-ERP: `com_schiebenscheeten_fest`
Diese Komponente ist die Hochsicherheitszone für Pfingsten. Sie benötigt die Core-Komponente als Basis, isoliert aber die Fest-Abwicklung.
- **Tabellen:** `registrations` (Einschreiben), `shooting_entries`, `shots`, `rottpokal`, `audit_log`, `imports`.
- **Synergie:** Nur Schießwarte und Offiziere haben Zugriff. Einzige Ausnahme ist der Live-Schieß-Ticker für die Öffentlichkeit.

### C) Die Galerie: `com_schiebenscheeten_gallery`
- Reine Verwaltung für Massen-Uploads und Fotoalben.

## 3. Die Joomla-Module (Das Schaufenster)
Zusätzliche Bausteine für die Startseite, die sich passgenau an die Komponenten andocken:

**Greifen auf `com_schiebenscheeten_core` zu:**
1. `mod_ss_countdown`: Zähler bis Pfingstsonntag.
2. `mod_ss_rottfinder`: Straßensuche.
3. `mod_ss_majestaten`: Liest aus, wer aktuell als König hinterlegt ist.
4. `mod_ss_events`: Die nächsten Termine.

**Greifen auf `com_schiebenscheeten_fest` zu:**
5. `mod_ss_liveshooting` (Der Schieß-Ticker): Ein Livebanner, das nur während des Königsschießens aktiviert wird. Es greift die Daten der `Live`-View ab und streamt sie auf die Startseite.

**Spezial-Module:**
6. `mod_ss_gallery_teaser`: Zeigt neueste Fotoalben.
7. `mod_ss_livetimeline` ("Was passiert gerade"): Ein dynamisches Modul, das den Festablauf als Timeline zeigt.
8. `mod_ss_alertbanner`: Globales Notfall-/Info-Banner.
9. `mod_ss_news`, `mod_ss_wetter`, `mod_ss_sponsoren`.

## 4. Design & Mockups
Alle Frontend-Prototypen liegen als statische HTML-Dateien in diesem Repository bei:
- `mockup_final_schiebenscheeten_2026.html` (Layout 1)
- `mockup_subpage_rott_2026.html` (Layout 2)
- `mockup_layout3_split.html` (Layout 3)
- `mockup_layout4_gallery.html` (Layout 4)
- `mockup_layout5_fullwidth.html` (Layout 5)
