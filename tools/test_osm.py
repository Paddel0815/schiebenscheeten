import urllib.request
import urllib.parse
import json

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
    print(f"Gefundene Adressen in Harpstedt: {len(elements)}")
    
    # Zeige die ersten 5 als Beispiel
    print("\nBeispieldaten:")
    for el in elements[:5]:
        street = el.get('tags', {}).get('addr:street', '')
        housenumber = el.get('tags', {}).get('addr:housenumber', '')
        
        # Für Nodes sind lat/lon direkt auf dem Element, für Ways (out center) im 'center' Objekt
        if el['type'] == 'node':
            lat = el.get('lat')
            lon = el.get('lon')
        else:
            lat = el.get('center', {}).get('lat')
            lon = el.get('center', {}).get('lon')
            
        print(f"- {street} {housenumber} (Lat: {lat}, Lon: {lon})")

except Exception as e:
    print(f"Fehler bei der Abfrage: {e}")
