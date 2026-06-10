<?php
namespace ITServiceHarpstedt\Component\WowGallery\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Service\ImportService;
use ITServiceHarpstedt\Component\WowGallery\Administrator\Repository\SyncQueueRepository;

class ImportController extends BaseController
{
    public function import()
    {
        $app = Factory::getApplication();
        
        // 4. CSRF-Token Check
        $this->checkToken();

        $input = $app->getInput();
        $file = $input->files->get('import_file');

        if (empty($file) || $file['error'] !== UPLOAD_ERR_OK) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_NO_FILE'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        // 1. MIME-Type & Extension Check
        if ($file['type'] !== 'application/json' && $file['type'] !== 'text/plain') {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_MIME'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        // 2. Dateigröße Limit (max 10MB)
        if ($file['size'] > 10 * 1024 * 1024) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_SIZE'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        $jsonStr = file_get_contents($file['tmp_name']);
        if (!$jsonStr) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_READ'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        $data = json_decode($jsonStr, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_INVALID_JSON'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        // 3. JSON-Schema-Validierung
        if (!isset($data['meta']) || !isset($data['meta']['version'])) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_SCHEMA_META'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }
        
        if (!isset($data['albums']) || !is_array($data['albums'])) {
            $app->enqueueMessage(Text::_('COM_WOWGALLERY_IMPORT_ERROR_SCHEMA_ALBUMS'), 'error');
            $app->redirect('index.php?option=com_wowgallery&view=import');
            return;
        }

        $db = Factory::getContainer()->get('DatabaseDriver');
        $queueRepo = new SyncQueueRepository($db);
        $policyService = new \ITServiceHarpstedt\Component\WowGallery\Administrator\Service\AlbumPolicyService();
        $importService = new ImportService($db, $queueRepo, $policyService);

        try {
            $result = $importService->execute($data);
            $app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_IMPORT_SUCCESS', $result['albums_imported'], $result['images_imported'], $result['tags_imported']), 'success');
        } catch (\Throwable $e) {
            $app->enqueueMessage(Text::sprintf('COM_WOWGALLERY_IMPORT_FAILED', $e->getMessage()), 'error');
        }

        $app->redirect('index.php?option=com_wowgallery&view=dashboard');
    }
}
