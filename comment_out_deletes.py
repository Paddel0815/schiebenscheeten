import re

path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.14.sql'

with open(path, 'r', encoding='utf-8') as f:
    lines = f.readlines()

with open(path, 'w', encoding='utf-8') as f:
    for line in lines:
        if line.startswith("DELETE FROM") or line.startswith("UPDATE"):
            f.write(f"-- {line}")
        else:
            f.write(line)

print("Commented out DELETE and UPDATE in 0.7.14.sql")
