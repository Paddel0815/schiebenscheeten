from pathlib import Path
import openpyxl

base = Path(r"C:\Users\Patrick\Documents\Einschreiben Schiebenscheeten\Rottliste 2025")
for file in sorted(base.glob("*.xlsx")):
    print(f"\n=== {file.name} ===")
    wb = openpyxl.load_workbook(file, data_only=True, read_only=True)
    for ws in wb.worksheets:
        print(f"-- {ws.title}: rows={ws.max_row}, cols={ws.max_column}")
        if ws.title != "Alle Daten":
            continue
        headers = next(ws.iter_rows(min_row=1, max_row=1, values_only=True))
        print("HEADERS")
        for idx, value in enumerate(headers, start=1):
            if value not in (None, ""):
                print(idx, value)
        print("COLUMN SAMPLES")
        samples = {i: [] for i in range(1, ws.max_column + 1)}
        for row in ws.iter_rows(min_row=2, max_row=ws.max_row, values_only=True):
            for idx, value in enumerate(row, start=1):
                if value not in (None, "") and len(samples[idx]) < 8:
                    samples[idx].append(value)
        for idx, values in samples.items():
            if values:
                print(idx, " | ".join(str(v) for v in values[:8]))
