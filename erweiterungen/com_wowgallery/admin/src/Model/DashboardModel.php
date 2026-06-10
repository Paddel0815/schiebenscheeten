<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Factory;
use Joomla\Filesystem\Folder;
use Joomla\Filesystem\File;

class DashboardModel extends BaseDatabaseModel
{
    public function getStats(): object
    {
        $db = $this->getDatabase();
        
        // Count Albums
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_albums'));
        $albumCount = (int) $db->setQuery($query)->loadResult();

        // Count Images and SUM filesize
        $query = $db->getQuery(true)
            ->select('COUNT(id) as img_count, SUM(filesize) as total_size')
            ->from($db->quoteName('#__wowgallery_images'));
        $imgStats = $db->setQuery($query)->loadObject();

        $imageCount = (int) ($imgStats->img_count ?? 0);
        $totalSize = (int) ($imgStats->total_size ?? 0);

        // Jobs
        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_sync_queue'))
            ->where($db->quoteName('status') . ' = ' . $db->quote('pending'));
        $pendingJobs = (int) $db->setQuery($query)->loadResult();

        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__wowgallery_sync_queue'))
            ->where($db->quoteName('status') . ' = ' . $db->quote('error'));
        $failedJobs = (int) $db->setQuery($query)->loadResult();

        // Calculate cache size
        $cacheSize = $this->getCacheSize();

        $health = [
            'gd' => extension_loaded('gd'),
            'imagick' => extension_loaded('imagick'),
            'upload_raw' => ini_get('upload_max_filesize'),
            'upload_bytes' => $this->returnBytes(ini_get('upload_max_filesize')),
            'memory_raw' => ini_get('memory_limit'),
            'memory_bytes' => $this->returnBytes(ini_get('memory_limit')),
            'cache_writable' => is_writable(JPATH_ROOT . '/media/com_wowgallery/cache'),
            'php_version' => PHP_VERSION,
        ];

        return (object)[
            'albums' => $albumCount,
            'images' => $imageCount,
            'total_size' => $totalSize,
            'pending_jobs' => $pendingJobs,
            'failed_jobs' => $failedJobs,
            'cache_size' => $cacheSize,
            'health' => $health
        ];
    }

    public function getFailedJobs(): array
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('q.*, a.title as album_title')
            ->from($db->quoteName('#__wowgallery_sync_queue', 'q'))
            ->join('LEFT', $db->quoteName('#__wowgallery_albums', 'a') . ' ON a.id = q.album_id')
            ->where($db->quoteName('q.status') . ' = ' . $db->quote('error'))
            ->order($db->quoteName('q.created_at') . ' DESC')
            ->setLimit(10);
            
        return $db->setQuery($query)->loadObjectList() ?: [];
    }

    private function getCacheSize(): int
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('COALESCE(SUM(file_size), 0)')
            ->from($db->quoteName('#__wowgallery_derivatives'));
            
        return (int) $db->setQuery($query)->loadResult();
    }

    public function getRecentActivity(): array
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('a.*, COUNT(i.id) as image_count')
            ->from($db->quoteName('#__wowgallery_albums', 'a'))
            ->join('LEFT', $db->quoteName('#__wowgallery_images', 'i') . ' ON i.album_id = a.id')
            ->group($db->quoteName('a.id'))
            ->order($db->quoteName('a.modified') . ' DESC')
            ->setLimit(5);
            
        return $db->setQuery($query)->loadObjectList() ?: [];
    }

    private function returnBytes($val)
    {
        $val = trim($val);
        if (empty($val)) return 0;
        $last = strtolower($val[strlen($val)-1]);
        $val = (int)$val;
        switch($last) {
            case 'g':
                $val *= 1024;
            case 'm':
                $val *= 1024;
            case 'k':
                $val *= 1024;
        }
        return $val;
    }
}
