<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Administrator\Exception\InvalidPathException;

class StoragePathResolver
{
	/**
	 * Resolves and validates an album folder path.
	 * 
	 * @param string $folderPath Relative path from Joomla Root
	 * @throws InvalidPathException
	 * @return string Absolute verified path
	 */
	public function resolve(string $folderPath): string
	{
		$folderPath = ltrim(trim($folderPath), '/\\');
		$targetPath = JPATH_ROOT . '/' . $folderPath;
		
		$realPath = realpath($targetPath);
		
		if ($realPath === false) {
			throw new InvalidPathException('Path does not exist: ' . $folderPath);
		}

		// Ensure it is still within the site root to prevent directory traversal
		$basePath = realpath(JPATH_ROOT);
		
		if (!str_starts_with($realPath, $basePath)) {
			throw new InvalidPathException('Path is outside allowed bounds: ' . $folderPath);
		}

		if (!is_dir($realPath)) {
			throw new InvalidPathException('Path is not a directory: ' . $folderPath);
		}

		return $realPath;
	}
}
