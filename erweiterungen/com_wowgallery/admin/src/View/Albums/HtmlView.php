<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Albums;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
	protected $items;

	public function display($tpl = null)
	{
		$this->items = $this->get('Items');

		$this->addToolbar();
		parent::display($tpl);
	}

	protected function addToolbar()
	{
		ToolbarHelper::title('WowGallery – Alben', 'images');
		
		$canDo = \Joomla\CMS\Helper\ContentHelper::getActions('com_wowgallery');
		
		if ($canDo->get('core.create')) {
			ToolbarHelper::link(
				\Joomla\CMS\Router\Route::_('index.php?option=com_wowgallery&view=album&layout=edit'),
				\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_NEW_ALBUM'),
				'plus'
			);
		}
		
		if ($canDo->get('core.admin') || $canDo->get('core.options')) {
			ToolbarHelper::preferences('com_wowgallery');
		}
	}
}
