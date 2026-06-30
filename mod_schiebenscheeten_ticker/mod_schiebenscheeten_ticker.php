<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_schiebenscheeten_ticker
 * @copyright   (C) 2026 Harpstedter Bürgerschützen
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

$tickerText = $params->get('ticker_text', '');
$isActive   = $params->get('is_active', 1);

if (!$isActive || empty($tickerText)) {
    return;
}

require ModuleHelper::getLayoutPath('mod_schiebenscheeten_ticker', $params->get('layout', 'default'));
