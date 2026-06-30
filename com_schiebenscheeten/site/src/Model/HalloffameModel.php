<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

use Joomla\CMS\MVC\Model\ItemModel;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Halloffame Model
 */
class HalloffameModel extends ItemModel
{
	/**
	 * Get the amtierenden König (Current King)
	 */
	public function getCurrentKing()
	{
		$db    = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('is_former_king') . ' = 1')
			->order($db->quoteName('king_year') . ' DESC');
			
		$db->setQuery($query, 0, 1);
		return $db->loadObject();
	}

	/**
	 * Get all Kings ordered by Year DESC
	 */
	public function getKings()
	{
		$db    = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('is_former_king') . ' = 1')
			->where($db->quoteName('king_year') . ' IS NOT NULL')
			->order($db->quoteName('king_year') . ' DESC');
			
		$db->setQuery($query);
		return $db->loadObjectList();
	}
}
