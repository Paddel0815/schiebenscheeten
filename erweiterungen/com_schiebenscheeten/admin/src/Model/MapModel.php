<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Factory;

class MapModel extends BaseDatabaseModel
{
	public function getAddresses()
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		
		$query->select('a.*, r.color as rott_color')
			->from($db->quoteName('#__schiebenscheeten_addresses', 'a'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON ' . $db->quoteName('a.rott_id') . ' = ' . $db->quoteName('r.id'));
			
		$db->setQuery($query);
		return $db->loadObjectList() ?: [];
	}

	public function getPolygons()
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		
		$query->select('p.*, r.color as rott_color, r.title as rott_title')
			->from($db->quoteName('#__schiebenscheeten_rott_polygons', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON ' . $db->quoteName('p.rott_id') . ' = ' . $db->quoteName('r.id'));
			
		$db->setQuery($query);
		return $db->loadObjectList() ?: [];
	}
	
	public function getRotts()
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		$query->select('*')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);
		return $db->loadObjectList() ?: [];
	}
}
