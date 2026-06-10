<?php

/**
 * @copyright
 * Patrick Manneck
 * IT-Service-Harpstedt
 * Celler Ring 5
 * 27243 Harpstedt
 * Deutschland
 */

namespace ITServiceHarpstedt\Component\WowGallery\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Application\SiteApplication;

/**
 * Helper class for handling album password protection.
 *
 * @since 1.0.0
 */
class PasswordHelper
{
    /**
     * Check if an album requires a password and the user has NOT yet provided it.
     * 
     * @param object $album The album object (must have id and password properties)
     * @return bool True if a password is required but not provided
     */
    public static function requiresPassword(object $album): bool
    {
        if (empty($album->password)) {
            return false;
        }

        /** @var SiteApplication $app */
        $app = Factory::getApplication();
        $session = $app->getSession();

        // Use the same session key format as AlbumController
        $authKey = sprintf(\ITServiceHarpstedt\Component\WowGallery\Site\Controller\AlbumController::SESSION_AUTH_KEY, $album->id);

        return !$session->get($authKey, false);
    }
}
