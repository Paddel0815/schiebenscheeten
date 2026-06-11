import re

xmlFile = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\schiebenscheeten.xml'

with open(xmlFile, 'r', encoding='utf-8') as f:
    content = f.read()

# Remove the broken scriptfile
content = content.replace("<scriptfile>script.php</scriptfile>\n\t<files folder=\"admin\">", "<files folder=\"admin\">")

# Add it after <namespace>
content = content.replace("</namespace>", "</namespace>\n\t<scriptfile>script.php</scriptfile>")

with open(xmlFile, 'w', encoding='utf-8') as f:
    f.write(content)

print("Fixed XML")
