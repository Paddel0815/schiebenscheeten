<?php

namespace Harpstedt\Component\Schiebenscheeten\Site\Service;

defined('_JEXEC') or die;

class EligibilityService
{
	public function suggestCompetition(object $participant, object $event): string
	{
		$age = $this->ageAtPfingstdienstag($participant, $event);
		$city = trim((string) $participant->city);
		$isHarpstedt = $this->isHarpstedt($participant);

		if (!empty($participant->is_former_king)) {
			return '1';
		}

		if ($city === '') {
			if ($age !== null && $age >= 17 && $age < 21) {
				return '3';
			}

			return '2';
		}

		if ($isHarpstedt && $age !== null && $age >= 17 && $age < 21) {
			return '4';
		}

		if (!$isHarpstedt && ($age === null || $age >= 17)) {
			return '3';
		}

		return '2';
	}

	public function allowedCompetitions(object $participant, object $event): array
	{
		$age = $this->ageAtPfingstdienstag($participant, $event);
		$city = trim((string) $participant->city);
		$isHarpstedt = $this->isHarpstedt($participant);

		if (!empty($participant->is_former_king)) {
			return ['1'];
		}

		if ($city === '') {
			if ($age !== null && $age >= 17 && $age < 21) {
				return ['3'];
			}

			return ['2', '3'];
		}

		if ($isHarpstedt && $age !== null && $age >= 17 && $age < 21) {
			return ['4'];
		}

		if (!$isHarpstedt && ($age === null || $age >= 17)) {
			return ['3'];
		}

		if ($isHarpstedt && ($age === null || $age >= 21)) {
			return ['2'];
		}

		return [];
	}

	public function validateCompetition(object $participant, object $event, string $competitionCode, bool $householdConfirmed): bool
	{
		if (!in_array($competitionCode, $this->allowedCompetitions($participant, $event), true)) {
			return false;
		}

		return true;
	}

	public function ageAtPfingstdienstag(object $participant, object $event): ?int
	{
		$eventYear = $this->eventYearForAge($event);

		if (!empty($participant->birth_date) && $participant->birth_date !== '0000-00-00') {
			if (empty($event->pfingstdienstag)) {
				return $eventYear - (int) substr((string) $participant->birth_date, 0, 4);
			}

			$birth = new \DateTimeImmutable($participant->birth_date);
			$date = new \DateTimeImmutable($event->pfingstdienstag);

			return (int) $birth->diff($date)->y;
		}

		if (!empty($participant->birth_year)) {
			return $eventYear - (int) $participant->birth_year;
		}

		return null;
	}

	private function eventYearForAge(object $event): int
	{
		return (int) (($event->calendar_year ?? 0) ?: $event->event_year);
	}

	public function isHarpstedt(object $participant): bool
	{
		return strtolower(trim((string) $participant->city)) === 'harpstedt';
	}

	public function wristbandColor(object $participant, object $event): string
	{
		$age = $this->ageAtPfingstdienstag($participant, $event);

		return $age === 17 ? 'grün' : 'rot';
	}
}
