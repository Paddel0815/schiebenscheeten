<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

class ManageImagesField extends FormField
{
    protected $type = 'ManageImages';

    protected function getInput()
    {
        $albumId = $this->form->getValue('id');
        
        if (empty($albumId)) {
            return '<div class="alert alert-info mb-0">' . Text::_('COM_WOWGALLERY_SAVE_ALBUM_FIRST') . '</div>';
        }

        $url = Route::_('index.php?option=com_wowgallery&view=images&filter[album_id]=' . (int)$albumId);
        
        return '<a href="' . $url . '" class="btn btn-primary"><span class="icon-images me-1"></span>' . Text::_('COM_WOWGALLERY_MANAGE_IMAGES_BTN') . '</a>';
    }
}
