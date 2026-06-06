-- Update 0.7.17: Sync rott_id for kings from participants

UPDATE `#__schiebenscheeten_kings` k
JOIN `#__schiebenscheeten_participants` p 
  ON k.lastname = p.lastname AND k.firstname = p.firstname
SET k.rott_id = p.current_rott_id
WHERE p.current_rott_id IS NOT NULL AND k.rott_id IS NULL;
