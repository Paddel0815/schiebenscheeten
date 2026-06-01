<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Model;

defined('_JEXEC') or die;

use Harpstedt\Component\Schiebenscheeten\Site\Service\AccessService;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class PeoplelistModel extends CorporalModel
{
	public function getData(): array
	{
		$access = AccessService::create();
		$user = $access->requireUser();
		$app = Factory::getApplication();

		if (!$access->canRegister($user) && !$access->canViewRott($user) && !$access->canViewAll($user) && !$access->hasRottRole('officer_rott', $user)) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NOT_ALLOWED'));
		}

		$activeEvent = $access->requireActiveEvent();
		$requestedEventYear = $app->input->getInt('event_year', 0);
		$event = $requestedEventYear > 0 ? ($this->getEvent($requestedEventYear) ?: $activeEvent) : $activeEvent;
		$calendarYear = (int) ($event->calendar_year ?: $event->event_year);
		$targetYearOptions = $this->getAnniversaryTargetOptions();
		$targetYear = $this->normaliseTargetYear($app->input->getInt('target_year', $calendarYear + 1), $targetYearOptions[1] ?? $targetYearOptions[0], $targetYearOptions);
		$userRottId = (int) ($access->getUserRottId($user) ?? 0);
		$hasRottFilter = $app->input->get('rott_id', null, 'raw') !== null;
		$rottId = $hasRottFilter ? max(0, $app->input->getInt('rott_id', 0)) : $userRottId;
		$includeArchive = $app->input->getBool('archive', false);

		return [
			'event' => $event,
			'events' => $this->getEvents(),
			'active_event_year' => (int) $activeEvent->event_year,
			'target_year' => $targetYear,
			'target_year_options' => $targetYearOptions,
			'rott_id' => $rottId,
			'user_rott_id' => $userRottId,
			'rotts' => $this->getRottOptions(),
			'items' => $this->getAnniversaryPeople($rottId, $includeArchive, $event),
			'anniversaries' => $this->getAnniversaryOverview($targetYear, $rottId, $includeArchive, $event),
			'can_edit_honors' => false,
			'can_all' => true,
			'include_archive' => $includeArchive,
			'page_title' => 'Rottliste',
			'page_eyebrow' => 'Personen und Jubilare',
			'anniversary_panel_title' => 'Jubilare',
			'anniversary_panel_subtitle' => 'aus „Ausmarschiert seit“',
			'list_title' => 'Alle Personen',
			'name_links' => false,
		];
	}
}
