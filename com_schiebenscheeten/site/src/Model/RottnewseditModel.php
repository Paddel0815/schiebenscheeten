<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\Factory;

\defined('_JEXEC') or die;

/**
 * Rottnewsedit Model
 */
class RottnewseditModel extends FormModel
{
	/**
	 * Method to get the form object.
	 */
	public function getForm($data = [], $loadData = true)
	{
		$form = $this->loadForm('com_schiebenscheeten.rottnews', 'rottnews', ['control' => 'jform', 'load_data' => $loadData]);

		if (empty($form))
		{
			return false;
		}

		return $form;
	}

	/**
	 * Method to get the data that should be injected in the form.
	 */
	protected function loadFormData()
	{
		$app  = Factory::getApplication();
		$data = $app->getUserState('com_schiebenscheeten.edit.rottnews.data', []);

		if (empty($data))
		{
			$id = $app->input->getInt('id', 0);
			$rottId = $app->input->getInt('rott_id', 0);

			if ($id)
			{
				$db    = $this->getDatabase();
				$query = $db->getQuery(true);
				$query->select('*')
					->from($db->quoteName('#__schiebenscheeten_feed'))
					->where($db->quoteName('id') . ' = :id')
					->bind(':id', $id);
				$db->setQuery($query);
				$data = $db->loadAssoc();
			}
			else
			{
				// New item
				$data['rott_id'] = $rottId;
			}
		}

		return $data;
	}

	/**
	 * Method to save the form data.
	 */
	public function save($data)
	{
		$id = (!empty($data['id'])) ? (int) $data['id'] : 0;
		$rottId = (int) $data['rott_id'];

		if ($rottId === 0) return false;

		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		// Format dates properly
		$eventDate = !empty($data['event_date']) ? $db->quote($data['event_date']) : 'NULL';

		if ($id > 0)
		{
			// Update
			$fields = [
				$db->quoteName('type') . ' = ' . $db->quote($data['type']),
				$db->quoteName('title') . ' = ' . $db->quote($data['title']),
				$db->quoteName('description') . ' = ' . $db->quote($data['description']),
				$db->quoteName('event_date') . ' = ' . $eventDate,
				$db->quoteName('location') . ' = ' . $db->quote($data['location'])
			];

			$conditions = [
				$db->quoteName('id') . ' = ' . $id,
				$db->quoteName('rott_id') . ' = ' . $rottId
			];

			$query->update($db->quoteName('#__schiebenscheeten_feed'))
				->set($fields)
				->where($conditions);
		}
		else
		{
			// Insert
			$columns = ['rott_id', 'type', 'title', 'description', 'event_date', 'location'];
			$values  = [
				$rottId > 0 ? $rottId : 'NULL',
				$db->quote($data['type']),
				$db->quote($data['title']),
				$db->quote($data['description']),
				$eventDate,
				$db->quote($data['location'])
			];

			$query->insert($db->quoteName('#__schiebenscheeten_feed'))
				->columns($db->quoteName($columns))
				->values(implode(',', $values));
		}

		$db->setQuery($query);

		try {
			$db->execute();
			return true;
		} catch (\Exception $e) {
			$this->setError($e->getMessage());
			return false;
		}
	}
}
