import re

sqlFile = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.4.sql'

with open(sqlFile, 'r', encoding='utf-8') as f:
    content = f.read()

# Add king_year_override column
content = content.replace(
    "ADD COLUMN plaque_back_url varchar(255) DEFAULT NULL AFTER plaque_front_url;",
    "ADD COLUMN plaque_back_url varchar(255) DEFAULT NULL AFTER plaque_front_url,\nADD COLUMN king_year_override varchar(20) DEFAULT NULL AFTER king_year;"
)

# Insert the 5 unknown guys
unknown_guys = '''
INSERT IGNORE INTO #__schiebenscheeten_participants (lastname, irstname, is_former_king, king_year, king_year_override, status_code) VALUES 
('F. P. K.', '', 1, 1747, '?', 'B'),
('D. E.', '', 1, 1748, '?', 'B'),
('W. F. M.', '', 1, 1749, '?', 'B'),
('C. H. R.', '', 1, 1750, '?', 'B'),
('D. K.', '', 1, 1751, '?', 'B');
'''

content += "\n" + unknown_guys

with open(sqlFile, 'w', encoding='utf-8') as f:
    f.write(content)

# Update install.mysql.utf8.sql as well
installFile = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\install.mysql.utf8.sql'
with open(installFile, 'r', encoding='latin1') as f:
    ic = f.read()

ic = ic.replace(
    "is_former_king tinyint NOT NULL DEFAULT 0,",
    "is_former_king tinyint NOT NULL DEFAULT 0,\n  king_year_override varchar(20) DEFAULT NULL,"
)

with open(installFile, 'w', encoding='latin1') as f:
    f.write(ic)

print("DB Fixed.")
