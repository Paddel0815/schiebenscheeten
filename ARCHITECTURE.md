# Architektur & System-Spezifikation: Harpstedter Bürgerschützen

## Historie & Architektur-Konzept
Zu Beginn der Planungsphase für den Relaunch wurde ein neues Frontend für die "Harpstedter Bürgerschützen" entworfen (Joomla 6.1). 
Das wesentliche Architektur-Muster für dieses Projekt ist: Die öffentliche Webseite ist kein eigenständiges Content-Silo, sondern dient als **öffentliches Schaufenster ("Frontend") für das hochkomplexe ERP- & Intranetsystem `com_schiebenscheeten`**.

Anstatt Könige, Termine und Offiziere doppelt zu pflegen, lesen unsere neuen Module und Template-Views direkt die bestehende Fest-Datenbank (z.B. `#__schiebenscheeten_participants`, `#__schiebenscheeten_events`) aus.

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

## 2. Core-Komponente (`com_schiebenscheeten`)
Die Backend-Verwaltung für den Verein. (Wird stetig weiterentwickelt).
- Keine Hofstaat-Abbildung, da reines Bürgerschießen (Nur Bürgerkönig, Kinderkönig).
- Keine Mitgliedsanträge (Einwohner des Fleckens sind qua Definition Bürgerschützen).
- Die Komponente beinhaltet die Schießkladde, Registrierung (Einschreiben) und den Rottpokal.

## 3. Die Joomla-Module (Das Schaufenster)
Zusätzliche Bausteine für die Startseite, die teils hart an die `com_schiebenscheeten` gekoppelt sind:

1. `mod_ss_countdown`: Zähler bis Pfingstsonntag.
2. `mod_ss_rottfinder`: Straßensuche (Daten aus `#__ss_strassen`).
3. `mod_ss_majestaten`: Liest aus `#__schiebenscheeten_participants`, wer aktuell als König hinterlegt ist.
4. `mod_ss_gallery_teaser`: Zeigt neueste Alben aus der (noch zu definierenden) Galerie-Komponente.
5. `mod_ss_news`, `mod_ss_wetter`, `mod_ss_sponsoren`.

### Spezial: Live & Pfingsten Module
6. `mod_ss_alertbanner`: Globales Notfall-/Info-Banner ganz oben (z.B. "Antreten verzögert sich wegen Starkregen").
7. `mod_ss_livetimeline` ("Was passiert gerade?"): Ein dynamisches Modul, das den Festablauf als Timeline zeigt und farblich markiert, was genau JETZT in diesem Moment passiert.
8. `mod_ss_liveshooting` (Der Schieß-Ticker): Ein Livebanner, das nur während des Königsschießens aktiviert wird. Es greift die Daten der `Live`-View der Komponente ab und streamt sie auf die Startseite.

## 4. Design & Mockups
Alle Frontend-Prototypen liegen als statische HTML-Dateien in diesem Repository bei:
- `mockup_final_schiebenscheeten_2026.html` (Layout 1)
- `mockup_subpage_rott_2026.html` (Layout 2)
- `mockup_layout3_split.html` (Layout 3)
- `mockup_layout4_gallery.html` (Layout 4)
- `mockup_layout5_fullwidth.html` (Layout 5)
Alle Layouts teilen sich ein gemeinsames Corporate Identity CSS Framework.
