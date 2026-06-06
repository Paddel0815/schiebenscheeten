import os

files = [
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\View\Koenige\HtmlView.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\View\Strassen\HtmlView.php'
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
