<?php

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Filesystem\Path;

class FileHelper
{
    /**
     * Safely resolve a path and ensure it stays within JPATH_ROOT to prevent path traversal.
     */
    public static function getSafePath(string $relativePath): ?string
    {
        $fullPath = Path::clean(JPATH_ROOT . '/' . ltrim($relativePath, '/'));
        $realPath = realpath($fullPath);
        $basePath = realpath(JPATH_ROOT);
        
        if ($realPath && str_starts_with($realPath, $basePath) && is_file($realPath)) {
            return $realPath;
        }
        
        return null;
    }
}
