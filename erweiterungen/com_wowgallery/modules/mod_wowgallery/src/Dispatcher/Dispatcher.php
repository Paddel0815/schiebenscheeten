<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Module\WowGallery\Dispatcher;

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Factory;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;

/**
 * WowGallery Module Dispatcher
 *
 * Loads album/folder images and renders the gallery using the
 * shared RenderService from the WowGallery component.
 *
 * @since 1.0.0
 */
class Dispatcher extends AbstractModuleDispatcher
{
	/**
	 * Returns the layout data for the module template.
	 *
	 * @return  array
	 */
	protected function getLayoutData(): array
	{
		$data = parent::getLayoutData();
		$params = $data['params'];

		try {
			$db = Factory::getContainer()->get('DatabaseDriver');

			$albumId = (int) $params->get('album_id', 0);
			$folder = trim((string) $params->get('folder', ''));

			$album = null;
			$images = [];

			if ($albumId > 0) {
				$album = $this->loadAlbum($db, $albumId);
			}

			// Build shortcode-style params from module params
			$moduleParams = [];
			$paramKeys = SettingsResolver::getParamKeys();

			foreach ($paramKeys as $key) {
				// Module params usually don't have 'param_' prefix in Joomla modules, 
				// but check both just in case.
				$val = $params->get($key, $params->get('param_' . $key, ''));

				if ($val !== '' && $val !== null) {
					$moduleParams[$key] = $val;
				}
			}

			// Resolve cascading settings
			$settings = SettingsResolver::resolve($album, $moduleParams);

			$data['passwordRequired'] = false;
			$data['galleryHtml'] = '';
			$data['albumId'] = $albumId;

			if ($album) {
				if (\ITServiceHarpstedt\Component\WowGallery\Site\Helper\PasswordHelper::requiresPassword($album)) {
					$data['passwordRequired'] = true;
					$data['album'] = $album;
				} else {
					$images = $this->loadImages($db, $albumId, $settings);
					$data['galleryHtml'] = RenderService::render($images, $settings, $album);
				}
			}

			$data['titleText'] = trim((string) $params->get('title_text', ''));
		} catch (\Throwable $e) {
			$data['galleryHtml'] = '<!-- WowGallery Module Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' -->';
			$data['titleText'] = '';
		}

		return $data;
	}

	/**
	 * Load album from database.
	 */
	private function loadAlbum(object $db, int $albumId): ?object
	{
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__wowgallery_albums'))
			->where($db->quoteName('id') . ' = ' . $albumId)
			->where($db->quoteName('published') . ' = 1');
		$db->setQuery($query);

		return $db->loadObject() ?: null;
	}

	/**
	 * Load images for an album.
	 *
	 * @param   object  $db        Database driver.
	 * @param   int     $albumId   Album ID.
	 * @param   object  $settings  Resolved settings object.
	 *
	 * @return  array  Array of image objects.
	 */
	private function loadImages(object $db, int $albumId, object $settings): array
	{
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__wowgallery_images'))
			->where($db->quoteName('album_id') . ' = ' . $albumId)
			->where($db->quoteName('published') . ' = 1');

		$order = $settings->order ?? 'ordering';

		switch ($order) {
			case 'filename':
				$query->order($db->quoteName('filename') . ' ASC');
				break;
			case 'date_taken':
				$query->order('COALESCE(' . $db->quoteName('exif_date_taken') . ', ' . $db->quoteName('created') . ') ASC');
				break;
			case 'created':
				$query->order($db->quoteName('created') . ' ASC');
				break;
			case 'title':
				$query->order($db->quoteName('title') . ' ASC');
				break;
			case 'random':
				// PHP shuffle is used below to avoid ORDER BY RAND() performance hit
				break;
			default:
				$query->order($db->quoteName('ordering') . ' ASC');
				break;
		}

		$db->setQuery($query);
		$images = $db->loadObjectList() ?: [];

		if ($order === 'random') {
			shuffle($images);
		}

		$limit = (int) ($settings->limit ?? 0);

		if ($limit > 0 && count($images) > $limit) {
			$images = array_slice($images, 0, $limit);
		}

		return $images;
	}


}
