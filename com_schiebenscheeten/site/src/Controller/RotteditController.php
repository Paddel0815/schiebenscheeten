<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

\defined('_JEXEC') or die;

/**
 * Rottedit Controller
 */
class RotteditController extends FormController
{
	/**
	 * Method to save a record.
	 */
	public function save($key = null, $urlVar = null)
	{
		// Check for request forgeries.
		$this->checkToken();

		$app   = Factory::getApplication();
		$input = $app->input;
		$data  = $input->post->get('jform', [], 'array');
		$id    = (int) (!empty($data['id']) ? $data['id'] : 0);

		// Security Check: Is the user a webmaster for this Rott?
		$user = Factory::getUser();
		if ($user->guest) {
			$app->enqueueMessage('Bitte loggen Sie sich ein.', 'error');
			$this->setRedirect(Route::_('index.php?option=com_users&view=login', false));
			return false;
		}

		$db    = Factory::getContainer()->get('DatabaseDriver');
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($db->quoteName('rott_id') . ' = ' . $id);
		
		$db->setQuery($query);
		$isWebmaster = (int) $db->loadResult();

		if ($isWebmaster === 0) {
			$app->enqueueMessage('Sie haben keine Berechtigung, die Inhalte dieses Rotts zu bearbeiten.', 'error');
			$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $id, false));
			return false;
		}

		// Save the data
		$model = $this->getModel('Rottedit', 'Site');
		if ($model->save($data)) {
			$app->enqueueMessage('Rott-Inhalte erfolgreich gespeichert.', 'success');
			// Clear user state
			$app->setUserState('com_schiebenscheeten.edit.rottedit.data', null);
			$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $id, false));
			return true;
		} else {
			$app->enqueueMessage($model->getError(), 'error');
			$app->setUserState('com_schiebenscheeten.edit.rottedit.data', $data);
			$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=rottedit&id=' . $id, false));
			return false;
		}
	}
}
