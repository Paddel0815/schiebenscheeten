<?php

namespace Harpstedt\Module\SchiebenscheetenRottpokalLocks\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Registry\Registry;

class RottpokalLocksHelper
{
	public static function getData(Registry $params): array
	{
		$db = Factory::getContainer()->get(DatabaseInterface::class);
		$event = self::getTargetEvent($db, (int) $params->get('target_year', 0));
		$showEmptyRotts = (bool) $params->get('show_empty_rotts', 1);
		$groups = self::getRottGroups($db, $showEmptyRotts);

		if (!$event) {
			return [
				'event' => null,
				'target_year' => 0,
				'total' => 0,
				'groups' => $groups,
				'show_reasons' => (bool) $params->get('show_reasons', 1),
			];
		}

		$targetYear = (int) ($event->calendar_year ?: $event->event_year);
		$items = self::getLockedItems($db, $targetYear, (int) $params->get('max_items', 0));

		foreach ($items as $item) {
			$rottId = (int) $item->rott_id;

			if (!isset($groups[$rottId])) {
				$groups[$rottId] = [
					'id' => $rottId,
					'title' => (string) ($item->rott_title ?: 'Ohne Rott'),
					'items' => [],
				];
			}

			$groups[$rottId]['items'][] = $item;
		}

		if (!$showEmptyRotts) {
			$groups = array_filter($groups, static fn(array $group): bool => !empty($group['items']));
		}

		return [
			'event' => $event,
			'target_year' => $targetYear,
			'total' => count($items),
			'groups' => $groups,
			'show_reasons' => (bool) $params->get('show_reasons', 1),
		];
	}

	private static function getTargetEvent(DatabaseInterface $db, int $targetYear): ?object
	{
		$query = $db->getQuery(true)
			->select(['event_year', 'calendar_year', 'operation_mode', 'title', 'is_active'])
			->from($db->quoteName('#__schiebenscheeten_events'));

		if ($targetYear > 0) {
			$query->where('(' . $db->quoteName('calendar_year') . ' = ' . (int) $targetYear . ' OR ' . $db->quoteName('event_year') . ' = ' . (int) $targetYear . ')')
				->order($db->quoteName('is_active') . ' DESC');
		} else {
			$query->where($db->quoteName('is_active') . ' = 1');
		}

		$query->order($db->quoteName('calendar_year') . ' DESC')
			->order($db->quoteName('event_year') . ' DESC');
		$db->setQuery($query, 0, 1);
		$event = $db->loadObject();

		if ($event || $targetYear > 0) {
			return $event ?: null;
		}

		$query = $db->getQuery(true)
			->select(['event_year', 'calendar_year', 'operation_mode', 'title', 'is_active'])
			->from($db->quoteName('#__schiebenscheeten_events'))
			->order($db->quoteName('calendar_year') . ' DESC')
			->order($db->quoteName('event_year') . ' DESC');
		$db->setQuery($query, 0, 1);

		return $db->loadObject() ?: null;
	}

	private static function getRottGroups(DatabaseInterface $db, bool $includeEmpty): array
	{
		if (!$includeEmpty) {
			return [];
		}

		$query = $db->getQuery(true)
			->select(['id', 'title'])
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('published') . ' = 1')
			->order($db->quoteName('ordering') . ' ASC');
		$db->setQuery($query);
		$groups = [];

		foreach ($db->loadObjectList() ?: [] as $rott) {
			$groups[(int) $rott->id] = [
				'id' => (int) $rott->id,
				'title' => (string) $rott->title,
				'items' => [],
			];
		}

		return $groups;
	}

	private static function getLockedItems(DatabaseInterface $db, int $targetYear, int $maxItems): array
	{
		$query = $db->getQuery(true)
			->select([
				'p.id',
				'p.lastname',
				'p.firstname',
				'COALESCE(p.current_rott_id, 0) AS rott_id',
				'COALESCE(r.title, ' . $db->quote('Ohne Rott') . ') AS rott_title',
				'e.calendar_year AS source_year',
				'rp.participated',
				'rp.top_three',
				'rp.rank_in_rott',
				'rp.manual_locked',
				'rp.lock_until_year',
			])
			->from($db->quoteName('#__schiebenscheeten_rottpokal_entries', 'rp'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_events', 'e') . ' ON e.event_year = rp.event_year')
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = rp.participant_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = p.current_rott_id')
			->where($db->quoteName('p.is_deceased') . ' = 0')
			->where('('
				. '(' . $db->quoteName('rp.participated') . ' = 1 AND ' . $db->quoteName('e.calendar_year') . ' = ' . ((int) $targetYear - 1) . ')'
				. ' OR (' . $db->quoteName('rp.top_three') . ' = 1 AND ' . $db->quoteName('e.calendar_year') . ' >= ' . ((int) $targetYear - 2) . ' AND ' . $db->quoteName('e.calendar_year') . ' < ' . (int) $targetYear . ')'
				. ' OR (' . $db->quoteName('rp.manual_locked') . ' = 1 AND ' . $db->quoteName('rp.lock_until_year') . ' >= ' . (int) $targetYear . ')'
				. ')')
			->order($db->quoteName('r.ordering') . ' ASC')
			->order($db->quoteName('p.lastname') . ' ASC')
			->order($db->quoteName('p.firstname') . ' ASC')
			->order($db->quoteName('e.calendar_year') . ' DESC');
		$db->setQuery($query);
		$rows = $db->loadObjectList() ?: [];
		$items = [];

		foreach ($rows as $row) {
			$id = (int) $row->id;

			if (!isset($items[$id])) {
				$items[$id] = (object) [
					'id' => $id,
					'lastname' => (string) $row->lastname,
					'firstname' => (string) $row->firstname,
					'rott_id' => (int) $row->rott_id,
					'rott_title' => (string) $row->rott_title,
					'reasons' => [],
				];
			}

			foreach (self::buildReasons($row, $targetYear) as $key => $reason) {
				$items[$id]->reasons[$key] = $reason;
			}
		}

		$items = array_values($items);

		if ($maxItems > 0) {
			$items = array_slice($items, 0, $maxItems);
		}

		return $items;
	}

	private static function buildReasons(object $row, int $targetYear): array
	{
		$sourceYear = (int) $row->source_year;
		$reasons = [];

		if ((int) $row->participated === 1 && $sourceYear === $targetYear - 1) {
			$reasons['participated-' . $sourceYear] = 'Teilnehmer ' . $sourceYear;
		}

		if ((int) $row->top_three === 1 && $sourceYear >= $targetYear - 2 && $sourceYear < $targetYear) {
			$rank = (int) ($row->rank_in_rott ?? 0);
			$reasons['top-three-' . $sourceYear] = 'Top 3 ' . $sourceYear . ($rank > 0 ? ' (Platz ' . $rank . ')' : '');
		}

		if ((int) $row->manual_locked === 1 && (int) $row->lock_until_year >= $targetYear) {
			$reasons['manual-' . (int) $row->lock_until_year] = 'manuell bis ' . (int) $row->lock_until_year;
		}

		return $reasons;
	}
}
