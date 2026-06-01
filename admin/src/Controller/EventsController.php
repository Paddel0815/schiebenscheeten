<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class EventsController extends BaseController
{
	public function save(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$model = $this->getModel('Events', 'Administrator');
		$eventYear = 0;

		try {
			$eventYear = $model->saveEvent($this->input->post->getArray());
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_EVENT_SAVED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=events' . ($eventYear ? '&event_year=' . (int) $eventYear : ''), false));
	}

	public function delete(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$eventYear = $this->input->post->getInt('event_year');
		$model = $this->getModel('Events', 'Administrator');

		try {
			$model->deleteEvent($eventYear);
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_EVENT_DELETED'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=events', false));
	}

	public function resetTest(): void
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$eventYear = $this->input->post->getInt('event_year');
		$model = $this->getModel('Events', 'Administrator');

		try {
			$model->resetTestEvent($eventYear);
			$this->setMessage(Text::_('COM_SCHIEBENSCHEETEN_EVENT_TEST_RESET'));
		} catch (\Throwable $exception) {
			$this->setMessage($exception->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_schiebenscheeten&view=events&event_year=' . (int) $eventYear, false));
	}
}
