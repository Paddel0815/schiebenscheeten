<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\Filesystem\File;

class ImageController extends BaseController
{
    public function serve()
    {
        $app = Factory::getApplication();
        $input = $app->getInput();
        
        $albumId = $input->getInt('album_id', 0);
        $filename = $input->getString('f', '');
        $size = $input->getString('s', 'm');
        $format = $input->getString('ext', 'jpg');
        
        if (!$albumId || empty($filename)) {
            $app->setHeader('HTTP/1.0 404 Not Found', true);
            $app->close();
        }

        // Get album to check password
        $db = Factory::getContainer()->get('DatabaseDriver');
        $query = $db->getQuery(true)
            ->select($db->quoteName('password'))
            ->from($db->quoteName('#__wowgallery_albums'))
            ->where($db->quoteName('id') . ' = ' . $albumId);
        $db->setQuery($query);
        $password = $db->loadResult();

        if (!empty($password)) {
            $session = $app->getSession();
            $authKey = sprintf(\ITServiceHarpstedt\Component\WowGallery\Site\Controller\AlbumController::SESSION_AUTH_KEY, $albumId);
            $authorized = $session->get($authKey, false);
            if (!$authorized) {
                $app->setHeader('HTTP/1.0 403 Forbidden', true);
                $app->close();
            }
        }

        // Construct path using ThumbnailService to match generation logic
        $filePath = \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ThumbnailService::getCachePath($albumId, $filename, $size, $format);
        
        $cleanPath = \Joomla\CMS\Filesystem\Path::clean($filePath);

        if (!File::exists($cleanPath)) {
            $app->setHeader('HTTP/1.0 404 Not Found', true);
            $app->close();
        }

        // Stream the file with caching headers
        $mime = $this->getMimeType($format);
        
        // Cache headers (e.g. 30 days)
        $expires = 60 * 60 * 24 * 30;
        
        $app->setHeader('Content-Type', $mime, true);
        $app->setHeader('Cache-Control', 'public, max-age=' . $expires, true);
        $app->setHeader('Expires', gmdate('D, d M Y H:i:s', time() + $expires) . ' GMT', true);
        $app->setHeader('Pragma', 'cache', true);
        
        $app->sendHeaders();

        readfile($cleanPath);
        $app->close();
    }
    
    private function getMimeType(string $ext): string
    {
        $ext = strtolower($ext);
        switch ($ext) {
            case 'jpg':
            case 'jpeg': return 'image/jpeg';
            case 'png': return 'image/png';
            case 'gif': return 'image/gif';
            case 'webp': return 'image/webp';
            case 'avif': return 'image/avif';
            default: return 'application/octet-stream';
        }
    }
}
