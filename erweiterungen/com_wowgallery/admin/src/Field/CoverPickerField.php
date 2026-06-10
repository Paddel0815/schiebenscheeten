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
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

class CoverPickerField extends FormField
{
    protected $type = 'CoverPicker';

    protected function getInput()
    {
        HTMLHelper::_('script', 'com_wowgallery/wowgallery-cover-picker.js', ['version' => 'auto', 'relative' => true]);

        $html = [];
        $html[] = '<div class="wowgallery-cover-picker" id="' . $this->id . '_container">';
        
        // The hidden input that actually stores the value (the filename)
        $html[] = '<input type="hidden" name="' . $this->name . '" id="' . $this->id . '" value="' . htmlspecialchars($this->value, ENT_COMPAT, 'UTF-8') . '" />';
        
        $albumId = $this->form->getValue('id');
        
        if (empty($albumId)) {
            $html[] = '<div class="alert alert-info">' . Text::_('COM_WOWGALLERY_SAVE_ALBUM_FOR_COVER') . '</div>';
        } else {
            // Load the first 50 images to show in a grid
            $db = Factory::getContainer()->get('DatabaseDriver');
            $query = $db->getQuery(true)
                ->select('*')
                ->from($db->quoteName('#__wowgallery_images'))
                ->where($db->quoteName('album_id') . ' = ' . (int) $albumId)
                ->order($db->quoteName('ordering') . ' ASC');
            $images = $db->setQuery($query, 0, 50)->loadObjectList() ?: [];
            
            if (!empty($images)) {
                $factory = new \ITServiceHarpstedt\Component\WowGallery\Site\Service\MediaViewModelFactory();
                
                $fakeSettings = new \stdClass();
                $fakeSettings->image_format = 'jpg';
                
                // Map the images to MediaViewModel
                $images = $factory->createFromImages($images, $fakeSettings);
            }
            
            if (empty($images)) {
                $html[] = '<div class="alert alert-warning">' . Text::_('COM_WOWGALLERY_NO_IMAGES_FOR_COVER') . '</div>';
            } else {
                $html[] = '<div class="cover-grid" style="display: flex; flex-wrap: wrap; gap: 10px; max-height: 300px; overflow-y: auto; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">';
                
                $siteUrl = rtrim(\Joomla\CMS\Uri\Uri::root(), '/') . '/';
                
                foreach ($images as $img) {
                    $isSelected = ($this->value === $img->getFilename());
                    $border = $isSelected ? 'border: 3px solid #0d6efd;' : 'border: 3px solid transparent;';
                    
                    // Thumb URL via MediaViewModel
                    $thumbUrl = $img->getPreviewUrl('s', 'jpg');
                    if (!preg_match('#^https?://#i', $thumbUrl)) {
                        $thumbUrl = $siteUrl . ltrim($thumbUrl, '/');
                    }
                    
                    $html[] = '<div class="cover-item" data-filename="' . htmlspecialchars($img->getFilename(), ENT_QUOTES, 'UTF-8') . '" style="cursor: pointer; ' . $border . ' border-radius: 4px; overflow: hidden; width: 100px; height: 100px;">';
                    $html[] = '<img src="' . htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') . '" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;" title="' . htmlspecialchars($img->getTitle() ?: $img->getFilename(), ENT_QUOTES, 'UTF-8') . '" />';
                    $html[] = '</div>';
                }
                
                $html[] = '</div>';
                $html[] = '<div class="mt-2"><button type="button" class="btn btn-sm btn-outline-danger btn-clear-cover">' . Text::_('JCLEAR') . '</button></div>';
            }
        }
        
        $html[] = '</div>';

        return implode('', $html);
    }
}
