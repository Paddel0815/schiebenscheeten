<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class AccessController extends BaseController
{
	public function saveRottUser(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$this->save('saveRottUser');
	}

	public function saveShootingUser(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$this->save('saveShootingUser');
	}

	public function saveOfficerUser(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$this->save('saveOfficerUser');
	}

	public function deleteRottUser(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$this->delete('deleteRottUser');
	}

	public function deleteOfficerUser(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$this->delete('deleteOfficerUser');
	}

	public function deleteShootingUser(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$this->delete('deleteShootingUser');
	}

	private function save(string $method): void
	{
		$model = $this->getModel('Access', 'Administrator');

		try {
			$model->{$method}($this->input->post->getArray());
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_ACCESS_SAVED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=access', false));
	}

	private function delete(string $method): void
	{
		$model = $this->getModel('Access', 'Administrator');

		try {
			$model->{$method}($this->input->post->getInt('user_id'));
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_ACCESS_DELETED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=access', false));
	}
}
