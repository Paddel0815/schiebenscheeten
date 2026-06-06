<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

use Joomla\CMS\MVC\Controller\AdminController;

class EhrentafelnController extends AdminController
{
    public function getModel($name = 'Ehrentafeln', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
