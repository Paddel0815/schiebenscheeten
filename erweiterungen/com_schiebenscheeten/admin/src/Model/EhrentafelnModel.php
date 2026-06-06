<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\DatabaseDriver;

class EhrentafelnModel extends ListModel
{
    public function __construct($config = [])
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'king_year', 'a.king_year',
                'name', 'a.lastname'
            ];
        }
        parent::__construct($config);
    }

    /**
     * Hole alle erwachsenen Könige
     */
    public function getAdultKings()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);
        $query->select('*')
              ->from($db->quoteName('#__schiebenscheeten_participants'))
              ->where($db->quoteName('is_former_king') . ' = 1')
              ->order($db->quoteName('king_year') . ' DESC');
        
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    /**
     * Hole alle Kinderkönige
     */
    public function getChildKings()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);
        $query->select('*')
              ->from($db->quoteName('#__schiebenscheeten_child_kings'))
              ->order($db->quoteName('king_year') . ' DESC');
        
        $db->setQuery($query);
        return $db->loadObjectList();
    }
}
