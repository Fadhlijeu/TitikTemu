# TitikTemu — Database Design & Normalization
## Perancangan Basis Data Relasional & Pembuktian 3NF

**Nama Database:** `titiktemu_db`  
**Storage Engine:** InnoDB  
**Karakter Set:** `utf8mb4`  
**Collation:** `utf8mb4_unicode_ci`  

---

## 1. Normalisasi Basis Data (Normalization Analysis)

### A. Bentuk Normal Pertama (First Normal Form - 1NF)
**Syarat:** Setiap kolom menyimpan nilai atomik tunggal (tidak dapat dipecah lagi), tidak ada kelompok data yang berulang (*repeating groups*), dan setiap baris memiliki kunci utama (*Primary Key*).
- **Penerapan pada TitikTemu:**
  - Laporan barang dapat memiliki hingga 4 foto. Alih-alih menyimpan jalur file foto dalam satu kolom string yang dipisahkan tanda koma (`image_paths = "a.jpg,b.jpg"`), dibuat entitas tabel terpisah `report_images` di mana setiap baris mewakili tepat 1 file gambar atomik (`id`, `report_id`, `image_path`, `mime_type`, `size_bytes`).
  - Berkas bukti klaim juga didekomposisi ke tabel atomik `claim_evidences`.
  - Tidak ada data multi-nilai pada kolom mana pun.

### B. Bentuk Normal Kedua (Second Normal Form - 2NF)
**Syarat:** Memenuhi 1NF dan seluruh atribut bukan kunci (*non-prime attributes*) bergantung sepenuhnya secara fungsional pada Primary Key (*Fully Functionally Dependent*), tanpa ada ketergantungan parsial pada kunci komposit.
- **Penerapan pada TitikTemu:**
  - Setiap tabel menggunakan *surrogate primary key* tunggal (`id` Auto Increment).
  - Karena seluruh Primary Key berupa kunci tunggal (bukan komposit), maka secara otomatis tidak ada ketergantungan fungsional parsial.
  - Informasi pengguna, lokasi, dan kategori tidak dicampur ke dalam tabel `reports`, melainkan dipisahkan ke entitas masing-masing (`users`, `locations`, `categories`) dan dihubungkan via Foreign Key (`user_id`, `location_id`, `category_id`).

### C. Bentuk Normal Ketiga (Third Normal Form - 3NF)
**Syarat:** Memenuhi 2NF dan tidak ada ketergantungan transitif antar-atribut bukan kunci ($A \to B$ dan $B \to C$ di mana $A$ adalah PK).
- **Penerapan pada TitikTemu:**
  - Pada entitas laporan, nama gedung tidak disimpan di tabel `reports`. Tabel `reports` hanya mereferensikan `location_id`. Atribut `building` disimpan di tabel `locations`, sehingga ketergantungan transitif `report_id -> location_id -> building` berhasil dieliminasi.
  - Data pemohon klaim dan data verifikator klaim mengacu langsung ke `user_id` di tabel `users`. Tidak ada redundansi nama atau email pengguna yang disimpan ganda di tabel `claims`.
  - Jejak riwayat audit status dipisahkan ke entitas tersendiri `status_histories`.

---

## 2. Struktur Tabel & Skema Relasional

### 1. `users`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `full_name` | VARCHAR(100) NOT NULL | Nama lengkap pengguna |
| `email` | VARCHAR(150) NOT NULL UNIQUE | Alamat email kampus unik |
| `password_hash` | VARCHAR(255) NOT NULL | Hash kata sandi BCrypt |
| `role` | ENUM('student', 'admin') | Peran otorisasi sistem |
| `phone` | VARCHAR(20) DEFAULT NULL | Nomor telepon/WhatsApp |
| `is_active` | TINYINT(1) DEFAULT 1 | Status keaktifan akun |
| `created_at` | DATETIME | Waktu pendaftaran |
| `updated_at` | DATETIME | Waktu pembaruan profil |

### 2. `categories`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `name` | VARCHAR(100) NOT NULL UNIQUE | Nama kategori barang |
| `slug` | VARCHAR(100) NOT NULL UNIQUE | Slug identitas URL |
| `description` | TEXT DEFAULT NULL | Deskripsi cakupan kategori |
| `icon` | VARCHAR(50) DEFAULT 'package' | Nama ikon antarmuka |
| `created_at` | DATETIME | Waktu pencatatan |

### 3. `locations`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `name` | VARCHAR(120) NOT NULL UNIQUE | Nama ruangan / area spesifik |
| `building` | VARCHAR(100) NOT NULL | Nama gedung utama kampus |
| `description` | VARCHAR(255) DEFAULT NULL | Petunjuk lokasi tambahan |
| `created_at` | DATETIME | Waktu pembuatan master |

### 4. `reports`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `user_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`users.id`) |
| `category_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`categories.id`) |
| `location_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`locations.id`) |
| `report_type` | ENUM('lost', 'found') | Jenis laporan barang |
| `title` | VARCHAR(200) NOT NULL | Judul / nama barang |
| `description` | TEXT NOT NULL | Deskripsi detail fisik |
| `brand` | VARCHAR(80) DEFAULT NULL | Merek barang |
| `color` | VARCHAR(50) DEFAULT NULL | Warna utama barang |
| `private_details`| TEXT DEFAULT NULL | Ciri khusus rahasia |
| `event_date` | DATE NOT NULL | Tanggal kejadian hilang/temuan |
| `event_time` | TIME DEFAULT NULL | Waktu kejadian |
| `status` | ENUM(...) NOT NULL | Status siklus operasional barang |
| `reference_code` | VARCHAR(30) NOT NULL UNIQUE| Kode referensi publik unik (TT-YYYYMM-XXXX) |
| `created_at` | DATETIME | Waktu penerbitan laporan |
| `updated_at` | DATETIME | Waktu pembaruan |

### 5. `report_images`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `report_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`reports.id` ON DELETE CASCADE) |
| `image_path` | VARCHAR(255) NOT NULL | Path file dalam folder storage/uploads |
| `original_name`| VARCHAR(255) NOT NULL | Nama file asli saat diunggah |
| `mime_type` | VARCHAR(50) NOT NULL | Tipe konten MIME |
| `size_bytes` | INT UNSIGNED NOT NULL | Ukuran file dalam bytes |
| `sort_order` | TINYINT UNSIGNED DEFAULT 0 | Urutan penataan foto |
| `created_at` | DATETIME | Waktu unggah |

### 6. `claims`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `report_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`reports.id` ON DELETE CASCADE) |
| `claimant_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`users.id`) |
| `related_lost_report_id` | INT UNSIGNED NULL | **Foreign Key** (`reports.id` ON DELETE SET NULL) |
| `claim_message`| TEXT NOT NULL | Alasan pembuktian kepemilikan |
| `status` | ENUM('pending','approved','rejected','cancelled') | Status keputusan klaim |
| `reviewed_by` | INT UNSIGNED NULL | **Foreign Key** (`users.id` Admin) |
| `review_note` | TEXT DEFAULT NULL | Catatan keputusan verifikasi |
| `created_at` | DATETIME | Waktu pengajuan klaim |
| `reviewed_at` | DATETIME NULL | Waktu penyelesaian verifikasi |

### 7. `claim_evidences`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `claim_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`claims.id` ON DELETE CASCADE) |
| `file_path` | VARCHAR(255) NOT NULL | Path file bukti pendukung |
| `original_name`| VARCHAR(255) NOT NULL | Nama berkas asli |
| `mime_type` | VARCHAR(50) NOT NULL | Tipe dokumen |
| `size_bytes` | INT UNSIGNED NOT NULL | Ukuran berkas |
| `created_at` | DATETIME | Waktu unggah |

### 8. `status_histories`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `report_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`reports.id` ON DELETE CASCADE) |
| `actor_id` | INT UNSIGNED NOT NULL | **Foreign Key** (`users.id`) |
| `old_status` | VARCHAR(50) NOT NULL | Status sebelum perubahan |
| `new_status` | VARCHAR(50) NOT NULL | Status baru setelah perubahan |
| `note` | VARCHAR(255) NULL | Catatan alasan perubahan |
| `created_at` | DATETIME | Waktu pencatatan log |

### 9. `search_synonyms`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED AUTO_INCREMENT | **Primary Key** |
| `canonical_term`| VARCHAR(80) NOT NULL | Istilah baku (misal: dompet) |
| `alias_term` | VARCHAR(80) NOT NULL | Istilah alternatif (misal: wallet, purse) |

---

## 3. Diagram Hubungan Entitas (ERD)
Diagram lengkap tersedia dalam format Mermaid pada `docs/erd.mmd` dan file grafis visual `docs/erd.svg`.
Relasi foreign key didefinisikan dengan aksi integritas referensial yang tepat (`ON DELETE CASCADE` untuk data turunan seperti gambar dan bukti klaim; `ON DELETE RESTRICT` untuk relasi pengguna, kategori, dan lokasi utama).
