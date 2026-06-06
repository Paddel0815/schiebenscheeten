<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\AdminModel;

class StrassenModel extends AdminModel
{
    public function getForm($data = [], $loadData = true)
    {
        return false; // Keine klassische XML Form
    }

    public function getRotts()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select($db->quoteName(['id', 'title', 'geojson_polygon']))
            ->from($db->quoteName('#__schiebenscheeten_rotts'))
            ->order($db->quoteName('ordering') . ' ASC');
            
        $db->setQuery($query);
        return $db->loadObjectList();
    }

    public function getStrassen()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select($db->quoteName(['s.id', 's.name', 's.rott_id', 'r.title', 'r.title', 'rott_title']))
            ->from($db->quoteName('#__schiebenscheeten_strassen', 's'))
            ->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON ' . $db->quoteName('s.rott_id') . ' = ' . $db->quoteName('r.id'))
            ->order($db->quoteName('s.name') . ' ASC');
            
        // Fix column alias
        $query->clear('select');
        $query->select([
            $db->quoteName('s.id'),
            $db->quoteName('s.name'),
            $db->quoteName('s.rott_id'),
            $db->quoteName('r.title', 'rott_title')
        ]);
        
        $db->setQuery($query);
        return $db->loadObjectList();
    }
}
