<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class AuditModel extends BaseDatabaseModel
{
	private const TABLES = [
		'participant' => '#__schiebenscheeten_participants',
		'registration' => '#__schiebenscheeten_registrations',
		'march_history' => '#__schiebenscheeten_march_history',
		'shooting_shot' => '#__schiebenscheeten_shooting_shots',
		'shooting_entry' => '#__schiebenscheeten_shooting_entries',
		'afterparty_registration' => '#__schiebenscheeten_afterparty_registrations',
		'rottpokal_entry' => '#__schiebenscheeten_rottpokal_entries',
		'rottpokal_shot' => '#__schiebenscheeten_rottpokal_shots',
	];

	private const TABLE_FIELDS = [
		'participant' => ['id', 'lastname', 'firstname', 'birth_date', 'birth_year', 'city', 'phone', 'email', 'current_rott_id', 'marched_since_year', 'status_code', 'household_confirmed', 'is_former_king', 'king_year', 'anniversary_40', 'anniversary_50', 'anniversary_60', 'anniversary_70', 'honors', 'is_anniversary', 'is_deceased', 'legacy_import_key', 'test_event_year', 'live_participant_id', 'notes', 'created', 'created_by', 'modified', 'modified_by'],
		'registration' => ['id', 'event_year', 'participant_id', 'rott_id', 'competition_code', 'main_fee', 'donation_amount', 'wristband_color', 'marched_out', 'eligibility_checked', 'notes', 'checked_in_at', 'checked_in_by', 'created', 'created_by', 'modified', 'modified_by'],
		'march_history' => ['id', 'participant_id', 'marched_year', 'rott_id', 'source', 'source_key', 'notes', 'created', 'created_by', 'modified', 'modified_by'],
		'shooting_shot' => ['id', 'entry_id', 'round_type', 'round_no', 'shot_no', 'value', 'is_twelve', 'created', 'created_by', 'modified', 'modified_by'],
		'shooting_entry' => ['id', 'event_year', 'registration_id', 'participant_id', 'rott_id', 'competition_code', 'main_has_twelve', 'shootoff_active', 'final_rank', 'winner', 'live_approved', 'created', 'created_by', 'modified', 'modified_by'],
		'afterparty_registration' => ['id', 'event_year', 'participant_id', 'rott_id', 'amount', 'donation_amount', 'notes', 'created', 'created_by', 'modified', 'modified_by'],
		'rottpokal_entry' => ['id', 'event_year', 'registration_id', 'participant_id', 'rott_id', 'participated', 'top_three', 'manual_locked', 'lock_until_year', 'rank_in_rott', 'team_rank', 'score_total', 'notes', 'created', 'created_by', 'modified', 'modified_by'],
		'rottpokal_shot' => ['id', 'entry_id', 'shot_no', 'value', 'created', 'created_by', 'modified', 'modified_by'],
	];

	public function getItems(): array
	{
		$app = Factory::getApplication();
		$db = $this->getDatabase();
		$search = trim((string) $app->getUserStateFromRequest('com_schiebenscheeten.audit.search', 'filter_search', '', 'string'));
		$entity = trim((string) $app->getUserStateFromRequest('com_schiebenscheeten.audit.entity', 'filter_entity', '', 'cmd'));
		$eventYear = (int) $app->getUserStateFromRequest('com_schiebenscheeten.audit.event_year', 'filter_event_year', 0, 'int');

		$query = $db->getQuery(true)
			->select([
				'a.*',
				'u.name AS user_name',
				'ru.name AS reverted_user_name',
			])
			->from($db->quoteName('#__schiebenscheeten_audit_log', 'a'))
			->join('LEFT', $db->quoteName('#__users', 'u') . ' ON u.id = a.created_by')
			->join('LEFT', $db->quoteName('#__users', 'ru') . ' ON ru.id = a.reverted_by')
			->order($db->quoteName('a.created') . ' DESC')
			->order($db->quoteName('a.id') . ' DESC');

		if ($entity !== '') {
			$query->where($db->quoteName('a.entity_type') . ' = ' . $db->quote($entity));
		}

		if ($eventYear > 0) {
			$query->where($db->quoteName('a.event_year') . ' = ' . (int) $eventYear);
		}

		if ($search !== '') {
			$like = $db->quote('%' . str_replace(' ', '%', $db->escape($search, true)) . '%', false);
			$query->where('('
				. $db->quoteName('a.entity_type') . ' LIKE ' . $like
				. ' OR ' . $db->quoteName('a.action') . ' LIKE ' . $like
				. ' OR ' . $db->quoteName('a.before_json') . ' LIKE ' . $like
				. ' OR ' . $db->quoteName('a.after_json') . ' LIKE ' . $like
				. ' OR ' . $db->quoteName('u.name') . ' LIKE ' . $like
				. ')');
		}

		$db->setQuery($query, 0, 250);

		return $db->loadObjectList() ?: [];
	}

	public function getEntityOptions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('DISTINCT ' . $db->quoteName('entity_type'))
			->from($db->quoteName('#__schiebenscheeten_audit_log'))
			->order($db->quoteName('entity_type') . ' ASC');
		$db->setQuery($query);

		return array_values(array_filter($db->loadColumn() ?: []));
	}

	public function getEventOptions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('DISTINCT ' . $db->quoteName('event_year'))
			->from($db->quoteName('#__schiebenscheeten_audit_log'))
			->where($db->quoteName('event_year') . ' IS NOT NULL')
			->order($db->quoteName('event_year') . ' DESC');
		$db->setQuery($query);

		return array_map('intval', $db->loadColumn() ?: []);
	}

	public function formatJsonForDisplay(?string $json): string
	{
		if (!$json) {
			return '-';
		}

		$value = json_decode($json);

		if (json_last_error() !== JSON_ERROR_NONE) {
			return $json;
		}

		if (!$this->canViewDonations()) {
			$this->maskDonationFields($value);
		}

		return (string) json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	}

	public function canRevert(object $item): bool
	{
		if (!empty($item->reverted) || (string) $item->action === 'revert') {
			return false;
		}

		if (!isset(self::TABLES[(string) $item->entity_type])) {
			return false;
		}

		$action = (string) $item->action;
		$before = $this->decode($item->before_json ?? null);
		$after = $this->decode($item->after_json ?? null);

		return match ((string) $item->entity_type) {
			'participant' => in_array($action, ['update', 'honors_update'], true) && $before !== null,
			'registration' => $action === 'update' && $before !== null,
			'march_history' => in_array($action, ['create', 'update', 'delete'], true) && ($before !== null || $after !== null),
			'shooting_shot', 'rottpokal_shot' => in_array($action, ['create', 'update', 'delete'], true) && ($before !== null || $after !== null),
			'shooting_entry' => $action === 'live_approval' && $before !== null,
			'afterparty_registration' => in_array($action, ['create', 'update'], true) && ($before !== null || $after !== null),
			'rottpokal_entry' => in_array($action, ['flags_update', 'update'], true) && $before !== null,
			default => false,
		};
	}

	public function revert(int $auditId): void
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user || !$user->authorise('core.admin', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'));
		}

		$item = $this->getAuditItem($auditId);

		if (!$item || !$this->canRevert($item)) {
			throw new \RuntimeException('Diese Änderung kann nicht widerrufen werden.');
		}

		$db = $this->getDatabase();
		$db->transactionStart();

		try {
			$beforeCurrent = $this->loadCurrentEntity($item);
			$afterRevert = $this->applyRevert($item);
			$revertLogId = $this->writeRevertLog($item, $beforeCurrent, $afterRevert, (int) $user->id);
			$this->markReverted((int) $item->id, $revertLogId, (int) $user->id);
			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	public function label(object $item): string
	{
		$type = $this->entityLabel((string) $item->entity_type);
		$action = $this->actionLabel((string) $item->action);
		$name = $this->personNameFromAudit($item);

		return trim($type . ' ' . $action . ($name !== '' ? ': ' . $name : ''));
	}

	private function applyRevert(object $item): ?object
	{
		$entityType = (string) $item->entity_type;
		$action = (string) $item->action;
		$before = $this->decode($item->before_json ?? null);
		$after = $this->decode($item->after_json ?? null);
		$table = self::TABLES[$entityType];

		if ($action === 'create') {
			$id = (int) (($after->id ?? null) ?: $item->entity_id);
			$this->deleteEntity($table, $id);
			if ($after) {
				$this->refreshDerivedData($entityType, $after);
			}
			return null;
		}

		if ($action === 'delete') {
			if (!$before || empty($before->id)) {
				throw new \RuntimeException('Der gelöschte Datensatz kann nicht wiederhergestellt werden.');
			}

			$this->insertEntity($table, $this->filterEntity($entityType, $before));
			$this->refreshDerivedData($entityType, $before);
			return $before;
		}

		if (!$before || empty($before->id)) {
			throw new \RuntimeException('Für diese Änderung fehlt der vorherige Zustand.');
		}

		$this->getDatabase()->updateObject($table, $this->filterEntity($entityType, $before), 'id');
		$this->refreshDerivedData($entityType, $before);

		return $before;
	}

	private function refreshDerivedData(string $entityType, object $entity): void
	{
		if ($entityType !== 'shooting_shot' || empty($entity->entry_id)) {
			if ($entityType === 'rottpokal_shot' && !empty($entity->entry_id)) {
				$this->refreshRottpokalEntry((int) $entity->entry_id);
			}

			if ($entityType === 'rottpokal_entry' && !empty($entity->event_year) && !empty($entity->rott_id)) {
				$this->refreshRottpokalRanking((int) $entity->event_year, (int) $entity->rott_id);
			}

			return;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_shooting_shots'))
			->where($db->quoteName('entry_id') . ' = ' . (int) $entity->entry_id)
			->where($db->quoteName('round_type') . ' = ' . $db->quote('main'))
			->where($db->quoteName('is_twelve') . ' = 1');
		$db->setQuery($query);
		$hasTwelve = (int) $db->loadResult() > 0;
		$entry = (object) [
			'id' => (int) $entity->entry_id,
			'main_has_twelve' => $hasTwelve ? 1 : 0,
			'shootoff_active' => $hasTwelve ? 1 : 0,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => (int) Factory::getApplication()->getIdentity()->id,
		];
		$db->updateObject('#__schiebenscheeten_shooting_entries', $entry, 'id');
	}

	private function refreshRottpokalEntry(int $entryId): void
	{
		if ($entryId <= 0) {
			return;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries'))
			->where($db->quoteName('id') . ' = ' . (int) $entryId);
		$db->setQuery($query, 0, 1);
		$entry = $db->loadObject();

		if (!$entry) {
			return;
		}

		$query = $db->getQuery(true)
			->select('SUM(' . $db->quoteName('value') . ')')
			->from($db->quoteName('#__schiebenscheeten_rottpokal_shots'))
			->where($db->quoteName('entry_id') . ' = ' . (int) $entryId);
		$db->setQuery($query);
		$total = (int) $db->loadResult();
		$item = (object) [
			'id' => $entryId,
			'score_total' => $total,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => (int) Factory::getApplication()->getIdentity()->id,
		];
		$db->updateObject('#__schiebenscheeten_rottpokal_entries', $item, 'id');
		$this->refreshRottpokalRanking((int) $entry->event_year, (int) $entry->rott_id);
	}

	private function refreshRottpokalRanking(int $eventYear, int $rottId): void
	{
		if ($eventYear <= 0 || $rottId <= 0) {
			return;
		}

		$db = $this->getDatabase();
		$event = $this->loadEvent($eventYear);
		$calendarYear = $event ? (int) ($event->calendar_year ?: $event->event_year) : $eventYear;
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
		$userId = (int) Factory::getApplication()->getIdentity()->id;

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

	private function loadEvent(int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function writeRevertLog(object $source, ?object $before, ?object $after, int $userId): int
	{
		$db = $this->getDatabase();
		$log = (object) [
			'event_year' => $source->event_year ? (int) $source->event_year : null,
			'entity_type' => (string) $source->entity_type,
			'entity_id' => $source->entity_id ? (int) $source->entity_id : null,
			'action' => 'revert',
			'before_json' => $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
			'after_json' => $after ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
			'created' => Factory::getDate()->toSql(),
			'created_by' => $userId,
		];
		$db->insertObject('#__schiebenscheeten_audit_log', $log, 'id');

		return (int) $log->id;
	}

	private function markReverted(int $auditId, int $revertLogId, int $userId): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_audit_log'))
			->set($db->quoteName('reverted') . ' = ' . $db->quote(Factory::getDate()->toSql()))
			->set($db->quoteName('reverted_by') . ' = ' . (int) $userId)
			->set($db->quoteName('revert_log_id') . ' = ' . (int) $revertLogId)
			->where($db->quoteName('id') . ' = ' . (int) $auditId);
		$db->setQuery($query);
		$db->execute();
	}

	private function loadCurrentEntity(object $item): ?object
	{
		$table = self::TABLES[(string) $item->entity_type] ?? '';
		$id = (int) ($item->entity_id ?? 0);

		if ($table === '' || $id <= 0) {
			return null;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName($table))
			->where($db->quoteName('id') . ' = ' . $id);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function deleteEntity(string $table, int $id): void
	{
		if ($id <= 0) {
			throw new \RuntimeException('Datensatz-ID fehlt.');
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->delete($db->quoteName($table))
			->where($db->quoteName('id') . ' = ' . $id);
		$db->setQuery($query);
		$db->execute();
	}

	private function insertEntity(string $table, object $entity): void
	{
		$this->getDatabase()->insertObject($table, $entity, 'id');
	}

	private function filterEntity(string $entityType, object $entity): object
	{
		$fields = self::TABLE_FIELDS[$entityType] ?? [];

		if (!$fields) {
			return $entity;
		}

		$item = new \stdClass();

		foreach ($fields as $field) {
			if (property_exists($entity, $field)) {
				$item->{$field} = $entity->{$field};
			}
		}

		return $item;
	}

	private function getAuditItem(int $auditId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_audit_log'))
			->where($db->quoteName('id') . ' = ' . (int) $auditId);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function decode(?string $json): ?object
	{
		if (!$json) {
			return null;
		}

		$value = json_decode($json);

		return $value instanceof \stdClass ? $value : null;
	}

	private function canViewDonations(): bool
	{
		$user = Factory::getApplication()->getIdentity();

		return $user && $user->authorise('core.admin');
	}

	private function maskDonationFields(mixed &$value): void
	{
		if (is_array($value)) {
			foreach ($value as $key => &$child) {
				if ((string) $key === 'donation_amount') {
					$child = '[nur Super-User]';
					continue;
				}

				$this->maskDonationFields($child);
			}

			return;
		}

		if ($value instanceof \stdClass) {
			foreach (array_keys(get_object_vars($value)) as $key) {
				if ((string) $key === 'donation_amount') {
					$value->{$key} = '[nur Super-User]';
					continue;
				}

				$child = $value->{$key};
				$this->maskDonationFields($child);
				$value->{$key} = $child;
			}
		}
	}

	private function entityLabel(string $entityType): string
	{
		return match ($entityType) {
			'participant' => 'Person',
			'registration' => 'Einschreibung',
			'march_history' => 'Ausmarschhistorie',
			'shooting_shot' => 'Schuss',
			'shooting_entry' => 'Schießliste',
			'afterparty_registration' => 'Nachfeier',
			'event' => 'Festjahr',
			'event_competition' => 'Wettbewerb-Freigabe',
			'event_rott_fee' => 'Rott-Beitrag',
			'access_rott_user' => 'Rott-Benutzer',
			'access_officer_user' => 'Offizier-Gesamt',
			'access_shooting_user' => 'Schießstand-Benutzer',
			'rottpokal_entry' => 'Rottpokal-Schütze',
			'rottpokal_shot' => 'Rottpokal-Schuss',
			default => $entityType,
		};
	}

	private function actionLabel(string $action): string
	{
		return match ($action) {
			'create' => 'angelegt',
			'update' => 'geändert',
			'delete' => 'gelöscht',
			'honors_update' => 'Jubiläen geändert',
			'live_approval' => 'Live-Freigabe geändert',
			'flags_update' => 'Markierung geändert',
			'reset_test' => 'Testbestand zurückgesetzt',
			'revert' => 'widerrufen',
			default => $action,
		};
	}

	private function personNameFromAudit(object $item): string
	{
		$after = $this->decode($item->after_json ?? null);
		$before = $this->decode($item->before_json ?? null);
		$source = $after ?: $before;

		if (!$source) {
			return '';
		}

		return trim((string) ($source->firstname ?? '') . ' ' . (string) ($source->lastname ?? ''));
	}
}
