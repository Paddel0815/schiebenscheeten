import os
import zipfile

def zipdir(path, ziph):
    for root, dirs, files in os.walk(path):
        for file in files:
            if file == 'zip.py':
                continue
            file_path = os.path.join(root, file)
            # Create relative path and convert backslashes to forward slashes
            arcname = os.path.relpath(file_path, path).replace('\\', '/')
            ziph.write(file_path, arcname)

if __name__ == '__main__':
    import xml.etree.ElementTree as ET
    tree = ET.parse('../erweiterungen/com_schiebenscheeten/schiebenscheeten.xml')
    root = tree.getroot()
    version = root.find('version').text
    dist_dir = os.path.join('..', 'dist')
    if not os.path.exists(dist_dir):
        os.makedirs(dist_dir)
    zip_path = os.path.join(dist_dir, f'com_schiebenscheeten_{version}.zip')
    if os.path.exists(zip_path):
        os.remove(zip_path)
    zipf = zipfile.ZipFile(zip_path, 'w', zipfile.ZIP_DEFLATED)
    zipdir('../erweiterungen/com_schiebenscheeten', zipf)
    zipf.close()
    print(f"ZIP {zip_path} created successfully.")
