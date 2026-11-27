# TitikTemu — Campus 3D & Interactive Indoor Map Architecture

Dokumen teknis ini menjelaskan arsitektur, format data geometri denah, model sumber data, dan prosedur pengembangan fitur **Peta Kampus 3D & Denah Lantai Interaktif** untuk **Universitas Gunadarma Kampus K (Karawaci)**.

---

## 1. Sumber Data & Transparansi Informasi

| Subjek | Status Verifikasi | Sumber & Catatan |
|---|---|---|
| Alamat Kampus K (`Jl. Kelapa Dua Raya No. 93`) | **Terverifikasi Resmi** | Halaman lokasi resmi `gunadarma.ac.id` |
| Keberadaan Gedung 1 & Gedung 2 bersebelahan (Gedung 2 = 12 Lantai) | **Terverifikasi Resmi** | Pengumuman Fakultas Psikologi Gunadarma (`fpsi.gunadarma.ac.id`, Mei 2023) |
| Ruang LEPKOM `K174` (Gedung 1 Lt. 7), `K275` & `K276` (Gedung 2 Lt. 7) | **Terverifikasi Eksistensi** | Jadwal kursus LEPKOM PTA 2026/2027 (`vm.lepkom.gunadarma.ac.id`); posisi tepat dinding belum disurvei |
| Denah Gedung 2 Lantai `1, 2, 3, 9, 11, 12` | **Direkonstruksi dari Sketsa** | Rekonstruksi vektor aproksimatif dari 2 foto sketsa pengguna; kode seperti `2105` & `2305` adalah *placeholder* |
| Denah Gedung 2 Lantai `4–8, 10` & Gedung 1 Lantai `1–8` | **UNVERIFIED / PLACEHOLDER** | Belum memiliki referensi denah resmi; hanya menampilkan poros lift/tangga + blok zona sementara |

---

## 2. Arsitektur 4 Level Visualisasi (`public/map.php` + `public/assets/js/campus-map.js`)

- **Level A (`campus`) — 3D Kampus Overview**:
  Menggunakan **Three.js v0.147.0** (lokal di `public/assets/vendor/three/`, nol CDN runtime) dengan pencahayaan siang hari, bayangan terukur (`1024x1024`), tapak Kampus K + Jl. Kelapa Dua Raya, **Gedung 1 (8 lantai)**, dan **Gedung 2 (12 lantai)** yang masing-masing dapat di-hover dan diklik via `THREE.Raycaster`. Jika WebGL tidak tersedia, sistem otomatis beralih ke **2D Isometric SVG Fallback**.
- **Level B (`building`) — Eksplorasi Vertikal Gedung & Exploded View**:
  Memusatkan `OrbitControls` ke gedung terpilih, menampilkan daftar lantai vertikal, menyorot lantai aktif, dan menyediakan mode **Terurai (Exploded View)** untuk melihat poros core lift dan pemisahan antar lantai.
- **Level C (`floor`) — Engine Denah 2D SVG Data-Driven**:
  Merender SVG arsitektural (`viewBox="0 0 1000 1200"`) langsung dari `geometry_json` MySQL: ketebalan dinding luar (`14px`) & partisi dalam (`8px`), koridor, simbol lift/toilet/tangga dua arah (`->` / `<-`), ayunan pintu (`D`), pola arsir khusus lantai *placeholder*, serta kontrol pan & zoom.
- **Level D — Seleksi Ruangan & Pencarian Lintas Gedung/Lantai**:
  Setiap `<g class="map-svg-room">` independen dapat di-hover dan diklik untuk memperbarui panel detail ruangan tanpa reload halaman. Pencarian cepat (`/api/map.php?action=search&q=...`) mendukung padanan Indonesia–Inggris (*lift/elevator*, *tangga/stairs*, *toilet/wc*, *perpus/library*, *musholla*, *auditorium*, *2305*, *K275*).

---

## 3. Struktur Skema & Format JSON Denah

Migrasi database tersimpan di [20261127_campus_map_tables.sql](file:///d:/PROJECT/TitikTemu/database/migrations/20261127_campus_map_tables.sql) dan di-sync ke [schema.sql](file:///d:/PROJECT/TitikTemu/database/schema.sql), [seed.sql](file:///d:/PROJECT/TitikTemu/database/seed.sql), dan [titiktemu.sql](file:///d:/PROJECT/TitikTemu/database/titiktemu.sql):

- `campus_buildings`: Identitas gedung (`K1`, `K2`), koordinat massa 3D, jumlah lantai, dan catatan sumber.
- `campus_floors`: Metadata lantai (`floor_number`, `source_status`, `source_note`) terpisah dari `geometry_json` (`footprint`, `corridors`, `walls`, `doors`, `stairs`, `entrances`).
- `campus_rooms`: Metadata ruangan (`room_code` unik per gedung+lantai, `room_name`, `category`, `status`, `description`) terpisah dari bounding geometry (`{type, x, y, w, h}`).

### Cara Menambah / Memperbarui Lantai Baru
Edit definisi pada [campus_map_data.php](file:///d:/PROJECT/TitikTemu/database/campus_map_data.php) lalu sinkronkan ulang via `CampusMapSeeder::seed()` / `CampusMapSeeder::exportSql()` tanpa perlu mengubah logika interaksi JavaScript di [campus-map.js](file:///d:/PROJECT/TitikTemu/public/assets/js/campus-map.js).
