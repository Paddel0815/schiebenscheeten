<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Controller;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\RouteService;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Uri\Uri;

class DisplayController extends BaseController
{
	protected $default_view = 'start';

	public function display($cachable = false, $urlparams = [])
	{
		$view = $this->input->getCmd('view', $this->default_view);
		$this->input->set('view', $view);

		if ($this->shouldRedirectToMenuItem()) {
			$itemId = RouteService::itemId();

			if ($itemId > 0) {
				$params = [];

				foreach ($this->input->getArray() as $key => $value) {
					if (in_array($key, ['option', 'view', 'Itemid'], true) || !is_scalar($value)) {
						continue;
					}

					$params[$key] = $value;
				}

				$this->setRedirect(RouteService::view($view, $params, false));

				return $this;
			}
		}

		return parent::display($cachable, $urlparams);
	}

	private function shouldRedirectToMenuItem(): bool
	{
		if ($this->input->getInt('Itemid') > 0) {
			return false;
		}

		if ($this->input->getCmd('format', 'html') !== 'html' || $this->input->getCmd('tmpl', '') === 'component') {
			return false;
		}

		$currentUrl = Uri::getInstance()->toString();

		return str_contains($currentUrl, '/component/schiebenscheeten')
			|| str_contains($currentUrl, 'option=com_schiebenscheeten');
	}
}
