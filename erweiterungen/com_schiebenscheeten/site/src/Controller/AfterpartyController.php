<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;

class AfterpartyController extends BaseController
{
	public function checkIn(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Afterparty', 'Site');

		try {
			$model->checkIn($this->input->post->getArray());
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_AFTERPARTY_REGISTERED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(RouteService::view('afterparty', [], false));
	}

	public function saveFee(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Afterparty', 'Site');

		try {
			$model->saveRottFee($this->input->post->getArray());
			$this->setMessage('Nachfeier-Beitrag für dein Rott gespeichert.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(RouteService::view('afterparty', [], false));
	}

	public function search(): void
	{
		$app = Factory::getApplication();
		$app->setHeader('Content-Type', 'application/json; charset=utf-8', true);

		try {
			$model = $this->getModel('Afterparty', 'Site');
			echo json_encode(['items' => $model->searchJson($this->input->getString('q', ''))], JSON_UNESCAPED_UNICODE);
		} catch (\Throwable $exception) {
			$app->setHeader('Status', '500', true);
			echo json_encode(['error' => $exception->getMessage()], JSON_UNESCAPED_UNICODE);
		}

		$app->close();
	}

	public function deleteRegistration(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Afterparty', 'Site');
		$registrationId = $this->input->post->getInt('registration_id', 0);
		$return = $this->input->post->getBase64('return', '');

		try {
			$model->deleteRegistration($registrationId);
			$this->setMessage('Nachfeier-Einschreibung erfolgreich entfernt.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		if ($return) {
			$this->setRedirect(base64_decode($return));
		} else {
			$this->setRedirect(RouteService::view('afterpartyregistrations', [], false));
		}
	}
}
