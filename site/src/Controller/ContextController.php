<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\EventContextService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;

class ContextController extends BaseController
{
	public function switchMode(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		AccessService::create()->requireUser();

		$mode = $this->input->post->getCmd('mode', 'live');

		try {
			EventContextService::create()->setMode($mode);
			$this->setMessage($mode === 'test' ? 'Arbeitsmodus gewechselt: TESTBETRIEB.' : 'Arbeitsmodus gewechselt: ECHTBETRIEB.');
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->redirectBack();
	}

	private function redirectBack(): void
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

		$this->setRedirect(RouteService::view('start', [], false));
	}

	private function isComponentFallbackUrl(string $url): bool
	{
		return str_contains($url, '/component/schiebenscheeten')
			|| (str_contains($url, 'option=com_schiebenscheeten') && !str_contains($url, 'Itemid='));
	}
}
