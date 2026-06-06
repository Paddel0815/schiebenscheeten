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
        $this->checkToken();

        $app   = \Joomla\CMS\Factory::getApplication();
        $model = $this->getModel();
        $data  = $this->input->post->get('jform', [], 'array');

        $form = $model->getForm($data, false);
        if (!$form) {
            $app->enqueueMessage('Fehler beim Laden des Formulars', 'error');
            return false;
        }
        
        $validData = $model->validate($form, $data);

        if ($validData === false) {
            $errors = $model->getErrors();
            foreach ($errors as $error) {
                $app->enqueueMessage($error instanceof \Exception ? $error->getMessage() : $error, 'error');
            }
            $this->setRedirect(\Joomla\CMS\Router\Route::_('index.php?option=com_schiebenscheeten&view=countdown', false));
            return false;
        }

        if ($model->save($validData)) {
            $app->enqueueMessage('Countdown-Einstellungen erfolgreich gespeichert.', 'message');
        } else {
            $app->enqueueMessage('Fehler beim Speichern', 'error');
        }

        $this->setRedirect(\Joomla\CMS\Router\Route::_('index.php?option=com_schiebenscheeten&view=countdown', false));
        return true;
    }
}
