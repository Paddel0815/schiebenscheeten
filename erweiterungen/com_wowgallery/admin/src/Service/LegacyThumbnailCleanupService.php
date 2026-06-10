<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\Filesystem\File;
use Joomla\Database\DatabaseInterface;

/**
 * @deprecated since 1.1.0
 */
class LegacyThumbnailCleanupService
{
	private DatabaseInterface $db;

	public function __construct(DatabaseInterface $db)
	{
		$this->db = $db;
	}

	/**
	 * Scans the cache directory and deletes any files that are not registered
	 * in the wowgallery_derivatives table.
	 *
	 * @return int Number of deleted orphaned files.
	 */
	public function cleanupOrphans(): int
	{
		$cacheDir = JPATH_SITE . '/media/com_wowgallery/cache';
		
		if (!Folder::exists($cacheDir)) {
			return 0;
		}

		// 1. Load all registered file paths from the database into a Set (Hash Map)
		$query = $this->db->getQuery(true)
			->select($this->db->quoteName('file_path'))
			->from($this->db->quoteName('#__wowgallery_derivatives'));
			
		$this->db->setQuery($query);
		$registeredPaths = $this->db->loadColumn() ?: [];
		
		// Create a lookup table (set) for O(1) checks. Convert DB paths to absolute paths for comparison.
		$validFilesSet = [];
		foreach ($registeredPaths as $relPath) {
			$absPath = \Joomla\CMS\Filesystem\Path::clean(JPATH_ROOT . '/' . ltrim($relPath, '/'));
			$validFilesSet[$absPath] = true;
		}

		// 2. Iterate through the filesystem and check against the Set
		$deletedCount = 0;
		$files = Folder::files($cacheDir, '.', true, true);
		
		foreach ($files as $file) {
			// Skip index.html files used to prevent directory listing
			if (basename($file) === 'index.html') {
				continue;
			}
			
			$cleanFile = \Joomla\CMS\Filesystem\Path::clean($file);
			if (!isset($validFilesSet[$cleanFile])) {
				if (File::delete($cleanFile)) {
					$deletedCount++;
				}
			}
		}

		return $deletedCount;
	}
}
