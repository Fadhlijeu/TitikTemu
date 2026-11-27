# TitikTemu ✦ Sistem Informasi Manajemen Barang Hilang & Temuan Kampus

> **"Find What's Lost. Return What's Found."**  
> Platform terpusat pengelolaan, pencarian, dan verifikasi klaim kepemilikan barang hilang serta temuan di lingkungan sivitas akademika kampus dengan antarmuka **Dashboard-First** modern.

[![PHP Native](https://img.shields.io/badge/PHP-8.2%20%7C%208.3-777bb4?logo=php&logoColor=white)](https://php.net)
[![Database](https://img.shields.io/badge/Database-MySQL%20%7C%20MariaDB%20(3NF)-4479a1?logo=mysql&logoColor=white)](https://mysql.com)
[![UI Framework](https://img.shields.io/badge/UI-CoreUI%205%20%2B%20Bootstrap%205-321fdb?logo=bootstrap&logoColor=white)](https://coreui.io)
[![Testing](https://img.shields.io/badge/Tests-17%2F17%20PASS%20(100%25)-137333)](docs/TESTING.md)
[![License](https://img.shields.io/badge/License-MIT-green)](docs/THIRD_PARTY_NOTICES.md)

---

## 📌 Ringkasan Proyek
TitikTemu dirancang untuk memecahkan persoalan klasik di lingkungan kampus di mana informasi barang tercecer sering kali tersebar di grup percakapan WhatsApp atau media sosial informal dan cepat tertimbun. TitikTemu menyediakan wadah pengindeksan terstruktur, pencarian berbasis kamus sinonim lokal, serta mekanisme verifikasi klaim kepemilikan formal yang diawasi oleh Administrator kampus.

Sistem ini mengadopsi antarmuka **Dashboard-First** berbasis **CoreUI Free Bootstrap Admin Template** (v5.6.0, MIT License) dengan penekanan pada:
1. **Antarmuka Aplikasi Terstruktur (Application Shell):** Sidebar responsif (fixed di desktop, off-canvas drawer di mobile) + Topbar dengan breadcrumbs & live search + Content Workspace terstruktur.
2. **Dashboard Operasional Berbasis Data Riil:** Halaman utama menampilkan metrik statistik riil dari database MySQL, filter pencarian cepat, tabel laporan terbaru, dan audit trail log aktivitas terkini (tanpa banner promosi atau filler text pemasaran).
3. **Tiga Peran Navigasi Dinamis:**
   - **Pengunjung Publik:** Operational Overview, Telusuri Arsip Barang, Peta Kampus 3D & Denah Lantai (Gunadarma Kampus K), Buat Laporan Cepat, Masuk/Daftar.
   - **Mahasiswa Terdaftar (Student):** Dashboard Pribadi, Form Lapor Hilang/Temuan dengan ciri rahasia, Riwayat Pengajuan Klaim, Pengaturan Profil.
   - **Administrator Kampus:** Pusat Kontrol Metrik, Manajemen Seluruh Laporan, Verifikasi Klaim Komparatif, Master Kategori, Master Lokasi Gedung, Pengguna, dan Audit Trail Permanen.
4. **Peta Kampus 3D & Denah 2D Data-Driven ([docs/CAMPUS_MAP_ARCHITECTURE.md](docs/CAMPUS_MAP_ARCHITECTURE.md)):** Visualisasi **Three.js (lokal tanpa CDN runtime)** Gedung 2 Universitas Gunadarma Kampus K berbentuk L-terbalik 12 lantai beserta jembatan penghubung Lantai 3 & 6, mode *Exploded View*, kompas orientasi, **denah SVG 2D interaktif** lengkap (*Void Atrium* Lantai 2, `Sekdos` + `Perpus` + `Praktikum` + `Musholla` Lantai 3, tata kelas seragam 5 Barat / 4 Timur Lantai 4–11, serta `Auditorium + Panggung` Lantai 12), dan seleksi ruangan instan tanpa reload halaman.
5. **CRUD Terintegrasi & Transaksi Atomik:** Persetujuan klaim kepemilikan mengeksekusi perubahan multi-tabel dalam satu transaksi database PDO atomik.
6. **Zero External AI / ML APIs:** Seluruh pencarian dan rekomendasi sinonim dieksekusi secara deterministik menggunakan SQL murni.

---

## 🖼️ Tangkapan Layar Antarmuka (Runtime UI Review)

Tangkapan layar asli yang diambil secara otomatis menggunakan browser automation Playwright (`scripts/capture_ui_review.py`) tersimpan di folder `docs/ui-review/`:

| Tampilan | Desktop (1440×900) | Mobile (390×844) |
|---|---|---|
| **Public Operational Overview** | `docs/ui-review/landing_desktop.png` | `docs/ui-review/landing_mobile.png` |
| **Katalog Arsip Barang** | `docs/ui-review/browse_desktop.png` | `docs/ui-review/browse_mobile.png` |
| **Detail Barang & Spesifikasi** | — | `docs/ui-review/item_detail_mobile.png` |
| **Dashboard Mahasiswa (Student)** | `docs/ui-review/student_dashboard_desktop.png` | `docs/ui-review/student_dashboard_mobile.png` |
| **Pusat Kontrol Administrator** | `docs/ui-review/admin_overview_desktop.png` | `docs/ui-review/admin_overview_mobile.png` |
| **Verifikasi Bukti Klaim** | `docs/ui-review/claim_review_desktop.png` | `docs/ui-review/claim_review_mobile.png` |

---

## 🛠️ Tech Stack & Dependensi Lokal

| Komponen | Spesifikasi Teknis |
|---|---|
| **Backend** | PHP Native 8.2 / 8.3 (Modular Architecture, Object-Oriented) |
| **Database** | MySQL 8.0+ / MariaDB 10.4+ (InnoDB, UTF-8 mb4, 3NF Normalized) |
| **Database Access** | PDO (PHP Data Objects) Prepared Statements |
| **UI Framework** | CoreUI Free Bootstrap Admin Template 5.6.0 (Bootstrap 5.3 + CoreUI Components) |
| **3D & Peta Indoor** | Three.js r147 (`public/assets/vendor/three/`) + Engine Denah SVG Interaktif |
| **Vendor Assets** | Tersimpan mandiri di `public/assets/vendor/` (Zero Node server at runtime) |
| **Autentikasi** | PHP Session (`HttpOnly`, `SameSite=Lax`, `session_regenerate_id`, BCrypt hashing) |
| **Keamanan** | Proteksi CSRF timing-safe token, validasi MIME upload, HTML escaping output |

---

## 🚀 Panduan Instalasi & Eksekusi Lokal

### 1. Kebutuhan Lingkungan (Prerequisites)
Pastikan komputer penguji telah terpasang salah satu lingkungan web server lokal berikut:
- **Laragon** (PHP 8.2/8.3, MySQL 8.0+) **[Rekomendasi]**
- **XAMPP** (PHP 8.2+, MySQL/MariaDB)

### 2. Penempatan Folder Proyek
Salin atau letakkan folder `TitikTemu` ke dalam direktori root server:
- **Laragon**: `C:\laragon\www\TitikTemu` (atau virtual host)
- **XAMPP**: `C:\xampp\htdocs\TitikTemu`

### 3. Impor Basis Data
1. Buka browser dan akses **phpMyAdmin** (`http://localhost/phpmyadmin/`).
2. Buat basis data baru: `titiktemu_db` *(Collation: `utf8mb4_unicode_ci`)*.
3. Buka tab **Import**, pilih file: `database/titiktemu.sql`.
4. Klik **Go / Kirim** untuk mengimpor seluruh tabel, relasi foreign key, kamus sinonim, dan data demo.

### 4. Menjalankan Website
Akses melalui peramban:
```text
http://localhost/TitikTemu/public/
```
*Atau menggunakan PHP CLI Server:*
```bash
cd D:\PROJECT\TitikTemu
php -S localhost:8000 -t public
```

---

## 🔑 Akun Demo Pengujian

| Peran (Role) | Email | Sandi | Hak Akses Utama |
|---|---|---|---|
| **Administrator** | `admin@titiktemu.test` | `admin123` | Akses penuh dashboard `/admin/`, moderasi laporan, verifikasi klaim, kelola kategori/lokasi, audit log |
| **Mahasiswa (Student)** | `student@titiktemu.test` | `student123` | Akses `/dashboard/`, lapor barang hilang/temuan, upload foto, ajukan klaim barang temuan |

---

## 🧪 Eksekusi Pengujian Otomatis

TitikTemu dilengkapi dengan suite pengujian integrasi otomatis (`38` unit/integrasi + `17` skenario E2E HTTP + audit visual Playwright):
```bash
php tests/run_tests.php
```
**Hasil:** 38 Passed, 0 Failed (100% Success Rate).

---

## 📜 Lisensi & Pemberitahuan Pihak Ketiga
Aplikasi ini memanfaatkan aset open-source CoreUI Free Bootstrap Admin Template (v5.6.0) dan Bootstrap 5 di bawah lisensi MIT. Salinan lengkap pemberitahuan lisensi tercantum pada [docs/THIRD_PARTY_NOTICES.md](docs/THIRD_PARTY_NOTICES.md).
