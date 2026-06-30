<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Table\Table;

\defined('_JEXEC') or die;

/**
 * Rottedit Model
 */
class RotteditModel extends FormModel
{
	/**
	 * Method to get the form object.
	 */
	public function getForm($data = [], $loadData = true)
	{
		$form = $this->loadForm('com_schiebenscheeten.rottedit', 'rottedit', ['control' => 'jform', 'load_data' => $loadData]);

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
		// Check the session for previously entered form data.
		$app  = Factory::getApplication();
		$data = $app->getUserState('com_schiebenscheeten.edit.rottedit.data', []);

		if (empty($data))
		{
			$id = $app->input->getInt('id', 0);

			if ($id)
			{
				$db    = $this->getDatabase();
				$query = $db->getQuery(true);
				$query->select('*')
					->from($db->quoteName('#__schiebenscheeten_rotts'))
					->where($db->quoteName('id') . ' = :id')
					->bind(':id', $id);
				$db->setQuery($query);
				$data = $db->loadAssoc();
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
		if ($id === 0) return false;

		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		$fields = [
			$db->quoteName('description') . ' = ' . $db->quote($data['description']),
			$db->quoteName('image_url') . ' = ' . $db->quote($data['image_url']),
			$db->quoteName('meeting_place') . ' = ' . $db->quote($data['meeting_place'])
		];

		$conditions = [
			$db->quoteName('id') . ' = ' . $id
		];

		$query->update($db->quoteName('#__schiebenscheeten_rotts'))
			->set($fields)
			->where($conditions);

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
