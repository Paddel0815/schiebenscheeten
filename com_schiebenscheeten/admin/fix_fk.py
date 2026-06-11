import os

f = r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\install.mysql.utf8.sql"
with open(f, 'r', encoding='utf-8') as file:
    content = file.read()

content = content.replace("\x0ck_schiebenscheeten_strassen", "fk_schiebenscheeten_strassen")

with open(f, 'w', encoding='utf-8') as file:
    file.write(content)