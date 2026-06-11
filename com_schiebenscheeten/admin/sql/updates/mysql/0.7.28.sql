ALTER TABLE `#__schiebenscheeten_event_officers` ADD COLUMN `firstname` varchar(150) DEFAULT NULL AFTER `officer_rank_title`;
ALTER TABLE `#__schiebenscheeten_event_officers` ADD COLUMN `lastname` varchar(150) DEFAULT NULL AFTER `firstname`;
ALTER TABLE `#__schiebenscheeten_event_officers` ADD COLUMN `rott_id` tinyint unsigned DEFAULT NULL AFTER `lastname`;

UPDATE `#__schiebenscheeten_event_officers` eo
JOIN `#__schiebenscheeten_participants` p ON eo.participant_id = p.id
SET eo.firstname = p.firstname,
    eo.lastname = p.lastname,
    eo.rott_id = p.current_rott_id;

CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_historic_officers` (
    `id` int unsigned NOT NULL AUTO_INCREMENT,
    `status_code` char(1) NOT NULL DEFAULT 'O',
    `firstname` varchar(150) NOT NULL,
    `lastname` varchar(150) NOT NULL,
    `rott_id` tinyint unsigned DEFAULT NULL,
    `history_json` text DEFAULT NULL,
    `created` datetime NOT NULL,
    `created_by` int unsigned NOT NULL DEFAULT 0,
    `modified` datetime DEFAULT NULL,
    `modified_by` int unsigned NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;