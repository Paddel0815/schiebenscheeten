<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;

class MapController extends BaseController
{
	public function savePolygon()
	{
		// Need token check in production
		// $this->checkToken('request');
		
		$app = Factory::getApplication();
		$input = $app->input;
		
		$rottId = $input->getInt('rott_id');
		$geojson = $input->get('geojson', '', 'RAW');
		$addressIds = $input->get('address_ids', [], 'ARRAY');
		
		$db = Factory::getContainer()->get('DatabaseDriver');
		
		try {
			// Save polygon
			$query = $db->getQuery(true);
			$query->insert($db->quoteName('#__schiebenscheeten_rott_polygons'))
				->columns([$db->quoteName('rott_id'), $db->quoteName('geojson')])
				->values($rottId . ', ' . $db->quote($geojson));
			$db->setQuery($query);
			$db->execute();
			$polygonId = $db->insertid();
			
			// Update addresses inside the polygon
			if (!empty($addressIds)) {
				$query = $db->getQuery(true);
				$query->update($db->quoteName('#__schiebenscheeten_addresses'))
					->set($db->quoteName('rott_id') . ' = ' . $rottId)
					->set($db->quoteName('polygon_id') . ' = ' . $polygonId)
					->where($db->quoteName('id') . ' IN (' . implode(',', array_map('intval', $addressIds)) . ')');
				$db->setQuery($query);
				$db->execute();
			}
			
			echo new JsonResponse(['success' => true, 'polygon_id' => $polygonId]);
		} catch (\Exception $e) {
			echo new JsonResponse($e, $e->getMessage(), true);
		}
		
		$app->close();
	}

	public function deletePolygon()
	{
		$app = Factory::getApplication();
		$input = $app->input;
		$id = $input->getInt('id');
		
		$db = Factory::getContainer()->get('DatabaseDriver');
		
		try {
			// Delete polygon
			$query = $db->getQuery(true);
			$query->delete($db->quoteName('#__schiebenscheeten_rott_polygons'))
				->where($db->quoteName('id') . ' = ' . $id);
			$db->setQuery($query);
			$db->execute();
			
			// Reset addresses
			$query = $db->getQuery(true);
			$query->update($db->quoteName('#__schiebenscheeten_addresses'))
				->set($db->quoteName('rott_id') . ' = NULL')
				->set($db->quoteName('polygon_id') . ' = NULL')
				->where($db->quoteName('polygon_id') . ' = ' . $id)
				->where($db->quoteName('manual_override') . ' = 0');
			$db->setQuery($query);
			$db->execute();
			
			echo new JsonResponse(['success' => true]);
		} catch (\Exception $e) {
			echo new JsonResponse($e, $e->getMessage(), true);
		}
		
		$app->close();
	}
}
