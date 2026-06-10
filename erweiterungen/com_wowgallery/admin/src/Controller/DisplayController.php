<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;

class DisplayController extends BaseController
{
	protected $default_view = 'dashboard';

	public function display($cachable = false, $urlparams = [])
	{
		$view = $this->input->getCmd('view', $this->default_view);
		$this->input->set('view', $view);

		return parent::display($cachable, $urlparams);
	}
}
