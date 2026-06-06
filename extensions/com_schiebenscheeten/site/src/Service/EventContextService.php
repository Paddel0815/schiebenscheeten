<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;

class EventContextService
{
	private const STATE_KEY = 'com_schiebenscheeten.frontend_event_mode';
	private const MODE_LIVE = 'live';
	private const MODE_TEST = 'test';

	public function __construct(private DatabaseInterface $db)
	{
	}

	public static function create(): self
	{
		return new self(Factory::getContainer()->get(DatabaseInterface::class));
	}

	public function getMode(): string
	{
		$mode = (string) Factory::getApplication()->getUserState(self::STATE_KEY, self::MODE_LIVE);

		return in_array($mode, [self::MODE_LIVE, self::MODE_TEST], true) ? $mode : self::MODE_LIVE;
	}

	public function setMode(string $mode): void
	{
		$mode = in_array($mode, [self::MODE_LIVE, self::MODE_TEST], true) ? $mode : self::MODE_LIVE;
		$events = $this->getContextEvents();

		if ($mode === self::MODE_TEST && empty($events['test'])) {
			throw new \RuntimeException('Für das aktuelle Festjahr ist kein Testbetrieb angelegt.');
		}

		if ($mode === self::MODE_LIVE && empty($events['live'])) {
			throw new \RuntimeException('Für das aktuelle Festjahr ist kein Echtbetrieb angelegt.');
		}

		Factory::getApplication()->setUserState(self::STATE_KEY, $mode);
	}

	public function getEvent(): ?object
	{
		$events = $this->getContextEvents();
		$mode = $this->getMode();

		if ($mode === self::MODE_TEST && !empty($events['test'])) {
			return $events['test'];
		}

		if (!empty($events['live'])) {
			if ($mode === self::MODE_TEST) {
				Factory::getApplication()->setUserState(self::STATE_KEY, self::MODE_LIVE);
			}

			return $events['live'];
		}

		return $events['active'] ?? null;
	}

	public function getContext(): array
	{
		$events = $this->getContextEvents();
		$event = $this->getEvent();

		return [
			'mode' => $event ? (string) ($event->operation_mode ?? $this->getMode()) : $this->getMode(),
			'event' => $event,
			'active_event' => $events['active'] ?? null,
			'live_event' => $events['live'] ?? null,
			'test_event' => $events['test'] ?? null,
			'has_test' => !empty($events['test']),
			'calendar_year' => $event ? (int) ($event->calendar_year ?: $this->calendarYearFromEventYear((int) $event->event_year)) : null,
		];
	}

	public function getGlobalActiveEvent(): ?object
	{
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__schiebenscheeten_events'))
			->where($this->db->quoteName('is_active') . ' = 1')
			->order($this->db->quoteName('calendar_year') . ' DESC');
		$this->db->setQuery($query, 0, 1);

		return $this->db->loadObject() ?: null;
	}

	private function getContextEvents(): array
	{
		$active = $this->getGlobalActiveEvent();

		if (!$active) {
			return [];
		}

		$calendarYear = (int) ($active->calendar_year ?: $this->calendarYearFromEventYear((int) $active->event_year));
		$query = $this->db->getQuery(true)
			->select('*')
			->from($this->db->quoteName('#__schiebenscheeten_events'))
			->where($this->db->quoteName('calendar_year') . ' = ' . (int) $calendarYear)
			->order($this->db->quoteName('operation_mode') . ' ASC');
		$this->db->setQuery($query);

		$events = ['active' => $active];

		foreach ($this->db->loadObjectList() ?: [] as $event) {
			$mode = (string) ($event->operation_mode ?? '');

			if ($mode === self::MODE_LIVE || $mode === self::MODE_TEST) {
				$events[$mode] = $event;
			}
		}

		return $events;
	}

	private function calendarYearFromEventYear(int $eventYear): int
	{
		return $eventYear > 9000 ? $eventYear - 9000 : $eventYear;
	}
}
