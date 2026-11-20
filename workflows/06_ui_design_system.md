# TitikTemu 2.0 — UI Design System Specification
## Organic Editorial Interface (Campus Archive Evolution)

---

## 1. Filosofi & Prinsip Desain
TitikTemu 2.0 mengadopsi konsep **Organic Editorial Interface**, perpaduan antara disiplin arsip akademis, kehangatan tipografi editorial (*editorial typography*), kelembutan permukaan taktil (*tactile digital surfaces*), dan animasi halus yang bermakna (*purposeful motion design*).

### Pilar Desain Utama:
1. **Anti-AI-Slop:** Menghindari pola antarmuka generik buatan AI (gradien ungu neon berlebihan, kartu dekoratif mengambang tanpa fungsi, dan tombol dengan sudut membulat berlebihan).
2. **Karakter Editorial Berkontras:** Mengombinasikan font serif elegan (*Instrument Serif*) untuk judul utama dan font sans-serif presisi (*Manrope*) untuk elemen antarmuka, serta monospace (*JetBrains Mono*) untuk data kode referensi.
3. **Respon Multi-Perangkat (Mobile-First Responsiveness):** Setiap layout dirancang agar tampil optimal dari layar terkecil (320px) hingga layar lebar (1920px), dengan transisi fluid menggunakan `clamp()`.
4. **Motion yang Bernapas:** Animasi halus untuk transisi halaman (*page entrance*), pengungkapan saat digulir (*scroll reveal*), dan umpan balik mikro (*micro-interactions*), dengan dukungan penuh terhadap `prefers-reduced-motion`.

---

## 2. Token Desain (CSS Custom Properties)

```css
:root {
  /* Color Palette */
  --tt-bg: #f7f5ef;
  --tt-surface: #fffefa;
  --tt-ink: #202923;
  --tt-ink-light: #3a4742;
  --tt-forest: #244b3c;
  --tt-forest-hover: #1b3a2f;
  --tt-forest-light: #eaf1ed;
  --tt-coral: #e47758;
  --tt-coral-hover: #cf6648;
  --tt-coral-light: #faece7;
  --tt-sage: #aabba9;
  --tt-muted: #737c74;
  --tt-border: #e3ded2;
  --tt-border-subtle: #eae6db;
  --tt-white: #ffffff;

  /* Typography */
  --tt-font-display: "Instrument Serif", Georgia, serif;
  --tt-font-body: "Manrope", Inter, system-ui, sans-serif;
  --tt-font-mono: "JetBrains Mono", ui-monospace, monospace;

  /* Corner Radii */
  --tt-radius-xs: 4px;
  --tt-radius-sm: 6px;
  --tt-radius-md: 12px;
  --tt-radius-lg: 20px;
  --tt-radius-xl: 28px;

  /* Shadows */
  --tt-shadow-subtle: 0 1px 3px rgba(32, 41, 35, 0.04);
  --tt-shadow-soft: 0 8px 24px rgba(32, 41, 35, 0.06);
  --tt-shadow-float: 0 20px 50px rgba(32, 41, 35, 0.1);

  /* Transitions */
  --tt-transition-fast: 0.18s cubic-bezier(0.16, 1, 0.3, 1);
  --tt-transition-base: 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  --tt-transition-smooth: 0.5s cubic-bezier(0.25, 1, 0.5, 1);

  /* Layout */
  --tt-max-width: 1240px;
  --tt-header-height: 72px;
}
```

---

## 3. Breakpoint Responsif Multi-Device

| Breakpoint | Target Layar | Perilaku Layout |
|---|---|---|
| `< 480px` | Small / Standard Mobile (320px – 430px) | Single column, menu drawer hamburger, filter compact collapsible, tabel beralih ke cards |
| `480px - 767px` | Large Mobile / Phablet | Penataan form 2 kolom proporsional, grid katalog 1-2 kolom |
| `768px - 1023px` | Tablet Portrait (768px) | Sidebar ringkas, grid katalog 2-3 kolom, hero 2-kolom terpusat |
| `1024px - 1279px` | Tablet Landscape / Laptop (1024px - 1280px) | Horizontal nav lengkap, sidebar operasional penuh |
| `≥ 1280px` | Desktop & Wide Screen (1440px+) | Layout asimetris editorial lengkap, padding optimal |

---

## 4. Sistem Motion & Micro-Interactions

1. **Header & Hero Entrance:**
   - Header muncul lembut dari atas (`opacity: 0` -> `1`, `translateY: -8px`).
   - Headline editorial muncul dengan jeda halus (`stagger: 0.08s`).
2. **Scroll Reveal:**
   - Bagian statistik dan katalog muncul saat mencapai viewport menggunakan `IntersectionObserver` atau GSAP `ScrollTrigger`.
3. **Item Cards:**
   - Hover memicu elevasi halus (`transform: translateY(-4px)`), gambar membesar sedikit (`scale: 1.03`), bayangan beralih ke `--tt-shadow-soft`.
4. **Mobile Drawer Navigation:**
   - Drawer slide-in mulus dari sisi kanan/bawah dengan backdrop blur, penutupan dengan tombol ESC, pencegahan scroll body (`overflow: hidden`).
5. **Reduced Motion:**
   - Semua transisi dinonaktifkan secara otomatis bagi pengguna yang mengaktifkan preferensi `@media (prefers-reduced-motion: reduce)`.
