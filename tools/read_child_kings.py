import fitz

pdf_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\dokumente\Ehrentafel_Kinderkoenigin_2025.pdf'

try:
    doc = fitz.open(pdf_path)
    text = ""
    for page in doc:
        text += page.get_text()
        
    print(text)
except Exception as e:
    print(f"Error: {e}")
