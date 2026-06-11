<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class SchedulesController extends AdminController
{
	public function getModel($name = 'Schedule', $prefix = 'Administrator', $config = ['ignore_request' => true])
	{
		return parent::getModel($name, $prefix, $config);
	}

	public function copyFromPreviousYear()
	{
		$this->checkToken();

		$app = Factory::getApplication();
		$db = Factory::getContainer()->get('DatabaseDriver');

		// Get current filters
		$currentYear = $app->getUserState('com_schiebenscheeten.schedules.filter.event_year');
		$scheduleType = $app->getUserState('com_schiebenscheeten.schedules.filter.schedule_type', 'sunday');

		if (!$currentYear) {
			$this->setRedirect('index.php?option=com_schiebenscheeten&view=schedules', 'Fehler: Es ist kein Fest-Jahr ausgewählt.', 'error');
			return;
		}

		// Find the most recent year before the current year that has entries of this type
		$query = $db->getQuery(true)
			->select('event_year')
			->from($db->quoteName('#__schiebenscheeten_schedules'))
			->where('event_year < ' . (int) $currentYear)
			->where('schedule_type = ' . $db->quote($scheduleType))
			->order('event_year DESC')
			->setLimit(1);
		
		$db->setQuery($query);
		$prevYear = $db->loadResult();

		if (!$prevYear) {
			$this->setRedirect('index.php?option=com_schiebenscheeten&view=schedules', 'Es gibt keine Programmpunkte im Vorjahr für diesen Tag, die kopiert werden könnten.', 'warning');
			return;
		}

		// Copy the items
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_schedules'))
			->where('event_year = ' . (int) $prevYear)
			->where('schedule_type = ' . $db->quote($scheduleType));
		
		$db->setQuery($query);
		$itemsToCopy = $db->loadObjectList();

		if (empty($itemsToCopy)) {
			$this->setRedirect('index.php?option=com_schiebenscheeten&view=schedules', 'Keine Programmpunkte gefunden.', 'warning');
			return;
		}

		$count = 0;
		foreach ($itemsToCopy as $item) {
			$insert = new \stdClass();
			$insert->event_year = $currentYear;
			$insert->schedule_type = $item->schedule_type;
			$insert->day_title = $item->day_title;
			$insert->start_time = $item->start_time;
			$insert->end_time = $item->end_time;
			$insert->title = $item->title;
			$insert->location = $item->location;
			$insert->description = $item->description;
			$insert->ordering = $item->ordering;

			$db->insertObject('#__schiebenscheeten_schedules', $insert);
			$count++;
		}

		$this->setRedirect('index.php?option=com_schiebenscheeten&view=schedules', sprintf('%d Programmpunkte aus dem Jahr %d wurden erfolgreich kopiert.', $count, $prevYear), 'message');
	}
}
