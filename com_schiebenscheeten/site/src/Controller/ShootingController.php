<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;

class ShootingController extends BaseController
{
	public function saveShot(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Shooting', 'Site');

		try {
			$model->saveShot($this->input->post->getArray());
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_SHOT_SAVED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$competition = $this->input->post->getCmd('competition_code', '2');
		$this->setRedirect(RouteService::view('shooting', ['competition_code' => $competition], false));
	}

	public function approveLive(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Shooting', 'Site');

		try {
			$model->approveLive($this->input->post->getArray());
			$this->setMessage('Live-Freigabe gespeichert.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$competition = $this->input->post->getCmd('competition_code', '2');
		$this->setRedirect(RouteService::view('shooting', ['competition_code' => $competition], false));
	}
}
