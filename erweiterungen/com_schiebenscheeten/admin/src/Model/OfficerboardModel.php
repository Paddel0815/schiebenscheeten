<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class OfficerboardModel extends BaseDatabaseModel
{
	private function getWorkingEvent(): object
	{
		$app = Factory::getApplication();
		$db = $this->getDatabase();
		
		$filterYear = $app->getUserStateFromRequest('com_schiebenscheeten.officerboard.event_year', 'filter_event_year', 0, 'int');
		
		$query = $db->getQuery(true)->select('*')->from($db->quoteName('#__schiebenscheeten_events'));
		if ($filterYear > 0) {
			$query->where($db->quoteName('event_year') . ' = ' . (int) $filterYear);
		} else {
			$query->where($db->quoteName('is_active') . ' = 1');
		}
		$query->order($db->quoteName('event_year') . ' DESC');
		
		$activeEvent = $db->setQuery($query)->loadObject();
		if (!$activeEvent) {
			throw new \RuntimeException('Kein Festjahr gefunden.');
		}
		return $activeEvent;
	}

	public function getData(): array
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user->authorise('core.manage', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$db = $this->getDatabase();
		$activeEvent = $this->getWorkingEvent();

		$query = $db->getQuery(true)
			->select($db->quoteName(['p.id', 'p.lastname', 'p.firstname', 'p.city', 'p.birth_year', 'p.is_former_officer']))
			->select($db->quoteName(['eo.status_code', 'eo.officer_order', 'eo.officer_rank_title', 'eo.portrait_url']))
			->select($db->quoteName('r.title', 'rott_title'))
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_event_officers', 'eo') . ' ON eo.participant_id = p.id AND eo.event_year = ' . (int) $activeEvent->event_year)
			->where($db->quoteName('p.is_deceased') . ' = 0')
			->where($db->quoteName('p.test_event_year') . ' IS NULL')
			->order($db->quoteName(['p.lastname', 'p.firstname', 'p.city']));
		
		$db->setQuery($query);
		$participants = $db->loadObjectList() ?: [];

		$officers = [];
		$corporals = [];
		foreach ($participants as $p) {
			if ($p->status_code === 'O') {
				$officers[] = $p;
			} elseif ($p->status_code === 'K') {
				$corporals[] = $p;
			}
		}
		
		usort($officers, function($a, $b) {
			$orderA = (int) $a->officer_order;
			$orderB = (int) $b->officer_order;
			if ($orderA === 0 && $orderB === 0) return strcmp($a->lastname, $b->lastname);
			if ($orderA === 0) return 1;
			if ($orderB === 0) return -1;
			return $orderA <=> $orderB;
		});

		usort($corporals, function($a, $b) {
			$rottCmp = strcmp((string)$a->rott_title, (string)$b->rott_title);
			if ($rottCmp !== 0) return $rottCmp;
			$nameCmp = strcmp((string)$a->lastname, (string)$b->lastname);
			if ($nameCmp !== 0) return $nameCmp;
			return strcmp((string)$a->firstname, (string)$b->firstname);
		});

		// Fetch all events for the dropdown
		$query = $db->getQuery(true)
			->select('event_year, title')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('operation_mode') . ' != ' . $db->quote('test'))
			->order($db->quoteName('event_year') . ' DESC');
		$allEvents = $db->setQuery($query)->loadObjectList();

		return [
			'event' => $activeEvent,
			'allEvents' => $allEvents,
			'participants' => $participants,
			'officers' => $officers,
			'corporals' => $corporals,
		];
	}

	public function saveBoard(array $data): void
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user->authorise('core.manage', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$db = $this->getDatabase();
		$activeEvent = $this->getWorkingEvent();
		$eventYear = (int) $activeEvent->event_year;
		$userId = (int) $user->id;

		$eventRoles = [
			'ensign_participant_id' => !empty($data['ensign_participant_id']) ? (int) $data['ensign_participant_id'] : null,
			'tambour_participant_id' => !empty($data['tambour_participant_id']) ? (int) $data['tambour_participant_id'] : null,
			'magistrat_direktor_id' => !empty($data['magistrat_direktor_id']) ? (int) $data['magistrat_direktor_id'] : null,
			'magistrat_buergermeister_id' => !empty($data['magistrat_buergermeister_id']) ? (int) $data['magistrat_buergermeister_id'] : null,
			'magistrat_stelv_buergermeister_id' => !empty($data['magistrat_stelv_buergermeister_id']) ? (int) $data['magistrat_stelv_buergermeister_id'] : null,
			'magistrat_magistrat_id' => !empty($data['magistrat_magistrat_id']) ? (int) $data['magistrat_magistrat_id'] : null,
		];
		
		$beforeEvent = clone cloneEvent($db, $eventYear);
		
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' = ' . $eventYear);
			
		foreach ($eventRoles as $col => $val) {
			$query->set($db->quoteName($col) . ' = ' . ($val === null ? 'NULL' : $val));
		}
		$db->setQuery($query)->execute();
		
		$afterEvent = cloneEvent($db, $eventYear);
		$this->audit('event', $eventYear, 'update_board_roles', $beforeEvent, $afterEvent, $eventYear, $userId);
		
		if (!empty($data['officer_id']) && is_array($data['officer_id'])) {
			foreach ($data['officer_id'] as $idx => $pid) {
				$pid = (int) $pid;
				$order = !empty($data['officer_order'][$idx]) ? (int) $data['officer_order'][$idx] : null;
				$rankTitle = !empty($data['officer_rank_title'][$idx]) ? trim($data['officer_rank_title'][$idx]) : null;
				$portraitUrl = isset($data['officer_portrait_url'][$pid]) ? trim($data['officer_portrait_url'][$pid]) : null;
				if ($portraitUrl === '') $portraitUrl = null;
				
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_event_officers'))
					->set($db->quoteName('officer_order') . ' = ' . ($order === null ? 'NULL' : $order))
					->set($db->quoteName('officer_rank_title') . ' = ' . ($rankTitle === null ? 'NULL' : $db->quote($rankTitle)))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('participant_id') . ' = ' . $pid)
					->where($db->quoteName('event_year') . ' = ' . $eventYear);
				$db->setQuery($query)->execute();

				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_participants'))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('id') . ' = ' . $pid);
				$db->setQuery($query)->execute();
			}
		}

		if (!empty($data['corporal_id']) && is_array($data['corporal_id'])) {
			foreach ($data['corporal_id'] as $pid) {
				$pid = (int) $pid;
				$portraitUrl = isset($data['corporal_portrait_url'][$pid]) ? trim($data['corporal_portrait_url'][$pid]) : null;
				if ($portraitUrl === '') $portraitUrl = null;
				
				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_event_officers'))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('participant_id') . ' = ' . $pid)
					->where($db->quoteName('event_year') . ' = ' . $eventYear);
				$db->setQuery($query)->execute();

				$query = $db->getQuery(true)
					->update($db->quoteName('#__schiebenscheeten_participants'))
					->set($db->quoteName('portrait_url') . ' = ' . ($portraitUrl === null ? 'NULL' : $db->quote($portraitUrl)))
					->where($db->quoteName('id') . ' = ' . $pid);
				$db->setQuery($query)->execute();
			}
		}
	}
	
	public function promote(array $data): void
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user->authorise('core.manage', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$participantId = (int) ($data['new_officer_id'] ?? 0);
		if ($participantId <= 0) {
			throw new \RuntimeException("Bitte eine Person auswählen.");
		}
		
		$db = $this->getDatabase();
		$activeEvent = $this->getWorkingEvent();
		$eventYear = (int) $activeEvent->event_year;
		$userId = (int) $user->id;
		
		$query = $db->getQuery(true)->select('status_code')->from($db->quoteName('#__schiebenscheeten_event_officers'))->where('participant_id = ' . $participantId . ' AND event_year = ' . $eventYear);
		$db->setQuery($query);
		$status = $db->loadResult();
		if ($status === 'O') {
			throw new \RuntimeException("Person ist bereits Offizier in diesem Jahr.");
		}
		
		$query = $db->getQuery(true)->select('*')->from($db->quoteName('#__schiebenscheeten_participants'))->where('id = ' . $participantId);
		$db->setQuery($query);
		$participant = $db->loadObject();
		
		$query = $db->getQuery(true)
			->insert($db->quoteName('#__schiebenscheeten_event_officers'))
			->columns($db->quoteName(['event_year', 'participant_id', 'status_code', 'firstname', 'lastname', 'rott_id', 'portrait_url']))
			->values($eventYear . ', ' . $participantId . ', ' . $db->quote('O') . ', ' . cloneValueOrNull($db, $participant->firstname) . ', ' . cloneValueOrNull($db, $participant->lastname) . ', ' . ($participant->current_rott_id ? (int)$participant->current_rott_id : 'NULL') . ', ' . cloneValueOrNull($db, $participant->portrait_url));
		$db->setQuery($query)->execute();
		
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_participants'))
			->set($db->quoteName('is_former_officer') . ' = 0')
			->where($db->quoteName('id') . ' = ' . $participantId);
		$db->setQuery($query)->execute();
	}
	
	public function retire(array $data): void
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user->authorise('core.manage', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$participantId = (int) ($data['retire_officer_id'] ?? 0);
		if ($participantId <= 0) {
			throw new \RuntimeException("Bitte einen Offizier auswählen.");
		}
		
		$db = $this->getDatabase();
		$activeEvent = $this->getWorkingEvent();
		$eventYear = (int) $activeEvent->event_year;
		$userId = (int) $user->id;
		
		$query = $db->getQuery(true)->select('status_code')->from($db->quoteName('#__schiebenscheeten_event_officers'))->where('participant_id = ' . $participantId . ' AND event_year = ' . $eventYear);
		$db->setQuery($query);
		$status = $db->loadResult();
		if ($status !== 'O') {
			throw new \RuntimeException("Person ist kein Offizier in diesem Jahr.");
		}
		
		$query = $db->getQuery(true)
			->delete($db->quoteName('#__schiebenscheeten_event_officers'))
			->where($db->quoteName('participant_id') . ' = ' . $participantId)
			->where($db->quoteName('event_year') . ' = ' . $eventYear);
		$db->setQuery($query)->execute();
		
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_participants'))
			->set($db->quoteName('is_former_officer') . ' = 1')
			->where($db->quoteName('id') . ' = ' . $participantId);
		$db->setQuery($query)->execute();
	}

	public function promoteKorporal(array $data): void
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user->authorise('core.manage', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$participantId = (int) ($data['new_corporal_id'] ?? 0);
		if ($participantId <= 0) {
			throw new \RuntimeException("Bitte eine Person auswählen.");
		}
		
		$db = $this->getDatabase();
		$activeEvent = $this->getWorkingEvent();
		$eventYear = (int) $activeEvent->event_year;
		$userId = (int) $user->id;
		
		$query = $db->getQuery(true)->select('status_code')->from($db->quoteName('#__schiebenscheeten_event_officers'))->where('participant_id = ' . $participantId . ' AND event_year = ' . $eventYear);
		$db->setQuery($query);
		$status = $db->loadResult();
		if ($status === 'K') {
			throw new \RuntimeException("Person ist bereits Korporal in diesem Jahr.");
		}
		
		$query = $db->getQuery(true)->select('*')->from($db->quoteName('#__schiebenscheeten_participants'))->where('id = ' . $participantId);
		$db->setQuery($query);
		$participant = $db->loadObject();
		
		$query = $db->getQuery(true)
			->insert($db->quoteName('#__schiebenscheeten_event_officers'))
			->columns($db->quoteName(['event_year', 'participant_id', 'status_code', 'firstname', 'lastname', 'rott_id', 'portrait_url']))
			->values($eventYear . ', ' . $participantId . ', ' . $db->quote('K') . ', ' . cloneValueOrNull($db, $participant->firstname) . ', ' . cloneValueOrNull($db, $participant->lastname) . ', ' . ($participant->current_rott_id ? (int)$participant->current_rott_id : 'NULL') . ', ' . cloneValueOrNull($db, $participant->portrait_url));
		$db->setQuery($query)->execute();
	}
	
	public function retireKorporal(array $data): void
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user->authorise('core.manage', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$participantId = (int) ($data['retire_corporal_id'] ?? 0);
		if ($participantId <= 0) {
			throw new \RuntimeException("Bitte einen Korporal auswählen.");
		}
		
		$db = $this->getDatabase();
		$activeEvent = $this->getWorkingEvent();
		$eventYear = (int) $activeEvent->event_year;
		$userId = (int) $user->id;
		
		$query = $db->getQuery(true)->select('status_code')->from($db->quoteName('#__schiebenscheeten_event_officers'))->where('participant_id = ' . $participantId . ' AND event_year = ' . $eventYear);
		$db->setQuery($query);
		$status = $db->loadResult();
		if ($status !== 'K') {
			throw new \RuntimeException("Person ist kein Korporal in diesem Jahr.");
		}
		
		$query = $db->getQuery(true)
			->delete($db->quoteName('#__schiebenscheeten_event_officers'))
			->where($db->quoteName('participant_id') . ' = ' . $participantId)
			->where($db->quoteName('event_year') . ' = ' . $eventYear);
		$db->setQuery($query)->execute();
	}

	public function promoteRank(array $data): void
	{
		$user = Factory::getApplication()->getIdentity();

		if (!$user->authorise('core.manage', 'com_schiebenscheeten')) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$participantId = (int) ($data['promote_rank_officer_id'] ?? 0);
		$newRank = trim($data['new_rank'] ?? '');
		
		if ($participantId <= 0 || $newRank === '') {
			throw new \RuntimeException("Bitte Person und neuen Dienstgrad angeben.");
		}
		
		$db = $this->getDatabase();
		$activeEvent = $this->getWorkingEvent();
		$eventYear = (int) $activeEvent->event_year;
		$userId = (int) $user->id;
		
		$query = $db->getQuery(true)->select('status_code')->from($db->quoteName('#__schiebenscheeten_event_officers'))->where('participant_id = ' . $participantId . ' AND event_year = ' . $eventYear);
		$db->setQuery($query);
		$status = $db->loadResult();
		if ($status !== 'O') {
			throw new \RuntimeException("Nur Offiziere können im Dienstgrad befördert werden.");
		}
		
		$query = $db->getQuery(true)
			->update($db->quoteName('#__schiebenscheeten_event_officers'))
			->set($db->quoteName('officer_rank_title') . ' = ' . $db->quote($newRank))
			->where($db->quoteName('participant_id') . ' = ' . $participantId)
			->where($db->quoteName('event_year') . ' = ' . $eventYear);
		$db->setQuery($query)->execute();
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

function cloneEvent($db, $id) {
	$q = $db->getQuery(true)->select('*')->from($db->quoteName('#__schiebenscheeten_events'))->where($db->quoteName('event_year') . ' = ' . (int)$id);
	return clone $db->setQuery($q)->loadObject();
}

function cloneParticipant($db, $id) {
	$q = $db->getQuery(true)->select('*')->from($db->quoteName('#__schiebenscheeten_participants'))->where($db->quoteName('id') . ' = ' . (int)$id);
	$res = $db->setQuery($q)->loadObject();
	return $res ? clone $res : null;
}

