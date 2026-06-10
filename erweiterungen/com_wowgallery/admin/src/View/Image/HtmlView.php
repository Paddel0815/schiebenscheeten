<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\View\Image;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
    public $form;
    public $item;

    public function display($tpl = null)
    {
        $this->form = $this->get('Form');
        $this->item = $this->get('Item');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        Factory::getApplication()->input->set('hidemainmenu', true);

        $isNew = ($this->item->id == 0);

        ToolbarHelper::title($isNew ? Text::_('COM_WOWGALLERY_IMAGE_NEW') : Text::_('COM_WOWGALLERY_IMAGE_EDIT'), 'image');

        $canDo = \Joomla\CMS\Helper\ContentHelper::getActions('com_wowgallery');

        if ($canDo->get('core.edit')) {
            ToolbarHelper::apply('image.apply');
            ToolbarHelper::save('image.save');
        }

        ToolbarHelper::cancel('image.cancel', 'JTOOLBAR_CLOSE');
        if (\Joomla\CMS\Factory::getApplication()->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
            \Joomla\CMS\Toolbar\ToolbarHelper::preferences('com_wowgallery');
        }
    }
}
