<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Officerboard;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

class HtmlView extends BaseHtmlView
{
	public array $data = [];

	public function display($tpl = null): void
	{
		$this->data = $this->getModel()->getData();
		$document = Factory::getApplication()->getDocument();
		$document->getWebAssetManager()->useStyle('com_schiebenscheeten.admin');
		$document->addStyleSheet(Uri::root(true) . '/media/com_schiebenscheeten/css/admin.css?v=0.1.50');
		
		ToolbarHelper::title('Offizierskorps verwalten', 'users');
		
		$csvUrl = Route::_('index.php?option=com_schiebenscheeten&task=officerboard.exportCsv');
		ToolbarHelper::link($csvUrl, 'CSV Export', 'download');
		
		$printUrl = Route::_('index.php?option=com_schiebenscheeten&view=officerboard&layout=print&tmpl=component');
		ToolbarHelper::link($printUrl, 'Drucken', 'printer');
		
		parent::display($tpl);
	}
}
