# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Mahasiswa & Sivitas Akademika**: Pengguna yang kehilangan barang pribadi di area kampus atau menemukan barang tercecer lalu ingin melaporkannya secara tepercaya dan menautkan bukti kepemilikan.
- **Administrator Posko Kampus**: Petugas moderasi yang memverifikasi laporan publik, mengevaluasi bukti klaim kepemilikan (mencocokkan ciri khusus rahasia penemu dengan penjelasan pemohon), dan mencatat serah terima fisik barang.

## Product Purpose

**TitikTemu** adalah sistem informasi manajemen dan rekonsiliasi barang hilang-temuan kampus berbasis PHP 8.3 dan MySQL 3NF yang mengembalikan barang ke pemilik sah secara cepat, teraudit, dan aman dari klaim palsu.

## Positioning

Setiap laporan barang temuan dilengkapi medan *ciri khusus rahasia* (`private_details`) yang sengaja disembunyikan dari katalog publik dan hanya dapat dilihat oleh pembuat laporan serta administrator, lalu dipadukan mesin pencocokan deterministik internal (`ItemMatcher`) tanpa ketergantungan AI eksternal dan transaksi klaim atomik.

## Operating Context

- Berjalan pada portal web kampus responsif (`320px–1440px+`), meliputi portal penemuan publik (`/` & `/browse.php`), halaman detail & galeri (`/item.php`), autentikasi akun kampus (`/login.php`, `/register.php`), ruang kerja mahasiswa (`/dashboard.php`, `/report-create.php`, `/report-edit.php`, `/claim-create.php`, `/claims.php`, `/profile.php`), dan pusat kontrol admin (`/admin/*`).
- Transaksi verifikasi memaksa alur atomik: saat satu klaim disetujui, status barang temuan berubah menjadi `returned`, laporan kehilangan tertaut milik pengaju menjadi `resolved`, klaim bersaing lain otomatis `rejected`, dan notifikasi serta riwayat status (`status_histories`) tercatat permanen.

## Capabilities and Constraints

- Backend PHP Native 8.3 + PDO MySQL 3NF (10 tabel termasuk `notifications`), CSRF timing-safe, `UploadStorage` ketat (blokir SVG upload XSS, verifikasi MIME & konten PNG/JPG/WebP/PDF), serta RBAC strict antara tamu, mahasiswa, dan admin.
- Seluruh lapisan fungsional, URL endpoint, nama input `<form>`, dan kontrak DOM hook pengujian (`tests/run_tests.php`, `tests/e2e/run_e2e.py`, `scripts/capture_ui_review.py`) harus tetap utuh saat rombak desain antarmuka.

## Brand Commitments

- Nama resmi produk: **TitikTemu**.
- Gaya visual baru mengadopsi arahan referensi yang ditetapkan pengguna: **Mixed-Media Tactile Collage & Photographic Mosaic** (*layered atmospheric horizon sky + halftone landscape/architecture backdrop + potongan foto objek barang nyata transparan PNG cutout + grid mozaik asimetris*), menggunakan foto produk nyata hasil kurasi dan pemisahan latar belakang (tanpa ilustrasi AI).

## Evidence on Hand

- 10 laporan barang demo dan histori klaim aktual di database `titiktemu_db` (`database/seed.sql`, `database/titiktemu.sql`).
- Akun uji operasional: `admin@titiktemu.test`, `student@titiktemu.test`, `budi@titiktemu.test`, `siti@titiktemu.test`.

## Product Principles

1. **Penemuan Barang Instan Tanpa Hiasan Berlebih**: Pengunjung publik dapat mencari dan memindai laporan hilang-temuan nyata segera setelah halaman dibuka.
2. **Kepercayaan Berbasis Bukti Rahasia**: Desain visual menonjolkan kejelasan informasi barang, lokasi posko, dan perlindungan ciri rahasia tanpa mengaburkan konteks klaim.
3. **Kejelasan Operasional di Ruang Kerja**: Halaman kerja mahasiswa dan admin memprioritaskan ketertiban data, kontras tinggi, status eksplisit 8-state, dan efisiensi tugas berulang.
4. **Kejujuran Visual Material**: Objek fisik ditampilkan lewat foto nyata berlatar bersih (*real cutouts*), bukan ikon vektor generik atau citra buatan AI.
