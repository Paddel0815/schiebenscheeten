<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class ParticipantsController extends BaseController
{
	public function save(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Participants', 'Administrator');

		try {
			$model->saveParticipant($this->input->post->getArray());
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_PARTICIPANT_SAVED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=participants', false));
	}

	public function delete(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Participants', 'Administrator');

		try {
			$user = Factory::getApplication()->getIdentity();

			if (!$user->authorise('core.delete', 'com_schiebenscheeten')) {
				throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'));
			}

			$deleted = $model->deleteParticipant($this->input->post->getInt('id'));
			$this->setMessage($deleted > 1 ? $deleted . ' Personendatensätze endgültig gelöscht.' : 'Person endgültig gelöscht.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=participants', false));
	}
}
