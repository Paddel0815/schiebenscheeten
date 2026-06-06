from collections import defaultdict
from pathlib import Path
import csv
import re
import unicodedata
import openpyxl

ROOT = Path(r"C:\Users\Patrick\Documents\Einschreiben Schiebenscheeten")
BASE = ROOT / "Rottliste 2025"
OUT = ROOT / "dist"
OUT.mkdir(exist_ok=True)

YEARS = [1999, 2000, 2001, 2002, 2003, 2004, 2005, 2006, 2007, 2008, 2009, 2010, 2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019, 2022, 2023, 2024, 2025]
COL = {
    "lastname": 29,
    "firstname": 30,
    "rott": 31,
    "competition": 32,
    "status": 33,
    "anniversary": 35,
    "deceased": 36,
    "active": 37,
    "birth_year": 38,
    "entry": 39,
    "king_year": 40,
    "anniversary_40": 41,
    "anniversary_50": 42,
    "anniversary_60": 43,
    "honors": 44,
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


def rott_sort(value):
    try:
        return int(value)
    except Exception:
        return 99


def source_slug(item):
    return f"{item['source'].replace('.xlsx', '').replace(' ', '')}:Z{item['row']}"


def csv_write(path, fieldnames, rows):
    try:
        handle = path.open("w", newline="", encoding="utf-8-sig")
    except PermissionError:
        path = path.with_name(path.stem + "_neu" + path.suffix)
        handle = path.open("w", newline="", encoding="utf-8-sig")
        print(f"Gesperrt, schreibe Ersatzdatei: {path}")

    with handle:
        writer = csv.DictWriter(handle, fieldnames=fieldnames, delimiter=";")
        writer.writeheader()
        writer.writerows(rows)


def read_rows():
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
                "name_key": f"{norm_name(lastname)}|{norm_name(firstname)}",
                "last_key": norm_name(lastname),
                "first_key": norm_name(firstname),
                "rott": clean(row[COL["rott"] - 1] if len(row) >= COL["rott"] else "") or rott_file,
                "birth_year": int_or_blank(row[COL["birth_year"] - 1] if len(row) >= COL["birth_year"] else None),
                "entry": int_or_blank(row[COL["entry"] - 1] if len(row) >= COL["entry"] else None),
                "status": clean(row[COL["status"] - 1] if len(row) >= COL["status"] else "") or "B",
                "competition": normalise_competition(clean(row[COL["competition"] - 1] if len(row) >= COL["competition"] else "")),
                "king_year": int_or_blank(row[COL["king_year"] - 1] if len(row) >= COL["king_year"] else None),
                "anniversary_40": int_or_blank(row[COL["anniversary_40"] - 1] if len(row) >= COL["anniversary_40"] else None),
                "anniversary_50": int_or_blank(row[COL["anniversary_50"] - 1] if len(row) >= COL["anniversary_50"] else None),
                "anniversary_60": int_or_blank(row[COL["anniversary_60"] - 1] if len(row) >= COL["anniversary_60"] else None),
                "honors": clean(row[COL["honors"] - 1] if len(row) >= COL["honors"] else ""),
                "active": is_x(row[COL["active"] - 1] if len(row) >= COL["active"] else None),
                "deceased": is_x(row[COL["deceased"] - 1] if len(row) >= COL["deceased"] else None),
                "is_anniversary": is_x(row[COL["anniversary"] - 1] if len(row) >= COL["anniversary"] else None),
                "marched": marched,
            }
            rows.append(item)
    return rows


def normalise_competition(value):
    value = value.strip()
    if value.upper() == "U21":
        return "4"
    if value == "3":
        return "ALT3"
    return value if value in {"1", "2", "4"} else "ALT3"


def classify_name_group(items):
    if len(items) < 2:
        return "unique"
    if is_manual_split(items[0]):
        return "manual_split_two_people"
    return "manual_confirmed_duplicate"


def has_same_year_overlap(items):
    for index, left in enumerate(items):
        left_years = set(left["marched"])
        if not left_years:
            continue
        for right in items[index + 1:]:
            if left_years.intersection(right["marched"]):
                return True
    return False


def is_manual_split(item):
    return item["last_key"] == "wuerdemann" and item["first_key"] == "markus"


def choose_current_item(items):
    def score(item):
        latest = max(item["marched"]) if item["marched"] else 0
        return (latest, 1 if item["active"] else 0, item["birth_year"] or 0, -item["row"])

    return sorted(items, key=score, reverse=True)[0]


def merge_items(person_key, items, merge_status):
    current = choose_current_item(items)
    all_years = sorted({year for item in items for year in item["marched"]})
    entry_candidates = [item["entry"] for item in items if item["entry"] and item["entry"] > 0]
    birth_candidates = [item["birth_year"] for item in items if item["birth_year"]]
    honors = " | ".join(dict.fromkeys(item["honors"] for item in items if item["honors"]))
    source_rows = " | ".join(source_slug(item) for item in items)
    review_needed = "0" if merge_status in {"unique", "manual_confirmed_duplicate", "manual_split_two_people"} else "1"

    return {
        "person_key": person_key,
        "merge_status": merge_status,
        "review_needed": review_needed,
        "lastname": current["lastname"],
        "firstname": current["firstname"],
        "city": "Harpstedt",
        "current_rott_id": current_rott_from_last_march(items, current),
        "birth_year": choose_birth_year(items, current),
        "entry_year": min(entry_candidates) if entry_candidates else (min(all_years) if all_years else ""),
        "status_code": current["status"],
        "active": "1" if any(item["active"] for item in items) else "0",
        "deceased": "1" if any(item["deceased"] for item in items) else "0",
        "competition_code": current["competition"],
        "king_year": first_int(items, "king_year"),
        "anniversary_40": first_int(items, "anniversary_40"),
        "anniversary_50": first_int(items, "anniversary_50"),
        "anniversary_60": first_int(items, "anniversary_60"),
        "anniversary_70": "",
        "honors": honors,
        "source_rows": source_rows,
    }


def choose_birth_year(items, current):
    values = sorted({item["birth_year"] for item in items if item["birth_year"]})
    if not values:
        return ""
    if len(values) == 1:
        return values[0]
    return current["birth_year"] or values[0]


def current_rott_from_last_march(items, fallback):
    last_years = [year for item in items for year in item["marched"]]
    if not last_years:
        return fallback["rott"]

    last_year = max(last_years)
    rotts = sorted({item["rott"] for item in items if last_year in item["marched"]}, key=rott_sort)
    return rotts[0] if rotts else fallback["rott"]


def first_int(items, field):
    values = [item[field] for item in items if item[field]]
    return values[0] if values else ""


source_rows = read_rows()
by_name = defaultdict(list)
for row in source_rows:
    by_name[row["name_key"]].append(row)

people = []
history = []
duplicates = []

for name_key, items in sorted(by_name.items(), key=lambda pair: pair[0]):
    status = classify_name_group(items)
    births = sorted({item["birth_year"] for item in items if item["birth_year"]})

    if status == "manual_confirmed_duplicate":
        suffix = births[0] if len(births) == 1 else "confirmed"
        person_key = f"p:{items[0]['last_key']}:{items[0]['first_key']}:{suffix}"
        groups = [(person_key, items, status)]
    elif status == "unique":
        item = items[0]
        suffix = item["birth_year"] if item["birth_year"] else source_slug(item)
        person_key = f"p:{item['last_key']}:{item['first_key']}:{suffix}"
        groups = [(person_key, [item], status)]
    else:
        groups = []
        for item in items:
            suffix = item["birth_year"] if item["birth_year"] else source_slug(item)
            person_key = f"p:{item['last_key']}:{item['first_key']}:{suffix}:{source_slug(item)}"
            groups.append((person_key, [item], status))

    if len(items) > 1:
        group_id = f"d:{items[0]['last_key']}:{items[0]['first_key']}"
        if status == "manual_confirmed_duplicate":
            duplicate_status = "auto_merge"
        elif status == "manual_split_two_people":
            duplicate_status = "separate"
        else:
            duplicate_status = "review"
        for item in items:
            duplicates.append({
                "duplicate_group": group_id,
                "decision": duplicate_status,
                "reason": status,
                "lastname": item["lastname"],
                "firstname": item["firstname"],
                "birth_year": item["birth_year"] or "",
                "rott_id": item["rott"],
                "source_file": item["source"],
                "source_row": item["row"],
                "entry_year": item["entry"] or "",
                "marched_years": ", ".join(str(year) for year in item["marched"]),
            })

    for person_key, group_items, merge_status in groups:
        person = merge_items(person_key, group_items, merge_status)
        people.append(person)

        years_to_sources = defaultdict(list)
        for item in group_items:
            for year in item["marched"]:
                years_to_sources[year].append(item)

        for year, year_items in sorted(years_to_sources.items()):
            rotts = sorted({item["rott"] for item in year_items}, key=rott_sort)
            history.append({
                "person_key": person_key,
                "marched_year": year,
                "rott_ids": ", ".join(rotts),
                "source_rows": " | ".join(source_slug(item) for item in year_items),
            })


legacy_headers = [str(year) for year in YEARS] + [
    "Beitrag + Spende",
    "Name",
    "Vorname",
    "Rott",
    "1 Kaiserpokal\n2 Königsscheibe\n3 Kein Pokal\nU21 Jugendpokal",
    "B Bürgerschütze\nO Offizier\nK Korporal",
    "Geschlecht",
    "Jubiläum",
    "verstorben",
    "Aktive",
    "Jahrgang",
    "Eintritt",
    "Königsjahr",
    "40Jahre",
    "50Jahre",
    "60Jahre",
    "Ehrungen",
    "person_key",
    "review_needed",
    "source_rows",
]

legacy_rows = []
history_by_person = defaultdict(set)
for row in history:
    history_by_person[row["person_key"]].add(int(row["marched_year"]))

for person in people:
    row = {str(year): ("x" if year in history_by_person[person["person_key"]] else "") for year in YEARS}
    row.update({
        "Beitrag + Spende": "",
        "Name": person["lastname"],
        "Vorname": person["firstname"],
        "Rott": person["current_rott_id"],
        "1 Kaiserpokal\n2 Königsscheibe\n3 Kein Pokal\nU21 Jugendpokal": "U21" if person["competition_code"] == "4" else ("3" if person["competition_code"] == "ALT3" else person["competition_code"]),
        "B Bürgerschütze\nO Offizier\nK Korporal": person["status_code"],
        "Geschlecht": "",
        "Jubiläum": "",
        "verstorben": "x" if person["deceased"] == "1" else "",
        "Aktive": "x" if person["active"] == "1" else "",
        "Jahrgang": person["birth_year"],
        "Eintritt": person["entry_year"],
        "Königsjahr": person["king_year"],
        "40Jahre": person["anniversary_40"],
        "50Jahre": person["anniversary_50"],
        "60Jahre": person["anniversary_60"],
        "Ehrungen": person["honors"],
        "person_key": person["person_key"],
        "review_needed": person["review_needed"],
        "source_rows": person["source_rows"],
    })
    legacy_rows.append(row)

csv_write(
    OUT / "rottlisten_2025_import_personen.csv",
    ["person_key", "merge_status", "review_needed", "lastname", "firstname", "city", "current_rott_id", "birth_year", "entry_year", "status_code", "active", "deceased", "competition_code", "king_year", "anniversary_40", "anniversary_50", "anniversary_60", "anniversary_70", "honors", "source_rows"],
    people,
)
csv_write(
    OUT / "rottlisten_2025_import_ausmarsch.csv",
    ["person_key", "marched_year", "rott_ids", "source_rows"],
    history,
)
csv_write(
    OUT / "rottlisten_2025_dubletten_pruefung.csv",
    ["duplicate_group", "decision", "reason", "lastname", "firstname", "birth_year", "rott_id", "source_file", "source_row", "entry_year", "marched_years"],
    duplicates,
)
csv_write(OUT / "rottlisten_2025_import_legacy_format.csv", legacy_headers, legacy_rows)

review_people = sum(1 for person in people if person["review_needed"] == "1")
print(f"Quelle Personenzeilen: {len(source_rows)}")
print(f"Import-Personen nach automatischem Abgleich: {len(people)}")
print(f"Davon noch pruefpflichtig: {review_people}")
print(f"Ausmarsch-Zeilen: {len(history)}")
print(f"Dubletten-Pruefzeilen: {len(duplicates)}")
print(OUT / "rottlisten_2025_import_personen.csv")
print(OUT / "rottlisten_2025_import_ausmarsch.csv")
print(OUT / "rottlisten_2025_dubletten_pruefung.csv")
print(OUT / "rottlisten_2025_import_legacy_format.csv")
