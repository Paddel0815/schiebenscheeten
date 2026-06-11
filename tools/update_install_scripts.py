install_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\install.mysql.utf8.sql'
uninstall_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\uninstall.mysql.utf8.sql'

tables = """
CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_addresses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `street` varchar(255) NOT NULL,
  `housenumber` varchar(50) NOT NULL,
  `lat` decimal(10,8) NOT NULL,
  `lon` decimal(11,8) NOT NULL,
  `rott_id` int(11) unsigned DEFAULT NULL,
  `polygon_id` int(11) unsigned DEFAULT NULL,
  `manual_override` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_rott_id` (`rott_id`),
  KEY `idx_street` (`street`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_rott_polygons` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `rott_id` int(11) unsigned NOT NULL,
  `geojson` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rott_id` (`rott_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;
"""

drops = """
DROP TABLE IF EXISTS `#__schiebenscheeten_addresses`;
DROP TABLE IF EXISTS `#__schiebenscheeten_rott_polygons`;
"""

with open(install_path, 'a', encoding='utf-8') as f:
    f.write("\n" + tables + "\n")
    
with open(uninstall_path, 'a', encoding='utf-8') as f:
    f.write("\n" + drops + "\n")

print("Added to install and uninstall scripts")
