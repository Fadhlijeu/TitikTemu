-- Rebuild Migration: Drop Campus Map tables & Enable Peer-to-Peer Student Handover Verification
DROP TABLE IF EXISTS `campus_rooms`;
DROP TABLE IF EXISTS `campus_floors`;
DROP TABLE IF EXISTS `campus_buildings`;

ALTER TABLE `claims`
  ADD COLUMN `interaction_type` ENUM('claim', 'found_offer') NOT NULL DEFAULT 'claim' AFTER `claimant_id`,
  MODIFY COLUMN `status` ENUM('pending', 'handover_pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  ADD COLUMN `reporter_confirmed_at` DATETIME DEFAULT NULL AFTER `status`,
  ADD COLUMN `claimant_confirmed_at` DATETIME DEFAULT NULL AFTER `reporter_confirmed_at`;
