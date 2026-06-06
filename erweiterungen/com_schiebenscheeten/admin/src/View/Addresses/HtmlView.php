<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Addresses;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
	public $items;
	public $pagination;
	public $state;
	public $rotts;

	public function display($tpl = null)
	{
		$this->items = $this->get('Items');
		$this->pagination = $this->get('Pagination');
		$this->state = $this->get('State');
		
		// Load rotts for filter
		$db = \Joomla\CMS\Factory::getContainer()->get('DatabaseDriver');
		$query = $db->getQuery(true)->select('*')->from('#__schiebenscheeten_rotts')->order('ordering ASC');
		$db->setQuery($query);
		$this->rotts = $db->loadObjectList();

		$this->addToolbar();
		return parent::display($tpl);
	}

	protected function addToolbar()
	{
		ToolbarHelper::title('Schiebenscheeten - Adressen', 'address');
	}
}
