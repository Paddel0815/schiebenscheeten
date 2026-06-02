import re
import os

header_html = """    <!-- TOPBAR -->
    <div class="topbar">
        <div class="container topbar-container">
            <span>Tradition seit 1509 im Flecken Harpstedt</span>
            <div class="social-icons" style="display: flex; gap: 15px;">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- HEADER / NAVIGATION -->
    <header class="header">
        <div class="container header-container">
            <a href="#" class="logo">
                Bürgerschützen<br>
                <span style="font-size: 0.8rem; letter-spacing: 4px; font-family: var(--font-body); color: var(--h-silver); font-weight: 400; display: block; margin-top: 5px;">Harpstedt von 1509</span>
            </a>
            <nav class="nav">
                <ul>
                    <li><a href="#">Startseite</a></li>
                    <li><a href="#">Das Fest</a></li>
                    <li><a href="#">Die Rotts</a></li>
                    <li><a href="#">Akteure</a></li>
                    <li><a href="#">Historie</a></li>
                    <li><a href="#">Galerie</a></li>
                </ul>
            </nav>
            <div class="header-action" style="display: none;">
                <i class="fa-solid fa-bars" style="color: var(--h-white); font-size: 1.5rem;"></i>
            </div>
        </div>
    </header>"""

footer_html = """    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 40px;">
                <div>
                    <h3 style="color: var(--h-gold); margin-bottom: 20px; font-family: var(--font-heading);">Schiebenscheeten</h3>
                    <p>Das Traditionsfest in Harpstedt seit über 500 Jahren. Ein Fest von Bürgern für Bürger.</p>
                </div>
                <div>
                    <h4 style="color: var(--h-white); margin-bottom: 15px;">Quick Links</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px;"><a href="#" style="color: var(--h-silver); text-decoration: none;">Historie</a></li>
                        <li style="margin-bottom: 10px;"><a href="#" style="color: var(--h-silver); text-decoration: none;">Festprogramm</a></li>
                        <li style="margin-bottom: 10px;"><a href="#" style="color: var(--h-silver); text-decoration: none;">Kinderkönig</a></li>
                        <li style="margin-bottom: 10px;"><a href="#" style="color: var(--h-silver); text-decoration: none;">Die Prager</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="color: var(--h-white); margin-bottom: 15px;">Kontakt</h4>
                    <p><i class="fa-solid fa-location-dot" style="color: var(--h-gold); margin-right: 10px;"></i> Marktplatz 1, Harpstedt</p>
                    <p><i class="fa-solid fa-envelope" style="color: var(--h-gold); margin-right: 10px;"></i> info@schiebenscheeten.de</p>
                </div>
            </div>
            <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; text-align: center; font-size: 0.9rem;">
                &copy; 2026 Harpstedter Bürgerschützen von 1509. Alle Rechte vorbehalten. | <a href="#" style="color: var(--h-gold); text-decoration: none;">Impressum</a>
            </div>
        </div>
    </footer>"""

files = ['mockup_layout3_split.html', 'mockup_layout4_gallery.html', 'mockup_layout5_fullwidth.html']
base_path = "c:/Users/Patrick/Documents/Einschreiben Schiebenscheeten/com_scheibenscheeten/"

for fname in files:
    with open(os.path.join(base_path, fname), 'r', encoding='utf-8') as f:
        html = f.read()
    
    html = re.sub(r'<div class="topbar">.*?</header>', header_html, html, flags=re.DOTALL)
    
    if "<!-- FOOTER -->" not in html:
        html = html.replace('</body>', footer_html + '\n</body>')
        
    with open(os.path.join(base_path, fname), 'w', encoding='utf-8') as f:
        f.write(html)
        
print("Fixed!")
