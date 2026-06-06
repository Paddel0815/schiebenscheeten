import urllib.request
import urllib.parse
import json

query = """
[out:json][timeout:25];
area["name"="Harpstedt"]->.searchArea;
(
  node["addr:street"="Celler Ring"]["addr:housenumber"](area.searchArea);
  way["addr:street"="Celler Ring"]["addr:housenumber"](area.searchArea);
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
    print(f"Hausnummern für 'Celler Ring' in Harpstedt gefunden: {len(elements)}\n")
    
    # Sort elements by house number logically (e.g. 1, 2, 3 instead of 1, 10, 2)
    def extract_num(housenumber):
        import re
        match = re.search(r'\d+', housenumber)
        return int(match.group()) if match else 9999

    elements.sort(key=lambda x: extract_num(x.get('tags', {}).get('addr:housenumber', '')))
    
    for el in elements:
        street = el.get('tags', {}).get('addr:street', '')
        housenumber = el.get('tags', {}).get('addr:housenumber', '')
        
        if el['type'] == 'node':
            lat = el.get('lat')
            lon = el.get('lon')
        else:
            lat = el.get('center', {}).get('lat')
            lon = el.get('center', {}).get('lon')
            
        print(f"Celler Ring {housenumber} (Lat: {lat}, Lon: {lon})")

except Exception as e:
    print(f"Fehler bei der Abfrage: {e}")
