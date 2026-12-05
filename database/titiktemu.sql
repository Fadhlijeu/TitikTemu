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

-- 6. Claims & Peer-to-Peer Handovers Table
CREATE TABLE `claims` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `report_id` INT UNSIGNED NOT NULL,
  `claimant_id` INT UNSIGNED NOT NULL,
  `interaction_type` ENUM('claim', 'found_offer') NOT NULL DEFAULT 'claim',
  `related_lost_report_id` INT UNSIGNED DEFAULT NULL,
  `claim_message` TEXT NOT NULL,
  `status` ENUM('pending', 'handover_pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  `reporter_confirmed_at` DATETIME DEFAULT NULL,
  `claimant_confirmed_at` DATETIME DEFAULT NULL,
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

INSERT INTO `claims` (`id`, `report_id`, `claimant_id`, `interaction_type`, `related_lost_report_id`, `claim_message`, `status`, `reporter_confirmed_at`, `claimant_confirmed_at`, `reviewed_by`, `review_note`, `created_at`, `reviewed_at`) VALUES
(1, 4, 3, 'claim', NULL, 'Kunci tersebut milik saya yang terjatuh saat main basket. Gantungan kulit memiliki inisial B.S. singkatan dari Budi Santoso.', 'approved', '2026-11-16 09:00:00', '2026-11-16 09:00:00', 2, 'Ciri inisial gantungan dan bentuk remote cocok saat serah terima langsung antar mahasiswa.', '2026-11-15 18:30:00', '2026-11-16 09:00:00'),
(2, 5, 2, 'claim', NULL, 'Ini KTM saya yang tertinggal setelah kuliah Rekayasa Perangkat Lunak. Nama dan foto sangat jelas cocok dengan identitas akun saya.', 'approved', '2026-11-16 11:30:00', '2026-11-16 11:30:00', 3, 'Verifikasi ciri kartu cocok saat serah terima langsung antar mahasiswa.', '2026-11-16 11:00:00', '2026-11-16 11:30:00'),
(3, 3, 2, 'claim', NULL, 'Laptop ASUS tersebut milik saya yang tertinggal saat praktikum. Saya bisa sebutkan password login dan aplikasi yang terpasang di dalamnya.', 'pending', NULL, NULL, NULL, NULL, '2026-11-19 14:00:00', NULL);

INSERT INTO `claim_evidences` (`id`, `claim_id`, `file_path`, `original_name`, `mime_type`, `size_bytes`, `created_at`) VALUES
(1, 1, 'assets/images/demo_evidence.svg', 'foto_kunci_cadangan.svg', 'image/svg+xml', 9500, '2026-11-15 18:35:00'),
(2, 2, 'assets/images/demo_evidence.svg', 'bukti_kepemilikan_kartu.svg', 'image/svg+xml', 8700, '2026-11-16 11:05:00'),
(3, 3, 'assets/images/demo_evidence.svg', 'kartu_garansi_asus.svg', 'image/svg+xml', 12400, '2026-11-19 14:05:00');

INSERT INTO `status_histories` (`id`, `report_id`, `actor_id`, `old_status`, `new_status`, `note`, `created_at`) VALUES
(1, 1, 3, 'draft', 'published', 'Laporan barang temuan langsung dipublikasikan oleh sistem', '2026-11-18 13:30:00'),
(2, 2, 2, 'draft', 'published', 'Laporan barang hilang dipublikasikan', '2026-11-17 16:30:00'),
(3, 3, 4, 'draft', 'published', 'Laporan barang temuan dipublikasikan', '2026-11-19 12:00:00'),
(4, 3, 2, 'published', 'claim_pending', 'Klaim diajukan oleh Muhammad Fadhlur', '2026-11-19 14:00:00'),
(5, 4, 2, 'draft', 'published', 'Laporan barang temuan dipublikasikan', '2026-11-15 17:45:00'),
(6, 4, 3, 'published', 'claim_pending', 'Klaim diajukan oleh Budi Santoso', '2026-11-15 18:30:00'),
(7, 4, 2, 'claim_pending', 'returned', 'Serah terima dikonfirmasi langsung antara penemu dan pemilik', '2026-11-16 09:00:00'),
(8, 5, 3, 'draft', 'published', 'Laporan barang temuan dipublikasikan', '2026-11-16 10:30:00'),
(9, 5, 2, 'published', 'claim_pending', 'Klaim diajukan oleh Muhammad Fadhlur', '2026-11-16 11:00:00'),
(10, 5, 3, 'claim_pending', 'resolved', 'Serah terima KTM diverifikasi langsung antar mahasiswa', '2026-11-16 11:30:00'),
(11, 8, 2, 'draft', 'pending_review', 'Laporan memerlukan moderasi admin karena informasi terbatas', '2026-11-20 14:45:00');
