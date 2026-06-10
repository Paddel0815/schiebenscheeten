<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\Log\Log;

class com_wowgalleryInstallerScript
{
    /**
     * Called before install/update
     */
    public function preflight($type, $parent)
    {
        if ($type === 'install' || $type === 'update') {
            $this->ensureTables();
        }
    }

    /**
     * Called after install/update
     */
    public function postflight($type, $parent)
    {
        if ($type === 'install' || $type === 'update') {
            $this->createCacheDirectory();
        }
    }

    /**
     * Create the cache directory for generated thumbnails
     */
    private function createCacheDirectory(): void
    {
        // Try to read custom cache path from config. If not available (e.g. fresh install),
        // fallback to default path.
        $cachePathStr = 'media/com_wowgallery/cache';
        try {
            $params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
            $cachePathStr = $params->get('cache_path', $cachePathStr);
        } catch (\Exception $e) {
            // Config not ready yet
        }
        
        $cachePath = \Joomla\CMS\Filesystem\Path::clean(JPATH_ROOT . '/' . ltrim($cachePathStr, '/\\'));

        if (!is_dir($cachePath)) {
            try {
                Folder::create($cachePath);
                Log::add('WowGallery: Cache-Verzeichnis erstellt: ' . $cachePath, Log::INFO);
            } catch (\Exception $e) {
                Log::add('WowGallery: Cache-Verzeichnis konnte nicht erstellt werden: ' . $e->getMessage(), Log::WARNING);
            }
        }

        // Create an index.html to prevent directory listing
        $indexFile = $cachePath . '/index.html';
        if (!is_file($indexFile)) {
            @file_put_contents($indexFile, '<!DOCTYPE html><title></title>');
        }
    }

    /**
     * Ensure all required tables exist
     */
    private function ensureTables()
    {
        $db = Factory::getContainer()->get('DatabaseDriver');

        $queries = [
            // Albums
            "CREATE TABLE IF NOT EXISTS `#__wowgallery_albums` (
              `id` int unsigned NOT NULL AUTO_INCREMENT,
              `parent_id` int unsigned DEFAULT NULL,
              `title` varchar(255) NOT NULL,
              `sub_title` varchar(255) DEFAULT NULL,
              `alias` varchar(255) NOT NULL,
              `description` text,
              `folder_path` varchar(500) DEFAULT NULL,
              `cover_image` varchar(500) DEFAULT NULL,
              `cover_auto` tinyint NOT NULL DEFAULT 1,
              `param_layout` varchar(20) DEFAULT NULL,
              `param_image_format` varchar(10) DEFAULT NULL,
              `param_quality_jpg` tinyint unsigned DEFAULT NULL,
              `param_quality_webp` tinyint unsigned DEFAULT NULL,
              `param_quality_avif` tinyint unsigned DEFAULT NULL,
              `param_columns` tinyint unsigned DEFAULT NULL,
              `param_columns_tablet` tinyint unsigned DEFAULT NULL,
              `param_columns_mobile` tinyint unsigned DEFAULT NULL,
              `param_row_height` tinyint unsigned DEFAULT NULL,
              `param_size` char(1) DEFAULT NULL,
              `param_lightbox` tinyint DEFAULT NULL,
              `param_lightbox_effect` varchar(20) DEFAULT NULL,
              `param_lightbox_duration` int DEFAULT NULL,
              `param_hover_effect` varchar(20) DEFAULT NULL,
              `param_captions` varchar(20) DEFAULT NULL,
              `param_color_bg` varchar(30) DEFAULT NULL,
              `param_color_text_below` varchar(30) DEFAULT NULL,
              `param_color_bg_overlay` varchar(30) DEFAULT NULL,
              `param_color_text_overlay` varchar(30) DEFAULT NULL,
              `param_download` tinyint DEFAULT NULL,
              `param_watermark` tinyint DEFAULT NULL,
              `watermark_image` varchar(500) DEFAULT NULL,
              `watermark_text` varchar(255) DEFAULT NULL,
              `watermark_opacity` tinyint unsigned DEFAULT NULL,
              `param_keyboard` tinyint DEFAULT NULL,
              `param_order` varchar(20) DEFAULT NULL,
              `param_pagination` varchar(20) DEFAULT NULL,
              `param_limit` int DEFAULT NULL,
              `param_step` int DEFAULT NULL,
              `param_social_share` tinyint DEFAULT NULL,
              `published` tinyint NOT NULL DEFAULT 1,
              `password` varchar(255) DEFAULT NULL,
              `smart_filter` text DEFAULT NULL,
              `ordering` int NOT NULL DEFAULT 1,
              `image_count` int unsigned NOT NULL DEFAULT 0,
              `last_sync` datetime DEFAULT NULL,
              `created` datetime NOT NULL,
              `created_by` int unsigned NOT NULL DEFAULT 0,
              `modified` datetime DEFAULT NULL,
              `modified_by` int unsigned NOT NULL DEFAULT 0,
              PRIMARY KEY (`id`),
              UNIQUE KEY `idx_alias` (`alias`),
              KEY `idx_parent` (`parent_id`),
              CONSTRAINT `fk_wowgallery_albums_parent`
                FOREIGN KEY (`parent_id`) REFERENCES `#__wowgallery_albums` (`id`)
                ON UPDATE CASCADE ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            // Images
            "CREATE TABLE IF NOT EXISTS `#__wowgallery_images` (
              `id` int unsigned NOT NULL AUTO_INCREMENT,
              `album_id` int unsigned NOT NULL,
              `filename` varchar(500) NOT NULL,
              `title` varchar(255) DEFAULT NULL,
              `description` text,
              `width` smallint unsigned DEFAULT NULL,
              `height` smallint unsigned DEFAULT NULL,
              `filesize` int unsigned DEFAULT NULL,
              `source_hash` char(32) DEFAULT NULL,
              `sync_status` varchar(20) NOT NULL DEFAULT 'ok',
              `mime_type` varchar(50) DEFAULT NULL,
              `exif_date_taken` datetime DEFAULT NULL,
              `exif_camera` varchar(150) DEFAULT NULL,
              `exif_orientation` tinyint unsigned DEFAULT NULL,
              `published` tinyint NOT NULL DEFAULT 1,
              `ordering` int NOT NULL DEFAULT 1,
              `created` datetime NOT NULL,
              `modified` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `idx_album_filename` (`album_id`, `filename`(191)),
              KEY `idx_album_ordering` (`album_id`, `ordering`),
              KEY `idx_exif_date` (`exif_date_taken`),
              CONSTRAINT `fk_wowgallery_images_album`
                FOREIGN KEY (`album_id`) REFERENCES `#__wowgallery_albums` (`id`)
                ON UPDATE CASCADE ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            // Sync Queue
            "CREATE TABLE IF NOT EXISTS `#__wowgallery_sync_queue` (
              `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
              `album_id` int(11) unsigned NOT NULL,
              `job_type` varchar(20) NOT NULL DEFAULT 'sync_album',
              `payload` text DEFAULT NULL,
              `dedupe_key` varchar(255) DEFAULT NULL,
              `status` varchar(20) NOT NULL DEFAULT 'pending',
              `attempt_count` tinyint unsigned NOT NULL DEFAULT 0,
              `worker_id` varchar(64) DEFAULT NULL,
              `priority` tinyint unsigned NOT NULL DEFAULT 5,
              `result_code` int DEFAULT NULL,
              `error_message` text,
              `created_at` datetime NOT NULL,
              `claimed_at` datetime DEFAULT NULL,
              `claimed_until` datetime DEFAULT NULL,
              `started_at` datetime DEFAULT NULL,
              `finished_at` datetime DEFAULT NULL,
              `last_error_at` datetime DEFAULT NULL,
              `retry_after` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `idx_dedupe` (`dedupe_key`),
              KEY `idx_status_priority` (`status`, `priority`, `created_at`),
              KEY `idx_album_id` (`album_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;",
            
            // Tags
            "CREATE TABLE IF NOT EXISTS `#__wowgallery_tags` (
              `id` int unsigned NOT NULL AUTO_INCREMENT,
              `title` varchar(100) NOT NULL,
              `alias` varchar(100) NOT NULL,
              `published` tinyint NOT NULL DEFAULT 1,
              PRIMARY KEY (`id`),
              UNIQUE KEY `idx_alias` (`alias`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            // Image Tags
            "CREATE TABLE IF NOT EXISTS `#__wowgallery_image_tags` (
              `image_id` int unsigned NOT NULL,
              `tag_id` int unsigned NOT NULL,
              PRIMARY KEY (`image_id`, `tag_id`),
              CONSTRAINT `fk_wowgallery_imagetag_image`
                FOREIGN KEY (`image_id`) REFERENCES `#__wowgallery_images` (`id`)
                ON DELETE CASCADE,
              CONSTRAINT `fk_wowgallery_imagetag_tag`
                FOREIGN KEY (`tag_id`) REFERENCES `#__wowgallery_tags` (`id`)
                ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            // Smart Album Images
            "CREATE TABLE IF NOT EXISTS `#__wowgallery_smart_album_images` (
              `smart_album_id` int unsigned NOT NULL,
              `image_id` int unsigned NOT NULL,
              PRIMARY KEY (`smart_album_id`, `image_id`),
              CONSTRAINT `fk_wowgallery_smartalbum_album`
                FOREIGN KEY (`smart_album_id`) REFERENCES `#__wowgallery_albums` (`id`)
                ON DELETE CASCADE,
              CONSTRAINT `fk_wowgallery_smartalbum_image`
                FOREIGN KEY (`image_id`) REFERENCES `#__wowgallery_images` (`id`)
                ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            // Derivatives
            "CREATE TABLE IF NOT EXISTS `#__wowgallery_derivatives` (
              `id` int unsigned NOT NULL AUTO_INCREMENT,
              `image_id` int unsigned NOT NULL,
              `variant_type` varchar(20) NOT NULL,
              `format` varchar(10) NOT NULL,
              `file_path` varchar(500) NOT NULL,
              `width` smallint unsigned DEFAULT NULL,
              `height` smallint unsigned DEFAULT NULL,
              `file_size` int unsigned DEFAULT NULL,
              `status` varchar(20) NOT NULL DEFAULT 'pending',
              `error_message` text DEFAULT NULL,
              `source_hash` char(32) DEFAULT NULL,
              `created_at` datetime NOT NULL,
              `updated_at` datetime DEFAULT NULL,
              `generated_at` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `idx_image_variant` (`image_id`, `variant_type`),
              CONSTRAINT `fk_wowgallery_derivatives_image`
                FOREIGN KEY (`image_id`) REFERENCES `#__wowgallery_images` (`id`)
                ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
        ];

        foreach ($queries as $query) {
            try {
                $db->setQuery($query);
                $db->execute();
            } catch (\Exception $e) {
                Log::add('WowGallery: ensureTables Error: ' . $e->getMessage(), Log::WARNING);
            }
        }

        // --- SCHEMATA-UPGRADE GUARDS (Phase 5) ---
        try {
            $columns = $db->getTableColumns('#__wowgallery_images');
            
            // 1. ADD source_hash if missing
            if (!isset($columns['source_hash'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_images` ADD COLUMN `source_hash` char(32) DEFAULT NULL AFTER `filename`");
                $db->execute();
            }
            
            // Upgrade Albums table for new columns if they are missing
            $albumCols = $db->getTableColumns('#__wowgallery_albums');
            if (!isset($albumCols['password'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_albums` ADD COLUMN `password` varchar(255) DEFAULT NULL AFTER `published`");
                $db->execute();
            }
            if (!isset($albumCols['smart_filter'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_albums` ADD COLUMN `smart_filter` text DEFAULT NULL AFTER `password`");
                $db->execute();
            }
            if (!isset($albumCols['param_columns_tablet'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_albums` ADD COLUMN `param_columns_tablet` tinyint unsigned DEFAULT NULL AFTER `param_columns`");
                $db->execute();
            }
            if (!isset($albumCols['param_columns_mobile'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_albums` ADD COLUMN `param_columns_mobile` tinyint unsigned DEFAULT NULL AFTER `param_columns_tablet`");
                $db->execute();
            }
            if (!isset($albumCols['param_quality_avif'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_albums` ADD COLUMN `param_quality_avif` tinyint unsigned DEFAULT NULL AFTER `param_quality_webp`");
                $db->execute();
            }
            
            // 2. DROP Legacy columns if they exist
            if (isset($columns['thumb_generated'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_images` DROP COLUMN `thumb_generated`");
                $db->execute();
            }
            if (isset($columns['thumbnail_path'])) {
                $db->setQuery("ALTER TABLE `#__wowgallery_images` DROP COLUMN `thumbnail_path`");
                $db->execute();
            }
        } catch (\Exception $e) {
            Log::add('WowGallery: Upgrade-Guards fehlgeschlagen: ' . $e->getMessage(), Log::WARNING);
        }
    }
}
