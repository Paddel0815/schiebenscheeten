<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

use Joomla\CMS\MVC\Model\ListModel;

\defined('_JEXEC') or die;

/**
 * Trophyroom Model
 */
class TrophyroomModel extends ListModel
{
	/**
	 * Build an SQL query to load the list data.
	 *
	 * @return  \Joomla\Database\DatabaseQuery
	 */
	protected function getListQuery()
	{
		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		$query->select('*')
			->from($db->quoteName('#__schiebenscheeten_competitions'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');

		return $query;
	}
}
