<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\ScannedFileInfo;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\ReconciliationResult;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;
use ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository;

class AlbumReconciliationService
{
	/**
	 * Reconcile scanned files against database state.
	 *
	 * @param int $albumId
	 * @param string $absPath
	 * @param ScannedFileInfo[] $scannedFiles
	 * @param DatabaseInterface $db
	 * @param SyncQueueRepository $queueRepository
	 * @param bool $force
	 * @param DerivativeRepository|null $derivativeRepo
	 * @return ReconciliationResult
	 */
	public function reconcile(
		int $albumId,
		string $absPath,
		array $scannedFiles,
		DatabaseInterface $db,
		SyncQueueRepository $queueRepository,
		bool $force = false,
		?DerivativeRepository $derivativeRepo = null
	): ReconciliationResult {
		$result = new ReconciliationResult();

		// Load existing images from DB
		$existingImages = $this->loadExistingImages($albumId, $db);

		// Get pending jobs
		$pendingFilenames = $queueRepository->getPendingFilenamesByAlbum($albumId);
		$pendingMap = array_flip($pendingFilenames);

		$scannedMap = [];

		foreach ($scannedFiles as $fileInfo) {
			$lowerFilename = strtolower($fileInfo->filename);
			$scannedMap[$lowerFilename] = true;
			$fullPath = $absPath . '/' . $fileInfo->filename;

			if (!isset($existingImages[$lowerFilename])) {
				if (!isset($pendingMap[$fileInfo->filename])) {
					$result->addNewJob($fileInfo->filename);
				}
			} else {
				$imageRow = $existingImages[$lowerFilename];
				$currentHash = md5_file($fullPath) ?: null;

				$hashChanged = ($force || ($currentHash !== null && $imageRow->source_hash !== $currentHash));
				if ($hashChanged) {
					// Source hash has changed. We must invalidate old derivatives atomically.
					$db->transactionStart();
					try {
						$now = (new \DateTime('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s');
						
						// Update source_hash and modified date
						$updateImageQuery = $db->getQuery(true)
							->update($db->quoteName('#__wowgallery_images'))
							->set($db->quoteName('source_hash') . ' = ' . $db->quote($currentHash))
							->set($db->quoteName('modified') . ' = ' . $db->quote($now))
							->where($db->quoteName('id') . ' = ' . (int) $imageRow->id);
						$db->setQuery($updateImageQuery)->execute();

						// Mark all derivatives as stale
						$repo = $derivativeRepo ?: new DerivativeRepository($db);
						$repo->markDerivativesStale((int) $imageRow->id);

						$db->transactionCommit();
					} catch (\Throwable $e) {
						$db->transactionRollback();
						throw $e;
					}

					// Immer queuen, auch wenn schon pending, weil Hash sich geändert hat
					$result->addUpdateJob($fileInfo->filename);
				}
			}
		}

		// Check for missing files
		foreach ($existingImages as $lowerFilename => $imageRow) {
			if (!isset($scannedMap[$lowerFilename]) && (int) $imageRow->published === 1) {
				$result->addRemovedImageId((int) $imageRow->id);
			}
		}

		return $result;
	}

	/**
	 * @return array<string, object>
	 */
	private function loadExistingImages(int $albumId, DatabaseInterface $db): array
	{
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__wowgallery_images'))
			->where($db->quoteName('album_id') . ' = :albumId')
			->bind(':albumId', $albumId);

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		$map = [];
		foreach ($rows as $row) {
			$map[strtolower($row->filename)] = $row;
		}

		return $map;
	}
}
