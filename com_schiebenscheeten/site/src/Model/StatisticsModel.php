<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\ParticipantTestScopeService;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class StatisticsModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$db = $this->getDatabase();
		$app = Factory::getApplication();

		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('operation_mode') . ' = ' . $db->quote('live'))
			->order($db->quoteName('event_year') . ' DESC');
		$allEvents = $db->setQuery($query)->loadObjectList();

		$currentYear = $this->currentCalendarYear();
		$filterYear = $app->getUserStateFromRequest('com_schiebenscheeten.statistics.event_year', 'filter_event_year', 0, 'int');

		$event = null;

		if ($filterYear > 0) {
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__schiebenscheeten_events'))
				->where($db->quoteName('event_year') . ' = ' . (int) $filterYear);
			$event = $db->setQuery($query, 0, 1)->loadObject();
		}

		if (!$event) {
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__schiebenscheeten_events'))
				->where($db->quoteName('is_active') . ' = 1')
				->order($db->quoteName('calendar_year') . ' DESC');
			$event = $db->setQuery($query, 0, 1)->loadObject();
		}

		if (!$event) {
			return [
				'event' => null,
				'all_events' => $allEvents,
				'event_context' => [],
				'calendar_year' => $currentYear,
				'is_test_event' => false,
				'loaded_at_label' => $this->localNow('H:i'),
				'totals' => $this->emptyTotals(),
				'rott_stats' => [],
				'competition_stats' => [],
				'anniversary_years' => [],
			];
		}

		$calendarYear = (int) ($event->calendar_year ?: $currentYear);
		$targetYears = [$calendarYear];
		$anniversaryYears = $this->getAnniversaryStats($targetYears, $event);
		$rottStats = $this->getRottStats((int) $event->event_year, $calendarYear, $anniversaryYears[$calendarYear]['by_rott'] ?? []);
		$competitionStats = $this->getCompetitionStats((int) $event->event_year);
		$totals = $this->calculateTotals($rottStats, $anniversaryYears[$calendarYear]['total'] ?? 0);

		return [
			'event' => $event,
			'event_context' => [],
			'calendar_year' => $calendarYear,
			'is_test_event' => false,
			'loaded_at_label' => $this->localNow('H:i'),
			'totals' => $totals,
			'rott_stats' => $rottStats,
			'competition_stats' => $competitionStats,
			'anniversary_years' => $anniversaryYears,
			'all_events' => $allEvents,
		];
	}

	private function getCurrentLiveEvent(int $calendarYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('calendar_year') . ' = ' . (int) $calendarYear)
			->where($db->quoteName('operation_mode') . ' = ' . $db->quote('live'))
			->order($db->quoteName('is_active') . ' DESC');
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private function emptyTotals(): object
	{
		return (object) [
			'registrations' => 0,
			'afterparty_registrations' => 0,
			'recruits' => 0,
			'anniversaries' => 0,
		];
	}

	private function calculateTotals(array $rottStats, int $anniversaries): object
	{
		$totals = $this->emptyTotals();

		foreach ($rottStats as $rott) {
			$totals->registrations += (int) $rott['registrations'];
			$totals->afterparty_registrations += (int) $rott['afterparty_registrations'];
			$totals->recruits += (int) $rott['recruits'];
		}

		$totals->anniversaries = $anniversaries;

		return $totals;
	}

	private function getRottStats(int $eventYear, int $calendarYear, array $anniversariesByRott): array
	{
		$db = $this->getDatabase();

		$query = $db->getQuery(true)
			->select([
				'r.id',
				'r.title',
				'COUNT(DISTINCT reg.id) AS registrations',
				'COUNT(DISTINCT CASE WHEN p.marched_since_year = ' . (int) $calendarYear . ' THEN reg.id END) AS recruits',
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'r'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' ON reg.rott_id = r.id AND reg.event_year = ' . (int) $eventYear)
			->join('LEFT', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id')
			->where($db->quoteName('r.published') . ' = 1')
			->group('r.id, r.title, r.ordering')
			->order($db->quoteName('r.ordering') . ' ASC');
		$db->setQuery($query);
		$rotts = $db->loadObjectList() ?: [];

		$query = $db->getQuery(true)
			->select([
				'r.id',
				'COUNT(DISTINCT areg.id) AS afterparty_registrations',
			])
			->from($db->quoteName('#__schiebenscheeten_rotts', 'r'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_afterparty_registrations', 'areg') . ' ON areg.rott_id = r.id AND areg.event_year = ' . (int) $eventYear)
			->where($db->quoteName('r.published') . ' = 1')
			->group('r.id');
		$db->setQuery($query);

		$afterpartyCounts = [];
		foreach ($db->loadObjectList() ?: [] as $row) {
			$afterpartyCounts[(int) $row->id] = (int) $row->afterparty_registrations;
		}

		$rows = [];

		foreach ($rotts as $row) {
			$rottId = (int) $row->id;
			$registrations = (int) $row->registrations;

			$rows[] = [
				'id' => $rottId,
				'title' => (string) $row->title,
				'registrations' => $registrations,
				'afterparty_registrations' => (int) ($afterpartyCounts[$rottId] ?? 0),
				'recruits' => (int) $row->recruits,
				'anniversaries' => (int) ($anniversariesByRott[$rottId] ?? 0),
			];
		}

		return $rows;
	}

	private function getCompetitionStats(int $eventYear): array
	{
		$db = $this->getDatabase();
		$registrationCounts = $this->loadGroupedCounts('#__schiebenscheeten_registrations', $eventYear, 'competition_code');
		$shootingCounts = $this->loadGroupedCounts('#__schiebenscheeten_shooting_entries', $eventYear, 'competition_code');
		$query = $db->getQuery(true)
			->select(['code', 'title', 'short_title'])
			->from($db->quoteName('#__schiebenscheeten_competitions'))
			->where($db->quoteName('published') . ' = 1')
			->where($db->quoteName('code') . ' <> ' . $db->quote('RP'))
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);

		$rows = [];

		foreach ($db->loadObjectList() ?: [] as $competition) {
			$code = (string) $competition->code;

			$rows[] = [
				'code' => $code,
				'title' => (string) ($competition->short_title ?: $competition->title),
				'participants' => (int) ($registrationCounts[$code] ?? 0),
				'shooting_entries' => (int) ($shootingCounts[$code] ?? 0),
			];
		}

		usort($rows, static function (array $left, array $right): int {
			$order = ['2' => 1, '4' => 2, '1' => 3, '3' => 4];

			return ($order[$left['code']] ?? 99) <=> ($order[$right['code']] ?? 99);
		});

		return $rows;
	}

	private function loadGroupedCounts(string $table, int $eventYear, string $groupField): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([$db->quoteName($groupField) . ' AS group_key', 'COUNT(*) AS total'])
			->from($db->quoteName($table))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear)
			->group($db->quoteName($groupField));
		$db->setQuery($query);

		$counts = [];

		foreach ($db->loadObjectList() ?: [] as $row) {
			$counts[(string) $row->group_key] = (int) $row->total;
		}

		return $counts;
	}

	private function getAnniversaryStats(array $targetYears, object $event): array
	{
		$targets = [40, 50, 60, 70];
		$stats = [];
		$targetYears = array_values(array_unique(array_filter(array_map('intval', $targetYears))));

		foreach ($targetYears as $targetYear) {
			$stats[$targetYear] = [
				'year' => (int) $targetYear,
				'total' => 0,
				'by_target' => array_fill_keys($targets, 0),
				'by_rott' => [],
			];
		}

		if (!$targetYears) {
			return $stats;
		}

		$db = $this->getDatabase();
		$yearList = implode(',', $targetYears);
		$anniversaryMatch = [];
		$select = [
			'mh.marched_year AS target_year',
			'mh.rott_id',
		];

		foreach ($targets as $target) {
			$field = $db->quoteName('p.anniversary_' . $target);
			$anniversaryMatch[] = $field . ' = ' . $db->quoteName('mh.marched_year');
			$select[] = 'COUNT(DISTINCT CASE WHEN ' . $field . ' = ' . $db->quoteName('mh.marched_year') . ' THEN ' . $db->quoteName('p.id') . ' END) AS total_' . (int) $target;
		}

		$select[] = 'COUNT(DISTINCT CASE WHEN (' . implode(' OR ', $anniversaryMatch) . ') THEN ' . $db->quoteName('p.id') . ' END) AS total';

		$query = $db->getQuery(true)
			->select($select)
			->from($db->quoteName('#__schiebenscheeten_participants', 'p'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_march_history', 'mh') . ' ON mh.participant_id = p.id')
			->where($db->quoteName('p.is_deceased') . ' = 0')
			->where($db->quoteName('mh.marched_year') . ' IN (' . $yearList . ')')
			->where('(' . implode(' OR ', array_map(static fn(int $target): string => $db->quoteName('p.anniversary_' . $target) . ' IN (' . $yearList . ')', $targets)) . ')')
			->group('mh.marched_year, mh.rott_id');
		ParticipantTestScopeService::create()->applySearchScope($query, 'p', $event);
		$db->setQuery($query);

		foreach ($db->loadObjectList() ?: [] as $row) {
			$rowTargetYear = (int) $row->target_year;
			$rottId = (int) ($row->rott_id ?? 0);
			$count = (int) $row->total;

			foreach ($targetYears as $targetYear) {
				if ($rowTargetYear !== (int) $targetYear) {
					continue;
				}

				foreach ($targets as $target) {
					$targetCount = (int) ($row->{'total_' . (int) $target} ?? 0);

					if ($targetCount <= 0) {
						continue;
					}

					$stats[$targetYear]['by_target'][$target] += $targetCount;
				}

				$stats[$targetYear]['total'] += $count;

				if ($rottId > 0) {
					$stats[$targetYear]['by_rott'][$rottId] = (int) ($stats[$targetYear]['by_rott'][$rottId] ?? 0) + $count;
				}
			}
		}

		return $stats;
	}

	private function localNow(string $format): string
	{
		return (new \DateTimeImmutable('now', new \DateTimeZone($this->localTimezone())))->format($format);
	}

	private function currentCalendarYear(): int
	{
		return (int) $this->localNow('Y');
	}

	private function localTimezone(): string
	{
		$timezone = (string) (Factory::getApplication()->getIdentity()->getParam('timezone') ?: Factory::getApplication()->get('offset') ?: 'Europe/Berlin');

		if (in_array($timezone, ['UTC', 'Etc/UTC', 'GMT'], true)) {
			return 'Europe/Berlin';
		}

		try {
			new \DateTimeZone($timezone);
			return $timezone;
		} catch (\Throwable) {
			return 'Europe/Berlin';
		}
	}
}
