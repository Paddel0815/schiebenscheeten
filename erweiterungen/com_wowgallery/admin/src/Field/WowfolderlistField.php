<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Filesystem\Folder;

/**
 * Custom field to display a recursive list of all image folders.
 */
class WowfolderlistField extends ListField
{
	protected $type = 'Wowfolderlist';

	protected function getOptions()
	{
		$options = parent::getOptions();
		
		$base = JPATH_ROOT . '/images';
		$realBase = realpath($base);
		
		if ($realBase && is_dir($realBase)) {
			try {
				@set_time_limit(5);
				$iterator = new \RecursiveIteratorIterator(
					new \RecursiveDirectoryIterator($realBase, \RecursiveDirectoryIterator::SKIP_DOTS),
					\RecursiveIteratorIterator::SELF_FIRST
				);
				
				// Limit recursion depth to 3 to prevent OOM errors on large servers
				$iterator->setMaxDepth(3);

				$folderPaths = [];

				foreach ($iterator as $path => $dir) {
					if ($dir->isDir()) {
						$realPath = realpath($path);
						if ($realPath === false || !str_starts_with($realPath, $realBase)) {
							continue;
						}

					    // Skip specific Joomla/hidden directories if necessary
					    $basename = $dir->getBasename();
					    if (str_starts_with($basename, '.') || in_array($basename, ['CVS', '__MACOSX'])) {
					        continue;
					    }
						$folderPaths[] = $realPath;
					}
				}
				
				if (!empty($folderPaths)) {
					sort($folderPaths);
					$rootPath = realpath(JPATH_ROOT);
					foreach ($folderPaths as $folder) {
						$rel = str_replace($rootPath . DIRECTORY_SEPARATOR, '', $folder);
						$rel = str_replace('\\', '/', $rel); // normalize for HTML value
						$options[] = HTMLHelper::_('select.option', $rel, $rel);
					}
				}
			} catch (\Exception $e) {
				// Handle permission/read errors gracefully
			}
		}
		
		return $options;
	}
}
