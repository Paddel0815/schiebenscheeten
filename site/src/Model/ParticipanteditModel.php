<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\EligibilityService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\ParticipantTestScopeService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class ParticipanteditModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$id = Factory::getApplication()->input->getInt('id', 0);
		$participant = $id > 0 ? $this->getParticipant($id) : null;

		if (!$participant) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$activeEvent = $access->getActiveEvent();
		$testScope = ParticipantTestScopeService::create();

		if ($activeEvent && $testScope->isTestEvent($activeEvent)) {
			$participant = $testScope->resolveParticipantForWrite($participant, $activeEvent, (int) $user->id);
		}

		$rights = $this->resolveRights($access, $user, (int) $participant->id);

		if (!$rights['can_view']) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		return [
			'participant' => $participant,
			'history' => $this->getHistory((int) $participant->id),
			'registrations' => $this->getRegistrations((int) $participant->id),
			'current_registration' => $activeEvent ? $this->getCurrentRegistration((int) $participant->id, (int) $activeEvent->event_year) : null,
			'active_event' => $activeEvent,
			'rotts' => $this->getRottOptions(),
			'user_rott_id' => $rights['user_rott_id'],
			'can_all' => $rights['can_all'],
			'can_edit_core' => $rights['can_edit_core'],
			'can_edit_honors' => $rights['can_edit_honors'],
			'can_edit_history' => $rights['can_edit_history'],
		];
	}

	public function savePerson(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$participantId = (int) ($data['participant_id'] ?? 0);
		$participant = $participantId > 0 ? $this->getParticipant($participantId) : null;

		if (!$participant) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$activeEvent = $access->getActiveEvent();
		$testScope = ParticipantTestScopeService::create();

		if ($activeEvent && $testScope->isTestEvent($activeEvent)) {
			$participant = $testScope->resolveParticipantForWrite($participant, $activeEvent, (int) $user->id);
			$participantId = (int) $participant->id;
		}

		$rights = $this->resolveRights($access, $user, $participantId);
		$scope = (string) ($data['scope'] ?? 'core');

		if ($scope === 'honors') {
			if (!$rights['can_edit_honors']) {
				throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
			}

			$this->saveHonors($participant, $data, (int) $user->id);
			return;
		}

		if (!$rights['can_edit_core']) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$this->saveCore($participant, $data, $rights, (int) $user->id, $activeEvent);
	}

	public function saveHistory(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$participantId = (int) ($data['participant_id'] ?? 0);
		$participant = $participantId > 0 ? $this->getParticipant($participantId) : null;

		if (!$participant) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$activeEvent = $access->getActiveEvent();
		$testScope = ParticipantTestScopeService::create();

		if ($activeEvent && $testScope->isTestEvent($activeEvent)) {
			$participant = $testScope->resolveParticipantForWrite($participant, $activeEvent, (int) $user->id);
			$participantId = (int) $participant->id;
		}

		$rights = $this->resolveRights($access, $user, $participantId);

		if (!$rights['can_edit_history']) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$db = $this->getDatabase();
		$historyId = (int) ($data['history_id'] ?? 0);
		$history = $historyId > 0 ? $this->getHistoryItem($historyId) : null;
		$year = $this->intOrNull($data['marched_year'] ?? '');
		$rottId = $history ? (int) $history->rott_id : $this->resolveHistoryRottId($participant, $rights);

		if (!$year || $year < 1800 || $year > 2200 || $rottId <= 0) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		if ($history && (int) $history->participant_id !== $participantId) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		if ($history && (string) $history->source === 'registration') {
			throw new \RuntimeException('Dieser Eintrag stammt aus einer Einschreibung. Bitte die Einschreibung korrigieren.');
		}

		if ($this->historyYearExists($participantId, $year, $historyId)) {
			throw new \RuntimeException('Dieses Ausmarschjahr ist bereits vorhanden.');
		}

		$now = Factory::getDate()->toSql();
		$before = $history ? clone $history : null;

		if ($history) {
			$history->marched_year = $year;
			$history->rott_id = $rottId;
			$history->modified = $now;
			$history->modified_by = (int) $user->id;
			$db->updateObject('#__schiebenscheeten_march_history', $history, 'id');
			$this->audit('march_history', (int) $history->id, 'update', $before, $history, null, (int) $user->id);
		} else {
			$history = (object) [
				'participant_id' => $participantId,
				'marched_year' => $year,
				'rott_id' => $rottId,
				'source' => 'manual',
				'source_key' => 'manual:participant:' . $participantId . ':' . $year . ':' . $rottId,
				'created' => $now,
				'created_by' => (int) $user->id,
			];
			$db->insertObject('#__schiebenscheeten_march_history', $history, 'id');
			$this->audit('march_history', (int) $history->id, 'create', null, $history, null, (int) $user->id);
		}

	}

	public function deleteHistory(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$historyId = (int) ($data['history_id'] ?? 0);
		$history = $historyId > 0 ? $this->getHistoryItem($historyId) : null;

		if (!$history) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$activeEvent = $access->getActiveEvent();
		$testScope = ParticipantTestScopeService::create();

		if ($activeEvent && $testScope->isTestEvent($activeEvent)) {
			$participant = $this->getParticipant((int) $history->participant_id);

			if ($participant) {
				$shadowParticipant = $testScope->resolveParticipantForWrite($participant, $activeEvent, (int) $user->id);

				if ((int) $shadowParticipant->id !== (int) $history->participant_id) {
					$history = $this->getHistoryByParticipantYearRott((int) $shadowParticipant->id, (int) $history->marched_year, (int) $history->rott_id) ?: $history;
				}
			}
		}

		$rights = $this->resolveRights($access, $user, (int) $history->participant_id);

		if (!$rights['can_edit_history']) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		if ($this->historyYearHasRegistration((int) $history->participant_id, (int) $history->marched_year)) {
			throw new \RuntimeException('Dieser Eintrag stammt aus einer Einschreibung. Bitte die Einschreibung entfernen oder korrigieren.');
		}

		$db = $this->getDatabase();
		$db->setQuery(
			$db->getQuery(true)
				->delete($db->quoteName('#__schiebenscheeten_march_history'))
				->where($db->quoteName('participant_id') . ' = ' . (int) $history->participant_id)
				->where($db->quoteName('marched_year') . ' = ' . (int) $history->marched_year)
		);
		$db->execute();
		$this->audit('march_history', (int) $history->id, 'delete', $history, null, null, (int) $user->id);
	}

	private function saveCore(object $participant, array $data, array $rights, int $userId, ?object $activeEvent): void
	{
		$firstname = trim((string) ($data['firstname'] ?? ''));
		$lastname = trim((string) ($data['lastname'] ?? ''));

		if ($firstname === '' || $lastname === '') {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		$birthDate = $this->dateOrNull($data['birth_date'] ?? '');
		$birthYear = $this->intOrNull($data['birth_year'] ?? '');

		if (!$birthYear && $birthDate) {
			$birthYear = (int) substr($birthDate, 0, 4);
		}

		$rottId = $rights['can_all']
			? $this->intOrNull($data['current_rott_id'] ?? '')
			: ((int) ($data['current_rott_id'] ?? 0) === (int) $rights['user_rott_id'] ? (int) $rights['user_rott_id'] : (int) ($participant->current_rott_id ?? 0));

		$before = clone $participant;
		$item = (object) [
			'id' => (int) $participant->id,
			'firstname' => $firstname,
			'lastname' => $lastname,
			'birth_date' => $birthDate,
			'birth_year' => $birthYear,
			'marched_since_year' => $this->normalizeMarchSinceYear($data['marched_since_year'] ?? ''),
			'city' => trim((string) ($data['city'] ?? '')),
			'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
			'email' => trim((string) ($data['email'] ?? '')) ?: null,
			'current_rott_id' => $rottId ?: null,
			'status_code' => $this->normalizeStatusCode($data['status_code'] ?? 'B'),
			'is_former_king' => !empty($data['is_former_king']) ? 1 : 0,
			'king_year' => $this->intOrNull($data['king_year'] ?? ''),
			'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => $userId,
		];
		$item->household_confirmed = (!empty($data['household_confirmed']) || $this->isHouseholdCompetitionCandidate($item, $activeEvent)) ? 1 : 0;

		if ($rights['can_all']) {
			$item->is_deceased = !empty($data['is_deceased']) ? 1 : 0;
		}

		$db = $this->getDatabase();
		$db->updateObject('#__schiebenscheeten_participants', $item, 'id');

		$after = $this->getParticipant((int) $item->id) ?: $item;
		$this->audit('participant', (int) $item->id, 'update', $before, $after, null, $userId);
	}

	private function saveHonors(object $participant, array $data, int $userId): void
	{
		$before = clone $participant;
		$item = (object) [
			'id' => (int) $participant->id,
			'anniversary_40' => $this->intOrNull($data['anniversary_40'] ?? ''),
			'anniversary_50' => $this->intOrNull($data['anniversary_50'] ?? ''),
			'anniversary_60' => $this->intOrNull($data['anniversary_60'] ?? ''),
			'anniversary_70' => $this->intOrNull($data['anniversary_70'] ?? ''),
			'honors' => trim((string) ($data['honors'] ?? '')) ?: null,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => $userId,
		];

		$db = $this->getDatabase();
		$db->updateObject('#__schiebenscheeten_participants', $item, 'id');
		$after = $this->getParticipant((int) $item->id) ?: $item;
		$this->audit('participant', (int) $item->id, 'honors_update', $before, $after, null, $userId);
	}

	private function resolveRights(AccessService $access, object $user, int $participantId): array
	{
		$canAll = $access->canViewAll($user);
		$userRottId = (int) ($access->getUserRottId($user) ?? 0);
		$belongsToUserRott = $userRottId > 0 && $this->participantBelongsToRott($participantId, $userRottId);
		$canRegister = $access->canRegister($user);
		$canViewRott = $access->canViewRott($user);
		$canRottOfficer = $access->hasRottRole('officer_rott', $user);
		$canEditHonors = $access->canEditHonors($user);

		return [
			'user_rott_id' => $userRottId,
			'can_all' => $canAll,
			'can_view' => $canAll || (($canRegister || $canViewRott || $canRottOfficer) && $belongsToUserRott),
			'can_edit_core' => $canAll || ($canRegister && $belongsToUserRott),
			'can_edit_honors' => $canAll || ($canEditHonors && $belongsToUserRott),
			'can_edit_history' => $canAll || (($canRegister || $canEditHonors) && $belongsToUserRott),
		];
	}

	private function getParticipant(int $id): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'p.*',
				'r.title AS current_rott_title',
				'(SELECT COUNT(DISTINCT ' . $db->quoteName('mhc.marched_year') . ') FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhc') . ' WHERE mhc.participant_id = p.id) AS marched_year_count',
				'(SELECT GROUP_CONCAT(DISTINCT ' . $db->quoteName('mhy.marched_year') . ' ORDER BY ' . $db->quoteName('mhy.marched_year') . ' SEPARATOR ", ") FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhy') . ' WHERE mhy.participant_id = p.id) AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = p.current_rott_id')
			->where($db->quoteName('p.id') . ' = ' . (int) $id);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getHistory(int $participantId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'MIN(' . $db->quoteName('mh.id') . ') AS id',
				$db->quoteName('mh.participant_id'),
				$db->quoteName('mh.marched_year'),
				'MIN(' . $db->quoteName('mh.rott_id') . ') AS rott_id',
				'MAX(CASE WHEN ' . $db->quoteName('mh.source') . ' = ' . $db->quote('registration') . ' THEN 1 ELSE 0 END) AS has_registration',
				'COUNT(*) AS history_row_count',
			])
			->from($db->quoteName('#__schiebenscheeten_march_history', 'mh'))
			->where($db->quoteName('mh.participant_id') . ' = ' . (int) $participantId)
			->group($db->quoteName(['mh.participant_id', 'mh.marched_year']))
			->order($db->quoteName('mh.marched_year') . ' DESC')
			->order($db->quoteName('id') . ' ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getHistoryItem(int $historyId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('id') . ' = ' . (int) $historyId);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getHistoryByParticipantYearRott(int $participantId, int $year, int $rottId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('marched_year') . ' = ' . (int) $year)
			->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function getCurrentRegistration(int $participantId, int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'reg.*',
				'r.title AS rott_title',
				'c.title AS competition_title',
				'c.short_title AS competition_short_title',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = reg.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = reg.competition_code')
			->where($db->quoteName('reg.participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('reg.event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getRegistrations(int $participantId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'reg.id',
				'reg.event_year',
				'reg.rott_id',
				'reg.competition_code',
				'reg.checked_in_at',
				'r.title AS rott_title',
				'c.short_title AS competition_short_title',
				'c.title AS competition_title',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = reg.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = reg.competition_code')
			->where($db->quoteName('reg.participant_id') . ' = ' . (int) $participantId)
			->order($db->quoteName('reg.event_year') . ' DESC');
		$db->setQuery($query, 0, 20);

		return $db->loadObjectList() ?: [];
	}

	private function hasCompetition(int $participantId, string $competitionCode): bool
	{
		if ($participantId <= 0 || $competitionCode === '') {
			return false;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_registrations'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('competition_code') . ' = ' . $db->quote($competitionCode));
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function isHouseholdCompetitionCandidate(object $participant, ?object $event): bool
	{
		if (!empty($participant->is_former_king) || !empty($participant->king_year)) {
			return true;
		}

		if ($this->hasCompetition((int) $participant->id, '1') || $this->hasCompetition((int) $participant->id, '2')) {
			return true;
		}

		if (!$event) {
			return false;
		}

		return in_array((new EligibilityService())->suggestCompetition($participant, $event), ['1', '2'], true);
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

	private function participantBelongsToRott(int $participantId, int $rottId): bool
	{
		if ($rottId <= 0) {
			return false;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->where($db->quoteName('p.id') . ' = ' . (int) $participantId)
			->where(
				'(' . $db->quoteName('p.current_rott_id') . ' = ' . (int) $rottId
				. ' OR EXISTS (SELECT 1 FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mh') . ' WHERE mh.participant_id = p.id AND mh.rott_id = ' . (int) $rottId . ')'
				. ' OR EXISTS (SELECT 1 FROM ' . $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' WHERE reg.participant_id = p.id AND reg.rott_id = ' . (int) $rottId . ')'
				. ')'
			);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function historyYearExists(int $participantId, int $year, int $exceptId = 0): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('marched_year') . ' = ' . (int) $year);

		if ($exceptId > 0) {
			$query->where($db->quoteName('id') . ' <> ' . (int) $exceptId);
		}

		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function historyYearHasRegistration(int $participantId, int $year): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('marched_year') . ' = ' . (int) $year)
			->where($db->quoteName('source') . ' = ' . $db->quote('registration'));
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function resolveHistoryRottId(object $participant, array $rights): int
	{
		$currentRottId = (int) ($participant->current_rott_id ?? 0);

		if ($currentRottId > 0) {
			return $currentRottId;
		}

		if ((int) $rights['user_rott_id'] > 0) {
			return (int) $rights['user_rott_id'];
		}

		$rotts = $this->getRottOptions();

		if (!$rotts) {
			return 0;
		}

		return (int) array_key_first($rotts);
	}

	private function normalizeStatusCode(mixed $value): string
	{
		$code = strtoupper(trim((string) $value));

		if (!in_array($code, ['B', 'K', 'O'], true)) {
			throw new \RuntimeException('Bitte Stand auswählen: Offizier, Korporal oder Bürgerschütze.');
		}

		return $code;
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

	private function audit(string $entityType, ?int $entityId, string $action, ?object $before, ?object $after, ?int $eventYear, int $userId): void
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
