<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

/**
 * Service to synchronise an album's image folder with the database.
 *
 * Scans the album's folder_path for image files and reconciles the file system
 * state with the `#__wowgallery_images` table. New files are inserted, deleted
 * files are marked as unpublished, and existing records are left untouched
 * (titles, descriptions, and ordering are preserved).
 *
 * @since 1.0.0
 */
class SyncService
{
	private SyncQueueRepository $queueRepository;
	private StoragePathResolver $pathResolver;
	private AlbumFilesystemScanner $scanner;
	private AlbumReconciliationService $reconciler;

	public function __construct(
		SyncQueueRepository $queueRepository = null,
		StoragePathResolver $pathResolver = null,
		AlbumFilesystemScanner $scanner = null,
		AlbumReconciliationService $reconciler = null
	) {
		$this->queueRepository = $queueRepository ?: new SyncQueueRepository();
		$this->pathResolver = $pathResolver ?: new StoragePathResolver();
		$this->scanner = $scanner ?: new AlbumFilesystemScanner();
		$this->reconciler = $reconciler ?: new AlbumReconciliationService();
	}

	public function sync(object $album, DatabaseInterface $db, bool $force = false): int
	{
		$albumId = (int) $album->id;
		
		// 1. Resolve path safely
		try {
			$absPath = $this->pathResolver->resolve($album->folder_path);
		} catch (\ITServiceHarpstedt\Component\WowGallery\Administrator\Exception\InvalidPathException $e) {
			$msg = \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_INVALID_ALBUM_PATH') . ': ' . $e->getMessage();
			\Joomla\CMS\Log\Log::add('WowGallery SyncService: ' . $msg, \Joomla\CMS\Log\Log::WARNING, 'com_wowgallery');
			$app = \Joomla\CMS\Factory::getApplication();
			if ($app instanceof \Joomla\CMS\Application\CMSWebApplicationInterface) {
				$app->enqueueMessage($msg, 'warning');
			}
			return 0;
		}

		// 2. Scan files on disk
		$scannedFiles = $this->scanner->scan($absPath);

		// 3. Reconcile DB state and get result
		$result = $this->reconciler->reconcile($albumId, $absPath, $scannedFiles, $db, $this->queueRepository, $force);

		// 4. Enqueue jobs (new and updates)
		$newJobs = $result->getNewJobs();
		if (!empty($newJobs)) {
			$this->queueRepository->addJobsBatchExtended($albumId, $newJobs);
		}

		$updateJobs = $result->getUpdateJobs();
		if (!empty($updateJobs)) {
			$this->queueRepository->addJobsBatchExtended($albumId, $updateJobs);
		}

		// 5. Unpublish missing files
		$removedImageIds = $result->getRemovedImageIds();
		if (!empty($removedImageIds)) {
			$this->unpublishImages($removedImageIds, $db);
		}

		// 6. Update Album Metadata
		if (!empty($album->cover_auto) && (int) $album->cover_auto === 1) {
			$this->autoSelectCover($albumId, $db);
		}

		$this->updateAlbumMeta($albumId, $db);

		// 6. Return total jobs queued
		return count($newJobs) + count($updateJobs);
	}

	private function unpublishImages(array $imageIds, DatabaseInterface $db): void
	{
		if (empty($imageIds)) {
			return;
		}

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
		
		// Unpublish in chunks or all at once since it's an array
		$ids = array_map('intval', $imageIds);
		
		$query = $db->getQuery(true)
			->update($db->quoteName('#__wowgallery_images'))
			->set($db->quoteName('published') . ' = 0')
			->set($db->quoteName('modified') . ' = :modified')
			->whereIn($db->quoteName('id'), $ids)
			->bind(':modified', $now);

		$db->setQuery($query)->execute();
	}

	private function autoSelectCover(int $albumId, DatabaseInterface $db): void
	{
		$db->transactionStart();
		try {
			// Try landscape first (width > height)
			$query = $db->getQuery(true)
				->select($db->quoteName('filename'))
				->from($db->quoteName('#__wowgallery_images'))
				->where($db->quoteName('album_id') . ' = :albumId')
				->where($db->quoteName('published') . ' = 1')
				->where($db->quoteName('width') . ' > ' . $db->quoteName('height'))
				->order($db->quoteName('ordering') . ' ASC')
				->bind(':albumId', $albumId);

			$db->setQuery($query, 0, 1);
			$coverFilename = $db->loadResult();

			// Fallback: first published image regardless of orientation
			if ($coverFilename === null) {
				$query = $db->getQuery(true)
					->select($db->quoteName('filename'))
					->from($db->quoteName('#__wowgallery_images'))
					->where($db->quoteName('album_id') . ' = :albumId')
					->where($db->quoteName('published') . ' = 1')
					->order($db->quoteName('ordering') . ' ASC')
					->bind(':albumId', $albumId);

				$db->setQuery($query, 0, 1);
				$coverFilename = $db->loadResult();
			}

			if ($coverFilename !== null) {
				$query = $db->getQuery(true)
					->update($db->quoteName('#__wowgallery_albums'))
					->set($db->quoteName('cover_image') . ' = :cover')
					->where($db->quoteName('id') . ' = :albumId')
					->bind(':cover', $coverFilename)
					->bind(':albumId', $albumId);

				$db->setQuery($query)->execute();
			}
			$db->transactionCommit();
		} catch (\Throwable $e) {
			$db->transactionRollback();
			throw $e;
		}
	}

	private function updateAlbumMeta(int $albumId, DatabaseInterface $db): void
	{
		// Count published images
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__wowgallery_images'))
			->where($db->quoteName('album_id') . ' = :albumId')
			->where($db->quoteName('published') . ' = 1')
			->bind(':albumId', $albumId);

		$db->setQuery($query);
		$imageCount = (int) $db->loadResult();

		$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');

		$query = $db->getQuery(true)
			->update($db->quoteName('#__wowgallery_albums'))
			->set($db->quoteName('image_count') . ' = :count')
			->set($db->quoteName('last_sync') . ' = :lastSync')
			->where($db->quoteName('id') . ' = :albumId')
			->bind(':count', $imageCount)
			->bind(':lastSync', $now)
			->bind(':albumId', $albumId);

		$db->setQuery($query)->execute();
	}
}
