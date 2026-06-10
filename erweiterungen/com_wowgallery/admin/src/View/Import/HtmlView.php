<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Import;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
    public function display($tpl = null)
    {
        $this->addToolbar();
        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title(Text::_('COM_WOWGALLERY_IMPORT'), 'upload');
        ToolbarHelper::cancel('dashboard.display', 'JTOOLBAR_CANCEL');
        if (\Joomla\CMS\Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
            \Joomla\CMS\Toolbar\ToolbarHelper::preferences('com_wowgallery');
        }
    }
}
