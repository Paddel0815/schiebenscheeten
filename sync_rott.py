out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.17.sql'

with open(out_path, 'w', encoding='utf-8') as f:
    f.write("-- Update 0.7.17: Sync rott_id for kings from participants\n\n")
    f.write("UPDATE `#__schiebenscheeten_kings` k\n")
    f.write("JOIN `#__schiebenscheeten_participants` p \n")
    f.write("  ON k.lastname = p.lastname AND k.firstname = p.firstname\n")
    f.write("SET k.rott_id = p.current_rott_id\n")
    f.write("WHERE p.current_rott_id IS NOT NULL AND k.rott_id IS NULL;\n")

print("Created 0.7.17.sql")
