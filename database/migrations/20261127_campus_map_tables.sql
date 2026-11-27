-- ============================================================================
-- TitikTemu Additive Migration: Campus 3D & Interactive Indoor Map System
-- Target: Universitas Gunadarma Kampus K Karawaci (Gedung 1 & Gedung 2)
-- ============================================================================

CREATE TABLE IF NOT EXISTS `campus_buildings` (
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

CREATE TABLE IF NOT EXISTS `campus_floors` (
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

CREATE TABLE IF NOT EXISTS `campus_rooms` (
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
