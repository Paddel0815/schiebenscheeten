<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

use Joomla\CMS\MVC\Model\ItemModel;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Rott Model
 *
 * @since  1.0.0
 */
class RottModel extends ItemModel
{
	/**
	 * Method to auto-populate the model state.
	 *
	 * @return  void
	 */
	protected function populateState()
	{
		$app = Factory::getApplication();

		// Get the Rott ID from the URL
		$id = $app->input->getInt('id', 0);
		$this->setState('rott.id', $id);

		parent::populateState();
	}

	/**
	 * Method to get the Rott data.
	 *
	 * @param   integer  $id  The id of the Rott.
	 *
	 * @return  mixed    Object on success, false on failure.
	 */
	public function getItem($id = null)
	{
		$id = (!empty($id)) ? $id : (int) $this->getState('rott.id');

		if ($id === 0)
		{
			return false;
		}

		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		$query->select('*')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('id') . ' = :id')
			->bind(':id', $id);

		$db->setQuery($query);

		$item = $db->loadObject();

		// Dummy description if none exists (for Phase 2, until Phase 3 editing is built)
		if ($item && !isset($item->description))
		{
			$item->description = "Hier entsteht in Kürze der neue Webauftritt des Rotts. Die Rott-Webmaster werden diesen Text demnächst anpassen können.";
		}

		return $item;
	}

	/**
	 * Holt die aktuellen Offiziere des Rotts.
	 */
	public function getOfficers($id = null)
	{
		$id = (!empty($id)) ? $id : (int) $this->getState('rott.id');

		if ($id === 0) return [];

		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		// Hole Offiziere des aktuellen Festes (oder des letzten aktiven)
		$subQuery = $db->getQuery(true)
			->select('MAX(event_year)')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('is_active') . ' = 1');

		$query->select($db->quoteName(['firstname', 'lastname', 'officer_rank_title', 'status_code']))
			->from($db->quoteName('#__schiebenscheeten_event_officers'))
			->where($db->quoteName('rott_id') . ' = :id')
			->where($db->quoteName('event_year') . ' = (' . $subQuery . ')')
			->order($db->quoteName('officer_order') . ' ASC')
			->bind(':id', $id);

		$db->setQuery($query);
		return $db->loadObjectList() ?: [];
	}

	/**
	 * Holt die historischen Könige des Rotts.
	 */
	public function getKings($id = null)
	{
		$id = (!empty($id)) ? $id : (int) $this->getState('rott.id');

		if ($id === 0) return [];

		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		$query->select($db->quoteName(['firstname', 'lastname', 'king_year']))
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('current_rott_id') . ' = :id')
			->where($db->quoteName('is_former_king') . ' = 1')
			->order($db->quoteName('king_year') . ' DESC')
			->bind(':id', $id);

		$db->setQuery($query);
		return $db->loadObjectList() ?: [];
	}
}
