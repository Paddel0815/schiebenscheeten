<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Filesystem\File;
use Joomla\Database\DatabaseInterface;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\AlbumRepository;

class ImageDeletionService
{
	private DatabaseInterface $db;
	private AlbumRepository $albumRepository;

	public function __construct(DatabaseInterface $db, AlbumRepository $albumRepository)
	{
		$this->db = $db;
		$this->albumRepository = $albumRepository;
	}

	/**
	 * Delete multiple images (from DB and filesystem)
	 *
	 * @param array $ids Array of image IDs
	 * @param int $albumId The album ID (for cache path)
	 * @return bool
	 */
	public function deleteImages(array $ids, int $albumId): bool
	{
		if (empty($ids) || $albumId <= 0) {
			return true;
		}

		$ids = array_map('intval', $ids);

		// Phase 1: Delete from wowgallery_derivatives first and get file paths
		$repo = new \ITServiceHarpstedt\Component\WowGallery\Site\Repository\DerivativeRepository($this->db);
		$derivativesMap = $repo->getDerivativesForImages($ids);
		$derivativesPaths = [];
		foreach ($derivativesMap as $imgId => $derivs) {
			foreach ($derivs as $deriv) {
				$derivativesPaths[] = JPATH_ROOT . '/' . ltrim($deriv->file_path, '/');
			}
		}

		$this->db->transactionStart();
		try {
			// Delete from database
			$query = $this->db->getQuery(true)
				->delete($this->db->quoteName('#__wowgallery_images'))
				->whereIn($this->db->quoteName('id'), array_map('intval', $ids));

			$this->db->setQuery($query);
			$this->db->execute();

			$this->recalculateAlbumCount($albumId);
			$this->db->transactionCommit();
			
			// Delete physical derivative files after DB commit
			foreach ($derivativesPaths as $path) {
				if (is_file($path)) {
					File::delete($path);
				}
			}

			return true;
		} catch (\Exception $e) {
			$this->db->transactionRollback();
			\Joomla\CMS\Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}

	/**
	 * Recalculate the image_count for an album
	 */
	private function recalculateAlbumCount(int $albumId): void
	{
		$query = $this->db->getQuery(true)
			->select('COUNT(*)')
			->from($this->db->quoteName('#__wowgallery_images'))
			->where($this->db->quoteName('album_id') . ' = ' . $albumId)
			->where($this->db->quoteName('published') . ' = 1');
		
		$this->db->setQuery($query);
		$count = (int) $this->db->loadResult();

		$update = $this->db->getQuery(true)
			->update($this->db->quoteName('#__wowgallery_albums'))
			->set($this->db->quoteName('image_count') . ' = ' . $count)
			->where($this->db->quoteName('id') . ' = ' . $albumId);
		
		$this->db->setQuery($update)->execute();
	}

	/**
	 * Delete an album by ID and optionally clean up filesystem
	 *
	 * @param int $id
	 * @return bool
	 */
	public function deleteAlbum(int $id): bool
	{
		$images = $this->albumRepository->getImages($id);
		$imageIds = array_column($images, 'id');
		
		if (!empty($imageIds)) {
			$this->deleteImages($imageIds, $id);
		}

		try {
			$query = $this->db->getQuery(true)
				->delete($this->db->quoteName('#__wowgallery_albums'))
				->where($this->db->quoteName('id') . ' = ' . (int) $id);

			$this->db->setQuery($query);
			$this->db->execute();

			// Clear cache dir
			$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
			$cachePath = $params->get('cache_path', 'media/com_wowgallery/cache');
			$cacheDir = JPATH_SITE . '/' . ltrim($cachePath, '/\\') . '/' . $id;
			if (is_dir($cacheDir)) {
				\Joomla\CMS\Filesystem\Folder::delete($cacheDir);
			}

			return true;
		} catch (\Exception $e) {
			\Joomla\CMS\Factory::getApplication()->enqueueMessage($e->getMessage(), 'error');
			return false;
		}
	}
}
