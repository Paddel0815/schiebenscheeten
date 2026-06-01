<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\EventContextService;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class StartModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$context = EventContextService::create();
		$user = $access->requireUser();
		$event = $access->getActiveEvent();
		$rottId = $access->getUserRottId($user);
		$roles = [
			'is_admin' => $access->isAdmin($user),
			'can_register' => $access->canRegister($user),
			'can_view_rott' => $access->canViewRott($user),
			'is_korporal' => $access->hasRottRole('korporal', $user),
			'is_rott_officer' => $access->hasRottRole('officer_rott', $user),
			'can_view_all' => $access->canViewAll($user),
			'can_view_money' => $access->canViewMoney($user),
			'can_edit_honors' => $access->canEditHonors($user),
			'is_registrar_admin' => $access->canRegistrarAdmin($user),
			'can_print_all' => $access->canPrintAll($user),
			'can_print_rott' => $access->canPrintRott($user),
			'can_print_money' => $access->canPrintMoney($user),
			'can_capture_shots' => $access->canCaptureShots($user),
			'can_capture_rottpokal' => $access->canCaptureCompetition('RP', $user),
		];
		$competitions = $this->getCompetitions();
		$shootingCompetitions = [];

		foreach ($competitions as $competition) {
			if ((string) $competition->code !== 'RP' && $access->canCaptureCompetition((string) $competition->code, $user)) {
				$shootingCompetitions[] = $competition;
			}
		}

		return [
			'user' => $user,
			'event' => $event,
			'event_context' => $context->getContext(),
			'rott_id' => $rottId,
			'rott' => $rottId ? $this->getRott((int) $rottId) : null,
			'roles' => $roles,
			'role_labels' => $this->getRoleLabels($roles),
			'competitions' => $competitions,
			'shooting_competitions' => $shootingCompetitions,
			'counts' => $event ? $this->getCounts((int) $event->event_year, (int) ($event->calendar_year ?: $event->event_year), ($roles['can_view_all'] || $roles['can_print_all']) ? 0 : (int) ($rottId ?? 0)) : $this->emptyCounts(),
			'rott_stats' => $event ? $this->getRottStats((int) $event->event_year, (int) ($event->calendar_year ?: $event->event_year), (int) ($rottId ?? 0)) : [],
			'loaded_at' => Factory::getDate()->toSql(),
			'loaded_at_label' => $this->localNow('H:i'),
		];
	}

	private function localNow(string $format): string
	{
		return (new \DateTimeImmutable('now', new \DateTimeZone($this->localTimezone())))->format($format);
	}

	private function localTimezone(): string
	{
		$timezone = (string) (Factory::getApplication()->getIdentity()->getParam('timezone') ?: Factory::getApplication()->get('offset') ?: 'Europe/Berlin');

		if (in_array($timezone, ['UTC', 'Etc/UTC', 'GMT'], true)) {
			return 'Europe/Berlin';
		}

		try {
			new \DateTimeZone($timezone);
			return $timezone;
		} catch (\Throwable) {
			return 'Europe/Berlin';
		}
	}

	private function getRoleLabels(array $roles): array
	{
		$labels = [];

		if ($roles['is_admin']) {
			$labels[] = 'Admin';
		}

		if ($roles['can_register']) {
			$labels[] = 'Einschreiber';
		}

		if (!$roles['is_admin'] && $roles['is_registrar_admin']) {
			$labels[] = 'Einschreiber-Admin';
		}

		if ($roles['is_korporal']) {
			$labels[] = 'Korporal';
		}

		if ($roles['is_rott_officer']) {
			$labels[] = 'Rott-Offizier';
		}

		if ($roles['can_view_all']) {
			$labels[] = 'Offizier';
		}

		if ($roles['can_capture_shots']) {
			$labels[] = 'Schießwart';
		}

		if ($roles['can_capture_rottpokal']) {
			$labels[] = 'Rottpokal';
		}

		if ($roles['can_view_money']) {
			$labels[] = 'Kasse';
		}

		if ($roles['can_edit_honors']) {
			$labels[] = 'Jubiläen';
		}

		return array_values(array_unique($labels));
	}

	private function getCounts(int $eventYear, int $calendarYear, int $rottId): object
	{
		return (object) [
			'registrations' => $this->countEventRows('#__schiebenscheeten_registrations', $eventYear, $rottId),
			'recruits' => $this->countRecruits($eventYear, $calendarYear, $rottId),
			'afterparty' => $this->countEventRows('#__schiebenscheeten_afterparty_registrations', $eventYear, $rottId),
			'shooting_entries' => $this->countEventRows('#__schiebenscheeten_shooting_entries', $eventYear, $rottId),
			'rottpokal_entries' => $this->countEventRows('#__schiebenscheeten_rottpokal_entries', $eventYear, $rottId),
		];
	}

	private function emptyCounts(): object
	{
		return (object) [
			'registrations' => 0,
			'recruits' => 0,
			'afterparty' => 0,
			'shooting_entries' => 0,
			'rottpokal_entries' => 0,
		];
	}

	private function countEventRows(string $table, int $eventYear, int $rottId): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName($table))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);

		if ($rottId > 0) {
			$query->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		}

		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function countRecruits(int $eventYear, int $calendarYear, int $rottId): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id')
			->where($db->quoteName('reg.event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('p.marched_since_year') . ' = ' . (int) $calendarYear);

		if ($rottId > 0) {
			$query->where($db->quoteName('reg.rott_id') . ' = ' . (int) $rottId);
		}

		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function getRottStats(int $eventYear, int $calendarYear, int $currentRottId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'r.id',
				'r.title',
				'COUNT(reg.id) AS registrations',
				'SUM(CASE WHEN p.marched_since_year = ' . (int) $calendarYear . ' THEN 1 ELSE 0 END) AS recruits',
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'r'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' ON reg.rott_id = r.id AND reg.event_year = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id')
			->where($db->quoteName('r.published') . ' = 1')
			->group('r.id, r.title, r.ordering')
			->order($db->quoteName('r.ordering') . ' ASC');
		$db->setQuery($query);

		$rows = [];

		foreach ($db->loadObjectList() ?: [] as $row) {
			$rows[] = [
				'id' => (int) $row->id,
				'title' => (string) $row->title,
				'registrations' => (int) $row->registrations,
				'recruits' => (int) $row->recruits,
				'is_current' => (int) $row->id === $currentRottId,
			];
		}

		return $rows;
	}

	private function getRott(int $rottId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('id') . ' = ' . (int) $rottId);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getCompetitions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_competitions'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}
}
