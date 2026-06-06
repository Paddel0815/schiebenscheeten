<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;

class DisplayController extends BaseController
{
	protected $default_view = 'dashboard';

	public function display($cachable = false, $urlparams = [])
	{
		// WICHTIG: getCmd() filtert Umlaute (ö, ä, ü, ß) heraus!
		// Da wir explizit deutsche View-Namen verwenden, müssen wir getString() nutzen.
		$view = $this->input->getString('view', $this->default_view);
		$this->input->set('view', $view);

		return parent::display($cachable, $urlparams);
	}
}
