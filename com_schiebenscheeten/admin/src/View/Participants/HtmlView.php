<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Participants;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
	public array $items = [];
	public array $rotts = [];
	public ?object $editItem = null;
	public object $pagination;

	public function display($tpl = null): void
	{
		$model = $this->getModel();
		$this->items = $model->getItems();
		$this->pagination = $model->getPagination();
		$this->rotts = $model->getRottOptions();
		$this->editItem = $model->getEditItem();
		$document = Factory::getApplication()->getDocument();
		$document->getWebAssetManager()->useStyle('com_schiebenscheeten.admin');
		$document->addStyleSheet(Uri::root(true) . '/media/com_schiebenscheeten/css/admin.css?v=0.3.3');

		ToolbarHelper::title(Text::_('COM_SCHIEBENSCHEETEN_PARTICIPANTS_TITLE'), 'users');

		parent::display($tpl);
	}
}
