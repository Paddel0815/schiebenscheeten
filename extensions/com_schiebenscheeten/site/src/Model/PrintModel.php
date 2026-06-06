<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class PrintModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canPrintRott($user)) {
			throw new \RuntimeException('Nicht berechtigt.');
		}

		$event = $access->requireActiveEvent();
		$type = Factory::getApplication()->input->getCmd('type', 'registrations');
		$rottId = Factory::getApplication()->input->getInt('rott_id', 0);
		$competitionCode = Factory::getApplication()->input->getCmd('competition_code', '');
		$type = in_array($type, ['registrations', 'cash', 'afterparty', 'afterparty_cash', 'shooting'], true) ? $type : 'registrations';
		$canPrintAll = $access->canPrintAll($user);
		$canPrintMoney = $access->canPrintMoney($user);
		$userRottId = (int) ($access->getUserRottId($user) ?? 0);

		if (!$canPrintAll) {
			if ($userRottId <= 0) {
				throw new \RuntimeException('Kein Rott für den Druck zugeordnet.');
			}

			$rottId = $userRottId;
		}

		if (($type === 'cash' || $type === 'afterparty_cash') && !$canPrintMoney) {
			throw new \RuntimeException('Nicht berechtigt für Kassenlisten.');
		}

		if (($type === 'cash' || $type === 'afterparty_cash') && $rottId <= 0) {
			if ($userRottId > 0) {
				$rottId = $userRottId;
			} else {
				throw new \RuntimeException('Kassenlisten werden nur rottweise erstellt.');
			}
		}

		if ($type === 'shooting' && $competitionCode === '') {
			$competitionCode = '2';
		}

		$items = $this->getItems((int) $event->event_year, $type, $rottId, $competitionCode);
		$showDonationColumn = ($type === 'cash' || $type === 'afterparty_cash') && $rottId > 0 && $userRottId > 0 && $rottId === $userRottId;
		$items = $this->prepareDonationVisibility($items, $access, $user, $type, $showDonationColumn);

		return [
			'event' => $event,
			'type' => $type,
			'rott_id' => $rottId,
			'competition_code' => $competitionCode,
			'autoprint' => Factory::getApplication()->input->getBool('autoprint', false),
			'can_print_all' => $canPrintAll,
			'can_print_money' => $canPrintMoney,
			'show_donation_column' => $showDonationColumn,
			'competition' => $competitionCode !== '' ? $this->getCompetition($competitionCode) : null,
			'items' => $items,
			'totals' => $this->calculateTotals($items, $type),
		];
	}

	private function getItems(int $eventYear, string $type, int $rottId, string $competitionCode): array
	{
		if ($type === 'shooting') {
			return $this->getShootingItems($eventYear, $rottId, $competitionCode);
		}

		$db = $this->getDatabase();
		$isAfterparty = $type === 'afterparty' || $type === 'afterparty_cash';
		$table = $isAfterparty ? '#__schiebenscheeten_afterparty_registrations' : '#__schiebenscheeten_registrations';
		$alias = $isAfterparty ? 'a' : 'reg';
		$select = [
			$alias . '.*',
			'p.lastname',
			'p.firstname',
			'p.city',
			'p.birth_year',
			'r.title AS rott_title',
		];
		$query = $db->getQuery(true)
			->select($select)
			->from($db->quoteName($table, $alias))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = ' . $alias . '.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = ' . $alias . '.rott_id')
			->where($alias . '.event_year = ' . (int) $eventYear)
			->order('p.lastname ASC, p.firstname ASC');

		if (!$isAfterparty) {
			$query->select([
				'c.title AS competition_title',
				'c.short_title AS competition_short_title',
			])
				->join('LEFT', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = ' . $alias . '.competition_code');
		}

		if ($rottId > 0) {
			$query->where($alias . '.rott_id = ' . (int) $rottId);
		}

		if ($type === 'registrations' && $competitionCode !== '') {
			$query->where($alias . '.competition_code = ' . $db->quote($competitionCode));
		}

		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function prepareDonationVisibility(array $items, AccessService $access, object $user, string $type, bool $showDonationColumn): array
	{
		if ($type !== 'cash' && $type !== 'afterparty_cash') {
			return $items;
		}

		foreach ($items as $item) {
			$item->can_view_donation = $showDonationColumn;

			if (!$item->can_view_donation) {
				$item->donation_amount = null;
			}
		}

		return $items;
	}

	private function calculateTotals(array $items, string $type): object
	{
		if ($type === 'shooting') {
			return (object) [
				'count_items' => count($items),
				'amount_total' => 0,
				'donation_total' => 0,
			];
		}

		$amount = 0.0;
		$donation = 0.0;

		foreach ($items as $item) {
			$amount += (float) (($type === 'afterparty' || $type === 'afterparty_cash') ? ($item->amount ?? 0) : ($item->main_fee ?? 0));
			$donation += ($item->donation_amount ?? null) === null ? 0 : (float) $item->donation_amount;
		}

		return (object) [
			'count_items' => count($items),
			'amount_total' => $amount,
			'donation_total' => $donation,
		];
	}

	private function getShootingItems(int $eventYear, int $rottId, string $competitionCode): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'reg.id AS registration_id',
				'reg.event_year',
				'reg.competition_code',
				'p.id AS participant_id',
				'p.lastname',
				'p.firstname',
				'p.city',
				'p.birth_year',
				'p.marched_since_year',
				'r.title AS rott_title',
				'se.id AS shooting_entry_id',
				'se.main_has_twelve',
				'se.shootoff_active',
				'se.winner',
				'se.final_rank',
				'GROUP_CONCAT(CASE WHEN s.round_type = "main" THEN CONCAT(s.shot_no, "=", s.value) END ORDER BY s.shot_no SEPARATOR " | ") AS main_values',
				'GROUP_CONCAT(CASE WHEN s.round_type = "shootoff" THEN CONCAT(s.round_no, ".", s.shot_no, "=", s.value) END ORDER BY s.round_no, s.shot_no SEPARATOR " | ") AS shootoff_values',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = reg.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_shooting_entries', 'se') . ' ON se.registration_id = reg.id AND se.event_year = reg.event_year AND se.competition_code = reg.competition_code')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_shooting_shots', 's') . ' ON s.entry_id = se.id')
			->where('reg.event_year = ' . (int) $eventYear)
			->where('reg.competition_code = ' . $db->quote($competitionCode))
			->group('reg.id')
			->order('p.lastname ASC, p.firstname ASC');

		if ($rottId > 0) {
			$query->where('reg.rott_id = ' . (int) $rottId);
		}

		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getTotals(int $eventYear, string $type, int $rottId, string $competitionCode): object
	{
		if ($type === 'shooting') {
			$count = count($this->getShootingItems($eventYear, $rottId, $competitionCode));

			return (object) [
				'count_items' => $count,
				'amount_total' => 0,
				'donation_total' => 0,
			];
		}

		$db = $this->getDatabase();
		$isAfterparty = $type === 'afterparty' || $type === 'afterparty_cash';
		$table = $isAfterparty ? '#__schiebenscheeten_afterparty_registrations' : '#__schiebenscheeten_registrations';
		$amountField = $isAfterparty ? 'amount' : 'main_fee';
		$query = $db->getQuery(true)
			->select([
				'COUNT(*) AS count_items',
				'SUM(' . $db->quoteName($amountField) . ') AS amount_total',
				'SUM(' . $db->quoteName('donation_amount') . ') AS donation_total',
			])
			->from($db->quoteName($table))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);

		if ($rottId > 0) {
			$query->where($db->quoteName('rott_id') . ' = ' . (int) $rottId);
		}

		if ($type === 'registrations' && $competitionCode !== '') {
			$query->where($db->quoteName('competition_code') . ' = ' . $db->quote($competitionCode));
		}

		$db->setQuery($query);

		return $db->loadObject() ?: (object) ['count_items' => 0, 'amount_total' => 0, 'donation_total' => 0];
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
