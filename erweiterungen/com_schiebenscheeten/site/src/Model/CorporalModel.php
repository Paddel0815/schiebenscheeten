<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\ParticipantTestScopeService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class CorporalModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$app = Factory::getApplication();

		if (!$access->canEditHonors($user) && !$access->hasRottRole('korporal', $user) && !$access->canViewAll($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$activeEvent = $access->requireActiveEvent();
		$requestedEventYear = $app->input->getInt('event_year', 0);
		$event = $requestedEventYear > 0 ? ($this->getEvent($requestedEventYear) ?: $activeEvent) : $activeEvent;
		$calendarYear = (int) ($event->calendar_year ?: $event->event_year);
		$targetYearOptions = $this->getAnniversaryTargetOptions();
		$targetYear = $this->normaliseTargetYear($app->input->getInt('target_year', $calendarYear + 1), $targetYearOptions[1] ?? $targetYearOptions[0], $targetYearOptions);
		$canAll = $access->canViewAll($user);
		$rottId = $canAll ? $app->input->getInt('rott_id', 0) : (int) $access->requireRott($user);
		$includeArchive = $app->input->getBool('archive', false);

		if (!$canAll && $rottId <= 0) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_ROTT'));
		}

		return [
			'event' => $event,
			'events' => $this->getEvents(),
			'active_event_year' => (int) $activeEvent->event_year,
			'target_year' => $targetYear,
			'target_year_options' => $targetYearOptions,
			'rott_id' => $rottId,
			'rotts' => $this->getRottOptions(),
			'items' => $this->getAnniversaryPeople($rottId, $includeArchive, $event),
			'anniversaries' => $this->getAnniversaryOverview($targetYear, $rottId, $includeArchive, $event),
			'can_edit_honors' => $access->canEditHonors($user),
			'can_all' => $canAll,
			'include_archive' => $includeArchive,
		];
	}

	public function saveHonors(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canEditHonors($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();
		$participantId = (int) ($data['participant_id'] ?? 0);
		$rottId = $access->canViewAll($user) ? (int) ($data['rott_id'] ?? 0) : (int) $access->requireRott($user);

		if ($participantId <= 0 || !$this->participantBelongsToRott($participantId, $rottId)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$db = $this->getDatabase();
		$before = $this->loadParticipant($participantId);
		$item = (object) [
			'id' => $participantId,
			'anniversary_40' => $this->intOrNull($data['anniversary_40'] ?? ''),
			'anniversary_50' => $this->intOrNull($data['anniversary_50'] ?? ''),
			'anniversary_60' => $this->intOrNull($data['anniversary_60'] ?? ''),
			'anniversary_70' => $this->intOrNull($data['anniversary_70'] ?? ''),
			'honors' => trim((string) ($data['honors'] ?? '')) ?: null,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => (int) $user->id,
		];

		$db->updateObject('#__schiebenscheeten_participants', $item, 'id');
		$this->audit('participant', $participantId, 'honors_update', $before, $this->loadParticipant($participantId), (int) $event->event_year, (int) $user->id);
	}

	protected function getPeople(int $eventYear, int $rottId, bool $includeArchive): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'p.id',
				'p.lastname',
				'p.firstname',
				'p.city',
				'p.birth_year',
				'p.current_rott_id',
				'p.marched_since_year',
				'p.king_year',
				'p.is_former_king',
				'p.anniversary_40',
				'p.anniversary_50',
				'p.anniversary_60',
				'p.anniversary_70',
				'p.honors',
				'p.is_deceased',
				'cr.title AS current_rott_title',
				'reg.id AS registration_id',
				'reg.rott_id AS registration_rott_id',
				'reg.competition_code',
				'reg.main_fee',
				'reg.donation_amount',
				'reg.checked_in_by',
				'reg.created_by',
				'a.id AS afterparty_id',
				'a.amount AS afterparty_amount',
				'a.donation_amount AS afterparty_donation',
				'se.main_has_twelve',
				'se.shootoff_active',
				'se.winner',
				'rp.id AS rottpokal_id',
				'rp.score_total AS rottpokal_total',
				'rp.top_three AS rottpokal_top_three',
				'rp.rank_in_rott AS rottpokal_rank',
				'GROUP_CONCAT(DISTINCT CONCAT(se.competition_code, " ", ss.round_type, " ", ss.round_no, ".", ss.shot_no, "=", ss.value) ORDER BY se.competition_code, ss.round_type, ss.round_no, ss.shot_no SEPARATOR " | ") AS shot_summary',
				'COUNT(DISTINCT hist.marched_year) AS historical_years',
				'MIN(hist.marched_year) AS first_marched_year',
				'MAX(hist.marched_year) AS last_marched_year',
				'GROUP_CONCAT(DISTINCT hist.marched_year ORDER BY hist.marched_year SEPARATOR ", ") AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'cr') . ' ON cr.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_march_history', 'hist') . ' ON hist.participant_id = p.id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' ON reg.participant_id = p.id AND reg.event_year = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_afterparty_registrations', 'a') . ' ON a.participant_id = p.id AND a.event_year = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_shooting_entries', 'se') . ' ON se.participant_id = p.id AND se.event_year = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_shooting_shots', 'ss') . ' ON ss.entry_id = se.id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp') . ' ON rp.participant_id = p.id AND rp.event_year = ' . (int) $eventYear);

		if ($rottId > 0) {
			$query->where('(p.current_rott_id = ' . (int) $rottId . ' OR EXISTS (SELECT 1 FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'hr') . ' WHERE hr.participant_id = p.id AND hr.rott_id = ' . (int) $rottId . '))');
		}

		if (!$includeArchive) {
			$query->where('p.is_deceased = 0');
		}

		$query->group('p.id')
			->order('p.lastname ASC, p.firstname ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	protected function getAnniversaryPeople(int $rottId, bool $includeArchive, object $event): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'p.id',
				'p.lastname',
				'p.firstname',
				'p.current_rott_id',
				'p.marched_since_year',
				'p.anniversary_40',
				'p.anniversary_50',
				'p.anniversary_60',
				'p.anniversary_70',
				'p.honors',
				'p.is_deceased',
				'cr.title AS current_rott_title',
				'COUNT(DISTINCT hist.marched_year) AS historical_years',
				'MAX(hist.marched_year) AS last_marched_year',
				'GROUP_CONCAT(DISTINCT hist.marched_year ORDER BY hist.marched_year SEPARATOR ", ") AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'cr') . ' ON cr.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_march_history', 'hist') . ' ON hist.participant_id = p.id');

		if ($rottId > 0) {
			$query->where('(p.current_rott_id = ' . (int) $rottId . ' OR EXISTS (SELECT 1 FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'hr') . ' WHERE hr.participant_id = p.id AND hr.rott_id = ' . (int) $rottId . '))');
		}

		if (!$includeArchive) {
			$query->where('p.is_deceased = 0');
		}

		ParticipantTestScopeService::create()->applySearchScope($query, 'p', $event);
		$query->group('p.id')
			->order('p.lastname ASC, p.firstname ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	protected function prepareDonationVisibility(array $items, AccessService $access, object $user): array
	{
		foreach ($items as $item) {
			$item->can_view_donation = !empty($item->registration_id) && $access->isDonationOwner($item, $user);

			if (!$item->can_view_donation) {
				$item->donation_amount = null;
			}
		}

		return $items;
	}

	protected function calculateTotals(array $items): object
	{
		$registrations = 0;
		$mainFee = 0.0;
		$donation = 0.0;

		foreach ($items as $item) {
			if (empty($item->registration_id)) {
				continue;
			}

			$registrations++;
			$mainFee += (float) ($item->main_fee ?? 0);
			$donation += $item->donation_amount === null ? 0 : (float) $item->donation_amount;
		}

		return (object) ['registrations' => $registrations, 'main_fee' => $mainFee, 'donation' => $donation];
	}

	protected function getTotals(int $eventYear, int $rottId): object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'COUNT(*) AS registrations',
				'SUM(main_fee) AS main_fee',
				'SUM(donation_amount) AS donation',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);

		if ($rottId > 0) {
			$query->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		}

		$db->setQuery($query);

		return $db->loadObject() ?: (object) ['registrations' => 0, 'main_fee' => 0, 'donation' => 0];
	}

	protected function getRottpokalSummary(int $eventYear, int $rottId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'r.id',
				'r.title',
				'COUNT(rp.id) AS shooters',
				'SUM(rp.score_total) AS score_total',
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'r'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp') . ' ON rp.rott_id = r.id AND rp.event_year = ' . (int) $eventYear)
			->group('r.id')
			->order('r.ordering ASC');

		if ($rottId > 0) {
			$query->where('r.id = ' . (int) $rottId);
		}

		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	protected function getAnniversaryOverview(int $targetYear, int $rottId, bool $includeArchive, object $event): array
	{
		$targets = [40, 50, 60, 70];
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'p.id',
				'p.lastname',
				'p.firstname',
				'p.current_rott_id',
				'p.marched_since_year',
				'p.anniversary_40',
				'p.anniversary_50',
				'p.anniversary_60',
				'p.anniversary_70',
				'p.honors',
				'p.is_deceased',
				'cr.title AS current_rott_title',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'cr') . ' ON cr.id = p.current_rott_id');

		if ($rottId > 0) {
			$query->where('(p.current_rott_id = ' . (int) $rottId . ' OR EXISTS (SELECT 1 FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'hr') . ' WHERE hr.participant_id = p.id AND hr.rott_id = ' . (int) $rottId . '))');
		}

		if (!$includeArchive) {
			$query->where('p.is_deceased = 0');
		}

		ParticipantTestScopeService::create()->applySearchScope($query, 'p', $event);
		$query->order('p.lastname ASC, p.firstname ASC');
		$db->setQuery($query);

		$groups = array_fill_keys($targets, []);
		$missingSourceItems = [];
		$summary = [
			'total' => 0,
			'missing_source' => 0,
			'by_target' => array_fill_keys($targets, 0),
		];

		foreach ($db->loadObjectList() ?: [] as $row) {
			$marchedSinceYear = (int) ($row->marched_since_year ?? 0);

			if ($marchedSinceYear <= 0) {
				$summary['missing_source']++;
				$missingSourceItems[] = $row;
				continue;
			}

			foreach ($targets as $target) {
				if ($marchedSinceYear + $target !== $targetYear) {
					continue;
				}

				$field = 'anniversary_' . $target;
				$item = clone $row;
				$item->anniversary_target = $target;
				$item->anniversary_target_year = $targetYear;
				$item->anniversary_recorded_year = (int) ($row->{$field} ?? 0);
				$item->anniversary_is_recorded = $item->anniversary_recorded_year === $targetYear;

				$groups[$target][] = $item;
				$summary['by_target'][$target]++;
				$summary['total']++;
			}
		}

		return [
			'target_year' => $targetYear,
			'summary' => $summary,
			'groups' => $groups,
			'missing_source_items' => $missingSourceItems,
		];
	}

	protected function getRottOptions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('id, title')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList('id') ?: [];
	}

	protected function getEvents(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('event_year, calendar_year, operation_mode, title, is_active')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->order($db->quoteName('calendar_year') . ' DESC')
			->order($db->quoteName('operation_mode') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList('event_year') ?: [];
	}

	protected function getEvent(int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	protected function participantBelongsToRott(int $participantId, int $rottId): bool
	{
		if ($rottId <= 0) {
			return true;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->where('p.id = ' . (int) $participantId)
			->where('(p.current_rott_id = ' . (int) $rottId . ' OR EXISTS (SELECT 1 FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'hr') . ' WHERE hr.participant_id = p.id AND hr.rott_id = ' . (int) $rottId . '))');
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function loadParticipant(int $participantId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('id') . ' = ' . (int) $participantId);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function audit(string $entityType, int $entityId, string $action, ?object $before, ?object $after, int $eventYear, int $userId): void
	{
		$db = $this->getDatabase();
		$log = (object) [
			'event_year' => $eventYear,
			'entity_type' => $entityType,
			'entity_id' => $entityId,
			'action' => $action,
			'before_json' => $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
			'after_json' => $after ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
			'created' => Factory::getDate()->toSql(),
			'created_by' => $userId,
		];
		$db->insertObject('#__schiebenscheeten_audit_log', $log);
	}

	private function intOrNull(mixed $value): ?int
	{
		$value = trim((string) $value);

		return preg_match('/^\d+$/', $value) ? (int) $value : null;
	}

	protected function getAnniversaryTargetOptions(): array
	{
		$currentYear = (int) Factory::getDate()->format('Y');

		return [$currentYear, $currentYear + 1, $currentYear + 2, $currentYear + 3];
	}

	protected function normaliseTargetYear(int $targetYear, int $defaultYear, array $allowedYears = []): int
	{
		if ($allowedYears) {
			return in_array($targetYear, $allowedYears, true) ? $targetYear : $defaultYear;
		}

		return $targetYear >= 1509 && $targetYear <= 2200 ? $targetYear : $defaultYear;
	}
}
