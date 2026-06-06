import urllib.request
import urllib.parse
import json
import re

out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.20.sql'

query = """
[out:json][timeout:25];
area["name"="Harpstedt"]->.searchArea;
(
  node["addr:street"]["addr:housenumber"](area.searchArea);
  way["addr:street"]["addr:housenumber"](area.searchArea);
);
out center;
"""

url = "https://overpass-api.de/api/interpreter"
data = urllib.parse.urlencode({'data': query}).encode('utf-8')

try:
    req = urllib.request.Request(url, data=data, headers={'User-Agent': 'Mozilla/5.0 Schiebenscheeten-Dev'})
    with urllib.request.urlopen(req) as response:
        result = json.loads(response.read().decode('utf-8'))
        
    elements = result.get('elements', [])
    
    with open(out_path, 'w', encoding='utf-8') as f:
        f.write("-- Update 0.7.20: Hausnummern & Map Overlay Tables\n\n")
        f.write("CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_addresses` (\n")
        f.write("  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,\n")
        f.write("  `street` varchar(255) NOT NULL,\n")
        f.write("  `housenumber` varchar(50) NOT NULL,\n")
        f.write("  `lat` decimal(10,8) NOT NULL,\n")
        f.write("  `lon` decimal(11,8) NOT NULL,\n")
        f.write("  `rott_id` int(11) unsigned DEFAULT NULL,\n")
        f.write("  `polygon_id` int(11) unsigned DEFAULT NULL,\n")
        f.write("  `manual_override` tinyint(1) NOT NULL DEFAULT 0,\n")
        f.write("  PRIMARY KEY (`id`),\n")
        f.write("  KEY `idx_rott_id` (`rott_id`),\n")
        f.write("  KEY `idx_street` (`street`)\n")
        f.write(") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;\n\n")
        
        f.write("CREATE TABLE IF NOT EXISTS `#__schiebenscheeten_rott_polygons` (\n")
        f.write("  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,\n")
        f.write("  `rott_id` int(11) unsigned NOT NULL,\n")
        f.write("  `geojson` text NOT NULL,\n")
        f.write("  PRIMARY KEY (`id`),\n")
        f.write("  KEY `idx_rott_id` (`rott_id`)\n")
        f.write(") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;\n\n")
        
        f.write("TRUNCATE TABLE `#__schiebenscheeten_addresses`;\n\n")
        
        def escape_sql(val):
            return str(val).replace("'", "''")

        for el in elements:
            street = el.get('tags', {}).get('addr:street', '')
            housenumber = el.get('tags', {}).get('addr:housenumber', '')
            
            if el['type'] == 'node':
                lat = el.get('lat')
                lon = el.get('lon')
            else:
                lat = el.get('center', {}).get('lat')
                lon = el.get('center', {}).get('lon')
                
            f.write(f"INSERT INTO `#__schiebenscheeten_addresses` (`street`, `housenumber`, `lat`, `lon`) VALUES ('{escape_sql(street)}', '{escape_sql(housenumber)}', {lat}, {lon});\n")

    print(f"Generated 0.7.20.sql successfully with {len(elements)} addresses.")
except Exception as e:
    print(f"Error: {e}")
