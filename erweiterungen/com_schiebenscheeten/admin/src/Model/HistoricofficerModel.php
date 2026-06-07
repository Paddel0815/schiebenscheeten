<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\AdminModel;

class HistoricofficerModel extends AdminModel
{
	public function getTable($type = 'HistoricOfficer', $prefix = 'Administrator', $config = [])
	{
		return parent::getTable($type, $prefix, $config);
	}

	public function getForm($data = [], $loadData = true)
	{
		$form = $this->loadForm(
			'com_schiebenscheeten.historic_officer',
			'historic_officer',
			['control' => 'jform', 'load_data' => $loadData]
		);

		if (empty($form)) {
			return false;
		}

		return $form;
	}

	protected function loadFormData()
	{
		$data = Factory::getApplication()->getUserState(
			'com_schiebenscheeten.edit.historic_officer.data',
			[]
		);

		if (empty($data)) {
			$data = $this->getItem();
			
			if (!empty($data->history_json)) {
				$history = json_decode($data->history_json, true);
				if (is_array($history)) {
					$data->history = $history;
				}
			}
		}

		return $data;
	}
	
	public function save($data)
	{
		if (isset($data['history']) && is_array($data['history'])) {
			$data['history_json'] = json_encode(array_values($data['history']), JSON_UNESCAPED_UNICODE);
		} else {
			$data['history_json'] = '[]';
		}
		
		$isNew = empty($data['id']);
		if ($isNew) {
			$data['created'] = Factory::getDate()->toSql();
			$data['created_by'] = Factory::getUser()->id;
		} else {
			$data['modified'] = Factory::getDate()->toSql();
			$data['modified_by'] = Factory::getUser()->id;
		}

		return parent::save($data);
	}
}
