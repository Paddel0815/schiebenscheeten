# Änderungsdokumentation com_schiebenscheeten

Stand: 2026-05-23

Diese Datei dokumentiert ab Version `0.2.0` die fachlich relevanten Änderungen an der Joomla-Komponente.

## 0.3.7 - 2026-05-24

### Statistikseite

- Jubilare werden in der Statistik nicht mehr aus `Ausmarschiert seit` rechnerisch abgeleitet.
- Gezählt werden nur Personen, bei denen in `anniversary_40`, `anniversary_50`, `anniversary_60` oder `anniversary_70` das aktuelle Statistikjahr eingetragen ist.
- Der bestehende Filter auf einen Ausmarsch im aktuellen Jahr bleibt aktiv.
- Die Rott-Zuordnung kommt weiterhin aus der Ausmarschhistorie des aktuellen Jahres.
- Die Update-SQL `0.3.7.sql` enthält keine Struktur- oder Personendatenänderung.

## 0.3.6 - 2026-05-23

### Statistikseite

- Die Summenkachel `Pokalteilnehmer` bleibt aus dem oberen KPI-Block entfernt.
- Der Detailblock `Pokale` mit König, U21, Kaiserpokal und Gastpokal bleibt sichtbar.
- Rottpokal bleibt weiterhin aus der Statistikseite ausgeblendet.
- Die Update-SQL `0.3.6.sql` enthält keine Struktur- oder Personendatenänderung.

## 0.3.5 - 2026-05-23

### Statistikseite

- Die Kennzahl `Pokalteilnehmer` wurde aus der Frontend-Statistik entfernt.
- Der separate Pokal-Block mit Teilnehmern und Schießerfassung wurde entfernt, weil alle Ausmarschierer ohnehin einem Pokal zugeordnet sind.
- Die Statistikseite konzentriert sich damit auf Ausmarschierer, Rekruten und Jubilare.
- Die Update-SQL `0.3.5.sql` enthält keine Struktur- oder Personendatenänderung.

## 0.3.4 - 2026-05-23

### Statistikseite

- Rottpokal-Zahlen wurden aus der Frontend-Statistik entfernt.
- Die Pokalstatistik zählt nur noch Königspokal, U21-Pokal, Kaiserpokal und Gastpokal.
- Jubilare werden auf der Statistikseite nur noch gezählt, wenn die Person im aktuellen Festjahr auch einen Ausmarsch in der Ausmarschhistorie hat.
- Die Rott-Zuordnung der Jubilare kommt aus dem Ausmarsch des aktuellen Jahres, nicht aus dem Stammdatenfeld `Aktuelles Rott`.
- Die Update-SQL `0.3.4.sql` enthält keine Struktur- oder Personendatenänderung.

## 0.3.3 - 2026-05-08

### Einschreiben und Backend-Personen

- Der Erfassungsblock auf der Einschreibseite heißt jetzt `Rekrut` statt `Neue Person`.
- Das Popup für das grüne Bändchen spricht ebenfalls vom Rekruten.
- Im Backend kann eine Live-Person über die Personenliste endgültig gelöscht werden.
- Die Löschung ist an das Joomla-Recht `core.delete` für `com_schiebenscheeten` gebunden und muss per Browser-Dialog bestätigt werden.
- Gelöscht werden die Person, vorhandene Test-Schattenkopien sowie abhängige Einschreibungen, Schießlisten, Rottpokal-Einträge, Nachfeier-Einträge und Ausmarschhistorie.
- Frühere personenbezogene Audit-Einträge dieser Person werden vor dem Löschen entfernt; es bleibt nur ein knapper `hard_delete`-Eintrag ohne Namens-/Geburtsdaten.
- Die Update-SQL `0.3.3.sql` enthält keine automatische Struktur- oder Personendatenänderung.

## 0.3.2 - 2026-05-08

### Einschreiben: Grünes Bändchen

- Beim Speichern einer neuen Person wird geprüft, ob `Ausmarschiert seit` dem aktuellen Festjahr entspricht und das Geburtsdatum zum Pfingstdienstag ein Alter unter 18 ergibt.
- In diesem Fall erscheint vor dem tatsächlichen Speichern ein prominentes Popup `Grünes Bändchen`.
- Der Hinweis nutzt nur das volle Geburtsdatum, nicht den Jahrgang.
- Bestehende Personen und Treffer aus der Schnellsuche zeigen diesen Hinweis nicht.
- Die Update-SQL `0.3.2.sql` enthält keine Struktur- oder Personendatenänderung.

## 0.3.1 - 2026-05-08

### Baseline ohne alte Datenmigrationen

- Die Komponente wurde auf Version `0.3.1` gesetzt.
- Der Update-Ordner `admin/sql/updates/mysql` enthält ab jetzt nur noch `0.3.1.sql`.
- Alle alten Update-SQL-Dateien mit historischen Datenkorrekturen wurden aus dem Paket entfernt.
- `0.3.1.sql` enthält keine Datenänderung und dient nur als sauberer Baseline-Schnitt.
- Ab dieser Version werden Personen-/Bestandsdaten nicht mehr per Update-SQL verändert, außer es wird ausdrücklich beauftragt.
- Die Install-SQL bleibt für Neuinstallationen der vollständige aktuelle Grundbestand.

## 0.2.35 - 2026-05-08

### Nicht belegte Ausmarschiert-seit-Jahre gelöscht

- Die restlichen aus dem ersten X abgeleiteten `Ausmarschiert seit`-Jahre wurden entfernt.
- Gelöscht wurden `301` Jahre, bei denen die Original-Excel keinen Eintritt und kein eindeutiges Jubiläum enthält.
- `5` leere Excel-Fälle bleiben erhalten, weil sie durch die offizielle Ehrungs-PDF `Offizierskorps 2026 (Ehrungen).pdf` belegt sind.
- Die Update-SQL `0.2.35.sql` ist konservativ: sie löscht nur, wenn noch genau das alte, bekannte falsche Jahr in der DB steht.
- Alle Änderungen werden im Audit-Log dokumentiert und gelten auch für Test-Schattenkopien.
- Die Prüfliste liegt unter `dist/ausmarschiert_seit_loeschen_20260508.csv`.

## 0.2.34 - 2026-05-08

### Offizierskorps-Ehrungen 2026 nachgetragen

- Die PDF `Offizierskorps 2026 (Ehrungen).pdf` wurde ausgewertet.
- `19` Ehrungen für das Jahr `2026` wurden in die Jubiläumsfelder der Personen eingetragen.
- Die Namen aus der Datenbank bleiben maßgeblich; PDF-Schreibvarianten wurden nur zur Zuordnung genutzt.
- Bei `8` Personen wurde `Ausmarschiert seit` aus der offiziellen Ehrung korrigiert.
- Die Korrektur wird in der Update-SQL `0.2.34.sql` mit Audit-Log dokumentiert und gilt auch für Test-Schattenkopien.
- Eine Prüfliste liegt unter `dist/offizierskorps_2026_ehrungen_abgleich_20260508.csv`.

## 0.2.33 - 2026-05-08

### Ausmarschiert-seit aus Original-Excel korrigiert

- Die sicheren Abweichungen aus der Original-Excel wurden umgesetzt.
- `8` Personen wurden anhand der Excel-Spalte `Eintritt` korrigiert.
- `35` Personen wurden anhand eindeutiger Jubiläumsangaben rückgerechnet.
- Leere Excel-Eintritte ohne eindeutiges Jubiläum wurden nicht automatisch verändert.
- Widersprüchliche Jubiläumsangaben bleiben manuelle Prüffälle.
- Die alte Seed-Logik, die `Ausmarschiert seit` aus dem ersten X der Ausmarschhistorie ableitete, wurde entfernt.
- Die Update-SQL `0.2.33.sql` schreibt Audit-Log-Einträge und setzt die Korrekturen auch für Test-Schattenkopien.

## 0.2.32 - 2026-05-08

### Einschreibliste zurückgestellt und Rottliste angepasst

- Die Eingeschriebenenliste wurde funktional wieder auf den Stand von `0.2.28` zurückgesetzt.
- Normale Einschreiber können dort nicht mehr rottübergreifend filtern; diese Liste bleibt wieder auf den eigenen Arbeitsbereich begrenzt.
- Die rottübergreifende Personen-/Jubiläumsansicht bleibt als eigene View `peoplelist` bestehen.
- In der neuen Einschreiber-Rottliste sind Namen nicht mehr zusätzlich verlinkt.
- Die Personenakte wird dort nur noch über den Button `Personalakte` geöffnet.
- Die Update-SQL `0.2.32.sql` enthält keine Datenbankänderung.

## 0.2.31 - 2026-05-08

### Eigene Rottliste für Einschreiber

- Es gibt eine neue Frontend-View `peoplelist` als Rottliste für Einschreiber.
- Die Ansicht ist fachlich ähnlich zur Korporalansicht: oben Jubilare, darunter die Personenliste.
- Einschreiber können `Alle Rotts` oder jedes einzelne Rott auswählen; ohne Filter ist das eigene Rott vorausgewählt.
- Die Ansicht nutzt dieselbe Personen- und Jubiläumslogik wie die Korporalansicht, aber ohne Ehrungsbearbeitung.
- Die Startseitenkarte `Rottliste` führt jetzt auf diese neue Ansicht und nicht auf die historische Ausmarschliste.
- Die Menütyp-Sprachschlüssel wurden für `Rottliste` ergänzt.
- Die Update-SQL `0.2.31.sql` enthält keine Datenbankänderung.

## 0.2.30 - 2026-05-08

### Historische Rottliste für Einschreiber

- Einschreiber bekommen auf der Startseite eine eigene Karte `Rottliste`.
- Diese Karte führt zur Ausmarsch-/Rottliste und nicht zur Korporal- oder Jubiläumsansicht.
- In der historischen Rottliste können Einschreiber jetzt `Alle Rotts` oder jedes einzelne Rott auswählen.
- Die Vorauswahl bleibt das dem Joomla-Benutzer zugeordnete eigene Rott.
- Der Startseiten-Link nutzt beim Testbetrieb das Kalenderjahr des Events, nicht die technische Testjahr-ID.
- Die Update-SQL `0.2.30.sql` enthält keine Datenbankänderung.

## 0.2.29 - 2026-05-08

### Einschreiberliste mit Rott-Auswahl

- Die Frontend-Liste `Eingeschriebene` ist für Einschreiber jetzt rottübergreifend filterbar.
- Normale Einschreiber können `Alle Rotts` sowie jedes einzelne Rott auswählen.
- Wenn kein Filter gesetzt ist, wird weiterhin das eigene Rott vorausgewählt.
- Bei `Alle Rotts` wird eine Rott-Spalte eingeblendet.
- Spenden und Kassenwerte bleiben für normale Einschreiber auf das eigene Rott beschränkt.
- Die Update-SQL `0.2.29.sql` enthält keine Datenbankänderung.

## 0.2.28 - 2026-05-08

### Startseite: Rottansicht von Einschreibern getrennt

- Der Bereich `Rott und Personen` wird auf der Frontend-Startseite nicht mehr für normale Einschreiber angezeigt.
- Sichtbar bleibt dieser Bereich für Korporale, Rott-Offiziere, Gesamt-Offiziere und Admins.
- Die Korporal-/Jubiläumsansicht `view=corporal` ist zusätzlich serverseitig gegen reine Einschreiber gesperrt.
- Normale Einschreiber behalten weiterhin Einschreiben, Eingeschriebene, Nachfeier, Drucklisten und den aktuellen Stand.
- Die Rollenanzeige zeigt für Korporale jetzt `Korporal` statt der allgemeinen technischen Berechtigung `Rottansicht`.
- Die Update-SQL `0.2.28.sql` enthält keine Datenbankänderung.

## 0.2.27 - 2026-05-08

### Statistikseite gekürzt

- Der Startseiten-Button wurde aus der Statistikseite entfernt.
- Der Zusatztext `keine Personen- und Kassendaten` wurde aus der Kopfkachel entfernt.
- Die Pokalstatistik zeigt die Wettbewerbe jetzt in der Reihenfolge König, U21, Kaiserpokal, Gastpokal und danach Rottpokal.
- Die Update-SQL `0.2.27.sql` enthält keine Datenbankänderung.

## 0.2.26 - 2026-05-08

### Jubilare-Block in der Statistik verbessert

- Der Jubilare-Bereich der Frontend-Statistik wurde von einer kleinen Einzelkarte auf eine echte Jahresübersicht umgestellt.
- Die Gesamtzahl steht jetzt prominent oben.
- 40, 50, 60 und 70 Jahre werden als eigene Kacheln mit passendem Eintrittsjahr angezeigt.
- Die Darstellung bleibt mobile-first und nutzt auf kleinen Displays eine stabile zweispaltige Kachelansicht.
- Die Update-SQL `0.2.26.sql` enthält keine Datenbankänderung.

## 0.2.25 - 2026-05-08

### Statistik auf Echtbetrieb des aktuellen Jahres festgelegt

- Die Frontend-Statistik folgt nicht mehr dem Nutzer-Modus für Test- oder Echtbetrieb.
- Die Statistik lädt immer den `live`-Datensatz des aktuellen Kalenderjahres.
- Test-Event-IDs wie `11026` werden dadurch auf der Statistikseite nicht mehr ausgewertet.
- Jubiläen werden in der Statistik nur noch für das aktuelle Kalenderjahr gezählt, nicht für Folgejahre.
- Die Update-SQL `0.2.25.sql` enthält keine Datenbankänderung.

## 0.2.24 - 2026-05-08

### Frontend-Statistik

- Es gibt eine neue öffentliche Frontend-View `statistics`, die als normaler Joomla-Menüpunkt angelegt werden kann.
- Die Seite zeigt nur aggregierte Kennzahlen: Ausmarschierer, Rekruten, Jubilare und Pokalteilnehmer.
- Die Statistik trennt Echt- und Testbetrieb über das aktive Event und zeigt den Testbetrieb sichtbar an.
- Jubilare werden aus `Ausmarschiert seit` berechnet und für das laufende Jahr plus drei Folgejahre zusammengefasst.
- Die Rottübersicht zeigt Summen je Rott, ohne Personen-, Kassen- oder Spendendaten.
- Die Menütyp-Sprachschlüssel wurden im Backend ergänzt, damit die Joomla-Menüliste keine rohen `COM_...`-Konstanten mehr zeigt.
- Die Update-SQL `0.2.24.sql` enthält keine Datenbankänderung.

## 0.2.23 - 2026-05-08

### Speichern-Button CSS final priorisiert

- Der Speichern-Button der kompletten Jubiläums-/Rottliste hat jetzt eine eigene Klasse.
- Die Button-Breitenregel steht am Ende der CSS-Datei und greift damit nach allen Media-Queries und allgemeinen Button-Regeln.
- Die Aktionsspalte und ihre Buttons werden dort fest auf `10rem` gesetzt, damit `Speichern` nicht mehr abgeschnitten wird.
- Die Update-SQL `0.2.23.sql` enthält keine Datenbankänderung.

## 0.2.22 - 2026-05-08

### Jubiläumslisten-Aktion verbreitert

- Die neue Grid-Liste der kompletten Rottliste wurde beibehalten.
- Die rechte Aktionsspalte wurde breiter und als feste Spalte definiert.
- Buttons in dieser Spalte füllen ihre Breite jetzt explizit, damit `Speichern` nicht mehr abgeschnitten wird.
- Die Update-SQL `0.2.22.sql` enthält keine Datenbankänderung.

## 0.2.21 - 2026-05-08

### Komplette Rottliste neu aufgebaut

- Der untere Bereich `Komplette Rottliste` der Jubiläumsseite wurde nicht weiter korrigiert, sondern neu aufgebaut.
- Die alte Tabellenstruktur wurde durch eine eigene Grid-Liste ersetzt.
- Jede Zeile hat jetzt feste Bereiche für Name, Rott, Ausmarsch, Jubiläumsjahre und Aktionen.
- Die vier Jubiläumsjahre sind stabile Eingabefelder ohne Tabellenbreiten-Konflikte.
- `Personalakte` und `Speichern` stehen in einem eigenen Aktionsbereich und überlappen nicht mehr mit den Eingabefeldern.
- Die vorhandene fachliche Logik bleibt erhalten: Ehrungen bleiben als Hidden-Wert erhalten, Jubiläumsjahre werden über dieselbe Speicherroutine gepflegt.
- Die Update-SQL `0.2.21.sql` enthält keine Datenbankänderung.

## 0.2.20 - 2026-05-08

### Jubiläumsseite korrigiert

- Die komplette Jubiläums-/Rottliste wurde nach der letzten Aktionsspaltenänderung wieder stabilisiert.
- Die vier Jubiläumsjahre sind jetzt bewusst schmale Jahresfelder, weil dort nur vierstellige Jahreszahlen stehen.
- Die Aktionsspalte für `Personalakte` und `Speichern` hat eine feste Breite und kollidiert nicht mehr mit den Jahresfeldern.
- Die Einschreibseite wurde nicht verändert.
- Die Update-SQL `0.2.20.sql` enthält keine Datenbankänderung.

## 0.2.19 - 2026-05-08

### Einschreibkopf und Listenaktionen poliert

- Die Statistik im Kopf der Einschreibseite nutzt auf Desktop/FHD wieder mehr Breite, damit die Rottkarten weniger gedrängt wirken.
- Die Rekrutenanzeige in den kleinen Rottkarten wurde gekürzt (`Rekr.`), die Information bleibt je Rott sichtbar.
- In der kompletten Jubiläums-/Rottliste wurden `Personalakte` und `Speichern` in eine eigene Aktionsspalte gesetzt, damit die Buttons nicht mehr kollidieren.
- Die Update-SQL `0.2.19.sql` enthält keine Datenbankänderung.

## 0.2.18 - 2026-05-08

### Designkorrekturen Rekruten und Jubiläumsliste

- Rekruten werden in den Statistikblöcken jetzt mit korrekter Einzahl/Mehrzahl angezeigt (`1 Rekrut`, sonst `x Rekruten`).
- Die Rekruten-Zeile in der Einschreib-Kopfstatistik wurde gekürzt, damit sie auf Desktop/FHD stabiler in eine Zeile passt.
- In der kompletten Jubiläums-/Rottliste wurde das sichtbare Feld `Ehrungen` aus der kompakten Inline-Pflege entfernt.
- Stattdessen gibt es dort einen Button `Personalakte`, der direkt in die Personenakte führt.
- Der Speichern-Button in dieser kompakten Liste ist jetzt größer und mit Text sichtbar.
- Vorhandene Ehrungen bleiben beim Speichern im Hintergrund erhalten und werden nicht gelöscht.
- Die Update-SQL `0.2.18.sql` enthält keine Datenbankänderung.

## 0.2.17 - 2026-05-08

### Rekruten-Statistik

- Startseite, Einschreibseite, Eingeschriebenenliste und Admin-Dashboard zeigen jetzt kompakt die Anzahl der Rekruten.
- Auf der Einschreibseite wird die Rekrutenanzahl pro Rott und zusätzlich als Gesamtwert angezeigt.
- Die Eingeschriebenenliste zeigt die Rekruten als Zusatzinfo in der vorhandenen Einschreibungs-Kachel.
- Das Admin-Dashboard zeigt Rekruten im Einschreibungs-KPI und in der Rottübersicht ohne neue breite Tabellenspalte.
- Die Rekrutenlogik nutzt das Kalenderjahr des aktiven Festjahres, nicht die technische Testjahr-ID.
- Die Update-SQL `0.2.17.sql` enthält keine Datenbankänderung.

## 0.2.16 - 2026-05-08

### Uhrzeit-Anzeigen lokal korrigiert

- Gespeicherte UTC-Zeitstempel werden bei der Ausgabe jetzt explizit in die Benutzer-/Joomla-Zeitzone konvertiert; UTC/GMT-Fallback wird als `Europe/Berlin` behandelt.
- Korrigiert wurden die Erfassungszeiten in der Einschreibungsliste und in der Einschreibungsbearbeitung.
- Korrigiert wurden außerdem Admin-Dashboard-Zeiten für aktuelle Einschreibungen und letzte Änderungen.
- Das Audit-Log im Backend zeigt `created` jetzt ebenfalls lokal formatiert an.
- Die bereits lokal korrigierten Seitenstände bleiben erhalten; deren Fallback nutzt jetzt ebenfalls den lokalen DateTime-Service.
- Nach der Suche gibt es keine direkte `HTMLHelper::_('date', ..., 'H:i')`-Ausgabe mehr.
- Die Update-SQL `0.2.16.sql` enthält keine Datenbankänderung.

## 0.2.15 - 2026-05-07

### Live/Test-Trennung und Ausmarschliste

- Die Ausmarschliste filtert Personen jetzt nach Betriebsmodus: Im Echtbetrieb werden Testkopien (`test_event_year IS NOT NULL`) ausgeschlossen.
- Im Testbetrieb werden Testkopien des gewählten Testjahres bevorzugt; Live-Personen werden nur angezeigt, wenn für sie keine Testkopie existiert.
- Die Jahresauswahl der Ausmarschliste nutzt beim Testbetrieb das Kalenderjahr des Events, nicht die technische Test-Event-ID.
- Die Jubiläumsseite nutzt denselben Live/Test-Scope für Jubiläumsplanung und komplette Rottliste.
- Der Filter-Button der Ausmarschliste wurde als normaler Button `Anzeigen` mit fester Mindestbreite ausgerichtet.
- Die Update-SQL `0.2.15.sql` enthält keine Datenbankänderung.

## 0.2.14 - 2026-05-07

### Komplette Rottliste bleibt erhalten

- Die komplette Rottliste ist unterhalb der Jubiläumsplanung wieder sichtbar.
- Die Liste bleibt eine reine Jubiläums-/Ehrungsliste mit Name, aktuellem Rott, Ausmarsch-Info und Jubiläen/Ehrungen.
- Festdaten bleiben entfernt: keine Einschreibungen, Beiträge, Nachfeier, Schießen oder Rottpokal.
- Das Model lädt für die Rottliste nur noch jubiläumsrelevante Personendaten statt der früheren Festarbeitsdaten.
- Die Update-SQL `0.2.14.sql` enthält keine Datenbankänderung.

## 0.2.13 - 2026-05-07

### Reine Jubiläumsseite

- Die Jubiläumsseite zeigt keine Fest-Kennzahlen mehr: Einschreibungen, Beiträge und Rottpokal-Kacheln wurden entfernt.
- Die allgemeine Personen-/Rottliste unterhalb der Jubiläumsplanung wurde entfernt.
- Das Model lädt für diese Ansicht keine Einschreibungs-, Kassen-, Nachfeier-, Schieß- oder Rottpokal-Daten mehr.
- Sichtbar bleiben nur Jubiläumsplanung, Jubiläumskandidaten und die Prüfliste ohne `Ausmarschiert seit`.
- Die Update-SQL `0.2.13.sql` enthält keine Datenbankänderung.

## 0.2.12 - 2026-05-07

### Ehrungsjahr per Button

- In der Jubiläumsplanung wurde das sichtbare Eingabefeld für fehlende Ehrungsjahre entfernt.
- Stattdessen trägt der Button `Eintragen` das gewählte Jubiläumsjahr automatisch in das passende Feld ein, z. B. `anniversary_50 = 2027`.
- Die übrigen Jubiläumsfelder und Ehrungen werden weiterhin unverändert mitgesendet.
- Die Update-SQL `0.2.12.sql` enthält keine Datenbankänderung.

## 0.2.11 - 2026-05-07

### Ehrungsjahr direkt pflegen

- In der Jubiläumsplanung kann ein fehlendes Ehrungsjahr direkt in der Jubiläumszeile eingetragen werden.
- Das Eingabefeld ist mit dem gewählten Zieljahr vorbelegt, z. B. `2027`.
- Beim Speichern werden die übrigen Jubiläumsfelder und Ehrungen als Hidden-Werte mitgegeben, damit keine vorhandenen Daten überschrieben oder gelöscht werden.
- Nach dem Speichern bleibt die Ansicht auf demselben Festjahr, Jubiläumsjahr, Rott und Archivfilter.
- Die Update-SQL `0.2.11.sql` enthält keine Datenbankänderung.

## 0.2.10 - 2026-05-07

### Jubiläumsdarstellung

- Interne Scrollleisten in den Jubiläumsgruppen wurden entfernt; die Liste wächst wieder normal mit der Seite.
- Die Jubiläumstabellen überschreiben die globale Mindestbreite der Arbeitslisten, damit keine horizontalen Scrollbalken entstehen.
- Das kompakte Formular für Jubiläen/Ehrungen in der Personenliste wurde in der Breite begrenzt, damit der Speichern-Button nicht mehr angeschnitten wird.
- Die Update-SQL `0.2.10.sql` enthält keine Datenbankänderung.

## 0.2.9 - 2026-05-07

### Rottliste und Jubiläumsstatus

- Die Jubiläumsblöcke werden jetzt untereinander angezeigt, nicht mehr als 2x2-Kachel.
- Die Rottliste wurde von Festarbeits-Spalten bereinigt: Schiebenscheeten, Betrag, Nachfeier, Schießen und Rottpokal sind dort nicht mehr sichtbar.
- Die Statuslabels wurden ausgeschrieben: `Ehrungsjahr eingetragen` bedeutet, dass das passende 40/50/60/70-Jahr bereits im Personenfeld gepflegt ist; `Ehrungsjahr fehlt` bedeutet, dass die Person rechnerisch ein Jubiläum hat, das Ehrungsjahr aber noch nicht eingetragen wurde.
- Die Update-SQL `0.2.9.sql` enthält keine Datenbankänderung.

## 0.2.8 - 2026-05-07

### Jubiläumsplanung

- Die Rott-/Korporalansicht plant Jubiläen jetzt unabhängig von aktuellen Einschreibungen.
- Als Quelle gilt ausschließlich das manuell gepflegte Feld `Ausmarschiert seit` (`marched_since_year`), nicht die Ausmarschhistorie und nicht die Einschreibung.
- Das Jubiläumsjahr ist als reine Jahreszahl wählbar: aktuelles Systemjahr und die nächsten drei Jahre.
- Standardmäßig wird das kommende Jahr angezeigt, damit der Korporal direkt die nächste Planung sieht.
- Die Ansicht gruppiert die Personen nach 40, 50, 60 und 70 Jahren und zeigt zusätzlich Personen ohne gepflegtes `Ausmarschiert seit` als Prüfliste.
- Die Offiziersansicht nutzt dieselbe Jubiläumsplanung, aber ohne Bearbeitungsrechte.
- Die Update-SQL `0.2.8.sql` enthält keine Datenbankänderung.

## 0.2.7 - 2026-05-07

### Finale bestätigte Jahrgänge

- Aus der offenen Restliste wurden 11 weitere Jahrgänge nach manueller Bestätigung übernommen.
- Mehrfachfälle wurden konkret entschieden: `Bitter, Paul = 1961` und `Bunzel, Dieter jun. = 1959`.
- Die übrigen eindeutigen Kandidaten wurden wie geprüft übernommen: Collmann Martin, Hesse Theo, Marsbruch Werner, Meyer Keno, Napp Andre, Peukert Norbert, Platzek Tim, Stiller Klaus und Wilke Theo.
- Bei Meyer Keno wurde wegen U21 zusätzlich das volle Geburtsdatum `2006-07-24` gesetzt.
- Daraus folgende Wohnort-/Wettbewerbskorrekturen wurden für Live- und Testbetrieb 2026/11026 in Registrierungen mitgezogen.
- Aktive Personen ohne Jahrgang sinken dadurch von 92 auf 81.
- Die Update-SQL `0.2.7.sql` schreibt Audit-Log-Einträge und nutzt den internen Notizcode `FJG/260507`.
- Import-CSV, Install-SQL, Seed-SQL und das separate Vollimport-SQL in `dist` wurden nachgezogen.

## 0.2.6 - 2026-05-07

### Sichere Namenskorrekturen

- Die komplette Import-/DB-Grundlage wurde gegen die aktive Melderegisterliste auf sichere Namens-Schreibfehler geprüft.
- Übernommen werden nur eindeutige Treffer mit passendem Jahrgang und eindeutiger Personenidentität.
- Bindestrich- und Mehrfachvornamen werden nicht automatisch ausgeschrieben; gebräuchliche DB-Vornamen wie `Stefan` statt `Jan-Stefan` bleiben bestehen.
- Vorname-Schreibfehler werden korrigiert, wenn der Melderegister-Rufname ein einfacher eindeutiger Name ist, z. B. `Rene -> René` und `Andre -> André`.
- Ergebnis: 24 sichere Namenskorrekturen, davon 20 Nachnamen und 4 Vornamen.
- Ein mehrdeutiger Fall (`Brandt, Jürgen` mit Kandidaten `Brand, Jürgen` und `Brandt, Jürgen`) bleibt in der Prüfliste und wird nicht übernommen.
- Die Update-SQL `0.2.6.sql` schreibt Audit-Log-Einträge und nutzt den internen Notizcode `NPK/260507`.
- Import-CSV, Install-SQL, Seed-SQL und das separate Vollimport-SQL in `dist` wurden nachgezogen, damit Live- und Testdaten konsistent neu aufgebaut werden können.

## 0.2.5 - 2026-05-07

### Manuell bestätigte A-Prüffälle

- Aus der erweiterten manuellen Prüfliste wurden nur die vom Admin bestätigten Priorität-A-Fälle mit echter Datenänderung übernommen.
- 35 A-Zeilen hätten eine Datenänderung ausgelöst; 21 werden übernommen, 14 werden bewusst nicht übernommen.
- Nicht übernommen werden die genannten Mehrfach-/Unsicherheitsfälle zu Meyer Stefan, Mahlstedt Jürgen, Meyer Helmut, Meyer Andreas, Hübner Michael und Bahrs Christian.
- Bei Horstmann Werner gibt es nur eine Rottlisten-Person; der vorhandene Rott-II-Fall mit Wettbewerb `2` bekommt Jahrgang `1952`. Der Melderegistertreffer `1953 / Klein Ippener` wird nicht übernommen und es wird keine zweite Person angelegt.
- Übernommen werden Jahrgänge, U21-Geburtsdatum, Wohnortkorrekturen und daraus folgende Wettbewerbskorrekturen.
- Änderungen laufen für Live- und Testbetrieb über `live_participant_id` und betreffen 2026/11026 in Registrierungen und Schießeinträgen.
- Import-CSV, Install-SQL, Seed-SQL und das separate Vollimport-SQL in `dist` wurden nachgezogen, damit Testdaten nach einem Neuaufbau denselben Stand haben.
- Personen- und Einschreib-Notizen erhalten nur interne Pflegecodes wie `MPA/260507 WO+4>3`.
- Die Update-SQL `0.2.5.sql` schreibt Audit-Log-Einträge für Personen, Registrierungen und Schießeinträge.

## 0.2.4 - 2026-05-07

### Wettbewerbskorrektur Wohnort und U21

- Die sichere Wohnort-/Altersprüfung wurde in Wettbewerbskorrekturen umgesetzt.
- 78 Personen werden korrigiert: 21x `2 -> 3`, 22x `4 -> 2`, 35x `4 -> 3`.
- Es gibt keine sicheren Fälle `3 -> 2`; historische Excel-Werte `ALT3` werden nicht als aktueller Gastpokal gewertet.
- U21 wird ebenfalls berücksichtigt: Harpstedter unter 21 bleiben bzw. werden `4`, Nicht-Harpstedter unter 21 werden `3`.
- Die Update-SQL `0.2.4.sql` aktualisiert Live- und Testbetrieb für 2026/11026 in Registrierungen und Schießeinträgen.
- Testkopien werden über `live_participant_id` mitgezogen, damit Testdaten nach dem Zurücksetzen dieselbe Korrektur erhalten.
- Personen- und Einschreib-Notizen erhalten nur interne Pflegecodes wie `WPK/260507 4>2`; kein Klartext-Hinweis auf die externe Prüfliste.
- Änderungen an Personen-Notizen, Registrierungen und Schießeinträgen werden im Audit-Log dokumentiert.
- Die Import-CSV `dist/rottlisten_2025_import_personen.csv` wurde ebenfalls neu geschrieben, damit frische Installationen und Testbestände denselben Stand nutzen.

### Manuelle Prüfliste Melderegister

- Zusätzlich wurde eine bewusst weniger konservative, rein manuelle Prüfliste erzeugt.
- Die Liste verändert keine DB- oder Importdaten.
- Sichere bereits übernommene Treffer werden ausgeblendet; geprüft werden nur offene Kandidaten.
- Die Trefferlogik lässt unter anderem Teil-Vornamen, sehr ähnliche Nachnamen und Jahrgangskonflikte zu.
- Die CSV enthält eine leere Entscheidungsspalte sowie Priorität, Score, Prüfgrund, Melderegister-Kandidat und Vorschläge für Jahrgang, Wohnort, U21-Geburtsdatum und Wettbewerb.
- Ergebnis: 138 Prüfreihen, davon 57 Priorität A, 21 Priorität B und 60 Priorität C.

## 0.2.3 - 2026-05-07

### Geburtsjahr und Geburtsdatum

- Die aktive Melderegisterliste `20260507_03458008_stichtagsliste_1R0CQA.csv` wurde konservativ gegen die Rottlisten-Personen abgeglichen.
- Automatisch übernommen werden nur echte Befunde: normalisierter Nachname und exakt passender Rufname oder exakt passende Vornamen. Unscharfe Treffer werden nicht übernommen.
- 525 sichere Treffer wurden erkannt; davon bestätigen 400 vorhandene Jahrgänge und 125 ergänzen fehlende Jahrgänge.
- Für 13 U21-relevante Harpstedter wird zusätzlich das volle Geburtsdatum gespeichert; sonst wird nur der Jahrgang gepflegt.
- 54 unsichere Kandidaten liegen zur Prüfung in `dist/melderegister_geburtsdaten_pruefen_20260507.csv` und werden nicht automatisch übernommen.
- Wohnort wird ohne Straßenadresse gesetzt: Flecken Harpstedt bleibt `Harpstedt`; sonst wird der Ortsteil genutzt, wenn vorhanden, ansonsten die Gemeinde.
- Personen-Notizen erhalten bei tatsächlicher Datenänderung nur den internen Pflegecode `SDP/260507`, keinen Klartext-Hinweis auf die Quelle.
- Die Update-SQL `0.2.3.sql` schreibt Audit-Log-Einträge, damit die Änderung widerrufen werden kann.

## 0.2.2 - 2026-05-07

### Verstorbenen-Abgleich Melderegister

- Die Archiv-/Verstorbenenliste aus `Melderegister/20260507_03458008_stichtagsliste_1TM9SL.csv` wurde gegen die Rottlisten-Personen abgeglichen.
- Trefferregel für automatische Übernahme: normalisierter Nachname, Rufname/Vorname und Geburtsjahr müssen eindeutig passen.
- 25 sichere Treffer wurden erkannt; 9 davon waren bereits als verstorben markiert, 16 werden neu als `is_deceased = 1` gesetzt.
- 7 unsichere Kandidaten werden nicht automatisch übernommen und liegen als Prüfliste in `dist/melderegister_verstorbene_pruefen_20260507.csv`.
- Die 7 Prüffälle wurden anschließend manuell als negativ bewertet und werden nicht übernommen; die Entscheidung liegt in `dist/melderegister_verstorbene_pruefen_20260507_negativ.csv`.
- Adressdaten aus dem Melderegister werden nicht in die Schiebenscheeten-Datenbank übernommen.
- Die Update-SQL `0.2.2.sql` schreibt vor der Änderung Audit-Log-Einträge, damit die Markierung widerrufen werden kann.

## 0.2.1 - 2026-05-07

### Nachfeier

- `Ausmarschiert seit` ist jetzt auch in der Nachfeier bei neuen und bestehenden Personen sichtbar.
- Änderungen aus der Nachfeier werden als manuelle Stammdatenänderung in `#__schiebenscheeten_participants.marched_since_year` gespeichert.
- Der Personenakte-Link wurde aus der Nachfeier-Auswahl entfernt.

## 0.2.0 - 2026-05-07

### Ausmarschiert seit

- `Ausmarschiert seit` ist fest als manuell gepflegtes Stammdatenfeld definiert.
- Das Feld liegt in der Datenbank in `#__schiebenscheeten_participants.marched_since_year`.
- Routinen dürfen dieses Feld nicht mehr aus Einschreibungen, Ausmarschhistorie, Testkopien oder Schieß-/Listenlogik berechnen.
- Historien-Einträge dürfen weiterhin in `#__schiebenscheeten_march_history` erzeugt, ergänzt oder gelöscht werden, ändern aber nicht automatisch `marched_since_year`.
- Beim Einschreiben steht `Ausmarschiert seit` im Pflichtdatenblock und kann dort manuell korrigiert werden.
- In der Personenakte steht `Ausmarschiert seit` ebenfalls im Pflichtdatenblock.
- Im Backend-Personenformular steht `Ausmarschiert seit` als eigenes Eingabefeld im oberen Stammdatenbereich.

### Einschreibseite

- Die Personenakte-Verlinkung wurde aus der Einschreibseite entfernt, weil sie durch Joomla/Astroid-Routing mehrfach falsche Ziel-URLs erzeugt hat.
- Korrekturen an Personendaten sollen weiterhin über die Listen-/Personenansichten erfolgen.

### Update-SQL

- Frühere Update-SQLs, die `marched_since_year` aus Registrierungen oder Ausmarschhistorie befüllt haben, wurden entschärft.
- `0.1.80.sql`, `0.1.81.sql` und `0.2.0.sql` führen keine automatische Datenänderung an `marched_since_year` durch.

### Frische Installation

- Version `0.2.0` ist als frische Installationsversion vorbereitet.
- Die Install-SQL enthält `marched_since_year` weiterhin als Importwert aus der Excel-/CSV-Grundlage.
