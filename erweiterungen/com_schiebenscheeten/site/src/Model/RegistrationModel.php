<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\EligibilityService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\ParticipantTestScopeService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class RegistrationModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$db = $this->getDatabase();
		$access = AccessService::create();
		$user = $access->requireUser();
		$event = $access->getActiveEvent();
		$rottId = $access->getUserRottId($user);
		$search = trim(Factory::getApplication()->input->getString('q', ''));

		return [
			'user' => $user,
			'event' => $event,
			'is_open' => $event ? (int) $event->registration_open === 1 : false,
			'rott' => $rottId ? $this->getRott($rottId) : null,
			'rott_stats' => $this->getRottRegistrationStats($event, $rottId),
			'participants' => $event && $search !== '' ? $this->searchParticipants($search, $event, $rottId) : [],
			'competitions' => $this->getCompetitions(),
			'search' => $search,
			'is_admin' => $access->isAdmin($user),
		];
	}

	public function checkIn(array $data): void
	{
		$db = $this->getDatabase();
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();

		if ((int) $event->registration_open !== 1) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_REGISTRATION'));
		}

		$rottId = $access->requireRott($user);
		$scope = ParticipantTestScopeService::create();
		$participant = $this->getOrCreateParticipant($data, $event);
		$competitionCode = (string) ($data['competition_code'] ?? '');
		$householdConfirmed = !empty($data['household_confirmed']) || in_array($competitionCode, ['1', '2'], true);
		$eligibility = new EligibilityService();

		if (!$eligibility->validateCompetition($participant, $event, $competitionCode, $householdConfirmed)) {
			throw new \RuntimeException($this->invalidCompetitionMessage($participant, $event, $competitionCode, $householdConfirmed, $eligibility));
		}

		if ($this->isAlreadyRegistered((int) $participant->id, (int) $event->event_year)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ALREADY_REGISTERED'));
		}

		$now = Factory::getDate()->toSql();
		$registration = (object) [
			'event_year' => (int) $event->event_year,
			'participant_id' => (int) $participant->id,
			'rott_id' => $rottId,
			'competition_code' => $competitionCode,
			'main_fee' => (float) $event->main_fee,
			'donation_amount' => $this->money($data['donation_amount'] ?? 0),
			'wristband_color' => $eligibility->wristbandColor($participant, $event),
			'marched_out' => 1,
			'eligibility_checked' => 1,
			'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
			'checked_in_at' => $now,
			'checked_in_by' => (int) $user->id,
			'created' => $now,
			'created_by' => (int) $user->id,
		];

		$db->transactionStart();

		try {
			$db->insertObject('#__schiebenscheeten_registrations', $registration, 'id');
			$this->ensureMarchHistory((int) $participant->id, $scope->displayYear($event), $rottId, 'registration', 'registration:' . (int) $registration->id, (int) $user->id);

			$participantUpdate = (object) [
				'id' => (int) $participant->id,
				'current_rott_id' => $rottId,
				'household_confirmed' => $householdConfirmed || !empty($participant->household_confirmed) ? 1 : 0,
				'modified' => $now,
				'modified_by' => (int) $user->id,
			];
			$db->updateObject('#__schiebenscheeten_participants', $participantUpdate, 'id');

			$this->createShootingEntry($registration, $user);
			$this->audit('registration', (int) $registration->id, 'create', null, $registration, (int) $event->event_year, (int) $user->id);

			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	public function searchJson(string $search): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$event = $access->requireActiveEvent();
		$rottId = $access->getUserRottId($user);
		$search = trim($search);

		if (mb_strlen($search) < 2) {
			return [];
		}

		$competitions = $this->getCompetitions();
		$eligibility = new EligibilityService();
		$items = [];

		$scope = ParticipantTestScopeService::create();

		foreach ($this->searchParticipants($search, $event, $rottId) as $participant) {
			$suggested = $eligibility->suggestCompetition($participant, $event);
			$allowed = $eligibility->allowedCompetitions($participant, $event);
			$currentCompetition = (string) ($participant->registered_competition_code ?: $suggested);

			if ($currentCompetition !== '' && !in_array($currentCompetition, $allowed, true)) {
				$allowed[] = $currentCompetition;
			}

			$canViewDonation = empty($participant->registration_id) || !empty($participant->can_view_donation);

			$items[] = [
				'id' => (int) $participant->id,
				'name' => trim($participant->firstname . ' ' . $participant->lastname),
				'firstname' => (string) $participant->firstname,
				'lastname' => (string) $participant->lastname,
				'city' => (string) $participant->city,
				'status_code' => (string) ($participant->status_code ?: 'B'),
				'rank_label' => \Harpstedt\Component\Schiebenscheeten\Site\Service\RankService::getRankLabel($participant, $event),
				'birth_date' => (string) $participant->birth_date,
				'birth_year' => (string) $participant->birth_year,
				'phone' => (string) $participant->phone,
				'email' => (string) $participant->email,
				'current_rott' => (string) $participant->current_rott_title,
				'household_confirmed' => !empty($participant->household_confirmed),
				'is_former_king' => !empty($participant->is_former_king),
				'king_year' => (string) $participant->king_year,
				'participant_notes' => (string) $participant->notes,
				'marched_since_year' => (string) $participant->marched_since_year,
				'marched_years' => (string) $participant->marched_years,
				'marched_year_count' => (int) $participant->marched_year_count,
				'is_recruit' => (int) ($participant->marched_since_year ?: 0) === $scope->displayYear($event),
				'registered' => !empty($participant->registration_id),
				'registered_rott' => (string) $participant->registered_rott_title,
				'registered_competition_code' => $currentCompetition,
				'registered_main_fee' => (string) $event->main_fee,
				'registered_donation_amount' => $canViewDonation ? (string) ($participant->registered_donation_amount ?? 0) : '',
				'can_view_donation' => $canViewDonation,
				'registered_notes' => (string) $participant->registered_notes,
				'suggested_competition' => $suggested,
				'suggested_title' => (string) ($competitions[$suggested]->title ?? $suggested),
				'allowed_competitions' => array_values(array_map(
					static fn($code) => ['code' => $code, 'title' => (string) ($competitions[$code]->title ?? $code)],
					$allowed
				)),
			];
		}

		return $items;
	}

	private function searchParticipants(string $search, object $event, ?int $currentRottId = null): array
	{
		$db = $this->getDatabase();
		$eventYear = (int) $event->event_year;
		$scope = ParticipantTestScopeService::create();
		$terms = preg_split('/\s+/', trim($search)) ?: [];
		$rottPriority = $currentRottId
			? 'CASE WHEN p.current_rott_id = ' . (int) $currentRottId . ' THEN 0 ELSE 1 END'
			: '1';
		$query = $db->getQuery(true)
			->select([
				'p.*',
				'r.title AS current_rott_title',
				'reg.id AS registration_id',
				'reg.rott_id AS registered_rott_id',
				'reg.competition_code AS registered_competition_code',
				'reg.main_fee AS registered_main_fee',
				'reg.donation_amount AS registered_donation_amount',
				'reg.checked_in_by AS registered_checked_in_by',
				'reg.created_by AS registered_created_by',
				'reg.notes AS registered_notes',
				'rr.title AS registered_rott_title',
				'(SELECT COUNT(DISTINCT ' . $db->quoteName('mhc.marched_year') . ') FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhc') . ' WHERE mhc.participant_id = p.id) AS marched_year_count',
				'(SELECT GROUP_CONCAT(DISTINCT ' . $db->quoteName('mhy.marched_year') . ' ORDER BY ' . $db->quoteName('mhy.marched_year') . ' SEPARATOR ", ") FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhy') . ' WHERE mhy.participant_id = p.id) AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' ON reg.participant_id = p.id AND reg.event_year = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'rr') . ' ON rr.id = reg.rott_id')
			->where('p.is_deceased = 0')
			->order($rottPriority . ' ASC')
			->order('p.lastname ASC, p.firstname ASC');
		$scope->applySearchScope($query, 'p', $event);

		foreach ($terms as $term) {
			$term = trim((string) $term);

			if ($term === '') {
				continue;
			}

			$like = $db->quote('%' . $db->escape($term, true) . '%', false);
			$query->where(
				'(p.lastname LIKE ' . $like
				. ' OR p.firstname LIKE ' . $like
				. ' OR CONCAT(p.firstname, " ", p.lastname) LIKE ' . $like
				. ' OR CONCAT(p.lastname, " ", p.firstname) LIKE ' . $like . ')'
			);
		}

		$db->setQuery($query, 0, 25);

		$rows = $db->loadObjectList() ?: [];
		$user = Factory::getApplication()->getIdentity();
		$access = AccessService::create();

		foreach ($rows as $row) {
			$registrationOwner = (object) [
				'checked_in_by' => (int) ($row->registered_checked_in_by ?? 0),
				'created_by' => (int) ($row->registered_created_by ?? 0),
			];
			$row->can_view_donation = empty($row->registration_id) || $access->isDonationOwner($registrationOwner, $user);

			if (!$row->can_view_donation) {
				$row->registered_donation_amount = null;
			}
		}

		return $rows;
	}

	private function getOrCreateParticipant(array $data, object $event): object
	{
		$id = (int) ($data['participant_id'] ?? 0);
		$user = Factory::getApplication()->getIdentity();
		$scope = ParticipantTestScopeService::create();

		if ($id > 0) {
			$participant = $this->loadParticipant($id);

			if (!$participant) {
				throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
			}

			$participant = $scope->resolveParticipantForWrite($participant, $event, (int) $user->id);

			return $this->updateParticipantFromData($participant, $data, (int) $user->id, $event);
		}

		$lastname = trim((string) ($data['lastname'] ?? ''));
		$firstname = trim((string) ($data['firstname'] ?? ''));
		$city = trim((string) ($data['city'] ?? 'Harpstedt'));
		$statusCode = $this->normalizeStatusCode($data['status_code'] ?? '');
		$marchedSinceYear = $this->normalizeMarchSinceYear($data['marched_since_year'] ?? '');

		$this->assertRequiredRecruitFields($firstname, $lastname, $city, $data['birth_date'] ?? '', $data['birth_year'] ?? '', $marchedSinceYear);

		$db = $this->getDatabase();
		$now = Factory::getDate()->toSql();
		$participant = (object) [
			'lastname' => $lastname,
			'firstname' => $firstname,
			'birth_date' => $this->dateOrNull($data['birth_date'] ?? ''),
			'birth_year' => $this->intOrNull($data['birth_year'] ?? ''),
			'city' => $city,
			'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
			'email' => trim((string) ($data['email'] ?? '')) ?: null,
			'status_code' => $statusCode,
			'marched_since_year' => $marchedSinceYear,
			'created' => $now,
			'created_by' => (int) $user->id,
		];
		$participant = $scope->prepareNewParticipant($participant, $event);
		$db->insertObject('#__schiebenscheeten_participants', $participant, 'id');

		return $participant;
	}

	public function updateRegistration(array $data): void
	{
		$db = $this->getDatabase();
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();

		$scope = ParticipantTestScopeService::create();
		$participant = $this->getOrCreateParticipant($data, $event);
		$registration = $this->getRegistration((int) $participant->id, (int) $event->event_year);

		if (!$registration) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		if (!$access->canViewAll($user) && (int) $registration->rott_id !== (int) $access->requireRott($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$competitionCode = (string) ($data['competition_code'] ?? '');
		$householdConfirmed = !empty($data['household_confirmed']) || in_array($competitionCode, ['1', '2'], true);
		$eligibility = new EligibilityService();
		$competitionUnchanged = $competitionCode !== '' && $competitionCode === (string) $registration->competition_code;
		$mustValidateCompetition = !$competitionUnchanged || (!empty($participant->is_former_king) && $competitionCode !== '1');

		if ($mustValidateCompetition && !$eligibility->validateCompetition($participant, $event, $competitionCode, $householdConfirmed)) {
			throw new \RuntimeException($this->invalidCompetitionMessage($participant, $event, $competitionCode, $householdConfirmed, $eligibility));
		}

		$before = clone $registration;
		$registration->competition_code = $competitionCode;
		$registration->main_fee = (float) $event->main_fee;
		if ($access->isDonationOwner($registration, $user)) {
			$registration->donation_amount = $this->money($data['donation_amount'] ?? $registration->donation_amount);
		}
		$registration->wristband_color = $eligibility->wristbandColor($participant, $event);
		$registration->eligibility_checked = 1;
		$registration->notes = trim((string) ($data['notes'] ?? '')) ?: null;
		$registration->modified = Factory::getDate()->toSql();
		$registration->modified_by = (int) $user->id;

		$db->transactionStart();

		try {
			$db->updateObject('#__schiebenscheeten_registrations', $registration, 'id');
			$this->ensureMarchHistory((int) $participant->id, $scope->displayYear($event), (int) $registration->rott_id, 'registration', 'registration:' . (int) $registration->id, (int) $user->id);
			$this->syncShootingEntry($registration, $user);
			$this->audit('registration', (int) $registration->id, 'update', $before, $registration, (int) $event->event_year, (int) $user->id);
			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	public function deleteRegistration(array $data): void
	{
		$db = $this->getDatabase();
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();
		$userRottId = (int) ($access->getUserRottId($user) ?? 0);
		$registrationId = (int) ($data['registration_id'] ?? 0);
		$registration = $registrationId > 0 ? $this->getRegistrationById($registrationId, (int) $event->event_year) : null;

		if (!$registration) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		if ($userRottId <= 0 || (int) $registration->rott_id !== $userRottId) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$db->transactionStart();

		try {
			$this->deleteShootingEntryForRegistration((int) $registration->id);
			$this->deleteRottpokalEntryForRegistration((int) $registration->id);
			$this->deleteMarchHistoryForRegistration($registration);
			$db->setQuery(
				$db->getQuery(true)
					->delete($db->quoteName('#__schiebenscheeten_registrations'))
					->where($db->quoteName('id') . ' = ' . (int) $registration->id)
			);
			$db->execute();
			$this->audit('registration', (int) $registration->id, 'delete', $registration, null, (int) $event->event_year, (int) $user->id);
			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	private function updateParticipantFromData(object $participant, array $data, int $userId, object $event): object
	{
		$firstname = trim((string) ($data['firstname'] ?? $participant->firstname));
		$lastname = trim((string) ($data['lastname'] ?? $participant->lastname));
		$city = trim((string) ($data['city'] ?? $participant->city));
		$birthDate = $data['birth_date'] ?? $participant->birth_date;
		$birthYear = $data['birth_year'] ?? $participant->birth_year;
		$statusCode = $this->normalizeStatusCode($data['status_code'] ?? $participant->status_code);

		if ($city === '' && $this->hasHistoricalCompetition((int) $participant->id, '2')) {
			$city = 'Harpstedt';
		}

		$this->assertRequiredExistingFields($firstname, $lastname);

		$before = clone $participant;
		$participant->firstname = $firstname;
		$participant->lastname = $lastname;
		$participant->city = $city;
		$participant->birth_date = $this->dateOrNull($birthDate);
		$participant->birth_year = $this->intOrNull($birthYear);
		if (array_key_exists('marched_since_year', $data)) {
			$participant->marched_since_year = $this->normalizeMarchSinceYear($data['marched_since_year']);
		}
		$participant->status_code = $statusCode;
		$participant->phone = trim((string) ($data['phone'] ?? $participant->phone)) ?: null;
		$participant->email = trim((string) ($data['email'] ?? $participant->email)) ?: null;
		$participant->king_year = $this->intOrNull($data['king_year'] ?? $participant->king_year);
		$participant->is_former_king = !empty($data['is_former_king']) ? 1 : 0;
		$competitionCode = (string) ($data['competition_code'] ?? '');
		$hasHouseholdCompetition = in_array($competitionCode, ['1', '2'], true)
			|| !empty($participant->is_former_king)
			|| !empty($participant->king_year)
			|| in_array((new EligibilityService())->suggestCompetition($participant, $event), ['1', '2'], true)
			|| $this->hasHistoricalCompetition((int) $participant->id, '1')
			|| $this->hasHistoricalCompetition((int) $participant->id, '2');
		$participant->household_confirmed = (!empty($data['household_confirmed']) || $hasHouseholdCompetition) ? 1 : 0;
		$participant->notes = trim((string) ($data['participant_notes'] ?? $participant->notes)) ?: null;
		$participant->modified = Factory::getDate()->toSql();
		$participant->modified_by = $userId;

		$db = $this->getDatabase();
		$db->updateObject('#__schiebenscheeten_participants', $participant, 'id');
		$this->audit('participant', (int) $participant->id, 'update', $before, $participant, null, $userId);

		return $participant;
	}

	private function assertRequiredExistingFields(string $firstname, string $lastname): void
	{
		if ($firstname === '' || $lastname === '') {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}
	}

	private function assertRequiredRecruitFields(string $firstname, string $lastname, string $city, mixed $birthDate, mixed $birthYear, ?int $marchedSinceYear): void
	{
		if ($firstname === '' || $lastname === '' || $city === '') {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		if (!$this->dateOrNull($birthDate)) {
			throw new \RuntimeException('Geburtsdatum ist bei Rekruten Pflicht.');
		}

		if (!$this->intOrNull($birthYear)) {
			throw new \RuntimeException('Jahrgang ist bei Rekruten Pflicht.');
		}

		if (!$marchedSinceYear) {
			throw new \RuntimeException('Ausmarschiert seit ist bei Rekruten Pflicht.');
		}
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

	private function loadParticipant(int $id): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('id') . ' = ' . (int) $id);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function isAlreadyRegistered(int $participantId, int $eventYear): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_registrations'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function hasHistoricalCompetition(int $participantId, string $competitionCode): bool
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_registrations'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('competition_code') . ' = ' . $db->quote($competitionCode));
		$db->setQuery($query);

		return (int) $db->loadResult() > 0;
	}

	private function getRegistration(int $participantId, int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_registrations'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getRegistrationById(int $id, int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_registrations'))
			->where($db->quoteName('id') . ' = ' . (int) $id)
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function deleteShootingEntryForRegistration(int $registrationId): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName('id'))
			->from($db->quoteName('#__schiebenscheeten_shooting_entries'))
			->where($db->quoteName('registration_id') . ' = ' . (int) $registrationId);
		$db->setQuery($query);
		$entryIds = array_map('intval', $db->loadColumn() ?: []);

		if (!$entryIds) {
			return;
		}

		$db->setQuery(
			$db->getQuery(true)
				->delete($db->quoteName('#__schiebenscheeten_shooting_shots'))
				->where($db->quoteName('entry_id') . ' IN (' . implode(',', $entryIds) . ')')
		);
		$db->execute();

		$db->setQuery(
			$db->getQuery(true)
				->delete($db->quoteName('#__schiebenscheeten_shooting_entries'))
				->where($db->quoteName('id') . ' IN (' . implode(',', $entryIds) . ')')
		);
		$db->execute();
	}

	private function deleteRottpokalEntryForRegistration(int $registrationId): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName('id'))
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries'))
			->where($db->quoteName('registration_id') . ' = ' . (int) $registrationId);
		$db->setQuery($query);
		$entryIds = array_map('intval', $db->loadColumn() ?: []);

		if (!$entryIds) {
			return;
		}

		$db->setQuery(
			$db->getQuery(true)
				->delete($db->quoteName('#__schiebenscheeten_rottpokal_shots'))
				->where($db->quoteName('entry_id') . ' IN (' . implode(',', $entryIds) . ')')
		);
		$db->execute();

		$db->setQuery(
			$db->getQuery(true)
				->delete($db->quoteName('#__schiebenscheeten_rottpokal_entries'))
				->where($db->quoteName('id') . ' IN (' . implode(',', $entryIds) . ')')
		);
		$db->execute();
	}

	private function ensureMarchHistory(int $participantId, int $year, int $rottId, string $source, string $sourceKey, int $userId): void
	{
		if ($participantId <= 0 || $year <= 0 || $rottId <= 0) {
			return;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('marched_year') . ' = ' . (int) $year)
			->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		$db->setQuery($query);

		if ((int) $db->loadResult() > 0) {
			return;
		}

		$item = (object) [
			'participant_id' => $participantId,
			'marched_year' => $year,
			'rott_id' => $rottId,
			'source' => $source,
			'source_key' => $sourceKey,
			'created' => Factory::getDate()->toSql(),
			'created_by' => $userId,
		];
		$db->insertObject('#__schiebenscheeten_march_history', $item, 'id');
	}

	private function deleteMarchHistoryForRegistration(object $registration): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->delete($db->quoteName('#__schiebenscheeten_march_history'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $registration->participant_id)
			->where($db->quoteName('marched_year') . ' = ' . (int) $registration->event_year)
			->where($db->quoteName('rott_id') . ' = ' . (int) $registration->rott_id)
			->where('('
				. $db->quoteName('source_key') . ' = ' . $db->quote('registration:' . (int) $registration->id)
				. ' OR ' . $db->quoteName('source') . ' = ' . $db->quote('registration')
				. ')');
		$db->setQuery($query);
		$db->execute();
	}

	private function getRott(int $id): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('id') . ' = ' . (int) $id);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getRottRegistrationStats(?object $event, ?int $currentRottId): array
	{
		if (!$event) {
			return ['rotts' => [], 'total' => 0, 'recruits' => 0, 'current' => null];
		}

		$eventYear = (int) $event->event_year;
		$calendarYear = (int) ($event->calendar_year ?: $event->event_year);
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				$db->quoteName('ro.id'),
				$db->quoteName('ro.title'),
				$db->quoteName('ro.ordering'),
				'COUNT(' . $db->quoteName('reg.id') . ') AS ' . $db->quoteName('registrations'),
				'SUM(CASE WHEN p.marched_since_year = ' . (int) $calendarYear . ' THEN 1 ELSE 0 END) AS ' . $db->quoteName('recruits'),
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'ro'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' ON ' . $db->quoteName('reg.rott_id') . ' = ' . $db->quoteName('ro.id') . ' AND ' . $db->quoteName('reg.event_year') . ' = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON ' . $db->quoteName('p.id') . ' = ' . $db->quoteName('reg.participant_id'))
			->where($db->quoteName('ro.published') . ' = 1')
			->group($db->quoteName(['ro.id', 'ro.title', 'ro.ordering']))
			->order($db->quoteName('ro.ordering') . ' ASC, ' . $db->quoteName('ro.title') . ' ASC');
		$db->setQuery($query);

		$rows = $db->loadObjectList() ?: [];
		$rotts = [];
		$total = 0;
		$recruits = 0;
		$current = null;

		foreach ($rows as $row) {
			$count = (int) $row->registrations;
			$recruitCount = (int) $row->recruits;
			$item = [
				'id' => (int) $row->id,
				'title' => (string) $row->title,
				'registrations' => $count,
				'recruits' => $recruitCount,
				'is_current' => $currentRottId !== null && (int) $row->id === (int) $currentRottId,
			];

			$total += $count;
			$recruits += $recruitCount;
			$rotts[] = $item;

			if ($item['is_current']) {
				$current = $item;
			}
		}

		return ['rotts' => $rotts, 'total' => $total, 'recruits' => $recruits, 'current' => $current];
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

		return $db->loadObjectList('code') ?: [];
	}

	private function createShootingEntry(object $registration, object $user): void
	{
		$db = $this->getDatabase();
		$entry = (object) [
			'event_year' => (int) $registration->event_year,
			'registration_id' => (int) $registration->id,
			'participant_id' => (int) $registration->participant_id,
			'rott_id' => (int) $registration->rott_id,
			'competition_code' => (string) $registration->competition_code,
			'created' => Factory::getDate()->toSql(),
			'created_by' => (int) $user->id,
		];
		$db->insertObject('#__schiebenscheeten_shooting_entries', $entry, 'id');
	}

	private function invalidCompetitionMessage(object $participant, object $event, string $competitionCode, bool $householdConfirmed, EligibilityService $eligibility): string
	{
		$age = $eligibility->ageAtPfingstdienstag($participant, $event);
		$city = trim((string) ($participant->city ?? ''));

		if ($competitionCode === '4' && !$eligibility->isHarpstedt($participant)) {
			return 'Der U21-Pokal ist nur für Harpstedter möglich.';
		}

		if ($competitionCode === '3' && $eligibility->isHarpstedt($participant)) {
			return 'Der Gastpokal ist nur für Personen außerhalb von Harpstedt möglich.';
		}

		if ($competitionCode === '1' && empty($participant->is_former_king)) {
			return 'Der Kaiserpokal ist nur für ehemalige Könige möglich.';
		}

		if ($age !== null && $age < 17) {
			return 'Das Mindestalter für das Einschreiben ist 17 Jahre.';
		}

		if ($city === '') {
			return 'Bitte Wohnort prüfen. Der Wettbewerb kann ohne eindeutigen Wohnort nicht sicher bestätigt werden.';
		}

		return Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_COMPETITION');
	}

	private function syncShootingEntry(object $registration, object $user): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_shooting_entries'))
			->set($db->quoteName('competition_code') . ' = ' . $db->quote($registration->competition_code))
			->set($db->quoteName('rott_id') . ' = ' . (int) $registration->rott_id)
			->set($db->quoteName('modified') . ' = ' . $db->quote(Factory::getDate()->toSql()))
			->set($db->quoteName('modified_by') . ' = ' . (int) $user->id)
			->where($db->quoteName('registration_id') . ' = ' . (int) $registration->id);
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
			'after_json' => json_encode($after, JSON_UNESCAPED_UNICODE),
			'created' => Factory::getDate()->toSql(),
			'created_by' => $userId,
		];
		$db->insertObject('#__schiebenscheeten_audit_log', $log);
	}

	private function money(mixed $value): float
	{
		return (float) str_replace(',', '.', (string) $value);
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
}
