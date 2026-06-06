<?php
namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;

class StrassenController extends BaseController
{
    public function savePolygon()
    {
        // CSRF check for safety, but maybe skipped if ajax
        // \Joomla\CMS\Session\Session::checkToken() or die('Invalid Token');
        
        $app = Factory::getApplication();
        $rottId = $app->input->getInt('rott_id', 0);
        $geojson = $app->input->getString('geojson', ''); // Raw GeoJSON
        
        // Da GeoJSON JSON ist, muessen wir ggf getRaw() nutzen
        $geojson = $app->input->post->get('geojson', '', 'raw');

        if ($rottId > 0) {
            $table = $this->getTable('Rott', 'Harpstedt\\Component\\Schiebenscheeten\\Administrator\\Table\\');
            if ($table->load($rottId)) {
                $table->geojson_polygon = $geojson;
                if ($table->store()) {
                    echo json_encode(['success' => true]);
                    $app->close();
                }
            }
        }
        
        echo json_encode(['success' => false, 'message' => 'Fehler beim Speichern']);
        $app->close();
    }
}
