<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_rottcards
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;

$db = Factory::getContainer()->get('DatabaseDriver');
$query = $db->getQuery(true)
    ->select('*')
    ->from($db->quoteName('#__schiebenscheeten_rotts'))
    ->where($db->quoteName('published') . ' = 1')
    ->order($db->quoteName('ordering') . ' ASC');
$db->setQuery($query);
$dbRotts = $db->loadObjectList();

// Aufbereiten für das Template (Fallback-Daten falls DB leer/unvollständig ist)
$rotts = [];
$colors = [1 => 'var(--rott-1)', 2 => 'var(--rott-2)', 3 => 'var(--rott-3)', 4 => 'var(--rott-4)'];
$subs = [
    1 => 'Der historische Stadtkern',
    2 => 'Die aufstrebende Neustadt',
    3 => 'Vor dem Walde',
    4 => 'An der Delme'
];
$descs = [
    1 => 'Tradition und Gemeinschaft rund um den historischen Marktplatz und den Amtshof.',
    2 => 'Zusammenhalt im aufstrebenden Ortsteil, der Tradition in die Moderne trägt.',
    3 => 'Fest verwurzelt zwischen den dichten Wäldern und weiten Wiesen am Ortsrand.',
    4 => 'Lebendige Schützentradition entlang der sprudelnden Delme und ihren Auen.'
];

if ($dbRotts) {
    foreach ($dbRotts as $r) {
        $rotts[] = [
            'id' => $r->id,
            'title' => $r->title,
            'sub' => $subs[$r->id] ?? 'Harpstedt',
            'desc' => $r->description ?: ($descs[$r->id] ?? ''),
            'color' => $colors[$r->id] ?? 'var(--h-blue)'
        ];
    }
}

require ModuleHelper::getLayoutPath('mod_schiebenscheeten_rottcards', $params->get('layout', 'default'));
