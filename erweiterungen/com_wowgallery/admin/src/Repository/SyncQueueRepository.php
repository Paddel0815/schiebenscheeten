<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Repository;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class SyncQueueRepository
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db = null)
	{
		$this->db = $db ?: Factory::getContainer()->get(DatabaseInterface::class);
	}

	public function addJob(int $albumId, string $filename): void
	{
		$this->addJobsBatchExtended($albumId, [['filename' => $filename, 'type' => 'process_image']]);
	}

	public function addForceRebuildJob(int $albumId): void
	{
		$this->addUniqueJob($albumId, 'force_rebuild', ['filename' => '__force_rebuild__'], 1);
	}

	public function addSyncAlbumJob(int $albumId): void
	{
		$this->addUniqueJob($albumId, 'sync_album', ['filename' => '__sync_album__'], 2);
	}

	public function addSmartAlbumJob(int $albumId): void
	{
		$this->addUniqueJob($albumId, 'smart_album', ['filename' => '__smart_album__'], 2);
	}

	private function addUniqueJob(int $albumId, string $jobType, array $payload, int $priority): void
	{
		$dedupeString = $albumId . '|' . $jobType . '|' . json_encode($payload);
		$dedupeKey = md5($dedupeString);
		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		$query = $this->db->getQuery(true)
			->insert($this->db->quoteName('#__wowgallery_sync_queue'))
			->columns([
				$this->db->quoteName('album_id'),
				$this->db->quoteName('job_type'),
				$this->db->quoteName('payload'),
				$this->db->quoteName('dedupe_key'),
				$this->db->quoteName('status'),
				$this->db->quoteName('priority'),
				$this->db->quoteName('created_at')
			])
			->values(implode(', ', [
				(int) $albumId,
				$this->db->quote($jobType),
				$this->db->quote(json_encode($payload)),
				$this->db->quote($dedupeKey),
				$this->db->quote('pending'),
				(int) $priority,
				$this->db->quote($now)
			]));

		try {
			$this->db->setQuery($query);
			$this->db->execute();
		} catch (\Exception $e) {
			if (strpos($e->getMessage(), 'Duplicate entry') === false) {
				throw $e;
			}
		}
	}

	public function getPendingJobs(int $limit = 50): array
	{
		$this->db->transactionStart();
		try {
			$nowStr = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
			$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
			$maxRetries = (int) $params->get('sync_max_retries', 3);
			
			$query = $this->db->getQuery(true)
				->select('*')
				->from($this->db->quoteName('#__wowgallery_sync_queue'))
				->where('(' . $this->db->quoteName('status') . ' = ' . $this->db->quote('pending') . ' OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('processing') . ' AND ' . $this->db->quoteName('claimed_until') . ' < ' . $this->db->quote($nowStr) . ') OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('error') . ' AND ' . $this->db->quoteName('retry_after') . ' <= ' . $this->db->quote($nowStr) . ' AND ' . $this->db->quoteName('attempt_count') . ' < ' . $maxRetries . '))')
				->order($this->db->quoteName('priority') . ' ASC, ' . $this->db->quoteName('created_at') . ' ASC')
				->setLimit($limit);

			// Architectural Note:
		// Joomla's QueryBuilder does not natively support the "SKIP LOCKED" modifier.
		// We use a raw string concatenation here as a fallback mechanism for MySQL 8+
		// to allow concurrent queue workers to grab different jobs without blocking each other.
		$sql = (string) $query . ' FOR UPDATE SKIP LOCKED';
			
			$this->db->setQuery($sql);
			$jobs = $this->db->loadObjectList() ?: [];

			if (!empty($jobs)) {
				$claimedUntil = (new \DateTime('now', new \DateTimeZone('UTC')))->modify('+5 minutes')->format('Y-m-d H:i:s');
				$ids = array_map('intval', array_column($jobs, 'id'));
				
				$updateQuery = $this->db->getQuery(true)
					->update($this->db->quoteName('#__wowgallery_sync_queue'))
					->set($this->db->quoteName('status') . ' = ' . $this->db->quote('processing'))
					->set($this->db->quoteName('claimed_at') . ' = ' . $this->db->quote($nowStr))
					->set($this->db->quoteName('claimed_until') . ' = ' . $this->db->quote($claimedUntil))
					->set($this->db->quoteName('started_at') . ' = ' . $this->db->quote($nowStr))
					->whereIn($this->db->quoteName('id'), $ids);
				
				$this->db->setQuery($updateQuery)->execute();
			}

			$this->db->transactionCommit();
			return $jobs;

		} catch (\Throwable $e) {
			$this->db->transactionRollback();
			if (strpos($e->getMessage(), 'SKIP LOCKED') !== false || strpos($e->getMessage(), 'syntax') !== false) {
				return $this->getPendingJobsFallback($limit);
			}
			throw $e;
		}
	}

	private function getPendingJobsFallback(int $limit): array
	{
		$workerId = uniqid('worker_', true);
		$nowStr = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		$claimedUntil = (new \DateTime('now', new \DateTimeZone('UTC')))->modify('+5 minutes')->format('Y-m-d H:i:s');
		$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
		$maxRetries = (int) $params->get('sync_max_retries', 3);

		$this->db->transactionStart();
		try {
			$updateQuery = $this->db->getQuery(true)
				->update($this->db->quoteName('#__wowgallery_sync_queue'))
				->set($this->db->quoteName('status') . ' = ' . $this->db->quote('processing'))
				->set($this->db->quoteName('worker_id') . ' = ' . $this->db->quote($workerId))
				->set($this->db->quoteName('claimed_at') . ' = ' . $this->db->quote($nowStr))
				->set($this->db->quoteName('claimed_until') . ' = ' . $this->db->quote($claimedUntil))
				->set($this->db->quoteName('started_at') . ' = ' . $this->db->quote($nowStr))
				->where('(' . $this->db->quoteName('status') . ' = ' . $this->db->quote('pending') . ' OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('processing') . ' AND ' . $this->db->quoteName('claimed_until') . ' < ' . $this->db->quote($nowStr) . ') OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('error') . ' AND ' . $this->db->quoteName('retry_after') . ' <= ' . $this->db->quote($nowStr) . ' AND ' . $this->db->quoteName('attempt_count') . ' < ' . $maxRetries . '))')
				->order($this->db->quoteName('priority') . ' ASC, ' . $this->db->quoteName('created_at') . ' ASC');
			
			$sql = (string) $updateQuery . ' LIMIT ' . $limit;
			$this->db->setQuery($sql)->execute();

			if ($this->db->getAffectedRows() > 0) {
				$selectQuery = $this->db->getQuery(true)
					->select('*')
					->from($this->db->quoteName('#__wowgallery_sync_queue'))
					->where($this->db->quoteName('status') . ' = ' . $this->db->quote('processing'))
					->where($this->db->quoteName('worker_id') . ' = ' . $this->db->quote($workerId));

				$this->db->setQuery($selectQuery);
				$jobs = $this->db->loadObjectList() ?: [];

				if (!empty($jobs)) {
					$ids = array_map('intval', array_column($jobs, 'id'));
					$clearQuery = $this->db->getQuery(true)
						->update($this->db->quoteName('#__wowgallery_sync_queue'))
						->set($this->db->quoteName('worker_id') . ' = NULL')
						->whereIn($this->db->quoteName('id'), $ids);
					$this->db->setQuery($clearQuery)->execute();
				}
				
				$this->db->transactionCommit();
				return $jobs;
			}
			$this->db->transactionCommit();
			return [];
		} catch (\Throwable $e) {
			$this->db->transactionRollback();
			throw $e;
		}
	}

	public function getPendingFilenamesByAlbum(int $albumId): array
	{
		$query = $this->db->getQuery(true)
			->select($this->db->quoteName('payload'))
			->from($this->db->quoteName('#__wowgallery_sync_queue'))
			->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
			->where($this->db->quoteName('status') . ' = ' . $this->db->quote('pending'));

		$this->db->setQuery($query);
		$payloads = $this->db->loadColumn() ?: [];
		
		$filenames = [];
		foreach ($payloads as $json) {
			$data = json_decode($json, true);
			if (isset($data['filename'])) {
				$filenames[] = $data['filename'];
			}
		}
		return $filenames;
	}

	public function addJobsBatch(int $albumId, array $filenames): void
	{
		$jobs = array_map(function($f) { return ['filename' => $f, 'type' => 'process_image']; }, $filenames);
		$this->addJobsBatchExtended($albumId, $jobs);
	}

	public function addJobsBatchExtended(int $albumId, array $jobs): void
	{
		if (empty($jobs)) {
			return;
		}

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		$sql = "INSERT IGNORE INTO " . $this->db->quoteName('#__wowgallery_sync_queue') . " (" . 
			$this->db->quoteName('album_id') . ", " .
			$this->db->quoteName('job_type') . ", " .
			$this->db->quoteName('payload') . ", " .
			$this->db->quoteName('dedupe_key') . ", " .
			$this->db->quoteName('status') . ", " .
			$this->db->quoteName('created_at') . ") VALUES ";

		$values = [];
		foreach ($jobs as $job) {
			$jobType = $job['type'] ?? 'process_image';
			$payload = json_encode(['filename' => $job['filename']]);
			$dedupeKey = md5($albumId . '|' . $jobType . '|' . $payload);

			$values[] = "(" . implode(', ', [
				(int) $albumId,
				$this->db->quote($jobType),
				$this->db->quote($payload),
				$this->db->quote($dedupeKey),
				$this->db->quote('pending'),
				$this->db->quote($now)
			]) . ")";
		}

		$sql .= implode(', ', $values);
		$this->db->setQuery($sql)->execute();
	}

	public function updateJobStatus(int $id, string $status, string $errorMessage = null, int $resultCode = null): void
	{
		$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
		$maxRetries = (int) $params->get('sync_max_retries', 3);
		
		$query = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_sync_queue'))
			->set($this->db->quoteName('status') . ' = ' . $this->db->quote($status))
			->where($this->db->quoteName('id') . ' = ' . (int) $id);

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');

		if ($status === 'completed' || $status === 'error') {
			$query->set($this->db->quoteName('finished_at') . ' = ' . $this->db->quote($now));
		}

		if ($status === 'error') {
			$query->set($this->db->quoteName('last_error_at') . ' = ' . $this->db->quote($now));
			$query->set($this->db->quoteName('attempt_count') . ' = ' . $this->db->quoteName('attempt_count') . ' + 1');
			// Set retry_after to now + attempt_count * 5 mins
			$query->set($this->db->quoteName('retry_after') . ' = DATE_ADD(' . $this->db->quote($now) . ', INTERVAL (' . $this->db->quoteName('attempt_count') . ' * 5) MINUTE)');
			
			// If attempt_count will be >= $maxRetries, clear dedupe_key so a fresh job can be triggered later
			$query->set($this->db->quoteName('dedupe_key') . ' = IF(' . $this->db->quoteName('attempt_count') . ' >= ' . $maxRetries . ', NULL, ' . $this->db->quoteName('dedupe_key') . ')');
		}
		
		if ($status === 'completed') {
			// Clear dedupe_key so the exact same job can be triggered again in the future if needed
			$query->set($this->db->quoteName('dedupe_key') . ' = NULL');
		}

		if ($errorMessage !== null) {
			$query->set($this->db->quoteName('error_message') . ' = ' . $this->db->quote($errorMessage));
		}

		if ($resultCode !== null) {
			$query->set($this->db->quoteName('result_code') . ' = ' . (int)$resultCode);
		}

		$this->db->setQuery($query);
		$this->db->execute();
	}
	
	public function getPendingCountByAlbum(int $albumId): int
	{
		$nowStr = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
		$maxRetries = (int) $params->get('sync_max_retries', 3);
		
		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__wowgallery_sync_queue'))
			->where($this->db->quoteName('album_id') . ' = ' . (int) $albumId)
			->where('(' . $this->db->quoteName('status') . ' = ' . $this->db->quote('pending') . ' OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('processing') . ' AND ' . $this->db->quoteName('claimed_until') . ' < ' . $this->db->quote($nowStr) . ') OR (' . $this->db->quoteName('status') . ' = ' . $this->db->quote('error') . ' AND ' . $this->db->quoteName('retry_after') . ' <= ' . $this->db->quote($nowStr) . ' AND ' . $this->db->quoteName('attempt_count') . ' < ' . $maxRetries . '))');

		$this->db->setQuery($query);
		return (int) $this->db->loadResult();
	}

