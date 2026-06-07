UPDATE #__schiebenscheeten_participants p
JOIN #__schiebenscheeten_kings k ON p.firstname = k.firstname AND p.lastname = k.lastname
SET p.is_former_king = 1, p.king_year = k.king_year;
