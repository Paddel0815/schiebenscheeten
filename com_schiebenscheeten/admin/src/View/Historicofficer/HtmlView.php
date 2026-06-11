<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\HistoricOfficer;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
	protected $form;
	protected $item;
	protected $state;

	public function display($tpl = null)
	{
		$this->form  = $this->get('Form');
		$this->item  = $this->get('Item');
		$this->state = $this->get('State');

		$this->addToolbar();

		return parent::display($tpl);
	}

	protected function addToolbar()
	{
		Factory::getApplication()->input->set('hidemainmenu', true);

		$isNew = ($this->item->id == 0);
		$title = $isNew ? 'Neuer Historischer Eintrag' : 'Historischen Eintrag bearbeiten';
		ToolbarHelper::title($title, 'star');

		ToolbarHelper::apply('historicofficer.apply');
		ToolbarHelper::save('historicofficer.save');
		ToolbarHelper::cancel('historicofficer.cancel');
	}
}
