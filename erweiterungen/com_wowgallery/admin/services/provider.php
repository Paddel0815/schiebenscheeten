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

use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Extension\WowGalleryComponent;

require_once __DIR__ . '/../src/Extension/WowGalleryComponent.php';

return new class implements ServiceProviderInterface {
	public function register(Container $container): void
	{
		$container->registerServiceProvider(new MVCFactory('\\ITServiceHarpstedt\\Component\\WowGallery'));
		$container->registerServiceProvider(new ComponentDispatcherFactory('\\ITServiceHarpstedt\\Component\\WowGallery'));

		$container->set(
			ComponentInterface::class,
			static function (Container $container): ComponentInterface {
				$component = new WowGalleryComponent($container->get(ComponentDispatcherFactoryInterface::class));
				$component->setMVCFactory($container->get(MVCFactoryInterface::class));

				return $component;
			}
		);

		// Register Services
		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::class,
			function (Container $container) {
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService();
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository::class,
			function (Container $container) {
				$db = $container->get(\Joomla\Database\DatabaseInterface::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService::class,
			function (Container $container) {
				$thumbService = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::class);
				$queueRepo = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService($thumbService, $queueRepo);
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Console\SyncImagesCommand::class,
			function (Container $container) {
				$db = $container->get(\Joomla\Database\DatabaseInterface::class);
				$thumbService = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::class);
				$queueRepo = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Console\SyncImagesCommand($db, $thumbService, $queueRepo);
			}
		);

		$container->set(
			\ITServiceHarpstedt\Component\WowGallery\Administrator\Console\DiscoverImagesCommand::class,
			function (Container $container) {
				$db = $container->get(\Joomla\Database\DatabaseInterface::class);
				$syncService = $container->get(\ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService::class);
				return new \ITServiceHarpstedt\Component\WowGallery\Administrator\Console\DiscoverImagesCommand($db, $syncService);
			}
		);
	}
};
