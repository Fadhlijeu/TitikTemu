# LAPORAN TUGAS BESAR PEMROGRAMAN BERBASIS WEB
# SISTEM INFORMASI PENGELOLAAN BARANG HILANG DAN TEMUAN KAMPUS
## "TITIKTEMU"

---

**Disusun Oleh:**  
**Nama Mahasiswa:** Muhammad Fadhlur  
**Program Studi:** Sistem Informasi / Informatika  
**Mata Kuliah:** Pemrograman Berbasis Web  
**Tahun Akademik:** 2026 / 2027  

---

## DAFTAR ISI
1. [BAB I PENDAHULUAN](#bab-i-pendahuluan)
   - 1.1 Latar Belakang Masalah
   - 1.2 Rumusan Masalah
   - 1.3 Tujuan Proyek
   - 1.4 Batasan Masalah & Lingkup Proyek
2. [BAB II ANALISIS KEBUTUHAN SISTEM](#bab-ii-analisis-kebutuhan-sistem)
   - 2.1 Analisis Pengguna & Peran
   - 2.2 Kebutuhan Fungsional (Functional Requirements)
   - 2.3 Kebutuhan Non-Fungsional (Non-Functional Requirements)
   - 2.4 Kebutuhan Lingkungan Perangkat Keras & Perangkat Lunak
3. [BAB III PERANCANGAN SISTEM & BASIS DATA](#bab-iii-perancangan-sistem--basis-data)
   - 3.1 Arsitektur Perangkat Lunak (Modular PHP MVC)
   - 3.2 Diagram Alir Sistem (User Flow)
   - 3.3 Perancangan Antarmuka & Wireframe
   - 3.4 Desain Basis Data Relasional
   - 3.5 Pembuktian Normalisasi Basis Data (1NF, 2NF, 3NF)
   - 3.6 Entity Relationship Diagram (ERD)
4. [BAB IV IMPLEMENTASI SISTEM](#bab-iv-implementasi-sistem)
   - 4.1 Struktur Direktori Proyek
   - 4.2 Manajemen Koneksi Basis Data & PDO Prepared Statements
   - 4.3 Mekanisme Keamanan Sesi, Autentikasi, & CSRF
   - 4.4 Implementasi Operasi CRUD
   - 4.5 Logika Pencarian Konvensional & Kamus Sinonim
   - 4.6 Alur Transaksi Atomik Verifikasi Klaim
5. [BAB V PENGUJIAN SISTEM (TESTING)](#bab-v-pengujian-sistem-testing)
   - 5.1 Metodologi Pengujian Black-Box
   - 5.2 Tabel Pelaksanaan & Hasil Uji Sistem
   - 5.3 Evaluasi Hasil Pengujian
6. [BAB VI RENCANA PENERAPAN & PEMELIHARAAN](#bab-vi-rencana-penerapan--pemeliharaan)
   - 6.1 Penerapan Lingkungan Lokal (Localhost Deployment)
   - 6.2 Prosedur Penerapan Cloud Masa Depan
   - 6.3 Strategi Pencadangan & Pemeliharaan Berkala
7. [BAB VII KESIMPULAN & SARAN](#bab-vii-kesimpulan--saran)
   - 7.1 Kesimpulan
   - 7.2 Saran Pengembangan Masa Depan

---

## BAB I PENDAHULUAN

### 1.1 Latar Belakang Masalah
Aktivitas akademis di perguruan tinggi melibatkan interaksi harian ribuan mahasiswa, dosen, dan staf di berbagai fasilitas fisik seperti gedung kuliah bersama, laboratorium, perpustakaan pusat, kantin komunal, masjid, serta sarana olahraga. Tingginya intensitas pergerakan civitas akademika tersebut berbanding lurus dengan tingginya frekuensi insiden kehilangan atau tertinggalnya barang-barang berharga (dompet, laptop, smartphone, kartu identitas mahasiswa, jaket, botol minum, hingga kunci kendaraan bermotor).

Sebelum adanya sistem terpusat, penanganan informasi barang tercecer dilakukan melalui kanal komunikasi informal, seperti grup WhatsApp kelas, media sosial komunitas kampus, atau pelaporan lisan kepada pos pengamanan. Metode konvensional ini memiliki sejumlah kelemahan fatal:
1. Informasi sangat cepat tertimbun oleh arus pesan obrolan harian lainnya.
2. Tidak terdapat struktur pengindeksan data (lokasi kejadian, kategori, warna, dan tanggal).
3. Sulitnya melacak riwayat laporan lama ketika pemilik baru menyadari kehilangan beberapa hari kemudian.
4. Tidak adanya mekanisme verifikasi kepemilikan formal, sehingga penyerahan barang berisiko jatuh kepada pihak yang tidak berhak (klaim palsu).
5. Ketiadaan riwayat status penanganan barang (*audit trail*).

Berangkat dari urgensi tersebut, dibangunlah sistem informasi berbasis website bernama **TitikTemu** sebagai pusat arsip digital pelaporan, pencarian, dan verifikasi barang hilang dan temuan di kampus.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah proyek ini adalah:
1. Bagaimana merancang sistem informasi terpusat yang memudahkan pelaporan barang hilang dan temuan secara terstruktur?
2. Bagaimana mengimplementasikan pencarian konvensional yang efektif dengan dukungan kamus sinonim istilah lokal kampus?
3. Bagaimana membangun mekanisme verifikasi klaim kepemilikan yang aman melalui validasi bukti fisik oleh Administrator?
4. Bagaimana merancang basis data relasional yang memenuhi kaidah normalisasi Third Normal Form (3NF) guna menjamin integritas data?

### 1.3 Tujuan Proyek
Tujuan utama yang dicapai dalam pengembangan proyek TitikTemu meliputi:
1. Menghasilkan aplikasi web dinamis berbasis PHP Native dan MySQL yang memenuhi seluruh kriteria tugas besar pemrograman web.
2. Menerapkan antarmuka pengguna bergaya *Campus Archive / Editorial Utility* yang ramah pengguna, responsif, dan bebas pola desain generic AI.
3. Menyediakan siklus CRUD lengkap yang terhubung secara nyata ke database relasional dengan pencegahan celah keamanan web (SQL Injection, CSRF, XSS).
4. Menyediakan dokumentasi perangkat lunak lengkap dari tahap analisis kebutuhan hingga rencana pemeliharaan.

### 1.4 Batasan Masalah & Lingkup Proyek
Lingkup dan batasan implementasi sistem didefinisikan secara tegas:
- **Lingkungan Eksekusi:** Sistem dijalankan pada lingkungan server web lokal (Localhost) menggunakan Apache, PHP 8.x, dan MySQL/MariaDB (XAMPP / Laragon).
- **Teknologi Backend:** Murni menggunakan PHP Native 8.x dengan PDO (tanpa framework Laravel, Symfony, atau CodeIgniter).
- **Teknologi Frontend:** HTML5 semantik, CSS3 murni dengan CSS custom properties, dan Vanilla JavaScript (tanpa React, Vue, atau Angular).
- **Batasan Ketat Tanpa AI:** Sistem tidak menggunakan API kecerdasan buatan eksternal (Gemini, OpenAI, Claude), Machine Learning, OCR, atau Vector Database. Seluruh pencocokan pencarian dan rekomendasi didasarkan pada logika deterministik SQL konvensional dan kamus sinonim manual.

---

## BAB II ANALISIS KEBUTUHAN SISTEM

### 2.1 Analisis Pengguna & Peran
Sistem mengidentifikasi tiga kategori pengguna dengan pembatasan otorisasi di sisi backend:
1. **Visitor (Pengunjung Publik):** Mahasiswa atau staf yang belum masuk (*unauthenticated*). Dapat melihat katalog publik, melakukan pencarian, memfilter laporan, dan membaca rincian informasi publik barang.
2. **Student (Mahasiswa Terdaftar):** Pengguna terautentikasi yang memiliki akun. Dapat membuat laporan barang hilang maupun temuan, mengunggah hingga 4 foto, mengisi catatan rahasia (*private details*), mengedit/menghapus laporan miliknya, serta mengajukan klaim kepemilikan atas barang temuan yang dipublikasikan.
3. **Administrator:** Pengelola operasional sistem dari pihak keamanan/kemahasiswaan. Memiliki hak penuh memoderasi laporan, mengubah status siklus barang, meninjau bukti pengajuan klaim, menyetujui/menolak klaim, serta mengelola master kategori dan lokasi kampus.

### 2.2 Kebutuhan Fungsional (Functional Requirements)
- **Modul Autentikasi & Akun:** Registrasi akun mahasiswa, login dengan verifikasi hash BCrypt, session regeneration, dan logout bersih.
- **Modul Pelaporan (CRUD Laporan):** Pembuatan laporan barang hilang (Lost) dan temuan (Found), unggah multi-foto dengan validasi MIME dan batas ukuran 5MB, penyimpanan ciri khusus rahasia, serta pengeditan data laporan milik sendiri.
- **Modul Katalog & Pencarian:** Penyajian daftar arsip dengan paginasi, filter multi-dimensi (kategori, lokasi, warna, tanggal kejadian, jenis laporan), pengurutan, dan pencarian kata kunci dengan ekspansi istilah sinonim.
- **Modul Klaim Kepemilikan:** Pengajuan klaim kepemilikan atas barang temuan disertai alasan penjelas dan unggah berkas bukti fisik (faktur pembelian, dus, atau identitas).
- **Modul Verifikasi Administrator:** Antarmuka komparatif peninjauan klaim dengan tombol persetujuan atau penolakan. Transaksi persetujuan secara otomatis mengalihkan status barang temuan menjadi 'returned', menyelesaikan laporan hilang terkait, dan menolak klaim lain yang bersaing dalam satu transaksi basis data atomik.
- **Modul Master Data & Log Audit:** Pengelolaan kategori dan lokasi kampus oleh admin serta pencatatan otomatis setiap transisi status barang ke dalam tabel riwayat status (*audit trail*).

### 2.3 Kebutuhan Non-Fungsional (Non-Functional Requirements)
- **Keamanan (Security):** Seluruh query basis data wajib menggunakan PDO Prepared Statements. Semua request formulir yang mengubah data wajib divalidasi dengan token CSRF. Output dinamis disanitasi menggunakan `htmlspecialchars()`. Berkas unggahan ditempatkan di direktori khusus dengan nama acak yang aman dari eksekusi skrip jahat.
- **Kualitas Antarmuka (UI/UX Quality):** Menerapkan standar anti-AI-slop dengan desain *Campus Archive / Editorial Utility*, palet warna hangat (*paper*, *forest green*, *terracotta*), tipografi berkontras tinggi (*Instrument Serif* dan *Manrope*), serta tata letak responsif (*mobile-friendly*).
- **Aksesibilitas (Accessibility):** Kepatuhan rasio kontras teks minimum 4.5:1 sesuai pedoman WCAG 2.1 AA.

### 2.4 Kebutuhan Lingkungan Perangkat Keras & Lunak
- **Perangkat Keras Minimal:** Processor Intel Core i3 / AMD Ryzen 3, RAM 4 GB, Ruang Disk Kosong 500 MB.
- **Perangkat Lunak:** OS Windows 10/11 atau Linux Ubuntu, Web Server Apache 2.4, PHP Runtime 8.2 atau 8.3, Database MySQL 8.0 atau MariaDB 10.4+, Web Browser modern (Google Chrome, Mozilla Firefox, Microsoft Edge).

---

## BAB III PERANCANGAN SISTEM & BASIS DATA

### 3.1 Arsitektur Perangkat Lunak
Sistem dibangun menggunakan pola Modular Model-View-Controller (MVC) murni:
- `app/Core/`: Menyediakan infrastruktur runtime (koneksi basis data singleton, manajemen sesi aman, validasi data, proteksi CSRF, dan mesin perender view).
- `app/Models/`: Mengenkapsulasi seluruh interaksi basis data dan query SQL PDO.
- `app/Controllers/`: Mengontrol logika alur kerja, otorisasi pengguna, dan penanganan input formulir.
- `app/Views/`: Menampung template antarmuka terstruktur dengan tata letak modular (`layouts/`, `components/`, `public/`, `student/`, `admin/`).
- `public/`: Titik masuk tunggal (*web root*) yang membatasi akses langsung ke logika inti aplikasi.

### 3.2 Diagram Alir Sistem (User Flow)
Alur penanganan barang temuan dan klaim kepemilikan dirancang secara terkoordinasi:
1. Penemu mengunggah laporan penemuan barang di gedung tertentu.
2. Penemu dapat mencantumkan ciri rahasia (misal: serial number atau stiker tersembunyi) yang hanya diketahui dirinya dan admin.
3. Laporan terbit di katalog publik tanpa menampilkan ciri rahasia tersebut.
4. Pemilik asli melihat laporan di katalog dan mengajukan klaim kepemilikan dengan mendeskripsikan ciri rahasia barang miliknya serta melampirkan berkas bukti.
5. Administrator meneliti kecocokan deskripsi pemohon dengan catatan penemu.
6. Jika valid, klaim disetujui, barang diserahterimakan di pos keamanan kampus, dan status barang diperbarui menjadi 'returned'.

### 3.3 Perancangan Antarmuka & Wireframe
Desain antarmuka dirancang secara khusus untuk merefleksikan identitas arsip akademis institusional modern. Wireframe tata letak dibuat untuk 7 halaman utama dan disimpan dalam format SVG di direktori `docs/wireframes/`:
1. `landing.svg`: Tata letak hero asimetris dengan pencarian cepat dan statistik live.
2. `browse.svg`: Bilah filter terpadu di atas kisi katalog barang.
3. `item-detail.svg`: Galeri foto interaktif, tabel atribut, dan tombol pemicu klaim.
4. `create-report.svg`: Formulir dua kolom dengan pemilih tipe laporan interaktif.
5. `student-dashboard.svg`: Panel tabulasi laporan hilang vs laporan temuan milik mahasiswa.
6. `admin-dashboard.svg`: Pusat kontrol metrik dan daftar antrean klaim prioritas.
7. `claim-verification.svg`: Tampilan komparasi berdampingan antara fisik barang dan bukti pemohon.

### 3.4 Desain Basis Data Relasional
Basis data `titiktemu_db` terdiri atas 9 tabel yang saling berelasi:
- `users`: Data akun mahasiswa dan administrator.
- `categories`: Klasifikasi kategori barang.
- `locations`: Data lokasi gedung dan ruangan di kampus.
- `reports`: Entitas utama laporan barang hilang dan temuan.
- `report_images`: Koleksi berkas foto barang (kardinalitas 1:N terhadap reports).
- `claims`: Pengajuan klaim kepemilikan atas barang temuan.
- `claim_evidences`: Dokumen dan berkas bukti kepemilikan (1:N terhadap claims).
- `status_histories`: Jejak audit seluruh perubahan status barang.
- `search_synonyms`: Kamus pemetaan kata kunci dan alias istilah pencarian.

### 3.5 Pembuktian Normalisasi Basis Data (1NF, 2NF, 3NF)
1. **First Normal Form (1NF):**
   - Setiap kolom hanya memuat nilai skalar atomik tunggal.
   - Tidak ada pengulangan kelompok kolom (*repeating groups*). Foto-foto laporan tidak digabung dalam satu field teks bertanda koma, melainkan didekomposisi ke tabel tersendiri `report_images`.
2. **Second Normal Form (2NF):**
   - Seluruh tabel memenuhi 1NF dan menggunakan Primary Key tunggal berbasis surrogate integer (`id`).
   - Tidak ada kunci komposit, sehingga seluruh atribut non-kunci secara otomatis bergantung penuh (*fully functionally dependent*) pada Primary Key masing-masing tabel.
3. **Third Normal Form (3NF):**
   - Seluruh tabel memenuhi 2NF dan bebas dari ketergantungan transitif (*transitive dependency*).
   - Atribut gedung (`building`) tidak diletakkan pada tabel `reports`, melainkan di tabel `locations`. Tabel `reports` hanya menyimpan Foreign Key `location_id`.
   - Data identitas pemohon dan verifikator tidak diduplikasi pada tabel `claims`, melainkan merujuk langsung ke tabel `users`.

### 3.6 Entity Relationship Diagram (ERD)
Diagram relasi entitas didefinisikan secara formal dalam `docs/erd.mmd` dan divisualisasikan dalam berkas grafik vektor `docs/erd.svg`.

---

## BAB IV IMPLEMENTASI SISTEM

### 4.1 Struktur Direktori Proyek
Proyek diorganisasikan dengan hierarki folder yang rapi dan terisolasi:
```text
TitikTemu/
├── app/
│   ├── Core/         # Engine runtime (Database, Session, Auth, CSRF, Validator, View)
│   ├── Controllers/  # Pengendali alur aplikasi (Home, Browse, Item, Auth, Report, Claim, Admin)
│   ├── Models/       # Model data & query PDO relasional
│   ├── Helpers/      # Fungsi helper global (url, asset, csrf, auth, format_date)
│   └── Views/        # Template antarmuka (layouts, components, public, student, admin)
├── config/           # Konfigurasi koneksi basis data terpisah
├── database/         # Berkas DDL schema.sql, seed.sql, dan master titiktemu.sql
├── docs/             # Dokumentasi teknis, ERD, wireframes, dan laporan PDF
├── public/           # Document root web (index.php, browse.php, login.php, assets/)
├── scripts/          # Skrip bantu otomatisasi (seeding, generasi gambar)
├── storage/          # Folder unggahan foto, berkas bukti klaim, dan log sistem
└── tests/            # Pengujian otomatis Black-Box & integrasi model
```

### 4.2 Manajemen Koneksi Basis Data & PDO Prepared Statements
Koneksi ke MySQL dikelola melalui kelas `App\Core\Database` menggunakan pola Singleton. Seluruh eksekusi query parametrik menggunakan prepared statement:
```php
$stmt = Database::getConnection()->prepare(
    'SELECT * FROM reports WHERE category_id = ? AND status = ?'
);
$stmt->execute([$categoryId, $status]);
```
Mekanisme ini secara efektif mengeliminasi seluruh risiko kerentanan SQL Injection.

### 4.3 Keamanan Sesi, Autentikasi, & CSRF
- **Sandi Terenkripsi:** Sandi pengguna di-hash menggunakan algoritma BCrypt standar industri melalui `password_hash($password, PASSWORD_BCRYPT)`.
- **Session Fixation Defense:** Setiap kali login berhasil, ID sesi di-regenerasi secara instan menggunakan `session_regenerate_id(true)`.
- **Token CSRF Kriptografis:** Setiap formulir POST menyertakan token acak 32-byte yang divalidasi dengan fungsi timing-attack-safe `hash_equals()`.

### 4.4 Operasi CRUD Terintegrasi
1. **CREATE:** Registrasi akun, pembuatan laporan baru, pengajuan klaim, serta penambahan master kategori dan lokasi oleh administrator.
2. **READ:** Penelusuran katalog, pembacaan detail laporan publik, statistik dashboard, riwayat klaim, dan log audit status.
3. **UPDATE:** Pembaruan data laporan oleh pemilik, perubahan status laporan oleh admin, dan pembaruan profil pengguna.
4. **DELETE:** Penghapusan laporan oleh pemilik/admin dengan perlindungan integritas referensial (kategori dan lokasi yang masih memiliki relasi aktif dilarang dihapus).

### 4.5 Pencarian Konvensional & Kamus Sinonim
Pencarian barang mengandalkan pencocokan teks SQL konvensional yang diperkuat oleh kamus sinonim manual pada tabel `search_synonyms`. Ketika pengguna mengetik istilah *"wallet"*, mesin secara deterministik memperluas klausa pencarian untuk turut mencocokkan kata *"dompet"*. Fitur ini murni aturan deterministik tanpa menggunakan layanan AI atau Machine Learning eksternal.

### 4.6 Alur Transaksi Atomik Verifikasi Klaim
Persetujuan klaim dieksekusi di dalam blok transaksi basis data PDO:
```php
$db->beginTransaction();
try {
    // 1. Update status klaim menjadi 'approved'
    // 2. Update status barang temuan menjadi 'returned'
    // 3. Update laporan barang hilang terkait menjadi 'resolved'
    // 4. Tolak seluruh klaim pending lain yang bersaing pada barang ini
    // 5. Catat perubahan ke tabel status_histories
    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
}
```

---

## BAB V PENGUJIAN SISTEM (TESTING)

### 5.1 Metodologi Pengujian Black-Box
Pengujian dilakukan menggunakan pendekatan *Black-Box Testing* yang mengevaluasi fungsionalitas sistem berdasarkan masukan dan luaran tanpa memperhatikan struktur internal kode program, dikombinasikan dengan pengujian integrasi otomatis melalui skrip `tests/run_tests.php`.

### 5.2 Tabel Pelaksanaan & Hasil Uji Sistem
Pengujian mencakup 17 skenario pengujian utama:

| ID | Skenario Uji | Aksi / Input | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| TC-01 | Registrasi Akun Mahasiswa | Input nama, email kampus, password | Akun tersimpan dengan hash BCrypt | Akun berhasil dibuat ID > 0 | PASS |
| TC-02 | Login dengan Kredensial Valid | Input email dan sandi yang benar | Login sukses, sesi tersimpan | Berhasil masuk ke sistem | PASS |
| TC-03 | Login dengan Sandi Salah | Input email benar dengan sandi keliru | Sistem menolak dan menampilkan pesan galat | Autentikasi ditolak | PASS |
| TC-04 | Logout Pengguna | Klik tombol keluar | Sesi dihancurkan, kembali ke status tamu | Sesi terhapus aman | PASS |
| TC-05 | Pembuatan Laporan Barang Hilang | Formulir hilang terisi lengkap | Laporan tersimpan dengan kode referensi unik | Laporan terbit di database | PASS |
| TC-06 | Pembuatan Laporan Temuan | Formulir temuan + ciri khusus rahasia | Data tersimpan, ciri rahasia terisolasi | Laporan temuan berhasil dibuat | PASS |
| TC-07 | Proteksi Ciri Rahasia Publik | Akses publik ke detail barang | Field private_details disaring | Ciri rahasia tidak bocor | PASS |
| TC-08 | Ekspansi Kamus Sinonim | Cari kata kunci 'dompet' | Query memperluas istilah ke 'wallet' | Sinonim diekspansi presisi | PASS |
| TC-09 | Pemfilteran Jenis Laporan | Filter type=lost | Hanya barang hilang yang ditampilkan | Data terfilter akurat | PASS |
| TC-10 | Edit Laporan Milik Sendiri | Modifikasi judul laporan milik akun login | Perubahan tersimpan di database | Judul terbarui | PASS |
| TC-11 | Pengajuan Klaim Barang Temuan | Akun lain mengajukan klaim kepemilikan | Klaim tercatat dengan status 'pending' | Klaim baru tersimpan | PASS |
| TC-12 | Pencegahan Klaim Duplikat | Mengajukan klaim kedua pada barang sama | Sistem mendeteksi dan menolak pengajuan | Klaim ganda dicegah | PASS |
| TC-13 | Transaksi Persetujuan Klaim | Admin menyetujui klaim kepemilikan | Barang dialihkan ke returned & lost ke resolved | Status berubah serentak | PASS |
| TC-14 | Audit Log Status History | Transisi status operasional barang | Log aktivitas tercatat di status_histories | Log riwayat tersimpan | PASS |
| TC-15 | Validasi Keamanan Token CSRF | Kirim request dengan token palsu | Permintaan ditolak dengan galat sesi | Token palsu ditolak | PASS |
| TC-16 | Validasi Formulir Kosong | Submit data kosong pada form registrasi | Pesan galat spesifik dimunculkan | Error validasi tertangkap | PASS |
| TC-17 | Perlindungan Hapus Kategori | Hapus kategori yang memiliki relasi aktif | Penghapusan ditolak demi integritas FK | Integritas data terjaga | PASS |

### 5.3 Evaluasi Hasil Pengujian
Berdasarkan eksekusi skrip pengujian otomatis, sistem TitikTemu memperoleh tingkat keberhasilan **100% (17 skenario lulus)**. Seluruh batasan keamanan, integritas data relasional, dan transaksi klaim bekerja sesuai spesifikasi akademis yang ditetapkan.

---

## BAB VI RENCANA PENERAPAN & PEMELIHARAAN

### 6.1 Penerapan Lingkungan Lokal (Localhost Deployment)
Sistem TitikTemu telah siap dioperasikan langsung pada lingkungan lokal penguji:
1. Pastikan server web Apache dan MySQL aktif pada XAMPP atau Laragon.
2. Buat database baru bernama `titiktemu_db` melalui phpMyAdmin.
3. Impor berkas master SQL yang telah disediakan pada `database/titiktemu.sql`.
4. Sesuaikan kredensial username dan password basis data pada file `config/database.php` (default: root tanpa kata sandi).
5. Buka web browser dan akses URL: `http://localhost/TitikTemu/public/`
6. Gunakan akun demo yang telah disediakan untuk pengujian:
   - **Administrator:** `admin@titiktemu.test` (password: `admin123`)
   - **Mahasiswa:** `student@titiktemu.test` (password: `student123`)

### 6.2 Prosedur Penerapan Cloud Masa Depan
Apabila sistem akan dipublikasikan secara daring di masa depan, langkah-langkah yang direkomendasikan adalah:
1. Menyiapkan Virtual Private Server (VPS) berbasis Linux Ubuntu 24.04 LTS.
2. Mengonfigurasi Nginx sebagai web server utama dan reverse proxy untuk PHP-FPM 8.3.
3. Mengaktifkan sertifikat keamanan SSL/TLS gratis dari Let's Encrypt guna menjamin enkripsi HTTPS.
4. Mengonfigurasi firewall UFW dan mengamankan port basis data agar hanya dapat diakses secara lokal (*localhost only*).
5. Mengatur hak akses direktori penyimpanan berkas (`chmod 755` dan kepemilikan user `www-data`).

### 6.3 Strategi Pencadangan & Pemeliharaan Berkala
- **Pencadangan Basis Data Otomatis:** Menjadwalkan cron job harian pada jam 02:00 dini hari untuk mengekspor database menggunakan perintah `mysqldump` terkompresi.
- **Pembersihan Log & Berkas Sampah:** Melakukan rotasi berkas log `storage/logs/app.log` setiap bulan agar ukuran berkas tidak membebani ruang penyimpanan server.
- **Pemeliharaan Kamus Kata Kunci:** Mengevaluasi log pencarian pengguna yang tidak menghasilkan luaran untuk ditambahkan padanan istilah barunya ke dalam tabel `search_synonyms`.

---

## BAB VII KESIMPULAN & SARAN

### 7.1 Kesimpulan
Proyek pengembangan sistem informasi **TitikTemu** berhasil diselesaikan secara mandiri sesuai dengan seluruh kriteria fungsional dan teknis yang disyaratkan dalam mata kuliah Pemrograman Berbasis Web:
1. Menghasilkan platform berbasis web dinamis yang menghubungkan pelapor barang hilang dan penemu barang di lingkungan kampus secara terpusat dan terorganisasi.
2. Memenuhi persyaratan integritas basis data relasional ternormalisasi hingga Third Normal Form (3NF) lengkap dengan Primary Key, Foreign Key, dan transaksi atomik.
3. Menerapkan operasi CRUD penuh yang terhubung nyata dengan MySQL/MariaDB menggunakan PDO Prepared Statements.
4. Menghadirkan antarmuka pengguna bertema *Campus Archive / Editorial Utility* yang berkarakter, responsif, dan terbebas dari pola generic AI.
5. Mematuhi batasan ketat tanpa dependensi AI eksternal, dengan mengandalkan pencocokan SQL konvensional dan kamus sinonim terkurasi.

### 7.2 Saran Pengembangan Masa Depan
1. **Integrasi Notifikasi Instan:** Menambahkan integrasi gateway WhatsApp atau email SMTP untuk memberikan pemberitahuan real-time kepada mahasiswa saat klaim mereka disetujui atau saat ada laporan barang yang cocok.
2. **Pencetakan Berita Acara Digital:** Menyediakan fitur cetak otomatis formulir tanda terima serah-terima barang dalam format PDF resmi bertanda tangan digital pos keamanan kampus.
3. **Peta Interaktif Kampus:** Mengembangkan visualisasi peta denah gedung kampus interaktif berbasis SVG/Leaflet untuk mempermudah penunjukan titik lokasi penemuan barang secara visual.
