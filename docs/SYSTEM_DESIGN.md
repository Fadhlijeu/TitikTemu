# TitikTemu — System Architecture & Design
## Desain Perangkat Lunak & Antarmuka

**Nama Proyek:** TitikTemu  
**Konsep Visual:** Campus Archive / Editorial Utility (Anti-AI-Slop)  
**Pola Arsitektur:** Modular MVC berbasis PHP Native 8.x  

---

## 1. Arsitektur Perangkat Lunak
Aplikasi dirancang dengan pemisahan tanggung jawab (*Separation of Concerns*) yang jelas tanpa menggunakan framework berat pihak ketiga:

```text
               HTTP Request (Browser)
                         │
                         ▼
        ┌───────────────────────────────────┐
        │       public/bootstrap.php        │  <-- Autoloader, Secure Session, Error Handler
        └─────────────────┬─────────────────┘
                          │
                          ▼
       ┌─────────────────────────────────────┐
       │     Public Endpoints / Router       │  <-- index.php, browse.php, admin/...
       └──────────────────┬──────────────────┘
                          │
                          ▼
       ┌─────────────────────────────────────┐
       │             Controllers             │  <-- Request handling, CSRF check, Validation
       └───────┬─────────────────────┬───────┘
               │                     │
               ▼                     ▼
      ┌─────────────────┐   ┌─────────────────┐
      │     Models      │   │      Views      │  <-- Pure HTML5 + Custom CSS Tokens
      │ (Database, PDO) │   │ (Campus Archive)│
      └────────┬────────┘   └─────────────────┘
               │
               ▼
      ┌─────────────────┐
      │ MySQL / MariaDB │ (InnoDB, 3NF, Prepared Statements)
      └─────────────────┘
```

### Modul Utama Aplikasi
1. **Core:**
   - `Database`: Pengelola koneksi singleton PDO dengan error logging tersembunyi.
   - `Session`: Inisialisasi sesi cookie `HttpOnly`, `SameSite=Lax`, dan penanganan flash message.
   - `Auth`: Autentikasi sesi, hashing `password_hash()` BCrypt, pengecekan role (`requireAuth`, `requireAdmin`).
   - `CSRF`: Pembuatan dan verifikasi token kriptografis anti pemalsuan permintaan antar-situs.
   - `Validator`: Mesin validasi input form dengan pesan galat spesifik bahasa Indonesia.
   - `View`: Mesin render view modular dengan layouting terpisah (`main`, `auth`, `dashboard`, `admin`).
2. **Models:**
   - `User`, `Category`, `Location`, `Report`, `ReportImage`, `Claim`, `ClaimEvidence`, `StatusHistory`, `SearchSynonym`.
3. **Controllers:**
   - `HomeController`, `BrowseController`, `ItemController`, `AuthController`, `ReportController`, `ClaimController`, `DashboardController`, `AdminController`.

---

## 2. Diagram Alir Sistem (User Flow)

### A. Alur Pelaporan Barang Temuan & Klaim Kepemilikan
```mermaid
flowchart TD
    A[Penemu Menemukan Barang di Kampus] --> B[Buat Laporan Barang Temuan di TitikTemu]
    B --> C[Isi Form: Judul, Lokasi, Kategori, Foto & Ciri Khusus Rahasia]
    C --> D[Laporan Terbit di Katalog Publik]
    D --> E[Mahasiswa Lain Melihat Barang Miliknya]
    E --> F[Ajukan Klaim Kepemilikan & Unggah Bukti Pendukung]
    F --> G[Status Barang: claim_pending]
    G --> H[Administrator Memeriksa Bukti & Ciri Rahasia]
    H -->|Bukti Cocok| I[Admin Setujui Klaim]
    H -->|Bukti Tidak Cocok| J[Admin Tolak Klaim + Catatan Alasan]
    I --> K[Status Barang: returned / resolved]
    J --> L[Status Barang Kembali: published]
```

---

## 3. Desain Antarmuka (UI/UX Design Tokens)
Sesuai arahan desain **Campus Archive / Editorial Utility**:
- **Palette Tokens:**
  - `--color-paper: #f4f1e8;` (Latar belakang tactile paper)
  - `--color-surface: #fcfbf7;` (Permukaan kartu arsip)
  - `--color-ink: #1e2a25;` (Teks kontras tinggi)
  - `--color-forest: #234a3c;` (Warna interaktif primer)
  - `--color-terracotta: #d9694b;` (Aksen restrained highlight)
  - `--color-border: #dcd8cc;` (Garis pembatas halus)
- **Tipografi:**
  - Display: *Instrument Serif* / Georgia
  - Interface: *Manrope* / Inter / System Sans-Serif
  - Data / Code: *JetBrains Mono* / Monospace
- **Komponen Wireframe Tersedia di `docs/wireframes/`:**
  - `landing.svg`: Tata letak editorial hero asimetris & statistik data riil.
  - `browse.svg`: Filter terstruktur (kategori, lokasi, jenis, warna, sorting).
  - `item-detail.svg`: Galeri foto, tabel spesifikasi, indikator ciri rahasia, & tombol CTA klaim.
  - `create-report.svg`: Formulir dinamis lapor hilang vs temuan dengan preview multi-foto.
  - `student-dashboard.svg`: Manajemen tab laporan saya dan pelacakan klaim.
  - `admin-dashboard.svg`: Pusat kontrol metrik dan daftar prioritas klaim.
  - `claim-verification.svg`: Komparasi komparatif detail barang vs bukti klaim.
