CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_schedules` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `event_year` smallint unsigned NOT NULL,
  `schedule_type` varchar(20) NOT NULL DEFAULT 'adult',
  `day_title` varchar(100) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text,
  `ordering` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_event_type` (`event_year`, `schedule_type`),
  CONSTRAINT `fk_schiebenscheeten_schedules_event` FOREIGN KEY (`event_year`) REFERENCES `#__schiebenscheeten_events` (`event_year`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;
