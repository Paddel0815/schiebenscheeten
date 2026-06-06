import re

sql_12 = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.12.sql'
out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.18.sql'

updates = []
with open(sql_12, 'r', encoding='utf-8') as f:
    for line in f:
        if "UPDATE" in line and "current_rott_id" in line:
            match = re.search(r"current_rott_id = (\d+) WHERE.*king_year = (\d+) AND lastname = '([^']+)'", line)
            if match:
                rott_id = match.group(1)
                year = match.group(2)
                lastname = match.group(3)
                updates.append(f"UPDATE `#__schiebenscheeten_kings` SET `rott_id` = {rott_id} WHERE `king_year` = {year} AND `lastname` = '{lastname}';")

with open(out_path, 'w', encoding='utf-8') as f:
    f.write("-- Update 0.7.18: Apply Rotts from 500-Jahre-Buch to the new kings table\n\n")
    for u in updates:
        f.write(u + "\n")

print("Generated 0.7.18.sql")
