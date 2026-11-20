# TitikTemu ✦ Sistem Informasi Barang Hilang & Temuan Kampus

> **"Find What's Lost. Return What's Found."**  
> Platform terpusat arsip digital pelaporan, pencarian, dan verifikasi klaim kepemilikan barang hilang serta barang temuan di lingkungan civitas akademika kampus.

[![PHP Native](https://img.shields.io/badge/PHP-8.2%20%7C%208.3-777bb4?logo=php&logoColor=white)](https://php.net)
[![Database](https://img.shields.io/badge/Database-MySQL%20%7C%20MariaDB%20(3NF)-4479a1?logo=mysql&logoColor=white)](https://mysql.com)
[![Testing](https://img.shields.io/badge/Tests-17%2F17%20PASS%20(100%25)-137333)](docs/TESTING.md)
[![Design](https://img.shields.io/badge/Design-Campus%20Archive%20(Anti--AI--Slop)-234a3c)](docs/SYSTEM_DESIGN.md)

---

## 📌 Ringkasan Proyek
TitikTemu dirancang untuk memecahkan persoalan klasik di lingkungan kampus di mana informasi barang tercecer sering kali tersebar di grup percakapan WhatsApp atau media sosial informal dan cepat tertimbun. TitikTemu menyediakan wadah pengindeksan terstruktur, pencarian berbasis kamus sinonim lokal, serta mekanisme verifikasi klaim kepemilikan formal yang diawasi oleh Administrator kampus.

Proyek ini dibangun secara mandiri untuk memenuhi seluruh kriteria akademik mata kuliah **Pemrograman Berbasis Web** dengan penekanan pada:
1. **Kualitas UI/UX:** Arahan artistik *Campus Archive / Editorial Utility* dengan palet warna natural (*paper, forest, terracotta*), tipografi berkontras (*Instrument Serif & Manrope*), dan komponen bebas pola AI generic.
2. **CRUD Terintegrasi:** Seluruh operasi Create, Read, Update, dan Delete terhubung nyata ke database MySQL melalui PDO Prepared Statements.
3. **Normalisasi Basis Data:** Desain skema relasional yang memenuhi Third Normal Form (3NF) lengkap dengan kunci primer, kunci asing, dan transaksi atomik.
4. **Keamanan Standar Industri:** Hashing sandi BCrypt, regenerasi sesi aman, proteksi serangan CSRF timing-safe, output escaping, dan validasi berkas MIME di sisi server.
5. **Batasan Eksplisit:** **Zero External AI / No Machine Learning dependencies.** Seluruh pencarian dan rekomendasi menggunakan SQL konvensional deterministik.

---

## ✨ Fitur Utama Sistem

### 1. Modul Publik & Mahasiswa
- **Katalog Arsip Berpaginasi:** Menampilkan seluruh laporan barang hilang (*Lost*) dan barang temuan (*Found*) lengkap dengan galeri foto, kategori, tanggal kejadian, dan lokasi gedung.
- **Pencarian Multi-Filter & Sinonim:** Kolom pencarian cerdas yang memperluas kata kunci secara otomatis menggunakan kamus sinonim terkurasi (misal: mencari *"wallet"* otomatis menemukan *"dompet"*).
- **Formulir Laporan Dua Jalur:** Mahasiswa dapat melaporkan kehilangan atau penemuan barang, mengunggah hingga 4 foto pendukung, serta menyertakan catatan rahasia (*private details*) yang hanya dapat dibaca oleh pelapor dan admin.
- **Pengajuan Klaim Kepemilikan:** Mahasiswa dapat mengajukan klaim atas barang temuan dengan mendeskripsikan ciri khusus rahasia serta mengunggah dokumen/foto bukti sah (faktur, kartu garansi, dus, atau foto identitas).
- **Dashboard Pengguna Mandiri:** Memantau laporan barang hilang, laporan temuan, riwayat klaim, serta audit perubahan status.

### 2. Modul Kontrol Administrator
- **Pusat Kontrol Metrik:** Dashboard operasional menampilkan statistik real-time laporan aktif, klaim menunggu tindakan, dan barang yang berhasil dikembalikan.
- **Verifikasi Klaim Komparatif:** Panel khusus membandingkan ciri rahasia dari pelapor dengan pembuktian pemohon klaim sebelum memutuskan **Setujui** (*Approve*) atau **Tolak** (*Reject*).
- **Transaksi Atomik Otomatis:** Saat klaim disetujui, sistem di dalam satu transaksi database otomatis mengubah status barang temuan ke *returned*, menolak klaim lain yang bersaing, dan menandai laporan kehilangan terkait sebagai *resolved*.
- **Kelola Kategori & Lokasi Kampus:** CRUD master referensi dengan perlindungan integritas referensial (kategori/lokasi yang sedang digunakan dilarang dihapus).
- **Audit Trail Permanen:** Log permanen (`status_histories`) yang merekam setiap transisi status barang, aktor pelaksana, dan waktu kejadian.

---

## 🛠️ Tech Stack & Batasan Sistem

| Komponen | Teknologi yang Digunakan |
|---|---|
| **Backend** | PHP Native 8.2 / 8.3 (Modular Architecture) |
| **Database** | MySQL 8.0+ / MariaDB 10.4+ (InnoDB, UTF-8 mb4) |
| **Database Access** | PDO (PHP Data Objects) Prepared Statements |
| **Frontend Layout** | Semantic HTML5 & Custom CSS3 Tokens |
| **Tipografi** | *Instrument Serif* (Display) & *Manrope* (Interface) |
| **Interaktivitas** | Vanilla JavaScript (ES6+, No Framework) |
| **Server Web** | Apache HTTP Server (XAMPP / Laragon) |
| **Autentikasi** | PHP Session (`HttpOnly`, `SameSite=Lax`, `session_regenerate_id`) |

---

## 🚀 Panduan Instalasi & Eksekusi Lokal

### 1. Kebutuhan Lingkungan (Prerequisites)
Pastikan komputer penguji telah terpasang salah satu lingkungan web server lokal berikut:
- **Laragon** (PHP 8.2/8.3, MySQL 8.0+) **[Rekomendasi]**
- **XAMPP** (PHP 8.2+, MySQL/MariaDB)

### 2. Penempatan Folder Proyek
Salin atau letakkan folder `TitikTemu` ke dalam root web server Anda:
- Pada **Laragon**: `C:\laragon\www\TitikTemu` (atau biarkan di `D:\PROJECT\TitikTemu` dan buat virtual host / link)
- Pada **XAMPP**: `C:\xampp\htdocs\TitikTemu`

### 3. Impor Basis Data
1. Buka browser dan akses **phpMyAdmin** (`http://localhost/phpmyadmin/`).
2. Buat basis data baru dengan nama:  
   `titiktemu_db`  
   *(Collation: `utf8mb4_unicode_ci`)*
3. Pilih tab **Import**, lalu pilih berkas master SQL yang telah disediakan:  
   `database/titiktemu.sql`
4. Klik tombol **Go / Kirim**. Skema tabel, relasi foreign key, kamus sinonim, dan data dummy lengkap akan diimpor secara otomatis.

### 4. Konfigurasi Koneksi (Opsional)
Periksa berkas konfigurasi `config/database.php`. Konfigurasi default sudah disesuaikan dengan setelan standar XAMPP/Laragon lokal:
```php
return [
    'host'      => '127.0.0.1',
    'port'      => 3306,
    'database'  => 'titiktemu_db',
    'username'  => 'root',
    'password'  => '', // Kosongkan jika XAMPP / Laragon default tanpa sandi
    'charset'   => 'utf8mb4',
];
```

### 5. Menjalankan Website
Buka browser modern (Google Chrome, Firefox, Edge) dan akses URL:
```text
http://localhost/TitikTemu/public/
```
*Atau jika menggunakan built-in PHP server:*
```bash
cd D:\PROJECT\TitikTemu
php -S localhost:8000 -t public
# Lalu buka: http://localhost:8000
```

---

## 🔑 Akun Demo Pengujian (Demo Credentials)

Gunakan kredensial berikut untuk menguji berbagai tingkatan peran pengguna:

### Akun Administrator (Akses Penuh Moderasi & Verifikasi Klaim)
- **URL Admin:** `http://localhost/TitikTemu/public/admin/index.php`
- **Email:** `admin@titiktemu.test`
- **Kata Sandi:** `admin123`

### Akun Mahasiswa (Pelapor & Pemohon Klaim)
- **URL Dashboard:** `http://localhost/TitikTemu/public/dashboard.php`
- **Email Mahasiswa 1:** `student@titiktemu.test` | Sandi: `student123` *(Nama: Muhammad Fadhlur)*
- **Email Mahasiswa 2:** `budi@titiktemu.test` | Sandi: `budi123` *(Nama: Budi Santoso)*
- **Email Mahasiswa 3:** `siti@titiktemu.test` | Sandi: `siti123` *(Nama: Siti Nurhaliza)*

---

## 🧪 Pengujian Otomatis (Automated Testing)

Sistem dilengkapi suite pengujian otomatis yang mengevaluasi 17 skenario fungsional dan keamanan (registrasi, login, logout, CRUD, CSRF, transaksi klaim atomik, proteksi ciri rahasia, dan integritas referensial).

Untuk menjalankan pengujian secara lokal:
```bash
php tests/run_tests.php
```
**Hasil Evaluasi:** `17 Passed, 0 Failed (100% Success Rate)`. Laporan pengujian detail tersedia di [`docs/TESTING.md`](docs/TESTING.md).

---

## 📁 Struktur Direktori Proyek

```text
TitikTemu/
├── app/
│   ├── Core/               # Engine: Database, Session, Auth, CSRF, Validator, View
│   ├── Controllers/        # Home, Browse, Item, Auth, Report, Claim, Dashboard, Admin
│   ├── Models/             # User, Report, Category, Location, Claim, StatusHistory, Synonym
│   ├── Helpers/            # Helper global: url(), asset(), csrf_field(), auth(), format_date()
│   └── Views/
│       ├── layouts/        # main.php, auth.php, dashboard.php, admin.php
│       ├── components/     # navbar.php, footer.php, item-card.php, alert.php, pagination.php
│       ├── public/         # home.php, browse.php, item.php, 404.php
│       ├── auth/           # login.php, register.php
│       ├── student/        # dashboard.php, report-create.php, report-edit.php, claims.php
│       └── admin/          # overview.php, reports.php, claim-review.php, categories.php, users.php
├── config/                 # database.php & database.example.php
├── database/               # schema.sql, seed.sql, & master titiktemu.sql
├── docs/                   # REQUIREMENTS.md, SYSTEM_DESIGN.md, DATABASE_DESIGN.md, TESTING.md
│   ├── erd.mmd             # Mermaid ERD Diagram
│   ├── erd.svg             # Grafik Vektor Visual ERD
│   ├── LAPORAN_PROYEK.md   # Laporan Akademik Lengkap Format Markdown
│   ├── laporan-proyek.pdf  # Laporan Akademik Resmi Format PDF (A4 Standar)
│   └── wireframes/         # 7 Desain Tata Letak Wireframe SVG
├── public/                 # Document Root Web Server
│   ├── index.php, browse.php, item.php, login.php, register.php, dashboard.php...
│   ├── admin/              # index.php, reports.php, claims.php, categories.php, users.php...
│   └── assets/             # css/main.css, js/main.js, images/
├── scripts/                # seed_demo.php, generate_images.py, generate_pdf.py
├── storage/                # uploads/ (reports & claims), logs/app.log
├── tests/                  # run_tests.php (Automated Test Runner)
├── AGENT_NOTICE.md         # Pedoman Tata Kelola Agen & Batasan Sistem
├── progress.md             # Memori Sesi Kerja Permanen
└── project.md              # Master Spesifikasi Mandiri TitikTemu
```

---

## 📄 Dokumen Luaran Akademik (Academic Deliverables)
1. **Laporan Proyek PDF:** [`docs/laporan-proyek.pdf`](docs/laporan-proyek.pdf)
2. **Laporan Proyek Markdown:** [`docs/LAPORAN_PROYEK.md`](docs/LAPORAN_PROYEK.md)
3. **Database Importable SQL:** [`database/titiktemu.sql`](database/titiktemu.sql)
4. **Entity Relationship Diagram:** [`docs/erd.svg`](docs/erd.svg) dan [`docs/erd.mmd`](docs/erd.mmd)
5. **Dokumentasi Pengujian Black-Box:** [`docs/TESTING.md`](docs/TESTING.md)

---

## 👤 Pengembang Proyek
- **Nama:** Muhammad Fadhlur
- **Proyek:** Tugas Besar Mandiri Pemrograman Berbasis Web
- **Lisensi:** MIT License — Tahun Akademik 2026/2027
