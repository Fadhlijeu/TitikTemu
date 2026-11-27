Worked for 35s

Konsepnya jelas: TitikTemu akan memiliki sistem Indoor Campus Map untuk Universitas Gunadarma Kampus K (Karawaci), dengan visualisasi gedung 3D dan navigasi ruangan 2D.

Saya menyarankan sistem ini dibangun sebagai fitur terintegrasi, bukan aplikasi peta terpisah.

Ada satu keputusan teknis penting: jangan membuat 12 gedung sebagai model 3D yang seluruh detail interiornya harus dimodelkan satu per satu. Gunakan pendekatan 3D Building Shell + Interactive 2D Floor Plan. Lebih realistis untuk dikembangkan, lebih ringan, dan lebih mudah diperbarui.

Saya juga sudah melihat dua gambar skema yang kamu lampirkan. Informasi yang bisa dibaca antara lain:

- Lantai 1: lobi, security, lift, toilet, ruang, dan tangga.

- Lantai 2: lift, toilet, ruang, dan tangga.

- Lantai 3, 9, 11, dan 12: terdapat sketsa tambahan dengan fungsi ruang seperti kelas, auditorium, toilet, lift, dan beberapa area lainnya.

Sketsa ini akan menjadi referensi awal, bukan blueprint final. Ukuran, posisi, dan detail konstruksi tidak boleh dianggap akurat.

### 1\. Research: Gunadarma Kampus K

Saya menemukan beberapa informasi yang cukup berguna untuk menentukan struktur awal model.

![Auditorium Kampus Universitas Gunadarma yang Terletak di Karawaci Berada di Kampus Mana? - Suara Merdeka Jogja](https://images.openai.com/static-rsc-4/2rrEbS7slNHwAeM3eX40Tg5ZgxdSsNATT3khFOe0W5fK7HDfqKdwSaQrfGKd-Y9_kmi9PI5kJHIssI50x_CnTK1qzWrSKNSVxx6f71mjVovGICnIto-Zp2ZDoae88VeqZxYoAK2G3MAXjUr8Nd2MCwDcPjkHPUXPgXRfuws8FZN1wllg3wA-FFwfwESgWjgb?purpose=fullsize)

Universitas Gunadarma Kampus K

Jl. Kelapa Dua Raya No. 93, Kabupaten Tangerang, Banten

Kampus Karawaci

Informasi yang berhasil diverifikasi

- Gedung 2 berada tepat di samping Gedung 1 dan direncanakan memiliki 12 lantai. Informasi ini dipublikasikan oleh Prodi Psikologi Gunadarma pada 2023. Prodi Psikologi +1

- Kampus K memiliki penempatan kelas di kedua gedung. Pengumuman resmi LEPKOM 2026/2027 mencantumkan Gedung 1 lantai 7 (K174) serta Gedung 2 lantai 7 (K275 dan K276). Universitas Gunadarma

- Auditorium juga muncul dalam informasi mengenai fasilitas Kampus K, tetapi posisi dan lantainya belum bisa dianggap terverifikasi dari sumber resmi yang ditemukan. Sastrawacana.id

- Alamat kampus dikonfirmasi pada halaman lokasi resmi Universitas Gunadarma. Universitas Gunadarma

  Catatan: sumber publik belum menyediakan blueprint arsitektur lengkap atau denah resmi setiap lantai.

Referensi tambahan:

- [Pembangunan Gedung ke-2 Kampus K – Gunadarma](https://fpsi.gunadarma.ac.id/psikologi/2023/05/29/pembangunan-gedung-ke-2-kampus-k-karawaci/?utm_source=chatgpt.com)

- [Pengumuman jadwal LEPKOM 2026/2027](https://www.vm.lepkom.gunadarma.ac.id/pengumuman/karawaci-k-jadwal-kursus-periode-pta-2026-2027?utm_source=chatgpt.com)

- [Denah Kampus Universitas Gunadarma](https://pasca.gunadarma.ac.id/magister/msi/?page_id=2380&utm_source=chatgpt.com)

Implikasi untuk desain: model harus memisahkan Gedung 1 dan Gedung 2. Gedung 2 menjadi prioritas pemodelan interior karena sudah ada sketsa enam lantai yang bisa dijadikan referensi awal. Gedung 1 juga dibuat sebagai objek 3D, tetapi denah interiornya harus menunggu data yang lebih akurat.

### 2\. Konsep interaksi yang saya rekomendasikan

### Campus Map Experience

LEVEL 01 · CAMPUS VIEW

Tampilan 3D seluruh kampus

![3D University Building Design by byDelign on Dribbble](https://images.openai.com/static-rsc-4/6o6Xgwze19fQ1x0oLL43Mhr8c4TESJxpxrxsqV_9ce4yWBsixeydQ5TvLZPSmsSwXnoKcQkRjujZVzlp4mu5trlcv3vziMpCziU0OYVxSJ5PWtkhDsHyKPUHsl3OCzIO-840158fzH2o4SmM2Gw_-WszFjyEpvKMuvTeewL1vGOj5jVBHBhh3F9dG3Asnazk?purpose=fullsize)

Pengguna melihat lingkungan kampus, dua gedung utama, dan memilih gedung.

LEVEL 02 · BUILDING VIEW

Klik gedung untuk masuk ke denah

![Ardeşen Belediye Binası Kamu Binaları Yarışması :: Behance](https://images.openai.com/static-rsc-4/X4evxXvc_U79v9vhrYOA2NMx479noddOBqlo0aT_VaUhs--9sSU1kTd4G08zJFs7kK7N1ASVgYQVg4fviQDA5_vnUn7Aw0uZkTxQp4k0IQyAW37H0KiDlG1eXHRq-tf4rJIQsaUwa0FYQByGH-Wi8bT4DE1Ksyn18auRXyagRWjpaT8XHVjsgKTecE4KewMx?purpose=fullsize)

Gedung yang dipilih dapat diperbesar atau ditampilkan sebagai bangunan bertingkat. Pengguna memilih lantai.

LEVEL 03 · FLOOR PLAN

Denah 2D interaktif

![5850 Canoga Ave, Woodland Hills, CA 91367 - Office for Lease | LoopNet](https://images.openai.com/static-rsc-4/i87xPiueincGlXRbyvOolDxSb03VDbK9wDh8df9AaVj-lWxbWwtk8CZenxVNjSS10BhqIQCbITy_BUaIELDl8aqgjRkrVGF0vLcZX00FIOcB2vMa7w5F7SNuRsY4nkxTQswnFcwAYo-ttOHC9sLpjwoKDjpj-uOtIfHALfmNs8UbHHrFpVewAVwppF23aGzI?purpose=fullsize)

Pengguna melihat ruang, koridor, toilet, lift, tangga, dan fasilitas lainnya.

LEVEL 04 · ROOM SELECTION

Klik ruangan

![Archilogic | Spatial data platform for AI-powered buildings](https://images.openai.com/static-rsc-4/1ZkLXd3wmlFCFLD52tbshZPBrHNtt5kSOXjJS1s9zWUegffrdJ6S804EK6jQUh_9aUlSziW6drpQYZXc_XzhIgfic79nd8eKAnsRgWl73o_jemSvfGmeJSJqBsGymgok22I9ISfCWkAV-2rB_BrHJaB1r99TmYxjJTEWBnYx2VBqbnupQFjksLcFVyoflt5Y?purpose=fullsize)

Ruangan berubah menjadi selected state, lalu panel informasi menampilkan identitas ruangan, gedung, lantai, dan kategori.

Satu hal penting: saya merekomendasikan denah 2D dibuat menggunakan SVG interaktif, bukan gambar JPG/PNG. Dengan begitu, setiap ruangan merupakan objek tersendiri yang bisa diklik, diberi warna, diberi label, dan diperbarui.

### 3\. Mega Prompt untuk Agent

Prompt ini dibuat berdasarkan repository yang saya periksa, bukan template proyek baru.

Ada beberapa batasan yang harus dipertahankan:

- Backend saat ini PHP Native 8.x + MySQL/MariaDB.

- UI menggunakan CoreUI, Bootstrap 5, dan Vanilla JS.

- Tidak boleh mengubah sistem Lost & Found yang sudah berjalan.

- Tidak membutuhkan Node development server.

- Seluruh fitur baru harus terintegrasi dengan struktur aplikasi saat ini.

Saya menggunakan asumsi bahwa targetnya adalah Gedung 1 dan Gedung 2, dengan pemetaan seluruh lantai Gedung 2 (1–12). Jika yang dimaksud adalah 12 gedung berbeda, spesifikasi cakupannya perlu disesuaikan.

# MASTER IMPLEMENTATION PLAN

# TITIKTEMU — GUNADARMA CAMPUS 3D & INDOOR MAP SYSTEM

**Repository:** `Fadhlijeu/TitikTemu`
**Feature:** Gunadarma Campus Indoor Navigation
**Location:** Universitas Gunadarma Kampus K, Karawaci, Tangerang
**Primary Scope:** Gedung 1 & Gedung 2
**Priority:** Gedung 2, Lantai 1–12

---

# 1. MISSION

Develop an interactive 3D and 2D indoor campus mapping system directly integrated into the existing TitikTemu application.

The system must allow students to:

1. View the Gunadarma Kampus K environment in 3D.
2. Select a building.
3. Explore its floors.
4. Switch to an interactive 2D floor plan.
5. Select individual rooms and facilities.
6. View room information and location details.

This is not a static architectural illustration.

The result must be a functional, navigable, interactive campus map with an architecture that supports future expansion.

The initial campus structure:

- Gedung 1
- Gedung 2 (12 floors)

Do not assume that both buildings have identical floor layouts.

# 2. MANDATORY REPOSITORY AUDIT

Before implementation:

1. Read `AGENT_NOTICE.md` completely.
2. Read `progress.md` and understand the latest development state.
3. Review relevant files inside `workflows/`.
4. Inspect the existing routing, controllers, views, database models, assets, and application shell.
5. Inspect existing location management functionality.
6. Identify the appropriate integration point for the new campus map.

Important existing architecture:

- PHP Native 8.x
- MySQL / MariaDB
- PDO
- Bootstrap 5
- CoreUI 5.6.0
- Vanilla JavaScript
- Existing dashboard-first application architecture.

Do not introduce a separate frontend framework or Node development server.

Do not rebuild the application from scratch.

Do not break existing authentication, RBAC, reports, claims, locations, or administration functionality.

The campus map must become a first-class feature of TitikTemu.

# 3. CORE EXPERIENCE

Implement four interconnected visualization levels.

## LEVEL A — CAMPUS OVERVIEW (3D)

Create a 3D representation of Universitas Gunadarma Kampus K.

The initial scene should contain:

- Gedung 1
- Gedung 2
- Ground / campus surroundings
- Building entrances
- Basic surrounding pathways
- Building labels

Visual requirements:

- Isometric or perspective architectural visualization.
- Recognizable building silhouettes.
- Realistic proportions where reference information exists.
- Clean architectural materials.
- Proper lighting and shadows.
- Smooth camera movement.
- Interactive building selection.

Each building must be independently selectable.

On hover:

- Highlight the building.
- Display its name.
- Indicate that it can be selected.

On click:

- Transition into the selected building experience.
- Display available floor information.

Do not create arbitrary architectural details and present them as accurate representations of the real campus.

Where reference photographs or architectural information are unavailable, use clearly identified approximations.

## LEVEL B — BUILDING EXPLORATION

When a building is selected, provide a dedicated building exploration view.

Requirements:

- Display the selected building in 3D.
- Allow vertical floor exploration.
- Provide a floor selector.
- Show the number of available floors.
- Highlight the currently selected floor.
- Provide a clear return-to-campus action.

For Gedung 2:

Create floor selection from:

Lantai 1 through Lantai 12.

The user should be able to select a floor directly.

Optional enhancement:
Provide an exploded building view, where individual floors can visually separate vertically to help users understand the building structure.

The exploded view must remain interactive.

## LEVEL C — INTERACTIVE 2D FLOOR PLAN

Selecting a floor transitions into a top-down 2D architectural floor plan.

This is one of the most important parts of the system.

Use SVG as the preferred rendering format.

Do not use static screenshots or raster images as the actual interactive floor plan.

Each room and facility must be an independent SVG element.

Required map elements:

- Classroom
- Laboratory
- Auditorium
- Lobby
- Security
- Toilet
- Elevator
- Staircase
- Corridor
- Storage / Utility
- Other facilities

Architectural requirements:

- Proper wall thickness.
- Realistic room proportions.
- Consistent wall connections.
- Door openings and door swing indicators.
- Corridor connectivity.
- Correct placement of elevators and staircases.
- Reasonable toilet dimensions.
- Clearly separated functional spaces.

Do not reproduce the roughness of the handwritten sketches.

Treat the supplied sketches as spatial references only.

Reconstruct them into clean architectural floor plans.

Do not invent measurements or claim architectural accuracy.

When dimensions are unavailable, use normalized proportions and label the floor plan as an approximate reconstruction.

## LEVEL D — ROOM INTERACTION

Every room must be independently clickable.

On hover:

- Highlight the room.
- Display its temporary room label.

On click:

- Set the room to selected state.
- Apply a distinct highlight color.
- Display a room information panel.

The panel should include:

- Room identifier.
- Room name.
- Building.
- Floor.
- Room category.
- Room status.
- Additional description, if available.

Example:

Building: Gedung 2
Floor: 3
Room: 2305
Category: Classroom
Status: Available / Unknown

Room IDs are temporary placeholders.

Use generated room identifiers until actual room names and numbers are confirmed.

The room information panel should be contextual and compact, not a full-page navigation.

Clicking another room must update the selected room without reloading the entire page.

Clicking outside a selected room may clear the selection.

# 4. FLOOR PLAN DATA MODEL

Design a data-driven floor plan system.

Do not hardcode each room directly into JavaScript interaction logic.

Separate floor geometry from room metadata.

Suggested conceptual structure:

Campus
├── Building 1
│ └── Floors
│ └── Rooms
│
└── Building 2
├── Floor 1
├── Floor 2
├── Floor 3
├── Floor 4
├── Floor 5
├── Floor 6
├── Floor 7
├── Floor 8
├── Floor 9
├── Floor 10
├── Floor 11
└── Floor 12

Suggested room entity:

- id
- building_id
- floor_id
- room_code
- room_name
- category
- status
- description
- geometry
- metadata

Geometry should be represented independently from metadata.

The architecture should allow:

- Adding new rooms.
- Changing room identifiers.
- Updating room geometry.
- Adding facilities.
- Adding new buildings.
- Updating floor layouts without rewriting interaction logic.

Evaluate the existing MySQL schema and location models before deciding whether new tables or JSON-based floor geometry storage are appropriate.

Provide migrations if the database schema needs to change.

# 5. 3D TECHNOLOGY

Evaluate an appropriate WebGL-based rendering solution.

Preferred candidate:

- Three.js

Requirements:

- Locally hosted dependencies.
- No mandatory external CDN dependency at runtime.
- No Node development server.
- Integration with the existing PHP application.
- Efficient rendering.
- Responsive canvas.
- Graceful fallback when WebGL is unavailable.

The 3D scene should not unnecessarily consume system resources.

Optimize for ordinary student laptops and mobile devices.

Avoid excessive polygon counts, unnecessarily complex materials, and expensive real-time lighting.

If Three.js is unsuitable within the existing environment, document the technical reason and propose an alternative before making architectural changes.

# 6. DESIGN DIRECTION

Follow the existing TitikTemu design system.

Read `DESIGN.md` and `.impeccable/design.json`.

The campus map should feel like a natural extension of TitikTemu.

Visual direction:

- Professional architectural visualization.
- Clear spatial hierarchy.
- Precise typography.
- Clean floor-plan geometry.
- Restrained shadows.
- Smooth transitions.
- Carefully designed selected and hover states.

Avoid:

- Generic SaaS card grids.
- Excessive floating panels.
- Decorative statistics without functional value.
- Fake architectural details presented as real.
- Oversized marketing banners.
- Unnecessary dashboard widgets.

Prioritize the actual map visualization.

The map should occupy the majority of the available workspace.

Suggested interface structure:

TOPBAR

- Breadcrumb
- Current building
- Current floor
- Search

MAIN WORKSPACE

- Interactive map / 3D canvas

CONTEXTUAL CONTROLS

- Building selector
- Floor selector
- Zoom controls
- View mode controls

ROOM INFORMATION

- Selected room information
- Room category
- Room status

Use contextual panels rather than permanently displaying every control.

# 7. SEARCH & NAVIGATION PREPARATION

Prepare the architecture for future indoor search.

The system should eventually support queries such as:

- Find room 2105.
- Find laboratory.
- Find auditorium.
- Find toilet.
- Find elevator.
- Find classroom on floor 3.

When a room is found:

1. Identify its building.
2. Identify its floor.
3. Switch to the appropriate 2D floor plan.
4. Highlight the target room.
5. Display its information.

Actual route guidance and pathfinding can be implemented in a later milestone.

However, room geometry and corridor connectivity should not prevent future pathfinding implementation.

# 8. REFERENCE MATERIALS

The user will provide two photographs containing handwritten floor-plan sketches.

These are the primary initial spatial references for Gedung 2.

Visible information includes:

**Lantai 1**

- Lobby
- Security
- Lift
- Toilet
- Rooms
- Staircase

**Lantai 2**

- Lift
- Toilet
- Rooms
- Staircase
- Corridor / open area

**Lantai 3**

- Lift
- Toilet
- Rooms
- Corridor

**Lantai 9**

- Lift
- Toilet
- Multiple rooms

**Lantai 11**

- Lift
- Toilet
- Multiple rooms

**Lantai 12**

- Lift
- Toilet
- Auditorium
- Additional space

Important:

Only six floor sketches are currently supplied:
1, 2, 3, 9, 11, and 12.

Do not pretend that sketches for floors 4–8 and 10 exist.

Create provisional floor plans for missing floors only when necessary for a functioning demonstration.

Clearly mark these floors as UNVERIFIED / PLACEHOLDER.

Do not assume every floor has the same arrangement.

Do not silently duplicate one floor layout across all twelve floors.

# 9. EXTERNAL RESEARCH

Research Universitas Gunadarma Kampus K Karawaci.

Prioritize official sources:

- `gunadarma.ac.id`
- `fpsi.gunadarma.ac.id`
- `vm.lepkom.gunadarma.ac.id`
- Other official Gunadarma subdomains.

Known initial references:

1. Official information about the construction of Gedung 2:
   https://fpsi.gunadarma.ac.id/psikologi/2023/05/29/pembangunan-gedung-ke-2-kampus-k-karawaci/

2. Official campus location:
   https://www.gunadarma.ac.id/lokasi-kampus/

3. LEPKOM placement information:
   https://www.vm.lepkom.gunadarma.ac.id/pengumuman/karawaci-k-jadwal-kursus-periode-pta-2026-2027

Investigate:

- Building exterior photographs.
- Building 1 and Building 2 positioning.
- Available floor information.
- Room naming conventions.
- Classroom placement examples.
- Auditorium location.
- Elevator and staircase locations, if documented.
- Other facilities.

Distinguish verified information from assumptions.

Do not use unrelated Gunadarma campus buildings as architectural references for Kampus K without explicitly identifying them as visual references only.

# 10. IMPLEMENTATION PHASES

Execute development in controlled phases.

## PHASE 0 — RESEARCH & AUDIT

Deliverables:

- Repository audit.
- External research summary.
- Existing architecture assessment.
- Available reference inventory.
- Technical implementation proposal.

Do not start coding before understanding the existing project.

## PHASE 1 — DATA FOUNDATION

Deliverables:

- Campus entity.
- Building entity.
- Floor entity.
- Room entity.
- Floor geometry structure.
- Initial Gedung 1 and Gedung 2 records.
- Initial floor records.
- Room placeholder records.

Create the data structure so it can grow without redesigning the system.

## PHASE 2 — 3D CAMPUS VISUALIZATION

Deliverables:

- Campus environment.
- Gedung 1 model.
- Gedung 2 model.
- Building selection.
- Camera interaction.
- Building labels.
- Responsive rendering.

The initial 3D scene does not need perfect architectural fidelity.

It must, however, look intentional and visually coherent.

## PHASE 3 — BUILDING & FLOOR EXPLORATION

Deliverables:

- Building-specific view.
- Floor selector.
- Vertical floor navigation.
- Optional exploded view.
- Transition to 2D floor plans.

## PHASE 4 — 2D FLOOR PLAN ENGINE

Deliverables:

- SVG floor renderer.
- Room geometry.
- Wall geometry.
- Doors.
- Corridors.
- Elevators.
- Staircases.
- Facility rendering.
- Zoom and pan.

Implement the engine before manually creating every floor.

## PHASE 5 — ROOM INTERACTION

Deliverables:

- Room hover.
- Room selection.
- Selected state.
- Room information panel.
- Room search.
- Search-to-floor navigation.

## PHASE 6 — INTEGRATION & QUALITY ASSURANCE

Deliverables:

- Integration into TitikTemu.
- Responsive desktop and mobile layouts.
- WebGL fallback.
- Performance testing.
- Interaction testing.
- Database validation.
- Regression testing.

# 11. QUALITY REQUIREMENTS

The feature is not complete merely because a 3D building is visible.

Verify:

**3D**

- Both buildings render.
- Buildings can be selected.
- Camera controls work.
- Floor navigation works.
- No persistent rendering errors.

**2D**

- Every rendered room is independently selectable.
- SVG geometry is correctly aligned.
- Zoom and pan work.
- No overlapping room labels that make the map unusable.
- Room selection updates the information panel.

**Data**

- Room identifiers are unique within their building and floor context.
- Building and floor relationships are valid.
- Missing floor data is explicitly marked.
- No fabricated real-world information is presented as verified.

**Responsive**

- Desktop support.
- Tablet support.
- Mobile support.
- Touch interactions.
- No horizontal overflow.

**Regression**

- Existing authentication works.
- Existing dashboard works.
- Existing reports and claims work.
- Existing admin functions work.
- Existing tests remain operational.

# 12. DOCUMENTATION & HANDOVER

Update the relevant documentation:

- `AGENT_NOTICE.md` if new permanent agent rules are necessary.
- `progress.md` with session details.
- Relevant workflow documents.
- `README.md` with the new feature description.
- Technical documentation for the 3D engine.
- Floor plan data format documentation.

Record:

- Architectural decisions.
- Dependencies.
- Files created and modified.
- Database migrations.
- Test results.
- Known limitations.
- Unverified building information.

Use descriptive Git commits.

Do not commit secrets or credentials.

# 13. FINAL EXPECTATION

The final experience should allow a student to:

1. Open TitikTemu.
2. Navigate to Campus Map.
3. See Gunadarma Kampus K in 3D.
4. Select Gedung 2.
5. Select Lantai 3.
6. Enter the interactive 2D floor plan.
7. Click room 2305.
8. See room 2305 highlighted.
9. Read its building, floor, category, and status information.

The same experience must work for other floors and buildings as their data becomes available.

**Primary objective: Build a maintainable indoor mapping system, not merely a beautiful 3D mockup.**

Start with research, architecture, and a working prototype. Expand the floor database progressively as better architectural references become available.

Do not sacrifice existing TitikTemu functionality to implement this feature.

### 4\. Rekomendasi pengerjaan

Jangan langsung meminta agent menyelesaikan semua 12 lantai sekaligus. Pecah validasi supaya kesalahan arsitektur tidak menyebar.

Urutan pengerjaan yang disarankan

- Prototype 3D

  Buat dua gedung sederhana yang bisa dipilih.

- Prototype denah Gedung 2

  Implementasikan lantai 1, 2, dan 3 terlebih dahulu.

- Validasi interaksi

  Pastikan klik ruangan, highlight, zoom, dan panel informasi berjalan.

- Ekspansi lantai

  Tambahkan lantai 4–12, termasuk rekonstruksi dari sketsa yang tersedia.

- Gedung 1

  Tambahkan model 3D dan denah setelah referensi interior tersedia.

### 5\. Satu hal yang perlu diperhatikan

Sketsa kamu sebenarnya bisa menjadi awal sistem pemetaan yang cukup serius. Namun, jangan sampai agent mengarang bentuk ruangan hanya supaya semua lantai terlihat selesai.

Saya justru menyarankan setiap lantai memiliki status:

- Denah sudah dikonfirmasi.

- Direkonstruksi dari sketsa.

- Belum memiliki referensi.

Dengan begitu, peta tetap bisa dikembangkan tanpa memberikan informasi lokasi yang menyesatkan kepada mahasiswa.

Target awal terbaik: Gedung 2 dengan 12 lantai, enam denah berdasarkan sketsa, dan enam lantai provisional. Setelah mekanisme 3D → 2D → klik ruangan benar-benar berfungsi, baru perluas ke Gedung 1.
