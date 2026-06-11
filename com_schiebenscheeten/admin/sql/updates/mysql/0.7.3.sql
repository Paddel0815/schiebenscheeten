CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_strassen` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `rott_id` tinyint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_name` (`name`),
  KEY `idx_rott` (`rott_id`),
  CONSTRAINT `fk_schiebenscheeten_strassen_rott` FOREIGN KEY (`rott_id`) REFERENCES `#__schiebenscheeten_rotts` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `#__schiebenscheeten_rotts` ADD COLUMN `geojson_polygon` MEDIUMTEXT DEFAULT NULL;
