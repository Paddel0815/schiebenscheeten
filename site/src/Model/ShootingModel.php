<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class ShootingModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$app = Factory::getApplication();
		$access = AccessService::create();
		$user = $access->requireUser();
		$event = $access->requireActiveEvent();
		$competitionCode = $app->input->getCmd('competition_code', '2');

		if (!$access->canCaptureCompetition($competitionCode, $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		if ((int) $event->shooting_open !== 1) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_SHOOTING'));
		}

		return [
			'event' => $event,
			'competition_code' => $competitionCode,
			'competitions' => $this->getCompetitions(),
			'entries' => $this->getEntries((int) $event->event_year, $competitionCode),
			'can_publish_live' => $access->canPublishLiveCompetition($competitionCode, $user),
		];
	}

	public function saveShot(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$entryId = (int) ($data['entry_id'] ?? 0);
		$competitionCode = (string) ($data['competition_code'] ?? '');
		$event = $access->requireActiveEvent();

		if ((int) $event->shooting_open !== 1) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_SHOOTING'));
		}

		if ($entryId <= 0 || !$access->canCaptureCompetition($competitionCode, $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$db = $this->getDatabase();
		$entry = $this->getEntry($entryId);

		if (!$entry || $entry->competition_code !== $competitionCode) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$roundType = (string) ($data['round_type'] ?? 'main');
		$roundNo = max(1, (int) ($data['round_no'] ?? 1));
		$shotNo = max(1, (int) ($data['shot_no'] ?? 1));
		$value = (float) str_replace(',', '.', (string) ($data['value'] ?? 0));
		$isTwelve = !empty($data['is_twelve']) || $value >= 12;
		$now = Factory::getDate()->toSql();

		$before = $this->getShot($entryId, $roundType, $roundNo, $shotNo);
		$shot = (object) [
			'id' => $before ? (int) $before->id : null,
			'entry_id' => $entryId,
			'round_type' => $roundType,
			'round_no' => $roundNo,
			'shot_no' => $shotNo,
			'value' => $value,
			'is_twelve' => $isTwelve ? 1 : 0,
			'created' => $before ? $before->created : $now,
			'created_by' => $before ? (int) $before->created_by : (int) $user->id,
			'modified' => $before ? $now : null,
			'modified_by' => $before ? (int) $user->id : 0,
		];

		$db->transactionStart();

		try {
			if ($before) {
				$db->updateObject('#__schiebenscheeten_shooting_shots', $shot, 'id');
			} else {
				unset($shot->id);
				$db->insertObject('#__schiebenscheeten_shooting_shots', $shot, 'id');
			}

			$this->refreshEntryFlags($entryId, (int) $user->id);
			$this->audit('shooting_shot', (int) $shot->id, $before ? 'update' : 'create', $before, $shot, (int) $entry->event_year, (int) $user->id);
			$db->transactionCommit();
		} catch (\Throwable $exception) {
			$db->transactionRollback();
			throw $exception;
		}
	}

	public function approveLive(array $data): void
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$entryId = (int) ($data['entry_id'] ?? 0);
		$competitionCode = (string) ($data['competition_code'] ?? '');
		$event = $access->requireActiveEvent();

		if ((int) $event->shooting_open !== 1) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_CLOSED_SHOOTING'));
		}

		if ($entryId <= 0 || !$access->canPublishLiveCompetition($competitionCode, $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$entry = $this->getEntry($entryId);

		if (!$entry || $entry->competition_code !== $competitionCode) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$db = $this->getDatabase();
		$before = clone $entry;
		$entry->live_approved = !empty($data['live_approved']) ? 1 : 0;
		$entry->modified = Factory::getDate()->toSql();
		$entry->modified_by = (int) $user->id;
		$db->updateObject('#__schiebenscheeten_shooting_entries', $entry, 'id');
		$this->audit('shooting_entry', (int) $entry->id, 'live_approval', $before, $entry, (int) $entry->event_year, (int) $user->id);
	}

	private function getEntries(int $eventYear, string $competitionCode): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'e.*',
				'p.lastname',
				'p.firstname',
				'r.title AS rott_title',
				'GROUP_CONCAT(CONCAT(s.round_type, ":", s.round_no, ":", s.shot_no, "=", s.value) ORDER BY s.round_type, s.round_no, s.shot_no SEPARATOR "|") AS shot_summary',
			])
			->from($db->quoteName('#__schiebenscheeten_shooting_entries', 'e'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = e.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = e.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_shooting_shots', 's') . ' ON s.entry_id = e.id')
			->where('e.event_year = ' . (int) $eventYear)
			->where('e.competition_code = ' . $db->quote($competitionCode))
			->group('e.id')
			->order('p.lastname ASC, p.firstname ASC');
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getEntry(int $entryId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_shooting_entries'))
			->where($db->quoteName('id') . ' = ' . (int) $entryId);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function getShot(int $entryId, string $roundType, int $roundNo, int $shotNo): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_shooting_shots'))
			->where($db->quoteName('entry_id') . ' = ' . (int) $entryId)
			->where($db->quoteName('round_type') . ' = ' . $db->quote($roundType))
			->where($db->quoteName('round_no') . ' = ' . (int) $roundNo)
			->where($db->quoteName('shot_no') . ' = ' . (int) $shotNo);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	private function refreshEntryFlags(int $entryId, int $userId): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_shooting_shots'))
			->where($db->quoteName('entry_id') . ' = ' . (int) $entryId)
			->where($db->quoteName('round_type') . ' = ' . $db->quote('main'))
			->where($db->quoteName('is_twelve') . ' = 1');
		$db->setQuery($query);
		$hasTwelve = (int) $db->loadResult() > 0;

		$entry = (object) [
			'id' => $entryId,
			'main_has_twelve' => $hasTwelve ? 1 : 0,
			'shootoff_active' => $hasTwelve ? 1 : 0,
			'modified' => Factory::getDate()->toSql(),
			'modified_by' => $userId,
		];
		$db->updateObject('#__schiebenscheeten_shooting_entries', $entry, 'id');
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

	private function audit(string $entityType, int $entityId, string $action, mixed $before, mixed $after, int $eventYear, int $userId): void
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
}
