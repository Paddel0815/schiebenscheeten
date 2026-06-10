<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Factory;
use ITServiceHarpstedt\Module\WowGalleryAlbums\Dispatcher\Dispatcher;

$dispatcher = new Dispatcher($module, Factory::getApplication(), Factory::getApplication()->getInput());
$dispatcher->dispatch();
