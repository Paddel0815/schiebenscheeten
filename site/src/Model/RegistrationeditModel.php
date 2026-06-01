<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Harpstedt\Component\Schiebenscheeten\Site\Service\EligibilityService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class RegistrationeditModel extends BaseDatabaseModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();

		if (!$access->canRegister($user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$event = $access->requireActiveEvent();
		$id = Factory::getApplication()->input->getInt('id', 0);
		$item = $id > 0 ? $this->getRegistration($id, (int) $event->event_year) : null;

		if (!$item) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_PARTICIPANT'));
		}

		$rottId = (int) $access->requireRott($user);

		if (!$access->canViewAll($user) && (int) $item->rott_id !== $rottId) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$competitions = $this->getCompetitions();
		$eligibility = new EligibilityService();
		$allowed = $eligibility->allowedCompetitions($item, $event);
		$currentCompetition = (string) $item->competition_code;

		if ($currentCompetition !== '' && !in_array($currentCompetition, $allowed, true)) {
			$allowed[] = $currentCompetition;
		}

		return [
			'event' => $event,
			'item' => $item,
			'competitions' => $competitions,
			'allowed_competitions' => $allowed,
			'can_view_money' => $access->canViewMoney($user),
			'can_view_donation' => $access->isDonationOwner($item, $user),
		];
	}

	private function getRegistration(int $id, int $eventYear): ?object
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select([
				'reg.*',
				'p.id AS participant_id',
				'p.firstname',
				'p.lastname',
				'p.city',
				'p.birth_date',
				'p.birth_year',
				'p.marched_since_year',
				'p.phone',
				'p.email',
				'p.status_code',
				'p.household_confirmed',
				'p.is_former_king',
				'p.king_year',
				'p.notes AS participant_notes',
				'p.current_rott_id',
				'cr.title AS current_rott_title',
				'r.title AS rott_title',
				'c.title AS competition_title',
				'c.short_title AS competition_short_title',
				'(SELECT COUNT(DISTINCT ' . $db->quoteName('mhc.marched_year') . ') FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhc') . ' WHERE mhc.participant_id = p.id) AS marched_year_count',
				'(SELECT GROUP_CONCAT(DISTINCT ' . $db->quoteName('mhy.marched_year') . ' ORDER BY ' . $db->quoteName('mhy.marched_year') . ' SEPARATOR ", ") FROM ' . $db->quoteName('#__schiebenscheeten_march_history', 'mhy') . ' WHERE mhy.participant_id = p.id) AS marched_years',
			])
			->from($db->quoteName('#__schiebenscheeten_registrations', 'reg'))
			->join('INNER', $db->quoteName('#__schiebenscheeten_participants', 'p') . ' ON p.id = reg.participant_id')
			->join('INNER', $db->quoteName('#__schiebenscheeten_rotts', 'r') . ' ON r.id = reg.rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_rotts', 'cr') . ' ON cr.id = p.current_rott_id')
			->join('LEFT', $db->quoteName('#__schiebenscheeten_competitions', 'c') . ' ON c.code = reg.competition_code')
			->where($db->quoteName('reg.id') . ' = ' . (int) $id)
			->where($db->quoteName('reg.event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		return $db->loadObject() ?: null;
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
}
