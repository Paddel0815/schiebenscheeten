import re

schuetzen_text = """
1668 Wortmann, Harm
1707 Brinkmann, Gerd
1708 Lehmkuhl, Dietrich
1709 Barlage, Tönnies
1746 Barlage, Christ. Herm.
1778 Krüger, Dietrich
1782 Sparkuhl, Christian
1783 Pestrup, H.
1785 Seelmann, Wilhelm
1787 Meyer, Hinrich, Detlef
1791 Pestrup, Hinrich
1797 Berger, Conrad
1799 Niemann, Carsten
1802 Bödeker, F. L.
1811 Neuhaus, Joh. Dietr.
1814 Ellinghausen, H.
1822 Kunst, J. H.
1828 Reiners, J. D.
1830 Bahrs, Wilhelm
1833 Grote, Heinrich
1836 Lehmann, Wilhelm
1839 Müller, Heinrich
1841 Bade, Joh. Wilh. Fried.
1843 Pestrup, J. H.
1846 Timmermann, J. H.
1848 Wöbse, J. H.
1849 Barlage, J. E.
1850 Althaus, H. F. W.
1851 Horstmann, Friedrich
1852 Pestrup, J. W. B.
1853 Schröder, Heinrich
1854 Meyer, H.
1855 Horstmann, Christoph
1857 Horstmann, Hermann
1858 Bückmann, Bernd
1860 Stolze, Fritz
1861 Timmermann, J. K.
1862 Huntemann, Joh. Herm.
1863 Stolze, Fritz
1865 Schwiering, C. F. W.
1866 Ploghöft, Friedrich
1867 Schweers, Friedrich
1869 Barlage, J. L.
1870 Duveneck, H. B.
1871 Huntemann, J. H.
1872 Schröder, D. H.
1873 Brinkmann, Dietrich
1874 Würdemann, Dietrich
1875 Niemann, F. D.
1876 Würdemann, Dietrich
1877 Würdemann, Dietrich
1878 Schäfer, G.
1880 Nonnenkamp, F.
1881 Nonnenkamp, F.
1882 Ranke, August
1883 Ranke, August
1884 Bockhorst, Heinrich
1885 Georg, Georg
1886 Nonnenkamp, F.
1887 Bahrs, Fr.
1888 Pestrup, H. H.
1889 Beuke, Hermann
1890 Würdemann, Dietrich
1891 Duvenekk, Wilhelm
1892 Leideck, B.
1893 Stolze, Fritz
1894 Hoffmeyer, Heinrich
1895 Schütte, H.
1896 Duveneck, D.
1897 Horstmann, H.
1898 Menke, Heinrich
1899 Wulferding, H.
1900 Pestrup, Johann
1901 Niemann, H.
1902 Mahlstedt, Chr.
1903 Thöle, Friedrich
1904 Peters, Johann
1905 Schröder, Friedrich
1906 Stolze, Christel
1907 Borchers, Friedrich
1908 Hasselmann, Heinrich
1909 Ranke, Heinrich
1910 Kracke, Heinrich
1911 Gerke, Heinrich
1912 Knoop, Heinrich
1913 Hoffmeyer, Heinrich
1914 Hillmann, Heinrich
1920 Heine, Albert
1921 Müller, Georg
1922 Schröder, Theodor
1923 Bahrs, Cord
1924 Hartmann, Heinrich
1925 Braun, Friedrich
1926 Horstmann, Hermann
1927 Burdorf, Heinrich
1928 Poppe, Heinrich
1929 Osmer, Johann
1930 Eiskamp, Wilhelm
1931 Hoffmeyer, Wilhelm
1933 Alfke, Wilhelm
1934 Plate, Heinrich
1935 Grote, August
1936 Coors, Otto
1937 Kieselhorst, Dietrich
1938 Alfke, Wilhelm
1939 Sparkuhl, Johann
1948 Gärtner, Fritz
1949 Meier, Johann
1950 Horstmann, Hans
1951 Bahrs, Johann
1952 Bobrink, Hermann
1953 Parchmann, Robert
1954 Pestrup, Heinrich
1955 Knolle, Gustav
1956 Eiskamp, Henry
1957 Stolle, Alfred
1958 Ranke, Fritz
1959 Nordmann, Willi
1960 Scholz, Rudi
1961 Ranke, August
1962 Willms, Hermann
1963 Lakewand, Johann
1964 Willms, Fritz
1965 Wulferding, Christel
1966 Bädeker, Fred
1967 Lutat, Armin
1968 Meyer, Dietrich
1969 Lakewand, Gerhard
1970 Sudmann, Heinrich
1971 Bädeker, Fred
1972 Höpfner, Leo
1973 Fassauer, Helmut
1974 Mende, Rolf
1975 Looft, Hans-Hermann
1976 Müller, Wolf
1977 Hartmann, Johann
1978 Corßen, Manfred
1979 Wolle, Heinz
1980 Grote, Claus
1981 Schumacher, Horst
1982 Rohlfs, Günter
1983 Krolage, B. P. Joseph
1984 Thomas, Heinz-Jürgen
1985 Ahrens, Günter
1986 Voigt, Bernhard
1987 Thomas, Werner
1988 Günnemann, Alfred
1989 Wöbse, Jürgen
1990 Ranke, Rolf 
1991 Wessel, Arndt
1992 Volkmer, Heinz
1993 Bokelmann, Horst
1994 Kieselhorst, Dieter
1995 Bode, Werner
1996 Volkmer, Ralf
1997 Wolle, Rüdiger
1998 Krolage, B. P. Joseph
1999 Hellbusch, Heinz
2000 Borchers, Günter
2001 Müller, Robert
2002 Manneck, Patrick
2003 Volkmer, Bernd
2004 Knolle, Konrad
2005 Bruns, Stephan
2006 Riess, Egon
2007 Hoffmann, Matthias
2008 Kasch, Michael
2009 Mahlstedt, Jürgen
2010 Tangemann, Lars
2011 Lorenz, Günter
2012 Voß, Michael
2013 Bahrs, Holger
2014 Schötschel, Stefan
2015 Harnisch, Eike
2016 Roreger, Marco
2017 Böhm, Malte
2018 Windhorst, Jan
2019 Pasiwan, Uwe
2022 Nowotnick, Andreas
2023 Eiskamp, Frieder
2024 Hackfeld, Horst
2025 Rohde, Felix
"""

kinder_text = """
1913 Grübmeyer, Heinrich
1919 Pagels, Wilhelm
1920 Brinkmann, Karl
1921 Wessel, Richard
1924 Barlage, Heinrich
1925 Barlage, Heinrich
1926 Knolle, Gustav
1927 Johannpeter, Heinz
1928 Bobrink, Heinrich
1929 Elvers, Bernhard
1930 Kennert, Kurt
1931 Barlage, Heinz
1932 Rogge, Günter
1933 Bursee, Karl-Heinz
1934 Huntemann, Heinz
1935 Voigt, Herbert
1936 Fleischer, Hans
1937 Rohdenburg, Günter
1938 Schröder, Theodor
1948 Meyer, Herbert
1949 Wöbse, Wilhelm
1950 Sagemann, Helmut
1951 Pleus, Heinz
1952 Stratmeyer, Werner
1953 Ohlendorf, Otto
1954 Filodda, Wolfgang
1955 Gröper, Helmut
1956 Hellbusch, Hans-Peter
1957 Ahrens, Karl-Heinz
1958 Schumacher, Werner
1959 Hellbusch, Klaus
1960 Wessel, Albert
1961 Halm, Peter
1962 Sander, Heinrich
1963 Grote, Claus
1964 Horstmann, Werner
1965 Wulferding, Wolfgang
1966 Schnakenberg, Hermann
1967 Niehaus, Oswald
1968 Windhorst, Herbert
1969 Stadermann, Bernd
1970 Schumacher, Uwe
1971 Ranke, Rolf
1972 Scharringhausen, Rainer
1973 Scholz, Jürgen
1974 Schröder, Andreas
1975 Strachowitz, Michael
1976 Eiskamp, Henning
1977 Göbbert, Alf
1978 Büchau, Dirk Joachim
1979 Panning, Peter
1980 Rohlfs, Michael
1981 Wessel, Arndt
1982 Huschenbeth, Olaf
1983 Meyer, Michael
1984 Sudmann, Henning
1985 Corßen, Holger
1986 Pussack, Andreas
1987 Würdemann, Silke
1988 Coors, Nicole
1989 Wessel, Ilona
1990 Pleus, Tatjana
1991 Marreau, Frank
1992 Hellbusch, Ilka
1993 Hellbusch, Christina
1994 Akkermann, Klaas
1995 Michl, Tanja
1996 Siemers, Malte
1997 Siemers, Arne
1998 Schnakenberg, Ina
1999 Bode, Jan
2000 Bokelmann, Femke
2001 Büschelmann, Stefan
2002 Wallner, Vanessa
2003 Müller, Carina
2004 Neumann, Anna-Christina
2005 Sendmeyer, Benedict
2006 Sander, Hendrik
2007 Ahlers, Volker
2008 Ranke, Lena
2009 Eiskamp, Christoph
2010 Hannekum, Rike
2011 Klattenhoff, Fynn
2012 Volkmer, Ole
2013 Wessel, Adrian
2014 Rohlfs, Laura
2015 Decker, Kim
2016 Hellbusch, Neele
2017 Bahrs, Rieke
2018 Rohlfs, Marten
2019 Holz, Johanna
2022 Wachholder, Anouk
2023 Bokelmann, Hanna
2024 Hofmann, Tiana 
2025 Lux, Mayra
"""

sql_inserts = []

# Adult Kings -> `#__schiebenscheeten_participants`
for line in schuetzen_text.strip().split('\n'):
    match = re.match(r'^(\d{4})\s+(.+?),\s+(.+)$', line.strip())
    if match:
        year = match.group(1)
        lastname = match.group(2).strip().replace("'", "\\'")
        firstname = match.group(3).strip().replace("'", "\\'")
        sql_inserts.append(f"INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('{lastname}', '{firstname}', 1, {year}, 'B');")
    else:
        # Fallback if no comma
        match2 = re.match(r'^(\d{4})\s+(.+)$', line.strip())
        if match2:
            year = match2.group(1)
            fullname = match2.group(2).strip().replace("'", "\\'")
            sql_inserts.append(f"INSERT IGNORE INTO `#__schiebenscheeten_participants` (`lastname`, `firstname`, `is_former_king`, `king_year`, `status_code`) VALUES ('{fullname}', '', 1, {year}, 'B');")

# Child Kings -> `#__schiebenscheeten_child_kings`
sql_inserts.append("INSERT IGNORE INTO `#__schiebenscheeten_child_kings` (`king_year`, `name`) VALUES")
child_values = []
for line in kinder_text.strip().split('\n'):
    match = re.match(r'^(\d{4})\s+(.+)$', line.strip())
    if match:
        year = match.group(1)
        name = match.group(2).strip().replace("'", "\\'")
        if ',' in name:
            parts = name.split(',', 1)
            name = f"{parts[1].strip()} {parts[0].strip()}"
        child_values.append(f"({year}, '{name}')")

if child_values:
    sql_inserts.append(",\n".join(child_values) + ";")

out_path = r'C:\Users\user\Documents\Einschreiben Schiebenscheeten\erweiterungen\com_schiebenscheeten\admin\sql\updates\mysql\0.7.4.sql'
with open(out_path, 'a', encoding='utf-8') as f:
    f.write("\n\n-- AUTO-GENERATED PDF IMPORTS --\n")
    f.write("\n".join(sql_inserts))
    f.write("\n")

print("SQL Appended.")
