<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Trophytimeline Model
 */
class TrophytimelineModel extends ListModel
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
		$app   = Factory::getApplication();
		$code  = $app->input->getString('code', '1');

		$query->select([
				$db->quoteName('e.event_year'),
				$db->quoteName('p.firstname'),
				$db->quoteName('p.lastname'),
				$db->quoteName('e.rott_id')
			])
			->from($db->quoteName('#__schiebenscheeten_shooting_entries', 'e'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON ' . $db->quoteName('e.participant_id') . ' = ' . $db->quoteName('p.id'))
			->where($db->quoteName('e.competition_code') . ' = ' . $db->quote($code))
			->where($db->quoteName('e.winner') . ' = 1')
			->order($db->quoteName('e.event_year') . ' DESC');

		return $query;
	}

	/**
	 * Get the competition details
	 */
	public function getCompetition()
	{
		$db    = $this->getDatabase();
		$query = $db->getQuery(true);
		$app   = Factory::getApplication();
		$code  = $app->input->getString('code', '1');

		$query->select('*')
			->from($db->quoteName('#__schiebenscheeten_competitions'))
			->where($db->quoteName('code') . ' = ' . $db->quote($code));

		$db->setQuery($query);
		return $db->loadObject();
	}
}
