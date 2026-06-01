<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class ImportController extends BaseController
{
	public function importCsv(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$this->checkToken();

		$model = $this->getModel('Import', 'Administrator');

		try {
			$result = $model->importCsv($this->input->post->getArray(), $this->input->files->get('csv_file'));
			$this->setMessage(Text::sprintf('COM_SCHIEBENSCHEETEN_IMPORT_DONE', $result['participants'], $result['registrations'], $result['warnings']));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=import', false));
	}
}
