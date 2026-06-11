<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class ImportModel extends BaseDatabaseModel
{
	public function importCsv(array $data, ?array $file): array
	{
		$eventYear = (int) ($data['event_year'] ?? 0);

		if ($eventYear < 1999 || $eventYear > 2100) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_INVALID_EVENT'));
		}

		if (!$file || empty($file['tmp_name'])) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_NO_FILE'));
		}

		$handle = fopen($file['tmp_name'], 'rb');

		if (!$handle) {
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_IMPORT_OPEN'));
		}

		$db = $this->getDatabase();
		$user = Factory::getApplication()->getIdentity();
		$now = Factory::getDate()->toSql();
		$headerLine = fgets($handle);

		if (!$headerLine) {
			fclose($handle);
			throw new \RuntimeException(Text::_('COM_SCHIEBENSCHEETEN_ERROR_IMPORT_OPEN'));
		}

		$delimiter = substr_count($headerLine, ';') >= substr_count($headerLine, ',') ? ';' : ',';
		$headers = str_getcsv($headerLine, $delimiter);
		$headers = array_map(static fn($value) => trim((string) $value), $headers);
		$index = array_flip($headers);
		$import = (object) [
			'event_year' => $eventYear,
			'filename' => (string) ($file['name'] ?? 'import.csv'),
			'row_count' => 0,
			'participant_count' => 0,
			'registration_count' => 0,
			'warning_count' => 0,
			'created' => $now,
			'created_by' => (int) $user->id,
		];

		$db->insertObject('#__schiebenscheeten_imports', $import, 'id');
		$rowNo = 1;

		while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
			$rowNo++;
			$import->row_count++;

			$lastname = $this->csvValue($row, $index, 'Name');
			$firstname = $this->csvValue($row, $index, 'Vorname');

			if ($lastname === '' || $firstname === '') {
				continue;
			}

			$duplicates = $this->findDuplicateNames($lastname, $firstname);

			if ($duplicates > 0) {
				$this->addWarning((int) $import->id, $rowNo, 'duplicate_name', 'Mögliche Dublette: ' . $lastname . ', ' . $firstname, $row);
				$import->warning_count++;
				continue;
			}

			$participant = (object) [
				'lastname' => $lastname,
				'firstname' => $firstname,
				'birth_year' => $this->nullableInt($this->csvValue($row, $index, 'Jahrgang')),
				'city' => 'Harpstedt',
				'current_rott_id' => $this->nullableInt($this->csvValue($row, $index, 'Rott')),
				'status_code' => $this->csvValue($row, $index, "B Bürgerschütze\r\nO Offizier\r\nK Korporal") ?: 'B',
				'is_former_king' => $this->csvValue($row, $index, 'Königsjahr') !== '' ? 1 : 0,
				'king_year' => $this->nullableInt($this->csvValue($row, $index, 'Königsjahr')),
				'anniversary_40' => $this->nullableInt($this->csvValue($row, $index, '40Jahre')),
				'anniversary_50' => $this->nullableInt($this->csvValue($row, $index, '50Jahre')),
				'anniversary_60' => $this->nullableInt($this->csvValue($row, $index, '60Jahre')),
				'anniversary_70' => $this->nullableInt($this->csvValue($row, $index, '70Jahre')),
				'honors' => $this->csvValue($row, $index, 'Ehrungen') ?: null,
				'is_anniversary' => strtolower($this->csvValue($row, $index, 'Jubiläum')) === 'x' ? 1 : 0,
				'is_deceased' => strtolower($this->csvValue($row, $index, 'verstorben')) === 'x' ? 1 : 0,
				'legacy_import_key' => $eventYear . ':' . $lastname . ':' . $firstname,
				'created' => $now,
				'created_by' => (int) $user->id,
			];

			$db->insertObject('#__schiebenscheeten_participants', $participant, 'id');
			$import->participant_count++;

			foreach ($headers as $header) {
				if (!preg_match('/^\d{4}$/', $header) || strtolower($this->csvValue($row, $index, $header)) !== 'x') {
					continue;
				}

				$this->ensureEvent((int) $header, (int) $user->id);
				$competitionCode = $this->normaliseLegacyCompetition($this->csvValue($row, $index, "1 Kaiserpokal\r\n2 Königsscheibe\r\n3 Kein Pokal\r\nU21 Jugendpokal"));

				$registration = (object) [
					'event_year' => (int) $header,
					'participant_id' => (int) $participant->id,
					'rott_id' => (int) ($participant->current_rott_id ?: 1),
					'competition_code' => $competitionCode,
					'main_fee' => 0,
					'donation_amount' => 0,
					'marched_out' => 1,
					'eligibility_checked' => 0,
					'checked_in_at' => $now,
					'checked_in_by' => (int) $user->id,
					'created' => $now,
					'created_by' => (int) $user->id,
				];

				try {
					$db->insertObject('#__schiebenscheeten_registrations', $registration, 'id');
					$import->registration_count++;
				} catch (\Throwable $exception) {
					$this->addWarning((int) $import->id, $rowNo, 'registration_duplicate', $exception->getMessage(), $row);
					$import->warning_count++;
				}
			}
		}

		fclose($handle);
		$db->updateObject('#__schiebenscheeten_imports', $import, 'id');

		return [
			'participants' => (int) $import->participant_count,
			'registrations' => (int) $import->registration_count,
			'warnings' => (int) $import->warning_count,
		];
	}

	private function csvValue(array $row, array $index, string $header): string
	{
		if (!array_key_exists($header, $index)) {
			return '';
		}

		return trim((string) ($row[$index[$header]] ?? ''));
	}

	private function nullableInt(string $value): ?int
	{
		return preg_match('/^\d+$/', $value) ? (int) $value : null;
	}

	private function normaliseLegacyCompetition(string $value): string
	{
		$value = trim($value);

		if ($value === 'U21') {
			return '4';
		}

		if ($value === '3') {
			return 'ALT3';
		}

		return in_array($value, ['1', '2'], true) ? $value : 'ALT3';
	}

	private function ensureEvent(int $eventYear, int $userId): void
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_events'))
			->where($db->quoteName('event_year') . ' = ' . (int) $eventYear);
		$db->setQuery($query);

		if ((int) $db->loadResult() > 0) {
			return;
		}

		$event = (object) [
			'event_year' => $eventYear,
			'calendar_year' => $eventYear,
			'operation_mode' => 'live',
			'title' => 'Historisch ' . $eventYear,
			'pfingstdienstag' => null,
			'main_fee' => 0,
			'afterparty_date' => null,
			'afterparty_fee' => 0,
			'is_active' => 0,
			'registration_open' => 0,
			'shooting_open' => 0,
			'afterparty_open' => 0,
			'live_public' => 0,
			'live_auto_refresh' => 1,
			'live_refresh_seconds' => 10,
			'archive_public' => 0,
			'notes' => 'Automatisch durch historischen Import angelegt.',
			'created' => Factory::getDate()->toSql(),
			'created_by' => $userId,
		];
		$db->insertObject('#__schiebenscheeten_events', $event);
	}

	private function findDuplicateNames(string $lastname, string $firstname): int
	{
		$db = $this->getDatabase();
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__schiebenscheeten_participants'))
			->where($db->quoteName('lastname') . ' = ' . $db->quote($lastname))
			->where($db->quoteName('firstname') . ' = ' . $db->quote($firstname));
		$db->setQuery($query);

		return (int) $db->loadResult();
	}

	private function addWarning(int $importId, int $rowNo, string $type, string $message, array $row): void
	{
		$db = $this->getDatabase();
		$warning = (object) [
			'import_id' => $importId,
			'row_no' => $rowNo,
			'warning_type' => $type,
			'message' => $message,
			'row_json' => json_encode($row, JSON_UNESCAPED_UNICODE),
			'created' => Factory::getDate()->toSql(),
		];
		$db->insertObject('#__schiebenscheeten_import_warnings', $warning);
	}
}
