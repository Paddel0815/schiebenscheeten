<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;

class SchedulesModel extends ListModel
{
	public function __construct($config = [])
	{
		if (empty($config['filter_fields'])) {
			$config['filter_fields'] = [
				'id', 'a.id',
				'event_year', 'a.event_year',
				'schedule_type', 'a.schedule_type',
				'day_title', 'a.day_title',
				'start_time', 'a.start_time',
				'end_time', 'a.end_time',
				'title', 'a.title',
				'location', 'a.location',
				'ordering', 'a.ordering',
			];
		}

		parent::__construct($config);
	}

	protected function populateState($ordering = 'a.ordering', $direction = 'asc')
	{
		$app = Factory::getApplication();

		$eventYear = $app->getUserStateFromRequest($this->context . '.filter.event_year', 'filter_event_year', '');
		if (empty($eventYear)) {
			// Get default working event
			$db = $this->getDatabase();
			$query = $db->getQuery(true)
				->select('event_year')
				->from($db->quoteName('#__schiebenscheeten_events'))
				->where('is_active = 1')
				->order('event_year DESC')
				->setLimit(1);
			$db->setQuery($query);
			$activeEventYear = $db->loadResult();
			
			if ($activeEventYear) {
				$eventYear = $activeEventYear;
				$app->setUserState($this->context . '.filter.event_year', $eventYear);
			}
		}
		$this->setState('filter.event_year', $eventYear);

		$scheduleType = $app->getUserStateFromRequest($this->context . '.filter.schedule_type', 'filter_schedule_type', 'adult');
		$this->setState('filter.schedule_type', $scheduleType);

		parent::populateState($ordering, $direction);
	}

	protected function getListQuery()
	{
		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		$query->select('a.*')
			->from($db->quoteName('#__schiebenscheeten_schedules', 'a'));

		$eventYear = $this->getState('filter.event_year');
		if (!empty($eventYear)) {
			$query->where('a.event_year = ' . (int) $eventYear);
		}

		$scheduleType = $this->getState('filter.schedule_type');
		if (!empty($scheduleType)) {
			$query->where('a.schedule_type = ' . $db->quote($scheduleType));
		}

		$orderCol  = $this->state->get('list.ordering', 'a.ordering');
		$orderDirn = $this->state->get('list.direction', 'ASC');
		if ($orderCol == 'a.ordering') {
			$orderCol = 'a.ordering ' . $orderDirn . ', a.start_time';
		}
		$query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

		return $query;
	}
}
