<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Module\WowGalleryAlbums\Ajax;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Session\Session;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;
use ITServiceHarpstedt\Component\WowGallery\Site\Helper\PasswordHelper;

/**
 * Ajax handler for mod_wowgallery_albums.
 * Called via: index.php?option=com_ajax&module=wowgallery_albums&method=renderAlbum&format=json
 * 
 * @since 1.0.0
 */
class RenderAlbumAjax
{
    /**
     * Handle the AJAX request to render an album's gallery.
     *
     * @return array Response data for JSON encoding
     */
    public static function renderAlbumAjax(): array
    {
        $app = Factory::getApplication();
        $input = $app->getInput();

        // 1. Security: Only accept POST requests
        if ($input->getMethod() !== 'POST') {
            $app->setHeader('status', '405 Method Not Allowed', true);
            return ['success' => false, 'error' => \Joomla\CMS\Language\Text::_('MOD_WOWGALLERY_ALBUMS_ERR_METHOD_NOT_ALLOWED')];
        }

        // 2. Security: Check CSRF token
        if (!Session::checkToken()) {
            $app->setHeader('status', '403 Forbidden', true);
            return ['success' => false, 'error' => \Joomla\CMS\Language\Text::_('MOD_WOWGALLERY_ALBUMS_ERR_INVALID_TOKEN')];
        }

        $albumId = $input->getInt('albumId', 0);
        if ($albumId <= 0) {
            return ['success' => false, 'error' => \Joomla\CMS\Language\Text::_('MOD_WOWGALLERY_ALBUMS_ERR_INVALID_ALBUM_ID')];
        }

        $db = Factory::getContainer()->get('DatabaseDriver');

        // 3. Load Album
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__wowgallery_albums'))
            ->where($db->quoteName('id') . ' = ' . $albumId)
            ->where($db->quoteName('published') . ' = 1');
            
        $db->setQuery($query);
        $album = $db->loadObject();

        if (!$album) {
            return ['success' => false, 'error' => \Joomla\CMS\Language\Text::_('MOD_WOWGALLERY_ALBUMS_ERR_ALBUM_NOT_FOUND')];
        }

        // 4. Password Protection
        if (PasswordHelper::requiresPassword($album)) {
            // Tell the frontend to show a password form instead of the gallery
            return [
                'success' => true,
                'requiresPassword' => true,
                'albumId' => $albumId
            ];
        }

        // 5. Load settings
        // Module specific override params can be passed via POST if we want to inherit module settings,
        // but for simplicity, we just use the global+album settings here, or fetch from DB module.
        $settings = SettingsResolver::resolve($album, []);

        // 6. Load images
        $imagesQuery = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__wowgallery_images'))
            ->where($db->quoteName('album_id') . ' = ' . $albumId)
            ->where($db->quoteName('published') . ' = 1');
            
        $order = $settings->order ?? 'ordering';

        switch ($order) {
            case 'filename':
                $imagesQuery->order($db->quoteName('filename') . ' ASC');
                break;
            case 'date_taken':
                $imagesQuery->order('COALESCE(' . $db->quoteName('exif_date_taken') . ', ' . $db->quoteName('created') . ') ASC');
                break;
            case 'created':
                $imagesQuery->order($db->quoteName('created') . ' ASC');
                break;
            case 'title':
                $imagesQuery->order($db->quoteName('title') . ' ASC');
                break;
            case 'random':
                // Handled in PHP
                break;
            default:
                $imagesQuery->order($db->quoteName('ordering') . ' ASC');
                break;
        }

        $db->setQuery($imagesQuery);
        $images = $db->loadObjectList() ?: [];

        if ($order === 'random') {
            shuffle($images);
        }

        $limit = (int) ($settings->limit ?? 0);
        if ($limit > 0 && count($images) > $limit) {
            $images = array_slice($images, 0, $limit);
        }

        // 7. Render HTML
        $html = RenderService::render($images, $settings, $album);

        return [
            'success' => true,
            'requiresPassword' => false,
            'html' => $html
        ];
    }
}
