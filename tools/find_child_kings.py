import fitz

pdf_path = r'C:\Users\user\.gemini\antigravity\brain\cdd72de5-d07a-4ca8-bab7-88df6b5032d9\.tempmediaStorage\7b2f249d2b713fbb.pdf'

try:
    doc = fitz.open(pdf_path)
    text = ""
    for page in doc:
        text += page.get_text()
        
    lines = text.split('\n')
    for i, line in enumerate(lines):
        if "kinder" in line.lower():
            start = max(0, i-1)
            end = min(len(lines), i+2)
            print(f"\n--- Context around line {i} ---")
            for j in range(start, end):
                print(lines[j])
except Exception as e:
    print(f"Error: {e}")
