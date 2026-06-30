<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_hero
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Factory;

$subtitle      = $params->get('subtitle', 'Der Countdown läuft');
$title         = $params->get('title', 'Dat ole schall bliewen');
$description   = $params->get('description', '');
$bgImage       = $params->get('bg_image', '');

// Hole Pfingstdienstag aus der Datenbank (Aktives Event)
$db = Factory::getContainer()->get('DatabaseDriver');
$query = $db->getQuery(true)
    ->select($db->quoteName('pfingstdienstag'))
    ->from($db->quoteName('#__schiebenscheeten_events'))
    ->where($db->quoteName('is_active') . ' = 1');
$db->setQuery($query);
$activeEvent = $db->loadObject();

$countdownDate = '';
if ($activeEvent && $activeEvent->pfingstdienstag) {
    // Pfingstdienstag beginnt z.B. um 08:00 Uhr
    $countdownDate = $activeEvent->pfingstdienstag . ' 08:00:00';
} else {
    $countdownDate = $params->get('countdown_date', ''); // Fallback auf Modul-Einstellung
}

if ($bgImage) {
    $bgImageUrl = Uri::root() . $bgImage;
} else {
    $bgImageUrl = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1600'; // Default Fallback
}

$btn1Text = $params->get('btn1_text', '');
$btn1Link = $params->get('btn1_link', '');
$btn2Text = $params->get('btn2_text', '');
$btn2Link = $params->get('btn2_link', '');

require ModuleHelper::getLayoutPath('mod_schiebenscheeten_hero', $params->get('layout', 'default'));
