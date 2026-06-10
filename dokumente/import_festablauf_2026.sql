-- Festablauf 2026 Import Skript
-- Löscht vorherige Einträge für 2026, falls vorhanden
DELETE FROM `#__schiebenscheeten_schedules` WHERE `event_year` = 2026;

-- MONTAG (Kinderschützenfest)
INSERT INTO `#__schiebenscheeten_schedules` (`event_year`, `schedule_type`, `day_title`, `start_time`, `end_time`, `title`, `location`, `description`, `ordering`) VALUES
(2026, 'child', 'montag', '08:00:00', NULL, 'Die Trommler laden ab Marktplatz zum Schiebenscheeten ein', 'Marktplatz', '', 1),
(2026, 'child', 'montag', '13:00:00', NULL, 'Treffen beim ehemaligen Druckhaus Lampe', 'Lange Straße 23', '', 2),
(2026, 'child', 'montag', '13:20:00', NULL, 'Abmarsch zur Kinderkönigin Mayra Lux', '', '', 3),
(2026, 'child', 'montag', '13:30:00', NULL, 'Sammeln der anderen drei Rotts und Bürgerschützen', 'Marktplatz', 'Kinder und Jugendliche der anderen drei Rotts und Bürgerschützen sammeln sich auf dem Marktplatz', 4),
(2026, 'child', 'montag', '14:20:00', NULL, 'Ankunft der Kinderkönigin auf dem Marktplatz', 'Marktplatz', '', 5),
(2026, 'child', 'montag', '14:30:00', NULL, 'Abmarsch zum Festplatz', '', 'mit traditionellem Stopp am Papagoyenbrink und Eis für die Kinder', 6),
(2026, 'child', 'montag', '15:00:00', NULL, 'Beginn der Schießwettbewerbe', 'Festplatz', '8-15 Jahre: Kinderkönigs- und Pokalschießen mit dem Lichtpunktgewehr. 16-17 Jahre: Jugendpokal mit dem Luftgewehr. Rottpokal.', 7),
(2026, 'child', 'montag', '15:15:00', NULL, 'Kinder-Aktionen auf dem Freigelände', 'Freigelände', 'Darten für Jugendliche (10-17 Jahre – Preise 30 €, 20 € und 10 €), Darten für Erwachsene (ohne Preise), Kaffee und Kuchen am Koems-Saal', 8),
(2026, 'child', 'montag', '16:30:00', NULL, 'Konzert der Prager', 'Festplatz', '', 9),
(2026, 'child', 'montag', '18:00:00', NULL, 'Krönung der neuen Kinderkönigin / des neuen Kinderkönigs', 'Festplatz', 'Im Anschluss wird durchgestartet: Party mit DJ ERNESTO', 10),
(2026, 'child', 'montag', '21:30:00', NULL, 'Aufmarsch der Trommler', 'Festplatz', '', 11);

-- DIENSTAG (Bürgerschützenfest)
INSERT INTO `#__schiebenscheeten_schedules` (`event_year`, `schedule_type`, `day_title`, `start_time`, `end_time`, `title`, `location`, `description`, `ordering`) VALUES
(2026, 'adult', 'dienstag', '06:00:00', NULL, 'Wecken durch die Trommler', '', '', 12),
(2026, 'adult', 'dienstag', '08:00:00', NULL, 'Die Prager spielen beim Oberst', 'Redekerweg 7', 'Hartmut Bahrs. Danach Abmarsch zum Amtshof und zum Fähnrich Stefan Schötschel', 13),
(2026, 'adult', 'dienstag', '09:00:00', NULL, 'Einschreiben der Bürgerschützen', 'Rottlokale', 'I. Rott: Wasserburg, Amtsfreiheit | II. Rott: Ehem. Druckhaus Lampe, Lange Str. 23 | III. Rott: Haus Hellbusch, Lindenstraße | IV. Rott: Haus Fassauer, Heinrich-Böll-Straße', 14),
(2026, 'adult', 'dienstag', '10:45:00', NULL, 'Bataillonsappell mit Festrede und Ehrungen', 'Marktplatz', 'Eintreffen aller Beteiligten auf dem Marktplatz', 15),
(2026, 'adult', 'dienstag', '11:15:00', NULL, 'Abholung des Bürgerschützenkönigs', 'de-Vries-Ring 14', 'Felix Rohde', 16),
(2026, 'adult', 'dienstag', '12:15:00', NULL, 'Festumzug durch den Flecken', 'Zum Schützenplatz', '', 17),
(2026, 'adult', 'dienstag', '13:00:00', NULL, 'Bürgeressen auf dem Koems für alle', 'Koems', '', 18),
(2026, 'adult', 'dienstag', '13:30:00', NULL, 'Erste Wache und Beginn der Schießwettbewerbe', 'Schießstand', '', 19),
(2026, 'adult', 'dienstag', '14:30:00', NULL, 'Damen-Team-Cup-Schießen und Gastkönigsschießen', 'Schießstand', '', 20),
(2026, 'adult', 'dienstag', '15:00:00', NULL, 'Hüttendisco mit DJ TODDY', 'Koems', '', 21),
(2026, 'adult', 'dienstag', '18:30:00', NULL, 'Umschießen', 'Schießstand', '', 22),
(2026, 'adult', 'dienstag', '20:00:00', NULL, 'Krönung des neuen Bürgerschützenkönigs', 'Festplatz', 'Danach geht die Post ab: Schiebenscheeten-Party mit DJ TODDY', 23);

-- MITTWOCH (Königsscheibe aufhängen)
INSERT INTO `#__schiebenscheeten_schedules` (`event_year`, `schedule_type`, `day_title`, `start_time`, `end_time`, `title`, `location`, `description`, `ordering`) VALUES
(2026, 'adult', 'mittwoch', '19:45:00', NULL, 'Antreten des Königsrotts', 'Rottlokal', 'zum Aufhängen der Königsscheibe', 24),
(2026, 'adult', 'mittwoch', '22:00:00', NULL, 'Abmarsch vom neuen König', '', '', 25);

-- FREITAG (Kinderkönigsscheibe aufhängen)
INSERT INTO `#__schiebenscheeten_schedules` (`event_year`, `schedule_type`, `day_title`, `start_time`, `end_time`, `title`, `location`, `description`, `ordering`) VALUES
(2026, 'child', 'freitag', '19:00:00', NULL, 'Aufhängen der Kinderkönigsscheibe', 'Kinderkönigsrott', '', 26),
(2026, 'child', 'freitag', '20:15:00', NULL, 'Abmarsch vom neuen Kinderkönig/in', '', '', 27);

-- SAMSTAG (Nachfeier)
INSERT INTO `#__schiebenscheeten_schedules` (`event_year`, `schedule_type`, `day_title`, `start_time`, `end_time`, `title`, `location`, `description`, `ordering`) VALUES
(2026, 'adult', 'samstag', '15:00:00', NULL, 'Anmelden der Festteilnehmer', 'Rottlokale', '', 28),
(2026, 'adult', 'samstag', '16:00:00', NULL, 'Abmarsch IV. Rott zusammen mit den Pragern', '', 'Abholung der weiteren Rotts, Umzug zum Festplatz am Koems', 29),
(2026, 'adult', 'samstag', '17:00:00', NULL, 'Beginn der gemeinsamen Nachfeier im Koems', 'Koems', '', 30),
(2026, 'adult', 'samstag', '20:00:00', NULL, 'Schiebenscheeten Finale', 'Koems', '', 31);
