ALTER TABLE `#__schiebenscheeten_participants` ADD COLUMN IF NOT EXISTS `portrait_url` varchar(255) DEFAULT NULL AFTER `firstname`;
ALTER TABLE `#__schiebenscheeten_event_officers` ADD COLUMN IF NOT EXISTS `portrait_url` varchar(255) DEFAULT NULL AFTER `rott_id`;
ALTER TABLE `#__schiebenscheeten_historic_officers` ADD COLUMN IF NOT EXISTS `portrait_url` varchar(255) DEFAULT NULL AFTER `rott_id`;