<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;

// Data for JS
$addressesJson = json_encode($this->addresses);
$polygonsJson = json_encode($this->polygons);
$rottsJson = json_encode($this->rotts);

?>
<style>
	#map { height: 700px; width: 100%; border: 2px solid #ccc; border-radius: 5px; }
	.map-controls { margin-bottom: 15px; display: flex; gap: 15px; align-items: center; }
	.rott-legend { padding: 10px; background: white; border-radius: 5px; border: 1px solid #ccc; }
	.legend-item { display: inline-flex; align-items: center; margin-right: 15px; }
	.legend-color { width: 15px; height: 15px; display: inline-block; margin-right: 5px; border-radius: 50%; }
</style>

<div class="row">
	<div class="col-md-12">
		<h2>Rott-Karte (Hausnummern)</h2>
		<p>Zeichne Flächen (Polygone), um Hausnummern automatisch einem Rott zuzuweisen. <br>
		<strong>Anleitung:</strong> Wähle unten das Ziel-Rott aus, klicke rechts auf der Karte auf das Polygon-Werkzeug (Fünfeck), zeichne die Grenzen und klicke auf den Startpunkt, um das Polygon zu schließen. Das System ordnet dann alle markierten Häuser automatisch zu.</p>
		
		<div class="map-controls">
			<div>
				<label for="rott-select"><strong>Neues Polygon zuweisen an:</strong></label>
				<select id="rott-select" class="form-select" style="width: auto; display: inline-block;">
					<?php foreach ($this->rotts as $rott): ?>
						<option value="<?php echo (int)$rott->id; ?>" data-color="<?php echo htmlspecialchars($rott->color, ENT_QUOTES, 'UTF-8'); ?>">
							<?php echo htmlspecialchars($rott->title, ENT_QUOTES, 'UTF-8'); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="rott-legend">
				<strong>Legende:</strong>
				<span class="legend-item"><span class="legend-color" style="background: #999;"></span> Unzugewiesen</span>
				<?php foreach ($this->rotts as $rott): ?>
					<span class="legend-item"><span class="legend-color" style="background: <?php echo htmlspecialchars($rott->color, ENT_QUOTES, 'UTF-8'); ?>;"></span> <?php echo htmlspecialchars($rott->title, ENT_QUOTES, 'UTF-8'); ?></span>
				<?php endforeach; ?>
			</div>
		</div>

		<div id="map"></div>
	</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
	var addresses = <?php echo $addressesJson; ?>;
	var polygons = <?php echo $polygonsJson; ?>;
	
	// Init map centered on Harpstedt
	var map = L.map('map').setView([52.906, 8.587], 14);
	
	L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '© OpenStreetMap'
	}).addTo(map);
	
	// FeatureGroups for markers and polygons
	var drawnItems = new L.FeatureGroup();
	map.addLayer(drawnItems);
	
	var markersGroup = new L.FeatureGroup();
	map.addLayer(markersGroup);
	
	// Load existing polygons
	var polyMap = {};
	polygons.forEach(function(p) {
		var geojson = JSON.parse(p.geojson);
		var layer = L.geoJSON(geojson, {
			style: {
				color: p.rott_color || '#3388ff',
				fillOpacity: 0.2
			}
		});
		
		// Add custom properties to the layer
		layer.eachLayer(function(l) {
			l.dbId = p.id;
			l.rottTitle = p.rott_title;
			drawnItems.addLayer(l);
			l.bindPopup('<b>' + p.rott_title + '</b><br><button class="btn btn-sm btn-danger mt-2" onclick="deletePolygon(' + p.id + ')">Löschen</button>');
		});
	});
	
	// Load addresses as markers
	var markers = [];
	addresses.forEach(function(a) {
		var color = a.rott_id ? (a.rott_color || '#000') : '#999';
		var m = L.circleMarker([parseFloat(a.lat), parseFloat(a.lon)], {
			radius: 4,
			fillColor: color,
			color: '#fff',
			weight: 1,
			opacity: 1,
			fillOpacity: 0.8
		});
		m.bindPopup('<b>' + a.street + ' ' + a.housenumber + '</b><br>Rott: ' + (a.rott_id ? 'Zugewiesen' : 'Unzugewiesen'));
		
		// Attach data for turf math
		m.addressData = a;
		
		markers.push(m);
		markersGroup.addLayer(m);
	});
	
	// Initialize Leaflet Draw
	var drawControl = new L.Control.Draw({
		draw: {
			polyline: false,
			rectangle: false,
			circle: false,
			circlemarker: false,
			marker: false,
			polygon: {
				allowIntersection: false,
				showArea: true
			}
		},
		edit: {
			featureGroup: drawnItems,
			edit: false, // For now, only draw and delete
			remove: false // We handle delete via our own popup button
		}
	});
	map.addControl(drawControl);
	
	// Handle Draw Create
	map.on(L.Draw.Event.CREATED, function (e) {
		var layer = e.layer;
		var geojson = layer.toGeoJSON();
		
		// Which Rott is selected?
		var rottSelect = document.getElementById('rott-select');
		var rottId = rottSelect.value;
		var rottColor = rottSelect.options[rottSelect.selectedIndex].getAttribute('data-color');
		
		// Style the new polygon
		layer.setStyle({ color: rottColor, fillOpacity: 0.2 });
		drawnItems.addLayer(layer);
		
		// Find which addresses are inside using Turf.js
		var turfPoly = turf.polygon(geojson.geometry.coordinates);
		var capturedIds = [];
		
		markers.forEach(function(m) {
			var pt = turf.point([parseFloat(m.addressData.lon), parseFloat(m.addressData.lat)]);
			if (turf.booleanPointInPolygon(pt, turfPoly)) {
				capturedIds.push(m.addressData.id);
				m.setStyle({ fillColor: rottColor });
			}
		});
		
		if (capturedIds.length === 0) {
			alert('Keine Adressen in diesem Polygon gefunden.');
			// We can still save it or drop it. We'll save it.
		}
		
		// Send to server
		fetch('index.php?option=com_schiebenscheeten&task=map.savePolygon', {
			method: 'POST',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: 'rott_id=' + rottId + '&geojson=' + encodeURIComponent(JSON.stringify(geojson)) + '&address_ids[]=' + capturedIds.join('&address_ids[]=')
		})
		.then(response => response.json())
		.then(data => {
			if (data.success) {
				layer.dbId = data.polygon_id;
				layer.bindPopup('<b>Polygon gespeichert</b><br><button class="btn btn-sm btn-danger mt-2" onclick="deletePolygon(' + data.polygon_id + ')">Löschen</button>');
				Joomla.renderMessages({'success': ['Polygon gespeichert und ' + capturedIds.length + ' Hausnummern zugewiesen.']});
			} else {
				alert('Fehler beim Speichern');
			}
		});
	});
	
	// Global delete function
	window.deletePolygon = function(id) {
		if(confirm('Polygon wirklich löschen? Alle zugehörigen Hausnummern verlieren dadurch ihr Rott.')) {
			fetch('index.php?option=com_schiebenscheeten&task=map.deletePolygon', {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: 'id=' + id
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					location.reload();
				}
			});
		}
	};
});
</script>
