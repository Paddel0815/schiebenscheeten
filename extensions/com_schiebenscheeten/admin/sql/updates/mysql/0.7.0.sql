CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_event_officers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `event_year` int unsigned NOT NULL,
  `participant_id` int unsigned NOT NULL,
  `status_code` varchar(1) NOT NULL DEFAULT 'B',
  `officer_order` int unsigned DEFAULT NULL,
  `officer_rank_title` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_event_participant` (`event_year`, `participant_id`),
  KEY `idx_event_year` (`event_year`),
  KEY `idx_participant_id` (`participant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;

INSERT INTO `#__schiebenscheeten_event_officers` (`event_year`, `participant_id`, `status_code`, `officer_order`, `officer_rank_title`)
SELECT e.event_year, p.id, p.status_code, p.officer_order, p.officer_rank_title
FROM `#__schiebenscheeten_participants` p
CROSS JOIN (SELECT event_year FROM `#__schiebenscheeten_events` WHERE is_active = 1 LIMIT 1) e
WHERE p.status_code IN ('O', 'K') AND p.test_event_year IS NULL
ON DUPLICATE KEY UPDATE 
  status_code = VALUES(status_code),
  officer_order = VALUES(officer_order),
  officer_rank_title = VALUES(officer_rank_title);
