import fitz # PyMuPDF
import re

pdf_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\dokumente\500 Jahre-komprimiert.pdf'
out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\rott_findings.txt'

try:
    doc = fitz.open(pdf_path)
    findings = []
    
    for i in range(len(doc)):
        page = doc[i]
        text = page.get_text()
        
        # Split into lines
        lines = text.split('\n')
        
        for j, line in enumerate(lines):
            # If the line contains a Rott identifier
            lower_line = line.lower()
            if "rott" in lower_line or "i. " in lower_line or "ii. " in lower_line or "iii. " in lower_line or "iv. " in lower_line:
                start = max(0, j - 1)
                end = min(len(lines), j + 2)
                context = ' | '.join([l.strip() for l in lines[start:end] if l.strip()])
                findings.append(f"Page {i+1}: {context}")
                
    with open(out_path, 'w', encoding='utf-8') as f:
        f.write("Findings for Rott in PDF:\n")
        f.write("\n".join(findings))
        
    print(f"Extracted {len(findings)} lines from {pdf_path}")
except Exception as e:
    print(f"Error: {e}")
