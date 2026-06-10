<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Module\WowGalleryAlbums\Dispatcher;

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Log\Log;

/**
 * WowGallery Albums Module Dispatcher
 *
 * @since 1.0.0
 */
class Dispatcher extends AbstractModuleDispatcher
{
	protected function getLayoutData(): array
	{
		$data = parent::getLayoutData();
		$params = $data['params'];

		try {
			$db = Factory::getContainer()->get('DatabaseDriver');
			$parentId = (int) $params->get('parent_album_id', 0);
			$showProtected = $params->get('show_password_protected', 'show_locked');
			$showSmart = (int) $params->get('show_smart_albums', 1);

			// 1. Fetch Albums
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__wowgallery_albums'))
				->where($db->quoteName('published') . ' = 1')
				->where($db->quoteName('parent_id') . ' = ' . $parentId)
				->order($db->quoteName('ordering') . ' ASC');

			if ($showProtected === 'hide') {
				$query->where('(' . $db->quoteName('password') . ' IS NULL OR ' . $db->quoteName('password') . ' = ' . $db->quote('') . ')');
			}

			if ($showSmart === 0) {
				$query->where('(' . $db->quoteName('smart_filter') . ' IS NULL OR ' . $db->quoteName('smart_filter') . ' = ' . $db->quote('') . ')');
			}

			$db->setQuery($query);
			$albums = $db->loadObjectList() ?: [];

			if (empty($albums)) {
				$data['albums'] = [];
				return $data;
			}

			$albumIds = array_map(function($a) { return (int) $a->id; }, $albums);
			$albumIdsStr = implode(',', $albumIds);

			// 2. Batch Query for standard album cover images
			$coverImages = [];
			$queryCover = $db->getQuery(true)
				->select('i.album_id, i.filename, i.folder_path')
				->from($db->quoteName('#__wowgallery_images', 'i'))
				->innerJoin('(SELECT album_id, MIN(ordering) AS min_order FROM ' . $db->quoteName('#__wowgallery_images') . ' WHERE published = 1 AND album_id IN (' . $albumIdsStr . ') GROUP BY album_id) AS first ON i.album_id = first.album_id AND i.ordering = first.min_order');

			$db->setQuery($queryCover);
			$standardCovers = $db->loadObjectList() ?: [];
			foreach ($standardCovers as $c) {
				$coverImages[$c->album_id] = $c;
			}

			// 3. Batch Query for smart album cover images (if enabled)
			if ($showSmart === 1) {
				$querySmartCover = $db->getQuery(true)
					->select('sai.smart_album_id AS album_id, MIN(i.id) AS min_id')
					->from($db->quoteName('#__wowgallery_smart_album_images', 'sai'))
					->innerJoin($db->quoteName('#__wowgallery_images', 'i') . ' ON sai.image_id = i.id')
					->where('sai.smart_album_id IN (' . $albumIdsStr . ')')
					->where('i.published = 1')
					->group('sai.smart_album_id');

				$db->setQuery($querySmartCover);
				$smartMinIds = $db->loadObjectList() ?: [];

				if (!empty($smartMinIds)) {
					$imgIds = array_map(function($m) { return (int) $m->min_id; }, $smartMinIds);
					
					$querySmartImgs = $db->getQuery(true)
						->select('id, album_id, filename, folder_path')
						->from($db->quoteName('#__wowgallery_images'))
						->where('id IN (' . implode(',', $imgIds) . ')');
					
					$db->setQuery($querySmartImgs);
					$smartImgs = $db->loadObjectList('id') ?: [];

					foreach ($smartMinIds as $m) {
						if (isset($smartImgs[$m->min_id]) && !isset($coverImages[$m->album_id])) {
							$coverImages[$m->album_id] = $smartImgs[$m->min_id];
						}
					}
				}
			}

			// 4. Assign covers
			foreach ($albums as $album) {
				$album->resolved_cover_url = '';
				
				if (!empty($album->cover_image) && !empty($album->folderpath)) {
					$album->resolved_cover_url = Uri::root() . ltrim($album->folderpath . '/' . $album->cover_image, '/');
				} elseif (isset($coverImages[$album->id])) {
					$img = $coverImages[$album->id];
					if (empty($img->folder_path)) {
						$album->resolved_cover_url = Uri::root() . 'index.php?option=com_wowgallery&task=image.serve&album_id=' . (int)$img->album_id . '&f=' . urlencode($img->filename) . '&s=m';
					} else {
						$album->resolved_cover_url = Uri::root() . ltrim($img->folder_path . '/' . $img->filename, '/');
					}
				}
			}

			$data['albums'] = $albums;
			$data['titleText'] = trim((string) $params->get('title_text', ''));
		} catch (\Throwable $e) {
			$data['albums'] = [];
			$data['titleText'] = '';
			Log::add('WowGallery Albums Module Error: ' . $e->getMessage(), Log::ERROR, 'wowgallery');
			$data['error'] = \Joomla\CMS\Language\Text::_('MOD_WOWGALLERY_ALBUMS_ERR_LOAD_ALBUMS');
		}

		return $data;
	}
}
