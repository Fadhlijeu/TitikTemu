# TitikTemu

> **Platform Manajemen Barang Hilang & Temuan Kampus** — Pengindeksan terstruktur, rekomendasi pencocokan berbasis sinonim, perlindungan ciri rahasia, serta serah terima langsung antar mahasiswa (*Peer-to-Peer Dual Confirmation*).

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-InnoDB%203NF-4479A1?style=flat-square&logo=mysql&logoColor=white)
![UI](https://img.shields.io/badge/UI-CoreUI%205%20%2B%20Bootstrap%205-2563EB?style=flat-square&logo=bootstrap&logoColor=white)
![Deploy](https://img.shields.io/badge/Deploy-Docker%20%2F%20Railway-0F172A?style=flat-square&logo=docker&logoColor=white)
[![Laporan Proyek](https://img.shields.io/badge/Dokumentasi-Laporan%20Proyek%20(PDF)-DC2626?style=flat-square&logo=adobeacrobatreader&logoColor=white)](laporan_proyek.pdf)

> 📄 **Dokumentasi Lengkap Proyek:** Baca laporan lengkap SDLC, perancangan antarmuka, skema basis data, implementasi, serta hasil pengujian Black-Box pada [**`laporan_proyek.pdf`**](laporan_proyek.pdf).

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

## Struktur Proyek & Fungsi Direktori

```text
TitikTemu/
├── app/                                       # Inti logika aplikasi (MVC Native OOP)
│   ├── Controllers/                           # Handler request per modul (Home, Browse, Item, Report, Claim, Dashboard, Admin, Auth)
│   ├── Core/                                  # Pondasi sistem: Database PDO, Auth, Session, CSRF, Request, Validator, View, UploadStorage
│   ├── Helpers/
│   │   └── helpers.php                        # Fungsi bantu global: escaping HTML, URL/asset resolver, format tanggal, status badge
│   ├── Models/                                # Query & transaksi atomik 10 tabel (Report, Claim, User, Category, Location, Notification, dll.)
│   ├── Services/
│   │   └── ItemMatcher.php                    # Mesin pembobot rekomendasi pencocokan barang hilang & temuan
│   └── Views/                                 # Templat antarmuka HTML (CoreUI 5 + Bootstrap 5)
│       ├── admin/                             # Tampilan panel kontrol administrator
│       ├── auth/                              # Halaman login & registrasi mahasiswa
│       ├── components/                        # Komponen UI reusable (navbar, item-card, handover-card, pagination, alert)
│       ├── layouts/                           # Kerangka halaman utama, dasbor mahasiswa, admin, dan autentikasi
│       ├── public/                            # Halaman publik: beranda, katalog, detail item, dan halaman 404
│       └── student/                           # Dasbor mahasiswa, formulir lapor/edit, pengajuan klaim, serah terima, profil
├── config/                                    # Konfigurasi koneksi basis data MySQL
│   ├── database.example.php                   # Templat contoh konfigurasi koneksi
│   └── database.php                           # Konfigurasi aktif berbasis variabel lingkungan (DB_*) dengan fallback lokal
├── database/                                  # Skema, data awal, dan migrasi basis data
│   ├── migrations/
│   │   └── 20261205_p2p_handover_rebuild.sql  # Migrasi skema P2P dual confirmation
│   ├── schema.sql                             # Definisi DDL 10 tabel InnoDB 3NF + relasi Foreign Key
│   ├── seed.sql                               # Data contoh awal & kamus sinonim pencarian
│   └── titiktemu.sql                          # Skrip gabungan lengkap (skema + data awal) siap impor ke phpMyAdmin / MySQL
├── docker/
│   └── init-db.php                            # Inisialisasi skema otomatis saat container boot pertama kali
├── public/                                    # Document root web server (entry point URL publik & aset)
│   ├── admin/                                 # Endpoint panel administrator (/admin/index.php, reports, claims, users, dll.)
│   ├── assets/                                # Aset frontend lokal tanpa CDN (css/, js/, fonts/, images/, vendor/)
│   ├── bootstrap.php                          # Setup error log, autoloader namespace App\*, helpers, dan sesi PHP
│   ├── index.php, browse.php, item.php        # Halaman publik & katalog penelusuran barang
│   ├── dashboard.php, report-*.php            # Workspace mahasiswa: dasbor & operasi CRUD laporan
│   ├── claims.php, claim-*.php, handover-respond.php  # Alur pengajuan klaim/temuan & konfirmasi ganda antar mahasiswa
│   └── login.php, register.php, logout.php, profile.php  # Autentikasi & pengaturan profil akun
├── .dockerignore                              # Daftar berkas yang dikecualikan dari build container Docker
├── .gitignore                                 # Daftar berkas/folder non-runtime yang diabaikan Git
├── Dockerfile                                 # Definisi image PHP 8.3 CLI + pdo_mysql & konfigurasi upload container
├── laporan_proyek.pdf                         # Dokumen laporan akhir proyek lengkap (PDF)
└── README.md                                  # Overview proyek, pratinjau antarmuka HD, ERD, dan struktur direktori
```
