<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class LiveModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$event = $access->getActiveEvent();
		$competitionCode = Factory::getApplication()->input->getCmd('competition_code', '2');
		$layout = Factory::getApplication()->input->getCmd('layout', 'default');
		$monitor = $layout === 'monitor' || Factory::getApplication()->input->getBool('monitor', false);

		if ($monitor) {
			$user = $access->requireUser();

			if (!$access->canCaptureCompetition($competitionCode, $user)) {
				throw new \RuntimeException('Nicht berechtigt.');
			}
		}

		$mode = $event ? $this->getLiveMode((int) $event->event_year, $competitionCode) : 'hidden';
		$visible = $event && ((int) $event->live_public === 1 || $monitor) && in_array($mode, ['instant', 'approved'], true);

		return [
			'event' => $event,
			'competition_code' => $competitionCode,
			'monitor' => $monitor,
			'mode' => $mode,
			'visible' => $visible,
			'refresh' => 10,
			'refresh_enabled' => $event ? (int) $event->live_auto_refresh === 1 : false,
			'competition' => $this->getCompetition($competitionCode),
			'items' => $event && $visible ? $this->getLiveItems((int) $event->event_year, $competitionCode, $mode) : [],
		];
	}

	private function getLiveMode(int $eventYear, string $competitionCode): string
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select($db->quoteName('live_mode'))
			->from($db->quoteName('#__schiebenscheeten_event_competitions'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->where($db->quoteName('competition_code') . ' = ' . $db->quote($competitionCode));
		$db->setQuery($query);

		return (string) ($db->loadResult() ?: 'hidden');
	}

	private function getLiveItems(int $eventYear, string $competitionCode, string $mode): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'e.id',
				'e.main_has_twelve',
				'e.shootoff_active',
				'e.winner',
				'e.live_approved',
				'e.final_rank',
				'p.lastname',
				'p.firstname',
				'r.title AS rott_title',
				'GROUP_CONCAT(CASE WHEN s.round_type = "main" THEN CONCAT(s.shot_no, "=", s.value) END ORDER BY s.shot_no SEPARATOR " | ") AS main_values',
				'GROUP_CONCAT(CASE WHEN s.round_type = "shootoff" THEN CONCAT(s.round_no, ".", s.shot_no, "=", s.value) END ORDER BY s.round_no, s.shot_no SEPARATOR " | ") AS shootoff_values',
			])
			->from($db->quoteName('#__schiebenscheeten_shooting_entries', 'e'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = e.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = e.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_shooting_shots', 's') . ' ON s.entry_id = e.id')
			->where('e.event_year = ' . (int) $eventYear)
			->where('e.competition_code = ' . $db->quote($competitionCode))
			->group('e.id')
			->order('e.winner DESC, e.shootoff_active DESC, e.main_has_twelve DESC, p.lastname ASC, p.firstname ASC');

		if ($mode === 'approved') {
			$query->where('e.live_approved = 1');
		}

		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getCompetition(string $competitionCode): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_competitions'))
			->where($db->quoteName('code') . ' = ' . $db->quote($competitionCode));
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}
}
