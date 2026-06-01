<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class DashboardModel extends BaseDatabaseModel
{
	public function getActiveEvent(): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('is_active') . ' = 1')
			->order($db->quoteName('calendar_year') . ' DESC');
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	public function getStats(): array
	{
		$event = $this->getActiveEvent();
		$year = $event ? (int) $event->event_year : (int) Factory::getDate()->format('Y');
		$calendarYear = $event ? (int) ($event->calendar_year ?: $event->event_year) : $year;
		$canViewDonations = $this->canViewDonations();

		return [
			'event_year' => $year,
			'calendar_year' => $calendarYear,
			'operation_mode' => $event ? (string) $event->operation_mode : 'live',
			'event_title' => $event ? (string) $event->title : '',
			'pfingstdienstag' => $event ? (string) $event->pfingstdienstag : '',
			'afterparty_date' => $event ? (string) $event->afterparty_date : '',
			'registration_open' => $event ? (int) $event->registration_open : 0,
			'shooting_open' => $event ? (int) $event->shooting_open : 0,
			'afterparty_open' => $event ? (int) $event->afterparty_open : 0,
			'live_auto_refresh' => $event ? (int) $event->live_auto_refresh : 0,
			'live_refresh_seconds' => $event ? (int) $event->live_refresh_seconds : 10,
			'participants' => $this->countParticipants(false),
			'participants_deceased' => $this->countParticipants(true),
			'registrations' => $this->countWhere('#__schiebenscheeten_registrations', 'event_year', $year),
			'recruits' => $this->countRecruits($year, $calendarYear, 0),
			'afterparty' => $this->countWhere('#__schiebenscheeten_afterparty_registrations', 'event_year', $year),
			'shooting_entries' => $this->countWhere('#__schiebenscheeten_shooting_entries', 'event_year', $year),
			'rottpokal_entries' => $this->countWhere('#__schiebenscheeten_rottpokal_entries', 'event_year', $year),
			'main_fee_total' => $this->sumWhere('#__schiebenscheeten_registrations', 'event_year', $year, 'main_fee'),
			'main_donation_total' => $canViewDonations ? $this->sumWhere('#__schiebenscheeten_registrations', 'event_year', $year, 'donation_amount') : 0,
			'afterparty_amount_total' => $this->sumWhere('#__schiebenscheeten_afterparty_registrations', 'event_year', $year, 'amount'),
			'afterparty_donation_total' => $canViewDonations ? $this->sumWhere('#__schiebenscheeten_afterparty_registrations', 'event_year', $year, 'donation_amount') : 0,
			'can_view_donations' => $canViewDonations,
			'shootoff_active' => $this->countWhere('#__schiebenscheeten_shooting_entries', 'shootoff_active', 1, $year),
			'winners' => $this->countWhere('#__schiebenscheeten_shooting_entries', 'winner', 1, $year),
			'live_approved' => $this->countWhere('#__schiebenscheeten_shooting_entries', 'live_approved', 1, $year),
			'live_public' => $this->getEventFlag($year, 'live_public'),
			'archive_public' => $this->getEventFlag($year, 'archive_public'),
			'rotts' => $this->getRottStats($year, $calendarYear, $canViewDonations),
			'competitions' => $this->getCompetitionStats($year),
			'recent_registrations' => $this->getRecentRegistrations($year),
			'recent_activity' => $this->getRecentActivity($year),
		];
	}

	private function canViewDonations(): bool
	{
		$user = Factory::getApplication()->getIdentity();

		return $user && $user->authorise('core.admin');
	}

	private function countTable(string $table): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName($table));
		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function countParticipants(bool $deceasedOnly): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('test_event_year') . ' IS NULL');

		if ($deceasedOnly) {
			$query->where($db->quoteName('is_deceased') . ' = 1');
		}

		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function countWhere(string $table, string $field, int $value, ?int $eventYear = null): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName($table))
			->where($db->quoteName($field) . ' = ' . (int) $value);

		if ($eventYear !== null) {
			$query->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		}

		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function sumWhere(string $table, string $field, int $value, string $sumField): float
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COALESCE(SUM(' . $db->quoteName($sumField) . '), 0)')
			->from($db->quoteName($table))
			->where($db->quoteName($field) . ' = ' . (int) $value);
		$db->setQuery($query);

		return (float) $db->loadResult();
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

	private function getEventFlag(int $year, string $field): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName($field))
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' = ' . (int) $year);
		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function getRottStats(int $year, int $calendarYear, bool $canViewDonations): array
	{
		$db = $this->getDatabase();
		$donationSelect = $canViewDonations
			? '(SELECT COALESCE(SUM(reg.donation_amount), 0) FROM ' . $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' WHERE reg.event_year = ' . (int) $year . ' AND reg.rott_id = r.id) AS donation'
			: '0 AS donation';
		$query = $db->getQuery(true)
			->select([
				'r.id',
				'r.title',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' WHERE reg.event_year = ' . (int) $year . ' AND reg.rott_id = r.id) AS registrations',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' INNER JOIN ' . $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id WHERE reg.event_year = ' . (int) $year . ' AND reg.rott_id = r.id AND p.marched_since_year = ' . (int) $calendarYear . ') AS recruits',
				'(SELECT COALESCE(SUM(reg.main_fee), 0) FROM ' . $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' WHERE reg.event_year = ' . (int) $year . ' AND reg.rott_id = r.id) AS main_fee',
				$donationSelect,
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_afterparty_registrations', 'afterparty') . ' WHERE afterparty.event_year = ' . (int) $year . ' AND afterparty.rott_id = r.id) AS afterparty',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_shooting_entries', 'shooting') . ' WHERE shooting.event_year = ' . (int) $year . ' AND shooting.rott_id = r.id) AS shooting_entries',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp') . ' WHERE rp.event_year = ' . (int) $year . ' AND rp.rott_id = r.id) AS rottpokal_shooters',
				'(SELECT COALESCE(SUM(rp.score_total), 0) FROM ' . $db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp') . ' WHERE rp.event_year = ' . (int) $year . ' AND rp.rott_id = r.id) AS rottpokal_score',
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'r'))
			->where($db->quoteName('r.published') . ' = 1')
			->order($db->quoteName('r.ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getCompetitionStats(int $year): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'c.code',
				'c.title',
				'c.short_title',
				'ec.live_mode',
				'ec.shooting_open',
				'ec.archive_public',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' WHERE reg.event_year = ec.event_year AND reg.competition_code = c.code) AS registrations',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_shooting_entries', 'shooting') . ' WHERE shooting.event_year = ec.event_year AND shooting.competition_code = c.code) AS shooting_entries',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_shooting_entries', 'shooting') . ' WHERE shooting.event_year = ec.event_year AND shooting.competition_code = c.code AND shooting.main_has_twelve = 1) AS twelves',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_shooting_entries', 'shooting') . ' WHERE shooting.event_year = ec.event_year AND shooting.competition_code = c.code AND shooting.shootoff_active = 1) AS shootoff',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_shooting_entries', 'shooting') . ' WHERE shooting.event_year = ec.event_year AND shooting.competition_code = c.code AND shooting.winner = 1) AS winners',
				'(SELECT COUNT(*) FROM ' . $db->quoteName('#__schiebenscheeten_shooting_entries', 'shooting') . ' WHERE shooting.event_year = ec.event_year AND shooting.competition_code = c.code AND shooting.live_approved = 1) AS approved',
			])
			->from($db->quoteName('#__schiebenscheeten_event_competitions', 'ec'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = ec.competition_code')
			->where($db->quoteName('ec.event_year') . ' = ' . (int) $year)
			->order($db->quoteName('c.ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getRecentRegistrations(int $year): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'reg.id',
				'reg.created',
				'reg.competition_code',
				'p.lastname',
				'p.firstname',
				'r.title AS rott_title',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = reg.rott_id')
			->where($db->quoteName('reg.event_year') . ' = ' . (int) $year)
			->order($db->quoteName('reg.created') . ' DESC');
		$db->setQuery($query, 0, 6);

		return $db->loadObjectList() ?: [];
	}

	private function getRecentActivity(int $year): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'a.id',
				'a.entity_type',
				'a.action',
				'a.created',
				'u.name AS user_name',
			])
			->from($db->quoteName('#__schiebenscheeten_audit_log', 'a'))
			->join('LEFT', $db->quoteName('#__users', 'u') . ' ON u.id = a.created_by')
			->where('(a.event_year = ' . (int) $year . ' OR a.event_year IS NULL)')
			->order($db->quoteName('a.created') . ' DESC');
		$db->setQuery($query, 0, 6);

		return $db->loadObjectList() ?: [];
	}
}
