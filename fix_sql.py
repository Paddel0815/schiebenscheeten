with open(r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.13.sql', 'r', encoding='utf-8') as f:
    text = f.read()

# Fix \b and \f backtick issues
text = text.replace(' irth_year', 'irth_year')
text = text.replace('\x0cirstname', 'irstname')

with open(r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.13.sql', 'w', encoding='utf-8') as f:
    f.write(text)
