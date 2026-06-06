<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;

class RottpokalController extends BaseController
{
	public function addEntry(): void
	{
		$this->handle('addEntry');
	}

	public function saveShot(): void
	{
		$this->handle('saveShot');
	}

	public function saveFlags(): void
	{
		$this->handle('saveFlags');
	}

	public function search(): void
	{
		$app = Factory::getApplication();
		$model = $this->getModel('Rottpokal', 'Site');
		$app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
		$app->setHeader('Cache-Control', 'no-store', true);

		try {
			echo json_encode([
				'items' => $model->searchJson(
					$this->input->getString('q', ''),
					$this->input->getInt('event_year', 0),
					$this->input->getInt('rott_id', 0)
				),
			], JSON_UNESCAPED_UNICODE);
		} catch (\Throwable $exception) {
			http_response_code(500);
			echo json_encode(['error' => $exception->getMessage()], JSON_UNESCAPED_UNICODE);
		}

		$app->close();
	}

	private function handle(string $method): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		$model = $this->getModel('Rottpokal', 'Site');
		$data = $this->input->post->getArray();

		try {
			$model->{$method}($data);
			$this->setMessage('Rottpokal gespeichert.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$rott = (int) ($data['rott_id'] ?? 0);
		$eventYear = (int) ($data['event_year'] ?? 0);
		$params = [];

		if ($eventYear > 0) {
			$params['event_year'] = $eventYear;
		}

		if ($rott > 0) {
			$params['rott_id'] = $rott;
		}

		$this->setRedirect(RouteService::view('rottpokal', $params, false));
	}
}
