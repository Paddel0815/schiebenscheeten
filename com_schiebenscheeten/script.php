<?php
// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Log\Log;

class com_schiebenscheetenInstallerScript
{
    /**
     * Method to run after an install/update/uninstall method
     *
     * @param string $type The type of change (install, update or discover_install)
     * @param string $parent The class calling this method
     * @return void
     */
    public function preflight($type, $parent)
    {
        if ($type === 'update' || $type === 'install') {
            $this->safeDatabaseUpdates();
        }
    }

    public function postflight($type, $parent)
    {
        if ($type === 'update') {
            // Delete legacy Strassen files
            $legacyFiles = [
                JPATH_ADMINISTRATOR . '/components/com_schiebenscheeten/src/Model/StrassenModel.php',
                JPATH_ADMINISTRATOR . '/components/com_schiebenscheeten/src/Table/StrassenTable.php'
            ];
            foreach ($legacyFiles as $file) {
                if (\is_file($file)) {
                    @unlink($file);
                }
            }
            
            $legacyFolders = [
                JPATH_ADMINISTRATOR . '/components/com_schiebenscheeten/src/View/Strassen',
                JPATH_ADMINISTRATOR . '/components/com_schiebenscheeten/tmpl/strassen'
            ];
            foreach ($legacyFolders as $folder) {
                if (\is_dir($folder)) {
                    \Joomla\CMS\Filesystem\Folder::delete($folder);
                }
            }
        }
    }

    private function safeDatabaseUpdates()
    {
        $db = Factory::getDbo();
        
        // --- 0. Deduplikation (Falls durch vorherige Fehler Einträge mehrfach erzeugt wurden) ---
        try {
            // Lösche alle doppelten Könige (behalte nur den mit der kleinsten ID)
            $query = "DELETE p1 FROM `#__schiebenscheeten_participants` p1 
                      JOIN `#__schiebenscheeten_participants` p2 
                      ON p1.king_year = p2.king_year AND p1.lastname = p2.lastname AND p1.id > p2.id 
                      WHERE p1.is_former_king = 1 AND p2.is_former_king = 1";
            $db->setQuery($query);
            $db->execute();
        } catch (\Exception $e) {}
        
        // 1. Tabelle für Child Kings anlegen
        // --- 0.5. Cleanup (altes Textfeld 'rott' wieder entfernen) ---
        try {
            $query = "ALTER TABLE `#__schiebenscheeten_participants` DROP COLUMN `rott`";
            $db->setQuery($query);
            $db->execute();
        } catch (\Exception $e) {}

        // --- 0.6. Child Kings: Neue Felder hinzufügen und alten Namen splitten ---
        try {
            // Check if name column still exists
            $query = "SHOW COLUMNS FROM `#__schiebenscheeten_child_kings` LIKE 'name'";
            $db->setQuery($query);
            if ($db->loadResult()) {
                // Add new columns
                $db->setQuery("ALTER TABLE `#__schiebenscheeten_child_kings` ADD COLUMN `firstname` varchar(255) DEFAULT NULL, ADD COLUMN `lastname` varchar(255) DEFAULT NULL, ADD COLUMN `rott_id` tinyint unsigned DEFAULT NULL");
                $db->execute();
                
                // Split existing names
                $db->setQuery("UPDATE `#__schiebenscheeten_child_kings` SET `firstname` = SUBSTRING_INDEX(`name`, ' ', 1), `lastname` = SUBSTRING(`name`, LENGTH(SUBSTRING_INDEX(`name`, ' ', 1)) + 2) WHERE `name` IS NOT NULL AND `firstname` IS NULL");
                $db->execute();
                
                // Drop old name column
                $db->setQuery("ALTER TABLE `#__schiebenscheeten_child_kings` DROP COLUMN `name`");
                $db->execute();
            }
        } catch (\Exception $e) {}
        // --- 0.7. Autonome Kings-Tabelle anlegen ---
        $query = "CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_kings` (
          `id` int unsigned NOT NULL AUTO_INCREMENT,
          `king_year` smallint unsigned NOT NULL,
          `firstname` varchar(255) NOT NULL,
          `lastname` varchar(255) NOT NULL,
          `rott_id` tinyint unsigned DEFAULT NULL,
          `king_year_override` varchar(20) DEFAULT NULL,
          `portrait_url` varchar(255) DEFAULT NULL,
          `plaque_front_url` varchar(255) DEFAULT NULL,
          `plaque_back_url` varchar(255) DEFAULT NULL,
          `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `idx_year` (`king_year`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        try {
            $db->setQuery($query);
            $db->execute();
        } catch (\Exception $e) {}
        
        $query = "CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_child_kings` (
          `id` int unsigned NOT NULL AUTO_INCREMENT,
          `king_year` smallint unsigned NOT NULL,
          `firstname` varchar(255) NOT NULL,
          `lastname` varchar(255) NOT NULL,
          `rott_id` tinyint unsigned DEFAULT NULL,
          `portrait_url` varchar(255) DEFAULT NULL,
          `plaque_front_url` varchar(255) DEFAULT NULL,
          `plaque_back_url` varchar(255) DEFAULT NULL,
          `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `idx_year` (`king_year`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        $db->setQuery($query);
        try {
            $db->execute();
        } catch (\Exception $e) {
            // Ignorieren, falls sie schon existiert
        }

        // 2. Spalten sicher zu participants hinzufügen
        $columns = [
            'portrait_url' => "varchar(255) DEFAULT NULL",
            'plaque_front_url' => "varchar(255) DEFAULT NULL",
            'plaque_back_url' => "varchar(255) DEFAULT NULL",
            'king_year_override' => "varchar(20) DEFAULT NULL"
        ];

        $tables = $db->getTableList();
        $tableName = $db->getPrefix() . 'schiebenscheeten_participants';

        foreach ($columns as $col => $def) {
            $query = "SHOW COLUMNS FROM `" . $tableName . "` LIKE '" . $col . "'";
            $db->setQuery($query);
            $exists = $db->loadResult();
            
            if (!$exists) {
                $query = "ALTER TABLE `" . $tableName . "` ADD COLUMN `" . $col . "` " . $def;
                $db->setQuery($query);
                try {
                    $db->execute();
                } catch (\Exception $e) {}
            }
        }
    }
}
