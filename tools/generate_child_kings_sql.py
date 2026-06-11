import re

text = """
1913	 Grbmeyer, Heinrich
1919	 Pagels, Wilhelm
1920	 Brinkmann, Karl
1921	 Wessel, Richard
1924	 Barlage, Heinrich
1925	 Barlage, Heinrich
1926	 Knolle, Gustav
1927	 Johannpeter, Heinz
1928	 Bobrink, Heinrich
1929	 Elvers, Bernhard
1930	 Kennert, Kurt
1931	 Barlage, Heinz
1932	 Rogge, Gnter
1933	 Bursee, Karl-Heinz
1934	 Huntemann, Heinz
1935	 Voigt, Herbert
1936	 Fleischer, Hans
1937	 Rohdenburg, Gnter
1938	 Schrder, Theodor
1948	 Meyer, Herbert
1949	 Wbse, Wilhelm
1950	 Sagemann, Helmut
1951	 Pleus, Heinz
1952	 Stratmeyer, Werner
1953	 Ohlendorf, Otto
1954	 Filodda, Wolfgang
1955	 Grper, Helmut
1956	 Hellbusch, Hans-Peter
1957	 Ahrens, Karl-Heinz
1958	 Schumacher, Werner
1959	 Hellbusch, Klaus
1960	 Wessel, Albert
1961	 Halm, Peter
1962	 Sander, Heinrich
1963	 Grote, Claus
1964	 Horstmann, Werner
1965	 Wulferding, Wolfgang
1966	 Schnakenberg, Hermann
1967	 Niehaus, Oswald
1968	 Windhorst, Herbert
1969	 Stadermann, Bernd
1970	 Schumacher, Uwe
1971	 Ranke, Rolf
1972	 Scharringhausen, Rainer
1973	 Scholz, Jrgen
1974	 Schrder, Andreas
1975	 Strachowitz, Michael
1976	 Eiskamp, Henning
1977	 Gbbert, Alf
1978	 Bchau, Dirk Joachim
1979 	 Panning, Peter
1980	 Rohlfs, Michael
1981	 Wessel, Arndt
1982	 Huschenbeth, Olaf
1983	 Meyer, Michael
1984	 Sudmann, Henning
1985	 Coren, Holger
1986	 Pussack, Andreas
1987	 Wrdemann, Silke
1988	 Coors, Nicole
1989	 Wessel, Ilona
1990	 Pleus, Tatjana
1991	 Marreau, Frank
1992	 Hellbusch, Ilka
1993	 Hellbusch, Christina
1994	 Akkermann, Klaas
1995	 Michl, Tanja
1996	 Siemers, Malte
1997	 Siemers, Arne
1998	 Schnakenberg, Ina
1999	 Bode, Jan
2000	 Bokelmann, Femke
2001	 Bschelmann, Stefan
2002	 Wallner, Vanessa
2003	 Mller, Carina
2004	 Neumann, Anna-Christina
2005	 Sendmeyer, Benedict
2006	 Sander, Hendrik
2007	 Ahlers, Volker
2008	 Ranke, Lena
2009	 Eiskamp, Christoph
2010	 Hannekum, Rike
2011	 Klattenhoff, Fynn
2012	 Volkmer, Ole
2013	 Wessel, Adrian
2014 	 Rohlfs, Laura
2015 	 Decker, Kim
2016	 Hellbusch, Neele
2017	 Bahrs, Rieke
2018   Rohlfs, Marten
2019	 Holz, Johanna
2022 	 Wachholder, Anouk
2023	 Bokelmann, Hanna
2024	 Hofmann, Tiana 
2025	 Lux, Mayra
"""

text = text.replace("Grbmeyer", "Grübmeyer")
text = text.replace("Gnter", "Günter")
text = text.replace("Schrder", "Schröder")
text = text.replace("Wbse", "Wöbse")
text = text.replace("Grper", "Gröper")
text = text.replace("Jrgen", "Jürgen")
text = text.replace("Gbbert", "Gübbert")
text = text.replace("Bchau", "Büchau")
text = text.replace("Coren", "Corßen")
text = text.replace("Wrdemann", "Würdemann")
text = text.replace("Bschelmann", "Böschelmann")
text = text.replace("Mller", "Müller")

lines = text.strip().split('\n')
out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.19.sql'

with open(out_path, 'w', encoding='utf-8') as f:
    f.write("-- Update 0.7.19: Import Child Kings from Ehrentafel_Kinderkoenigin_2025.pdf\n\n")
    f.write("TRUNCATE TABLE `#__schiebenscheeten_child_kings`;\n\n")
    
    count = 0
    for line in lines:
        line = line.strip()
        if not line: continue
        match = re.search(r'(\d{4})\s+(.+?),\s+(.+)', line)
        if match:
            year = match.group(1)
            lastname = match.group(2).strip()
            firstname = match.group(3).strip()
            f.write(f"INSERT IGNORE INTO `#__schiebenscheeten_child_kings` (`king_year`, `lastname`, `firstname`) VALUES ({year}, '{lastname}', '{firstname}');\n")
            count += 1
            
print(f"Generated 0.7.19.sql successfully with {count} child kings!")
