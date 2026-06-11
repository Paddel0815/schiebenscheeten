CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_einstellungen` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `einstellung_schluessel` varchar(255) NOT NULL,
    `einstellung_wert` text NOT NULL,
    `einstellung_gruppe` varchar(255) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_schluessel` (`einstellung_schluessel`),
    KEY `idx_gruppe` (`einstellung_gruppe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `#__schiebenscheeten_einstellungen` (`einstellung_schluessel`, `einstellung_wert`, `einstellung_gruppe`) VALUES
('countdown_ziel_datum', '2026-05-24 15:00:00', 'countdown'),
('countdown_vorher_text', 'Noch so lange bis zum Schützenfest:', 'countdown'),
('countdown_ablauf_text', 'Das Schützenfest ist in vollem Gange!', 'countdown');

-- Korrektur des Primary Keys, um multiple Rollen pro Benutzer/Rott zu erlauben
ALTER TABLE `#__schiebenscheeten_user_rotts` DROP PRIMARY KEY, ADD PRIMARY KEY (`user_id`, `rott_id`, `role_code`);
