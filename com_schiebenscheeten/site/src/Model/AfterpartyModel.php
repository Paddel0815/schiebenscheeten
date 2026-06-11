<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\ParticipantTestScopeService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class AfterpartyModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$event = $access->getActiveEvent();
		$rottId = $access->getUserRottId($user);
		$search = trim(Factory::getApplication()->input->getString('q', ''));
		$afterpartyFee = $event && $rottId ? $this->getAfterpartyFee((int) $event->event_year, (int) $rottId, (float) $event->afterparty_fee) : (float) ($event->afterparty_fee ?? 0);

		return [
			'user' => $user,
			'event' => $event,
			'is_open' => $event ? (int) $event->afterparty_open === 1 : false,
			'rott' => $rottId ? $this->getRott($rottId) : null,
			'rott_stats' => $event ? $this->getRottStats((int) $event->event_year, (int) $rottId) : ['rotts' => [], 'total' => 0, 'current' => null],
			'afterparty_fee' => $afterpartyFee,
			'participants' => $event && $search !== '' ? $this->searchParticipants($search, $event, (int) $rottId) : [],
			'search' => $search,
		];
	}

	public function searchJson(string $search): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();

		if ((int) $event->afterparty_open !== 1) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_AFTERPARTY'));
		}

		$rottId = $access->requireRott($user);
		$search = trim($search);

		if (strlen($search) < 2) {
			return [];
		}

		$afterpartyFee = $this->getAfterpartyFee((int) $event->event_year, $rottId, (float) $event->afterparty_fee);
		$items = [];

		foreach ($this->searchParticipants($search, $event, $rottId) as $participant) {
			$isRegistered = !empty($participant->afterparty_id);
			$canUpdate = $isRegistered && (int) ($participant->afterparty_rott_id ?? 0) === $rottId;
			$canViewDonation = !$isRegistered || $access->isDonationOwner((object) ['created_by' => (int) ($participant->afterparty_created_by ?? 0)], $user);

			$items[] = [
				'id' => (int) $participant->id,
				'firstname' => (string) $participant->firstname,
				'lastname' => (string) $participant->lastname,
				'name' => trim((string) $participant->firstname . ' ' . (string) $participant->lastname),
				'city' => (string) ($participant->city ?? ''),
				'birth_date' => (string) ($participant->birth_date ?? ''),
				'birth_year' => (string) ($participant->birth_year ?? ''),
				'phone' => (string) ($participant->phone ?? ''),
				'email' => (string) ($participant->email ?? ''),
				'participant_notes' => (string) ($participant->notes ?? ''),
				'current_rott' => (string) ($participant->current_rott_title ?? ''),
				'marched_since_year' => (string) ($participant->marched_since_year ?? ''),
				'marched_years' => (string) ($participant->marched_years ?? ''),
				'marched_year_count' => (int) ($participant->marched_year_count ?? 0),
				'afterparty_registered' => $isRegistered,
				'afterparty_rott' => (string) ($participant->afterparty_rott_title ?? ''),
				'can_update' => $canUpdate,
				'amount' => $isRegistered ? (string) $participant->afterparty_amount : (string) $afterpartyFee,
				'donation_amount' => $canViewDonation ? ($isRegistered ? (string) $participant->afterparty_donation_amount : '0') : '',
				'can_view_donation' => $canViewDonation,
				'notes' => $isRegistered ? (string) ($participant->afterparty_notes ?? '') : '',
			];
		}

		return $items;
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

		if ((int) $event->afterparty_open !== 1) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_AFTERPARTY'));
		}

		$rottId = $access->requireRott($user);
		$participantId = (int) ($data['participant_id'] ?? 0);

		if ($participantId <= 0) {
			$participantId = $this->createParticipant($data, (int) $user->id, $rottId, $event);
		} else {
			$participantId = $this->updateParticipant($participantId, $data, (int) $user->id, $rottId, $event);
		}

		$now = Factory::getDate()->toSql();
		$defaultAmount = $this->getAfterpartyFee((int) $event->event_year, $rottId, (float) $event->afterparty_fee);
		$existingRegistration = $this->getAfterpartyRegistration($participantId, (int) $event->event_year);
		$amount = $defaultAmount;
		$donationAmount = (float) str_replace(',', '.', (string) ($data['donation_amount'] ?? 0));
		$notes = trim((string) ($data['notes'] ?? '')) ?: null;

		if ($existingRegistration) {
			if ((int) $existingRegistration->rott_id !== $rottId) {
				throw new \RuntimeException('Diese Person ist bereits über ein anderes Rott für die Nachfeier erfasst.');
			}

			if (!$access->isDonationOwner($existingRegistration, $user)) {
				$donationAmount = (float) $existingRegistration->donation_amount;
			}

			$query = $db->getQuery(true)
				->update($db->quoteName('#__schiebenscheeten_afterparty_registrations'))
				->set($db->quoteName('amount') . ' = ' . $amount)
				->set($db->quoteName('donation_amount') . ' = ' . $donationAmount)
				->set($db->quoteName('notes') . ' = ' . ($notes === null ? 'NULL' : $db->quote($notes)))
				->set($db->quoteName('modified') . ' = ' . $db->quote($now))
				->set($db->quoteName('modified_by') . ' = ' . (int) $user->id)
				->where($db->quoteName('id') . ' = ' . (int) $existingRegistration->id);
			$db->setQuery($query);
			$db->execute();
			$this->audit('afterparty_registration', (int) $existingRegistration->id, 'update', $existingRegistration, $this->getAfterpartyRegistration($participantId, (int) $event->event_year), (int) $event->event_year, (int) $user->id);

			return;
		}

		$item = (object) [
			'event_year' => (int) $event->event_year,
			'participant_id' => $participantId,
			'rott_id' => $rottId,
			'amount' => $amount,
			'donation_amount' => $donationAmount,
			'notes' => $notes,
			'created' => $now,
			'created_by' => (int) $user->id,
		];
		$db->insertObject('#__schiebenscheeten_afterparty_registrations', $item, 'id');
		$this->audit('afterparty_registration', (int) $item->id, 'create', null, $item, (int) $event->event_year, (int) $user->id);
	}

	public function saveRottFee(array $data): void
	{
		$db = $this->getDatabase();
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();
		$rottId = $access->requireRott($user);
		$fee = (float) str_replace(',', '.', (string) ($data['afterparty_fee'] ?? 0));
		$now = Factory::getDate()->toSql();
		$before = $this->getAfterpartyFeeRow((int) $event->event_year, $rottId);

		if ($before) {
			$query = $db->getQuery(true)
				->update($db->quoteName('#__schiebenscheeten_event_rott_fees'))
				->set($db->quoteName('afterparty_fee') . ' = ' . $fee)
				->where($db->quoteName('event_year') . ' = ' . (int) $event->event_year)
				->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
			$db->setQuery($query);
			$db->execute();
		} else {
			$item = (object) [
				'event_year' => (int) $event->event_year,
				'rott_id' => $rottId,
				'afterparty_fee' => $fee,
			];
			$db->insertObject('#__schiebenscheeten_event_rott_fees', $item);
		}
		$this->audit('event_rott_fee', $rottId, $before ? 'update' : 'create', $before, $this->getAfterpartyFeeRow((int) $event->event_year, $rottId), (int) $event->event_year, (int) $user->id);

		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_afterparty_registrations'))
			->set($db->quoteName('amount') . ' = ' . $fee)
			->set($db->quoteName('modified') . ' = ' . $db->quote($now))
			->set($db->quoteName('modified_by') . ' = ' . (int) $user->id)
			->where($db->quoteName('event_year') . ' = ' . (int) $event->event_year)
			->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		$db->setQuery($query);
		$db->execute();
	}

	private function createParticipant(array $data, int $userId, int $rottId, object $event): int
	{
		$lastname = trim((string) ($data['lastname'] ?? ''));
		$firstname = trim((string) ($data['firstname'] ?? ''));
		$city = trim((string) ($data['city'] ?? 'Harpstedt'));

		if ($lastname === '' || $firstname === '' || $city === '') {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		$db = $this->getDatabase();
		$participant = (object) [
			'lastname' => $lastname,
			'firstname' => $firstname,
			'birth_date' => $this->dateOrNull($data['birth_date'] ?? ''),
			'birth_year' => $this->intOrNull($data['birth_year'] ?? ''),
			'marched_since_year' => $this->normalizeMarchSinceYear($data['marched_since_year'] ?? ''),
			'city' => $city,
			'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
			'email' => trim((string) ($data['email'] ?? '')) ?: null,
			'current_rott_id' => $rottId > 0 ? $rottId : null,
			'status_code' => 'B',
			'created' => Factory::getDate()->toSql(),
			'created_by' => $userId,
		];
		$participant = ParticipantTestScopeService::create()->prepareNewParticipant($participant, $event);
		$db->insertObject('#__schiebenscheeten_participants', $participant, 'id');
		$this->audit('participant', (int) $participant->id, 'create', null, $participant, (int) $event->event_year, $userId);

		return (int) $participant->id;
	}

	private function updateParticipant(int $participantId, array $data, int $userId, int $rottId, object $event): int
	{
		$participant = $this->loadParticipant($participantId);

		if (!$participant) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$participant = ParticipantTestScopeService::create()->resolveParticipantForWrite($participant, $event, $userId);
		$before = clone $participant;
		$firstname = trim((string) ($data['firstname'] ?? $participant->firstname));
		$lastname = trim((string) ($data['lastname'] ?? $participant->lastname));
		$city = trim((string) ($data['city'] ?? $participant->city));

		if ($firstname === '' || $lastname === '' || $city === '') {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_REQUIRED'));
		}

		$participant->firstname = $firstname;
		$participant->lastname = $lastname;
		$participant->city = $city;
		$participant->birth_date = $this->dateOrNull($data['birth_date'] ?? $participant->birth_date);
		$participant->birth_year = $this->intOrNull($data['birth_year'] ?? $participant->birth_year);
		if (array_key_exists('marched_since_year', $data)) {
			$participant->marched_since_year = $this->normalizeMarchSinceYear($data['marched_since_year']);
		}
		$participant->phone = trim((string) ($data['phone'] ?? $participant->phone)) ?: null;
		$participant->email = trim((string) ($data['email'] ?? $participant->email)) ?: null;
		$participant->notes = trim((string) ($data['participant_notes'] ?? $participant->notes)) ?: null;
		$participant->current_rott_id = (int) ($participant->current_rott_id ?: $rottId);
		$participant->modified = Factory::getDate()->toSql();
		$participant->modified_by = $userId;

		$db = $this->getDatabase();
		$db->updateObject('#__schiebenscheeten_participants', $participant, 'id');
		$this->audit('participant', (int) $participant->id, 'update', $before, $this->loadParticipant((int) $participant->id), (int) $event->event_year, $userId);

		return (int) $participant->id;
	}

	private function loadParticipant(int $participantId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('id') . ' = ' . (int) $participantId);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function searchParticipants(string $search, object $event, int $currentRottId = 0): array
	{
		$db = $this->getDatabase();
		$eventYear = (int) $event->event_year;
		$scope = ParticipantTestScopeService::create();
		$like = $db->quote('%' . str_replace(' ', '%', $db->escape($search, true)) . '%', false);
		$query = $db->getQuery(true)
			->select([
				'p.*',
				'a.id AS afterparty_id',
				'a.rott_id AS afterparty_rott_id',
				'a.amount AS afterparty_amount',
				'a.donation_amount AS afterparty_donation_amount',
				'a.created_by AS afterparty_created_by',
				'a.notes AS afterparty_notes',
				'r.title AS current_rott_title',
				'ar.title AS afterparty_rott_title',
				'(SELECT COUNT(DISTINCT ' . $db->quoteName('mhc.marched_year') . ') FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhc') . ' WHERE mhc.participant_id = p.id) AS marched_year_count',
				'(SELECT GROUP_CONCAT(DISTINCT ' . $db->quoteName('mhy.marched_year') . ' ORDER BY ' . $db->quoteName('mhy.marched_year') . ' SEPARATOR ", ") FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhy') . ' WHERE mhy.participant_id = p.id) AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_afterparty_registrations', 'a') . ' ON a.participant_id = p.id AND a.event_year = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'ar') . ' ON ar.id = a.rott_id')
			->where('(p.lastname LIKE ' . $like . ' OR p.firstname LIKE ' . $like . ')')
			->where('p.is_deceased = 0')
			->order('CASE WHEN p.current_rott_id = ' . (int) $currentRottId . ' THEN 0 ELSE 1 END ASC')
			->order('p.lastname ASC, p.firstname ASC');
		$scope->applySearchScope($query, 'p', $event);
		$db->setQuery($query, 0, 30);

		$rows = $db->loadObjectList() ?: [];
		$access = AccessService::create();
		$user = Factory::getApplication()->getIdentity();

		foreach ($rows as $row) {
			$row->can_view_donation = empty($row->afterparty_id) || $access->isDonationOwner((object) ['created_by' => (int) ($row->afterparty_created_by ?? 0)], $user);

			if (!$row->can_view_donation) {
				$row->afterparty_donation_amount = null;
			}
		}

		return $rows;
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

	private function getRottStats(int $eventYear, int $rottId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				$db->quoteName('ro.id'),
				$db->quoteName('ro.title'),
				$db->quoteName('ro.ordering'),
				'COUNT(' . $db->quoteName('a.id') . ') AS ' . $db->quoteName('registrations'),
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'ro'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_afterparty_registrations', 'a') . ' ON ' . $db->quoteName('a.rott_id') . ' = ' . $db->quoteName('ro.id') . ' AND ' . $db->quoteName('a.event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('ro.published') . ' = 1')
			->group($db->quoteName(['ro.id', 'ro.title', 'ro.ordering']))
			->order($db->quoteName('ro.ordering') . ' ASC, ' . $db->quoteName('ro.title') . ' ASC');
		$db->setQuery($query);
		$rows = $db->loadObjectList() ?: [];
		$rotts = [];
		$total = 0;
		$current = null;

		foreach ($rows as $row) {
			$count = (int) $row->registrations;
			$item = [
				'id' => (int) $row->id,
				'title' => (string) $row->title,
				'registrations' => $count,
				'is_current' => (int) $row->id === (int) $rottId,
			];

			$total += $count;
			$rotts[] = $item;

			if ($item['is_current']) {
				$current = $item;
			}
		}

		return ['rotts' => $rotts, 'total' => $total, 'current' => $current];
	}

	private function getAfterpartyFee(int $eventYear, int $rottId, float $fallbackFee): float
	{
		if ($eventYear <= 0 || $rottId <= 0) {
			return $fallbackFee;
		}

		$row = $this->getAfterpartyFeeRow($eventYear, $rottId);
		$value = $row->afterparty_fee ?? null;

		return $value === null ? $fallbackFee : (float) $value;
	}

	private function getAfterpartyFeeRow(int $eventYear, int $rottId): ?object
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

	private function getAfterpartyRegistration(int $participantId, int $eventYear): ?object
	{
		if ($participantId <= 0 || $eventYear <= 0) {
			return null;
		}

		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_afterparty_registrations'))
			->where($db->quoteName('participant_id') . ' = ' . (int) $participantId)
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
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

	public function deleteRegistration(int $registrationId): void
	{
		$db = $this->getDatabase();
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();

		if ((int) $event->afterparty_open !== 1) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_AFTERPARTY'));
		}

		$rottId = $access->requireRott($user);
		
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_afterparty_registrations'))
			->where($db->quoteName('id') . ' = ' . (int) $registrationId);
		$db->setQuery($query);
		$registration = $db->loadObject();

		if (!$registration) {
			throw new \RuntimeException('Einschreibung nicht gefunden.');
		}

		if ((int) $registration->event_year !== (int) $event->event_year) {
			throw new \RuntimeException('Es können nur Einschreibungen des aktuellen Jahres entfernt werden.');
		}

		if ((int) $registration->rott_id !== $rottId && !$access->canViewAll($user)) {
			throw new \RuntimeException('Es können nur Einschreibungen des eigenen Rotts entfernt werden.');
		}

		$query = $db->getQuery(true)
			->delete($db->quoteName('#__schiebenscheeten_afterparty_registrations'))
			->where($db->quoteName('id') . ' = ' . (int) $registrationId);
		$db->setQuery($query);
		$db->execute();

		$this->audit('afterparty_registration', $registrationId, 'delete', $registration, null, (int) $event->event_year, (int) $user->id);
	}
}
