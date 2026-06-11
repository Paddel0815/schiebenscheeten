<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class RegistrationsModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user) && !$access->canViewRott($user) && !$access->canViewAll($user) && !$access->hasRottRole('officer_rott', $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();
		$canAll = $access->canViewAll($user);
		$requestedRottId = Factory::getApplication()->input->getInt('rott_id', 0);
		$userRottId = $access->getUserRottId($user);
		$rottId = $canAll ? ($requestedRottId ?: (int) ($userRottId ?? 0)) : (int) $access->requireRott($user);
		$items = $this->getRegistrations((int) $event->event_year, $rottId);
		$calendarYear = (int) ($event->calendar_year ?: $event->event_year);
		$canViewDonationColumn = $rottId > 0 && (int) ($userRottId ?? 0) === $rottId;
		$items = $this->prepareDonationVisibility($items, $access, $user, $canViewDonationColumn);

		return [
			'event' => $event,
			'event_year' => (int) $event->event_year,
			'rott_id' => $rottId,
			'user_rott_id' => (int) ($userRottId ?? 0),
			'rott' => $rottId > 0 ? $this->getRott($rottId) : null,
			'rotts' => $this->getRottOptions(),
			'items' => $items,
			'totals' => $this->calculateTotals($items, $calendarYear),
			'competition_totals' => $this->getCompetitionTotals((int) $event->event_year, $rottId),
			'can_all' => $canAll,
			'can_edit' => $access->canRegister($user),
			'can_view_money' => $access->canViewMoney($user),
			'can_view_donation_column' => $canViewDonationColumn,
			'loaded_at' => Factory::getDate()->toSql(),
			'loaded_at_label' => $this->localNow('H:i'),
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

	private function getRegistrations(int $eventYear, int $rottId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'reg.id',
				'reg.event_year',
				'reg.rott_id',
				'reg.competition_code',
				'reg.main_fee',
				'reg.donation_amount',
				'reg.notes',
				'reg.checked_in_at',
				'reg.checked_in_by',
				'reg.created',
				'reg.created_by',
				'p.id AS participant_id',
				'p.firstname',
				'p.lastname',
				'p.city',
				'p.birth_year',
				'p.marched_since_year',
				'p.status_code',
				'p.current_rott_id',
				'p.is_former_king',
				'p.king_year',
				'r.title AS rott_title',
				'cr.title AS current_rott_title',
				'c.title AS competition_title',
				'c.short_title AS competition_short_title',
				'u.name AS checked_in_by_name',
				'(SELECT COUNT(DISTINCT ' . $db->quoteName('mhc.marched_year') . ') FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhc') . ' WHERE mhc.participant_id = p.id) AS marched_year_count',
				'(SELECT GROUP_CONCAT(DISTINCT ' . $db->quoteName('mhy.marched_year') . ' ORDER BY ' . $db->quoteName('mhy.marched_year') . ' SEPARATOR ", ") FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhy') . ' WHERE mhy.participant_id = p.id) AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = reg.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'cr') . ' ON cr.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = reg.competition_code')
			->join('LEFT', $db->quoteName('#__users', 'u') . ' ON u.id = reg.checked_in_by')
			->where($db->quoteName('reg.event_year') . ' = ' . (int) $eventYear)
			->order($db->quoteName('r.ordering') . ' ASC')
			->order($db->quoteName('p.lastname') . ' ASC')
			->order($db->quoteName('p.firstname') . ' ASC');

		if ($rottId > 0) {
			$query->where($db->quoteName('reg.rott_id') . ' = ' . (int) $rottId);
		}

		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function prepareDonationVisibility(array $items, AccessService $access, object $user, bool $canShowDonationColumn): array
	{
		foreach ($items as $item) {
			$item->can_view_donation = $canShowDonationColumn;

			if (!$item->can_view_donation) {
				$item->donation_amount = null;
			}
		}

		return $items;
	}

	private function calculateTotals(array $items, int $calendarYear): object
	{
		$mainFee = 0.0;
		$donation = 0.0;
		$recruits = 0;

		foreach ($items as $item) {
			$mainFee += (float) ($item->main_fee ?? 0);
			$donation += $item->donation_amount === null ? 0 : (float) $item->donation_amount;

			if ((int) ($item->marched_since_year ?: 0) === $calendarYear) {
				$recruits++;
			}
		}

		return (object) [
			'registrations' => count($items),
			'recruits' => $recruits,
			'main_fee' => $mainFee,
			'donation_amount' => $donation,
			'total_amount' => $mainFee + $donation,
		];
	}

	private function getCompetitionTotals(int $eventYear, int $rottId): array
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'reg.competition_code',
				'c.short_title',
				'c.title',
				'COUNT(*) AS registrations',
				'SUM(reg.main_fee) AS main_fee',
				'SUM(reg.donation_amount) AS donation_amount',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('LEFT', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = reg.competition_code')
			->where($db->quoteName('reg.event_year') . ' = ' . (int) $eventYear)
			->group($db->quoteName(['reg.competition_code', 'c.short_title', 'c.title']))
			->order($db->quoteName('reg.competition_code') . ' ASC');

		if ($rottId > 0) {
			$query->where($db->quoteName('reg.rott_id') . ' = ' . (int) $rottId);
		}

		$db->setQuery($query);

		return $db->loadObjectList() ?: [];
	}

	private function getRott(int $rottId): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('id, title, alias')
			->from($db->quoteName('#__schiebenscheeten_rotts'))
			->where($db->quoteName('id') . ' = ' . (int) $rottId);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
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
