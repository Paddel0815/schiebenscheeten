<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service\JobHandler;

\defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\SmartAlbumSyncService;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Factory;

class SmartAlbumJobHandler implements JobHandlerInterface
{
    private DatabaseInterface $db;
    private SyncQueueRepository $queueRepository;
    private SmartAlbumSyncService $smartAlbumSyncService;

    public function __construct(DatabaseInterface $db, SyncQueueRepository $queueRepository, SmartAlbumSyncService $smartAlbumSyncService)
    {
        $this->db = $db;
        $this->queueRepository = $queueRepository;
        $this->smartAlbumSyncService = $smartAlbumSyncService;
    }

    public function canHandle(string $jobType): bool
    {
        return $jobType === 'smart_album';
    }

    public function handle(object $job, object $album, object $settings, string $format, int $ordering): void
    {
        if (!empty($album->folder_path) || empty($album->smart_filter)) {
            // Not a smart album
            return;
        }

        try {
            $count = $this->smartAlbumSyncService->sync($album);
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}
