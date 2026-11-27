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
  `verification_status` ENUM('verified_exterior', 'reconstructed_from_sketch', 'unverified_placeholder') NOT NULL DEFAULT 'verified_exterior',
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
  `viewbox_h` SMALLINT UNSIGNED NOT NULL DEFAULT 1200,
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
  `category` ENUM('classroom', 'laboratory', 'auditorium', 'lobby', 'security', 'toilet', 'elevator', 'staircase', 'corridor', 'library', 'prayer_room', 'office', 'storage', 'utility', 'provisional') NOT NULL,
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
(1, 'K1', 'Gedung 1 Kampus K', 'Universitas Gunadarma Kampus K (Karawaci)', 'Jl. Kelapa Dua Raya No. 93, Kelapa Dua, Kabupaten Tangerang, Banten', 8, -20.00, 2.00, 26.00, 30.00, 3.70, 'verified_exterior', 'Gedung perkuliahan utama pertama di Kampus K Karawaci (8 lantai). Jadwal resmi LEPKOM 2026/2027 mengonfirmasi ruang kursus K174 berada di Lantai 7.', 'Sumber terverifikasi: gunadarma.ac.id/lokasi-kampus & jadwal LEPKOM PTA 2026/2027 (K174). Sketsa denah interior Gedung 1 belum tersedia sehingga lantai ditandai Placeholder.'),
(2, 'K2', 'Gedung 2 Kampus K', 'Universitas Gunadarma Kampus K (Karawaci)', 'Jl. Kelapa Dua Raya No. 93, Kelapa Dua, Kabupaten Tangerang, Banten', 12, 18.00, 0.00, 28.00, 34.00, 3.70, 'reconstructed_from_sketch', 'Gedung bertingkat 12 lantai tepat di samping Gedung 1. Lantai 1, 2, 3, 9, 11, dan 12 direkonstruksi dari sketsa referensi pengguna; ruang K275 & K276 terkonfirmasi berada di Lantai 7 oleh LEPKOM.', 'Sumber: fpsi.gunadarma.ac.id (2023, gedung 12 lantai), jadwal LEPKOM PTA 2026/2027 (K275 & K276), serta 2 foto sketsa denah pengguna.');

INSERT INTO `campus_floors` (`id`, `building_id`, `floor_number`, `label`, `source_status`, `is_typical_layout`, `source_note`, `viewbox_w`, `viewbox_h`, `geometry_json`) VALUES
(1, 1, 1, 'Lantai 1', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(2, 1, 2, 'Lantai 2', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(3, 1, 3, 'Lantai 3', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(4, 1, 4, 'Lantai 4', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(5, 1, 5, 'Lantai 5', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(6, 1, 6, 'Lantai 6', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(7, 1, 7, 'Lantai 7', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Geometri perkiraan. Jadwal LEPKOM 2026/2027 mengonfirmasi keberadaan ruang K174 di Gedung 1 Lantai 7.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(8, 1, 8, 'Lantai 8', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Denah interior Gedung 1 belum memiliki sketsa atau blueprint terverifikasi.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":500,"y1":420,"x2":500,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(9, 2, 1, 'Lantai 1', 'reconstructed_from_sketch', 0, 'Direkonstruksi secara aproksimatif dari sketsa Lantai 1 (Lobi, Security, Lift, Toilet, Ruang, Tangga).', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":630,"h":165},{"x":60,"y":415,"w":210,"h":150}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":690,"y1":60,"x2":690,"y2":325,"kind":"interior"},{"x1":690,"y1":325,"x2":745,"y2":325,"kind":"interior"},{"x1":825,"y1":325,"x2":940,"y2":325,"kind":"interior"},{"x1":270,"y1":415,"x2":440,"y2":415,"kind":"interior"},{"x1":510,"y1":415,"x2":560,"y2":415,"kind":"interior"},{"x1":685,"y1":415,"x2":940,"y2":415,"kind":"interior"},{"x1":270,"y1":415,"x2":270,"y2":555,"kind":"interior"},{"x1":520,"y1":415,"x2":520,"y2":555,"kind":"interior"},{"x1":270,"y1":555,"x2":520,"y2":555,"kind":"interior"},{"x1":270,"y1":555,"x2":270,"y2":1140,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"},{"x":745,"y":325,"r":58,"dir":"ne"},{"x":445,"y":415,"r":54,"dir":"nw"},{"x":562,"y":415,"r":56,"dir":"ne"},{"x":682,"y":415,"r":56,"dir":"nw"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"},{"x":640,"y":955,"w":300,"h":185,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Timur"}],"entrances":[{"x1":415,"y1":1140,"x2":575,"y2":1140,"label":"PINTU MASUK UTAMA"}]}'),
(10, 2, 2, 'Lantai 2', 'reconstructed_from_sketch', 0, 'Direkonstruksi secara aproksimatif dari sketsa Lantai 2 (Lift, Toilet, Ruang sayap kanan, Ruang tengah, Area Lantai dua, dua Tangga).', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":600,"h":170},{"x":60,"y":565,"w":600,"h":575}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":660,"y1":240,"x2":660,"y2":955,"kind":"interior"},{"x1":660,"y1":365,"x2":940,"y2":365,"kind":"interior"},{"x1":660,"y1":955,"x2":940,"y2":955,"kind":"interior"},{"x1":290,"y1":430,"x2":515,"y2":430,"kind":"interior"},{"x1":515,"y1":430,"x2":515,"y2":555,"kind":"interior"},{"x1":290,"y1":555,"x2":515,"y2":555,"kind":"interior"},{"x1":290,"y1":430,"x2":290,"y2":555,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"},{"x":660,"y":268,"r":50,"dir":"se"},{"x":660,"y":440,"r":50,"dir":"se"},{"x":455,"y":430,"r":48,"dir":"sw"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"},{"x":640,"y":955,"w":300,"h":185,"steps":10,"upperDir":"right","lowerDir":"left","label":"Tangga Timur"}],"entrances":[]}'),
(11, 2, 3, 'Lantai 3', 'reconstructed_from_sketch', 0, 'Direkonstruksi secara aproksimatif dari sketsa Lantai 3 (Musholla, Ruang 2305, Sekdos, Ruang, Perpustakaan, Lift, Toilet, Tangga).', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":700,"h":165},{"x":625,"y":415,"w":135,"h":725},{"x":60,"y":565,"w":305,"h":575}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":760,"y1":60,"x2":760,"y2":415,"kind":"interior"},{"x1":760,"y1":470,"x2":760,"y2":515,"kind":"interior"},{"x1":760,"y1":515,"x2":940,"y2":515,"kind":"interior"},{"x1":365,"y1":425,"x2":625,"y2":425,"kind":"interior"},{"x1":365,"y1":425,"x2":365,"y2":1110,"kind":"interior"},{"x1":365,"y1":735,"x2":625,"y2":735,"kind":"interior"},{"x1":365,"y1":1110,"x2":625,"y2":1110,"kind":"interior"},{"x1":625,"y1":425,"x2":625,"y2":650,"kind":"interior"},{"x1":625,"y1":705,"x2":625,"y2":785,"kind":"interior"},{"x1":625,"y1":840,"x2":625,"y2":1110,"kind":"interior"},{"x1":735,"y1":600,"x2":940,"y2":600,"kind":"interior"},{"x1":735,"y1":845,"x2":940,"y2":845,"kind":"interior"},{"x1":735,"y1":1110,"x2":940,"y2":1110,"kind":"interior"},{"x1":735,"y1":600,"x2":735,"y2":630,"kind":"interior"},{"x1":735,"y1":685,"x2":735,"y2":880,"kind":"interior"},{"x1":735,"y1":935,"x2":735,"y2":1110,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"},{"x":760,"y":415,"r":50,"dir":"se"},{"x":625,"y":650,"r":50,"dir":"sw"},{"x":625,"y":785,"r":50,"dir":"sw"},{"x":735,"y":630,"r":50,"dir":"se"},{"x":735,"y":880,"r":50,"dir":"se"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(12, 2, 4, 'Lantai 4', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Belum terdapat sketsa referensi untuk Lantai 4. Menampilkan poros lift/tangga & zona sementara.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":360,"y1":420,"x2":360,"y2":1140,"kind":"interior"},{"x1":660,"y1":420,"x2":660,"y2":1140,"kind":"interior"},{"x1":660,"y1":780,"x2":940,"y2":780,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(13, 2, 5, 'Lantai 5', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Belum terdapat sketsa referensi untuk Lantai 5. Menampilkan poros lift/tangga & zona sementara.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":360,"y1":420,"x2":360,"y2":1140,"kind":"interior"},{"x1":660,"y1":420,"x2":660,"y2":1140,"kind":"interior"},{"x1":660,"y1":780,"x2":940,"y2":780,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(14, 2, 6, 'Lantai 6', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Belum terdapat sketsa referensi untuk Lantai 6. Menampilkan poros lift/tangga & zona sementara.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":360,"y1":420,"x2":360,"y2":1140,"kind":"interior"},{"x1":660,"y1":420,"x2":660,"y2":1140,"kind":"interior"},{"x1":660,"y1":780,"x2":940,"y2":780,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(15, 2, 7, 'Lantai 7', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Belum ada sketsa lantai 7; referensi resmi LEPKOM 2026/2027 mengonfirmasi adanya ruang K275 dan K276 di lantai ini.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":360,"y1":420,"x2":360,"y2":1140,"kind":"interior"},{"x1":660,"y1":420,"x2":660,"y2":1140,"kind":"interior"},{"x1":660,"y1":780,"x2":940,"y2":780,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(16, 2, 8, 'Lantai 8', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Belum terdapat sketsa referensi untuk Lantai 8. Menampilkan poros lift/tangga & zona sementara.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":360,"y1":420,"x2":360,"y2":1140,"kind":"interior"},{"x1":660,"y1":420,"x2":660,"y2":1140,"kind":"interior"},{"x1":660,"y1":780,"x2":940,"y2":780,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(17, 2, 10, 'Lantai 10', 'unverified_placeholder', 0, 'UNVERIFIED / PLACEHOLDER — Belum terdapat sketsa referensi untuk Lantai 10. Menampilkan poros lift/tangga & zona sementara.', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":880,"h":170}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":60,"y1":420,"x2":940,"y2":420,"kind":"interior"},{"x1":360,"y1":420,"x2":360,"y2":1140,"kind":"interior"},{"x1":660,"y1":420,"x2":660,"y2":1140,"kind":"interior"},{"x1":660,"y1":780,"x2":940,"y2":780,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(18, 2, 9, 'Lantai 9', 'reconstructed_from_sketch', 1, 'Direkonstruksi secara aproksimatif dari sketsa gabungan Lantai 9–11 (tata letak ruang kelas tipikal Lantai 9).', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":640,"h":155},{"x":565,"y":265,"w":135,"h":875},{"x":60,"y":565,"w":295,"h":575}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":700,"y1":60,"x2":700,"y2":265,"kind":"interior"},{"x1":700,"y1":265,"x2":745,"y2":265,"kind":"interior"},{"x1":800,"y1":265,"x2":940,"y2":265,"kind":"interior"},{"x1":615,"y1":345,"x2":640,"y2":345,"kind":"interior"},{"x1":700,"y1":345,"x2":940,"y2":345,"kind":"interior"},{"x1":355,"y1":405,"x2":615,"y2":405,"kind":"interior"},{"x1":355,"y1":405,"x2":355,"y2":1120,"kind":"interior"},{"x1":355,"y1":670,"x2":615,"y2":670,"kind":"interior"},{"x1":355,"y1":785,"x2":555,"y2":785,"kind":"interior"},{"x1":355,"y1":950,"x2":575,"y2":950,"kind":"interior"},{"x1":355,"y1":1120,"x2":575,"y2":1120,"kind":"interior"},{"x1":615,"y1":405,"x2":615,"y2":595,"kind":"interior"},{"x1":615,"y1":650,"x2":615,"y2":670,"kind":"interior"},{"x1":555,"y1":670,"x2":555,"y2":695,"kind":"interior"},{"x1":555,"y1":745,"x2":555,"y2":785,"kind":"interior"},{"x1":575,"y1":785,"x2":575,"y2":810,"kind":"interior"},{"x1":575,"y1":860,"x2":575,"y2":975,"kind":"interior"},{"x1":575,"y1":1025,"x2":575,"y2":1120,"kind":"interior"},{"x1":700,"y1":345,"x2":700,"y2":615,"kind":"interior"},{"x1":700,"y1":670,"x2":700,"y2":730,"kind":"interior"},{"x1":700,"y1":785,"x2":700,"y2":1120,"kind":"interior"},{"x1":700,"y1":695,"x2":940,"y2":695,"kind":"interior"},{"x1":700,"y1":1120,"x2":940,"y2":1120,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"},{"x":745,"y":265,"r":50,"dir":"ne"},{"x":640,"y":345,"r":48,"dir":"ne"},{"x":615,"y":595,"r":50,"dir":"sw"},{"x":555,"y":695,"r":46,"dir":"sw"},{"x":575,"y":810,"r":46,"dir":"sw"},{"x":575,"y":975,"r":46,"dir":"sw"},{"x":700,"y":615,"r":50,"dir":"se"},{"x":700,"y":730,"r":50,"dir":"se"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(19, 2, 11, 'Lantai 11', 'reconstructed_from_sketch', 1, 'Direkonstruksi secara aproksimatif dari sketsa gabungan Lantai 9–11 (tata letak ruang kelas tipikal Lantai 11).', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":250,"w":640,"h":155},{"x":565,"y":265,"w":135,"h":875},{"x":60,"y":565,"w":295,"h":575}],"walls":[{"x1":215,"y1":60,"x2":215,"y2":112,"kind":"interior"},{"x1":215,"y1":192,"x2":215,"y2":250,"kind":"interior"},{"x1":60,"y1":250,"x2":215,"y2":250,"kind":"interior"},{"x1":295,"y1":60,"x2":295,"y2":250,"kind":"interior"},{"x1":440,"y1":60,"x2":440,"y2":250,"kind":"interior"},{"x1":295,"y1":250,"x2":328,"y2":250,"kind":"interior"},{"x1":408,"y1":250,"x2":440,"y2":250,"kind":"interior"},{"x1":550,"y1":60,"x2":550,"y2":240,"kind":"interior"},{"x1":660,"y1":60,"x2":660,"y2":240,"kind":"interior"},{"x1":440,"y1":240,"x2":465,"y2":240,"kind":"interior"},{"x1":515,"y1":240,"x2":575,"y2":240,"kind":"interior"},{"x1":625,"y1":240,"x2":660,"y2":240,"kind":"interior"},{"x1":700,"y1":60,"x2":700,"y2":265,"kind":"interior"},{"x1":700,"y1":265,"x2":745,"y2":265,"kind":"interior"},{"x1":800,"y1":265,"x2":940,"y2":265,"kind":"interior"},{"x1":615,"y1":345,"x2":640,"y2":345,"kind":"interior"},{"x1":700,"y1":345,"x2":940,"y2":345,"kind":"interior"},{"x1":355,"y1":405,"x2":615,"y2":405,"kind":"interior"},{"x1":355,"y1":405,"x2":355,"y2":1120,"kind":"interior"},{"x1":355,"y1":670,"x2":615,"y2":670,"kind":"interior"},{"x1":355,"y1":785,"x2":555,"y2":785,"kind":"interior"},{"x1":355,"y1":950,"x2":575,"y2":950,"kind":"interior"},{"x1":355,"y1":1120,"x2":575,"y2":1120,"kind":"interior"},{"x1":615,"y1":405,"x2":615,"y2":595,"kind":"interior"},{"x1":615,"y1":650,"x2":615,"y2":670,"kind":"interior"},{"x1":555,"y1":670,"x2":555,"y2":695,"kind":"interior"},{"x1":555,"y1":745,"x2":555,"y2":785,"kind":"interior"},{"x1":575,"y1":785,"x2":575,"y2":810,"kind":"interior"},{"x1":575,"y1":860,"x2":575,"y2":975,"kind":"interior"},{"x1":575,"y1":1025,"x2":575,"y2":1120,"kind":"interior"},{"x1":700,"y1":345,"x2":700,"y2":615,"kind":"interior"},{"x1":700,"y1":670,"x2":700,"y2":730,"kind":"interior"},{"x1":700,"y1":785,"x2":700,"y2":1120,"kind":"interior"},{"x1":700,"y1":695,"x2":940,"y2":695,"kind":"interior"},{"x1":700,"y1":1120,"x2":940,"y2":1120,"kind":"interior"}],"doors":[{"x":465,"y":240,"r":48,"dir":"ne"},{"x":575,"y":240,"r":48,"dir":"ne"},{"x":745,"y":265,"r":50,"dir":"ne"},{"x":640,"y":345,"r":48,"dir":"ne"},{"x":615,"y":595,"r":50,"dir":"sw"},{"x":555,"y":695,"r":46,"dir":"sw"},{"x":575,"y":810,"r":46,"dir":"sw"},{"x":575,"y":975,"r":46,"dir":"sw"},{"x":700,"y":615,"r":50,"dir":"se"},{"x":700,"y":730,"r":50,"dir":"se"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}'),
(20, 2, 12, 'Lantai 12', 'reconstructed_from_sketch', 0, 'Direkonstruksi secara aproksimatif dari sketsa Lantai 12 (Auditorium Utama, Toilet ganda, Lift, Tangga).', 1000, 1200, '{"footprint":{"x":60,"y":60,"w":880,"h":1080},"corridors":[{"x":60,"y":255,"w":330,"h":175},{"x":60,"y":565,"w":330,"h":575}],"walls":[{"x1":205,"y1":60,"x2":205,"y2":115,"kind":"interior"},{"x1":205,"y1":195,"x2":205,"y2":255,"kind":"interior"},{"x1":60,"y1":255,"x2":205,"y2":255,"kind":"interior"},{"x1":255,"y1":60,"x2":255,"y2":255,"kind":"interior"},{"x1":390,"y1":60,"x2":390,"y2":255,"kind":"interior"},{"x1":255,"y1":255,"x2":285,"y2":255,"kind":"interior"},{"x1":360,"y1":255,"x2":390,"y2":255,"kind":"interior"},{"x1":665,"y1":60,"x2":665,"y2":255,"kind":"interior"},{"x1":390,"y1":255,"x2":595,"y2":255,"kind":"interior"},{"x1":645,"y1":255,"x2":870,"y2":255,"kind":"interior"},{"x1":920,"y1":255,"x2":940,"y2":255,"kind":"interior"},{"x1":390,"y1":325,"x2":440,"y2":325,"kind":"interior"},{"x1":495,"y1":325,"x2":940,"y2":325,"kind":"interior"},{"x1":390,"y1":325,"x2":390,"y2":340,"kind":"interior"},{"x1":390,"y1":400,"x2":390,"y2":1140,"kind":"interior"},{"x1":390,"y1":875,"x2":940,"y2":875,"kind":"interior"}],"doors":[{"x":645,"y":255,"r":50,"dir":"nw"},{"x":920,"y":255,"r":50,"dir":"nw"},{"x":390,"y":340,"r":56,"dir":"se"}],"stairs":[{"x":60,"y":430,"w":195,"h":135,"steps":9,"upperDir":"right","lowerDir":"left","label":"Tangga Utama"}],"entrances":[]}');

INSERT INTO `campus_rooms` (`id`, `building_id`, `floor_id`, `room_code`, `room_name`, `category`, `status`, `description`, `geometry_json`, `metadata_json`) VALUES
(1, 1, 1, 'K1-1L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(2, 1, 1, 'K1-1L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(3, 1, 1, 'K1-1T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(4, 1, 1, 'K1-1T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(5, 1, 1, 'K1-1ST', 'Tangga Sirkulasi Lt. 1', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(6, 1, 1, 'K1-101', 'Zona Barat Lantai 1 (Placeholder)', 'provisional', 'placeholder', 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":false}'),
(7, 1, 1, 'K1-102', 'Zona Timur Lantai 1 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(8, 1, 2, 'K1-2L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(9, 1, 2, 'K1-2L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(10, 1, 2, 'K1-2T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(11, 1, 2, 'K1-2T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(12, 1, 2, 'K1-2ST', 'Tangga Sirkulasi Lt. 2', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(13, 1, 2, 'K1-201', 'Zona Barat Lantai 2 (Placeholder)', 'provisional', 'placeholder', 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":false}'),
(14, 1, 2, 'K1-202', 'Zona Timur Lantai 2 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(15, 1, 3, 'K1-3L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(16, 1, 3, 'K1-3L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(17, 1, 3, 'K1-3T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(18, 1, 3, 'K1-3T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(19, 1, 3, 'K1-3ST', 'Tangga Sirkulasi Lt. 3', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(20, 1, 3, 'K1-301', 'Zona Barat Lantai 3 (Placeholder)', 'provisional', 'placeholder', 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":false}'),
(21, 1, 3, 'K1-302', 'Zona Timur Lantai 3 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(22, 1, 4, 'K1-4L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(23, 1, 4, 'K1-4L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(24, 1, 4, 'K1-4T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(25, 1, 4, 'K1-4T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(26, 1, 4, 'K1-4ST', 'Tangga Sirkulasi Lt. 4', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(27, 1, 4, 'K1-401', 'Zona Barat Lantai 4 (Placeholder)', 'provisional', 'placeholder', 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":false}'),
(28, 1, 4, 'K1-402', 'Zona Timur Lantai 4 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(29, 1, 5, 'K1-5L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(30, 1, 5, 'K1-5L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(31, 1, 5, 'K1-5T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(32, 1, 5, 'K1-5T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(33, 1, 5, 'K1-5ST', 'Tangga Sirkulasi Lt. 5', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(34, 1, 5, 'K1-501', 'Zona Barat Lantai 5 (Placeholder)', 'provisional', 'placeholder', 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":false}'),
(35, 1, 5, 'K1-502', 'Zona Timur Lantai 5 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(36, 1, 6, 'K1-6L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(37, 1, 6, 'K1-6L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(38, 1, 6, 'K1-6T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(39, 1, 6, 'K1-6T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(40, 1, 6, 'K1-6ST', 'Tangga Sirkulasi Lt. 6', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(41, 1, 6, 'K1-601', 'Zona Barat Lantai 6 (Placeholder)', 'provisional', 'placeholder', 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":false}'),
(42, 1, 6, 'K1-602', 'Zona Timur Lantai 6 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(43, 1, 7, 'K1-7L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(44, 1, 7, 'K1-7L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(45, 1, 7, 'K1-7T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(46, 1, 7, 'K1-7T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(47, 1, 7, 'K1-7ST', 'Tangga Sirkulasi Lt. 7', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(48, 1, 7, 'K174', 'Ruang Kursus LEPKOM K174', 'laboratory', 'verified_lepkop', 'Terkonfirmasi pada jadwal resmi LEPKOM PTA 2026/2027 berada di Gedung 1 Lantai 7. Posisi geometris di dalam denah ini masih perkiraan sementara.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":true}'),
(49, 1, 7, 'K1-702', 'Zona Timur Lantai 7 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(50, 1, 8, 'K1-8L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(51, 1, 8, 'K1-8L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(52, 1, 8, 'K1-8T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(53, 1, 8, 'K1-8T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(54, 1, 8, 'K1-8ST', 'Tangga Sirkulasi Lt. 8', 'staircase', 'placeholder', 'Zona sirkulasi tangga sementara (belum ada sketsa resmi Gedung 1).', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(55, 1, 8, 'K1-801', 'Zona Barat Lantai 8 (Placeholder)', 'provisional', 'placeholder', 'Denah interior Gedung 1 belum memiliki sketsa referensi atau blueprint resmi.', '{"type":"rect","x":60,"y":580,"w":440,"h":560}', '{"approximate":true,"verified_existence":false}'),
(56, 1, 8, 'K1-802', 'Zona Timur Lantai 8 (Placeholder)', 'provisional', 'placeholder', 'Area ruang kuliah / layanan sementara menunggu data survei Gedung 1.', '{"type":"rect","x":500,"y":420,"w":440,"h":720}', '{"approximate":true,"placeholder":true}'),
(57, 2, 9, 'K2-1L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(58, 2, 9, 'K2-1L2', 'Lift 2 (Tengah)', 'elevator', 'available', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(59, 2, 9, 'K2-1T1', 'Toilet A', 'toilet', 'available', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(60, 2, 9, 'K2-1T2', 'Toilet B', 'toilet', 'available', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(61, 2, 9, '2105', 'Ruang Layanan Lantai 1 (2105)', 'office', 'unknown', 'Ruang tertutup di sudut kanan atas pada sketsa Lantai 1 (kode 2105 merupakan ID placeholder sementara).', '{"type":"rect","x":690,"y":60,"w":250,"h":265}', '{"sketch_label":"Ruang","placeholder_id":true,"approximate":true}'),
(62, 2, 9, 'K2-1SEC', 'Pos Security & Kontrol Akses', 'security', 'available', 'Pos keamanan di tengah Lantai 1, terhubung ke lobi utama dan selasar lift.', '{"type":"rect","x":270,"y":415,"w":250,"h":140}', '{"sketch_label":"Security","approximate":true}'),
(63, 2, 9, 'K2-1ST1', 'Tangga Utama Barat', 'staircase', 'available', 'Tangga dua arah sisi kiri gedung di samping pos keamanan.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"sketch_label":"tangga","approximate":true}'),
(64, 2, 9, 'K2-1LOB', 'Lobi Utama Gedung 2', 'lobby', 'available', 'Area lobi kedatangan mahasiswa dan tamu di Lantai 1 Kampus K Gedung 2.', '{"type":"rect","x":270,"y":555,"w":670,"h":400}', '{"sketch_label":"Lobi","approximate":true}'),
(65, 2, 9, 'K2-1HAL', 'Selasar Barat Lantai 1', 'corridor', 'available', 'Koridor sisi kiri di bawah tangga utama menuju area parkir/selasar.', '{"type":"rect","x":60,"y":565,"w":210,"h":575}', '{"sketch_label":"Koridor","approximate":true}'),
(66, 2, 9, 'K2-1ST2', 'Tangga Sisi Timur Bawah', 'staircase', 'available', 'Tangga akses lantai 1 ke lantai 2 di pojok kanan bawah.', '{"type":"rect","x":640,"y":955,"w":300,"h":185}', '{"sketch_label":"Tangga","approximate":true}'),
(67, 2, 10, 'K2-2L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(68, 2, 10, 'K2-2L2', 'Lift 2 (Tengah)', 'elevator', 'available', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(69, 2, 10, 'K2-2T1', 'Toilet A', 'toilet', 'available', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(70, 2, 10, 'K2-2T2', 'Toilet B', 'toilet', 'available', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(71, 2, 10, 'K2-201', 'Ruang Sayap Kanan Atas (2201)', 'office', 'unknown', 'Ruang tertutup pada sudut kanan atas sketsa Lantai 2.', '{"type":"rect","x":660,"y":60,"w":280,"h":305}', '{"sketch_label":"ruang","placeholder_id":true,"approximate":true}'),
(72, 2, 10, 'K2-202', 'Ruang Sayap Kanan Tengah (2202)', 'classroom', 'unknown', 'Kompartemen ruang besar sisi kanan Lantai 2 tepat di atas tangga timur.', '{"type":"rect","x":660,"y":365,"w":280,"h":590}', '{"sketch_label":"Area kanan Lt. 2","placeholder_id":true,"approximate":true}'),
(73, 2, 10, 'K2-203', 'Ruang Tengah Lantai 2 (2203)', 'office', 'unknown', 'Ruang kompak di tengah dekat tangga utama barat pada sketsa Lantai 2.', '{"type":"rect","x":290,"y":430,"w":225,"h":125}', '{"sketch_label":"ruang","placeholder_id":true,"approximate":true}'),
(74, 2, 10, 'K2-2ST1', 'Tangga Utama Barat', 'staircase', 'available', 'Tangga sirkulasi vertikal sisi barat Lantai 2.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"sketch_label":"Tangga","approximate":true}'),
(75, 2, 10, 'K2-2HAL', 'Area Terbuka / Selasar Lantai Dua', 'corridor', 'available', 'Ruang terbuka / selasar utama Lantai 2 yang menghubungkan koridor lift dan kedua tangga.', '{"type":"rect","x":60,"y":565,"w":580,"h":575}', '{"sketch_label":"Lantai dua","approximate":true}'),
(76, 2, 10, 'K2-2ST2', 'Tangga Sisi Timur Bawah', 'staircase', 'available', 'Tangga dua arah pojok kanan bawah menuju Lantai 1.', '{"type":"rect","x":640,"y":955,"w":300,"h":185}', '{"sketch_label":"Tangga","approximate":true}'),
(77, 2, 11, 'K2-3L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(78, 2, 11, 'K2-3L2', 'Lift 2 (Tengah)', 'elevator', 'available', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(79, 2, 11, 'K2-3T1', 'Toilet A', 'toilet', 'available', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(80, 2, 11, 'K2-3T2', 'Toilet B', 'toilet', 'available', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(81, 2, 11, 'K2-3MSH', 'Musholla Lantai 3', 'prayer_room', 'available', 'Fasilitas musholla di sisi timur laut Lantai 3 sesuai sketsa referensi.', '{"type":"rect","x":760,"y":60,"w":180,"h":455}', '{"sketch_label":"MUSHOLLA","approximate":true}'),
(82, 2, 11, '2305', 'Ruang Kelas / Akademik 2305', 'classroom', 'unknown', 'Ruang utama tengah atas Lantai 3 pada sketsa referensi (kode 2305 adalah identitas placeholder sementara sesuai pedoman rekonstruksi).', '{"type":"rect","x":365,"y":425,"w":260,"h":310}', '{"sketch_label":"ruang","placeholder_id":true,"approximate":true}'),
(83, 2, 11, 'K2-3SEK', 'Sekretariat Dosen (Sekdos)', 'office', 'available', 'Ruang Sekretariat Dosen di sisi tengah bawah Lantai 3 tepat berhadapan dengan Perpustakaan.', '{"type":"rect","x":365,"y":735,"w":260,"h":375}', '{"sketch_label":"Sekdos","approximate":true}'),
(84, 2, 11, 'K2-304', 'Ruang Baca / Penunjang (2306)', 'classroom', 'unknown', 'Ruang di sebelah utara Perpustakaan pada sketsa Lantai 3.', '{"type":"rect","x":735,"y":600,"w":205,"h":245}', '{"sketch_label":"ruang","placeholder_id":true,"approximate":true}'),
(85, 2, 11, 'K2-3LIB', 'Perpustakaan (Perpus)', 'library', 'available', 'Perpustakaan Kampus K Gedung 2 Lantai 3 di sisi tenggara bangunan.', '{"type":"rect","x":735,"y":845,"w":205,"h":265}', '{"sketch_label":"Perpus","approximate":true}'),
(86, 2, 11, 'K2-3ST1', 'Tangga Utama Barat', 'staircase', 'available', 'Tangga sirkulasi dua arah di sisi barat Lantai 3.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"sketch_label":"Tangga","approximate":true}'),
(87, 2, 12, 'K2-4L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(88, 2, 12, 'K2-4L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(89, 2, 12, 'K2-4T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(90, 2, 12, 'K2-4T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(91, 2, 12, 'K2-4ST', 'Poros Tangga Utama Barat (Perkiraan)', 'staircase', 'placeholder', 'Kelanjutan poros tangga vertikal sisi barat.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(92, 2, 12, 'K2-4ZA', 'Zona Akademik Tengah Lt. 4 (Placeholder)', 'provisional', 'placeholder', 'Lantai 4 belum memiliki sketsa denah resmi. Tata letak ruang perkiraan sementara.', '{"type":"rect","x":360,"y":420,"w":300,"h":720}', '{"approximate":true,"placeholder":true}'),
(93, 2, 12, 'K2-4ZB', 'Zona Timur Atas Lt. 4 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 4 belum tersedia. Blok zona timur atas bersifat sementara.', '{"type":"rect","x":660,"y":420,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(94, 2, 12, 'K2-4ZC', 'Zona Timur Bawah Lt. 4 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 4 belum tersedia. Blok zona timur bawah bersifat sementara.', '{"type":"rect","x":660,"y":780,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(95, 2, 13, 'K2-5L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(96, 2, 13, 'K2-5L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(97, 2, 13, 'K2-5T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(98, 2, 13, 'K2-5T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(99, 2, 13, 'K2-5ST', 'Poros Tangga Utama Barat (Perkiraan)', 'staircase', 'placeholder', 'Kelanjutan poros tangga vertikal sisi barat.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(100, 2, 13, 'K2-5ZA', 'Zona Akademik Tengah Lt. 5 (Placeholder)', 'provisional', 'placeholder', 'Lantai 5 belum memiliki sketsa denah resmi. Tata letak ruang perkiraan sementara.', '{"type":"rect","x":360,"y":420,"w":300,"h":720}', '{"approximate":true,"placeholder":true}'),
(101, 2, 13, 'K2-5ZB', 'Zona Timur Atas Lt. 5 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 5 belum tersedia. Blok zona timur atas bersifat sementara.', '{"type":"rect","x":660,"y":420,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(102, 2, 13, 'K2-5ZC', 'Zona Timur Bawah Lt. 5 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 5 belum tersedia. Blok zona timur bawah bersifat sementara.', '{"type":"rect","x":660,"y":780,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(103, 2, 14, 'K2-6L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(104, 2, 14, 'K2-6L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(105, 2, 14, 'K2-6T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(106, 2, 14, 'K2-6T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(107, 2, 14, 'K2-6ST', 'Poros Tangga Utama Barat (Perkiraan)', 'staircase', 'placeholder', 'Kelanjutan poros tangga vertikal sisi barat.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(108, 2, 14, 'K2-6ZA', 'Zona Akademik Tengah Lt. 6 (Placeholder)', 'provisional', 'placeholder', 'Lantai 6 belum memiliki sketsa denah resmi. Tata letak ruang perkiraan sementara.', '{"type":"rect","x":360,"y":420,"w":300,"h":720}', '{"approximate":true,"placeholder":true}'),
(109, 2, 14, 'K2-6ZB', 'Zona Timur Atas Lt. 6 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 6 belum tersedia. Blok zona timur atas bersifat sementara.', '{"type":"rect","x":660,"y":420,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(110, 2, 14, 'K2-6ZC', 'Zona Timur Bawah Lt. 6 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 6 belum tersedia. Blok zona timur bawah bersifat sementara.', '{"type":"rect","x":660,"y":780,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(111, 2, 15, 'K2-7L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(112, 2, 15, 'K2-7L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(113, 2, 15, 'K2-7T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(114, 2, 15, 'K2-7T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(115, 2, 15, 'K2-7ST', 'Poros Tangga Utama Barat (Perkiraan)', 'staircase', 'placeholder', 'Kelanjutan poros tangga vertikal sisi barat.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(116, 2, 15, 'K2-7ZA', 'Zona Akademik Tengah Lt. 7 (Placeholder)', 'provisional', 'placeholder', 'Lantai 7 belum memiliki sketsa denah resmi. Tata letak ruang perkiraan sementara.', '{"type":"rect","x":360,"y":420,"w":300,"h":720}', '{"approximate":true,"placeholder":true}'),
(117, 2, 15, 'K275', 'Ruang LEPKOM K275 (Posisi Perkiraan)', 'laboratory', 'verified_lepkop', 'Ruang kursus LEPKOM K275 terkonfirmasi resmi berada di Gedung 2 Lantai 7 (PTA 2026/2027). Koordinat dinding tepat belum disurvei.', '{"type":"rect","x":660,"y":420,"w":280,"h":360}', '{"approximate":true,"verified_existence":true}'),
(118, 2, 15, 'K276', 'Ruang LEPKOM K276 (Posisi Perkiraan)', 'laboratory', 'verified_lepkop', 'Ruang kursus LEPKOM K276 terkonfirmasi resmi berada di Gedung 2 Lantai 7 (PTA 2026/2027). Koordinat dinding tepat belum disurvei.', '{"type":"rect","x":660,"y":780,"w":280,"h":360}', '{"approximate":true,"verified_existence":true}'),
(119, 2, 16, 'K2-8L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(120, 2, 16, 'K2-8L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(121, 2, 16, 'K2-8T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(122, 2, 16, 'K2-8T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(123, 2, 16, 'K2-8ST', 'Poros Tangga Utama Barat (Perkiraan)', 'staircase', 'placeholder', 'Kelanjutan poros tangga vertikal sisi barat.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(124, 2, 16, 'K2-8ZA', 'Zona Akademik Tengah Lt. 8 (Placeholder)', 'provisional', 'placeholder', 'Lantai 8 belum memiliki sketsa denah resmi. Tata letak ruang perkiraan sementara.', '{"type":"rect","x":360,"y":420,"w":300,"h":720}', '{"approximate":true,"placeholder":true}'),
(125, 2, 16, 'K2-8ZB', 'Zona Timur Atas Lt. 8 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 8 belum tersedia. Blok zona timur atas bersifat sementara.', '{"type":"rect","x":660,"y":420,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(126, 2, 16, 'K2-8ZC', 'Zona Timur Bawah Lt. 8 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 8 belum tersedia. Blok zona timur bawah bersifat sementara.', '{"type":"rect","x":660,"y":780,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(127, 2, 17, 'K2-10L1', 'Lift 1 (Barat)', 'elevator', 'placeholder', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(128, 2, 17, 'K2-10L2', 'Lift 2 (Tengah)', 'elevator', 'placeholder', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(129, 2, 17, 'K2-10T1', 'Toilet A', 'toilet', 'placeholder', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(130, 2, 17, 'K2-10T2', 'Toilet B', 'toilet', 'placeholder', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(131, 2, 17, 'K2-10ST', 'Poros Tangga Utama Barat (Perkiraan)', 'staircase', 'placeholder', 'Kelanjutan poros tangga vertikal sisi barat.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"approximate":true,"placeholder":true}'),
(132, 2, 17, 'K2-10ZA', 'Zona Akademik Tengah Lt. 10 (Placeholder)', 'provisional', 'placeholder', 'Lantai 10 belum memiliki sketsa denah resmi. Tata letak ruang perkiraan sementara.', '{"type":"rect","x":360,"y":420,"w":300,"h":720}', '{"approximate":true,"placeholder":true}'),
(133, 2, 17, 'K2-10ZB', 'Zona Timur Atas Lt. 10 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 10 belum tersedia. Blok zona timur atas bersifat sementara.', '{"type":"rect","x":660,"y":420,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(134, 2, 17, 'K2-10ZC', 'Zona Timur Bawah Lt. 10 (Placeholder)', 'provisional', 'placeholder', 'Sketsa Lantai 10 belum tersedia. Blok zona timur bawah bersifat sementara.', '{"type":"rect","x":660,"y":780,"w":280,"h":360}', '{"approximate":true,"verified_existence":false}'),
(135, 2, 18, 'K2-9L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(136, 2, 18, 'K2-9L2', 'Lift 2 (Tengah)', 'elevator', 'available', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(137, 2, 18, 'K2-9T1', 'Toilet A', 'toilet', 'available', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(138, 2, 18, 'K2-9T2', 'Toilet B', 'toilet', 'available', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(139, 2, 18, '2901', 'Ruang Kelas 2901', 'classroom', 'available', 'Ruang kelas pojok timur laut Lantai 9 berdasarkan sketsa tipikal 9–11 (ID sementara).', '{"type":"rect","x":700,"y":60,"w":240,"h":205}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(140, 2, 18, '2902', 'Ruang Kelas 2902', 'classroom', 'available', 'Ruang kelas besar sisi tengah atas Lantai 9 berdasarkan sketsa tipikal 9–11.', '{"type":"rect","x":355,"y":405,"w":260,"h":265}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(141, 2, 18, '2903', 'Ruang Kelas 2903', 'classroom', 'available', 'Ruang kelas tengah kedua dari atas Lantai 9.', '{"type":"rect","x":355,"y":670,"w":200,"h":115}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(142, 2, 18, '2904', 'Ruang Kelas 2904', 'classroom', 'available', 'Ruang kelas tengah ketiga dari atas Lantai 9.', '{"type":"rect","x":355,"y":785,"w":220,"h":165}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(143, 2, 18, '2905', 'Ruang Kelas 2905', 'classroom', 'available', 'Ruang kelas tengah paling selatan Lantai 9.', '{"type":"rect","x":355,"y":950,"w":220,"h":170}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(144, 2, 18, '2906', 'Ruang Kelas 2906', 'classroom', 'available', 'Ruang kelas sayap timur tengah Lantai 9.', '{"type":"rect","x":700,"y":345,"w":240,"h":350}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(145, 2, 18, '2907', 'Ruang Kelas 2907', 'classroom', 'available', 'Ruang kelas besar sayap timur selatan Lantai 9.', '{"type":"rect","x":700,"y":695,"w":240,"h":425}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(146, 2, 18, 'K2-9ST1', 'Tangga Utama Barat', 'staircase', 'available', 'Tangga akses vertikal sisi barat Lantai 9.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"sketch_label":"Tangga","approximate":true}'),
(147, 2, 19, 'K2-11L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Poros lift penumpang sisi barat laut Gedung.', '{"type":"rect","x":60,"y":60,"w":155,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(148, 2, 19, 'K2-11L2', 'Lift 2 (Tengah)', 'elevator', 'available', 'Poros lift penumpang kedua yang menghadap langsung ke selasar utara.', '{"type":"rect","x":295,"y":60,"w":145,"h":190}', '{"sketch_label":"Lift","approximate":true}'),
(149, 2, 19, 'K2-11T1', 'Toilet A', 'toilet', 'available', 'Toilet kompartemen barat.', '{"type":"rect","x":440,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(150, 2, 19, 'K2-11T2', 'Toilet B', 'toilet', 'available', 'Toilet kompartemen timur.', '{"type":"rect","x":550,"y":60,"w":110,"h":180}', '{"sketch_label":"Toilet","approximate":true}'),
(151, 2, 19, '21101', 'Ruang Kelas 21101', 'classroom', 'available', 'Ruang kelas pojok timur laut Lantai 11 berdasarkan sketsa tipikal 9–11 (ID sementara).', '{"type":"rect","x":700,"y":60,"w":240,"h":205}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(152, 2, 19, '21102', 'Ruang Kelas 21102', 'classroom', 'available', 'Ruang kelas besar sisi tengah atas Lantai 11 berdasarkan sketsa tipikal 9–11.', '{"type":"rect","x":355,"y":405,"w":260,"h":265}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(153, 2, 19, '21103', 'Ruang Kelas 21103', 'classroom', 'available', 'Ruang kelas tengah kedua dari atas Lantai 11.', '{"type":"rect","x":355,"y":670,"w":200,"h":115}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(154, 2, 19, '21104', 'Ruang Kelas 21104', 'classroom', 'available', 'Ruang kelas tengah ketiga dari atas Lantai 11.', '{"type":"rect","x":355,"y":785,"w":220,"h":165}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(155, 2, 19, '21105', 'Ruang Kelas 21105', 'classroom', 'available', 'Ruang kelas tengah paling selatan Lantai 11.', '{"type":"rect","x":355,"y":950,"w":220,"h":170}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(156, 2, 19, '21106', 'Ruang Kelas 21106', 'classroom', 'available', 'Ruang kelas sayap timur tengah Lantai 11.', '{"type":"rect","x":700,"y":345,"w":240,"h":350}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(157, 2, 19, '21107', 'Ruang Kelas 21107', 'classroom', 'available', 'Ruang kelas besar sayap timur selatan Lantai 11.', '{"type":"rect","x":700,"y":695,"w":240,"h":425}', '{"sketch_label":"kelas","placeholder_id":true,"approximate":true}'),
(158, 2, 19, 'K2-11ST1', 'Tangga Utama Barat', 'staircase', 'available', 'Tangga akses vertikal sisi barat Lantai 11.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"sketch_label":"Tangga","approximate":true}'),
(159, 2, 20, 'K2-12L1', 'Lift 1 (Barat)', 'elevator', 'available', 'Poros lift penumpang utama sisi barat laut Lantai 12 menuju auditorium.', '{"type":"rect","x":60,"y":60,"w":145,"h":195}', '{"sketch_label":"Lift","approximate":true}'),
(160, 2, 20, 'K2-12L2', 'Lift 2 (Tengah)', 'elevator', 'available', 'Poros lift kedua menghadap selasar depan auditorium.', '{"type":"rect","x":255,"y":60,"w":135,"h":195}', '{"sketch_label":"Lift","approximate":true}'),
(161, 2, 20, 'K2-12T1', 'Toilet A (Lantai 12)', 'toilet', 'available', 'Area toilet sisi utara pertama di sebelah lobi lift lantai auditorium.', '{"type":"rect","x":390,"y":60,"w":275,"h":195}', '{"sketch_label":"Toilet","approximate":true}'),
(162, 2, 20, 'K2-12T2', 'Toilet B (Lantai 12)', 'toilet', 'available', 'Area toilet sisi timur laut lantai auditorium.', '{"type":"rect","x":665,"y":60,"w":275,"h":195}', '{"sketch_label":"Toilet","approximate":true}'),
(163, 2, 20, 'K2-1201', 'Auditorium Utama Gedung 2', 'auditorium', 'available', 'Ruang Auditorium utama Kampus K Gedung 2 Lantai 12 sesuai sketsa referensi Lantai 12.', '{"type":"rect","x":390,"y":325,"w":550,"h":550}', '{"sketch_label":"Auditorium","approximate":true}'),
(164, 2, 20, 'K2-1202', 'Ruang Belakang / Persiapan Auditorium', 'utility', 'unknown', 'Zona selatan Auditorium yang dipisahkan dinding horizontal pada sketsa Lantai 12.', '{"type":"rect","x":390,"y":875,"w":550,"h":265}', '{"sketch_label":"Area bawah Auditorium","placeholder_id":true,"approximate":true}'),
(165, 2, 20, 'K2-12ST1', 'Tangga Utama Barat', 'staircase', 'available', 'Tangga sirkulasi sisi barat Lantai 12 menuju selasar pra-acara Auditorium.', '{"type":"rect","x":60,"y":430,"w":195,"h":135}', '{"sketch_label":"Tangga","approximate":true}'),
(166, 2, 20, 'K2-12FOY', 'Selasar Foyer Auditorium', 'corridor', 'available', 'Area tunggu / foyer terbuka sisi barat depan Auditorium Lantai 12.', '{"type":"rect","x":60,"y":565,"w":330,"h":575}', '{"sketch_label":"Selasar","approximate":true}');

