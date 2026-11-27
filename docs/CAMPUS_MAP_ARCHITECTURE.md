# TitikTemu — Arsitektur Peta Kampus 3D & Denah Lantai (Gunadarma Kampus K)

Dokumen teknis ini menjelaskan arsitektur visualisasi **3D Gedung 2 Kampus K** dan **Denah Lantai 2D SVG Interaktif** pada route `/map.php`.

---

## 1. Fokus & Struktur Bangunan (Gedung 2 Kampus K — 12 Lantai)

- **Bentuk Massa L-Terbalik (*Inverted-L*)**:
  Seluruh 12 lantai mengikuti bentuk L-terbalik (sayap utara penuh menampung inti `Lift 1` & `Lift 2` berhadapan, `Toilet`, `Tangga Utama`, dan ruang timur laut; batang selatan menampung koridor tengah lapang beserta ruang-ruang sayap Barat & Timur). Area sisi barat daya di luar lekukan dinding bangunan (`Tanah Kosong`) digambarkan di luar batas bangunan.
- **Ringkasan Tata Letak Per Lantai**:
  - **Lantai 1**: `Lobi Utama`, `Pos Security`, `Lift 1` & `Lift 2` (pintu saling berhadapan), `Toilet A/B`, lorong di samping toilet menuju `Ruangan 2105` (pintu akses samping), serta dua tangga.
  - **Lantai 2**: `Selasar Lantai 2`, `Void Atrium` terbuka di sisi kanan untuk melihat ke arah `Lobi Utama Lantai 1`, `Ruangan Tengah` & `Ruangan Timur`, tanpa penyekat dinding di sebelah tangga utama.
  - **Lantai 3**: Akses `Jembatan Penghubung` sisi barat (`Barat = 4 ruang non-kelas` termasuk `Sekdos` & `Ruangan`; `Timur = 4 ruang` meliputi `Musholla`, `Ruangan`, `Perpustakaan` berhadapan dengan `Sekdos`, dan `Ruang Praktikum` tepat di sebelah `Perpustakaan`).
  - **Lantai 4, 5, 7, 8, 9, 10, 11**: Tata letak konsisten berisi ruang perkuliahan (**5 Kelas di sisi Barat**, **4 Kelas di sisi Timur**).
  - **Lantai 6**: Terdapat `Jembatan Penghubung` di sisi barat sehingga tersusun atas **4 Kelas di sisi Barat** dan **4 Kelas di sisi Timur**.
  - **Lantai 12**: `Auditorium Utama`, `Panggung Auditorium`, dua kompartemen `Toilet` luas, `Lift Berhadapan`, `Selasar Foyer`, dan `Tangga Utama`.

---

## 2. Arsitektur 4 Level (`public/map.php`, `public/assets/js/campus-map.js`)

1. **Level A (`3D Kampus`)**: Model Three.js (`v0.147.0` lokal) berpenampilan Gedung 2 Gunadarma Kampus K (bentuk L-terbalik terekstrusi, kolom struktural ungu, fasad hijau limau & persik atas, kaca biru poros lift/tangga, pelindung matahari jendela, podium kaca lantai 1–2, jembatan Lantai 3 & Lantai 6, serta kompas). Dilengkapi fallback diagram isometrik 2D otomatis bila WebGL nonaktif.
2. **Level B (`3D Gedung`)**: Fokus kamera ke Gedung 2, pemilih Lantai 1–12 vertikal, serta mode **Terurai (Exploded View)**.
3. **Level C (`Denah 2D SVG`)**: Renderer SVG `1000x1240` dari `geometry_json` MySQL dengan dinding L-terbalik, pintu ayun (`D`), tangga dua arah (`->`/`<-`), simbol lift berhadapan, area Void Atrium, Panggung, Jembatan, serta **Kompas U/S/B/T**.
4. **Level D & Pencarian**: Seleksi ruangan independen dan panel info kontekstual + endpoint `/api/map.php?action=search&q=...`.
