# TitikTemu 2.0 — UI/UX Research & Reference Analysis
## Analisis Pola Desain, Motion, & Arsitektur Frontend

**Dokumen**: `docs/UI_RESEARCH.md`  
**Proyek**: TitikTemu 2.0  
**Tujuan**: Menelaah dan mengadaptasi prinsip antarmuka terbaik dari repositori referensi ke dalam arsitektur PHP Native, Vanilla CSS, dan Vanilla JavaScript tanpa menambahkan framework eksternal yang berat.

---

## 1. Repositori Referensi yang Diteliti

### A. GSAP (GreenSock Animation Platform)
- **Sumber:** [greensock/GSAP](https://github.com/greensock/GSAP)
- **Fokus Telaah:** `gsap.timeline()`, `ScrollTrigger`, `matchMedia()`, dan staggered choreographies.
- **Nilai Manfaat untuk TitikTemu:**
  - Memungkinkan transisi masuk (*entrance sequence*) halaman beranda yang halus dan terasa organik (headline &rarr; subteks &rarr; CTA buttons).
  - Menyediakan penanganan `@media (prefers-reduced-motion)` yang bersih tanpa membebani performa browser ponsel.
- **Hal yang Tidak Diadopsi:**
  - Plugin komersial berbayar (MorphSVG, SplitText) dihindari.
  - Animasi berulang tanpa henti (*infinite loops*) yang mengganggu konsentrasi pengguna dihindari.
- **Pilihan Implementasi:**
  - Mengintegrasikan GSAP v3.12.5 tersemat secara lokal/pinned dengan fallback graceful menggunakan CSS Transitions & `IntersectionObserver` bawaan browser.

### B. Free GSAP Effects (Jay Dickinson)
- **Sumber:** [jaydickinson/free-gsap-effects](https://github.com/jaydickinson/free-gsap-effects)
- **Fokus Telaah:**
  - *Fullscreen / Drawer Hamburger Menu* dengan staggered link reveal.
  - *Collapsible Sidebar* untuk dashboard operasional.
  - *Scroll Reveal* berbasis pergerakan vertikal subtil ($8px - 16px$).
  - *Micro-interactions* pada penekanan tombol dan hover kartu.
- **Nilai Manfaat untuk TitikTemu:**
  - Memberikan solusi navigasi mobile yang elegan di mana menu navigasi tidak sekadar disembunyikan, melainkan muncul sebagai drawer interaktif dengan animasi bertahap.
  - Membantu refactor kartu barang (*item cards*) agar terasa hidup saat di-hover tanpa layout shifting.

### C. Tabler (Open-source Dashboard UI)
- **Sumber:** [tabler/tabler](https://github.com/tabler/tabler)
- **Fokus Telaah:**
  - Pola kartu metrik (*Stat Boxes*) dengan perbandingan numerik yang tegas.
  - Tata letak tabel responsif yang tetap terbaca pada layar 320px–480px.
  - Pengelompokan status badge yang informatif dan memenuhi standar kontras WCAG AA.
- **Nilai Manfaat untuk TitikTemu:**
  - Mengembangkan tampilan dashboard mahasiswa dan kontrol panel admin agar berkarakter operasional yang rapi tanpa perlu mengimpor library Bootstrap.

### D. shadcn/ui
- **Sumber:** [shadcn-ui/ui](https://github.com/shadcn-ui/ui)
- **Fokus Telaah:**
  - Hierarki komponen modular, varian tombol (`primary`, `secondary`, `outline`, `ghost`, `danger`), dan states interaktif (`focus-visible` ring).
  - Perilaku modal dialog dan drawer mobile yang mudah diakses dengan keyboard (ESC to close, backdrop click).
- **Nilai Manfaat untuk TitikTemu:**
  - Mengarahkan standardisasi form inputs, focus rings dengan outline 2px dan offset, serta pesan error terstruktur.

### E. Lucide Icons
- **Sumber:** [lucide-icons/lucide](https://github.com/lucide-icons/lucide)
- **Fokus Telaah:**
  - Bahasa ikon vektor 24x24 konsisten dengan ketebalan garis 2px.
- **Nilai Manfaat untuk TitikTemu:**
  - Menggunakan ikon SVG inline atau aset lokal yang seragam di seluruh antarmuka publik, mahasiswa, dan administrator.

---

## 2. Kesimpulan Pilihan Teknis
1. **Animasi:** Kombinasi CSS Custom Properties transitions untuk interaksi mikro + GSAP / `IntersectionObserver` untuk entrance & scroll choreography.
2. **Komponen:** Menghapus seluruh inline styles dan menggantinya dengan kelas CSS terstandarisasi (`tokens.css`, `base.css`, `layout.css`, `components.css`, `motion.css`).
3. **Responsivitas:** Mendukung 7 tingkat breakpoint dari 320px hingga 1440px+.
