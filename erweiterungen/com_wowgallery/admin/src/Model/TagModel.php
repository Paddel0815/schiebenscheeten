<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Factory;

class TagModel extends AdminModel
{
    public function getForm($data = array(), $loadData = true)
    {
        $form = $this->loadForm('com_wowgallery.tag', 'tag', array('control' => 'jform', 'load_data' => $loadData));

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    protected function loadFormData()
    {
        $data = Factory::getApplication()->getUserState('com_wowgallery.edit.tag.data', array());

        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }

    public function save($data)
    {
        if (empty($data['alias']) && !empty($data['title'])) {
            $data['alias'] = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($data['title']);
        } else {
            $data['alias'] = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($data['alias']);
        }
        
        return parent::save($data);
    }
}
