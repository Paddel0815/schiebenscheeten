import fitz

pdf_path = r'C:\Users\user\.gemini\antigravity\brain\cdd72de5-d07a-4ca8-bab7-88df6b5032d9\.tempmediaStorage\7b2f249d2b713fbb.pdf'

try:
    doc = fitz.open(pdf_path)
    text = ""
    for page in doc:
        text += page.get_text()
        
    print(f"Total characters: {len(text)}")
    print(f"First 100 characters: {text[:100]}")
except Exception as e:
    print(f"Error: {e}")
