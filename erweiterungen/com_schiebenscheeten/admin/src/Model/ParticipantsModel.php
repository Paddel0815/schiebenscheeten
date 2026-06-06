<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class ParticipantsModel extends BaseDatabaseModel
{
	private const PAGE_LIMIT = 100;

	public function getItems(): array
	{
		$app = Factory::getApplication();
		$db = $this->getDatabase();
		$search = trim((string) $app->getUserStateFromRequest('com_schiebenscheeten.participants.search', 'filter_search', '', 'string'));
		$rott = (int) $app->getUserStateFromRequest('com_schiebenscheeten.participants.rott', 'filter_rott', 0, 'int');
		$order = $this->normaliseOrder((string) $app->getUserStateFromRequest('com_schiebenscheeten.participants.order', 'filter_order', 'name', 'cmd'));
		$direction = strtoupper((string) $app->getUserStateFromRequest('com_schiebenscheeten.participants.direction', 'filter_order_Dir', 'ASC', 'cmd'));

		if (!in_array($direction, ['ASC', 'DESC'], true)) {
			$direction = 'ASC';
		}

		$historyQuery = $db->getQuery(true)
			->select([
				$db->quoteName('participant_id'),
				'MIN(' . $db->quoteName('marched_year') . ') AS ' . $db->quoteName('first_marched_year'),
				'MAX(' . $db->quoteName('marched_year') . ') AS ' . $db->quoteName('last_marched_year'),
				'COUNT(DISTINCT ' . $db->quoteName('marched_year') . ') AS ' . $db->quoteName('marched_year_count'),
			])
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->group($db->quoteName('participant_id'));
		$query = $db->getQuery(true)
			->select([
				'p.*',
				'r.title AS rott_title',
				'mh.first_marched_year',
				'mh.last_marched_year',
				'mh.marched_year_count',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = p.current_rott_id')
			->join('LEFT', '(' . $historyQuery . ') AS ' . $db->quoteName('mh') . ' ON ' . $db->quoteName('mh.participant_id') . ' = ' . $db->quoteName('p.id'))
			->where('p.test_event_year IS NULL');

		if ($search !== '') {
			$like = $db->quote('%' . str_replace(' ', '%', $db->escape($search, true)) . '%', false);
			$query->where('(p.lastname LIKE ' . $like . ' OR p.firstname LIKE ' . $like . ')');
		}

		if ($rott > 0) {
			$query->where('p.current_rott_id = ' . (int) $rott);
		}

		foreach ($this->orderClauses($order, $direction) as $orderClause) {
			$query->order($orderClause);
		}

		$db->setQuery($query, $this->getLimitStart($this->getTotal()), self::PAGE_LIMIT);

		return $db->loadObjectList() ?: [];
	}

	public function getPagination(): object
	{
		$total = $this->getTotal();
		$start = $this->getLimitStart($total);

		return (object) [
			'total' => $total,
			'limit' => self::PAGE_LIMIT,
			'start' => $start,
			'page' => (int) floor($start / self::PAGE_LIMIT) + 1,
			'pages' => max(1, (int) ceil($total / self::PAGE_LIMIT)),
		];
	}

	public function getEditItem(): ?object
	{
		$id = Factory::getApplication()->input->getInt('edit_id', 0);

		if ($id <= 0) {
			return null;
		}

		$db = $this->getDatabase();
		$historyQuery = $db->getQuery(true)
			->select([
				$db->quoteName('participant_id'),
				'MIN(' . $db->quoteName('marched_year') . ') AS ' . $db->quoteName('first_marched_year'),
				'MAX(' . $db->quoteName('marched_year') . ') AS ' . $db->quoteName('last_marched_year'),
				'COUNT(DISTINCT ' . $db->quoteName('marched_year') . ') AS ' . $db->quoteName('marched_year_count'),
			])
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->group($db->quoteName('participant_id'));
		$query = $db->getQuery(true)
			->select([
				'p.*',
				'mh.first_marched_year',
				'mh.last_marched_year',
				'mh.marched_year_count',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', '(' . $historyQuery . ') AS ' . $db->quoteName('mh') . ' ON ' . $db->quoteName('mh.participant_id') . ' = ' . $db->quoteName('p.id'))
			->where($db->quoteName('p.id') . ' = ' . (int) $id)
			->where($db->quoteName('p.test_event_year') . ' IS NULL');
		$db->setQuery($query);
		$item = $db->loadObject() ?: null;

		if ($item) {
			$item->march_years_edit = implode(', ', $this->getMarchYears((int) $item->id));
			$item->rank_history = $this->getRankHistory((int) $item->id);
		}

		return $item;
	}

	private function getRankHistory(int $participantId): array
	{
		$db = $this->getDatabase();
		
		$query = $db->getQuery(true)
			->select($db->quoteName(['eo.event_year', 'eo.status_code', 'eo.officer_rank_title']))
			->select($db->quoteName('e.pfingstdienstag'))
			->from($db->quoteName('#__schiebenscheeten_event_officers', 'eo'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_events', 'e') . ' ON e.event_year = eo.event_year')
			->where($db->quoteName('eo.participant_id') . ' = ' . (int) $participantId)
			->order($db->quoteName('eo.event_year') . ' DESC');
		$db->setQuery($query);
		$officerLogs = $db->loadObjectList() ?: [];
		
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where('ensign_participant_id = ' . $participantId 
				. ' OR tambour_participant_id = ' . $participantId
				. ' OR magistrat_direktor_id = ' . $participantId
				. ' OR magistrat_buergermeister_id = ' . $participantId
				. ' OR magistrat_stelv_buergermeister_id = ' . $participantId
				. ' OR magistrat_magistrat_id = ' . $participantId)
			->order($db->quoteName('event_year') . ' DESC');
		$db->setQuery($query);
		$eventLogs = $db->loadObjectList() ?: [];
		
		$history = [];
		foreach ($officerLogs as $log) {
			$actionDate = $log->pfingstdienstag ? date('Y-m-d', strtotime('-12 days', strtotime($log->pfingstdienstag))) : $log->event_year . '-05-01';
			$role = $log->status_code === 'O' ? ($log->officer_rank_title ?: 'Offizier') : 'Korporal';
			$history[] = (object)[
				'event_year' => $log->event_year,
				'action_date' => $actionDate,
				'action' => 'Dienstgrad (Aktiv)',
				'rank_title' => $role,
				'role_title' => null
			];
		}
		
		foreach ($eventLogs as $event) {
			$actionDate = $event->pfingstdienstag ? date('Y-m-d', strtotime('-12 days', strtotime($event->pfingstdienstag))) : $event->event_year . '-05-01';
			$roles = [];
			if ((int)$event->ensign_participant_id === $participantId) $roles[] = 'Fähnrich';
			if ((int)$event->tambour_participant_id === $participantId) $roles[] = 'Tambourmajor';
			if ((int)$event->magistrat_direktor_id === $participantId) $roles[] = 'Direktor';
			if ((int)$event->magistrat_buergermeister_id === $participantId) $roles[] = 'Bürgermeister';
			if ((int)$event->magistrat_stelv_buergermeister_id === $participantId) $roles[] = 'Stellv. Bürgermeister';
			if ((int)$event->magistrat_magistrat_id === $participantId) $roles[] = 'Magistrat';
			
			foreach ($roles as $r) {
				$history[] = (object)[
					'event_year' => $event->event_year,
					'action_date' => $actionDate,
					'action' => 'Sonderrolle',
					'rank_title' => null,
					'role_title' => $r
				];
			}
		}
		
		usort($history, function($a, $b) {
			if ($b->event_year === $a->event_year) {
				return strcmp($b->action, $a->action);
			}
			return $b->event_year <=> $a->event_year;
		});
		
		return $history;
	}

	private function getTotal(): int
	{
		$app = Factory::getApplication();
		$db = $this->getDatabase();
		$search = trim((string) $app->getUserStateFromRequest('com_schiebenscheeten.participants.search', 'filter_search', '', 'string'));
		$rott = (int) $app->getUserStateFromRequest('com_schiebenscheeten.participants.rott', 'filter_rott', 0, 'int');
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->where('p.test_event_year IS NULL');

		if ($search !== '') {
			$like = $db->quote('%' . str_replace(' ', '%', $db->escape($search, true)) . '%', false);
			$query->where('(p.lastname LIKE ' . $like . ' OR p.firstname LIKE ' . $like . ')');
		}

		if ($rott > 0) {
			$query->where('p.current_rott_id = ' . (int) $rott);
		}

		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function getLimitStart(int $total): int
	{
		$app = Factory::getApplication();
		$start = max(0, (int) $app->getUserStateFromRequest('com_schiebenscheeten.participants.limitstart', 'limitstart', 0, 'int'));
		$start -= $start % self::PAGE_LIMIT;

		if ($total > 0 && $start >= $total) {
			$start = max(0, ((int) ceil($total / self::PAGE_LIMIT) - 1) * self::PAGE_LIMIT);
		}

		return $start;
	}

	public function getRottOptions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('id, title')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	public function saveParticipant(array $data): void
	{
		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$id = (int) ($data['id'] ?? 0);
		$lastname = trim((string) ($data['lastname'] ?? ''));
		$firstname = trim((string) ($data['firstname'] ?? ''));
		$city = trim((string) ($data['city'] ?? ''));

		if ($lastname === '' || $firstname === '' || $city === '') {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		$now = Factory::getDate()->toSql();
		$before = $id > 0 ? $this->loadParticipant($id) : null;
		$item = (object) [
			'id' => $id ?: null,
			'lastname' => $lastname,
			'firstname' => $firstname,
			'birth_date' => $this->dateOrNull($data['birth_date'] ?? ''),
			'birth_year' => $this->intOrNull($data['birth_year'] ?? ''),
			'marched_since_year' => $this->normalizeMarchSinceYear($data['marched_since_year'] ?? ''),
			'city' => $city,
			'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
			'email' => trim((string) ($data['email'] ?? '')) ?: null,
			'current_rott_id' => $this->intOrNull($data['current_rott_id'] ?? ''),
			'status_code' => trim((string) ($data['status_code'] ?? ($id > 0 ? $this->getExistingStatusCode($id) : 'B'))) ?: 'B',
			'household_confirmed' => !empty($data['household_confirmed']) ? 1 : 0,
			'is_former_king' => !empty($data['is_former_king']) ? 1 : 0,
			'king_year' => $this->intOrNull($data['king_year'] ?? ''),
			'anniversary_40' => $this->intOrNull($data['anniversary_40'] ?? ''),
			'anniversary_50' => $this->intOrNull($data['anniversary_50'] ?? ''),
			'anniversary_60' => $this->intOrNull($data['anniversary_60'] ?? ''),
			'anniversary_70' => $this->intOrNull($data['anniversary_70'] ?? ''),
			'honors' => trim((string) ($data['honors'] ?? '')) ?: null,
			'is_deceased' => !empty($data['is_deceased']) ? 1 : 0,
			'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
		];

		if ($id > 0) {
			$item->modified = $now;
			$item->modified_by = (int) $user->id;
			$db->updateObject('#__schiebenscheeten_participants', $item, 'id');
			$this->syncMarchYears($id, (string) ($data['march_years'] ?? ''), (int) ($item->current_rott_id ?: 0), (int) $user->id);
			$this->audit('participant', $id, 'update', $before, $this->loadParticipant($id), null, (int) $user->id);
			return;
		}

		unset($item->id);
		$item->created = $now;
		$item->created_by = (int) $user->id;
		$db->insertObject('#__schiebenscheeten_participants', $item, 'id');
		$this->syncMarchYears((int) $item->id, (string) ($data['march_years'] ?? ''), (int) ($item->current_rott_id ?: 0), (int) $user->id);
		$this->audit('participant', (int) $item->id, 'create', null, $item, null, (int) $user->id);
	}

	public function deleteParticipant(int $id): int
	{
		if ($id <= 0) {
			throw new \RuntimeException('Keine gültige Person ausgewählt.');
		}

		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$participant = $this->loadParticipant($id);

		if (!$participant || (int) ($participant->test_event_year ?? 0) > 0) {
			throw new \RuntimeException('Person nicht gefunden.');
		}

		$participantIds = $this->participantDeleteIds($id);

		$db->transactionStart();

		try {
			$this->deleteBySubqueryForIds(
				'#__schiebenscheeten_shooting_shots',
				'entry_id',
				'#__schiebenscheeten_shooting_entries',
				'id',
				'participant_id',
				$participantIds
			);
			$this->deleteBySubqueryForIds(
				'#__schiebenscheeten_rottpokal_shots',
				'entry_id',
				'#__schiebenscheeten_rottpokal_entries',
				'id',
				'participant_id',
				$participantIds
			);
			$this->deleteWhereIn('#__schiebenscheeten_shooting_entries', 'participant_id', $participantIds);
			$this->deleteWhereIn('#__schiebenscheeten_rottpokal_entries', 'participant_id', $participantIds);
			$this->deleteWhereIn('#__schiebenscheeten_afterparty_registrations', 'participant_id', $participantIds);
			$this->deleteWhereIn('#__schiebenscheeten_registrations', 'participant_id', $participantIds);
			$this->deleteWhereIn('#__schiebenscheeten_march_history', 'participant_id', $participantIds);
			$this->deleteParticipantAuditData($participantIds);
			$this->audit('participant', $id, 'hard_delete', null, (object) ['participant_ids' => $participantIds], null, (int) $user->id);
			$this->clearLiveParticipantReferences($participantIds);
			$this->deleteWhereIn('#__schiebenscheeten_participants', 'id', $participantIds);
			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}

		return count($participantIds);
	}

	private function getMarchYears(int $participantId): array
	{
		if ($participantId <= 0) {
			return [];
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('DISTINCT ' . $db->quoteName('marched_year'))
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->order($db->quoteName('marched_year') . ' ASC');
		$db->setQuery($query);

		return array_map('intval', $db->loadColumn() ?: []);
	}

	private function syncMarchYears(int $participantId, string $rawYears, int $rottId, int $userId): void
	{
		$years = $this->parseMarchYears($rawYears);
		$db = $this->getDatabase();

		if ($rottId <= 0) {
			$rottId = $this->defaultRottId();
		}

		$db->transactionStart();

		try {
			if ($years) {
				$db->setQuery(
					$db->getQuery(true)
						->delete($db->quoteName('#__schiebenscheeten_march_history'))
						->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
						->where($db->quoteName('source') . ' <> ' . $db->quote('registration'))
						->where($db->quoteName('marched_year') . ' NOT IN (' . implode(',', $years) . ')')
				);
				$db->execute();
			}

			foreach ($years as $year) {
				if ($this->marchYearExists($participantId, $year)) {
					continue;
				}

				$item = (object) [
					'participant_id' => $participantId,
					'marched_year' => $year,
					'rott_id' => $rottId,
					'source' => 'admin',
					'source_key' => 'admin:participant:' . $participantId . ':' . $year,
					'created' => Factory::getDate()->toSql(),
					'created_by' => $userId,
				];
				$db->insertObject('#__schiebenscheeten_march_history', $item, 'id');
			}

			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	private function parseMarchYears(string $value): array
	{
		preg_match_all('/\b(18\d{2}|19\d{2}|20\d{2}|21\d{2}|2200)\b/', $value, $matches);
		$years = array_map('intval', $matches[1] ?? []);
		$years = array_values(array_unique(array_filter($years, static fn(int $year): bool => $year >= 1800 && $year <= 2200)));
		sort($years, SORT_NUMERIC);

		return $years;
	}

	private function marchYearExists(int $participantId, int $year): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('marched_year') . ' = ' . (int) $year);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function defaultRottId(): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName('id'))
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query, 0, 1);

		return (int) ($db->loadResult() ?: 1);
	}

	private function normaliseOrder(string $order): string
	{
		return in_array($order, ['id', 'name', 'city', 'birth', 'rott', 'last_march', 'king', 'anniversaries', 'archive'], true) ? $order : 'name';
	}

	private function orderClauses(string $order, string $direction): array
	{
		$dir = $direction === 'DESC' ? 'DESC' : 'ASC';
		$name = ['p.lastname ' . $dir, 'p.firstname ' . $dir];

		return match ($order) {
			'id' => ['p.id ' . $dir],
			'city' => ['p.city ' . $dir, 'p.lastname ASC', 'p.firstname ASC'],
			'birth' => ['CASE WHEN p.birth_date IS NULL AND p.birth_year IS NULL THEN 1 ELSE 0 END ASC', 'p.birth_year ' . $dir, 'p.birth_date ' . $dir, 'p.lastname ASC', 'p.firstname ASC'],
			'rott' => ['r.ordering ' . $dir, 'r.title ' . $dir, 'p.lastname ASC', 'p.firstname ASC'],
			'last_march' => ['CASE WHEN mh.last_marched_year IS NULL THEN 1 ELSE 0 END ASC', 'mh.last_marched_year ' . $dir, 'p.lastname ASC', 'p.firstname ASC'],
			'king' => ['p.is_former_king ' . $dir, 'p.king_year ' . $dir, 'p.lastname ASC', 'p.firstname ASC'],
			'anniversaries' => ['CASE WHEN p.anniversary_40 IS NULL AND p.anniversary_50 IS NULL AND p.anniversary_60 IS NULL AND p.anniversary_70 IS NULL THEN 1 ELSE 0 END ASC', 'COALESCE(p.anniversary_40, p.anniversary_50, p.anniversary_60, p.anniversary_70) ' . $dir, 'p.lastname ASC', 'p.firstname ASC'],
			'archive' => ['p.is_deceased ' . $dir, 'p.lastname ASC', 'p.firstname ASC'],
			default => $name,
		};
	}

	private function loadParticipant(int $id): ?object
	{
		if ($id <= 0) {
			return null;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('id') . ' = ' . (int) $id);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function participantDeleteIds(int $id): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName('id'))
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('live_participant_id') . ' = ' . (int) $id);
		$db->setQuery($query);
		$ids = array_map('intval', $db->loadColumn() ?: []);
		$ids[] = $id;
		$ids = array_values(array_unique(array_filter($ids, static fn(int $value): bool => $value > 0)));
		rsort($ids, SORT_NUMERIC);

		return $ids;
	}

	private function deleteWhereIn(string $table, string $field, array $values): void
	{
		$values = array_values(array_unique(array_map('intval', $values)));

		if (!$values) {
			return;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->delete($db->quoteName($table))
			->where($db->quoteName($field) . ' IN (' . implode(',', $values) . ')');
		$db->setQuery($query);
		$db->execute();
	}

	private function deleteBySubqueryForIds(string $table, string $field, string $sourceTable, string $sourceField, string $sourceWhereField, array $sourceWhereValues): void
	{
		$sourceWhereValues = array_values(array_unique(array_map('intval', $sourceWhereValues)));

		if (!$sourceWhereValues) {
			return;
		}

		$db = $this->getDatabase();
		$subquery = $db->getQuery(true)
			->select($db->quoteName($sourceField))
			->from($db->quoteName($sourceTable))
			->where($db->quoteName($sourceWhereField) . ' IN (' . implode(',', $sourceWhereValues) . ')');
		$query = $db->getQuery(true)
			->delete($db->quoteName($table))
			->where($db->quoteName($field) . ' IN (' . $subquery . ')');
		$db->setQuery($query);
		$db->execute();
	}

	private function deleteParticipantAuditData(array $participantIds): void
	{
		$participantIds = array_values(array_unique(array_map('intval', $participantIds)));

		if (!$participantIds) {
			return;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->delete($db->quoteName('#__schiebenscheeten_audit_log'))
			->where($db->quoteName('entity_type') . ' = ' . $db->quote('participant'))
			->where($db->quoteName('entity_id') . ' IN (' . implode(',', $participantIds) . ')');
		$db->setQuery($query);
		$db->execute();
	}

	private function clearLiveParticipantReferences(array $participantIds): void
	{
		$participantIds = array_values(array_unique(array_map('intval', $participantIds)));

		if (!$participantIds) {
			return;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_participants'))
			->set($db->quoteName('live_participant_id') . ' = NULL')
			->where($db->quoteName('live_participant_id') . ' IN (' . implode(',', $participantIds) . ')');
		$db->setQuery($query);
		$db->execute();
	}

	private function audit(string $entityType, int $entityId, string $action, mixed $before, mixed $after, ?int $eventYear, int $userId): void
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

	private function dateOrNull(mixed $value): ?string
	{
		$value = trim((string) $value);

		return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : null;
	}

	private function intOrNull(mixed $value): ?int
	{
		$value = trim((string) $value);

		return preg_match('/^\d+$/', $value) ? (int) $value : null;
	}

	private function normalizeMarchSinceYear(mixed $value): ?int
	{
		$year = $this->intOrNull($value);

		if ($year === null) {
			return null;
		}

		if ($year < 1509 || $year > 2200) {
			throw new \RuntimeException('Ausmarschiert seit muss als gültiges Jahr erfasst werden.');
		}

		return $year;
	}

	private function getExistingStatusCode(int $id): string
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName('status_code'))
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('id') . ' = ' . (int) $id);
		$db->setQuery($query);

		return (string) ($db->loadResult() ?: 'B');
	}
}
