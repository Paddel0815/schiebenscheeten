<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class RottpokalModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$activeEvent = $access->requireActiveEvent();
		$requestedEventYear = Factory::getApplication()->input->getInt('event_year', 0);
		$event = $requestedEventYear > 0 ? ($this->getEvent($requestedEventYear) ?: $activeEvent) : $activeEvent;
		$canCapture = $access->canCaptureCompetition('RP', $user);
		$canAll = $access->canViewAll($user) || $canCapture;
		$isRottOfficer = $access->hasRottRole('officer_rott', $user);
		$canRott = $access->canViewRott($user) || $isRottOfficer;
		$canViewResults = $canCapture || $access->canViewAll($user) || $isRottOfficer || $canRott;

		if (!$canCapture && !$canAll && !$canRott) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$rottId = $canAll ? Factory::getApplication()->input->getInt('rott_id', 0) : (int) $access->requireRott($user);

		return [
			'event' => $event,
			'events' => $this->getEvents(),
			'active_event_year' => (int) $activeEvent->event_year,
			'rott_id' => $rottId,
			'rotts' => $this->getRottOptions(),
			'entries' => $this->getEntries((int) $event->event_year, $rottId),
			'standings' => $this->getStandings((int) $event->event_year, $canAll ? 0 : $rottId),
			'locked' => $this->getCandidates($event, $rottId, true),
			'can_capture' => $canCapture,
			'can_all' => $canAll,
			'can_view_results' => $canViewResults,
		];
	}

	public function searchJson(string $query, int $eventYear, int $rottId): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canCaptureCompetition('RP', $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$activeEvent = $access->requireActiveEvent();
		$event = $eventYear > 0 ? ($this->getEvent($eventYear) ?: $activeEvent) : $activeEvent;

		return array_map(function (object $item): array {
			return [
				'id' => (int) $item->id,
				'name' => trim((string) $item->firstname . ' ' . (string) $item->lastname),
				'firstname' => (string) $item->firstname,
				'lastname' => (string) $item->lastname,
				'city' => (string) ($item->city ?? ''),
				'rott_id' => (int) ($item->rott_id ?? 0),
				'current_rott' => (string) ($item->rott_title ?? ''),
				'marched_since_year' => (string) ($item->marched_since_year ?? ''),
				'locked' => !empty($item->locked),
				'already_selected' => !empty($item->already_selected),
			];
		}, $this->getCandidates($event, $rottId, null, $query, 30));
	}

	public function addEntry(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canCaptureCompetition('RP', $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$activeEvent = $access->requireActiveEvent();
		$postedEventYear = (int) ($data['event_year'] ?? 0);
		$event = $postedEventYear > 0 ? ($this->getEvent($postedEventYear) ?: $activeEvent) : $activeEvent;
		$rottId = (int) ($data['rott_id'] ?? 0);
		$participantId = (int) ($data['participant_id'] ?? 0);

		if ($rottId <= 0 || $participantId <= 0) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		if ($this->isLocked($participantId, (int) $event->calendar_year)) {
			throw new \RuntimeException('Dieser Schütze ist für den Rottpokal gesperrt.');
		}

		if ($this->isAlreadySelected((int) $event->event_year, $participantId)) {
			throw new \RuntimeException('Dieser Schütze ist bereits in der Rottpokal-Liste.');
		}

		if ($this->countRottEntries((int) $event->event_year, $rottId) >= 6) {
			throw new \RuntimeException('Für dieses Rott sind bereits sechs Rottpokal-Schützen erfasst.');
		}

		$participant = $this->getParticipant($participantId);

		if (!$participant || (int) $participant->is_deceased === 1) {
			throw new \RuntimeException('Diese Person kann nicht für den Rottpokal ausgewählt werden.');
		}

		$db = $this->getDatabase();
		$item = (object) [
			'event_year' => (int) $event->event_year,
			'registration_id' => null,
			'participant_id' => $participantId,
			'rott_id' => $rottId,
			'participated' => 1,
			'created' => Factory::getDate()->toSql(),
			'created_by' => (int) $user->id,
		];
		$db->insertObject('#__schiebenscheeten_rottpokal_entries', $item, 'id');
		$this->audit('rottpokal_entry', (int) $item->id, 'create', null, $item, (int) $event->event_year, (int) $user->id);
	}

	public function saveShot(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canCaptureCompetition('RP', $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$entryId = (int) ($data['entry_id'] ?? 0);
		$entry = $this->getEntry($entryId);

		if (!$entry) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		if (isset($data['shots']) && is_array($data['shots'])) {
			for ($shotNo = 1; $shotNo <= 5; $shotNo++) {
				$this->saveShotValue($entryId, $shotNo, $this->parseShotValue($data['shots'][$shotNo] ?? null), (int) $user->id, (int) $entry->event_year);
			}
		} else {
			$shotNo = max(1, min(5, (int) ($data['shot_no'] ?? 1)));
			$this->saveShotValue($entryId, $shotNo, $this->parseShotValue($data['value'] ?? null), (int) $user->id, (int) $entry->event_year);
		}

		$this->recalculateEntry($entryId, (int) $user->id);
		$this->recalculateRottRanking((int) $entry->event_year, (int) $entry->rott_id, (int) $user->id);
	}

	public function saveFlags(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canCaptureCompetition('RP', $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$entryId = (int) ($data['entry_id'] ?? 0);
		$entry = $this->getEntry($entryId);

		if (!$entry) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		$event = $this->getEvent((int) $entry->event_year) ?: $access->requireActiveEvent();
		$manualLocked = !empty($data['manual_locked']);
		$item = (object) [
			'id' => $entryId,
			'participated' => !empty($data['participated']) ? 1 : 0,
			'manual_locked' => $manualLocked ? 1 : 0,
			'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => (int) $user->id,
		];

		if ($manualLocked) {
			$item->lock_until_year = $this->intOrNull($data['lock_until_year'] ?? '') ?: (int) $event->calendar_year + 1;
		}

		$this->getDatabase()->updateObject('#__schiebenscheeten_rottpokal_entries', $item, 'id');
		$this->audit('rottpokal_entry', $entryId, 'flags_update', $entry, $this->getEntry($entryId), (int) $entry->event_year, (int) $user->id);
		$this->recalculateRottRanking((int) $entry->event_year, (int) $entry->rott_id, (int) $user->id);
	}

	private function getEntries(int $eventYear, int $rottId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'rp.*',
				'p.lastname',
				'p.firstname',
				'r.title AS rott_title',
				'COUNT(s.id) AS shot_count',
				'GROUP_CONCAT(CONCAT(s.shot_no, "=", CAST(s.value AS UNSIGNED)) ORDER BY s.shot_no SEPARATOR " | ") AS shots',
			])
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = rp.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = rp.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rottpokal_shots', 's') . ' ON s.entry_id = rp.id')
			->where('rp.event_year = ' . (int) $eventYear)
			->group('rp.id')
			->order('r.ordering ASC, rp.score_total DESC, p.lastname ASC, p.firstname ASC');

		if ($rottId > 0) {
			$query->where('rp.rott_id = ' . (int) $rottId);
		}

		$db->setQuery($query);

		$entries = $db->loadObjectList() ?: [];
		$this->attachShotValues($entries);

		return $this->applyStrikeResult($entries);
	}

	private function getCandidates(object $event, int $rottId, ?bool $lockedOnly, string $search = '', int $limit = 80): array
	{
		$db = $this->getDatabase();
		$search = trim($search);
		$query = $db->getQuery(true)
			->select([
				'p.id',
				'p.lastname',
				'p.firstname',
				'p.city',
				'p.current_rott_id AS rott_id',
				'p.marched_since_year',
				'CASE WHEN rp.id IS NULL THEN 0 ELSE 1 END AS already_selected',
				'r.title AS rott_title',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp') . ' ON rp.event_year = ' . (int) $event->event_year . ' AND rp.participant_id = p.id')
			->where('p.is_deceased = 0')
			->where('p.test_event_year IS NULL')
			->order('r.ordering ASC, p.lastname ASC, p.firstname ASC');

		if ($rottId > 0) {
			$query->where('p.current_rott_id = ' . (int) $rottId);
		}

		if ($search !== '') {
			$terms = preg_split('/\s+/', $search) ?: [];

			foreach ($terms as $term) {
				$like = $db->quote('%' . $db->escape($term, true) . '%', false);
				$query->where('('
					. 'p.firstname LIKE ' . $like
					. ' OR p.lastname LIKE ' . $like
					. ' OR CONCAT(p.firstname, " ", p.lastname) LIKE ' . $like
					. ' OR CONCAT(p.lastname, " ", p.firstname) LIKE ' . $like
					. ')');
			}
		}

		$db->setQuery($query, 0, $limit);
		$items = $db->loadObjectList() ?: [];

		foreach ($items as $item) {
			$item->locked = $this->isLocked((int) $item->id, (int) $event->calendar_year) ? 1 : 0;
		}

		if ($lockedOnly === null) {
			return $items;
		}

		return array_values(array_filter($items, fn($item) => (bool) $item->locked === $lockedOnly));
	}

	private function isLocked(int $participantId, int $calendarYear): bool
	{
		$db = $this->getDatabase();
		$participantIds = $this->lockParticipantIds($participantId);
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_events', 'e') . ' ON e.event_year = rp.event_year')
			->where('e.operation_mode = ' . $db->quote('live'))
			->where('rp.participant_id IN (' . implode(',', $participantIds) . ')')
			->where('((rp.participated = 1 AND e.calendar_year = ' . ((int) $calendarYear - 1) . ') OR (rp.top_three = 1 AND e.calendar_year >= ' . ((int) $calendarYear - 2) . ' AND e.calendar_year < ' . (int) $calendarYear . ') OR (rp.manual_locked = 1 AND rp.lock_until_year >= ' . (int) $calendarYear . '))');
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function lockParticipantIds(int $participantId): array
	{
		$ids = [$participantId];
		$query = $this->getDatabase()->getQuery(true)
			->select($this->getDatabase()->quoteName('live_participant_id'))
			->from($this->getDatabase()->quoteName('#__schiebenscheeten_participants'))
			->where($this->getDatabase()->quoteName('id') . ' = ' . (int) $participantId);
		$this->getDatabase()->setQuery($query, 0, 1);
		$liveId = (int) $this->getDatabase()->loadResult();

		if ($liveId > 0) {
			$ids[] = $liveId;
		}

		return array_values(array_unique(array_map('intval', $ids)));
	}

	private function isAlreadySelected(int $eventYear, int $participantId): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function getParticipant(int $participantId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('id') . ' = ' . (int) $participantId);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function countRottEntries(int $eventYear, int $rottId): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function getEntry(int $entryId): ?object
	{
		if ($entryId <= 0) {
			return null;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries'))
			->where($db->quoteName('id') . ' = ' . (int) $entryId);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getShot(int $entryId, int $shotNo): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_shots'))
			->where($db->quoteName('entry_id') . ' = ' . (int) $entryId)
			->where($db->quoteName('shot_no') . ' = ' . (int) $shotNo);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function attachShotValues(array $entries): void
	{
		if (!$entries) {
			return;
		}

		$entryIds = array_map(fn($entry) => (int) $entry->id, $entries);
		$entryMap = [];

		foreach ($entries as $entry) {
			$entry->shot_values = array_fill(1, 5, '');
			$entryMap[(int) $entry->id] = $entry;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select(['entry_id', 'shot_no', 'value'])
			->from($db->quoteName('#__schiebenscheeten_rottpokal_shots'))
			->where($db->quoteName('entry_id') . ' IN (' . implode(',', $entryIds) . ')')
			->order($db->quoteName('shot_no') . ' ASC');
		$db->setQuery($query);

		foreach ($db->loadObjectList() ?: [] as $shot) {
			$entryId = (int) $shot->entry_id;
			$shotNo = (int) $shot->shot_no;

			if (isset($entryMap[$entryId]) && $shotNo >= 1 && $shotNo <= 5) {
				$entryMap[$entryId]->shot_values[$shotNo] = $shot->value === null ? '' : (string) (int) $shot->value;
			}
		}
	}

	private function saveShotValue(int $entryId, int $shotNo, ?int $value, int $userId, int $eventYear): void
	{
		$before = $this->getShot($entryId, $shotNo);
		$db = $this->getDatabase();

		if ($value === null) {
			if ($before) {
				$query = $db->getQuery(true)
					->delete($db->quoteName('#__schiebenscheeten_rottpokal_shots'))
					->where($db->quoteName('id') . ' = ' . (int) $before->id);
				$db->setQuery($query)->execute();
				$this->audit('rottpokal_shot', (int) $before->id, 'delete', $before, null, $eventYear, $userId);
			}

			return;
		}

		$now = Factory::getDate()->toSql();
		$shot = (object) [
			'id' => $before ? (int) $before->id : null,
			'entry_id' => $entryId,
			'shot_no' => $shotNo,
			'value' => $value,
			'created' => $before ? $before->created : $now,
			'created_by' => $before ? (int) $before->created_by : $userId,
			'modified' => $before ? $now : null,
			'modified_by' => $before ? $userId : 0,
		];

		if ($before) {
			$db->updateObject('#__schiebenscheeten_rottpokal_shots', $shot, 'id');
			$this->audit('rottpokal_shot', (int) $shot->id, 'update', $before, $shot, $eventYear, $userId);
		} else {
			unset($shot->id);
			$db->insertObject('#__schiebenscheeten_rottpokal_shots', $shot, 'id');
			$this->audit('rottpokal_shot', (int) $shot->id, 'create', null, $shot, $eventYear, $userId);
		}
	}

	private function parseShotValue(mixed $value): ?int
	{
		$value = trim((string) $value);

		if ($value === '') {
			return null;
		}

		if (!preg_match('/^\d+$/', $value)) {
			throw new \RuntimeException('Rottpokal-Schüsse müssen als ganze Ringe erfasst werden.');
		}

		$value = (int) $value;

		if ($value < 0 || $value > 12) {
			throw new \RuntimeException('Rottpokal-Schüsse müssen zwischen 0 und 12 liegen.');
		}

		return $value;
	}

	private function recalculateEntry(int $entryId, int $userId): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('SUM(value)')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_shots'))
			->where($db->quoteName('entry_id') . ' = ' . (int) $entryId);
		$db->setQuery($query);
		$total = (int) $db->loadResult();
		$item = (object) [
			'id' => $entryId,
			'score_total' => $total,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => $userId,
		];
		$db->updateObject('#__schiebenscheeten_rottpokal_entries', $item, 'id');
	}

	private function recalculateRottRanking(int $eventYear, int $rottId, int $userId): void
	{
		$event = $this->getEvent($eventYear);
		$calendarYear = $event ? (int) ($event->calendar_year ?: $event->event_year) : $eventYear;
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'rp.id',
				'rp.manual_locked',
				'rp.lock_until_year',
				'rp.score_total',
				'COUNT(s.id) AS shot_count',
			])
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rottpokal_shots', 's') . ' ON s.entry_id = rp.id')
			->where($db->quoteName('rp.event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('rp.rott_id') . ' = ' . (int) $rottId)
			->group($db->quoteName('rp.id'))
			->order($db->quoteName('rp.score_total') . ' DESC')
			->order($db->quoteName('rp.id') . ' ASC');
		$db->setQuery($query);
		$entries = $db->loadObjectList() ?: [];
		$rank = 0;
		$now = Factory::getDate()->toSql();

		foreach ($entries as $entry) {
			$isComplete = (int) $entry->shot_count >= 5;
			$rankInRott = null;
			$topThree = 0;

			if ($isComplete) {
				$rank++;
				$rankInRott = $rank;
				$topThree = $rank <= 3 ? 1 : 0;
			}

			$item = (object) [
				'id' => (int) $entry->id,
				'top_three' => $topThree,
				'rank_in_rott' => $rankInRott,
				'modified' => $now,
				'modified_by' => $userId,
			];

			if ($topThree) {
				$item->lock_until_year = max((int) $entry->lock_until_year, $calendarYear + 2);
			} elseif ((int) $entry->manual_locked !== 1) {
				$item->lock_until_year = null;
			}

			$db->updateObject('#__schiebenscheeten_rottpokal_entries', $item, 'id');
		}
	}

	private function getStandings(int $eventYear, int $rottId = 0): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'r.id',
				'r.title',
				'0 AS shooters',
				'0 AS score_total',
				'0 AS raw_score_total',
				'0 AS strike_score',
				'0 AS complete',
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'r'))
			->where($db->quoteName('r.published') . ' = 1')
			->order($db->quoteName('r.ordering') . ' ASC');

		if ($rottId > 0) {
			$query->where($db->quoteName('r.id') . ' = ' . (int) $rottId);
		}
		$db->setQuery($query);

		$standings = $db->loadObjectList('id') ?: [];
		$entries = $this->getEntries($eventYear, $rottId);

		foreach ($entries as $entry) {
			$rottId = (int) $entry->rott_id;

			if (!isset($standings[$rottId])) {
				continue;
			}

			$standings[$rottId]->shooters = (int) $standings[$rottId]->shooters + 1;
			$standings[$rottId]->raw_score_total = (float) $standings[$rottId]->raw_score_total + (float) $entry->score_total;
			$standings[$rottId]->score_total = (float) $standings[$rottId]->score_total + (float) $entry->score_for_team;

			if (!empty($entry->is_strike)) {
				$standings[$rottId]->strike_score = (float) $entry->score_total;
			}
		}

		foreach ($standings as $standing) {
			$standing->complete = (int) $standing->shooters >= 6 ? 1 : 0;
		}

		usort($standings, fn($a, $b) => ((float) $b->score_total <=> (float) $a->score_total) ?: ((int) $a->id <=> (int) $b->id));

		return $standings;
	}

	private function applyStrikeResult(array $entries): array
	{
		$byRott = [];

		foreach ($entries as $entry) {
			$entry->score_for_team = (float) $entry->score_total;
			$entry->is_strike = 0;
			$byRott[(int) $entry->rott_id][] = $entry;
		}

		foreach ($byRott as $rottEntries) {
			if (count($rottEntries) < 6) {
				continue;
			}

			$allComplete = true;

			foreach ($rottEntries as $entry) {
				if ((int) $entry->shot_count < 5) {
					$allComplete = false;
					break;
				}
			}

			if (!$allComplete) {
				continue;
			}

			usort($rottEntries, fn($a, $b) => ((float) $a->score_total <=> (float) $b->score_total) ?: ((int) $a->id <=> (int) $b->id));
			$rottEntries[0]->is_strike = 1;
			$rottEntries[0]->score_for_team = 0.0;
		}

		foreach ($byRott as $rottEntries) {
			$complete = array_values(array_filter($rottEntries, fn($entry) => (int) $entry->shot_count >= 5));
			usort($complete, fn($a, $b) => ((float) $b->score_total <=> (float) $a->score_total) ?: ((int) $a->id <=> (int) $b->id));

			foreach ($complete as $index => $entry) {
				$entry->computed_rank_in_rott = $index + 1;
				$entry->computed_top_three = $index < 3 ? 1 : 0;
			}
		}

		return $entries;
	}

	private function getRottOptions(): array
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

	private function getEvents(): array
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

	private function getEvent(int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function intOrNull(mixed $value): ?int
	{
		$value = trim((string) $value);

		return preg_match('/^\d+$/', $value) ? (int) $value : null;
	}

	private function audit(string $entityType, ?int $entityId, string $action, mixed $before, mixed $after, ?int $eventYear, int $userId): void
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
}
