CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_rank_history` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `participant_id` int unsigned NOT NULL,
  `event_year` smallint unsigned NOT NULL,
  `action` varchar(50) NOT NULL,
  `rank_title` varchar(100) DEFAULT NULL,
  `role_title` varchar(100) DEFAULT NULL,
  `action_date` date NOT NULL,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_participant` (`participant_id`),
  KEY `idx_event` (`event_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;
