# AGENT_NOTICE.md
## TitikTemu — Panduan Wajib untuk Setiap Agent

> ⚠️ **BACA INI SEBELUM MENYENTUH SATU PUN FILE DI PROJECT INI.**
> File ini adalah kompas utama. Jika kamu bingung atau baru memulai sesi, baca ulang dari atas.

---

## 🔴 MANDATORY FIRST STEPS (Jangan Pernah Dilewati)

Setiap kali kamu memulai sesi baru di project ini, WAJIB lakukan urutan berikut:

```text
1. Baca AGENT_NOTICE.md ini sampai selesai (file ini)
2. Baca progress.md → pahami status saat ini + riwayat session sebelumnya
3. Baca file workflow yang relevan dengan task kamu di folder workflows/
4. BARU mulai bekerja / menulis kode
```

**Dilarang langsung coding atau memodifikasi file tanpa membaca `progress.md` terlebih dahulu.**

---

## 📌 Project Identity

| Field | Value |
|---|---|
| **Nama Proyek** | TitikTemu |
| **Tipe** | Web Application (Dashboard-First Architecture) |
| **Tech Stack** | PHP Native 8.x + MySQL/MariaDB (3NF) + Bootstrap 5 / CoreUI Free 5.6.0 + Vanilla JS |
| **Repositori** | GitHub (private: `Fadhlijeu/TitikTemu`) |
| **Lokasi Direktori** | `D:/PROJECT/TitikTemu` |
| **Tujuan Utama** | Sistem Informasi Manajemen Barang Hilang dan Temuan Kampus (Lost & Found) berbasis Dashboard & Data Riil |

---

## 🗂️ Navigasi Cepat Workflow

Sebelum mengerjakan komponen spesifik, konsultasikan dokumen panduan terkait:

| Komponen / Task yang Dikerjakan | Baca Dokumen Ini Terlebih Dahulu |
|---|---|
| Visi besar, filosofi, prinsip dasar | [`workflows/00_overview.md`](workflows/00_overview.md) |
| Kebutuhan fungsional & kriteria selesai | [`workflows/01_requirements.md`](workflows/01_requirements.md) |
| Arsitektur sistem, modul, data flow, API | [`workflows/02_architecture.md`](workflows/02_architecture.md) |
| Model data, skema database, DTO | [`workflows/04_data_models.md`](workflows/04_data_models.md) |
| Desain antarmuka, CSS token, CoreUI shell | [`workflows/06_ui_design_system.md`](workflows/06_ui_design_system.md) |
| Roadmap fase pengembangan & Definition of Done | [`workflows/08_milestones.md`](workflows/08_milestones.md) |
| Pemberitahuan lisensi pihak ketiga (CoreUI/BS5) | [`docs/THIRD_PARTY_NOTICES.md`](docs/THIRD_PARTY_NOTICES.md) |
| Riwayat perubahan & memori sesi kerja | [`progress.md`](progress.md) |

---

## ✅ ATURAN WAJIB & STRICT CONSTRAINTS

### 1. Batasan Tech Stack & Dashboard-First UI
- Backend: PHP Native 8.x + PDO Prepared Statements.
- UI: CoreUI Free Bootstrap Admin Template (v5.6.0) + Bootstrap 5. Mandiri secara lokal di `public/assets/vendor/coreui/`.
- **Dilarang memerlukan Node development server** saat dijalankan di localhost / XAMPP / Laragon.
- **Dilarang membuat landing page berorientasi marketing** (hero raksasa, slogan promosi berlebihan, filler text). Halaman publik adalah **Operational Overview Dashboard** berbasis metrik data riil.

### 2. Real Data Only & Zero AI/ML APIs
- Seluruh metrik statistik, daftar laporan, klaim, dan riwayat aktivitas **wajib bersumber dari database MySQL**.
- Dilarang keras melakukan hardcode angka statistik palsu atau kartu dummy di view PHP.
- **Zero External AI / ML APIs**: Seluruh pencarian dan rekomendasi menggunakan query SQL murni dengan kamus sinonim lokal.

### 3. Eksekusi Non-Interaktif & Deterministic
- Semua perintah terminal **wajib bersifat non-interaktif**.
- Jangan jalankan perintah yang menggantung menunggu input keyboard dari pengguna.

### 4. Error Handling & Robustness
- Setiap operasi database wajib dilindungi transaksi atomik (misal: persetujuan klaim).
- Gunakan CSRF protection, hashing BCrypt, input sanitization, dan output escaping (`e()`).

---

## ⛔ LARANGAN KERAS (Don'ts)

```text
❌ DILARANG menghapus atau merombak arsitektur tanpa konfirmasi
❌ DILARANG mengabaikan progress.md di awal maupun akhir sesi
❌ DILARANG menulis kode placeholder dummy (// TODO implement later) pada fitur yang diminta
❌ DILARANG mengubah skema data tanpa rencana migrasi yang jelas
❌ DILARANG hardcode credential, token API, atau konfigurasi rahasia
❌ DILARANG menambahkan hero marketing atau banner promosi berlebihan
```

---

## 🔄 Prosedur Wajib: Update `progress.md`

Setelah menyelesaikan task apa pun, kamu **WAJIB** menambahkan catatan sesi baru pada bagian akhir file `progress.md` dengan format standar.
