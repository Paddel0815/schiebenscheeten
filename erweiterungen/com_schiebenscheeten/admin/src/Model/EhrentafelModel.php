<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\AdminModel;

class EhrentafelModel extends AdminModel
{
    public function getTable($type = 'Participant', $prefix = 'Administrator', $config = [])
    {
        return parent::getTable($type, $prefix, $config);
    }

    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm('com_schiebenscheeten.ehrentafel', 'ehrentafel', ['control' => 'jform', 'load_data' => $loadData]);
        return $form;
    }

    protected function loadFormData()
    {
        $data = $this->getItem();
        return $data;
    }
}