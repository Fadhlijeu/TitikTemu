-- ============================================================================
-- TitikTemu Database Schema
-- Campus Lost & Found Management System
-- Normalized to 3NF (Third Normal Form)
-- Engine: InnoDB, Charset: utf8mb4_unicode_ci
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `campus_rooms`;
DROP TABLE IF EXISTS `campus_floors`;
DROP TABLE IF EXISTS `campus_buildings`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `claim_evidences`;
DROP TABLE IF EXISTS `claims`;
DROP TABLE IF EXISTS `status_histories`;
DROP TABLE IF EXISTS `report_images`;
DROP TABLE IF EXISTS `reports`;
DROP TABLE IF EXISTS `locations`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `search_synonyms`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users Table
CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'admin') NOT NULL DEFAULT 'student',
  `phone` VARCHAR(20) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_users_role` (`role`),
  INDEX `idx_users_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Categories Table
CREATE TABLE `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `icon` VARCHAR(50) DEFAULT 'package',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Locations Table
CREATE TABLE `locations` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL UNIQUE,
  `building` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_locations_building` (`building`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Reports Table
CREATE TABLE `reports` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `location_id` INT UNSIGNED NOT NULL,
  `report_type` ENUM('lost', 'found') NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `brand` VARCHAR(80) DEFAULT NULL,
  `color` VARCHAR(50) DEFAULT NULL,
  `private_details` TEXT DEFAULT NULL,
  `event_date` DATE NOT NULL,
  `event_time` TIME DEFAULT NULL,
  `status` ENUM('pending_review', 'published', 'claim_pending', 'returned', 'resolved', 'rejected', 'archived') NOT NULL DEFAULT 'published',
  `reference_code` VARCHAR(30) NOT NULL UNIQUE,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_reports_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_reports_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_reports_location` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX `idx_reports_type_status` (`report_type`, `status`),
  INDEX `idx_reports_date` (`event_date`),
  INDEX `idx_reports_ref` (`reference_code`),
  FULLTEXT INDEX `ft_reports_search` (`title`, `description`, `brand`, `color`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Report Images Table (1:N atomic image decomposition for 1NF/2NF)
CREATE TABLE `report_images` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `report_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(50) NOT NULL,
  `size_bytes` INT UNSIGNED NOT NULL,
  `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_report_images_report` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_report_images_report` (`report_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Claims Table
CREATE TABLE `claims` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `report_id` INT UNSIGNED NOT NULL,
  `claimant_id` INT UNSIGNED NOT NULL,
  `related_lost_report_id` INT UNSIGNED DEFAULT NULL,
  `claim_message` TEXT NOT NULL,
  `status` ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  `reviewed_by` INT UNSIGNED DEFAULT NULL,
  `review_note` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` DATETIME DEFAULT NULL,
  CONSTRAINT `fk_claims_report` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_claims_claimant` FOREIGN KEY (`claimant_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_claims_related_lost` FOREIGN KEY (`related_lost_report_id`) REFERENCES `reports` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_claims_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX `idx_claims_report` (`report_id`),
  INDEX `idx_claims_claimant` (`claimant_id`),
  INDEX `idx_claims_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Claim Evidences Table (1:N atomic evidence documents)
CREATE TABLE `claim_evidences` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `claim_id` INT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(50) NOT NULL,
  `size_bytes` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_claim_evidences_claim` FOREIGN KEY (`claim_id`) REFERENCES `claims` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  INDEX `idx_claim_evidences_claim` (`claim_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Status Histories Table (Audit trail / State transitions)
CREATE TABLE `status_histories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `report_id` INT UNSIGNED NOT NULL,
  `actor_id` INT UNSIGNED NOT NULL,
  `old_status` VARCHAR(50) NOT NULL,
  `new_status` VARCHAR(50) NOT NULL,
  `note` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_status_histories_report` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_status_histories_actor` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX `idx_status_histories_report` (`report_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Search Synonyms Table (Conventional keyword matching dictionary)
CREATE TABLE `search_synonyms` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `canonical_term` VARCHAR(80) NOT NULL,
  `alias_term` VARCHAR(80) NOT NULL,
  INDEX `idx_synonyms_canonical` (`canonical_term`),
  INDEX `idx_synonyms_alias` (`alias_term`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Notifications Table
CREATE TABLE `notifications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `message` VARCHAR(255) NOT NULL,
  `link_url` VARCHAR(255) DEFAULT NULL,
  `related_report_id` INT UNSIGNED DEFAULT NULL,
  `related_claim_id` INT UNSIGNED DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notifications_report` FOREIGN KEY (`related_report_id`) REFERENCES `reports` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_notifications_claim` FOREIGN KEY (`related_claim_id`) REFERENCES `claims` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  INDEX `idx_notifications_user_read` (`user_id`, `is_read`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Campus Map Buildings Table
CREATE TABLE `campus_buildings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(16) NOT NULL UNIQUE,
  `name` VARCHAR(120) NOT NULL,
  `campus_name` VARCHAR(120) NOT NULL DEFAULT 'Universitas Gunadarma Kampus K (Karawaci)',
  `address` VARCHAR(255) NOT NULL,
  `floors_count` TINYINT UNSIGNED NOT NULL,
  `pos_x` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  `pos_z` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  `width_m` DECIMAL(6,2) NOT NULL DEFAULT 28.00,
  `depth_m` DECIMAL(6,2) NOT NULL DEFAULT 34.00,
  `floor_height_m` DECIMAL(5,2) NOT NULL DEFAULT 3.70,
  `verification_status` ENUM('confirmed', 'verified_exterior', 'reconstructed_from_sketch', 'unverified_placeholder') NOT NULL DEFAULT 'confirmed',
  `summary` TEXT DEFAULT NULL,
  `source_notes` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Campus Map Floors Table
CREATE TABLE `campus_floors` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `building_id` INT UNSIGNED NOT NULL,
  `floor_number` TINYINT UNSIGNED NOT NULL,
  `label` VARCHAR(60) NOT NULL,
  `source_status` ENUM('confirmed', 'reconstructed_from_sketch', 'unverified_placeholder') NOT NULL DEFAULT 'unverified_placeholder',
  `is_typical_layout` TINYINT(1) NOT NULL DEFAULT 0,
  `source_note` VARCHAR(255) NOT NULL,
  `viewbox_w` SMALLINT UNSIGNED NOT NULL DEFAULT 1000,
  `viewbox_h` SMALLINT UNSIGNED NOT NULL DEFAULT 1240,
  `geometry_json` JSON NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_campus_floors_building` FOREIGN KEY (`building_id`) REFERENCES `campus_buildings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY `uq_building_floor` (`building_id`, `floor_number`),
  INDEX `idx_campus_floors_status` (`source_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Campus Map Rooms Table
CREATE TABLE `campus_rooms` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `building_id` INT UNSIGNED NOT NULL,
  `floor_id` INT UNSIGNED NOT NULL,
  `room_code` VARCHAR(32) NOT NULL,
  `room_name` VARCHAR(120) NOT NULL,
  `category` ENUM('classroom', 'laboratory', 'auditorium', 'stage', 'lobby', 'security', 'toilet', 'elevator', 'staircase', 'corridor', 'library', 'prayer_room', 'office', 'storage', 'utility', 'provisional') NOT NULL,
  `status` ENUM('available', 'verified_lepkop', 'unknown', 'placeholder') NOT NULL DEFAULT 'unknown',
  `description` TEXT DEFAULT NULL,
  `geometry_json` JSON NOT NULL,
  `metadata_json` JSON DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_campus_rooms_building` FOREIGN KEY (`building_id`) REFERENCES `campus_buildings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_campus_rooms_floor` FOREIGN KEY (`floor_id`) REFERENCES `campus_floors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY `uq_building_floor_room_code` (`building_id`, `floor_id`, `room_code`),
  INDEX `idx_campus_rooms_category` (`category`),
  INDEX `idx_campus_rooms_code` (`room_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
