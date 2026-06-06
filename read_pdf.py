import sys
try:
    import PyPDF2
    with open(r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\dokumente\Ehrentafel_Schuetzenkoenige_2025.pdf', 'rb') as f:
        reader = PyPDF2.PdfReader(f)
        text = ''
        for i in range(min(3, len(reader.pages))):
            text += reader.pages[i].extract_text() + '\n'
        print(text[:1000])
except ImportError:
    print("PyPDF2 not installed")
