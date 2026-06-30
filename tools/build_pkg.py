import os
import zipfile
import glob
import xml.etree.ElementTree as ET
from datetime import datetime

WORKSPACE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DIST_DIR = os.path.join(WORKSPACE, 'dist')
PKG_DIR = os.path.join(DIST_DIR, 'packages')

VERSION = "1.0.0"

def zip_folder(folder_path, output_path):
    with zipfile.ZipFile(output_path, 'w', zipfile.ZIP_DEFLATED) as zipf:
        for root, dirs, files in os.walk(folder_path):
            for file in files:
                file_path = os.path.join(root, file)
                arcname = os.path.relpath(file_path, folder_path).replace('\\', '/')
                zipf.write(file_path, arcname)

def build_package():
    if not os.path.exists(DIST_DIR):
        os.makedirs(DIST_DIR)
    if not os.path.exists(PKG_DIR):
        os.makedirs(PKG_DIR)
        
    print(f"Building Master Package in {DIST_DIR}...")
    
    # 1. Identify extensions to package
    extensions = []
    
    # Check for components
    if os.path.exists(os.path.join(WORKSPACE, 'com_schiebenscheeten')):
        extensions.append({'folder': 'com_schiebenscheeten', 'type': 'component'})
        
    # Check for templates
    if os.path.exists(os.path.join(WORKSPACE, 'tpl_schiebenscheeten')):
        extensions.append({'folder': 'tpl_schiebenscheeten', 'type': 'template'})
        
    # Check for modules
    for folder in os.listdir(WORKSPACE):
        if folder.startswith('mod_') and os.path.isdir(os.path.join(WORKSPACE, folder)):
            extensions.append({'folder': folder, 'type': 'module'})
            
    # 2. Zip each extension
    xml_files_str = ""
    for ext in extensions:
        folder_path = os.path.join(WORKSPACE, ext['folder'])
        zip_path = os.path.join(PKG_DIR, f"{ext['folder']}.zip")
        print(f"Zipping {ext['folder']}...")
        zip_folder(folder_path, zip_path)
        
        # Add to XML
        client_attr = ' client="site"' if ext['type'] in ['template', 'module'] else ''
        xml_files_str += f'        <file type="{ext["type"]}" id="{ext["folder"]}"{client_attr}>{ext["folder"]}.zip</file>\n'

    # 3. Generate pkg_schiebenscheeten.xml
    manifest_content = f"""<?xml version="1.0" encoding="utf-8"?>
<extension type="package" version="1.0">
    <name>pkg_schiebenscheeten</name>
    <packagename>schiebenscheeten</packagename>
    <version>{VERSION}</version>
    <creationDate>{datetime.now().strftime('%B %Y')}</creationDate>
    <packager>Harpstedter Bürgerschützen</packager>
    <packagerurl>https://schiebenscheeten.de</packagerurl>
    <description>Master Package for Schiebenscheeten (All-in-One)</description>
    <files folder="packages">
{xml_files_str}    </files>
</extension>
"""
    manifest_path = os.path.join(DIST_DIR, 'pkg_schiebenscheeten.xml')
    with open(manifest_path, 'w', encoding='utf-8') as f:
        f.write(manifest_content)
        
    print("Generated pkg_schiebenscheeten.xml")
        
    # 4. Zip the Master Package
    master_zip_path = os.path.join(DIST_DIR, f"pkg_schiebenscheeten_{VERSION}.zip")
    with zipfile.ZipFile(master_zip_path, 'w', zipfile.ZIP_DEFLATED) as zipf:
        # Add the manifest
        zipf.write(manifest_path, 'pkg_schiebenscheeten.xml')
        # Add the packages
        for ext in extensions:
            zip_path = os.path.join(PKG_DIR, f"{ext['folder']}.zip")
            zipf.write(zip_path, f"packages/{ext['folder']}.zip")
            
    print(f"Master Package successfully created: {master_zip_path}")
    
if __name__ == "__main__":
    build_package()
