-- Update für 0.7.4: Ehrentafeln & Medien

-- Neue Felder für Erwachsene (Medien-URLs)
ALTER TABLE `#__schiebenscheeten_participants` 
ADD COLUMN `portrait_url` varchar(255) DEFAULT NULL AFTER `honors`,
ADD COLUMN `plaque_front_url` varchar(255) DEFAULT NULL AFTER `portrait_url`,
ADD COLUMN `plaque_back_url` varchar(255) DEFAULT NULL AFTER `plaque_front_url`;

-- Neue Tabelle für Kinderkönige
CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_child_kings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `king_year` smallint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `portrait_url` varchar(255) DEFAULT NULL,
  `plaque_front_url` varchar(255) DEFAULT NULL,
  `plaque_back_url` varchar(255) DEFAULT NULL,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_year` (`king_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dummy-Kinderkönig für 2025 einfügen
INSERT IGNORE INTO `#__schiebenscheeten_child_kings` (`king_year`, `name`) VALUES
(2025, 'Max Mustermann (Junior)');


-- AUTO-GENERATED PDF IMPORTS --
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wortmann', 'Harm', 1, 1668, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Brinkmann', 'Gerd', 1, 1707, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Lehmkuhl', 'Dietrich', 1, 1708, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Barlage', 'Tönnies', 1, 1709, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Barlage', 'Christ. Herm.', 1, 1746, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Krüger', 'Dietrich', 1, 1778, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Sparkuhl', 'Christian', 1, 1782, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pestrup', 'H.', 1, 1783, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Seelmann', 'Wilhelm', 1, 1785, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Meyer', 'Hinrich, Detlef', 1, 1787, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pestrup', 'Hinrich', 1, 1791, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Berger', 'Conrad', 1, 1797, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Niemann', 'Carsten', 1, 1799, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bödeker', 'F. L.', 1, 1802, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Neuhaus', 'Joh. Dietr.', 1, 1811, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ellinghausen', 'H.', 1, 1814, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Kunst', 'J. H.', 1, 1822, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Reiners', 'J. D.', 1, 1828, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bahrs', 'Wilhelm', 1, 1830, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Grote', 'Heinrich', 1, 1833, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Lehmann', 'Wilhelm', 1, 1836, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Müller', 'Heinrich', 1, 1839, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bade', 'Joh. Wilh. Fried.', 1, 1841, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pestrup', 'J. H.', 1, 1843, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Timmermann', 'J. H.', 1, 1846, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wöbse', 'J. H.', 1, 1848, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Barlage', 'J. E.', 1, 1849, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Althaus', 'H. F. W.', 1, 1850, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Horstmann', 'Friedrich', 1, 1851, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pestrup', 'J. W. B.', 1, 1852, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schröder', 'Heinrich', 1, 1853, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Meyer', 'H.', 1, 1854, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Horstmann', 'Christoph', 1, 1855, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Horstmann', 'Hermann', 1, 1857, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bückmann', 'Bernd', 1, 1858, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Stolze', 'Fritz', 1, 1860, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Timmermann', 'J. K.', 1, 1861, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Huntemann', 'Joh. Herm.', 1, 1862, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Stolze', 'Fritz', 1, 1863, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schwiering', 'C. F. W.', 1, 1865, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ploghöft', 'Friedrich', 1, 1866, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schweers', 'Friedrich', 1, 1867, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Barlage', 'J. L.', 1, 1869, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Duveneck', 'H. B.', 1, 1870, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Huntemann', 'J. H.', 1, 1871, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schröder', 'D. H.', 1, 1872, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Brinkmann', 'Dietrich', 1, 1873, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Würdemann', 'Dietrich', 1, 1874, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Niemann', 'F. D.', 1, 1875, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Würdemann', 'Dietrich', 1, 1876, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Würdemann', 'Dietrich', 1, 1877, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schäfer', 'G.', 1, 1878, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Nonnenkamp', 'F.', 1, 1880, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Nonnenkamp', 'F.', 1, 1881, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ranke', 'August', 1, 1882, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ranke', 'August', 1, 1883, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bockhorst', 'Heinrich', 1, 1884, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Georg', 'Georg', 1, 1885, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Nonnenkamp', 'F.', 1, 1886, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bahrs', 'Fr.', 1, 1887, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pestrup', 'H. H.', 1, 1888, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Beuke', 'Hermann', 1, 1889, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Würdemann', 'Dietrich', 1, 1890, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Duvenekk', 'Wilhelm', 1, 1891, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Leideck', 'B.', 1, 1892, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Stolze', 'Fritz', 1, 1893, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hoffmeyer', 'Heinrich', 1, 1894, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schütte', 'H.', 1, 1895, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Duveneck', 'D.', 1, 1896, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Horstmann', 'H.', 1, 1897, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Menke', 'Heinrich', 1, 1898, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wulferding', 'H.', 1, 1899, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pestrup', 'Johann', 1, 1900, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Niemann', 'H.', 1, 1901, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Mahlstedt', 'Chr.', 1, 1902, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Thöle', 'Friedrich', 1, 1903, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Peters', 'Johann', 1, 1904, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schröder', 'Friedrich', 1, 1905, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Stolze', 'Christel', 1, 1906, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Borchers', 'Friedrich', 1, 1907, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hasselmann', 'Heinrich', 1, 1908, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ranke', 'Heinrich', 1, 1909, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Kracke', 'Heinrich', 1, 1910, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Gerke', 'Heinrich', 1, 1911, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Knoop', 'Heinrich', 1, 1912, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hoffmeyer', 'Heinrich', 1, 1913, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hillmann', 'Heinrich', 1, 1914, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Heine', 'Albert', 1, 1920, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Müller', 'Georg', 1, 1921, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schröder', 'Theodor', 1, 1922, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bahrs', 'Cord', 1, 1923, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hartmann', 'Heinrich', 1, 1924, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Braun', 'Friedrich', 1, 1925, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Horstmann', 'Hermann', 1, 1926, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Burdorf', 'Heinrich', 1, 1927, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Poppe', 'Heinrich', 1, 1928, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Osmer', 'Johann', 1, 1929, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Eiskamp', 'Wilhelm', 1, 1930, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hoffmeyer', 'Wilhelm', 1, 1931, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Alfke', 'Wilhelm', 1, 1933, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Plate', 'Heinrich', 1, 1934, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Grote', 'August', 1, 1935, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Coors', 'Otto', 1, 1936, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Kieselhorst', 'Dietrich', 1, 1937, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Alfke', 'Wilhelm', 1, 1938, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Sparkuhl', 'Johann', 1, 1939, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Gärtner', 'Fritz', 1, 1948, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Meier', 'Johann', 1, 1949, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Horstmann', 'Hans', 1, 1950, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bahrs', 'Johann', 1, 1951, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bobrink', 'Hermann', 1, 1952, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Parchmann', 'Robert', 1, 1953, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pestrup', 'Heinrich', 1, 1954, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Knolle', 'Gustav', 1, 1955, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Eiskamp', 'Henry', 1, 1956, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Stolle', 'Alfred', 1, 1957, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ranke', 'Fritz', 1, 1958, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Nordmann', 'Willi', 1, 1959, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Scholz', 'Rudi', 1, 1960, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ranke', 'August', 1, 1961, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Willms', 'Hermann', 1, 1962, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Lakewand', 'Johann', 1, 1963, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Willms', 'Fritz', 1, 1964, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wulferding', 'Christel', 1, 1965, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bädeker', 'Fred', 1, 1966, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Lutat', 'Armin', 1, 1967, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Meyer', 'Dietrich', 1, 1968, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Lakewand', 'Gerhard', 1, 1969, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Sudmann', 'Heinrich', 1, 1970, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bädeker', 'Fred', 1, 1971, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Höpfner', 'Leo', 1, 1972, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Fassauer', 'Helmut', 1, 1973, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Mende', 'Rolf', 1, 1974, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Looft', 'Hans-Hermann', 1, 1975, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Müller', 'Wolf', 1, 1976, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hartmann', 'Johann', 1, 1977, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Corßen', 'Manfred', 1, 1978, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wolle', 'Heinz', 1, 1979, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Grote', 'Claus', 1, 1980, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schumacher', 'Horst', 1, 1981, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Rohlfs', 'Günter', 1, 1982, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Krolage', 'B. P. Joseph', 1, 1983, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Thomas', 'Heinz-Jürgen', 1, 1984, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ahrens', 'Günter', 1, 1985, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Voigt', 'Bernhard', 1, 1986, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Thomas', 'Werner', 1, 1987, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Günnemann', 'Alfred', 1, 1988, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wöbse', 'Jürgen', 1, 1989, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Ranke', 'Rolf', 1, 1990, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wessel', 'Arndt', 1, 1991, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Volkmer', 'Heinz', 1, 1992, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bokelmann', 'Horst', 1, 1993, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Kieselhorst', 'Dieter', 1, 1994, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bode', 'Werner', 1, 1995, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Volkmer', 'Ralf', 1, 1996, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Wolle', 'Rüdiger', 1, 1997, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Krolage', 'B. P. Joseph', 1, 1998, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hellbusch', 'Heinz', 1, 1999, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Borchers', 'Günter', 1, 2000, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Müller', 'Robert', 1, 2001, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Manneck', 'Patrick', 1, 2002, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Volkmer', 'Bernd', 1, 2003, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Knolle', 'Konrad', 1, 2004, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bruns', 'Stephan', 1, 2005, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Riess', 'Egon', 1, 2006, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hoffmann', 'Matthias', 1, 2007, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Kasch', 'Michael', 1, 2008, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Mahlstedt', 'Jürgen', 1, 2009, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Tangemann', 'Lars', 1, 2010, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Lorenz', 'Günter', 1, 2011, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Voß', 'Michael', 1, 2012, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Bahrs', 'Holger', 1, 2013, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Schötschel', 'Stefan', 1, 2014, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Harnisch', 'Eike', 1, 2015, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Roreger', 'Marco', 1, 2016, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Böhm', 'Malte', 1, 2017, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Windhorst', 'Jan', 1, 2018, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Pasiwan', 'Uwe', 1, 2019, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Nowotnick', 'Andreas', 1, 2022, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Eiskamp', 'Frieder', 1, 2023, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Hackfeld', 'Horst', 1, 2024, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('Rohde', 'Felix', 1, 2025, 'B');
INSERT IGNORE INTO `#__schiebenscheeten_child_kings` (`king_year`, `name`) VALUES
(1913, 'Heinrich Grübmeyer'),
(1919, 'Wilhelm Pagels'),
(1920, 'Karl Brinkmann'),
(1921, 'Richard Wessel'),
(1924, 'Heinrich Barlage'),
(1925, 'Heinrich Barlage'),
(1926, 'Gustav Knolle'),
(1927, 'Heinz Johannpeter'),
(1928, 'Heinrich Bobrink'),
(1929, 'Bernhard Elvers'),
(1930, 'Kurt Kennert'),
(1931, 'Heinz Barlage'),
(1932, 'Günter Rogge'),
(1933, 'Karl-Heinz Bursee'),
(1934, 'Heinz Huntemann'),
(1935, 'Herbert Voigt'),
(1936, 'Hans Fleischer'),
(1937, 'Günter Rohdenburg'),
(1938, 'Theodor Schröder'),
(1948, 'Herbert Meyer'),
(1949, 'Wilhelm Wöbse'),
(1950, 'Helmut Sagemann'),
(1951, 'Heinz Pleus'),
(1952, 'Werner Stratmeyer'),
(1953, 'Otto Ohlendorf'),
(1954, 'Wolfgang Filodda'),
(1955, 'Helmut Gröper'),
(1956, 'Hans-Peter Hellbusch'),
(1957, 'Karl-Heinz Ahrens'),
(1958, 'Werner Schumacher'),
(1959, 'Klaus Hellbusch'),
(1960, 'Albert Wessel'),
(1961, 'Peter Halm'),
(1962, 'Heinrich Sander'),
(1963, 'Claus Grote'),
(1964, 'Werner Horstmann'),
(1965, 'Wolfgang Wulferding'),
(1966, 'Hermann Schnakenberg'),
(1967, 'Oswald Niehaus'),
(1968, 'Herbert Windhorst'),
(1969, 'Bernd Stadermann'),
(1970, 'Uwe Schumacher'),
(1971, 'Rolf Ranke'),
(1972, 'Rainer Scharringhausen'),
(1973, 'Jürgen Scholz'),
(1974, 'Andreas Schröder'),
(1975, 'Michael Strachowitz'),
(1976, 'Henning Eiskamp'),
(1977, 'Alf Göbbert'),
(1978, 'Dirk Joachim Büchau'),
(1979, 'Peter Panning'),
(1980, 'Michael Rohlfs'),
(1981, 'Arndt Wessel'),
(1982, 'Olaf Huschenbeth'),
(1983, 'Michael Meyer'),
(1984, 'Henning Sudmann'),
(1985, 'Holger Corßen'),
(1986, 'Andreas Pussack'),
(1987, 'Silke Würdemann'),
(1988, 'Nicole Coors'),
(1989, 'Ilona Wessel'),
(1990, 'Tatjana Pleus'),
(1991, 'Frank Marreau'),
(1992, 'Ilka Hellbusch'),
(1993, 'Christina Hellbusch'),
(1994, 'Klaas Akkermann'),
(1995, 'Tanja Michl'),
(1996, 'Malte Siemers'),
(1997, 'Arne Siemers'),
(1998, 'Ina Schnakenberg'),
(1999, 'Jan Bode'),
(2000, 'Femke Bokelmann'),
(2001, 'Stefan Büschelmann'),
(2002, 'Vanessa Wallner'),
(2003, 'Carina Müller'),
(2004, 'Anna-Christina Neumann'),
(2005, 'Benedict Sendmeyer'),
(2006, 'Hendrik Sander'),
(2007, 'Volker Ahlers'),
(2008, 'Lena Ranke'),
(2009, 'Christoph Eiskamp'),
(2010, 'Rike Hannekum'),
(2011, 'Fynn Klattenhoff'),
(2012, 'Ole Volkmer'),
(2013, 'Adrian Wessel'),
(2014, 'Laura Rohlfs'),
(2015, 'Kim Decker'),
(2016, 'Neele Hellbusch'),
(2017, 'Rieke Bahrs'),
(2018, 'Marten Rohlfs'),
(2019, 'Johanna Holz'),
(2022, 'Anouk Wachholder'),
(2023, 'Hanna Bokelmann'),
(2024, 'Tiana Hofmann'),
(2025, 'Mayra Lux');


INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `king_year_override`, `status_code`) VALUES 
('F. P. K.', '', 1, 1747, '?', 'B'),
('D. E.', '', 1, 1748, '?', 'B'),
('W. F. M.', '', 1, 1749, '?', 'B'),
('C. H. R.', '', 1, 1750, '?', 'B'),
('D. K.', '', 1, 1751, '?', 'B');
