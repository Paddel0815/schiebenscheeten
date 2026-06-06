<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\AdminModel;

class EhrentafelModel extends AdminModel
{
    public function getTable( = 'Participant',  = 'Administrator',  = [])
    {
        return parent::getTable(, , );
    }

    public function getForm( = [],  = true)
    {
         = ->loadForm('com_schiebenscheeten.ehrentafel', 'ehrentafel', ['control' => 'jform', 'load_data' => ]);
        return ;
    }

    protected function loadFormData()
    {
         = ->getItem();
        return ;
    }
}