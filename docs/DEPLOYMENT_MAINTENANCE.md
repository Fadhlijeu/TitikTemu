# TitikTemu — Deployment & Maintenance Plan
## Rencana Penerapan Lingkungan Produksi & Pemeliharaan Berkala

**Nama Proyek:** TitikTemu  
**Lingkungan Primer Saat Ini:** Localhost Development (XAMPP / Laragon, Apache, MySQL)  
**Lingkungan Target Masa Depan:** VPS Cloud Linux / Managed Container Web Server  

---

## 1. Lingkungan Implementasi Lokal (Current Deployment)
Website TitikTemu berjalan secara penuh pada server web lokal:
- **Server:** Apache HTTP Server
- **PHP Runtime:** PHP 8.2+ / 8.3+
- **Database Engine:** MySQL 8.0+ / MariaDB 10.4+
- **Akses URL:**
  `http://localhost/TitikTemu/public/` atau `http://localhost/titiktemu/public/`
- **Konfigurasi Database:** Dikelola melalui file `config/database.php` (terpisah dari kode logika).

---

## 2. Rencana Penerapan Masa Depan (Future Production Deployment)

### A. Arsitektur Server Produksi
1. **Operating System:** Ubuntu Server 24.04 LTS (x86_64).
2. **Web Server:** Nginx (Reverse Proxy & Static Asset Caching) + PHP-FPM 8.3.
3. **Database Server:** Managed MySQL Cloud Instance (Private VPC Network) dengan replikasi berkala.
4. **SSL / TLS:** Let's Encrypt Wildcard Certificate (HTTPS Enforced, HSTS aktif).
5. **Storage:** Cloud Object Storage (S3-compatible) untuk folder unggahan `storage/uploads/` dengan batas kuota dan anti-eksekusi file skrip.

### B. Prosedur Migrasi ke Produksi
1. Clone repository GitHub TitikTemu ke direktori `/var/www/titiktemu`.
2. Buat file `.env` atau konfigurasi `config/database.php` berbasis variabel lingkungan (*environment variables*).
3. Atur permission folder penyimpanan:
   ```bash
   chmod -R 755 /var/www/titiktemu
   chown -R www-data:www-data /var/www/titiktemu/storage
   chmod -R 775 /var/www/titiktemu/storage/uploads
   ```
4. Impor database master dari `database/titiktemu.sql` ke instans MySQL produksi.
5. Konfigurasi virtual host Nginx untuk mengarahkan document root ke direktori `/var/www/titiktemu/public`.
6. Nonaktifkan `display_errors` di `php.ini` produksi dan arahkan seluruh logging ke `/var/www/titiktemu/storage/logs/app.log`.

---

## 3. Strategi Pencadangan (Backup Strategy)
- **Database Backup:** Cron job harian yang mengeksekusi `mysqldump` terenkripsi GPG dan diunggah ke secondary backup bucket:
  ```bash
  0 2 * * * mysqldump -u titiktemu_user -p'SECRET' titiktemu_db | gzip > /backups/db_$(date +\%F).sql.gz
  ```
- **Storage Backup:** Sinkronisasi snapshot harian folder berkas bukti dan foto laporan menggunakan `rsync` inkremental.

---

## 4. Rencana Pemeliharaan & Monitoring (Maintenance Plan)
1. **Audit Log & Activity Review:** Meninjau secara periodik log perubahan status (`status_histories`) dan berkas log error sistem (`storage/logs/app.log`).
2. **Pembersihan Berkas Sampah (Garbage Collection):** Menghapus foto dari laporan yang dibatalkan atau ditolak setelah masa retensi 90 hari.
3. **Penyempurnaan Kamus Sinonim:** Menambahkan istilah dan alias baru yang sering digunakan mahasiswa kampus pada tabel `search_synonyms`.
4. **Pembaruan Keamanan:** Menerapkan patch keamanan sistem operasi dan runtime PHP secara berkala setiap kuartal.
