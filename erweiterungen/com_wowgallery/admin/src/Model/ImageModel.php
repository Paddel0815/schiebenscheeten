<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Factory;
use Joomla\Registry\Registry;

class ImageModel extends AdminModel
{
    public function getForm($data = array(), $loadData = true)
    {
        $form = $this->loadForm('com_wowgallery.image', 'image', array('control' => 'jform', 'load_data' => $loadData));

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    protected function loadFormData()
    {
        $data = Factory::getApplication()->getUserState('com_wowgallery.edit.image.data', array());

        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }
    
    public function getItem($pk = null)
    {
        $item = parent::getItem($pk);
        
        if ($item && $item->id > 0) {
            // Load tags
            $db = $this->getDatabase();
            $query = $db->getQuery(true)
                ->select($db->quoteName('tag_id'))
                ->from($db->quoteName('#__wowgallery_image_tags'))
                ->where($db->quoteName('image_id') . ' = ' . (int) $item->id);
                
            $item->tags = $db->setQuery($query)->loadColumn();
        }
        
        return $item;
    }

    public function save($data)
    {
        // Extract tags to save them separately since they are in a pivot table
        $tags = isset($data['tags']) ? (array) $data['tags'] : [];
        unset($data['tags']);



        $data['modified'] = Factory::getDate()->toSql();

        if (parent::save($data)) {
            $id = $this->getState($this->getName() . '.id');
            $this->saveTags($id, $tags);
            return true;
        }

        return false;
    }

    private function saveTags($imageId, array $tags)
    {
        $db = $this->getDatabase();

        // Delete existing tags
        $query = $db->getQuery(true)
            ->delete($db->quoteName('#__wowgallery_image_tags'))
            ->where($db->quoteName('image_id') . ' = ' . (int) $imageId);
        $db->setQuery($query)->execute();

        // Insert new tags
        if (!empty($tags)) {
            $query = $db->getQuery(true)
                ->insert($db->quoteName('#__wowgallery_image_tags'))
                ->columns([$db->quoteName('image_id'), $db->quoteName('tag_id')]);
                
            foreach ($tags as $tagId) {
                if ($tagId > 0) {
                    $query->values((int) $imageId . ', ' . (int) $tagId);
                }
            }
            $db->setQuery($query)->execute();
        }
    }
}
