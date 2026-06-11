import re

sqlFile = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.4.sql'

with open(sqlFile, 'r', encoding='utf-8') as f:
    content = f.read()

# Remove the ALTER TABLE and CREATE TABLE blocks
content = re.sub(r'ALTER TABLE #__schiebenscheeten_participants.*?king_year;', '-- Schema updates moved to script.php', content, flags=re.DOTALL)
content = re.sub(r'CREATE TABLE IF NOT EXISTS #__schiebenscheeten_child_kings.*?;', '-- Schema updates moved to script.php', content, flags=re.DOTALL)

with open(sqlFile, 'w', encoding='utf-8') as f:
    f.write(content)

print("Removed schema updates from 0.7.4.sql")
