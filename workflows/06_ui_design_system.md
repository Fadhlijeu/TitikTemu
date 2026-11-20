# TitikTemu — UI Design System Specification
## CoreUI Dashboard-First Architecture & Design Tokens

---

## 1. Filosofi & Pendekatan Desain
TitikTemu mengadopsi pendekatan **Dashboard-First Application Interface**, didasarkan langsung pada **CoreUI Free Bootstrap Admin Template** (v5.6.0, MIT License) dengan Bootstrap 5. Pendekatan ini mengeliminasi elemen landing page berorientasi pemasaran (seperti hero banner raksasa, slogan promosi berlebihan, atau panel dekoratif pasif) dan menggantikannya dengan antarmuka perangkat lunak manajemen operasional yang sesungguhnya.

### Pilar Desain Utama:
1. **Utility-First Application Shell:** Aplikasi dibungkus dalam shell terpadu: **Sidebar** (fixed/sticky di desktop, collapsible off-canvas drawer di mobile) + **Topbar** (sidebar toggler, live search, breadcrumb navigasi, profil pengguna) + **Main Workspace** (widgets, data tables, filter toolbars, responsive forms).
2. **Peran Ganda Responsif (Role-Based Navigation):** Tiga struktur navigasi independen dan dinamis:
   - **Public Visitor:** Operational Overview, Cari Barang, Ajukan Laporan (Hilang/Temuan), Masuk/Daftar.
   - **Mahasiswa (Student):** Dashboard Saya, Lapor Hilang/Temuan, Status Klaim, Profil Akun.
   - **Administrator:** Pusat Kontrol, Manajemen Laporan, Verifikasi Klaim, Master Kategori, Master Lokasi, Pengguna, Audit Trail.
3. **Data Asli & Metrik Operasional:** Halaman publik maupun admin menampilkan metrik operasional riil dari basis data MySQL (bukan angka dummy atau statistik hardcoded).
4. **Zero Node Server at Runtime:** Seluruh aset vendor CoreUI (`coreui.min.css`, `coreui.bundle.min.js`) disimpan secara lokal di `public/assets/vendor/coreui/` dan dimuat mandiri tanpa memerlukan npm run dev / Vite / Node.js pada server produksi lokal.

---

## 2. Token Desain (CSS Custom Properties)

```css
:root {
  /* Brand Identity - Deep Academic Forest */
  --tt-primary: #285b49;
  --tt-primary-hover: #1e4537;
  --tt-primary-subtle: #eaf1ed;
  
  /* Status Colors */
  --tt-success: #23865a;
  --tt-warning: #b27b10;
  --tt-danger: #cc4c4c;
  --tt-info: #4789c8;
  
  /* Neutral Surfaces */
  --tt-background: #f5f6f8;
  --tt-surface: #ffffff;
  --tt-border: #e2e4e8;
  --tt-border-subtle: #edeef1;
  
  /* Text & Contrast */
  --tt-text-main: #1f2723;
  --tt-text-muted: #6c757d;
  --tt-sidebar-bg: #1c2e26;
  --tt-sidebar-color: rgba(255, 255, 255, 0.85);

  /* Typography */
  --font-family-sans-serif: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  --font-family-monospace: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;

  /* Dimensions */
  --tt-sidebar-width: 256px;
  --tt-topbar-height: 60px;
}
```

---

## 3. Komponen Utama CoreUI

### 1. Dashboard Widget Stats (`.widget-stat`)
Menampilkan kartu metrik dengan angka besar, label deskriptif, aksen warna vertikal, dan ikon SVG terintegrasi:
```html
<div class="widget-stat">
  <div class="widget-stat-number">10</div>
  <div class="widget-stat-label">Total Seluruh Laporan</div>
  <svg class="widget-stat-icon text-primary">...</svg>
</div>
```

### 2. Off-Canvas Sidebar
Di desktop (>992px), sidebar bersifat sticky/fixed dengan lebar 256px. Di mobile (<992px), sidebar tersembunyi dan bertindak sebagai off-canvas drawer yang dapat dipicu melalui tombol hamburger di topbar via CoreUI API (`coreui.Sidebar.getOrCreateInstance()`).

### 3. Data Tables & Filters
Tabel bergaya Bootstrap 5 (`.table .table-hover .align-middle`) dengan pembungkus `.table-responsive` yang mencegah overflow horizontal dan mempertahankan pengalaman scrolling yang mulus.

### 4. Secret Details Box (`.secret-details-box`)
Kotak peringatan khusus dengan styling amber/emas untuk ciri khusus rahasia barang temuan, hanya terlihat oleh pemilik sah dan administrator saat proses moderasi.

---

## 4. Breakpoint Responsif

| Breakpoint | Target Layar | Perilaku Layout |
|---|---|---|
| `< 992px` | Mobile & Tablet Portrait | Sidebar off-canvas (drawer), hamburger di header, widgets 2 kolom, tabel scrollable |
| `≥ 992px` | Laptop & Desktop (1280px - 1440px+) | Sidebar sticky permanen (256px), content fluid dengan margin-left, topbar sticky |

---

## 5. Dokumentasi Lisensi Pihak Ketiga
Lihat `docs/THIRD_PARTY_NOTICES.md` untuk rincian lisensi MIT dari:
- CoreUI Free Bootstrap Admin Template (v5.6.0 / @coreui/coreui 5.2.0)
- Bootstrap 5 (v5.3.x)
