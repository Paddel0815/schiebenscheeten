<?php

namespace Harpstedt\Component\Schiebenscheeten\Administrator\View\Map;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class HtmlView extends BaseHtmlView
{
	public $addresses = [];
	public $polygons = [];
	public $rotts = [];

	public function display($tpl = null)
	{
		$this->addresses = $this->get('Addresses');
		$this->polygons = $this->get('Polygons');
		$this->rotts = $this->get('Rotts');

		$this->addToolbar();

		// Add Leaflet dependencies
		$document = Factory::getApplication()->getDocument();
		$document->addStyleSheet('https://unpkg.com/leaflet@1.9.4/dist/leaflet.css');
		$document->addScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js');
		
		// Add Leaflet Draw dependencies
		$document->addStyleSheet('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css');
		$document->addScript('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js');
		
		// Add Turf.js for point-in-polygon math
		$document->addScript('https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js');

		return parent::display($tpl);
	}

	protected function addToolbar()
	{
		ToolbarHelper::title('Schiebenscheeten - Rott-Karte', 'map');
	}
}
