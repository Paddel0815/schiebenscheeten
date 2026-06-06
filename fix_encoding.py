# -*- coding: utf-8 -*-
import os
files = [
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\countdown\default.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\straßen\default.php',
    r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\könige\default.php'
]
for f in files:
    try:
        with open(f, 'r', encoding='mbcs') as file:
            content = file.read()
        with open(f, 'w', encoding='utf-8', newline='') as file:
            file.write(content)
    except Exception as e:
        print(f"Error on {f}: {e}")
print("Encoding fixed.")
