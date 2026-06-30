<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_events
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;

$limit = $params->get('limit', 3);

$db = Factory::getContainer()->get('DatabaseDriver');
$query = $db->getQuery(true);
$query->select('*')
      ->from($db->quoteName('#__schiebenscheeten_feed'))
      ->where($db->quoteName('type') . ' = ' . $db->quote('event'))
      ->where($db->quoteName('rott_id') . ' IS NULL')
      ->where($db->quoteName('event_date') . ' >= CURRENT_DATE()')
      ->order($db->quoteName('event_date') . ' ASC');
$db->setQuery($query, 0, (int) $limit);

try {
    $events = $db->loadObjectList();
} catch (Exception $e) {
    $events = [];
}

require ModuleHelper::getLayoutPath('mod_schiebenscheeten_events', $params->get('layout', 'default'));
