<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;

class StrassenController extends BaseController
{
    public function savePolygon()
    {
        $app = Factory::getApplication();
        $rottId = $app->input->post->getInt('rott_id', 0);
        $geojson = $app->input->post->get('geojson', '', 'raw');

        if ($rottId > 0) {
            try {
                $db = Factory::getContainer()->get('DatabaseDriver');
                $query = $db->getQuery(true)
                    ->update($db->quoteName('#__schiebenscheeten_rotts'))
                    ->set($db->quoteName('geojson_polygon') . ' = ' . $db->quote($geojson))
                    ->where($db->quoteName('id') . ' = ' . (int) $rottId);
                    
                $db->setQuery($query);
                $db->execute();
                
                echo json_encode(['success' => true]);
            } catch (\Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Ungültige Rott ID']);
        }
        
        $app->close();
    }
}
