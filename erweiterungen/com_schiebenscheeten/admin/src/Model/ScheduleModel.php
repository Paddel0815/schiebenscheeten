<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\AdminModel;

class ScheduleModel extends AdminModel
{
	public function getTable($type = 'Schedule', $prefix = 'Administrator', $config = [])
	{
		return parent::getTable($type, $prefix, $config);
	}

	public function getForm($data = [], $loadData = true)
	{
		$app = Factory::getApplication();

		$form = $this->loadForm('com_schiebenscheeten.schedule', 'schedule', [
			'control' => 'jform',
			'load_data' => $loadData
		]);

		if (empty($form)) {
			return false;
		}

		return $form;
	}

	protected function loadFormData()
	{
		$data = Factory::getApplication()->getUserState('com_schiebenscheeten.edit.schedule.data', []);

		if (empty($data)) {
			$data = $this->getItem();
			
			// Set defaults for new items based on current filters
			if ($data->id == 0) {
				$app = Factory::getApplication();
				$data->event_year = $app->getUserState('com_schiebenscheeten.schedules.filter.event_year');
				$data->schedule_type = $app->getUserState('com_schiebenscheeten.schedules.filter.schedule_type', 'sunday');
			}
		}

		return $data;
	}
}
