<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

class AlbumController extends BaseController
{
    public const SESSION_AUTH_KEY = 'wowgallery.album.%d.authorized';
    public const SESSION_ATTEMPTS_KEY = 'wowgallery.album.%d.attempts';

    public function checkPassword()
    {
        Session::checkToken() or die(\Joomla\CMS\Language\Text::_('JINVALID_TOKEN'));

        $app = Factory::getApplication();
        $input = $app->getInput();
        
        $id = $input->getInt('id', 0);
        $password = $input->getString('album_password', '');
        
        if (!$id) {
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_INVALID_ALBUM_ID'), 'error');
            $this->setRedirect(Route::_('index.php?Itemid=' . $input->getInt('Itemid')));
            return;
        }
        
        // Brute-force protection
        $session = $app->getSession();
        $attemptsKey = sprintf(self::SESSION_ATTEMPTS_KEY, $id);
        $attempts = (int) $session->get($attemptsKey, 0);
        
        if ($attempts >= 5) {
            if ($input->getWord('format') === 'json') {
                echo json_encode(['success' => false, 'error' => \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_TOO_MANY_ATTEMPTS')]);
                $app->close();
            }
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_TOO_MANY_ATTEMPTS'), 'error');
            sleep(2); // small delay to mitigate automated brute force
            $this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&id=' . $id . '&Itemid=' . $input->getInt('Itemid'), false));
            return;
        }

        $model = $this->getModel('Album');
        $album = $model->getItem($id);

        if (!$album || empty($album->password)) {
            $isJson = $input->getWord('format') === 'json';
            if ($isJson) {
                echo json_encode(['success' => false, 'error' => \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_ALBUM_NOT_FOUND_NO_PASSWORD')]);
                $app->close();
            }
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_ALBUM_NOT_FOUND_NO_PASSWORD'), 'error');
            $this->setRedirect(Route::_('index.php?Itemid=' . $input->getInt('Itemid')));
            return;
        }

        $isJson = $input->getWord('format') === 'json';

        if (password_verify($password, $album->password)) {
            $session->set(sprintf(self::SESSION_AUTH_KEY, $id), true);
            $session->set($attemptsKey, 0);
            if ($isJson) {
                echo json_encode(['success' => true, 'message' => \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_CORRECT')]);
                $app->close();
            }
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_CORRECT'), 'success');
        } else {
            $session->set($attemptsKey, $attempts + 1);
            if ($isJson) {
                echo json_encode(['success' => false, 'error' => \Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_INCORRECT')]);
                $app->close();
            }
            $app->enqueueMessage(\Joomla\CMS\Language\Text::_('COM_WOWGALLERY_PASSWORD_INCORRECT'), 'error');
        }

        if (!$isJson) {
            $this->setRedirect(Route::_('index.php?option=com_wowgallery&view=album&id=' . $id . '&Itemid=' . $input->getInt('Itemid'), false));
        }
    }
}
