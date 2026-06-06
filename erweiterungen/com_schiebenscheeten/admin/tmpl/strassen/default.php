<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

HTMLHelper::_('bootstrap.tab');
?>

<div class="row">
    <div class="col-md-12">
        <ul class="nav nav-tabs" id="strassenTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list" type="button" role="tab" aria-controls="list" aria-selected="true">
                    <span class="fa fa-list"></span> Straßen-Liste
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="map-tab" data-bs-toggle="tab" data-bs-target="#map-container" type="button" role="tab" aria-controls="map-container" aria-selected="false">
                    <span class="fa fa-map"></span> Interaktive Karte (Polygone)
                </button>
            </li>
        </ul>

        <div class="tab-content mt-3" id="strassenTabsContent">
            <!-- TAB 1: LISTE -->
            <div class="tab-pane fade show active" id="list" role="tabpanel" aria-labelledby="list-tab">
                <div class="alert alert-info">
                    Hier kommt später die Funktion hin, um Straßennamen aus dem Melderegister (Excel/CSV) gesammelt zu importieren und den Rotts zuzuordnen.
                </div>
                
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Straßenname</th>
                            <th>Zugeordnetes Rott</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($this->strassen)) : ?>
                            <tr><td colspan="3">Noch keine Straßen angelegt.</td></tr>
                        <?php else : ?>
                            <?php foreach ($this->strassen as $str) : ?>
                                <tr>
                                    <td><?php echo $str->id; ?></td>
                                    <td><?php echo htmlspecialchars($str->name); ?></td>
                                    <td><?php echo htmlspecialchars($str->rott_title); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- TAB 2: MAP -->
            <div class="tab-pane fade" id="map-container" role="tabpanel" aria-labelledby="map-tab">
                <div class="alert alert-info">
                    <strong>Harpstedt Karte:</strong> Wähle unten ein Rott aus und zeichne das Einzugsgebiet (Polygon) auf der Karte ein. Drücke danach auf "Gebiet speichern".
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label><strong>Rott auswählen:</strong></label>
                        <select id="rottSelect" class="form-select">
                            <option value="">- Bitte wählen -</option>
                            <?php foreach ($this->rotts as $rott) : ?>
                                <option value="<?php echo $rott->id; ?>" data-geojson="<?php echo htmlspecialchars($rott->geojson_polygon ?? ''); ?>">
                                    <?php echo htmlspecialchars($rott->title); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button id="savePolygonBtn" class="btn btn-success me-2" disabled>
                            <span class="fa fa-save"></span> Gebiet speichern
                        </button>
                        <button id="deletePolygonBtn" class="btn btn-danger" disabled>
                            <span class="fa fa-trash"></span> Gebiet löschen
                        </button>
                    </div>
                </div>

                <div id="leafletMap" style="height: 600px; width: 100%; border: 1px solid #ccc;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS & JS via CDN -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Init Map centered on Harpstedt
    var map = L.map('leafletMap').setView([52.908, 8.588], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    var drawControl = new L.Control.Draw({
        edit: {
            featureGroup: drawnItems
        },
        draw: {
            marker: false,
            polyline: false,
            rectangle: false,
            circle: false,
            circlemarker: false,
            polygon: {
                allowIntersection: false,
                showArea: true
            }
        }
    });
    map.addControl(drawControl);

    // Event listener for drawing
    map.on(L.Draw.Event.CREATED, function (event) {
        var layer = event.layer;
        drawnItems.clearLayers(); // Only allow 1 polygon per Rott
        drawnItems.addLayer(layer);
    });

    var rottSelect = document.getElementById('rottSelect');
    var saveBtn = document.getElementById('savePolygonBtn');
    var deleteBtn = document.getElementById('deletePolygonBtn');

    // Load GeoJSON when selecting a Rott
    rottSelect.addEventListener('change', function() {
        drawnItems.clearLayers();
        if (this.value === '') {
            saveBtn.disabled = true;
            deleteBtn.disabled = true;
            return;
        }
        
        saveBtn.disabled = false;
        deleteBtn.disabled = false;
        var geojsonStr = this.options[this.selectedIndex].getAttribute('data-geojson');
        
        if (geojsonStr && geojsonStr.trim() !== '') {
            try {
                var geojsonLayer = L.geoJSON(JSON.parse(geojsonStr));
                geojsonLayer.eachLayer(function (layer) {
                    drawnItems.addLayer(layer);
                });
                map.fitBounds(drawnItems.getBounds());
            } catch (e) {
                console.error("Invalid GeoJSON for Rott", e);
            }
        }
    });

    function savePolygonToBackend(geojsonStr) {
        var rottId = rottSelect.value;
        if (!rottId) return;

        // Fetch API request to Controller via POST body
        var url = 'index.php';
        var formData = new FormData();
        formData.append('option', 'com_schiebenscheeten');
        formData.append('task', 'strassen.savePolygon');
        formData.append('format', 'raw');
        formData.append('rott_id', rottId);
        formData.append('geojson', geojsonStr);
        formData.append('<?php echo \Joomla\CMS\Session\Session::getFormToken(); ?>', '1');

        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(text => {
            try {
                var data = JSON.parse(text);
                if (data.success) {
                    alert("Gebiet erfolgreich aktualisiert!");
                    rottSelect.options[rottSelect.selectedIndex].setAttribute('data-geojson', geojsonStr);
                } else {
                    alert("Fehler beim Speichern: " + data.message);
                }
            } catch(e) {
                alert("Server antwortete mit ungültigem Format. Bitte drücke F12 und schau in die Konsole.");
            }
        })
        .catch(err => {
            alert("Fehler beim Speichern (Netzwerk/Server).");
        });
    }

    // Save GeoJSON to backend
    saveBtn.addEventListener('click', function() {
        var data = drawnItems.toGeoJSON();
        var geojsonStr = JSON.stringify(data);
        savePolygonToBackend(geojsonStr);
    });

    // Delete GeoJSON
    deleteBtn.addEventListener('click', function() {
        if (!confirm("Willst du das Einzugsgebiet für dieses Rott wirklich komplett löschen?")) return;
        drawnItems.clearLayers();
        savePolygonToBackend('');
    });
    
    // Fix map rendering issue when tab is hidden initially
    var mapTab = document.getElementById('map-tab');
    mapTab.addEventListener('shown.bs.tab', function () {
        map.invalidateSize();
    });
});
</script>
