<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class AuditController extends BaseController
{
	public function revert(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$auditId = $this->input->post->getInt('audit_id');
		$model = $this->getModel('Audit', 'Administrator');

		try {
			$model->revert($auditId);
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_AUDIT_REVERTED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=audit', false));
	}
}
