<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SyncService;

class SyncAlbumJobHandler implements JobHandlerInterface
{
	private DatabaseInterface $db;
	private SyncService $syncService;

	public function __construct(DatabaseInterface $db, SyncService $syncService)
	{
		$this->db = $db;
		$this->syncService = $syncService;
	}

	public function canHandle(string $jobType): bool
	{
		return $jobType === 'sync_album';
	}

	public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
	{
		$this->syncService->sync($album, $this->db);
	}
}
