import re

in_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\rott_findings.txt'
out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.12.sql'

rott_map = {
    "I. Rott": 1,
    "II. Rott": 2,
    "III. Rott": 3,
    "IV. Rott": 4
}

updates = []

with open(in_path, 'r', encoding='utf-8') as f:
    lines = f.readlines()
    
    for line in lines:
        if "Page 8" in line and "|" in line:
            parts = line.split("|")
            if len(parts) >= 3:
                name_part = parts[0].split(":")[-1].strip()
                rott_part = parts[1].strip()
                year_part = parts[2].strip()
                
                # Split name into first and last
                name_tokens = name_part.split(' ')
                firstname = " ".join(name_tokens[:-1]).replace("'", "\\'")
                lastname = name_tokens[-1].replace("'", "\\'")
                
                rott_id = rott_map.get(rott_part)
                if rott_id and year_part.isdigit():
                    query = f"UPDATE #__schiebenscheeten_participants SET current_rott_id = {rott_id} WHERE is_former_king = 1 AND king_year = {year_part} AND lastname = '{lastname}';"
                    updates.append(query)

with open(out_path, 'w', encoding='utf-8') as f:
    f.write("-- Update für 0.7.12: Historische Rott-Zuordnungen der Könige und neue Felder für Kinderkönige\n\n")
    f.write("-- 1. Automatische Rott-Zuordnung für 73 historische Könige aus dem 500-Jahre-Buch\n")
    f.write("\n".join(updates))
    f.write("\n")

print(f"Generated {len(updates)} UPDATE queries!")
