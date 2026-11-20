# TitikTemu — Black-Box & Integration Testing
## Hasil Pengujian Fungsional & Keamanan Sistem

**Nama Proyek:** TitikTemu  
**Metodologi Pengujian:** Black-Box Testing & Automated Model Integration Test  
**Waktu Eksekusi:** 2026-11-20  
**Tingkat Kelulusan (Success Rate):** 100% (17 / 17 Skenario Lulus)  

---

## Tabel Pengujian Black-Box Sistem TitikTemu

| ID Pengujian | Skenario Pengujian | Input / Aksi | Hasil yang Diharapkan | Hasil Pengujian Aktual | Status |
|---|---|---|---|---|---|
| **TC-01** | Registrasi Pengguna Baru | Nama: 'Fadhlur Test', Email valid, Sandi: 'secret123' | Akun terdaftar, password terenkripsi BCrypt, ID baru > 0 | Akun berhasil dibuat dengan ID terdaftar | **PASS** |
| **TC-02** | Login Akun Valid | Email terdaftar dan kata sandi benar | Autentikasi berhasil, sesi aman dibuat | Login berhasil, status terautentikasi | **PASS** |
| **TC-03** | Login Akun dengan Sandi Salah | Email terdaftar dengan password acak | Sistem menolak login dan menampilkan pesan galat | Login ditolak, sesi tidak dibuat | **PASS** |
| **TC-04** | Logout Sesi Pengguna | Klik tombol logout | Sesi dihancurkan, hak akses terputus | Sesi terhapus, status guest aktif | **PASS** |
| **TC-05** | Pembuatan Laporan Barang Hilang | Isi judul, kategori, lokasi, tanggal kejadian | Laporan berhasil disimpan ke database | Laporan dibuat dengan kode referensi unik | **PASS** |
| **TC-06** | Pembuatan Laporan Temuan + Ciri Rahasia | Isi form temuan dan catatan private_details | Laporan tersimpan dan ciri rahasia tersimpan di DB | Laporan berhasil disimpan dengan ciri rahasia | **PASS** |
| **TC-07** | Proteksi Informasi Ciri Rahasia Publik | Akses laporan secara publik tanpa login pemilik | Ciri rahasia dan kontak disembunyikan | Field private_details & kontak otomatis disaring | **PASS** |
| **TC-08** | Ekspansi Kamus Sinonim Pencarian | Pencarian kata kunci 'dompet' | Istilah diperluas ke sinonim 'wallet', 'purse' | Sinonim berhasil diekspansi secara deterministik | **PASS** |
| **TC-09** | Filter Laporan Berdasarkan Jenis | Terapkan filter `type=lost` | Hanya laporan barang hilang yang ditampilkan | Query mengembalikan laporan bertipe lost saja | **PASS** |
| **TC-10** | Edit Laporan Milik Sendiri | Ubah judul dan deskripsi laporan miliknya | Perubahan tersimpan dan terbarui di database | Judul terbarui dengan benar | **PASS** |
| **TC-11** | Pengajuan Klaim Barang Temuan | Mahasiswa lain mengajukan klaim atas barang temuan | Klaim tercatat dengan status 'pending' | Klaim berhasil dibuat | **PASS** |
| **TC-12** | Pencegahan Klaim Ganda (Duplicate Guard) | Mengajukan klaim kedua saat klaim pertama pending | Sistem mendeteksi dan menolak klaim duplikat | Klaim ganda terdeteksi dan dicegah | **PASS** |
| **TC-13** | Persetujuan Klaim & Transaksi Database | Admin menyetujui klaim kepemilikan | Klaim disetujui, barang temuan dialihkan ke 'returned', laporan hilang terkait ke 'resolved' | Seluruh status diperbarui dalam 1 transaksi atomik | **PASS** |
| **TC-14** | Audit Log Perubahan Status | Setiap transisi status laporan | Sistem mencatat aktor, status lama, baru, dan catatan | Riwayat tersimpan di tabel `status_histories` | **PASS** |
| **TC-15** | Validasi Token Keamanan CSRF | Verifikasi token valid vs token palsu acak | Token valid diterima, token palsu ditolak | Validasi hash_equals berjalan presisi | **PASS** |
| **TC-16** | Validasi Formulir Kosong / Salah Format | Submit formulir dengan email salah dan sandi kosong | Sistem menghasilkan pesan error spesifik | 2 galat validasi berhasil ditangkap | **PASS** |
| **TC-17** | Pencegahan Hapus Kategori yang Dipakai | Hapus kategori yang memiliki relasi laporan aktif | Penghapusan ditolak demi integritas data | Operasi hapus dibatalkan aman | **PASS** |

---

## Kesimpulan Evaluasi Pengujian
Seluruh skenario pengujian fungsional CRUD, otorisasi peran (*Role-Based Access Control*), integritas referensial basis data, serta keamanan transaksi berhasil dijalankan dan diverifikasi dengan kode kembali sukses 0.
