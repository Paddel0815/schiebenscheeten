<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;

class TagsController extends AdminController
{
    public function getModel($name = 'Tag', $prefix = 'Administrator', $config = array('ignore_request' => true))
    {
        $model = parent::getModel($name, $prefix, $config);

        return $model;
    }
}
