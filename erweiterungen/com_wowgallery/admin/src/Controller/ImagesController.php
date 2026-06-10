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

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImageDeletionService;

class ImagesController extends AdminController
{
    public function __construct($config = array())
    {
        parent::__construct($config);
    }

    public function getModel($name = 'Image', $prefix = 'Administrator', $config = array('ignore_request' => true))
    {
        return parent::getModel($name, $prefix, $config);
    }

    /**
     * AJAX endpoint to save order via drag & drop.
     */
    public function saveOrderAjax()
    {
        $this->checkToken('request');

        $pks   = $this->input->post->get('cid', [], 'array');
        $order = $this->input->post->get('order', [], 'array');

        $model = $this->getModel();

        $return = $model->saveorder($pks, $order);

        if ($return) {
            echo new JsonResponse(null, \Joomla\CMS\Language\Text::_('JLIB_APPLICATION_SUCCESS_ORDERING_SAVED'), false);
        } else {
            echo new JsonResponse(null, \Joomla\CMS\Language\Text::_('JLIB_APPLICATION_ERROR_ORDERING_FAILED'), true);
        }

        Factory::getApplication()->close();
    }
    
    /**
     * Override delete to also delete the physical files + thumbnails.
     * We'll use the ImageDeletionService for this.
     */
    public function delete()
    {
        $this->checkToken();

        $pks = $this->input->post->get('cid', array(), 'array');
        if (empty($pks)) {
            $this->setRedirect(\Joomla\CMS\Router\Route::_('index.php?option=com_wowgallery&view=images', false), \Joomla\CMS\Language\Text::_('JERROR_NO_ITEMS_SELECTED'), 'error');
            return false;
        }

        $deletionService = Factory::getContainer()->get(ImageDeletionService::class);
        $db = Factory::getContainer()->get('DatabaseDriver');
        
        // Group items by album_id so we can call deleteImages properly
        $query = $db->getQuery(true)
            ->select('id, album_id')
            ->from($db->quoteName('#__wowgallery_images'))
            ->whereIn($db->quoteName('id'), array_map('intval', $pks));
        $images = $db->setQuery($query)->loadObjectList();

        $byAlbum = [];
        foreach ($images as $img) {
            $byAlbum[(int) $img->album_id][] = (int) $img->id;
        }

        $successCount = 0;
        foreach ($byAlbum as $albumId => $ids) {
            if ($deletionService->deleteImages($ids, $albumId)) {
                $successCount += count($ids);
            }
        }
        
        $this->setRedirect(\Joomla\CMS\Router\Route::_('index.php?option=com_wowgallery&view=images', false), \Joomla\CMS\Language\Text::sprintf('COM_WOWGALLERY_N_ITEMS_DELETED', $successCount));
        return true;
    }
}
