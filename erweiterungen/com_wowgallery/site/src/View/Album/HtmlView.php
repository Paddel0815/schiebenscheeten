<?php
namespace ITServiceHarpstedt\Component\WowGallery\Site\View\Album;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $item;
    protected $state;
    public $params;

    public function display($tpl = null)
    {
        $this->item   = $this->get('Item');
        $this->state  = $this->get('State');
        $this->params = $this->state->get('params');

        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode("\n", $errors), 500);
        }

        if (empty($this->item)) {
            throw new \Exception('Album not found', 404);
        }

        // Password Check
        $app = \Joomla\CMS\Factory::getApplication();
        if (!empty($this->item->password)) {
            $session = $app->getSession();
            $authKey = sprintf(\ITServiceHarpstedt\Component\WowGallery\Site\Controller\AlbumController::SESSION_AUTH_KEY, $this->item->id);
            $authorized = $session->get($authKey, false);
            if (!$authorized) {
                // If the user hasn't authorized, change the template to password
                $this->setLayout('password');
                // Avoid rendering grid/masonry variables that we don't need
                return parent::display();
            }
        }

        return parent::display($tpl);
    }
}
