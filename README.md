# TitikTemu

> **Platform Manajemen Barang Hilang & Temuan Kampus** — Pengindeksan terstruktur, rekomendasi pencocokan berbasis sinonim, perlindungan ciri rahasia, serta serah terima langsung antar mahasiswa (*Peer-to-Peer Dual Confirmation*).

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-InnoDB%203NF-4479A1?style=flat-square&logo=mysql&logoColor=white)
![UI](https://img.shields.io/badge/UI-CoreUI%205%20%2B%20Bootstrap%205-2563EB?style=flat-square&logo=bootstrap&logoColor=white)
![Deploy](https://img.shields.io/badge/Deploy-Docker%20%2F%20Railway-0F172A?style=flat-square&logo=docker&logoColor=white)

---

## Overview

**TitikTemu** menggantikan penyebaran informasi barang hilang/temuan yang terpencar di grup chat kampus dengan satu portal terpusat berbasis data relasional (MySQL 3NF). Setiap laporan menyimpan atribut publik dan **ciri rahasia (`private_details`)** yang disembunyikan dari publik sebagai acuan verifikasi saat serah terima berlangsung langsung antara pelapor dan penemu/pemilik.

### Ruang Lingkup & Peran Pengguna

| Peran | Kemampuan Utama |
|---|---|
| **Publik** | Statistik aktif real-time, katalog arsip dengan pencarian kamus sinonim & filter kategori/lokasi, detail barang + rekomendasi pencocokan, serta arsip historis bertanda *Sudah Dikembalikan*. |
| **Mahasiswa** | Membuat/mengelola laporan kehilangan & temuan (+ foto & ciri rahasia), mengajukan *Klaim Milik* atau *Info Temuan*, serta menyetujui/mengonfirmasi serah terima ganda (P2P). |
| **Administrator** | Pusat kontrol metrik & audit trail, moderasi laporan opsional, pengawasan pengajuan aktif, serta pengelolaan master kategori, lokasi kampus, dan akun pengguna dengan paginasi. |

---

## Pratinjau Halaman (HD 2880×1800)

| Beranda Publik | Katalog Arsip & Status |
| :---: | :---: |
| ![Beranda Publik](.github/assets/01-landing-hd.png) | ![Katalog Arsip](.github/assets/02-katalog-hd.png) |
| **Detail Barang & Rekomendasi Pencocokan** | **Formulir Lapor Kehilangan / Temuan** |
| ![Detail Item](.github/assets/03-detail-item-hd.png) | ![Form Lapor Barang](.github/assets/04-lapor-barang-hd.png) |
| **Dashboard Mahasiswa** | **Pusat Kontrol Administrator** |
| ![Dashboard Mahasiswa](.github/assets/05-dashboard-mahasiswa-hd.png) | ![Dashboard Admin](.github/assets/06-dashboard-admin-hd.png) |

---

## Struktur Isi Proyek

| Direktori / File | Peran dalam Sistem |
|---|---|
| `app/Controllers/` | Orkestrator request per domain (`Home`, `Browse`, `Item`, `Report`, `Claim`, `Dashboard`, `Admin`, `Auth`). |
| `app/Core/` | Pondasi framework ringan: koneksi `Database` PDO + auto-migrasi skema, `Auth`, `Session`, `CSRF`, `Request`, `Validator`, `View`, `UploadStorage`. |
| `app/Models/` & `app/Services/` | Layer query & transaksi atomik (`Report`, `Claim`, `User`, `Category`, `Location`, `Notification`, `StatusHistory`, `SearchSynonym`) serta mesin skor `ItemMatcher`. |
| `app/Views/` | Template tampilan berbasis CoreUI 5 / Bootstrap 5 (`public/`, `student/`, `admin/`, `auth/`, `components/`, `layouts/`). |
| `config/` | Konfigurasi koneksi database berbasis environment variable (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). |
| `database/` | Skema 3NF (`schema.sql`), data awal & kamus sinonim (`seed.sql` / `titiktemu.sql`), dan skrip migrasi (`migrations/`). |
| `docker/` & `Dockerfile` | Konfigurasi container PHP 8.3 + `pdo_mysql` dan inisialisasi skema otomatis ([init-db.php](docker/init-db.php)). |
| `public/` | Document root aplikasi: endpoint halaman PHP, handler POST (`claim-create.php`, `handover-respond.php`, dll.), aset CSS/JS/font/gambar lokal (`assets/`), dan panel `/admin/`. |

---

## Skema Basis Data (ERD 3NF)

Skema relasional terdiri dari **10 tabel InnoDB** (`utf8mb4_unicode_ci`) yang ternormalisasi hingga 3NF untuk menjaga integritas referensi, dekomposisi lampiran atomik, audit transisi status, serta notifikasi dua arah.

```mermaid
erDiagram
    users ||--o{ reports : "membuat"
    users ||--o{ claims : "mengajukan"
    users |o--o{ claims : "meninjau"
    users ||--o{ status_histories : "pelaku"
    users ||--o{ notifications : "menerima"
    categories ||--o{ reports : "kategori"
    locations ||--o{ reports : "lokasi"
    reports ||--o{ report_images : "foto"
    reports ||--o{ claims : "target_laporan"
    reports |o--o{ claims : "tautan_hilang"
    reports ||--o{ status_histories : "jejak_status"
    reports |o--o{ notifications : "notif_laporan"
    claims ||--o{ claim_evidences : "bukti"
    claims |o--o{ notifications : "notif_klaim"

    users {
        int id PK
        varchar full_name
        varchar email UK
        varchar password_hash
        enum role "student / admin"
        varchar phone
        tinyint is_active
        datetime created_at
    }

    categories {
        int id PK
        varchar name UK
        varchar slug UK
        text description
        varchar icon
    }

    locations {
        int id PK
        varchar name UK
        varchar building
        varchar description
    }

    reports {
        int id PK
        int user_id FK
        int category_id FK
        int location_id FK
        enum report_type "lost / found"
        varchar title
        text description
        varchar brand
        varchar color
        text private_details
        date event_date
        time event_time
        enum status "published / pending_review / claim_pending / returned / resolved / rejected / archived"
        varchar reference_code UK
        datetime created_at
    }

    report_images {
        int id PK
        int report_id FK
        varchar image_path
        varchar original_name
        varchar mime_type
        int size_bytes
        tinyint sort_order
    }

    claims {
        int id PK
        int report_id FK
        int claimant_id FK
        enum interaction_type "claim / found_offer"
        int related_lost_report_id FK
        text claim_message
        enum status "pending / handover_pending / approved / rejected / cancelled"
        datetime reporter_confirmed_at
        datetime claimant_confirmed_at
        int reviewed_by FK
        text review_note
        datetime created_at
        datetime reviewed_at
    }

    claim_evidences {
        int id PK
        int claim_id FK
        varchar file_path
        varchar original_name
        varchar mime_type
        int size_bytes
    }

    status_histories {
        int id PK
        int report_id FK
        int actor_id FK
        varchar old_status
        varchar new_status
        varchar note
        datetime created_at
    }

    search_synonyms {
        int id PK
        varchar canonical_term
        varchar alias_term
    }

    notifications {
        int id PK
        int user_id FK
        varchar type
        varchar title
        varchar message
        varchar link_url
        int related_report_id FK
        int related_claim_id FK
        tinyint is_read
        datetime created_at
    }
```

### Alur Status Serah Terima P2P

```mermaid
flowchart LR
    A["Dipublikasikan<br/>(published)"] -->|"Ajukan Klaim / Info Temuan"| B["Menunggu Tanggapan Pelapor<br/>(claim_pending • pending)"]
    B -->|"Pelapor Setuju"| C["Siap Serah Terima<br/>(handover_pending)"]
    B -->|"Ditolak / Dibatalkan"| A
    C -->|"Konfirmasi Ganda<br/>Pelapor + Pasangan"| D["Dikembalikan / Selesai<br/>(returned / resolved • approved)"]
```

---

## Ringkasan Teknologi & Keamanan

| Aspek | Implementasi |
|---|---|
| **Backend & DB** | PHP 8.3 OOP Native + PDO Prepared Statements + MySQL / MariaDB InnoDB (transaksi atomik multi-tabel). |
| **Antarmuka** | CoreUI 5.6 + Bootstrap 5 dengan aset CSS, JS, webfont, dan visual terpaket lokal tanpa ketergantungan runtime CDN. |
| **Pencocokan** | Ekspansi kamus `search_synonyms` SQL + pembobotan kategori, kesamaan lokasi/gedung, kata kunci judul/merek, dan kedekatan tanggal. |
| **Keamanan** | Token CSRF (`hash_equals`), hashing BCrypt, flag session `HttpOnly` + `SameSite=Lax`, validasi MIME/signature upload (`UploadStorage`), serta sanitasi HTML output. |
