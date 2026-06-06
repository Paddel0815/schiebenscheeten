<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;

class CountdownController extends FormController
{
    /**
     * Der Prefix für die Weiterleitung (View Name)
     */
    protected $view_item = 'countdown';
    protected $view_list = 'countdown';

    /**
     * Optional: Falls wir spezielle Redirects nach dem Speichern brauchen
     */
    public function save($key = null, $urlVar = null)
    {
        $result = parent::save($key, $urlVar);
        
        // Nach dem Speichern immer wieder auf die gleiche Seite leiten (kein "Save & Close")
        $this->setRedirect(\Joomla\CMS\Router\Route::_('index.php?option=com_schiebenscheeten&view=countdown', false));
        return $result;
    }
}
