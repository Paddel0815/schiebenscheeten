<?php
define('_JEXEC', 1);
define('JPATH_BASE', 'C:/Users/user/Documents/Einschreiben Schiebenscheeten');
require_once JPATH_BASE . '/includes/defines.php';
require_once JPATH_BASE . '/includes/framework.php';

$app = JFactory::getApplication('site');
$db = JFactory::getDbo();

$query = "SELECT p.id, p.firstname, p.lastname, k.king_year 
          FROM `#__schiebenscheeten_participants` p
          JOIN `#__schiebenscheeten_kings` k ON p.firstname = k.firstname AND p.lastname = k.lastname
          WHERE p.legacy_import_key IS NOT NULL";
$db->setQuery($query);
$matches = $db->loadObjectList();

echo "Gefundene reale Teilnehmer (mit legacy_import_key), die in der kings-Tabelle stehen: " . count($matches) . "\n";
foreach(array_slice($matches, 0, 10) as $m) {
    echo "- {$m->firstname} {$m->lastname} ({$m->king_year})\n";
}
