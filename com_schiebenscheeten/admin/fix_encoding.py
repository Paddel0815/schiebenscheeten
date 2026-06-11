import os

files = [
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Model\OfficerboardModel.php",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\officerboard\default.php",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\tmpl\participants\default.php",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\forms\historic_officer.xml",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\View\Historicofficers\HtmlView.php",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\View\Historicofficer\HtmlView.php",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Model\HistoricofficersModel.php",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Model\HistoricofficerModel.php",
    r"C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\src\Table\HistoricofficerTable.php",
]

# We will just restore them again to get the raw bytes
os.system("git checkout 59bfbed -- " + " ".join(['"'+f+'"' for f in files]))

for f in files:
    try:
        with open(f, 'rb') as file:
            content = file.read()
        
        # Is it valid UTF-8?
        try:
            text = content.decode('utf-8')
            # It IS valid UTF-8. BUT it might contain double-encoded stuff.
            text = text.replace("Ã¤", "ä").replace("Ã¶", "ö").replace("Ã¼", "ü").replace("Ã„", "Ä").replace("Ã–", "Ö").replace("Ãœ", "Ü").replace("ÃŸ", "ß")
            text = text.replace("BǬrgerschǬtzen", "Bürgerschützen").replace("Zeitrume", "Zeiträume").replace("SchieYlisten", "Schießlisten")
        except UnicodeDecodeError:
            # It's Windows-1252!
            text = content.decode('cp1252')
            
        with open(f, 'w', encoding='utf-8') as file:
            file.write(text)
    except Exception as e:
        print("Error on", f, e)