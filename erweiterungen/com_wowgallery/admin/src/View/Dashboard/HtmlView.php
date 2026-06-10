<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
    public $stats;
    public $failedJobs;
    public $recentActivity;

    public function display($tpl = null)
    {
        $this->stats = $this->get('Stats');
        $this->failedJobs = $this->get('FailedJobs');
        $this->recentActivity = $this->get('RecentActivity');

        $this->addToolbar();

        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_DASHBOARD'), 'dashboard');

        // Buttons
        ToolbarHelper::link('index.php?option=com_wowgallery&task=albums.syncAll', Text::_('COM_WOWGALLERY_SYNC_ALL'), 'loop');
        ToolbarHelper::link('index.php?option=com_wowgallery&task=albums.clearCache', Text::_('COM_WOWGALLERY_CLEAR_CACHE'), 'trash');
        
        ToolbarHelper::link('index.php?option=com_wowgallery&task=export.export', Text::_('COM_WOWGALLERY_EXPORT_JSON') ?? 'Export JSON', 'download');
        ToolbarHelper::link('index.php?option=com_wowgallery&view=import', Text::_('COM_WOWGALLERY_IMPORT_JSON') ?? 'Import JSON', 'upload');
        if (\Joomla\CMS\Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
            \Joomla\CMS\Toolbar\ToolbarHelper::preferences('com_wowgallery');
        }
    }
}
