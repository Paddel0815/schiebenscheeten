<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class AlbumsController extends BaseController
{
	/**
	 * Save an album (create or update)
	 */
	public function save()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app   = Factory::getApplication();
		$input = $app->getInput();
		$data  = $input->get('jform', [], 'array');

		// Generate alias from title if empty
		if (empty($data['alias']) && !empty($data['title'])) {
			$data['alias'] = $this->generateAlias($data['title']);
		}

		// Sanitize alias
		$data['alias'] = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($data['alias']);

		$model  = $this->getModel('Albums');
		$result = $model->saveAlbum($data);

		// Save images data (title, published, ordering)
		$imagesData = $input->get('images', [], 'array');
		if (!empty($imagesData)) {
			$model->saveImages($imagesData);
		}

		if ($result) {
			$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_SAVED'), 'success');
		} else {
			$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_SAVE_ERROR'), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=albums', false));
	}

	/**
	 * Delete an album
	 */
	public function delete()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();

		// Authorization check
		if (!$app->getIdentity()->authorise('core.delete', 'com_wowgallery')) {
			$app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
			$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=albums', false));
			return;
		}

		$id = $this->input->getInt('id', 0);

		if ($id > 0) {
			$model  = $this->getModel('Albums');
			$result = $model->deleteAlbum($id);

			if ($result) {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_DELETED'), 'success');
			} else {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_ALBUM_DELETE_ERROR'), 'error');
			}
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=albums', false));
	}

	/**
	 * Trigger sync for a specific album
	 */
	public function sync()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$id  = $this->input->getInt('id', 0);

		if ($id > 0) {
			try {
				$model = $this->getModel('Albums');
				$album = $model->getAlbum($id);

				if ($album && !empty($album->folder_path)) {
					$db = $app->getContainer()->get(\Joomla\Database\DatabaseInterface::class);
					$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
					$repo->addSyncAlbumJob($id);
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_QUEUED'), 'success');
				} elseif ($album && empty($album->folder_path) && !empty($album->smart_filter)) {
					$db = $app->getContainer()->get(\Joomla\Database\DatabaseInterface::class);
					$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
					$repo->addSmartAlbumJob($id);
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_QUEUED'), 'success');
				} else {
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND'), 'warning');
				}
			} catch (\Throwable $e) {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_ERROR') . ': ' . $e->getMessage(), 'error');
			}
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Trigger force sync (deletes cache folder and regenerates all thumbnails)
	 */
	public function forcesync()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$id  = $this->input->getInt('id', 0);

		if ($id > 0) {
			try {
				$model = $this->getModel('Albums');
				$album = $model->getAlbum($id);

				if ($album && !empty($album->folder_path)) {
					$db = $app->getContainer()->get(\Joomla\Database\DatabaseInterface::class);
					$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
					
					// Nur einen Queue-Marker-Job einfügen, kein Dateisystem-Zugriff hier
					$repo->addForceRebuildJob($id);

					$app->enqueueMessage(Text::_('COM_WOWGALLERY_FORCE_REBUILD_QUEUED'), 'success');
				} else {
					$app->enqueueMessage(Text::_('COM_WOWGALLERY_MSG_ALBUM_NOT_FOUND'), 'warning');
				}
			} catch (\Throwable $e) {
				$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_ERROR') . ': ' . $e->getMessage(), 'error');
			}
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Generate a URL-safe alias from a title
	 */
	private function generateAlias(string $title): string
	{
		$alias = \Joomla\CMS\Filter\OutputFilter::stringURLSafe($title);

		if (empty($alias)) {
			$alias = Factory::getDate()->format('Y-m-d-H-i-s');
		}

		return $alias;
	}

	/**
	 * Publish selected images
	 */
	public function publishImages()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		
		$app = Factory::getApplication();
		$cid = $this->input->get('cid', [], 'array');
		$id = $this->input->getInt('id', 0); // Album ID

		if (!empty($cid)) {
			$model = $this->getModel('Albums');
			$model->publishImages($cid, 1);
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_MSG_IMAGES_PUBLISHED', count($cid)), 'success');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Unpublish selected images
	 */
	public function unpublishImages()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		
		$app = Factory::getApplication();
		$cid = $this->input->get('cid', [], 'array');
		$id = $this->input->getInt('id', 0); // Album ID

		if (!empty($cid)) {
			$model = $this->getModel('Albums');
			$model->publishImages($cid, 0);
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_MSG_IMAGES_UNPUBLISHED', count($cid)), 'success');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Delete selected images
	 */
	public function deleteImages()
	{
		Session::checkToken() or die(Text::_('JINVALID_TOKEN'));
		
		$app = Factory::getApplication();
		$cid = $this->input->get('cid', [], 'array');
		$id = $this->input->getInt('id', 0); // Album ID

		if (!empty($cid)) {
			$model = $this->getModel('Albums');
			$model->deleteImages($cid, $id);
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_MSG_IMAGES_DELETED', count($cid)), 'success');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&layout=edit&id=' . $id, false));
	}

	/**
	 * Get the current sync queue status for an album (JSON)
	 */
	public function queueStatus()
	{
		$app = Factory::getApplication();
		$id = $this->input->getInt('id', 0);
		
		$db = $app->getContainer()->get('DatabaseDriver');
		$repo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
		
		$count = $repo->getPendingCountByAlbum($id);
		
		echo json_encode(['pending' => $count]);
		$app->close();
	}

	/**
	 * Sync all albums
	 */
	public function syncAll()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$db = $app->getContainer()->get('DatabaseDriver');
		
		try {
			// Get all albums
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__wowgallery_albums'))
				->where($db->quoteName('published') . ' = 1');
			$albums = $db->setQuery($query)->loadObjectList();
			
			$queueRepo = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository($db);
			
			$queuedCount = 0;
			foreach ($albums as $album) {
				if (!empty($album->folder_path)) {
					$queueRepo->addSyncAlbumJob((int) $album->id);
					$queuedCount++;
				} elseif (empty($album->folder_path) && !empty($album->smart_filter)) {
					$queueRepo->addSmartAlbumJob((int) $album->id);
					$queuedCount++;
				}
			}
			
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_SYNCALL_QUEUED', $queuedCount), 'success');
		} catch (\Throwable $e) {
			$app->enqueueMessage(Text::_('COM_WOWGALLERY_SYNC_ERROR') . ': ' . $e->getMessage(), 'error');
		}

		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=dashboard', false));
	}

	/**
	 * Clear thumbnail cache
	 */
	public function clearCache()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();

		if (!$app->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
			$app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
			$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=dashboard', false));
			return;
		}
		
		// Lese cache_path aus der Konfiguration
		$params = \Joomla\CMS\Component\ComponentHelper::getParams('com_wowgallery');
		$cachePath = $params->get('cache_path', 'media/com_wowgallery/cache');
		$cacheDir = JPATH_SITE . '/' . ltrim($cachePath, '/\\');
		if (\Joomla\Filesystem\Folder::exists($cacheDir)) {
			// Set all derivatives to stale in DB
			$db = $app->getContainer()->get('DatabaseDriver');
			$query = $db->getQuery(true)
				->update($db->quoteName('#__wowgallery_derivatives'))
				->set($db->quoteName('status') . ' = ' . $db->quote('stale'));
			$db->setQuery($query)->execute();
			
			\Joomla\Filesystem\Folder::delete($cacheDir);
			\Joomla\Filesystem\Folder::create($cacheDir);
		}
		
		$app->enqueueMessage(Text::_('COM_WOWGALLERY_CACHE_CLEARED'), 'success');
		$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=dashboard', false));
	}

	/**
	 * Retry a failed sync job
	 */
	public function retryJob()
	{
		Session::checkToken('get') or Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

		$app = Factory::getApplication();
		$id = $this->input->getInt('id', 0);

		if ($id > 0) {
			$db = $app->getContainer()->get('DatabaseDriver');
			
			// Change status back to pending
			$query = $db->getQuery(true)
				->update($db->quoteName('#__wowgallery_sync_queue'))
				->set($db->quoteName('status') . ' = ' . $db->quote('pending'))
				->set($db->quoteName('error_message') . ' = NULL')
				->set($db->quoteName('attempt_count') . ' = 0') // Reset attempts to give it a fresh start
				->where($db->quoteName('id') . ' = ' . (int) $id);
				
			$db->setQuery($query)->execute();
			
			$app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_JOB_RETRY_QUEUED', $id), 'success');
		}

		// If it's an AJAX request (like from the dashboard table), close the app. Otherwise redirect.
		if ($this->input->get('format') === 'json' || $this->input->isAjax()) {
			echo new \Joomla\CMS\Response\JsonResponse(null, Text::_('COM_WOWGALLERY_JOB_RETRY_QUEUED_SHORT'), false);
			$app->close();
		} else {
			$this->setRedirect(Route::_('index.php?option=com_wowgallery&view=dashboard', false));
		}
	}
}
