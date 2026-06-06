<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Audit;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
	public array $items = [];
	public array $entities = [];
	public array $events = [];
	public object $state;

	public function display($tpl = null): void
	{
		$model = $this->getModel();
		$app = Factory::getApplication();

		$this->items = $model->getItems();
		$this->entities = $model->getEntityOptions();
		$this->events = $model->getEventOptions();
		$this->state = (object) [
			'search' => (string) $app->getUserState('com_schiebenscheeten.audit.search', ''),
			'entity' => (string) $app->getUserState('com_schiebenscheeten.audit.entity', ''),
			'event_year' => (int) $app->getUserState('com_schiebenscheeten.audit.event_year', 0),
		];

		$document = Factory::getDocument();
		$document->getWebAssetManager()->useStyle('com_schiebenscheeten.admin');
		$document->addStyleSheet(Uri::root(true) . '/media/com_schiebenscheeten/css/admin.css?v=0.1.56');

		parent::display($tpl);
	}
}
