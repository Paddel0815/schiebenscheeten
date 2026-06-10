<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ExportService;

class ExportController extends BaseController
{
    public function export()
    {
        $app = Factory::getApplication();
        
        // B5-08: Check ACL for security
        if (!$app->getIdentity()->authorise('core.admin', 'com_wowgallery')) {
            throw new \Exception(\Joomla\CMS\Language\Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        $db = Factory::getContainer()->get('DatabaseDriver');
        
        $exportService = new ExportService($db);
        $json = $exportService->generateExport();

        $filename = 'wowgallery_backup_' . date('Ymd_His') . '.json';

        $app->setHeader('Content-Type', 'application/json; charset=utf-8', true);
        $app->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"', true);
        $app->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate', true);
        $app->setHeader('Pragma', 'no-cache', true);
        
        echo $json;
        $app->close();
    }
}
