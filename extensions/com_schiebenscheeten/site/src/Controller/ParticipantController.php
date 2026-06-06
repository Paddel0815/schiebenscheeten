<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;

class ParticipantController extends BaseController
{
	public function savePerson(): void
	{
		$this->handle('savePerson', 'Person gespeichert.');
	}

	public function saveHistory(): void
	{
		$this->handle('saveHistory', 'Ausmarschjahr gespeichert.');
	}

	public function deleteHistory(): void
	{
		$this->handle('deleteHistory', 'Ausmarschjahr entfernt.');
	}

	private function handle(string $method, string $successMessage): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Participantedit', 'Site');
		$data = $this->input->post->getArray();

		try {
			$model->{$method}($data);
			$this->setMessage($successMessage);
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->redirectBack($data);
	}

	private function redirectBack(array $data): void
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

		$participantId = (int) ($data['participant_id'] ?? 0);
		$params = [];

		if ($participantId > 0) {
			$params['id'] = $participantId;
		}

		$this->setRedirect(RouteService::view('participantedit', $params, false));
	}

	private function isComponentFallbackUrl(string $url): bool
	{
		return str_contains($url, '/component/schiebenscheeten')
			|| (str_contains($url, 'option=com_schiebenscheeten') && !str_contains($url, 'Itemid='));
	}
}
