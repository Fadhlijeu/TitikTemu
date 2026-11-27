-- ============================================================================
-- TitikTemu Master Database Script (Schema + Seed)
-- Database: titiktemu_db
-- Importable via phpMyAdmin or MySQL CLI
-- Charset: utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `titiktemu_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `titiktemu_db`;

-- Include Schema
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

-- 5. Report Images Table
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

-- 7. Claim Evidences Table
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

-- 8. Status Histories Table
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

-- 9. Search Synonyms Table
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

-- ============================================================================
-- Seed Demo Data
-- ============================================================================

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`) VALUES
(1, 'Administrator TitikTemu', 'admin@titiktemu.test', '$2y$10$KCCDYaV/czJhreYiFR6ZJ.SF0rxPF889Efx1WZ2A92QamBCyttTUK', 'admin', '081200000001', 1, '2026-09-01 08:00:00'),
(2, 'Muhammad Fadhlur', 'student@titiktemu.test', '$2y$10$OWLn4sEtQEMNbN3TLyvrh.yZzftpNxKnUdzFGLC3bBI/lYrR3QlkG', 'student', '081234567890', 1, '2026-09-10 09:30:00'),
(3, 'Budi Santoso', 'budi@titiktemu.test', '$2y$10$/8Mzah/dvc3SwP9KQ5RB2uLr3eiTO1booyDSr2elKoeihtRO4icia', 'student', '081298765432', 1, '2026-09-12 11:15:00'),
(4, 'Siti Nurhaliza', 'siti@titiktemu.test', '$2y$10$q9ZkCDnYm/fqP7gkO7J3C.sNqPDx0NjHwAp02YtyO7isX3TVm9kDC', 'student', '081345678901', 1, '2026-09-15 14:00:00');

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `created_at`) VALUES
(1, 'Elektronik & Gadget', 'elektronik-gadget', 'Smartphone, laptop, charger, powerbank, headset, dsb.', 'smartphone', '2026-09-01 08:00:00'),
(2, 'Dompet & Tas', 'dompet-tas', 'Dompet uang, tas ransel, totebag, pouch, clutch, dsb.', 'wallet', '2026-09-01 08:00:00'),
(3, 'Dokumen & Kartu Identitas', 'dokumen-kartu-identitas', 'KTM, KTP, SIM, STNK, buku tabungan, sertifikat penting.', 'file-badge', '2026-09-01 08:00:00'),
(4, 'Kunci & Kendaraan', 'kunci-kendaraan', 'Kunci motor, kunci mobil, kunci kos/loker, remote alarm.', 'key', '2026-09-01 08:00:00'),
(5, 'Buku & Perlengkapan Belajar', 'buku-perlengkapan-belajar', 'Buku teks kuliah, binder catatan, tempat pensil, kalkulator scientific.', 'book-open', '2026-09-01 08:00:00'),
(6, 'Pakaian & Aksesori Pribadi', 'pakaian-aksesori-pribadi', 'Jaket almamater, hoodie, jam tangan, kacamata, botol minum tumbler.', 'watch', '2026-09-01 08:00:00');

INSERT INTO `locations` (`id`, `name`, `building`, `description`, `created_at`) VALUES
(1, 'Perpustakaan Pusat Lantai 2', 'Gedung Perpustakaan', 'Area meja belajar tenang dan rak buku sains', '2026-09-01 08:00:00'),
(2, 'Gedung Kuliah Bersama (GKB) Ruang 304', 'GKB Utama', 'Ruang perkuliahan teori lantai 3 sayap barat', '2026-09-01 08:00:00'),
(3, 'Kantin Utama Kampus (Food Court)', 'Gedung Pusat Kegiatan Mahasiswa', 'Area meja makan komunal sisi timur', '2026-09-01 08:00:00'),
(4, 'Laboratorium Komputer Sains (Lab 2)', 'Gedung Fakultas Ilmu Komputer', 'Laboratorium praktikum software engineering', '2026-09-01 08:00:00'),
(5, 'Masjid Kampus (Area Selasar Utama)', 'Pusat Kebudayaan & Ibadah', 'Tempat wudhu dan penitipan sepatu/sandal', '2026-09-01 08:00:00'),
(6, 'Gelanggang Olahraga & Lapangan Basket', 'Kompleks Olahraga Mahasiswa', 'Tribun penonton dan bangku sisi lapangan', '2026-09-01 08:00:00');

INSERT INTO `search_synonyms` (`canonical_term`, `alias_term`) VALUES
('dompet', 'wallet'),
('dompet', 'purse'),
('tas', 'bag'),
('tas', 'backpack'),
('tas', 'ransel'),
('tas', 'totebag'),
('handphone', 'hp'),
('handphone', 'smartphone'),
('handphone', 'ponsel'),
('laptop', 'notebook'),
('laptop', 'macbook'),
('kunci', 'key'),
('kunci', 'stnk'),
('kartu', 'ktm'),
('kartu', 'ktp'),
('kartu', 'atm'),
('jaket', 'hoodie'),
('botol', 'tumbler'),
('kacamata', 'glasses'),
('jam', 'smartwatch');

INSERT INTO `reports` (`id`, `user_id`, `category_id`, `location_id`, `report_type`, `title`, `description`, `brand`, `color`, `private_details`, `event_date`, `event_time`, `status`, `reference_code`, `created_at`) VALUES
(1, 3, 1, 3, 'found', 'iPhone 13 Pro Biru Sierra 128GB', 'Ditemukan di atas meja kantin dekat stan jus buah setelah jam makan siang. Layar dalam keadaan terkunci dengan wallpaper pemandangan gunung.', 'Apple', 'Sierra Blue', 'Terdapat stiker astronot di case bagian dalam belakang dan passcode 6 digit', '2026-11-18', '13:15:00', 'published', 'TT-202611-0001', '2026-11-18 13:30:00'),
(2, 2, 2, 1, 'lost', 'Dompet Kulit Pria Lipat Dua Eiger Hitam', 'Hilang saat belajar di ruang baca lantai 2 perpustakaan. Berisi kartu identitas mahasiswa dan uang tunai secukupnya.', 'Eiger', 'Hitam', 'Ada robekan kecil di jahitan kartu bagian dalam sebelah kiri', '2026-11-17', '15:45:00', 'published', 'TT-202611-0002', '2026-11-17 16:30:00'),
(3, 4, 1, 4, 'found', 'Laptop ASUS VivoBook 14 Silver', 'Tertinggal di meja baris ketiga Lab Komputer 2 setelah kelas Pemrograman Berbasis Web selesai.', 'ASUS', 'Silver', 'Di bagian pojok kanan bawah keyboard ada bekas goresan kecil dan serial number berawalan M9N0', '2026-11-19', '11:30:00', 'claim_pending', 'TT-202611-0003', '2026-11-19 12:00:00'),
(4, 2, 4, 6, 'found', 'Kunci Motor Honda Smartkey dengan Gantungan Kulit Cokelat', 'Ditemukan terjatuh di pinggir lapangan basket saat pertandingan sore hari.', 'Honda', 'Hitam & Cokelat', 'Gantungan kunci memiliki inisial nama B.S. terukir di kuningan', '2026-11-15', '17:00:00', 'returned', 'TT-202611-0004', '2026-11-15 17:45:00'),
(5, 3, 3, 2, 'found', 'Kartu Tanda Mahasiswa (KTM) a.n. Muhammad Fadhlur', 'Ditemukan di laci meja ruang kuliah GKB 304 setelah perkuliahan berakhir.', 'Universitas', 'Putih Biru', 'NIM 2210511000 dan masa berlaku sampai 2027', '2026-11-16', '10:00:00', 'resolved', 'TT-202611-0005', '2026-11-16 10:30:00'),
(6, 4, 2, 5, 'lost', 'Tas Ransel Jansport Right Pack Navy Blue', 'Tertinggal di selasar depan masjid kampus setelah sholat ashar berjamaah.', 'Jansport', 'Navy Blue', 'Saku depan berisi binder ungu dan pouch kosmetik kecil', '2026-11-19', '16:00:00', 'published', 'TT-202611-0006', '2026-11-19 16:40:00'),
(7, 3, 6, 1, 'found', 'Tumbler Hydro Flask 32oz Putih Polos', 'Ditemukan di dekat stopkontak dinding area pojok perpustakaan lantai 2.', 'Hydro Flask', 'Putih', 'Tutup botol model sedotan fleksibel dengan sedikit penyok di dasar botol', '2026-11-20', '09:30:00', 'published', 'TT-202611-0007', '2026-11-20 10:15:00'),
(8, 2, 1, 2, 'lost', 'Headphone Wireless Sony WH-1000XM4 Hitam', 'Tertinggal di sandaran kursi baris belakang ruang GKB 304.', 'Sony', 'Hitam', 'Ear cushion kiri sedikit mengelupas dan pouch bawaan ada gantungan klip carabiner hitam', '2026-11-20', '14:00:00', 'pending_review', 'TT-202611-0008', '2026-11-20 14:45:00'),
(9, 4, 6, 3, 'lost', 'Jaket Hoodie Polos Uniqlo Warna Abu-Abu Terang Size L', 'Diletakkan di punggung kursi kantin lantai 1 saat memesan makanan dan terlupa.', 'Uniqlo', 'Abu-Abu', 'Label leher sudah digunting rapi dan ada pin metal kecil di kantong kiri', '2026-11-18', '12:30:00', 'published', 'TT-202611-0009', '2026-11-18 13:00:00'),
(10, 3, 6, 6, 'found', 'Smartwatch Samsung Galaxy Watch 4 Hitam 44mm', 'Ditemukan di loker penyimpanan barang area gelanggang olahraga.', 'Samsung', 'Hitam', 'Strap silikon hitam original dengan pelindung layar kaca tempered', '2026-11-19', '18:00:00', 'published', 'TT-202611-0010', '2026-11-19 18:30:00');

INSERT INTO `report_images` (`id`, `report_id`, `image_path`, `original_name`, `mime_type`, `size_bytes`, `sort_order`, `created_at`) VALUES
(1, 1, 'assets/images/cutouts/iphone.png', 'iphone_13_pro.png', 'image/png', 184200, 1, '2026-11-18 13:30:00'),
(2, 2, 'assets/images/cutouts/wallet.png', 'dompet_kulit.png', 'image/png', 162400, 1, '2026-11-17 16:30:00'),
(3, 3, 'assets/images/cutouts/laptop.png', 'laptop_kampus.png', 'image/png', 196800, 1, '2026-11-19 12:00:00'),
(4, 4, 'assets/images/cutouts/smartkeys.png', 'kunci_smartkey.png', 'image/png', 149800, 1, '2026-11-15 17:45:00'),
(5, 5, 'assets/images/cutouts/ktm_lanyard.png', 'ktm_holder.png', 'image/png', 112000, 1, '2026-11-16 10:30:00'),
(6, 6, 'assets/images/cutouts/backpack.png', 'ransel_navy.png', 'image/png', 174500, 1, '2026-11-19 16:40:00'),
(7, 7, 'assets/images/cutouts/tumbler.png', 'hydro_flask.png', 'image/png', 128900, 1, '2026-11-20 10:15:00'),
(8, 8, 'assets/images/cutouts/headphones.png', 'sony_headphones.png', 'image/png', 183700, 1, '2026-11-20 14:45:00'),
(9, 9, 'assets/images/cutouts/hoodie.png', 'sweater_abu.png', 'image/png', 191900, 1, '2026-11-18 13:00:00'),
(10, 10, 'assets/images/cutouts/smartwatch.png', 'galaxy_watch.png', 'image/png', 110400, 1, '2026-11-19 18:30:00');

INSERT INTO `claims` (`id`, `report_id`, `claimant_id`, `related_lost_report_id`, `claim_message`, `status`, `reviewed_by`, `review_note`, `created_at`, `reviewed_at`) VALUES
(1, 4, 3, NULL, 'Kunci tersebut milik saya yang terjatuh saat main basket. Gantungan kulit memiliki inisial B.S. singkatan dari Budi Santoso.', 'approved', 1, 'Identitas inisial dan remote fisik cocok dengan STNK yang ditunjukkan oleh Budi Santoso.', '2026-11-15 18:30:00', '2026-11-16 09:00:00'),
(2, 5, 2, NULL, 'Ini KTM saya yang tertinggal setelah kuliah Rekayasa Perangkat Lunak. Nama dan foto sangat jelas cocok dengan identitas akun saya.', 'approved', 1, 'Verifikasi data mahasiswa valid dan cocok dengan profil akun Muhammad Fadhlur.', '2026-11-16 11:00:00', '2026-11-16 11:30:00'),
(3, 3, 2, NULL, 'Laptop ASUS tersebut milik saya yang tertinggal saat praktikum. Saya bisa sebutkan password login dan aplikasi yang terpasang di dalamnya.', 'pending', NULL, NULL, '2026-11-19 14:00:00', NULL);

INSERT INTO `claim_evidences` (`id`, `claim_id`, `file_path`, `original_name`, `mime_type`, `size_bytes`, `created_at`) VALUES
(1, 1, 'assets/images/demo_evidence.svg', 'stnk_motor_vario.svg', 'image/svg+xml', 9500, '2026-11-15 18:35:00'),
(2, 2, 'assets/images/demo_evidence.svg', 'ktp_identitas.svg', 'image/svg+xml', 8700, '2026-11-16 11:05:00'),
(3, 3, 'assets/images/demo_evidence.svg', 'kartu_garansi_asus.svg', 'image/svg+xml', 12400, '2026-11-19 14:05:00');

INSERT INTO `status_histories` (`id`, `report_id`, `actor_id`, `old_status`, `new_status`, `note`, `created_at`) VALUES
(1, 1, 3, 'draft', 'published', 'Laporan barang temuan langsung dipublikasikan oleh sistem', '2026-11-18 13:30:00'),
(2, 2, 2, 'draft', 'published', 'Laporan barang hilang dipublikasikan', '2026-11-17 16:30:00'),
(3, 3, 4, 'draft', 'published', 'Laporan barang temuan dipublikasikan', '2026-11-19 12:00:00'),
(4, 3, 2, 'published', 'claim_pending', 'Klaim diajukan oleh Muhammad Fadhlur', '2026-11-19 14:00:00'),
(5, 4, 2, 'draft', 'published', 'Laporan barang temuan dipublikasikan', '2026-11-15 17:45:00'),
(6, 4, 3, 'published', 'claim_pending', 'Klaim diajukan oleh Budi Santoso', '2026-11-15 18:30:00'),
(7, 4, 1, 'claim_pending', 'returned', 'Klaim disetujui oleh admin, barang telah diserahkan kembali kepada pemilik', '2026-11-16 09:00:00'),
(8, 5, 3, 'draft', 'published', 'Laporan barang temuan dipublikasikan', '2026-11-16 10:30:00'),
(9, 5, 2, 'published', 'claim_pending', 'Klaim diajukan oleh Muhammad Fadhlur', '2026-11-16 11:00:00'),
(10, 5, 1, 'claim_pending', 'resolved', 'Klaim disetujui oleh admin, KTM telah diambil di pos keamanan', '2026-11-16 11:30:00'),
(11, 8, 2, 'draft', 'pending_review', 'Laporan memerlukan moderasi admin karena informasi terbatas', '2026-11-20 14:45:00');

-- 10. Campus Map Data (Gunadarma Kampus K Karawaci: Gedung 1 & Gedung 2)
INSERT INTO `campus_buildings` (`id`, `code`, `name`, `campus_name`, `address`, `floors_count`, `pos_x`, `pos_z`, `width_m`, `depth_m`, `floor_height_m`, `verification_status`, `summary`, `source_notes`) VALUES
(1, 'K2', 'Gedung 2 Kampus K', 'Universitas Gunadarma Kampus K (Karawaci)', 'Jl. Kelapa Dua Raya No. 93, Kelapa Dua, Kabupaten Tangerang, Banten', 12, 0.00, 0.00, 32.00, 38.00, 3.70, 'confirmed', 'Gedung 2 Universitas Gunadarma Kampus K (12 Lantai).', 'Gedung 2 Kampus K (Jl. Kelapa Dua Raya No. 93).');

INSERT INTO `campus_floors` (`id`, `building_id`, `floor_number`, `label`, `source_status`, `is_typical_layout`, `source_note`, `viewbox_w`, `viewbox_h`, `geometry_json`) VALUES
(1, 1, 1, 'Lantai 1', 'confirmed', 0, 'Lantai 1 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":359,"orient":"v","side":"east","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":145},{"x":255,"y":385,"w":100,"h":150}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":695,"y1":240,"x2":695,"y2":280,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":385,"kind":"interior"},{"x1":695,"y1":385,"x2":940,"y2":385,"kind":"interior"},{"x1":355,"y1":385,"x2":465,"y2":385,"kind":"interior"},{"x1":520,"y1":385,"x2":590,"y2":385,"kind":"interior"},{"x1":650,"y1":385,"x2":695,"y2":385,"kind":"interior"},{"x1":355,"y1":385,"x2":355,"y2":535,"kind":"interior"},{"x1":565,"y1":385,"x2":565,"y2":535,"kind":"interior"},{"x1":355,"y1":535,"x2":565,"y2":535,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":695,"y":280,"r":52,"dir":"se"},{"x":465,"y":385,"r":50,"dir":"ne"},{"x":590,"y":385,"r":54,"dir":"ne"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[{"x1":480,"y1":1180,"x2":680,"y2":1180,"label":"PINTU MASUK UTAMA"}]}'),
(2, 1, 2, 'Lantai 2', 'confirmed', 0, 'Lantai 2 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":359,"orient":"v","side":"east","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":145},{"x":265,"y":535,"w":430,"h":645}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":695,"y1":240,"x2":695,"y2":280,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":385,"kind":"interior"},{"x1":695,"y1":385,"x2":940,"y2":385,"kind":"interior"},{"x1":255,"y1":385,"x2":410,"y2":385,"kind":"interior"},{"x1":470,"y1":385,"x2":565,"y2":385,"kind":"interior"},{"x1":255,"y1":385,"x2":255,"y2":535,"kind":"interior"},{"x1":565,"y1":385,"x2":565,"y2":535,"kind":"interior"},{"x1":255,"y1":535,"x2":565,"y2":535,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":695,"y":280,"r":52,"dir":"se"},{"x":410,"y":385,"r":54,"dir":"ne"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(3, 1, 3, 'Lantai 3', 'confirmed', 0, 'Lantai 3 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":254,"orient":"v","side":"east","label":""},{"x1":940,"y1":406,"x2":940,"y2":620,"orient":"v","side":"east","label":""},{"x1":940,"y1":672,"x2":940,"y2":887,"orient":"v","side":"east","label":""},{"x1":940,"y1":939,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"skybridge":{"x":940,"y":282,"w":52,"h":96,"side":"east","label":"JEMBATAN LT. 3"},"corridors":[{"x":60,"y":240,"w":635,"h":145},{"x":255,"y":385,"w":310,"h":150},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":135,"kind":"interior"},{"x1":695,"y1":195,"x2":695,"y2":280,"kind":"interior"},{"x1":695,"y1":280,"x2":940,"y2":280,"kind":"interior"},{"x1":695,"y1":380,"x2":940,"y2":380,"kind":"interior"},{"x1":695,"y1":646,"x2":940,"y2":646,"kind":"interior"},{"x1":695,"y1":913,"x2":940,"y2":913,"kind":"interior"},{"x1":695,"y1":380,"x2":695,"y2":455,"kind":"interior"},{"x1":695,"y1":515,"x2":695,"y2":725,"kind":"interior"},{"x1":695,"y1":785,"x2":695,"y2":995,"kind":"interior"},{"x1":695,"y1":1055,"x2":695,"y2":1180,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":585,"kind":"interior"},{"x1":565,"y1":640,"x2":565,"y2":745,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":905,"kind":"interior"},{"x1":565,"y1":960,"x2":565,"y2":1065,"kind":"interior"},{"x1":565,"y1":1120,"x2":565,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":695,"y":135,"r":52,"dir":"se"},{"x":565,"y":585,"r":50,"dir":"sw"},{"x":565,"y":745,"r":50,"dir":"sw"},{"x":565,"y":905,"r":50,"dir":"sw"},{"x":565,"y":1065,"r":50,"dir":"sw"},{"x":695,"y":455,"r":52,"dir":"se"},{"x":695,"y":725,"r":52,"dir":"se"},{"x":695,"y":995,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(4, 1, 4, 'Lantai 4', 'confirmed', 1, 'Lantai 4 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":314,"orient":"v","side":"east","label":""},{"x1":940,"y1":366,"x2":940,"y2":594,"orient":"v","side":"east","label":""},{"x1":940,"y1":646,"x2":940,"y2":874,"orient":"v","side":"east","label":""},{"x1":940,"y1":926,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":110,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":365,"y1":365,"x2":565,"y2":365,"kind":"interior"},{"x1":365,"y1":365,"x2":365,"y2":535,"kind":"interior"},{"x1":565,"y1":365,"x2":565,"y2":420,"kind":"interior"},{"x1":565,"y1":475,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":245,"kind":"interior"},{"x1":695,"y1":299,"x2":695,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":450,"kind":"interior"},{"x1":695,"y1":504,"x2":695,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":940,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":695,"y2":730,"kind":"interior"},{"x1":695,"y1":784,"x2":695,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":940,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":695,"y2":1010,"kind":"interior"},{"x1":695,"y1":1064,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":420,"r":50,"dir":"sw"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":245,"r":52,"dir":"se"},{"x":695,"y":450,"r":52,"dir":"se"},{"x":695,"y":730,"r":52,"dir":"se"},{"x":695,"y":1010,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(5, 1, 5, 'Lantai 5', 'confirmed', 1, 'Lantai 5 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":314,"orient":"v","side":"east","label":""},{"x1":940,"y1":366,"x2":940,"y2":594,"orient":"v","side":"east","label":""},{"x1":940,"y1":646,"x2":940,"y2":874,"orient":"v","side":"east","label":""},{"x1":940,"y1":926,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":110,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":365,"y1":365,"x2":565,"y2":365,"kind":"interior"},{"x1":365,"y1":365,"x2":365,"y2":535,"kind":"interior"},{"x1":565,"y1":365,"x2":565,"y2":420,"kind":"interior"},{"x1":565,"y1":475,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":245,"kind":"interior"},{"x1":695,"y1":299,"x2":695,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":450,"kind":"interior"},{"x1":695,"y1":504,"x2":695,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":940,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":695,"y2":730,"kind":"interior"},{"x1":695,"y1":784,"x2":695,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":940,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":695,"y2":1010,"kind":"interior"},{"x1":695,"y1":1064,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":420,"r":50,"dir":"sw"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":245,"r":52,"dir":"se"},{"x":695,"y":450,"r":52,"dir":"se"},{"x":695,"y":730,"r":52,"dir":"se"},{"x":695,"y":1010,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(6, 1, 6, 'Lantai 6', 'confirmed', 0, 'Lantai 6 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":254,"orient":"v","side":"east","label":""},{"x1":940,"y1":406,"x2":940,"y2":620,"orient":"v","side":"east","label":""},{"x1":940,"y1":672,"x2":940,"y2":887,"orient":"v","side":"east","label":""},{"x1":940,"y1":939,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":310,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":135,"kind":"interior"},{"x1":695,"y1":195,"x2":695,"y2":280,"kind":"interior"},{"x1":695,"y1":280,"x2":940,"y2":280,"kind":"interior"},{"x1":695,"y1":380,"x2":940,"y2":380,"kind":"interior"},{"x1":695,"y1":646,"x2":940,"y2":646,"kind":"interior"},{"x1":695,"y1":913,"x2":940,"y2":913,"kind":"interior"},{"x1":695,"y1":380,"x2":695,"y2":455,"kind":"interior"},{"x1":695,"y1":515,"x2":695,"y2":725,"kind":"interior"},{"x1":695,"y1":785,"x2":695,"y2":995,"kind":"interior"},{"x1":695,"y1":1055,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":135,"r":52,"dir":"se"},{"x":695,"y":455,"r":52,"dir":"se"},{"x":695,"y":725,"r":52,"dir":"se"},{"x":695,"y":995,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[],"skybridge":{"x":940,"y":282,"w":52,"h":96,"side":"east","label":"JEMBATAN LT. 6"}}'),
(7, 1, 7, 'Lantai 7', 'confirmed', 1, 'Lantai 7 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":314,"orient":"v","side":"east","label":""},{"x1":940,"y1":366,"x2":940,"y2":594,"orient":"v","side":"east","label":""},{"x1":940,"y1":646,"x2":940,"y2":874,"orient":"v","side":"east","label":""},{"x1":940,"y1":926,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":110,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":365,"y1":365,"x2":565,"y2":365,"kind":"interior"},{"x1":365,"y1":365,"x2":365,"y2":535,"kind":"interior"},{"x1":565,"y1":365,"x2":565,"y2":420,"kind":"interior"},{"x1":565,"y1":475,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":245,"kind":"interior"},{"x1":695,"y1":299,"x2":695,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":450,"kind":"interior"},{"x1":695,"y1":504,"x2":695,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":940,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":695,"y2":730,"kind":"interior"},{"x1":695,"y1":784,"x2":695,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":940,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":695,"y2":1010,"kind":"interior"},{"x1":695,"y1":1064,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":420,"r":50,"dir":"sw"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":245,"r":52,"dir":"se"},{"x":695,"y":450,"r":52,"dir":"se"},{"x":695,"y":730,"r":52,"dir":"se"},{"x":695,"y":1010,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(8, 1, 8, 'Lantai 8', 'confirmed', 1, 'Lantai 8 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":314,"orient":"v","side":"east","label":""},{"x1":940,"y1":366,"x2":940,"y2":594,"orient":"v","side":"east","label":""},{"x1":940,"y1":646,"x2":940,"y2":874,"orient":"v","side":"east","label":""},{"x1":940,"y1":926,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":110,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":365,"y1":365,"x2":565,"y2":365,"kind":"interior"},{"x1":365,"y1":365,"x2":365,"y2":535,"kind":"interior"},{"x1":565,"y1":365,"x2":565,"y2":420,"kind":"interior"},{"x1":565,"y1":475,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":245,"kind":"interior"},{"x1":695,"y1":299,"x2":695,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":450,"kind":"interior"},{"x1":695,"y1":504,"x2":695,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":940,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":695,"y2":730,"kind":"interior"},{"x1":695,"y1":784,"x2":695,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":940,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":695,"y2":1010,"kind":"interior"},{"x1":695,"y1":1064,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":420,"r":50,"dir":"sw"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":245,"r":52,"dir":"se"},{"x":695,"y":450,"r":52,"dir":"se"},{"x":695,"y":730,"r":52,"dir":"se"},{"x":695,"y":1010,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(9, 1, 9, 'Lantai 9', 'confirmed', 1, 'Lantai 9 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":314,"orient":"v","side":"east","label":""},{"x1":940,"y1":366,"x2":940,"y2":594,"orient":"v","side":"east","label":""},{"x1":940,"y1":646,"x2":940,"y2":874,"orient":"v","side":"east","label":""},{"x1":940,"y1":926,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":110,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":365,"y1":365,"x2":565,"y2":365,"kind":"interior"},{"x1":365,"y1":365,"x2":365,"y2":535,"kind":"interior"},{"x1":565,"y1":365,"x2":565,"y2":420,"kind":"interior"},{"x1":565,"y1":475,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":245,"kind":"interior"},{"x1":695,"y1":299,"x2":695,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":450,"kind":"interior"},{"x1":695,"y1":504,"x2":695,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":940,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":695,"y2":730,"kind":"interior"},{"x1":695,"y1":784,"x2":695,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":940,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":695,"y2":1010,"kind":"interior"},{"x1":695,"y1":1064,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":420,"r":50,"dir":"sw"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":245,"r":52,"dir":"se"},{"x":695,"y":450,"r":52,"dir":"se"},{"x":695,"y":730,"r":52,"dir":"se"},{"x":695,"y":1010,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(10, 1, 10, 'Lantai 10', 'confirmed', 1, 'Lantai 10 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":314,"orient":"v","side":"east","label":""},{"x1":940,"y1":366,"x2":940,"y2":594,"orient":"v","side":"east","label":""},{"x1":940,"y1":646,"x2":940,"y2":874,"orient":"v","side":"east","label":""},{"x1":940,"y1":926,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":110,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":365,"y1":365,"x2":565,"y2":365,"kind":"interior"},{"x1":365,"y1":365,"x2":365,"y2":535,"kind":"interior"},{"x1":565,"y1":365,"x2":565,"y2":420,"kind":"interior"},{"x1":565,"y1":475,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":245,"kind":"interior"},{"x1":695,"y1":299,"x2":695,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":450,"kind":"interior"},{"x1":695,"y1":504,"x2":695,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":940,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":695,"y2":730,"kind":"interior"},{"x1":695,"y1":784,"x2":695,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":940,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":695,"y2":1010,"kind":"interior"},{"x1":695,"y1":1064,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":420,"r":50,"dir":"sw"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":245,"r":52,"dir":"se"},{"x":695,"y":450,"r":52,"dir":"se"},{"x":695,"y":730,"r":52,"dir":"se"},{"x":695,"y":1010,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(11, 1, 11, 'Lantai 11', 'confirmed', 1, 'Lantai 11 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":265,"y1":561,"x2":265,"y2":670,"orient":"v","side":"west","label":""},{"x1":265,"y1":722,"x2":265,"y2":831,"orient":"v","side":"west","label":""},{"x1":265,"y1":883,"x2":265,"y2":992,"orient":"v","side":"west","label":""},{"x1":291,"y1":1180,"x2":539,"y2":1180,"orient":"h","side":"south","label":""},{"x1":265,"y1":1044,"x2":265,"y2":1154,"orient":"v","side":"west","label":""},{"x1":721,"y1":60,"x2":914,"y2":60,"orient":"h","side":"north","label":""},{"x1":940,"y1":86,"x2":940,"y2":314,"orient":"v","side":"east","label":""},{"x1":940,"y1":366,"x2":940,"y2":594,"orient":"v","side":"east","label":""},{"x1":940,"y1":646,"x2":940,"y2":874,"orient":"v","side":"east","label":""},{"x1":940,"y1":926,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":721,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":635,"h":125},{"x":255,"y":365,"w":110,"h":170},{"x":565,"y":240,"w":130,"h":940}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":545,"y1":60,"x2":545,"y2":240,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":450,"y2":240,"kind":"interior"},{"x1":505,"y1":240,"x2":595,"y2":240,"kind":"interior"},{"x1":650,"y1":240,"x2":695,"y2":240,"kind":"interior"},{"x1":365,"y1":365,"x2":565,"y2":365,"kind":"interior"},{"x1":365,"y1":365,"x2":365,"y2":535,"kind":"interior"},{"x1":565,"y1":365,"x2":565,"y2":420,"kind":"interior"},{"x1":565,"y1":475,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":535,"x2":565,"y2":535,"kind":"interior"},{"x1":265,"y1":696,"x2":565,"y2":696,"kind":"interior"},{"x1":565,"y1":535,"x2":565,"y2":587,"kind":"interior"},{"x1":565,"y1":639,"x2":565,"y2":696,"kind":"interior"},{"x1":265,"y1":857,"x2":565,"y2":857,"kind":"interior"},{"x1":565,"y1":696,"x2":565,"y2":748,"kind":"interior"},{"x1":565,"y1":800,"x2":565,"y2":857,"kind":"interior"},{"x1":265,"y1":1018,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":857,"x2":565,"y2":909,"kind":"interior"},{"x1":565,"y1":961,"x2":565,"y2":1018,"kind":"interior"},{"x1":565,"y1":1018,"x2":565,"y2":1070,"kind":"interior"},{"x1":565,"y1":1122,"x2":565,"y2":1180,"kind":"interior"},{"x1":695,"y1":60,"x2":695,"y2":245,"kind":"interior"},{"x1":695,"y1":299,"x2":695,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":695,"y1":340,"x2":695,"y2":450,"kind":"interior"},{"x1":695,"y1":504,"x2":695,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":940,"y2":620,"kind":"interior"},{"x1":695,"y1":620,"x2":695,"y2":730,"kind":"interior"},{"x1":695,"y1":784,"x2":695,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":940,"y2":900,"kind":"interior"},{"x1":695,"y1":900,"x2":695,"y2":1010,"kind":"interior"},{"x1":695,"y1":1064,"x2":695,"y2":1180,"kind":"interior"}],"doors":[{"x":450,"y":240,"r":52,"dir":"ne"},{"x":595,"y":240,"r":52,"dir":"ne"},{"x":565,"y":420,"r":50,"dir":"sw"},{"x":565,"y":587,"r":50,"dir":"sw"},{"x":565,"y":748,"r":50,"dir":"sw"},{"x":565,"y":909,"r":50,"dir":"sw"},{"x":565,"y":1070,"r":50,"dir":"sw"},{"x":695,"y":245,"r":52,"dir":"se"},{"x":695,"y":450,"r":52,"dir":"se"},{"x":695,"y":730,"r":52,"dir":"se"},{"x":695,"y":1010,"r":52,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}'),
(12, 1, 12, 'Lantai 12', 'confirmed', 0, 'Lantai 12 — Gedung 2 Kampus K', 1000, 1240, '{"footprint":{"x":60,"y":60,"w":880,"h":1120},"footprintPolygon":"60,60 940,60 940,1180 265,1180 265,535 60,535","outdoorLot":{"x":60,"y":535,"w":205,"h":645,"label":"Tanah Kosong (Area Luar Gedung)"},"windows":[{"x1":80,"y1":535,"x2":240,"y2":535,"orient":"h","side":"south","label":"Kaca Tangga"},{"x1":198,"y1":60,"x2":262,"y2":60,"orient":"h","side":"north","label":"Kaca Utara"},{"x1":940,"y1":366,"x2":940,"y2":894,"orient":"v","side":"east","label":""},{"x1":940,"y1":946,"x2":940,"y2":1154,"orient":"v","side":"east","label":""},{"x1":426,"y1":1180,"x2":914,"y2":1180,"orient":"h","side":"south","label":""}],"liftFacingDoors":true,"corridors":[{"x":60,"y":240,"w":880,"h":100},{"x":265,"y":340,"w":135,"h":840}],"walls":[{"x1":60,"y1":60,"x2":940,"y2":60,"kind":"structural"},{"x1":940,"y1":60,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":1180,"x2":940,"y2":1180,"kind":"structural"},{"x1":265,"y1":535,"x2":265,"y2":1180,"kind":"structural"},{"x1":60,"y1":535,"x2":265,"y2":535,"kind":"structural"},{"x1":60,"y1":60,"x2":60,"y2":535,"kind":"structural"},{"x1":195,"y1":60,"x2":195,"y2":105,"kind":"interior"},{"x1":195,"y1":195,"x2":195,"y2":240,"kind":"interior"},{"x1":60,"y1":240,"x2":195,"y2":240,"kind":"interior"},{"x1":265,"y1":60,"x2":265,"y2":105,"kind":"interior"},{"x1":265,"y1":195,"x2":265,"y2":240,"kind":"interior"},{"x1":265,"y1":240,"x2":395,"y2":240,"kind":"interior"},{"x1":395,"y1":60,"x2":395,"y2":240,"kind":"interior"},{"x1":665,"y1":60,"x2":665,"y2":240,"kind":"interior"},{"x1":395,"y1":240,"x2":585,"y2":240,"kind":"interior"},{"x1":640,"y1":240,"x2":860,"y2":240,"kind":"interior"},{"x1":915,"y1":240,"x2":940,"y2":240,"kind":"interior"},{"x1":400,"y1":340,"x2":455,"y2":340,"kind":"interior"},{"x1":515,"y1":340,"x2":940,"y2":340,"kind":"interior"},{"x1":400,"y1":340,"x2":400,"y2":420,"kind":"interior"},{"x1":400,"y1":480,"x2":400,"y2":1180,"kind":"interior"},{"x1":400,"y1":920,"x2":940,"y2":920,"kind":"interior"}],"doors":[{"x":585,"y":240,"r":52,"dir":"ne"},{"x":860,"y":240,"r":52,"dir":"ne"},{"x":455,"y":340,"r":56,"dir":"nw"},{"x":400,"y":420,"r":56,"dir":"se"}],"stairs":[{"x":60,"y":385,"w":195,"h":150,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Barat"}],"entrances":[]}');

INSERT INTO `campus_rooms` (`id`, `building_id`, `floor_id`, `room_code`, `room_name`, `category`, `status`, `description`, `geometry_json`, `metadata_json`) VALUES
(1, 1, 1, 'K2-1L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(2, 1, 1, 'K2-1L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(3, 1, 1, 'K2-1T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(4, 1, 1, 'K2-1T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(5, 1, 1, '2105', 'Ruangan Lantai 1 (2105)', 'office', 'available', 'Ruangan sudut timur laut menempel langsung pada dinding selatan pembatas lobi dan dinding timur, dengan pintu masuk samping di sebelah lorong toilet.', '{"type":"rect","x":695,"y":60,"w":245,"h":325}', '[]'),
(6, 1, 1, 'K2-1SEC', 'Pos Security', 'security', 'available', 'Pos keamanan Lantai 1 berjarak lega dari area Tangga Barat.', '{"type":"rect","x":355,"y":385,"w":210,"h":150}', '[]'),
(7, 1, 1, 'K2-1ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sisi barat dengan jendela kaca pada dinding selatannya.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(8, 1, 1, 'K2-1LOB', 'Lobi Utama Gedung 2', 'lobby', 'available', 'Lobi utama Lantai 1 berplafon tinggi.', '{"type":"rect","x":265,"y":535,"w":675,"h":645}', '[]'),
(9, 1, 2, 'K2-2L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(10, 1, 2, 'K2-2L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(11, 1, 2, 'K2-2T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(12, 1, 2, 'K2-2T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(13, 1, 2, 'K2-201', 'Ruangan Timur Atas', 'office', 'available', 'Ruangan sudut timur laut Lantai 2 menempel ke dinding timur dan pembatas void.', '{"type":"rect","x":695,"y":60,"w":245,"h":325}', '[]'),
(14, 1, 2, 'K2-202', 'Ruangan Tengah Lantai 2', 'office', 'available', 'Ruangan tengah yang dinding barat & selatannya menyambung langsung ke struktur Tangga Barat.', '{"type":"rect","x":255,"y":385,"w":310,"h":150}', '[]'),
(15, 1, 2, 'K2-2VOID', 'Void Atrium (Pandangan ke Lobi)', 'lobby', 'available', 'Area bukaan void menghadap langsung ke Lobi Utama Lantai 1 di bawah.', '{"type":"rect","x":695,"y":385,"w":245,"h":795}', '{"is_void":true}'),
(16, 1, 2, 'K2-2ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sisi barat dengan dinding kaca di sisi selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(17, 1, 2, 'K2-2HAL', 'Selasar Lantai Dua', 'corridor', 'available', 'Selasar terbuka berbentuk L-terbalik menghadap ke Void Atrium.', '{"type":"rect","x":265,"y":535,"w":430,"h":645}', '[]'),
(18, 1, 3, 'K2-3L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(19, 1, 3, 'K2-3L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(20, 1, 3, 'K2-3T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(21, 1, 3, 'K2-3T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(22, 1, 3, '2305', 'Ruangan (2305)', 'office', 'available', 'Ruangan di sisi barat bersebelahan dengan Sekretariat Dosen (Sekdos).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(23, 1, 3, 'K2-3SEK', 'Sekretariat Dosen (Sekdos)', 'office', 'available', 'Sekretariat Dosen di sisi barat tepat di seberang Perpustakaan.', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(24, 1, 3, 'K2-303', 'Ruangan Barat 3', 'office', 'available', 'Ruangan non-kelas ketiga di sisi barat Lantai 3.', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(25, 1, 3, 'K2-304', 'Ruangan Barat 4', 'office', 'available', 'Ruangan non-kelas keempat di ujung selatan sisi barat Lantai 3.', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(26, 1, 3, 'K2-3MSH', 'Musholla Lantai 3', 'prayer_room', 'available', 'Musholla di sudut timur laut di sebelah utara Jembatan Lantai 3.', '{"type":"rect","x":695,"y":60,"w":245,"h":220}', '[]'),
(27, 1, 3, 'K2-3JMB', 'Jembatan Penghubung Lantai 3', 'corridor', 'available', 'Jembatan penghubung di sisi Timur tepat antara Musholla dan Ruangan Timur.', '{"type":"rect","x":695,"y":280,"w":245,"h":100}', '{"bridge":true}'),
(28, 1, 3, 'K2-305', 'Ruangan Timur', 'office', 'available', 'Ruangan timur di sisi selatan Jembatan Lantai 3.', '{"type":"rect","x":695,"y":380,"w":245,"h":266}', '[]'),
(29, 1, 3, 'K2-3LIB', 'Perpustakaan (Perpus)', 'library', 'available', 'Perpustakaan tepat di seberang Sekdos dan sebelah Ruang Praktikum.', '{"type":"rect","x":695,"y":646,"w":245,"h":267}', '[]'),
(30, 1, 3, 'K2-3PRK', 'Ruang Praktikum', 'laboratory', 'available', 'Ruang Praktikum tepat di samping Perpustakaan.', '{"type":"rect","x":695,"y":913,"w":245,"h":267}', '[]'),
(31, 1, 3, 'K2-3ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sisi barat dengan dinding kaca di sebelah selatannya.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(32, 1, 4, 'K2-4L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(33, 1, 4, 'K2-4L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(34, 1, 4, 'K2-4T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(35, 1, 4, 'K2-4T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(36, 1, 4, 'K2-401', 'Kelas K2-401', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 4 (unit 1 dari 5 kelas barat).', '{"type":"rect","x":365,"y":365,"w":200,"h":170}', '[]'),
(37, 1, 4, 'K2-402', 'Kelas K2-402', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 4 (unit 2 dari 5 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(38, 1, 4, 'K2-403', 'Kelas K2-403', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 4 (unit 3 dari 5 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(39, 1, 4, 'K2-404', 'Kelas K2-404', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 4 (unit 4 dari 5 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(40, 1, 4, 'K2-405', 'Kelas K2-405', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 4 (unit 5 dari 5 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(41, 1, 4, 'K2-406', 'Kelas K2-406', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 4 (unit 1 dari 4 kelas timur).', '{"type":"rect","x":695,"y":60,"w":245,"h":280}', '[]'),
(42, 1, 4, 'K2-407', 'Kelas K2-407', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 4 (unit 2 dari 4 kelas timur).', '{"type":"rect","x":695,"y":340,"w":245,"h":280}', '[]'),
(43, 1, 4, 'K2-408', 'Kelas K2-408', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 4 (unit 3 dari 4 kelas timur).', '{"type":"rect","x":695,"y":620,"w":245,"h":280}', '[]'),
(44, 1, 4, 'K2-409', 'Kelas K2-409', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 4 (unit 4 dari 4 kelas timur).', '{"type":"rect","x":695,"y":900,"w":245,"h":280}', '[]'),
(45, 1, 4, 'K2-4ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 4 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(46, 1, 5, 'K2-5L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(47, 1, 5, 'K2-5L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(48, 1, 5, 'K2-5T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(49, 1, 5, 'K2-5T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(50, 1, 5, 'K2-501', 'Kelas K2-501', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 5 (unit 1 dari 5 kelas barat).', '{"type":"rect","x":365,"y":365,"w":200,"h":170}', '[]'),
(51, 1, 5, 'K2-502', 'Kelas K2-502', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 5 (unit 2 dari 5 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(52, 1, 5, 'K2-503', 'Kelas K2-503', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 5 (unit 3 dari 5 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(53, 1, 5, 'K2-504', 'Kelas K2-504', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 5 (unit 4 dari 5 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(54, 1, 5, 'K2-505', 'Kelas K2-505', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 5 (unit 5 dari 5 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(55, 1, 5, 'K2-506', 'Kelas K2-506', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 5 (unit 1 dari 4 kelas timur).', '{"type":"rect","x":695,"y":60,"w":245,"h":280}', '[]'),
(56, 1, 5, 'K2-507', 'Kelas K2-507', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 5 (unit 2 dari 4 kelas timur).', '{"type":"rect","x":695,"y":340,"w":245,"h":280}', '[]'),
(57, 1, 5, 'K2-508', 'Kelas K2-508', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 5 (unit 3 dari 4 kelas timur).', '{"type":"rect","x":695,"y":620,"w":245,"h":280}', '[]'),
(58, 1, 5, 'K2-509', 'Kelas K2-509', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 5 (unit 4 dari 4 kelas timur).', '{"type":"rect","x":695,"y":900,"w":245,"h":280}', '[]'),
(59, 1, 5, 'K2-5ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 5 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(60, 1, 6, 'K2-6L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(61, 1, 6, 'K2-6L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(62, 1, 6, 'K2-6T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(63, 1, 6, 'K2-6T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(64, 1, 6, 'K2-601', 'Kelas K2-601', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 6 (unit 1 dari 4 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(65, 1, 6, 'K2-602', 'Kelas K2-602', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 6 (unit 2 dari 4 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(66, 1, 6, 'K2-603', 'Kelas K2-603', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 6 (unit 3 dari 4 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(67, 1, 6, 'K2-604', 'Kelas K2-604', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 6 (unit 4 dari 4 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(68, 1, 6, 'K2-605', 'Kelas K2-605', 'classroom', 'available', 'Ruang kelas sisi timur laut di utara Jembatan Lantai 6.', '{"type":"rect","x":695,"y":60,"w":245,"h":220}', '[]'),
(69, 1, 6, 'K2-6JMB', 'Jembatan Penghubung Lantai 6', 'corridor', 'available', 'Jembatan penghubung di sisi Timur Lantai 6.', '{"type":"rect","x":695,"y":280,"w":245,"h":100}', '{"bridge":true}'),
(70, 1, 6, 'K2-606', 'Kelas K2-606', 'classroom', 'available', 'Ruang kelas sisi timur tepat di selatan Jembatan Lantai 6.', '{"type":"rect","x":695,"y":380,"w":245,"h":266}', '[]'),
(71, 1, 6, 'K2-607', 'Kelas K2-607', 'classroom', 'available', 'Ruang kelas sisi timur tengah Lantai 6.', '{"type":"rect","x":695,"y":646,"w":245,"h":267}', '[]'),
(72, 1, 6, 'K2-608', 'Kelas K2-608', 'classroom', 'available', 'Ruang kelas sisi timur selatan Lantai 6.', '{"type":"rect","x":695,"y":913,"w":245,"h":267}', '[]'),
(73, 1, 6, 'K2-6ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 6 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(74, 1, 7, 'K2-7L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(75, 1, 7, 'K2-7L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(76, 1, 7, 'K2-7T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(77, 1, 7, 'K2-7T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(78, 1, 7, 'K2-701', 'Kelas K2-701', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 7 (unit 1 dari 5 kelas barat).', '{"type":"rect","x":365,"y":365,"w":200,"h":170}', '[]'),
(79, 1, 7, 'K2-702', 'Kelas K2-702', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 7 (unit 2 dari 5 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(80, 1, 7, 'K2-703', 'Kelas K2-703', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 7 (unit 3 dari 5 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(81, 1, 7, 'K2-704', 'Kelas K2-704', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 7 (unit 4 dari 5 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(82, 1, 7, 'K2-705', 'Kelas K2-705', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 7 (unit 5 dari 5 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(83, 1, 7, 'K275', 'Kelas K275', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 7 (unit 1 dari 4 kelas timur).', '{"type":"rect","x":695,"y":60,"w":245,"h":280}', '[]'),
(84, 1, 7, 'K276', 'Kelas K276', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 7 (unit 2 dari 4 kelas timur).', '{"type":"rect","x":695,"y":340,"w":245,"h":280}', '[]'),
(85, 1, 7, 'K2-708', 'Kelas K2-708', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 7 (unit 3 dari 4 kelas timur).', '{"type":"rect","x":695,"y":620,"w":245,"h":280}', '[]'),
(86, 1, 7, 'K2-709', 'Kelas K2-709', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 7 (unit 4 dari 4 kelas timur).', '{"type":"rect","x":695,"y":900,"w":245,"h":280}', '[]'),
(87, 1, 7, 'K2-7ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 7 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(88, 1, 8, 'K2-8L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(89, 1, 8, 'K2-8L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(90, 1, 8, 'K2-8T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(91, 1, 8, 'K2-8T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(92, 1, 8, 'K2-801', 'Kelas K2-801', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 8 (unit 1 dari 5 kelas barat).', '{"type":"rect","x":365,"y":365,"w":200,"h":170}', '[]'),
(93, 1, 8, 'K2-802', 'Kelas K2-802', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 8 (unit 2 dari 5 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(94, 1, 8, 'K2-803', 'Kelas K2-803', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 8 (unit 3 dari 5 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(95, 1, 8, 'K2-804', 'Kelas K2-804', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 8 (unit 4 dari 5 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(96, 1, 8, 'K2-805', 'Kelas K2-805', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 8 (unit 5 dari 5 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(97, 1, 8, 'K2-806', 'Kelas K2-806', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 8 (unit 1 dari 4 kelas timur).', '{"type":"rect","x":695,"y":60,"w":245,"h":280}', '[]'),
(98, 1, 8, 'K2-807', 'Kelas K2-807', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 8 (unit 2 dari 4 kelas timur).', '{"type":"rect","x":695,"y":340,"w":245,"h":280}', '[]'),
(99, 1, 8, 'K2-808', 'Kelas K2-808', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 8 (unit 3 dari 4 kelas timur).', '{"type":"rect","x":695,"y":620,"w":245,"h":280}', '[]'),
(100, 1, 8, 'K2-809', 'Kelas K2-809', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 8 (unit 4 dari 4 kelas timur).', '{"type":"rect","x":695,"y":900,"w":245,"h":280}', '[]'),
(101, 1, 8, 'K2-8ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 8 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(102, 1, 9, 'K2-9L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(103, 1, 9, 'K2-9L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(104, 1, 9, 'K2-9T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(105, 1, 9, 'K2-9T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(106, 1, 9, 'K2-901', 'Kelas K2-901', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 9 (unit 1 dari 5 kelas barat).', '{"type":"rect","x":365,"y":365,"w":200,"h":170}', '[]'),
(107, 1, 9, 'K2-902', 'Kelas K2-902', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 9 (unit 2 dari 5 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(108, 1, 9, 'K2-903', 'Kelas K2-903', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 9 (unit 3 dari 5 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(109, 1, 9, 'K2-904', 'Kelas K2-904', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 9 (unit 4 dari 5 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(110, 1, 9, 'K2-905', 'Kelas K2-905', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 9 (unit 5 dari 5 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(111, 1, 9, 'K2-906', 'Kelas K2-906', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 9 (unit 1 dari 4 kelas timur).', '{"type":"rect","x":695,"y":60,"w":245,"h":280}', '[]'),
(112, 1, 9, 'K2-907', 'Kelas K2-907', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 9 (unit 2 dari 4 kelas timur).', '{"type":"rect","x":695,"y":340,"w":245,"h":280}', '[]'),
(113, 1, 9, 'K2-908', 'Kelas K2-908', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 9 (unit 3 dari 4 kelas timur).', '{"type":"rect","x":695,"y":620,"w":245,"h":280}', '[]'),
(114, 1, 9, 'K2-909', 'Kelas K2-909', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 9 (unit 4 dari 4 kelas timur).', '{"type":"rect","x":695,"y":900,"w":245,"h":280}', '[]'),
(115, 1, 9, 'K2-9ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 9 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(116, 1, 10, 'K2-10L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(117, 1, 10, 'K2-10L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(118, 1, 10, 'K2-10T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(119, 1, 10, 'K2-10T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(120, 1, 10, 'K2-1001', 'Kelas K2-1001', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 10 (unit 1 dari 5 kelas barat).', '{"type":"rect","x":365,"y":365,"w":200,"h":170}', '[]'),
(121, 1, 10, 'K2-1002', 'Kelas K2-1002', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 10 (unit 2 dari 5 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(122, 1, 10, 'K2-1003', 'Kelas K2-1003', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 10 (unit 3 dari 5 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(123, 1, 10, 'K2-1004', 'Kelas K2-1004', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 10 (unit 4 dari 5 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(124, 1, 10, 'K2-1005', 'Kelas K2-1005', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 10 (unit 5 dari 5 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(125, 1, 10, 'K2-1006', 'Kelas K2-1006', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 10 (unit 1 dari 4 kelas timur).', '{"type":"rect","x":695,"y":60,"w":245,"h":280}', '[]'),
(126, 1, 10, 'K2-1007', 'Kelas K2-1007', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 10 (unit 2 dari 4 kelas timur).', '{"type":"rect","x":695,"y":340,"w":245,"h":280}', '[]'),
(127, 1, 10, 'K2-1008', 'Kelas K2-1008', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 10 (unit 3 dari 4 kelas timur).', '{"type":"rect","x":695,"y":620,"w":245,"h":280}', '[]'),
(128, 1, 10, 'K2-1009', 'Kelas K2-1009', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 10 (unit 4 dari 4 kelas timur).', '{"type":"rect","x":695,"y":900,"w":245,"h":280}', '[]'),
(129, 1, 10, 'K2-10ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 10 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(130, 1, 11, 'K2-11L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(131, 1, 11, 'K2-11L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(132, 1, 11, 'K2-11T1', 'Toilet Pria', 'toilet', 'available', 'Toilet Pria di sebelah timur poros lift.', '{"type":"rect","x":395,"y":60,"w":150,"h":180}', '{"gender":"male"}'),
(133, 1, 11, 'K2-11T2', 'Toilet Wanita', 'toilet', 'available', 'Toilet Wanita tepat di sebelah Toilet Pria.', '{"type":"rect","x":545,"y":60,"w":150,"h":180}', '{"gender":"female"}'),
(134, 1, 11, 'K2-1101', 'Kelas K2-1101', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 11 (unit 1 dari 5 kelas barat).', '{"type":"rect","x":365,"y":365,"w":200,"h":170}', '[]'),
(135, 1, 11, 'K2-1102', 'Kelas K2-1102', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 11 (unit 2 dari 5 kelas barat).', '{"type":"rect","x":265,"y":535,"w":300,"h":161}', '[]'),
(136, 1, 11, 'K2-1103', 'Kelas K2-1103', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 11 (unit 3 dari 5 kelas barat).', '{"type":"rect","x":265,"y":696,"w":300,"h":161}', '[]'),
(137, 1, 11, 'K2-1104', 'Kelas K2-1104', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 11 (unit 4 dari 5 kelas barat).', '{"type":"rect","x":265,"y":857,"w":300,"h":161}', '[]'),
(138, 1, 11, 'K2-1105', 'Kelas K2-1105', 'classroom', 'available', 'Ruang kelas sisi barat Lantai 11 (unit 5 dari 5 kelas barat).', '{"type":"rect","x":265,"y":1018,"w":300,"h":162}', '[]'),
(139, 1, 11, 'K2-1106', 'Kelas K2-1106', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 11 (unit 1 dari 4 kelas timur).', '{"type":"rect","x":695,"y":60,"w":245,"h":280}', '[]'),
(140, 1, 11, 'K2-1107', 'Kelas K2-1107', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 11 (unit 2 dari 4 kelas timur).', '{"type":"rect","x":695,"y":340,"w":245,"h":280}', '[]'),
(141, 1, 11, 'K2-1108', 'Kelas K2-1108', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 11 (unit 3 dari 4 kelas timur).', '{"type":"rect","x":695,"y":620,"w":245,"h":280}', '[]'),
(142, 1, 11, 'K2-1109', 'Kelas K2-1109', 'classroom', 'available', 'Ruang kelas sisi timur Lantai 11 (unit 4 dari 4 kelas timur).', '{"type":"rect","x":695,"y":900,"w":245,"h":280}', '[]'),
(143, 1, 11, 'K2-11ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah sisi barat Lantai 11 berdinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]'),
(144, 1, 12, 'K2-12L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Lift penumpang sisi barat dengan pintu menghadap timur berhadapan Lift 2.', '{"type":"rect","x":60,"y":60,"w":135,"h":180}', '{"facing":"east"}'),
(145, 1, 12, 'K2-12L2', 'Lift 2 (Timur)', 'elevator', 'available', 'Lift penumpang sisi timur dengan pintu menghadap barat berhadapan Lift 1.', '{"type":"rect","x":265,"y":60,"w":130,"h":180}', '{"facing":"west"}'),
(146, 1, 12, 'K2-12T1', 'Toilet Pria Lantai 12', 'toilet', 'available', 'Toilet Pria sisi utara melayani lantai Auditorium.', '{"type":"rect","x":395,"y":60,"w":270,"h":180}', '{"gender":"male"}'),
(147, 1, 12, 'K2-12T2', 'Toilet Wanita Lantai 12', 'toilet', 'available', 'Toilet Wanita sisi utara melayani lantai Auditorium.', '{"type":"rect","x":665,"y":60,"w":275,"h":180}', '{"gender":"female"}'),
(148, 1, 12, 'K2-1201', 'Auditorium Utama Gedung 2', 'auditorium', 'available', 'Ruang Auditorium utama berkapasitas besar di Lantai 12.', '{"type":"rect","x":400,"y":340,"w":540,"h":580}', '[]'),
(149, 1, 12, 'K2-1202', 'Panggung Auditorium', 'stage', 'available', 'Area Panggung utama Auditorium di sisi selatan Lantai 12.', '{"type":"rect","x":400,"y":920,"w":540,"h":260}', '[]'),
(150, 1, 12, 'K2-12ST1', 'Tangga Barat', 'staircase', 'available', 'Tangga akses sisi barat Lantai 12 dengan dinding kaca selatan.', '{"type":"rect","x":60,"y":385,"w":195,"h":150}', '[]');
