from collections import defaultdict
from pathlib import Path
import re
import unicodedata
import openpyxl

BASE = Path(r"C:\Users\Patrick\Documents\Einschreiben Schiebenscheeten\Rottliste 2025")
YEARS = [1999, 2000, 2001, 2002, 2003, 2004, 2005, 2006, 2007, 2008, 2009, 2010, 2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019, 2022, 2023, 2024, 2025]
COL = {
    "lastname": 29,
    "firstname": 30,
    "rott": 31,
    "competition": 32,
    "status": 33,
    "deceased": 36,
    "active": 37,
    "birth_year": 38,
    "entry": 39,
}


def clean(value):
    if value is None:
        return ""
    text = str(value).strip()
    if text.endswith(".0") and text[:-2].isdigit():
        text = text[:-2]
    return text


def norm_name(value):
    value = clean(value)
    value = value.replace("Ä", "Ae").replace("Ö", "Oe").replace("Ü", "Ue")
    value = value.replace("ä", "ae").replace("ö", "oe").replace("ü", "ue").replace("ß", "ss")
    value = unicodedata.normalize("NFKD", value)
    value = "".join(ch for ch in value if not unicodedata.combining(ch))
    value = value.lower()
    return re.sub(r"[^a-z0-9]", "", value)


def int_or_blank(value):
    text = clean(value)
    return int(text) if re.fullmatch(r"\d+", text) else None


def is_x(value):
    return clean(value).lower() == "x"


rows = []
for file in sorted(BASE.glob("*.xlsx")):
    workbook = openpyxl.load_workbook(file, data_only=True, read_only=True)
    sheet = workbook["Alle Daten"]
    rott_file = file.stem.replace("Rott ", "")

    for row_no, row in enumerate(sheet.iter_rows(min_row=2, values_only=True), start=2):
        lastname = clean(row[COL["lastname"] - 1] if len(row) >= COL["lastname"] else "")
        firstname = clean(row[COL["firstname"] - 1] if len(row) >= COL["firstname"] else "")
        if not lastname and not firstname:
            continue

        marched = []
        for idx, year in enumerate(YEARS, start=1):
            if idx <= len(row) and is_x(row[idx - 1]):
                marched.append(year)

        item = {
            "source": file.name,
            "row": row_no,
            "lastname": lastname,
            "firstname": firstname,
            "name": f"{lastname}, {firstname}",
            "key": f"{norm_name(lastname)}|{norm_name(firstname)}",
            "rott_file": rott_file,
            "rott": clean(row[COL["rott"] - 1] if len(row) >= COL["rott"] else "") or rott_file,
            "birth_year": int_or_blank(row[COL["birth_year"] - 1] if len(row) >= COL["birth_year"] else None),
            "entry": int_or_blank(row[COL["entry"] - 1] if len(row) >= COL["entry"] else None),
            "status": clean(row[COL["status"] - 1] if len(row) >= COL["status"] else ""),
            "active": is_x(row[COL["active"] - 1] if len(row) >= COL["active"] else None),
            "deceased": is_x(row[COL["deceased"] - 1] if len(row) >= COL["deceased"] else None),
            "marched": marched,
        }
        rows.append(item)


groups = []
by_key = defaultdict(list)
for item in rows:
    if item["key"] != "|":
        by_key[item["key"]].append(item)

for key, items in by_key.items():
    if len(items) < 2:
        continue

    births = sorted({item["birth_year"] for item in items if item["birth_year"]})
    rotts = sorted({item["rott"] for item in items if item["rott"]}, key=str)
    if len(births) == 1 and sum(1 for item in items if item["birth_year"]) >= 2:
        strength = "stark"
        rank = 0
    elif len(births) > 1:
        strength = "namensgleich"
        rank = 2
    else:
        strength = "prüfen"
        rank = 1

    groups.append({
        "key": key,
        "rank": rank,
        "strength": strength,
        "label": items[0]["name"],
        "births": births,
        "rotts": rotts,
        "items": items,
    })

groups.sort(key=lambda group: (group["rank"], group["label"].lower(), len(group["items"])))

print(f"Geprüfte Personen: {len(rows)}")
print(f"Dubletten-Gruppen: {len(groups)}")
print(f"Starke Kandidaten: {sum(1 for group in groups if group['strength'] == 'stark')}")
print(f"Zu prüfen: {sum(1 for group in groups if group['strength'] == 'prüfen')}")
print(f"Namensgleich/abweichender Jahrgang: {sum(1 for group in groups if group['strength'] == 'namensgleich')}")
print()

for group in groups:
    print(f"## {group['label']} [{group['strength']}]")
    print(f"Jahrgang(e): {', '.join(str(v) for v in group['births']) or '-'} | Rotts: {', '.join(group['rotts']) or '-'} | Datensätze: {len(group['items'])}")
    for item in group["items"]:
        years = f"{min(item['marched'])}-{max(item['marched'])} ({len(item['marched'])}x)" if item["marched"] else "-"
        flags = []
        if item["active"]:
            flags.append("aktiv")
        if item["deceased"]:
            flags.append("verstorben")
        flag_text = ", ".join(flags) if flags else "-"
        print(
            f"- {item['source']} Zeile {item['row']}: {item['name']} | Rott {item['rott']} | "
            f"Jg {item['birth_year'] or '-'} | Eintritt {item['entry'] or '-'} | Historie {years} | {flag_text}"
        )
    print()
