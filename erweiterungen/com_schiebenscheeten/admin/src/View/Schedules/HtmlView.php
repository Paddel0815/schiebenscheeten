<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Schedules;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
	protected $items;
	protected $pagination;
	protected $state;
	public $filterForm;
	public $activeFilterMenu;

	public function display($tpl = null)
	{
		$this->items         = $this->get('Items');
		$this->pagination    = $this->get('Pagination');
		$this->state         = $this->get('State');
		$this->filterForm    = $this->get('FilterForm');
		$this->activeFilterMenu = $this->getFilterMenu();

		$this->addToolbar();

		return parent::display($tpl);
	}

	protected function addToolbar()
	{
		ToolbarHelper::title('Schiebenscheeten - Festablauf', 'calendar');

		$canDo = \Joomla\CMS\Helper\ContentHelper::getActions('com_schiebenscheeten');
		
		if ($canDo->get('core.create')) {
			ToolbarHelper::addNew('schedule.add');
			
			// Custom Copy from Previous Year button
			$toolbar = \Joomla\CMS\Toolbar\Toolbar::getInstance('toolbar');
			$toolbar->appendButton('Standard', 'copy', 'Aus Vorjahr kopieren', 'schedules.copyFromPreviousYear', false);
		}

		if ($canDo->get('core.edit')) {
			ToolbarHelper::editList('schedule.edit');
		}

		if ($canDo->get('core.delete')) {
			ToolbarHelper::deleteList('Wirklich löschen?', 'schedules.delete');
		}

		if ($canDo->get('core.admin')) {
			ToolbarHelper::preferences('com_schiebenscheeten');
		}
	}
	
	protected function getFilterMenu()
	{
		$app = Factory::getApplication();
		$db = Factory::getContainer()->get('DatabaseDriver');
		
		// Event Years
		$query = $db->getQuery(true)->select('event_year')->from($db->quoteName('#__schiebenscheeten_events'))->order('event_year DESC');
		$years = $db->setQuery($query)->loadColumn();
		
		$currentYear = $this->state->get('filter.event_year');
		$currentType = $this->state->get('filter.schedule_type', 'sunday');
		
		$types = [
			'saturday_child' => 'Samstag (Kinder)',
			'sunday' => 'Pfingstsonntag',
			'monday' => 'Pfingstmontag',
			'tuesday' => 'Pfingstdienstag',
			'afterparty' => 'Nachfeier'
		];
		
		return [
			'years' => $years,
			'currentYear' => $currentYear,
			'types' => $types,
			'currentType' => $currentType
		];
	}
}
