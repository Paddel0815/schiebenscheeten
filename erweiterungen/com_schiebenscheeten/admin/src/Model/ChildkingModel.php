<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\AdminModel;

class ChildkingModel extends AdminModel
{
    public function getTable( = 'ChildKing',  = 'Administrator',  = [])
    {
        return parent::getTable(, , );
    }

    public function getForm( = [],  = true)
    {
         = ->loadForm('com_schiebenscheeten.childking', 'childking', ['control' => 'jform', 'load_data' => ]);
        return ;
    }

    protected function loadFormData()
    {
         = ->getItem();
        return ;
    }
}