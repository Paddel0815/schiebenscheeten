<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\HistoricOfficers;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
	protected $items;
	protected $pagination;
	protected $state;
	public $filterForm;
	public $activeTab;

	public function display($tpl = null)
	{
		$this->items = $this->get('Items');
		$this->pagination = $this->get('Pagination');
		$this->state = $this->get('State');
		$this->filterForm = $this->get('FilterForm');
		$this->activeTab = $this->state->get('filter.status_code', 'O');

		$this->addToolbar();

		return parent::display($tpl);
	}

	protected function addToolbar()
	{
		$title = $this->activeTab === 'O' ? 'Historie: Offiziere' : 'Historie: Korporale';
		ToolbarHelper::title($title, 'star');
		
		ToolbarHelper::addNew('historicofficer.add');
		if (!empty($this->items)) {
			ToolbarHelper::editList('historicofficer.edit');
			ToolbarHelper::deleteList('', 'historicofficers.delete');
		}
	}
}
