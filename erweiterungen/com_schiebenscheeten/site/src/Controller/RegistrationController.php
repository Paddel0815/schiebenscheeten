<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;

class RegistrationController extends BaseController
{
	public function checkIn(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Registration', 'Site');

		try {
			$model->checkIn($this->input->post->getArray());
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_REGISTERED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->redirectToRegistration();
	}

	public function updateRegistration(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Registration', 'Site');

		try {
			$model->updateRegistration($this->input->post->getArray());
			$this->setMessage('Einschreibung korrigiert.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->redirectToRegistration();
	}

	public function deleteRegistration(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Registration', 'Site');

		try {
			$model->deleteRegistration($this->input->post->getArray());
			$this->setMessage('Einschreibung entfernt.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->redirectToRegistration();
	}

	public function search(): void
	{
		$app = Factory::getApplication();
		$model = $this->getModel('Registration', 'Site');
		$app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
		$app->setHeader('Cache-Control', 'no-store', true);

		try {
			echo json_encode(['items' => $model->searchJson($this->input->getString('q', ''))], JSON_UNESCAPED_UNICODE);
		} catch (\Throwable $exception) {
			http_response_code(500);
			echo json_encode(['error' => $exception->getMessage()], JSON_UNESCAPED_UNICODE);
		}

		$app->close();
	}

	private function redirectToRegistration(): void
	{
		$return = $this->input->post->getString('return', '');
		$url = $return !== '' ? base64_decode($return, true) : false;

		if (is_string($url) && $url !== '' && !$this->isComponentFallbackUrl($url)) {
			$siteRoot = rtrim(Uri::root(), '/');
			$sitePath = rtrim(Uri::root(true), '/');

			if (str_starts_with($url, $siteRoot . '/') || str_starts_with($url, '/')) {
				$this->setRedirect($url);
				return;
			}

			if ($sitePath !== '' && str_starts_with($url, $sitePath . '/')) {
				$this->setRedirect($url);
				return;
			}
		}

		$this->setRedirect(RouteService::view('registration', [], false));
	}

	private function isComponentFallbackUrl(string $url): bool
	{
		return str_contains($url, '/component/schiebenscheeten')
			|| (str_contains($url, 'option=com_schiebenscheeten') && !str_contains($url, 'Itemid='));
	}
}
