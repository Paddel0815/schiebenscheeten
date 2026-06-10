<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

use Joomla\CMS\Extension\ModuleInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use ITServiceHarpstedt\Module\WowGallery\Dispatcher\Dispatcher;

return new class implements ServiceProviderInterface
{
	public function register(Container $container): void
	{
		$container->set(
			ModuleInterface::class,
			function (Container $container) {
				return new Dispatcher();
			}
		);
	}
};
