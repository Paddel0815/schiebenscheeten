<?php

namespace ITServiceHarpstedt\Component\WowGallery\Site\View\Album;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\JsonView as BaseJsonView;
use Joomla\CMS\Factory;
use ITServiceHarpstedt\Component\WowGallery\Site\Service\SettingsResolver;

class JsonView extends BaseJsonView
{
    public function display($tpl = null)
    {
        $app = Factory::getApplication();
        $id = $app->input->getInt('id', 0);
        $cursor = $app->input->getInt('cursor', 0);
        
        $item = $this->get('Item');
        
        if (empty($item)) {
            echo json_encode(['error' => 'Album not found']);
            $app->close();
        }

        $menuParams = $app->getParams();
        $settings = SettingsResolver::resolve($item, $menuParams->toArray());
        
        $limit = (int) ($settings->step ?? 12);
        if ($limit < 1) $limit = 12;

        $model = \Joomla\CMS\MVC\Model\BaseDatabaseModel::getInstance('Album', 'ITServiceHarpstedt\\Component\\WowGallery\\Site\\Model\\');
        $images = $model ? $model->getImages($item, $settings, $cursor, $limit) : [];

        $html = \ITServiceHarpstedt\Component\WowGallery\Site\Service\RenderService::render($images, $settings, $item, true);

        // Calculate next cursor
        $lastId = 0;
        if (!empty($images)) {
            $lastImg = end($images);
            // $lastImg is a MediaViewModel, so we use getId()
            $lastId = $lastImg->getId();
        }

        echo json_encode([
            'success' => true,
            'html' => $html,
            'cursor' => $lastId,
            'hasMore' => count($images) === $limit
        ]);
        
        $app->close();
    }
}
