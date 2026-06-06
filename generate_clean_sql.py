import re

sql_4 = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.4.sql'
sql_12 = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.12.sql'
out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.13.sql'

kings = {}

with open(sql_4, 'r', encoding='utf-8') as f:
    for line in f:
        if "INSERT IGNORE INTO" in line and "is_former_king" in line:
            match = re.search(r"VALUES \('([^']*)', '([^']*)', 1, (\d+), (?:'([^']*)', )?'B'\)", line)
            if match:
                lastname = match.group(1)
                firstname = match.group(2)
                year = int(match.group(3))
                override = match.group(4) if match.group(4) else "NULL"
                if override != "NULL":
                    override = f"'{override}'"
                kings[(lastname, year)] = {
                    "firstname": firstname,
                    "override": override,
                    "rott_id": "NULL"
                }

with open(sql_12, 'r', encoding='utf-8') as f:
    for line in f:
        if "UPDATE" in line and "current_rott_id" in line:
            match = re.search(r"current_rott_id = (\d+) WHERE.*king_year = (\d+) AND lastname = '([^']+)'", line)
            if match:
                rott_id = match.group(1)
                year = int(match.group(2))
                lastname = match.group(3)
                if (lastname, year) in kings:
                    kings[(lastname, year)]["rott_id"] = rott_id

with open(out_path, 'w', encoding='utf-8') as f:
    f.write("-- Update 0.7.13: Hard Reset der Ehrentafeln auf Nutzer-Wunsch\n\n")
    f.write("-- 1. Child Kings bereinigen (Max Mustermann etc. löschen)\n")
    f.write("TRUNCATE TABLE `#__schiebenscheeten_child_kings`;\n\n")
    f.write("-- 2. Bestehende Fake-Könige löschen (ohne legacy_import_key und ohne Geburtsjahr)\n")
    f.write("DELETE FROM `#__schiebenscheeten_participants` WHERE `is_former_king` = 1 AND `legacy_import_key` IS NULL AND `birth_year` IS NULL;\n\n")
    f.write("-- 3. Reale Teilnehmer, die fälschlicherweise als König markiert waren (z.B. Uwe Pasiwan), zurücksetzen\n")
    f.write("UPDATE `#__schiebenscheeten_participants` SET `is_former_king` = 0, `king_year` = NULL, `portrait_url` = NULL, `plaque_front_url` = NULL, `plaque_back_url` = NULL WHERE `is_former_king` = 1;\n\n")
    f.write("-- 4. Alle historischen Könige sauber und neu einfügen (inklusive Rott!)\n")
    
    for (lastname, year), data in kings.items():
        firstname = data["firstname"]
        override = data["override"]
        rott_id = data["rott_id"]
        
        cols = "`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`"
        vals = f"'{lastname}', '{firstname}', 1, {year}, 'B'"
        
        if override != "NULL":
            cols += ", `king_year_override`"
            vals += f", {override}"
            
        if rott_id != "NULL":
            cols += ", `current_rott_id`"
            vals += f", {rott_id}"
            
        f.write(f"INSERT IGNORE INTO `#__schiebenscheeten_participants` ({cols}) VALUES ({vals});\n")
        
    f.write("\n")

print("Regenerated 0.7.13.sql with single quotes!")
