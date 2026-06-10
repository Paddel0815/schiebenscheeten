<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use ITServiceHarpstedt\Component\WowGallery\Administrator\Dto\ScannedFileInfo;

class AlbumFilesystemScanner
{
	private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'mp4', 'webm'];

	/**
	 * @return ScannedFileInfo[]
	 */
	public function scan(string $absPath): array
	{
		$files = [];
		$iterator = new \DirectoryIterator($absPath);

		foreach ($iterator as $fileInfo) {
			if ($fileInfo->isDot() || !$fileInfo->isFile()) {
				continue;
			}

			$filename = $fileInfo->getFilename();

			if (str_starts_with($filename, '.')) {
				continue;
			}

			$ext = strtolower($fileInfo->getExtension());

			if (in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
				$files[] = new ScannedFileInfo(
					$filename,
					$ext,
					$fileInfo->getMTime(),
					$fileInfo->getSize()
				);
			}
		}

		usort($files, function(ScannedFileInfo $a, ScannedFileInfo $b) {
			return strnatcasecmp($a->filename, $b->filename);
		});

		return $files;
	}
}
