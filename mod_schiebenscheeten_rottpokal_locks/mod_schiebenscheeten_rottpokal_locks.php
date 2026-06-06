<?php

defined('_JEXEC') or die;

use Harpstedt\Module\SchiebenscheetenRottpokalLocks\Site\Helper\RottpokalLocksHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Uri\Uri;

require_once __DIR__ . '/src/Helper/RottpokalLocksHelper.php';

$document = Factory::getApplication()->getDocument();
$document->addStyleSheet(Uri::root(true) . '/modules/mod_schiebenscheeten_rottpokal_locks/media/css/rottpokal-locks.css?v=0.1.1');

$data = RottpokalLocksHelper::getData($params);

require ModuleHelper::getLayoutPath('mod_schiebenscheeten_rottpokal_locks', $params->get('layout', 'default'));
