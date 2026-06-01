<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView
{
	public array $stats = [];

	public function display($tpl = null): void
	{
		$this->stats = $this->getModel()->getStats();
		$document = Factory::getApplication()->getDocument();
		$document->getWebAssetManager()->useStyle('com_schiebenscheeten.admin');
		$document->addStyleSheet(Uri::root(true) . '/media/com_schiebenscheeten/css/admin.css?v=0.1.50');
		ToolbarHelper::title(Text::_('COM_SCHIEBENSCHEETEN_DASHBOARD_TITLE'), 'clipboard');

		parent::display($tpl);
	}
}
