# TitikTemu — Requirements Specification (SRS)
## Dokumen Analisis Kebutuhan Sistem Informasi

**Nama Proyek:** TitikTemu  
**Kategori:** Campus Lost & Found Management System  
**Metodologi:** Software Development Life Cycle (SDLC) — Waterfall Modular  
**Lingkungan:** Localhost (Apache, PHP Native 8.x, MySQL/MariaDB PDO)  

---

## 1. Latar Belakang & Identifikasi Masalah
Aktivitas perkuliahan di lingkungan kampus melibatkan mobilitas mahasiswa, dosen, dan staf yang sangat tinggi di berbagai fasilitas (ruang kuliah, perpustakaan, laboratorium, kantin, masjid, dan sarana olahraga). Tingginya mobilitas tersebut sering kali menyebabkan barang berharga tertinggal atau tercecer.

Sebelum adanya sistem **TitikTemu**, informasi barang hilang dan temuan ditangani melalui:
1. Pesan siaran grup percakapan (WhatsApp/Telegram).
2. Media sosial informal.
3. Pelaporan lisan ke petugas keamanan atau cleaning service.

Kelemahan mekanisme konvensional tersebut meliputi:
- Informasi mudah tertimbun percakapan harian.
- Tidak ada pengindeksan terstruktur (lokasi gedung, tanggal, warna, merek).
- Mekanisme klaim kepemilikan tidak terverifikasi secara formal sehingga rentan salah serah terima atau klaim palsu.
- Tidak tersedia jejak audit (status history) penanganan barang.

## 2. Tujuan Sistem (Project Objectives)
- Menyediakan katalog terpusat pelaporan barang hilang dan temuan di kampus.
- Memfasilitasi pencarian multi-filter (kategori, lokasi, warna, tanggal kejadian) yang dilengkapi kamus sinonim istilah lokal.
- Menerapkan alur klaim kepemilikan formal berbasis bukti pendukung yang diverifikasi langsung oleh Administrator.
- Menyimpan dan mengelola data secara terorganisasi dalam basis data relasional ternormalisasi 3NF.

## 3. Analisis Kebutuhan Pengguna (User Roles)
Sistem memiliki tiga tingkatan pengguna dengan hak akses tegas di sisi backend:
1. **Visitor (Pengunjung Publik):**
   - Mengakses beranda dan statistik riil.
   - Menjelajah katalog barang hilang dan temuan.
   - Melakukan pencarian dan pemfilteran terstruktur.
   - Melihat detail publik barang (ciri rahasia dan identitas privat disembunyikan).
2. **Student (Mahasiswa Terdaftar):**
   - Registrasi dan login sesi aman.
   - Membuat laporan barang hilang (Lost) dan barang temuan (Found).
   - Mengunggah hingga 4 foto per laporan dengan validasi ketat (MIME, ukuran maks 5MB).
   - Mengelola (edit/hapus) laporan miliknya sendiri.
   - Mengajukan klaim kepemilikan barang temuan beserta berkas bukti.
   - Memantau status penanganan dan keputusan klaim secara real-time.
3. **Administrator:**
   - Memoderasi seluruh laporan yang masuk ke sistem.
   - Melakukan tinjauan klaim kepemilikan (Approve / Reject) dengan pencatatan otomatis ke log audit dalam satu transaksi atomik database.
   - Mengelola master referensi kategori barang dan lokasi kampus.
   - Melihat data pengguna dan riwayat seluruh aktivitas operasional.

## 4. Kebutuhan Fungsional (MoSCoW Matrix)
| ID | Deskripsi Fitur | Kategori | Peran |
|---|---|---|---|
| FR-01 | Registrasi akun baru dengan enkripsi BCrypt | MUST | Visitor |
| FR-02 | Login sesi aman dan proteksi session fixation | MUST | Semua Pengguna |
| FR-03 | Pembuatan laporan barang hilang & temuan | MUST | Student |
| FR-04 | Unggah multi-foto (maks 4, maks 5MB, format JPG/PNG/WebP/SVG) | MUST | Student |
| FR-05 | Kolom rahasia (private_details) yang hanya terlihat oleh pelapor dan admin | MUST | Student, Admin |
| FR-06 | Katalog publik dengan pagination dan multi-filter | MUST | Visitor, Student |
| FR-07 | Pencarian kata kunci dengan ekspansi kamus sinonim manual | MUST | Semua Pengguna |
| FR-08 | Pengajuan klaim kepemilikan atas barang temuan | MUST | Student |
| FR-09 | Verifikasi klaim (Setuju / Tolak) dengan transaksi atomik | MUST | Admin |
| FR-10 | Manajemen master kategori dan lokasi dengan guard integritas referensial | MUST | Admin |
| FR-11 | Pencatatan permanen riwayat perubahan status (Status Histories) | MUST | Sistem |

## 5. Kebutuhan Non-Fungsional (NFR)
- **Security:** Prepared statements PDO (zero SQL injection), proteksi CSRF pada semua request POST, sanitasi output HTML via `htmlspecialchars()`, validasi MIME type di sisi server.
- **Performance:** Eksekusi halaman lokal < 200ms, indeks relasi database teroptimasi pada foreign keys dan kolom pencarian.
- **Usability & A11y:** Standar WCAG 2.1 AA kontras warna, responsif pada desktop, tablet, dan ponsel pintar.
- **Strict Constraint:** Zero External AI / Machine Learning dependencies. Seluruh pencarian dan rekomendasi menggunakan aturan deterministik dan SQL konvensional.
