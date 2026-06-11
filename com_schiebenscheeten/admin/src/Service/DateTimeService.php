<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;

class DateTimeService
{
	public static function format(?string $date, string $format = 'd.m.Y H:i'): string
	{
		$date = trim((string) $date);

		if ($date === '' || $date === '0000-00-00 00:00:00') {
			return '-';
		}

		try {
			$value = new \DateTimeImmutable($date, new \DateTimeZone('UTC'));
			return $value->setTimezone(new \DateTimeZone(self::localTimezone()))->format($format);
		} catch (\Throwable) {
			return '-';
		}
	}

	private static function localTimezone(): string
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
