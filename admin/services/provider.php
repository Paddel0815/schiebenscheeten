<?php

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Harpstedt\Component\Schiebenscheeten\Administrator\Extension\SchiebenscheetenComponent;

require_once __DIR__ . '/../src/Extension/SchiebenscheetenComponent.php';

return new class implements ServiceProviderInterface {
	public function register(Container $container): void
	{
		$container->registerServiceProvider(new MVCFactory('\\Harpstedt\\Component\\Schiebenscheeten'));
		$container->registerServiceProvider(new ComponentDispatcherFactory('\\Harpstedt\\Component\\Schiebenscheeten'));

		$container->set(
			ComponentInterface::class,
			static function (Container $container): ComponentInterface {
				$component = new SchiebenscheetenComponent($container->get(ComponentDispatcherFactoryInterface::class));
				$component->setMVCFactory($container->get(MVCFactoryInterface::class));

				return $component;
			}
		);
	}
};
