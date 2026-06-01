<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class OfficerModel extends CorporalModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$canAll = $access->canViewAll($user);
		$canRottOfficer = $access->hasRottRole('officer_rott', $user);

		if (!$canAll && !$canRottOfficer) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$activeEvent = $access->requireActiveEvent();
		$requestedEventYear = Factory::getApplication()->input->getInt('event_year', 0);
		$event = $requestedEventYear > 0 ? ($this->getEvent($requestedEventYear) ?: $activeEvent) : $activeEvent;
		$calendarYear = (int) ($event->calendar_year ?: $event->event_year);
		$targetYearOptions = $this->getAnniversaryTargetOptions();
		$targetYear = $this->normaliseTargetYear(Factory::getApplication()->input->getInt('target_year', $calendarYear + 1), $targetYearOptions[1] ?? $targetYearOptions[0], $targetYearOptions);
		$rottId = $canAll ? Factory::getApplication()->input->getInt('rott_id', 0) : (int) $access->requireRott($user);
		$includeArchive = Factory::getApplication()->input->getBool('archive', false);

		return [
			'event' => $event,
			'events' => $this->getEvents(),
			'active_event_year' => (int) $activeEvent->event_year,
			'target_year' => $targetYear,
			'target_year_options' => $targetYearOptions,
			'rott_id' => $rottId,
			'rotts' => $this->getRottOptions(),
			'items' => $this->getAnniversaryPeople($rottId, $includeArchive, $event),
			'anniversaries' => $this->getAnniversaryOverview($targetYear, $rottId, $includeArchive, $event),
			'can_edit_honors' => false,
			'can_all' => $canAll,
			'include_archive' => $includeArchive,
		];
	}
}
