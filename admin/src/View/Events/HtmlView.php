<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Events;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
	public array $items = [];
	public array $competitions = [];
	public array $competitionModes = [];
	public array $rotts = [];
	public array $rottFees = [];
	public ?object $activeItem = null;
	public ?object $editItem = null;
	public int $displayEventYear = 0;
	public bool $newItem = false;

	public function display($tpl = null): void
	{
		$model = $this->getModel();
		$app = Factory::getApplication();
		$requestedEventYear = $app->input->getInt('event_year');
		$this->newItem = (bool) $app->input->getInt('new');
		$this->items = $model->getItems();
		$this->activeItem = $model->getActiveItem();
		$this->competitions = $model->getCompetitions();
		$this->rotts = $model->getRottOptions();

		if (!$this->newItem && $requestedEventYear > 0) {
			$this->editItem = $model->getItem($requestedEventYear);
		}

		if (!$this->newItem && !$this->editItem) {
			$this->editItem = $this->activeItem ?: ($this->items[0] ?? null);
		}

		$this->displayEventYear = $this->editItem ? (int) $this->editItem->event_year : $model->getDisplayEventYear();
		$this->competitionModes = $model->getEventCompetitionModes($this->displayEventYear);
		$this->rottFees = !$this->newItem && $this->displayEventYear ? $model->getEventRottFees($this->displayEventYear) : [];
		$document = $app->getDocument();
		$document->getWebAssetManager()->useStyle('com_schiebenscheeten.admin');
		$document->addStyleSheet(Uri::root(true) . '/media/com_schiebenscheeten/css/admin.css?v=0.1.50');

		ToolbarHelper::title(Text::_('COM_SCHIEBENSCHEETEN_EVENTS_TITLE'), 'calendar');

		parent::display($tpl);
	}
}
