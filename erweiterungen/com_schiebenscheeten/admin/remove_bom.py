import os

directory = r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src"

for root, dirs, files in os.walk(directory):
    for filename in files:
        if filename.endswith(".php"):
            f = os.path.join(root, filename)
            try:
                with open(f, 'r', encoding='utf-8') as file:
                    content = file.read()
                
                if content.startswith('\ufeff'):
                    content = content.replace('\ufeff', '')
                    with open(f, 'w', encoding='utf-8') as file:
                        file.write(content)
                    print(f"Removed BOM from {f}")
            except Exception as e:
                pass