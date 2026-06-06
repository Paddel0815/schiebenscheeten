import fitz # PyMuPDF

pdf_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\dokumente\500 Jahre-komprimiert.pdf'
doc = fitz.open(pdf_path)

print("Checking for Kinderkönig and Rott...")
for i in range(len(doc)):
    text = doc[i].get_text()
    if "Kinderk" in text or "kinderk" in text:
        lines = text.split('\n')
        for j, line in enumerate(lines):
            if "Kinderk" in line or "kinderk" in line:
                start = max(0, j - 2)
                end = min(len(lines), j + 3)
                context = ' | '.join([l.strip() for l in lines[start:end] if l.strip()])
                if "Rott" in context or "rott" in context:
                    print(f"Page {i+1}: {context}")
