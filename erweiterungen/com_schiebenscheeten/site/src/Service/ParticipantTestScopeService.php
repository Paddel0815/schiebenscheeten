<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;

class ParticipantTestScopeService
{
	public function __construct(private DatabaseInterface $db)
	{
	}

	public static function create(): self
	{
		return new self(Factory::getContainer()->get(DatabaseInterface::class));
	}

	public function isTestEvent(?object $event): bool
	{
		return $event && (string) ($event->operation_mode ?? '') === 'test';
	}

	public function displayYear(object $event): int
	{
		return (int) (($event->calendar_year ?? 0) ?: ($event->event_year ?? 0));
	}

	public function applySearchScope(object $query, string $alias, object $event): void
	{
		$prefix = $this->db->quoteName($alias);

		if (!$this->isTestEvent($event)) {
			$query->where($prefix . '.' . $this->db->quoteName('test_event_year') . ' IS NULL');
			return;
		}

		$eventYear = (int) $event->event_year;
		$query->where(
			'('
			. $prefix . '.' . $this->db->quoteName('test_event_year') . ' = ' . $eventYear
			. ' OR ('
			. $prefix . '.' . $this->db->quoteName('test_event_year') . ' IS NULL'
			. ' AND NOT EXISTS ('
			. 'SELECT 1 FROM ' . $this->db->quoteName('#__schiebenscheeten_participants', 'pt')
			. ' WHERE ' . $this->db->quoteName('pt.live_participant_id') . ' = ' . $prefix . '.' . $this->db->quoteName('id')
			. ' AND ' . $this->db->quoteName('pt.test_event_year') . ' = ' . $eventYear
			. ')'
			. ')'
			. ')'
		);
	}

	public function prepareNewParticipant(object $participant, object $event): object
	{
		if ($this->isTestEvent($event)) {
			$participant->test_event_year = (int) $event->event_year;
			$participant->live_participant_id = null;
			$participant->legacy_import_key = $participant->legacy_import_key ?? ('test:new:' . (int) $event->event_year . ':' . md5(($participant->firstname ?? '') . '|' . ($participant->lastname ?? '') . '|' . microtime(true)));
		}

		return $participant;
	}

	public function resolveParticipantForWrite(object $participant, object $event, int $userId): object
	{
		if (!$this->isTestEvent($event)) {
			if ((int) ($participant->test_event_year ?? 0) > 0) {
				throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
			}

			return $participant;
		}

		$eventYear = (int) $event->event_year;

		if ((int) ($participant->test_event_year ?? 0) === $eventYear) {
			if ((int) ($participant->live_participant_id ?? 0) > 0) {
				$this->copyMarchHistory((int) $participant->live_participant_id, (int) $participant->id, $eventYear, $userId);
			}

			return $participant;
		}

		if ((int) ($participant->test_event_year ?? 0) > 0) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$existingClone = $this->loadExistingClone((int) $participant->id, $eventYear);

		if ($existingClone) {
			$this->copyMarchHistory((int) $participant->id, (int) $existingClone->id, $eventYear, $userId);
			return $existingClone;
		}

		return $this->cloneParticipant($participant, $event, $userId);
	}

	private function loadExistingClone(int $liveParticipantId, int $eventYear): ?object
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__schiebenscheeten_participants'))
			->where($this->db->quoteName('live_participant_id') . ' = ' . (int) $liveParticipantId)
			->where($this->db->quoteName('test_event_year') . ' = ' . (int) $eventYear);
		$this->db->setQuery($query, 0, 1);

		return $this->db->loadObject() ?: null;
	}

	private function cloneParticipant(object $participant, object $event, int $userId): object
	{
		$now = Factory::getDate()->toSql();
		$clone = (object) [
			'lastname' => (string) $participant->lastname,
			'firstname' => (string) $participant->firstname,
			'birth_date' => $participant->birth_date ?: null,
			'birth_year' => $participant->birth_year ?: null,
			'city' => (string) ($participant->city ?: 'Harpstedt'),
			'phone' => $participant->phone ?: null,
			'email' => $participant->email ?: null,
			'current_rott_id' => $participant->current_rott_id ?: null,
			'marched_since_year' => $participant->marched_since_year ?: null,
			'status_code' => (string) ($participant->status_code ?: 'B'),
			'household_confirmed' => (int) ($participant->household_confirmed ?? 0),
			'is_former_king' => (int) ($participant->is_former_king ?? 0),
			'king_year' => $participant->king_year ?: null,
			'anniversary_40' => $participant->anniversary_40 ?: null,
			'anniversary_50' => $participant->anniversary_50 ?: null,
			'anniversary_60' => $participant->anniversary_60 ?: null,
			'anniversary_70' => $participant->anniversary_70 ?: null,
			'honors' => $participant->honors ?: null,
			'is_anniversary' => (int) ($participant->is_anniversary ?? 0),
			'is_deceased' => (int) ($participant->is_deceased ?? 0),
			'legacy_import_key' => 'test:' . (int) $event->event_year . ':live:' . (int) $participant->id,
			'test_event_year' => (int) $event->event_year,
			'live_participant_id' => (int) $participant->id,
			'notes' => $participant->notes ?: null,
			'created' => $now,
			'created_by' => $userId,
			'modified' => null,
			'modified_by' => 0,
		];

		$this->db->insertObject('#__schiebenscheeten_participants', $clone, 'id');
		$this->copyMarchHistory((int) $participant->id, (int) $clone->id, (int) $event->event_year, $userId);

		return $clone;
	}

	private function copyMarchHistory(int $liveParticipantId, int $cloneParticipantId, int $eventYear, int $userId): void
	{
		if ($liveParticipantId <= 0 || $cloneParticipantId <= 0) {
			return;
		}

		$query = $this->db->getQuery(true)
			->select([
				(int) $cloneParticipantId,
				$this->db->quoteName('mh.marched_year'),
				$this->db->quoteName('mh.rott_id'),
				$this->db->quote('test_copy'),
				'CONCAT(' . $this->db->quote('test:' . $eventYear . ':live-history:') . ', ' . $this->db->quoteName('mh.id') . ')',
				$this->db->quoteName('mh.notes'),
				$this->db->quote(Factory::getDate()->toSql()),
				(int) $userId,
				'NULL',
				0,
			])
			->from($this->db->quoteName('#__schiebenscheeten_march_history', 'mh'))
			->join(
				'LEFT',
				$this->db->quoteName('#__schiebenscheeten_march_history', 'existing')
				. ' ON ' . $this->db->quoteName('existing.participant_id') . ' = ' . (int) $cloneParticipantId
				. ' AND ' . $this->db->quoteName('existing.marched_year') . ' = ' . $this->db->quoteName('mh.marched_year')
				. ' AND ' . $this->db->quoteName('existing.rott_id') . ' = ' . $this->db->quoteName('mh.rott_id')
			)
			->where($this->db->quoteName('mh.participant_id') . ' = ' . (int) $liveParticipantId)
			->where($this->db->quoteName('existing.id') . ' IS NULL');

		$insert = 'INSERT INTO ' . $this->db->quoteName('#__schiebenscheeten_march_history')
			. ' (' . implode(', ', $this->db->quoteName(['participant_id', 'marched_year', 'rott_id', 'source', 'source_key', 'notes', 'created', 'created_by', 'modified', 'modified_by'])) . ') '
			. (string) $query;

		$this->db->setQuery($insert);
		$this->db->execute();
	}
}
