-- Update 0.7.27: Historie für Offiziere und Korporale

-- 1. Echtbetrieb-Tabelle erweitern, um Daten bei Löschungen von Teilnehmern zu sichern
ALTER TABLE `#__schiebenscheeten_event_officers`
ADD COLUMN `firstname` varchar(150) DEFAULT NULL AFTER `officer_rank_title`,
ADD COLUMN `lastname` varchar(150) DEFAULT NULL AFTER `firstname`,
ADD COLUMN `rott_id` tinyint unsigned DEFAULT NULL AFTER `lastname`;

-- 2. Bestehende historische Echtbetrieb-Daten aus der participants-Tabelle rüberkopieren (sichert den aktuellen Stand)
UPDATE `#__schiebenscheeten_event_officers` eo
JOIN `#__schiebenscheeten_participants` p ON eo.participant_id = p.id
SET eo.firstname = p.firstname,
    eo.lastname = p.lastname,
    eo.rott_id = p.current_rott_id;

-- 3. Neue autarke Tabelle für die rückwirkende Pflege der Historie ("Geschichtsbuch")
CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_historic_officers` (
    `id` int unsigned NOT NULL AUTO_INCREMENT,
    `status_code` char(1) NOT NULL DEFAULT 'O', -- 'O' = Offizier, 'K' = Korporal
    `firstname` varchar(150) NOT NULL,
    `lastname` varchar(150) NOT NULL,
    `rott_id` tinyint unsigned DEFAULT NULL,
    `history_json` text DEFAULT NULL, -- Speichert Zeiträume als JSON, z.B. [{"start_year":1950, "end_year":1960, "rank":"Leutnant"}]
    `created` datetime NOT NULL,
    `created_by` int unsigned NOT NULL DEFAULT 0,
    `modified` datetime DEFAULT NULL,
    `modified_by` int unsigned NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;
