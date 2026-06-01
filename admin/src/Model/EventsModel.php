<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class EventsModel extends BaseDatabaseModel
{
	public function getItems(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->order($db->quoteName('calendar_year') . ' DESC')
			->order($db->quoteName('operation_mode') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	public function getActiveItem(): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('is_active') . ' = 1')
			->order($db->quoteName('calendar_year') . ' DESC');
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	public function getItem(int $eventYear): ?object
	{
		return $this->loadEvent($eventYear);
	}

	public function getCompetitions(): array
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

	public function getRottOptions(): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	public function getEventCompetitionModes(?int $eventYear = null): array
	{
		$eventYear = $eventYear ?: $this->getDisplayEventYear();

		if (!$eventYear) {
			return [];
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_event_competitions'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObjectList('competition_code') ?: [];
	}

	public function getEventRottFees(?int $eventYear = null): array
	{
		$eventYear = $eventYear ?: $this->getDisplayEventYear();

		if (!$eventYear) {
			return [];
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_event_rott_fees'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObjectList('rott_id') ?: [];
	}

	public function getDisplayEventYear(): int
	{
		$active = $this->getActiveItem();

		if ($active) {
			return (int) $active->event_year;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('MAX(' . $db->quoteName('event_year') . ')')
			->from($db->quoteName('#__schiebenscheeten_events'));
		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	public function saveEvent(array $data): int
	{
		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$calendarYear = (int) ($data['calendar_year'] ?? ($data['event_year'] ?? 0));
		$originalEventYear = (int) ($data['original_event_year'] ?? 0);

		if ($calendarYear > 9000) {
			$calendarYear -= 9000;
		}

		if ($calendarYear < 1999 || $calendarYear > 2100) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_EVENT'));
		}

		$mode = $this->normaliseMode((string) ($data['operation_mode'] ?? 'live'));
		$eventYear = $this->technicalEventYear($calendarYear, $mode);
		$now = Factory::getDate()->toSql();
		$original = $originalEventYear > 0 ? $this->loadEvent($originalEventYear) : null;
		$target = $this->loadEvent($eventYear);

		if ($original && $originalEventYear !== $eventYear && $target) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_EVENT_EXISTS'));
		}

		$existing = $original ?: $target;
		$title = trim((string) ($data['title'] ?? ''));

		if ($title === '') {
			$title = ($mode === 'test' ? 'Testbestand ' : 'Echtbetrieb ') . $calendarYear;
		}

		$event = (object) [
			'event_year' => $eventYear,
			'calendar_year' => $calendarYear,
			'operation_mode' => $mode,
			'title' => $title,
			'pfingstdienstag' => $this->dateOrNull($data['pfingstdienstag'] ?? ''),
			'main_fee' => $this->money($data['main_fee'] ?? 0),
			'afterparty_date' => $this->dateOrNull($data['afterparty_date'] ?? ''),
			'afterparty_fee' => $this->money($data['afterparty_fee'] ?? 0),
			'is_active' => !empty($data['is_active']) ? 1 : 0,
			'registration_open' => !empty($data['registration_open']) ? 1 : 0,
			'shooting_open' => !empty($data['shooting_open']) ? 1 : 0,
			'afterparty_open' => !empty($data['afterparty_open']) ? 1 : 0,
			'live_public' => !empty($data['live_public']) ? 1 : 0,
			'live_auto_refresh' => !empty($data['live_auto_refresh']) ? 1 : 0,
			'live_refresh_seconds' => 10,
			'archive_public' => !empty($data['archive_public']) ? 1 : 0,
			'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
			'created' => $existing->created ?? $now,
			'created_by' => (int) ($existing->created_by ?? $user->id),
			'modified' => $existing ? $now : null,
			'modified_by' => $existing ? (int) $user->id : 0,
		];

		$db->transactionStart();

		try {
			if (!empty($event->is_active)) {
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_events'))
					->set($db->quoteName('is_active') . ' = 0')
					->where($db->quoteName('event_year') . ' <> ' . (int) $eventYear);
				$db->setQuery($query);
				$db->execute();
			}

			if ($existing) {
				$this->updateEvent($event, $original ? $originalEventYear : $eventYear);
			} else {
				$db->insertObject('#__schiebenscheeten_events', $event);
				$this->cloneOfficersFromPreviousEvent($eventYear);
			}

			$this->syncRegistrationFee($eventYear, (float) $event->main_fee);
			$this->saveEventCompetitions($eventYear, (array) ($data['competition_live_mode'] ?? []));
			$this->saveEventRottFees($eventYear, (array) ($data['afterparty_fee_rott'] ?? []), (float) $event->afterparty_fee);
			$this->audit('event', $eventYear, $existing ? 'update' : 'create', $existing, $this->loadEvent($eventYear), $eventYear, (int) $user->id);
			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}

		return $eventYear;
	}

	public function deleteEvent(int $eventYear): void
	{
		if ($eventYear <= 0) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_EVENT'));
		}

		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$event = $this->loadEvent($eventYear);

		if (!$event) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_EVENT_NOT_FOUND'));
		}

		$db->transactionStart();

		try {
			$this->deleteBySubquery(
				'#__schiebenscheeten_shooting_shots',
				'entry_id',
				'#__schiebenscheeten_shooting_entries',
				'id',
				'event_year',
				$eventYear
			);
			$this->deleteBySubquery(
				'#__schiebenscheeten_rottpokal_shots',
				'entry_id',
				'#__schiebenscheeten_rottpokal_entries',
				'id',
				'event_year',
				$eventYear
			);
			$this->deleteBySubquery(
				'#__schiebenscheeten_import_warnings',
				'import_id',
				'#__schiebenscheeten_imports',
				'id',
				'event_year',
				$eventYear
			);
			$this->deleteWhere('#__schiebenscheeten_shooting_entries', 'event_year', $eventYear);
			$this->deleteWhere('#__schiebenscheeten_rottpokal_entries', 'event_year', $eventYear);
			$this->deleteWhere('#__schiebenscheeten_afterparty_registrations', 'event_year', $eventYear);
			$this->deleteWhere('#__schiebenscheeten_registrations', 'event_year', $eventYear);
			$this->deleteWhere('#__schiebenscheeten_event_competitions', 'event_year', $eventYear);
			$this->deleteWhere('#__schiebenscheeten_event_rott_fees', 'event_year', $eventYear);
			$this->deleteWhere('#__schiebenscheeten_imports', 'event_year', $eventYear);
			$this->deleteWhere('#__schiebenscheeten_event_officers', 'event_year', $eventYear);
			$this->audit('event', $eventYear, 'delete', $event, null, $eventYear, (int) $user->id);
			$this->deleteWhere('#__schiebenscheeten_events', 'event_year', $eventYear);

			if (!empty($event->is_active)) {
				$this->activateFallbackEvent();
			}

			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	public function resetTestEvent(int $eventYear): void
	{
		if ($eventYear <= 0) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_EVENT'));
		}

		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$event = $this->loadEvent($eventYear);

		if (!$event) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_EVENT_NOT_FOUND'));
		}

		if ((string) $event->operation_mode !== 'test') {
			throw new \RuntimeException('Nur Testbestände können zurückgesetzt werden.');
		}

		$db->transactionStart();

		try {
			$this->deleteMarchHistoryForRegistrations($eventYear);
			$this->deleteRuntimeEventData($eventYear);
			$this->deleteWhere('#__schiebenscheeten_participants', 'test_event_year', $eventYear);
			$this->audit('event', $eventYear, 'reset_test', $event, $this->loadEvent($eventYear), $eventYear, (int) $user->id);
			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	private function updateEvent(object $event, int $originalEventYear): void
	{
		$db = $this->getDatabase();

		if ((int) $event->event_year === $originalEventYear) {
			$db->updateObject('#__schiebenscheeten_events', $event, 'event_year');

			return;
		}

		$nullable = static fn($value): string => $value === null || $value === '' ? 'NULL' : $db->quote((string) $value);
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_events'))
			->set($db->quoteName('event_year') . ' = ' . (int) $event->event_year)
			->set($db->quoteName('calendar_year') . ' = ' . (int) $event->calendar_year)
			->set($db->quoteName('operation_mode') . ' = ' . $db->quote((string) $event->operation_mode))
			->set($db->quoteName('title') . ' = ' . $db->quote((string) $event->title))
			->set($db->quoteName('pfingstdienstag') . ' = ' . $nullable($event->pfingstdienstag))
			->set($db->quoteName('main_fee') . ' = ' . (float) $event->main_fee)
			->set($db->quoteName('afterparty_date') . ' = ' . $nullable($event->afterparty_date))
			->set($db->quoteName('afterparty_fee') . ' = ' . (float) $event->afterparty_fee)
			->set($db->quoteName('is_active') . ' = ' . (int) $event->is_active)
			->set($db->quoteName('registration_open') . ' = ' . (int) $event->registration_open)
			->set($db->quoteName('shooting_open') . ' = ' . (int) $event->shooting_open)
			->set($db->quoteName('afterparty_open') . ' = ' . (int) $event->afterparty_open)
			->set($db->quoteName('live_public') . ' = ' . (int) $event->live_public)
			->set($db->quoteName('live_auto_refresh') . ' = ' . (int) $event->live_auto_refresh)
			->set($db->quoteName('live_refresh_seconds') . ' = ' . (int) $event->live_refresh_seconds)
			->set($db->quoteName('archive_public') . ' = ' . (int) $event->archive_public)
			->set($db->quoteName('notes') . ' = ' . $nullable($event->notes))
			->set($db->quoteName('created') . ' = ' . $db->quote((string) $event->created))
			->set($db->quoteName('created_by') . ' = ' . (int) $event->created_by)
			->set($db->quoteName('modified') . ' = ' . $nullable($event->modified))
			->set($db->quoteName('modified_by') . ' = ' . (int) $event->modified_by)
			->where($db->quoteName('event_year') . ' = ' . (int) $originalEventYear);
		$db->setQuery($query);
		$db->execute();
	}

	private function deleteWhere(string $table, string $field, int $value): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->delete($db->quoteName($table))
			->where($db->quoteName($field) . ' = ' . (int) $value);
		$db->setQuery($query);
		$db->execute();
	}

	private function deleteBySubquery(string $table, string $field, string $sourceTable, string $sourceField, string $sourceWhereField, int $sourceWhereValue): void
	{
		$db = $this->getDatabase();
		$subquery = $db->getQuery(true)
			->select($db->quoteName($sourceField))
			->from($db->quoteName($sourceTable))
			->where($db->quoteName($sourceWhereField) . ' = ' . (int) $sourceWhereValue);
		$query = $db->getQuery(true)
			->delete($db->quoteName($table))
			->where($db->quoteName($field) . ' IN (' . $subquery . ')');
		$db->setQuery($query);
		$db->execute();
	}

	private function deleteRuntimeEventData(int $eventYear): void
	{
		$this->deleteBySubquery(
			'#__schiebenscheeten_shooting_shots',
			'entry_id',
			'#__schiebenscheeten_shooting_entries',
			'id',
			'event_year',
			$eventYear
		);
		$this->deleteBySubquery(
			'#__schiebenscheeten_rottpokal_shots',
			'entry_id',
			'#__schiebenscheeten_rottpokal_entries',
			'id',
			'event_year',
			$eventYear
		);
		$this->deleteBySubquery(
			'#__schiebenscheeten_import_warnings',
			'import_id',
			'#__schiebenscheeten_imports',
			'id',
			'event_year',
			$eventYear
		);
		$this->deleteWhere('#__schiebenscheeten_shooting_entries', 'event_year', $eventYear);
		$this->deleteWhere('#__schiebenscheeten_rottpokal_entries', 'event_year', $eventYear);
		$this->deleteWhere('#__schiebenscheeten_afterparty_registrations', 'event_year', $eventYear);
		$this->deleteWhere('#__schiebenscheeten_registrations', 'event_year', $eventYear);
		$this->deleteWhere('#__schiebenscheeten_imports', 'event_year', $eventYear);
	}

	private function deleteMarchHistoryForRegistrations(int $eventYear): void
	{
		$db = $this->getDatabase();
		$query = 'DELETE mh FROM ' . $db->quoteName('#__schiebenscheeten_march_history') . ' AS mh'
			. ' INNER JOIN ' . $db->quoteName('#__schiebenscheeten_registrations') . ' AS reg'
			. ' ON mh.' . $db->quoteName('source_key') . ' = CONCAT(' . $db->quote('registration:') . ', reg.' . $db->quoteName('id') . ')'
			. ' WHERE reg.' . $db->quoteName('event_year') . ' = ' . (int) $eventYear
			. ' AND mh.' . $db->quoteName('source') . ' = ' . $db->quote('registration');
		$db->setQuery($query);
		$db->execute();
	}

	private function activateFallbackEvent(): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName('event_year'))
			->from($db->quoteName('#__schiebenscheeten_events'))
			->order($db->quoteName('calendar_year') . ' DESC')
			->order($db->quoteName('operation_mode') . ' ASC');
		$db->setQuery($query, 0, 1);
		$fallbackEventYear = (int) $db->loadResult();

		if ($fallbackEventYear <= 0) {
			return;
		}

		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_events'))
			->set($db->quoteName('is_active') . ' = CASE WHEN ' . $db->quoteName('event_year') . ' = ' . $fallbackEventYear . ' THEN 1 ELSE 0 END');
		$db->setQuery($query);
		$db->execute();
	}

	private function saveEventCompetitions(int $eventYear, array $modes): void
	{
		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$validModes = ['hidden', 'instant', 'approved'];

		foreach ($this->getCompetitions() as $competition) {
			$before = $this->loadEventCompetition($eventYear, (string) $competition->code);
			$mode = (string) ($modes[$competition->code] ?? 'hidden');

			if (!in_array($mode, $validModes, true)) {
				$mode = 'hidden';
			}

			$item = (object) [
				'event_year' => $eventYear,
				'competition_code' => $competition->code,
				'live_mode' => $mode,
				'shooting_open' => 1,
				'archive_public' => 0,
			];

			if ($this->eventCompetitionExists($eventYear, $competition->code)) {
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_event_competitions'))
					->set($db->quoteName('live_mode') . ' = ' . $db->quote($item->live_mode))
					->set($db->quoteName('shooting_open') . ' = ' . (int) $item->shooting_open)
					->set($db->quoteName('archive_public') . ' = ' . (int) $item->archive_public)
					->where($db->quoteName('event_year') . ' = ' . (int) $item->event_year)
					->where($db->quoteName('competition_code') . ' = ' . $db->quote($item->competition_code));
				$db->setQuery($query);
				$db->execute();
			} else {
				$db->insertObject('#__schiebenscheeten_event_competitions', $item);
			}
			$after = $this->loadEventCompetition($eventYear, (string) $competition->code);

			if ($this->hasChanged($before, $after)) {
				$this->audit('event_competition', null, $before ? 'update' : 'create', $before, $after, $eventYear, (int) $user->id);
			}
		}
	}

	private function syncRegistrationFee(int $eventYear, float $mainFee): void
	{
		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$now = Factory::getDate()->toSql();
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_registrations'))
			->set($db->quoteName('main_fee') . ' = ' . $mainFee)
			->set($db->quoteName('modified') . ' = ' . $db->quote($now))
			->set($db->quoteName('modified_by') . ' = ' . (int) $user->id)
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);
		$db->execute();
	}

	private function saveEventRottFees(int $eventYear, array $fees, float $fallbackFee): void
	{
		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$now = Factory::getDate()->toSql();

		foreach ($this->getRottOptions() as $rott) {
			$rottId = (int) $rott->id;
			$before = $this->loadEventRottFee($eventYear, $rottId);
			$rawFee = $fees[$rottId] ?? $fees[(string) $rottId] ?? null;
			$fee = $rawFee === null || trim((string) $rawFee) === '' ? $fallbackFee : $this->money($rawFee);

			$item = (object) [
				'event_year' => $eventYear,
				'rott_id' => $rottId,
				'afterparty_fee' => $fee,
			];

			if ($this->eventRottFeeExists($eventYear, $rottId)) {
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_event_rott_fees'))
					->set($db->quoteName('afterparty_fee') . ' = ' . (float) $item->afterparty_fee)
					->where($db->quoteName('event_year') . ' = ' . (int) $item->event_year)
					->where($db->quoteName('rott_id') . ' = ' . (int) $item->rott_id);
				$db->setQuery($query);
				$db->execute();
			} else {
				$db->insertObject('#__schiebenscheeten_event_rott_fees', $item);
			}
			$after = $this->loadEventRottFee($eventYear, $rottId);

			if ($this->hasChanged($before, $after)) {
				$this->audit('event_rott_fee', $rottId, $before ? 'update' : 'create', $before, $after, $eventYear, (int) $user->id);
			}

			$query = $db->getQuery(true)
				->update($db->quoteName('#__schiebenscheeten_afterparty_registrations'))
				->set($db->quoteName('amount') . ' = ' . (float) $item->afterparty_fee)
				->set($db->quoteName('modified') . ' = ' . $db->quote($now))
				->set($db->quoteName('modified_by') . ' = ' . (int) $user->id)
				->where($db->quoteName('event_year') . ' = ' . (int) $item->event_year)
				->where($db->quoteName('rott_id') . ' = ' . (int) $item->rott_id);
			$db->setQuery($query);
			$db->execute();
		}
	}

	private function loadEvent(int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function loadEventCompetition(int $eventYear, string $competitionCode): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_event_competitions'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('competition_code') . ' = ' . $db->quote($competitionCode));
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function loadEventRottFee(int $eventYear, int $rottId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_event_rott_fees'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function hasChanged(?object $before, ?object $after): bool
	{
		return json_encode($before, JSON_UNESCAPED_UNICODE) !== json_encode($after, JSON_UNESCAPED_UNICODE);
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

	private function eventCompetitionExists(int $eventYear, string $competitionCode): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_event_competitions'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('competition_code') . ' = ' . $db->quote($competitionCode));
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function eventRottFeeExists(int $eventYear, int $rottId): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_event_rott_fees'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function technicalEventYear(int $calendarYear, string $mode): int
	{
		return $mode === 'test' ? 9000 + $calendarYear : $calendarYear;
	}

	private function normaliseMode(string $mode): string
	{
		return in_array($mode, ['live', 'test'], true) ? $mode : 'live';
	}

	private function dateOrNull(mixed $value): ?string
	{
		$value = trim((string) $value);

		return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : null;
	}

	private function money(mixed $value): float
	{
		return (float) str_replace(',', '.', (string) $value);
	}

	private function cloneOfficersFromPreviousEvent(int $eventYear): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' < ' . (int) $eventYear)
			->order($db->quoteName('event_year') . ' DESC');
		$db->setQuery($query, 0, 1);
		$prevEvent = $db->loadObject();
		
		if (!$prevEvent) {
			return;
		}
		
		$prevYear = (int) $prevEvent->event_year;
		
		$query = 'INSERT INTO ' . $db->quoteName('#__schiebenscheeten_event_officers') . ' (' 
			. $db->quoteName('event_year') . ', ' 
			. $db->quoteName('participant_id') . ', ' 
			. $db->quoteName('status_code') . ', ' 
			. $db->quoteName('officer_order') . ', ' 
			. $db->quoteName('officer_rank_title') . ') '
			. 'SELECT ' . (int) $eventYear . ', '
			. $db->quoteName('participant_id') . ', '
			. $db->quoteName('status_code') . ', '
			. $db->quoteName('officer_order') . ', '
			. $db->quoteName('officer_rank_title') . ' '
			. 'FROM ' . $db->quoteName('#__schiebenscheeten_event_officers') . ' '
			. 'WHERE ' . $db->quoteName('event_year') . ' = ' . $prevYear;
			
		$db->setQuery($query);
		$db->execute();
		
		$updateQuery = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_events'))
			->set($db->quoteName('tambour_participant_id') . ' = ' . ($prevEvent->tambour_participant_id ? (int)$prevEvent->tambour_participant_id : 'NULL'))
			->set($db->quoteName('magistrat_direktor_id') . ' = ' . ($prevEvent->magistrat_direktor_id ? (int)$prevEvent->magistrat_direktor_id : 'NULL'))
			->set($db->quoteName('magistrat_buergermeister_id') . ' = ' . ($prevEvent->magistrat_buergermeister_id ? (int)$prevEvent->magistrat_buergermeister_id : 'NULL'))
			->set($db->quoteName('magistrat_stelv_buergermeister_id') . ' = ' . ($prevEvent->magistrat_stelv_buergermeister_id ? (int)$prevEvent->magistrat_stelv_buergermeister_id : 'NULL'))
			->set($db->quoteName('magistrat_magistrat_id') . ' = ' . ($prevEvent->magistrat_magistrat_id ? (int)$prevEvent->magistrat_magistrat_id : 'NULL'))
			->where($db->quoteName('event_year') . ' = ' . (int)$eventYear);
			
		$db->setQuery($updateQuery)->execute();
	}
}
