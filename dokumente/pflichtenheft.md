# Pflichtenheft com_schiebenscheeten

Stand: 2026-05-04

## Zweck

`com_schiebenscheeten` verwaltet das Einschreiben, die Kasse, die Schießlisten, Live-Ergebnisse, Drucklisten und die Nachfeier des Harpstedter Schiebenscheetens. Die Komponente ist keine Vereinsverwaltung.

## Rollen

- Admin: verwaltet Jahre, Beiträge, Pfingstdienstag, Live-Freigaben, Personen, ehemalige Könige, Importe und Benutzer-Rott-Zuordnung.
- Einschreiber: normaler Joomla-Benutzer, genau einem Rott zugeordnet. Mehrere Einschreiber pro Rott sind möglich. Arbeitet am Einschreibeort und zur Einschreibezeit.
- Schießerfasser: eigener Benutzerkreis am Schießstand, zeitlich und örtlich getrennt vom Einschreiben. Kann Ergebnisse erfassen und korrigieren; kann zusätzlich Live-Veröffentlichung erhalten.
- Websitebesucher: sieht freigegebene Live- und Archivseiten.

## Template und UX

- Joomla-Site nutzt Astroid Template Zero.
- Frontend-Flächen der Komponente sind app-artig, nicht als klassische Inhaltsseite gedacht.
- Primäre Bedienung: Desktop-PC, Laptop und Tablet.
- Smartphone bleibt nutzbar, ist aber nicht der Hauptmaßstab für die Einschreiber.
- Die Einschreibemaske nutzt auf Desktop/Laptop eine feste Suchspalte und eine große Arbeitskarte.
- Die Schießwart-Maske ist ebenfalls Desktop/Laptop/Tablet-optimiert: große Tabelle, schnelle Schusseingabe, Wettbewerb oben fix erreichbar.
- Nur Onlinebetrieb; WLAN/5G wird vorausgesetzt.
- Kein Dark Mode fuer Arbeitsmasken.
- Bedienung nutzt Icon+Text-Buttons.
- Nach Login soll der Benutzer direkt zur passenden Einschreibeseite weitergeleitet werden.
- Es gibt einen gemeinsamen Menüpunkt; das Rott ergibt sich aus dem Benutzer.
- Live-Monitor läuft als 16:9-Vollbildansicht ohne normale Website-Navigation.
- Drucklisten laufen in einer extra optimierten Druckansicht, nicht in der normalen Astroid-Seite.
- Die öffentliche Live-Seite soll hochwertig aussehen, eher Ergebnisbühne als reine Tabelle.

## Festjahr und Echtbetrieb

- Der Admin kann kommende Jahre vorbereiten, ohne den laufenden Betrieb umzuschalten.
- Es gibt getrennte Bestaende pro Kalenderjahr: `Testbestand` und `Echtbetrieb`.
- Genau ein Bestand ist aktiv. Einschreiben, Nachfeier, Schießerfassung, Live und Druck nutzen nur diesen aktiven Bestand.
- Der Testbestand ist fuer Uebungen und neue Funktionen gedacht. Danach kann der Admin auf den Echtbetrieb desselben Kalenderjahres wechseln, ohne Testeinschreibungen mitzunehmen.
- Historische und kommende Jahre bleiben im Admin sichtbar und können vorbereitet oder archiviert werden.

## Rott-Regel

- Beim Einschreiben wird das Rott nicht frei gewählt.
- Das Rott ergibt sich aus dem eingeloggten Einschreiber.
- Admins dürfen Rott übersteuern.
- Das aktuelle Rott einer Person ist das Rott der letzten Hauptfest-Einschreibung.
- Ab jetzt bleibt die Rott-Historie über die Jahreseinschreibungen sichtbar.

## Personen

Pflichtfelder:

- Nachname
- Vorname
- Wohnort
- Geburtsdatum oder mindestens Jahrgang

Optionale Felder:

- Telefon
- E-Mail
- ehemaliger König / Königsjahr
- eigener Hausstand bestätigt
- Ehrungen
- Notizen

Dubletten werden über Nachname/Vorname vorgeschlagen, aber nicht automatisch zusammengeführt.

## Wettbewerbe

- `1` Kaiserpokal: nur ehemalige Könige.
- `2` Königsscheibe: mindestens 21 Jahre am Pfingstdienstag, Wohnort Flecken Harpstedt, eigener Hausstand, kein ehemaliger König.
- `3` Gastpokal: Wohnort nicht Flecken Harpstedt, mindestens 17 Jahre, morgens eingeschrieben und mit ausmarschiert.
- `4` U21-Pokal: 17 bis 20 Jahre am Pfingstdienstag.
- `ALT3` Kein Pokal: nur historischer Importwert aus alten Excel-Listen, nicht mehr neu wählbar.

Frontend zeigt Klartext und nur nebenbei die Nummern.

## Einschreibung Hauptfest

- Personensuche ist kritisch, weil das Einschreiben nur ca. 120 Minuten dauert.
- Die Suche muss schnell und intuitiv sein: große Suchzeile, sofortige Treffer, Tastaturbedienung, klare Statushinweise und Einschreiben mit möglichst wenigen Klicks.
- Treffer zeigen sofort: Name, Wohnort, aktuelles Rott, Alter/Jahrgang, Vorschlag Wettbewerb und Warnung falls bereits eingeschrieben.
- Eine Person kann je Festjahr nur einmal eingeschrieben werden.
- Einschreiber erfasst Beitrag und Spende getrennt.
- Beitrag wird pro Jahr im Adminbereich festgelegt.
- Spende bleibt frei.
- Die Schießliste wird aus der Einschreibung erzeugt.
- Nicht eingeschriebene Personen dürfen nicht auf Schießlisten erscheinen.

## Schießen

- Schießerfassung ist ein eigenständiger Arbeitsbereich, nicht Teil der Einschreibemaske.
- Schießerfasser müssen keinem Einschreiber-Rott zugeordnet sein, können aber optional auf Wettbewerbe oder Stände begrenzt werden.
- Mehrere Schießerfasser können parallel arbeiten.
- Ergebnisse sind korrigierbar.
- Jede Änderung wird protokolliert.
- Normale Wettbewerbe: 3 Schuss.
- Rottpokal ist vorerst nicht relevant, wird aber strukturell nicht blockiert.
- Wer eine 12 schießt, kommt ins Umschießen.
- Umschießen läuft rundenweise mit je 1 Schuss, bis nur noch ein Sieger übrig ist.
- Es gibt keinen Vizekönig.

## Live-Ergebnisse

- Öffentliche Live-Seiten sind für alle Websitebesucher sichtbar, wenn der Admin die Freigabe aktiviert.
- Die öffentliche Live-Seite ist eine normale Astroid-Seite und zeigt Ergebnisse je Wettbewerb.
- Öffentliche Live-Seite und Monitor aktualisieren sich grundsätzlich alle 10 Sekunden.
- Die automatische Aktualisierung ist pro Festjahr durch den Admin ein- und ausschaltbar.
- Pro Wettbewerb kann live verborgen, sofort sichtbar oder erst nach Freigabe sichtbar sein.
- Monitoransicht ist davon getrennt: 16:9-Vollbild für den Schießstand-Monitor, ohne normale Website-Navigation.
- Die Monitoransicht ist für Schießstand/Admin-Benutzer gedacht, nicht als öffentliche Website-Seite.
- Umschießen zeigt Namen und Umschießwerte.
- Archiv ist jahresweise sichtbar, aber sperrbar.

## Drucklisten

Alle Listen werden als saubere A4-HTML-Druckansichten umgesetzt:

- Rottliste je Rott
- Gesamtliste
- Kassenliste je Rott und gesamt
- Königsscheibe
- Kaiserpokal
- Gastpokal
- U21-Pokal
- Schießlisten
- Umschießen
- Nachfeier je Rott und gesamt

## Nachfeier

- Jährlich am Samstag nach Pfingsten.
- Eigener Einschreibebereich.
- Gleiche Einschreiber wie Hauptfest.
- Keine Voraussetzung, dass die Person beim Hauptfest eingeschrieben war.
- Erfasst werden Person, Rott des Einschreibers, Betrag, Spende und Teilnahme.
- Drucklisten pro Rott und gesamt.

## Quellen

- Geschichte: https://schiebenscheeten.de/index.php/buergerschuetzenfest/geschichte
- Ehrentafel: https://schiebenscheeten.de/index.php/buergerschuetzenfest/ehrentafel
- Rottpokal: https://schiebenscheeten.de/index.php/buergerschuetzenfest/pokale/rottpokal
- Joomla Namespaces: https://manual.joomla.org/docs/next/general-concepts/namespaces/defining-your-namespace/
- Joomla Manifest: https://manual.joomla.org/docs/next/building-extensions/install-update/installation/manifest/
