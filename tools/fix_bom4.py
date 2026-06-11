import os

files = [
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Table\StrasseTable.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Table\RottTable.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Model\StrassenModel.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Controller\StrassenController.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\View\Strassen\HtmlView.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\strassen\default.php'
]

for f in files:
    try:
        with open(f, 'rb') as file:
            content = file.read()
        
        # Remove UTF-8 BOM if present
        if content.startswith(b'\xef\xbb\xbf'):
            content = content[3:]
            
        with open(f, 'wb') as file:
            file.write(content)
        print(f"Fixed BOM in {f}")
    except Exception as e:
        print(f"Error on {f}: {e}")
