<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;

class AddressesModel extends ListModel
{
	public function __construct($config = [])
	{
		if (empty($config['filter_fields'])) {
			$config['filter_fields'] = [
				'id', 'a.id',
				'street', 'a.street',
				'housenumber', 'a.housenumber',
				'rott_id', 'a.rott_id',
				'rott_title', 'r.title',
				'manual_override', 'a.manual_override'
			];
		}
		parent::__construct($config);
	}

	protected function populateState($ordering = null, $direction = null)
	{
		$app = Factory::getApplication();
		
		$search = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
		$this->setState('filter.search', $search);
		
		$rott = $app->getUserStateFromRequest($this->context . '.filter.rott_id', 'filter_rott_id', '');
		$this->setState('filter.rott_id', $rott);
		
		parent::populateState('a.street', 'ASC');
	}

	protected function getListQuery()
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true);
		
		$query->select('a.*, r.title as rott_title, r.color as rott_color')
			->from($db->quoteName('#__schiebenscheeten_addresses', 'a'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON ' . $db->quoteName('a.rott_id') . ' = ' . $db->quoteName('r.id'));
			
		$search = $this->getState('filter.search');
		if (!empty($search)) {
			$search = $db->quote('%' . str_replace(' ', '%', $db->escape($search, true) . '%'));
			$query->where('(' . $db->quoteName('a.street') . ' LIKE ' . $search . 
						  ' OR ' . $db->quoteName('a.housenumber') . ' LIKE ' . $search . ')');
		}
		
		$rott = $this->getState('filter.rott_id');
		if ($rott !== '') {
			if ($rott == '0') {
				$query->where($db->quoteName('a.rott_id') . ' IS NULL');
			} else {
				$query->where($db->quoteName('a.rott_id') . ' = ' . (int)$rott);
			}
		}

		$orderCol = $this->state->get('list.ordering', 'a.street');
		$orderDirn = $this->state->get('list.direction', 'ASC');
		if ($orderCol == 'a.street') {
		    $query->order($db->quoteName('a.street') . ' ' . $orderDirn . ', CAST(' . $db->quoteName('a.housenumber') . ' AS UNSIGNED) ASC');
		} else {
		    $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));
		}
		
		return $query;
	}
}
