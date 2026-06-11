ALTER TABLE `#__schiebenscheeten_events` ADD COLUMN `ensign_participant_id` int unsigned DEFAULT NULL AFTER `archive_public`;
ALTER TABLE `#__schiebenscheeten_events` ADD COLUMN `tambour_participant_id` int unsigned DEFAULT NULL AFTER `ensign_participant_id`;
ALTER TABLE `#__schiebenscheeten_events` ADD COLUMN `magistrat_direktor_id` int unsigned DEFAULT NULL AFTER `tambour_participant_id`;
ALTER TABLE `#__schiebenscheeten_events` ADD COLUMN `magistrat_buergermeister_id` int unsigned DEFAULT NULL AFTER `magistrat_direktor_id`;
ALTER TABLE `#__schiebenscheeten_events` ADD COLUMN `magistrat_stelv_buergermeister_id` int unsigned DEFAULT NULL AFTER `magistrat_buergermeister_id`;
ALTER TABLE `#__schiebenscheeten_events` ADD COLUMN `magistrat_magistrat_id` int unsigned DEFAULT NULL AFTER `magistrat_stelv_buergermeister_id`;

ALTER TABLE `#__schiebenscheeten_participants` ADD COLUMN `officer_order` tinyint unsigned DEFAULT NULL AFTER `status_code`;
ALTER TABLE `#__schiebenscheeten_participants` ADD COLUMN `officer_rank_title` varchar(50) DEFAULT NULL AFTER `officer_order`;
ALTER TABLE `#__schiebenscheeten_participants` ADD COLUMN `is_former_officer` tinyint NOT NULL DEFAULT 0 AFTER `officer_rank_title`;
