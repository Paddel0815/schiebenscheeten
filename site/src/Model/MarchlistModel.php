<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\ParticipantTestScopeService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class MarchlistModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user) && !$access->canViewRott($user) && !$access->canViewAll($user) && !$access->hasRottRole('officer_rott', $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$app = Factory::getApplication();
		$activeEvent = $access->getActiveEvent();
		$years = $this->getYears($activeEvent);
		$defaultYear = $activeEvent ? (int) (($activeEvent->calendar_year ?? 0) ?: $activeEvent->event_year) : (int) ($years[0] ?? date('Y'));
		$year = $app->input->getInt('year', $defaultYear);
		$canAll = $access->canViewAll($user);
		$isRottOfficer = $access->hasRottRole('officer_rott', $user);
		$canSelectRott = $access->canRegister($user) || $access->canViewRott($user) || $canAll || $isRottOfficer;
		$userRottId = (int) ($access->getUserRottId($user) ?? 0);
		$rottId = $canSelectRott ? $app->input->getInt('rott_id', $userRottId) : (int) $access->requireRott($user);
		$includeArchive = $app->input->getBool('archive', false);
		$search = trim($app->input->getString('q', ''));

		return [
			'active_event' => $activeEvent,
			'year' => $year,
			'years' => $years,
			'rott_id' => $rottId,
			'user_rott_id' => $userRottId,
			'rotts' => $this->getRottOptions(),
			'items' => $this->getItems($year, $rottId, $includeArchive, $search, $activeEvent),
			'totals' => $this->getTotals($year, $rottId, $includeArchive, $search, $activeEvent),
			'can_all' => $canAll,
			'can_select_rott' => $canSelectRott,
			'include_archive' => $includeArchive,
			'search' => $search,
			'loaded_at' => Factory::getDate()->toSql(),
			'loaded_at_label' => $this->localNow('d.m.Y H:i'),
		];
	}

	private function localNow(string $format): string
	{
		return (new \DateTimeImmutable('now', new \DateTimeZone($this->localTimezone())))->format($format);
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

	private function getItems(int $year, int $rottId, bool $includeArchive, string $search, ?object $event): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'mh.id AS history_id',
				'mh.marched_year',
				'mh.rott_id AS history_rott_id',
				'mh.source',
				'mh.notes AS history_notes',
				'p.id AS participant_id',
				'p.lastname',
				'p.firstname',
				'p.city',
				'p.birth_year',
				'p.current_rott_id',
				'p.marched_since_year',
				'p.status_code',
				'p.is_deceased',
				'hr.title AS history_rott_title',
				'cr.title AS current_rott_title',
				'reg.id AS registration_id',
				'reg.competition_code',
				'(SELECT COUNT(DISTINCT ' . $db->quoteName('mhc.marched_year') . ') FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhc') . ' WHERE mhc.participant_id = p.id) AS marched_year_count',
				'(SELECT GROUP_CONCAT(DISTINCT ' . $db->quoteName('mhy.marched_year') . ' ORDER BY ' . $db->quoteName('mhy.marched_year') . ' SEPARATOR ", ") FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhy') . ' WHERE mhy.participant_id = p.id) AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_march_history', 'mh'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = mh.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'hr') . ' ON hr.id = mh.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'cr') . ' ON cr.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_registrations', 'reg') . ' ON reg.participant_id = p.id AND reg.event_year = mh.marched_year')
			->where($db->quoteName('mh.marched_year') . ' = ' . (int) $year)
			->order($db->quoteName('hr.ordering') . ' ASC')
			->order($db->quoteName('p.lastname') . ' ASC')
			->order($db->quoteName('p.firstname') . ' ASC');

		if ($rottId > 0) {
			$query->where($db->quoteName('mh.rott_id') . ' = ' . (int) $rottId);
		}

		if (!$includeArchive) {
			$query->where($db->quoteName('p.is_deceased') . ' = 0');
		}

		$this->applyParticipantScope($query, 'p', $event);
		$this->applySearch($query, $search);
		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getTotals(int $year, int $rottId, bool $includeArchive, string $search, ?object $event): object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'COUNT(DISTINCT p.id) AS people',
				'COUNT(*) AS history_rows',
			])
			->from($db->quoteName('#__schiebenscheeten_march_history', 'mh'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = mh.participant_id')
			->where($db->quoteName('mh.marched_year') . ' = ' . (int) $year);

		if ($rottId > 0) {
			$query->where($db->quoteName('mh.rott_id') . ' = ' . (int) $rottId);
		}

		if (!$includeArchive) {
			$query->where($db->quoteName('p.is_deceased') . ' = 0');
		}

		$this->applyParticipantScope($query, 'p', $event);
		$this->applySearch($query, $search);
		$db->setQuery($query);

		return $db->loadObject() ?: (object) ['people' => 0, 'history_rows' => 0];
	}

	private function applySearch(object $query, string $search): void
	{
		$terms = preg_split('/\s+/', trim($search)) ?: [];
		$db = $this->getDatabase();

		foreach ($terms as $term) {
			$term = trim((string) $term);

			if ($term === '') {
				continue;
			}

			$like = $db->quote('%' . $db->escape($term, true) . '%', false);
			$query->where(
				'(' . $db->quoteName('p.lastname') . ' LIKE ' . $like
				. ' OR ' . $db->quoteName('p.firstname') . ' LIKE ' . $like
				. ' OR CONCAT(p.firstname, " ", p.lastname) LIKE ' . $like
				. ' OR CONCAT(p.lastname, " ", p.firstname) LIKE ' . $like
				. ')'
			);
		}
	}

	private function getYears(?object $event): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('DISTINCT ' . $db->quoteName('mh.marched_year'))
			->from($db->quoteName('#__schiebenscheeten_march_history', 'mh'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = mh.participant_id')
			->order($db->quoteName('mh.marched_year') . ' DESC');
		$this->applyParticipantScope($query, 'p', $event);
		$db->setQuery($query);

		return array_map('intval', $db->loadColumn() ?: []);
	}

	private function applyParticipantScope(object $query, string $alias, ?object $event): void
	{
		if ($event) {
			ParticipantTestScopeService::create()->applySearchScope($query, $alias, $event);
			return;
		}

		$db = $this->getDatabase();
		$query->where($db->quoteName($alias . '.test_event_year') . ' IS NULL');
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
}
