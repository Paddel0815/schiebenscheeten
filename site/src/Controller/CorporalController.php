<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;

class CorporalController extends BaseController
{
	public function saveHonors(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$model = $this->getModel('Corporal', 'Site');
		$data = $this->input->post->getArray();

		try {
			$model->saveHonors($data);
			$this->setMessage('Jubiläen und Ehrungen gespeichert.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$params = [];

		foreach (['event_year', 'target_year', 'rott_id', 'archive'] as $key) {
			if (isset($data[$key]) && (string) $data[$key] !== '') {
				$params[$key] = (int) $data[$key];
			}
		}

		$this->setRedirect(RouteService::view('corporal', $params, false));
	}
}
