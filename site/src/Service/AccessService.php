<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\DatabaseInterface;

class AccessService
{
	public function __construct(private DatabaseInterface $db)
	{
	}

	public static function create(): self
	{
		return new self(Factory::getContainer()->get(DatabaseInterface::class));
	}

	public function requireUser(): object
	{
		$app = Factory::getApplication();
		$user = $app->getIdentity();

		if (!$user || !$user->id) {
			if (!$app->isClient('administrator')) {
				$return = urlencode(base64_encode(Uri::getInstance()->toString()));
				$app->enqueueMessage(Text::_('COM_SCHIEBENSCHEETEN_ERROR_LOGIN_REQUIRED'), 'warning');
				$app->redirect(Route::_('index.php?option=com_users&view=login&return=' . $return, false));
				$app->close();
			}

			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_LOGIN_REQUIRED'));
		}

		return $user;
	}

	public function isAdmin(?object $user = null): bool
	{
		$user = $user ?: Factory::getApplication()->getIdentity();

		return $user && $user->authorise('core.admin', 'com_schiebenscheeten');
	}

	public function isSuperUser(?object $user = null): bool
	{
		$user = $user ?: Factory::getApplication()->getIdentity();

		return $user && $user->authorise('core.admin');
	}

	public function getUserRottId(?object $user = null): ?int
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user)) {
			$postedRott = Factory::getApplication()->input->getInt('rott_id');

			if ($postedRott > 0) {
				return $postedRott;
			}
		}

		$query = $this->db->getQuery(true)
			->select($this->db->quoteName('rott_id'))
			->from($this->db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);
		$rottId = (int) $this->db->loadResult();

		return $rottId > 0 ? $rottId : null;
	}

	public function requireRott(?object $user = null): int
	{
		$rottId = $this->getUserRottId($user);

		if (!$rottId) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ROTT'));
		}

		return $rottId;
	}

	public function canRegister(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.register', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_register') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function canRegistrarAdmin(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.print_all', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('role_code') . ' = ' . $this->db->quote('registrar_admin'))
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function canPrintAll(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		return $this->isAdmin($user) || $this->canRegistrarAdmin($user);
	}

	public function canPrintRott(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		return $this->canPrintAll($user) || $this->canRegister($user);
	}

	public function canPrintMoney(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		return $this->canPrintAll($user) || $this->canRegister($user);
	}

	public function canViewRott(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.view_rott', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_view_rott') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function hasRottRole(string $roleCode, ?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user)) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('role_code') . ' = ' . $this->db->quote($roleCode))
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function canViewAll(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.view_all', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_officer_users'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_view_all') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function canViewMoney(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.view_money', 'com_schiebenscheeten')) {
			return true;
		}

		$rottQuery = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_view_money') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($rottQuery);

		if ((int) $this->db->loadResult() > 0) {
			return true;
		}

		return false;
	}

	public function canViewDonationForRegistration(object $registration, ?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		return $this->isSuperUser($user) || $this->isDonationOwner($registration, $user);
	}

	public function isDonationOwner(object $registration, ?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();
		$userId = (int) ($user->id ?? 0);

		return $userId > 0
			&& ((int) ($registration->checked_in_by ?? 0) === $userId
				|| (int) ($registration->created_by ?? 0) === $userId);
	}

	public function canEditHonors(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.edit_honors', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_user_rotts'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_edit_honors') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function canCaptureShots(?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.shooting', 'com_schiebenscheeten') || $user->authorise('schiebenscheeten.rottpokal', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_shooting_users'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_capture_shots') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function canCaptureCompetition(string $competitionCode, ?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.shooting', 'com_schiebenscheeten') || $user->authorise('schiebenscheeten.rottpokal', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_shooting_users'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_capture_shots') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1')
			->where('(' . $this->db->quoteName('competition_code') . ' IS NULL OR ' . $this->db->quoteName('competition_code') . ' = ' . $this->db->quote($competitionCode) . ')');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function canPublishLiveCompetition(string $competitionCode, ?object $user = null): bool
	{
		$user = $user ?: $this->requireUser();

		if ($this->isAdmin($user) || $user->authorise('schiebenscheeten.publish_live', 'com_schiebenscheeten')) {
			return true;
		}

		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__schiebenscheeten_shooting_users'))
			->where($this->db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($this->db->quoteName('can_publish_live') . ' = 1')
			->where($this->db->quoteName('published') . ' = 1')
			->where('(' . $this->db->quoteName('competition_code') . ' IS NULL OR ' . $this->db->quoteName('competition_code') . ' = ' . $this->db->quote($competitionCode) . ')');
		$this->db->setQuery($query);

		return (int) $this->db->loadResult() > 0;
	}

	public function getActiveEvent(): ?object
	{
		$app = Factory::getApplication();
		$user = $app->getIdentity();

		if (!$app->isClient('administrator') && $user && (int) $user->id > 0) {
			return EventContextService::create()->getEvent();
		}

		return EventContextService::create()->getGlobalActiveEvent();
	}

	public function requireActiveEvent(): object
	{
		$event = $this->getActiveEvent();

		if (!$event) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ACTIVE_EVENT'));
		}

		return $event;
	}
}
