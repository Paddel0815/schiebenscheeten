import re

sqlFile = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\install.mysql.utf8.sql'

with open(sqlFile, 'r', encoding='latin1') as f:
    content = f.read()

# Add columns
content = re.sub(
    r'(honors text.*?,)',
    r'\1\n  portrait_url varchar(255) DEFAULT NULL,\n  plaque_front_url varchar(255) DEFAULT NULL,\n  plaque_back_url varchar(255) DEFAULT NULL,',
    content,
    flags=re.DOTALL
)

# Add child kings table before the first INSERT
childKingsSql = '''
CREATE TABLE IF NOT EXISTS #__schiebenscheeten_child_kings (
  id int unsigned NOT NULL AUTO_INCREMENT,
  king_year smallint unsigned NOT NULL,
  
ame varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  portrait_url varchar(255) DEFAULT NULL,
  plaque_front_url varchar(255) DEFAULT NULL,
  plaque_back_url varchar(255) DEFAULT NULL,
  created datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY idx_year (king_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

'''

content = re.sub(
    r'(CREATE TABLE IF NOT EXISTS #__schiebenscheeten_strassen.*?;)',
    r'\1\n' + childKingsSql,
    content,
    flags=re.DOTALL
)

with open(sqlFile, 'w', encoding='latin1') as f:
    f.write(content)

print("Install SQL Updated")
