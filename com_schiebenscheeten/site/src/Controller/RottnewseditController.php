<?php
namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

\defined('_JEXEC') or die;

/**
 * Rottnewsedit Controller
 */
class RottnewseditController extends FormController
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
		$rottId = (int) (!empty($data['rott_id']) ? $data['rott_id'] : 0);

		// Security Check: Is the user a webmaster for this Rott?
		$user = Factory::getUser();
		if ($user->guest) {
			$app->enqueueMessage('Bitte loggen Sie sich ein.', 'error');
			$this->setRedirect(Route::_('index.php?option=com_users&view=login', false));
			return false;
		}

		if ($rottId === 0) {
			$app->enqueueMessage('Kein Rott angegeben.', 'error');
			$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=start', false));
			return false;
		}

		$db    = Factory::getContainer()->get('DatabaseDriver');
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($db->quoteName('rott_id') . ' = ' . $rottId);
		
		$db->setQuery($query);
		$isWebmaster = (int) $db->loadResult();

		if ($isWebmaster === 0) {
			$app->enqueueMessage('Sie haben keine Berechtigung, News für dieses Rott zu verfassen.', 'error');
			$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $rottId, false));
			return false;
		}

		// Save the data
		$model = $this->getModel('Rottnewsedit', 'Site');
		if ($model->save($data)) {
			$app->enqueueMessage('Eintrag erfolgreich gespeichert.', 'success');
			// Clear user state
			$app->setUserState('com_schiebenscheeten.edit.rottnews.data', null);
			$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=rott&id=' . $rottId, false));
			return true;
		} else {
			$app->enqueueMessage($model->getError(), 'error');
			$app->setUserState('com_schiebenscheeten.edit.rottnews.data', $data);
			$id = (int) (!empty($data['id']) ? $data['id'] : 0);
			$url = 'index.php?option=com_schiebenscheeten&view=rottnewsedit&rott_id=' . $rottId;
			if ($id) $url .= '&id=' . $id;
			$this->setRedirect(Route::_($url, false));
			return false;
		}
	}
}
