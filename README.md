# TitikTemu

> **Platform Manajemen Barang Hilang & Temuan Kampus** — Pengindeksan terstruktur, rekomendasi pencocokan berbasis sinonim, perlindungan ciri rahasia, serta serah terima langsung antar mahasiswa (*Peer-to-Peer Dual Confirmation*).

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-InnoDB%203NF-4479A1?style=flat-square&logo=mysql&logoColor=white)
![UI](https://img.shields.io/badge/UI-CoreUI%205%20%2B%20Bootstrap%205-2563EB?style=flat-square&logo=bootstrap&logoColor=white)
![Deploy](https://img.shields.io/badge/Deploy-Docker%20%2F%20Railway-0F172A?style=flat-square&logo=docker&logoColor=white)

---

## Overview

**TitikTemu** memusatkan pelaporan dan penelusuran barang hilang/temuan di lingkungan kampus dalam satu portal terstruktur berbasis **MySQL 3NF**. Setiap laporan memisahkan atribut publik dari **ciri khusus rahasia (`private_details`)** agar proses verifikasi kepemilikan maupun serah terima berlangsung akurat dan langsung antar mahasiswa (*P2P Dual Confirmation*).

| Peran Pengguna | Ruang Lingkup Fitur |
|---|---|
| **Publik** | Statistik aktif real-time, mozaik laporan terbaru, katalog dengan kamus sinonim & filter kategori/lokasi, detail barang + rekomendasi pencocokan, serta arsip historis bertanda *Sudah Dikembalikan*. |
| **Mahasiswa** | Formulir lapor kehilangan/temuan (+ unggah foto & brankas ciri rahasia), pengajuan *Klaim Milik* atau *Info Temuan* beserta lampiran bukti, serta persetujuan dan konfirmasi ganda serah terima. |
| **Administrator** | Pusat kontrol metrik & audit trail, moderasi laporan opsional, pengawasan pengajuan klaim aktif, serta pengelolaan master kategori, lokasi kampus, dan akun pengguna dengan paginasi. |

---

## Tampilan Halaman Website (Full-Page HD)

Seluruh tangkapan layar penuh beresolusi **2880px** (klik gambar untuk memperbesar ke ukuran penuh):

| Beranda Publik (Landing & Mozaik) | Dashboard Mahasiswa |
| :---: | :---: |
| ![Beranda Publik](.github/assets/01-landing-hd.png) | ![Dashboard Mahasiswa](.github/assets/05-dashboard-mahasiswa-hd.png) |
| **Katalog Arsip & Pencarian** | **Formulir Lapor Kehilangan / Temuan** |
| ![Katalog Arsip](.github/assets/02-katalog-hd.png) | ![Formulir Lapor Barang](.github/assets/04-lapor-barang-hd.png) |
| **Detail Barang & Rekomendasi Pencocokan** | **Pusat Kontrol Administrator** |
| ![Detail Item](.github/assets/03-detail-item-hd.png) | ![Dashboard Admin](.github/assets/06-dashboard-admin-hd.png) |

---

## Skema Basis Data (ERD 3NF) & Alur Serah Terima

Skema terdiri dari **10 tabel InnoDB** (`utf8mb4_unicode_ci`) yang ternormalisasi hingga 3NF untuk menjaga integritas relasi, pemisahan lampiran gambar/bukti, jejak audit status, kamus sinonim SQL, serta notifikasi dua arah.

![Skema ERD 3NF dan Alur P2P TitikTemu](.github/assets/07-erd-3nf-hd.png)

---

## Isi Repository & Ringkasan Teknis

| Komponen | Cakupan & Implementasi |
|---|---|
| `app/Controllers/` | Handler per domain: `Home`, `Browse`, `Item`, `Report`, `Claim`, `Dashboard`, `Admin`, `Auth`. |
| `app/Core/` | `Database` PDO + auto-migrasi skema, `Auth`, `Session` (`HttpOnly`, `SameSite=Lax`), `CSRF` (`hash_equals`), `Request`, `Validator`, `View`, `UploadStorage`. |
| `app/Models/` & `app/Services/` | Model transaksi atomik (`Report`, `Claim`, `User`, `Category`, `Location`, `Notification`, `StatusHistory`, `SearchSynonym`) dan mesin pembobot `ItemMatcher`. |
| `app/Views/` | Antarmuka CoreUI 5.6 + Bootstrap 5 (`public/`, `student/`, `admin/`, `auth/`, `components/`, `layouts/`). |
| `config/` | Konfigurasi koneksi DB berbasis environment variable (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). |
| `database/` & `docker/` | Skema 3NF (`schema.sql`, `seed.sql`, `titiktemu.sql`, `migrations/`) serta container PHP 8.3 + `pdo_mysql` & auto-init DB (`Dockerfile`, `init-db.php`). |
| `public/` | Document root web app, endpoint aksi POST, seluruh aset lokal (`assets/` CSS/JS/font/visual tanpa CDN), serta panel `/admin/`. |
