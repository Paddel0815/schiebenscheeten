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
    public function postflight($type, $parent)
    {
        if ($type === 'update' || $type === 'install') {
            $this->safeDatabaseUpdates();
        }
    }

    private function safeDatabaseUpdates()
    {
        $db = Factory::getDbo();
        
        // 1. Tabelle für Child Kings anlegen
        $query = "CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_child_kings` (
          `id` int unsigned NOT NULL AUTO_INCREMENT,
          `king_year` smallint unsigned NOT NULL,
          `name` varchar(255) NOT NULL,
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
