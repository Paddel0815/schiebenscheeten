# Architektur & System-Spezifikation: Harpstedter Bürgerschützen

## Historie & Architektur-Konzept
Zu Beginn der Planungsphase für den Relaunch wurde ein neues Frontend für die "Harpstedter Bürgerschützen" entworfen (Joomla 6.1). 
Das wesentliche Architektur-Muster für dieses Projekt ist: Die öffentliche Webseite ist kein eigenständiges Content-Silo, sondern dient als **öffentliches Schaufenster ("Frontend") für das hochkomplexe Intranetsystem**.

Unter dem Leitsatz **"Weniger ist mehr"** (smarte Datenhaltung, aber maximaler "Wow"-Faktor in der Präsentation) **wurde die ursprüngliche monolithische Komponente aufgeteilt**.

---

## 1. Das Joomla Template (`tpl_schiebenscheeten`) & Layouts
Das Template (`/tpl_schiebenscheeten`) steuert das öffentliche Gesicht im Corporate Design (Harpstedt ist blau-weiß). Es bringt passgenaue interaktive Layouts mit:

1. **Frontpage:** Maximales Modul-Layout (Startseite).
2. **Dashboard:** App-ähnliches Tab-Menü & Sidebar für tiefe Vereinsstrukturen (Die Rotts & Die Prager).
3. **Grid Layout:** Raster/Kachel-Ansicht.
4. **Article/Classic Layout:** Sehr sauberes, klassisches 1- oder 2-Spalten Layout (Perfekt für *Magistrat*, *Trommler*, *Geschichte*, *Impressum*).
5. **Timeline Accordion Layout (Ehrentafel & Königskette):** Interaktives Layout für 500 Jahre Historie. Gruppiert in Epochen (Akkordeons). Thumbnails der Könige öffnen per Klick/Tap eine Fly-In Lightbox, in der die hochauflösenden Silber-Plaketten in 3D (Vorder-/Rückseite) gedreht werden können.
6. **Org-Chart/Hierarchy Tree Layout:** Ein interaktiver Strukturbaum für die *Offiziere*. Oben der General, darunter Oberst, Major, etc. mit Fotos und animierten Verbindungslinien.
7. **Gallery Layout:** Masonry-Raster für Fotoalben.
8. **Hero/Live-Banner (Der Schieß-Ticker):** Ein Sticky-Element für das Livebanner zum Schießen während des Festes.

> **Feature: Saisonales Toggle-System**
> Alle Live-Module und Pfingst-Spezialseiten können global ein-/ausgeschaltet werden, damit die Webseite außerhalb der Saison sauber bleibt.

---

## 2. Strukturierung der Inhalte ("Weniger ist mehr")
Nicht alles braucht eine eigene Datenbanktabelle. Wir trennen streng zwischen statischem Content und System-Daten:

### A) Joomla Content (Beiträge) - Simpel & Wartungsarm
Diese Gruppen ändern sich selten und haben keine direkte logische Verknüpfung zur Abrechnung im Fest-ERP.
*   **Magistrat** (Standard Beitrag im *Article Layout*)
*   **Trommler** (Standard Beitrag im *Article Layout*)
*   **Geschichte / Impressum**

### B) Die Basis: `com_schiebenscheeten` (Das zentrale Backend & Stammdaten)
Diese Komponente ist das Herzstück für die öffentliche Seite und fungiert als **zentrale Leitstelle**.

> [!IMPORTANT]
> **Architektur-Regel: "Sichtbare Backend-Menüs statt versteckte Optionen"**
> Für **alle** zukünftigen Module und Komponenten gilt die feste Regel: Es werden keine Einstellungen in Modul-Optionen (`Extensions -> Modules`) oder versteckten Komponent-Optionen (der kleine "Options"-Button oben rechts) versteckt. 
> Jeder konfigurierbare Bereich (z.B. Countdown, Straßen, Könige, Events) bekommt zwingend einen eigenen, expliziten Menüpunkt in der linken Backend-Sidebar der Hauptkomponente (`Komponenten -> Schiebenscheeten -> [Bereich]`). 
> Die Frontend-Module ziehen sich ihre Konfigurationen dynamisch aus diesen zentralen Datenbanktabellen (z.B. `#__schiebenscheeten_settings`).

*   **Offiziere:** Zieht aus der bestehenden Tabelle `event_officers` und gibt sie im *Org-Chart Layout* aus.
*   **Ehrentafel & Kette (Kombiniert):** Eigene, entkoppelte Datenbanktabelle (`#__schiebenscheeten_koenigskette`) für 500 Jahre Historie samt Plaketten-Bildern.
*   **Rotts & Straßen:** (Rott-Finder im *Dashboard Layout*).

### C) Das Fest-ERP: `com_schiebenscheeten_fest` (Die interne Schießkladde)
Diese Komponente ist die Hochsicherheitszone für Pfingsten. Trennung von öffentlichen Daten und sensiblen Finanz-/Schießdaten.
*   **Tabellen:** `registrations` (Einschreiben), `shooting_entries`, `shots`, `rottpokal`, etc.
*   **Synergie:** Nur Schießwarte haben Zugriff. Einzige Ausnahme ist der Live-Schieß-Ticker für die Öffentlichkeit.

### D) Die Galerie: `com_schiebenscheeten_gallery`
- Reine Verwaltung für Massen-Uploads und Fotoalben.

---

## 3. Berechtigungskonzept & Frontend-Editing (ACL)
Um das Backend sicher und aufgeräumt zu halten, nutzen wir das starke Joomla ACL (Access Control List):
*   **Rott-Webmaster (Frontend Editing):** Die Webmaster der einzelnen Rotts bekommen *keinen* Zugang zum Joomla Backend. Sie loggen sich direkt auf der Webseite (Frontend) ein.
*   Sobald sie eingeloggt sind, erscheinen auf ihren berechtigten Seiten "Bearbeiten"-Buttons.
*   Sie können ihre Rott-Seiten editieren, neue News-Beiträge verfassen und Termine eintragen – alles direkt im Live-Layout der Seite ("What you see is what you get").
*   **Schießwarte (Backend):** Haben exklusiven Zugriff auf die Fest-ERP Komponente im Backend.

## 3. Die Joomla-Module (Das Schaufenster)
Zusätzliche Bausteine für die Startseite, die sich passgenau an die Architektur andocken:

**Statisch / Core:**
1. `mod_ss_countdown`: Zähler bis Pfingstsonntag.
2. `mod_ss_rottfinder`: Straßensuche.
3. `mod_ss_majestaten`: Zieht die aktuellen Könige aus dem Core.
4. `mod_ss_events`: Die nächsten Termine / Timeline.
5. `mod_ss_gallery_teaser`: Zieht Bilder der letzten Feste.

**Live (Greifen auf `com_schiebenscheeten_fest` zu):**
6. `mod_ss_livebanner`: Der Live-Ticker zum Schießen (Sticky Banner!).
7. `mod_ss_livetimeline`: "Was passiert gerade" als tagesaktueller Status.

### C) Namenskonvention & Sprache (WICHTIG!)
Der Benutzer wünscht explizit eine vollständig deutsche Benennung für Ordner, Dateien, Views und Bezeichner (inklusive **Umlauten** und **ß**!):
- Beispiel Ordner: `Straßen`, `Könige`, `entwürfe` (Achtung: Im Web-Kontext unüblich, wird aber durch das Framework Joomla/PHP/Windows UTF-8 nativ abgedeckt und ist hier explizit gefordert!).
- Das Motto lautet: "Deutsch mit Umlauten und ß! Immer und überall..."

### D) Frontend-Editing (Rott-Webmaster)
Wir nutzen für die Webmaster der Rotts das **existierende Joomla-Benutzersystem** in Kombination mit unserer Komponente!
- In der Tabelle `#__schiebenscheeten_user_rotts` sind die Joomla-Benutzer (`user_id`) bereits einem Rott (`rott_id`) zugeordnet.
- Wir "bohren diese Tabelle auf" und fügen z.B. eine Berechtigung `can_edit_frontend` (oder Rolle `webmaster`) hinzu.
- **Ablauf:** Der Webmaster loggt sich ganz normal vorne auf der Webseite (Frontend) ein. Unsere Komponente erkennt anhand der `user_id`, für welches Rott er zuständig ist, und blendet **nur für ihn** auf seiner Rott-Seite die "Bearbeiten"-Buttons für News und Termine ein. Er muss und darf das Backend niemals betreten!

---

## 4. Wie geht es weiter? (Roadmap)
Alle Frontend-Prototypen liegen als statische HTML-Dateien in diesem Repository bei:
- `mockup_final_schiebenscheeten_2026.html` (Layout 1)
- `mockup_subpage_rott_2026.html` (Layout 2)
- `mockup_layout3_split.html` (Layout 3)
- `mockup_layout4_gallery.html` (Layout 4)
- `mockup_layout5_fullwidth.html` (Layout 5)
