<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;

class HistoricofficersModel extends ListModel
{
	public function __construct($config = [])
	{
		if (empty($config['filter_fields'])) {
			$config['filter_fields'] = [
				'id', 'a.id',
				'status_code', 'a.status_code',
				'firstname', 'a.firstname',
				'lastname', 'a.lastname',
				'rott_id', 'a.rott_id',
				'rott_title', 'r.title'
			];
		}
		parent::__construct($config);
	}

	protected function populateState($ordering = null, $direction = null)
	{
		$app = Factory::getApplication();
		
		$search = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
		$this->setState('filter.search', $search);
		
		$status = $app->getUserStateFromRequest($this->context . '.filter.status_code', 'filter_status_code', 'O');
		$this->setState('filter.status_code', $status);
		
		parent::populateState('a.lastname', 'ASC');
	}

	protected function getListQuery()
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		
		$query->select('a.*, r.title as rott_title')
			->from($db->quoteName('#__schiebenscheeten_historic_officers', 'a'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON a.rott_id = r.id');
			
		$search = $this->getState('filter.search');
		if (!empty($search)) {
			$search = $db->quote('%' . str_replace(' ', '%', $db->escape($search, true) . '%'));
			$query->where('(' . $db->quoteName('a.firstname') . ' LIKE ' . $search . 
						  ' OR ' . $db->quoteName('a.lastname') . ' LIKE ' . $search . ')');
		}
		
		$status = $this->getState('filter.status_code', 'O');
		$query->where($db->quoteName('a.status_code') . ' = ' . $db->quote($status));

		$orderCol = $this->state->get('list.ordering', 'a.lastname');
		$orderDirn = $this->state->get('list.direction', 'ASC');
		$query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn) . ', a.firstname ASC');
		
		return $query;
	}
}
