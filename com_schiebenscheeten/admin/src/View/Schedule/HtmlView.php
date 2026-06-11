<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Schedule;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
	protected $form;
	protected $item;

	public function display($tpl = null)
	{
		$this->form = $this->get('Form');
		$this->item = $this->get('Item');

		$this->addToolbar();

		return parent::display($tpl);
	}

	protected function addToolbar()
	{
		Factory::getApplication()->input->set('hidemainmenu', true);

		$isNew = ($this->item->id == 0);

		ToolbarHelper::title($isNew ? 'Neuer Programmpunkt' : 'Programmpunkt bearbeiten', 'calendar');

		ToolbarHelper::apply('schedule.apply');
		ToolbarHelper::save('schedule.save');
		ToolbarHelper::save2new('schedule.save2new');
		ToolbarHelper::cancel('schedule.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
	}
}
