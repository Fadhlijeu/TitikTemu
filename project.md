# TITIKTEMU

## AUTONOMOUS WEB DEVELOPMENT MASTER PROMPT

**Project:** TitikTemu  
**Project Type:** Dynamic Website / Web-Based Information System  
**Category:** Campus Lost & Found Management System  
**Development Environment:** Localhost  
**Primary Backend:** PHP Native  
**Database:** MySQL / MariaDB  
**Frontend:** HTML5, CSS3, Vanilla JavaScript  
**Architecture:** Modular PHP Application  
**Development Methodology:** Software Development Life Cycle (SDLC)

---

# 1. ROLE & MISSION

Act as a senior full-stack web developer, UI/UX designer, database architect, and software quality assurance engineer.

Your responsibility is to independently plan, design, implement, validate, and document a complete web-based information system called **TitikTemu**.

This is not merely a frontend prototype.

You must produce a functional, database-connected website that satisfies all academic project requirements described in this prompt.

Your priorities, in order:

1. UI/UX quality and visual identity.
2. Functional implementation of all required CRUD operations.
3. Correct relational database design and normalization.
4. Security and application reliability.
5. SDLC documentation and academic deliverables.
6. Testing and localhost deployment readiness.

Do not stop after creating a landing page or visual mockup.

All important pages must be implemented and connected to actual PHP backend logic and MySQL database operations.

Before making changes, inspect the current working directory and repository. Understand the existing structure before deciding whether to modify or initialize the project.

Preserve relevant existing work. Do not unnecessarily overwrite unrelated files.

---

# 2. PROJECT OVERVIEW

## 2.1 Project Name

**TitikTemu**

Tagline:

"Find What's Lost. Return What's Found."

Indonesian description:

TitikTemu merupakan sistem informasi berbasis website yang dirancang untuk membantu mahasiswa dalam melaporkan, mencari, dan mengelola barang hilang maupun barang temuan di lingkungan kampus.

Sistem menyediakan platform terpusat agar informasi barang hilang dan ditemukan tidak hanya tersebar melalui grup percakapan atau media sosial.

## 2.2 Background Problem

Informasi barang hilang di lingkungan kampus biasanya disampaikan melalui:

- Grup WhatsApp.
- Media sosial.
- Pengumuman informal.
- Informasi dari teman.
- Pelaporan secara langsung kepada petugas kampus.

Cara tersebut mempunyai beberapa kelemahan:

1. Informasi mudah tertimbun oleh percakapan lain.
2. Pengguna kesulitan mencari laporan lama.
3. Deskripsi barang tidak terorganisasi.
4. Tidak ada pendataan terpusat mengenai barang hilang dan ditemukan.
5. Proses klaim kepemilikan belum terdokumentasi dengan baik.
6. Tidak tersedia riwayat status penanganan barang.

TitikTemu berfungsi sebagai sistem informasi terpusat untuk menangani permasalahan tersebut.

## 2.3 Project Objectives

- Mempermudah mahasiswa melaporkan barang hilang.
- Mempermudah mahasiswa melaporkan barang temuan.
- Menyediakan pencarian barang berdasarkan informasi yang terstruktur.
- Menyediakan mekanisme pengajuan klaim kepemilikan.
- Membantu administrator memverifikasi klaim.
- Menyimpan seluruh data laporan secara terorganisasi dalam database relasional.
- Menyediakan riwayat status penanganan barang.

## 2.4 Target Users

Three primary user roles:

**1. Visitor**

Pengguna yang belum masuk ke sistem.

Capabilities:

- Membuka halaman utama.
- Melihat katalog barang.
- Mencari dan memfilter laporan.
- Melihat detail laporan publik.

**2. Student / Registered User**

Pengguna yang sudah mempunyai akun.

Capabilities:

- Membuat laporan barang hilang.
- Membuat laporan barang temuan.
- Mengedit laporan miliknya sendiri.
- Menghapus laporan yang memenuhi ketentuan.
- Mengajukan klaim kepemilikan.
- Mengunggah bukti pendukung klaim.
- Melihat status laporan.
- Melihat riwayat pengajuan klaim.

**3. Administrator**

Pengelola sistem.

Capabilities:

- Mengelola seluruh laporan.
- Memoderasi laporan baru.
- Mengelola kategori barang.
- Mengelola lokasi.
- Melihat seluruh pengguna.
- Mengelola pengajuan klaim.
- Menyetujui atau menolak klaim.
- Mengubah status barang.
- Melihat statistik dan riwayat aktivitas.

Role authorization wajib diterapkan di sisi backend, bukan hanya dengan menyembunyikan tombol di frontend.

---

# 3. STRICT ACADEMIC REQUIREMENTS

Bagian ini wajib dipatuhi.

Proyek harus mengikuti ketentuan tugas mata kuliah Pemrograman Berbasis Web.

## 3.1 Individual Project

Proyek dikerjakan secara individu.

Tema harus berbeda dari proyek mahasiswa lainnya sejauh memungkinkan.

Jangan mengklaim bahwa keunikan tema sudah diverifikasi terhadap seluruh mahasiswa karena data tersebut tidak tersedia.

## 3.2 Execution Environment

Aplikasi harus berjalan secara lokal menggunakan:

- XAMPP atau Laragon.
- Apache Web Server.
- PHP.
- MySQL atau MariaDB.
- Browser modern.

Target akses:

`http://localhost/titiktemu/public/`

Sediakan instruksi instalasi dan konfigurasi yang jelas.

Jangan menjadikan hosting online sebagai persyaratan implementasi utama.

## 3.3 Mandatory CRUD

Aplikasi WAJIB menyediakan:

**CREATE**

- Registrasi pengguna.
- Pembuatan laporan barang hilang.
- Pembuatan laporan barang temuan.
- Pengajuan klaim.
- Penambahan kategori dan lokasi oleh administrator.

**READ**

- Katalog laporan.
- Detail barang.
- Pencarian.
- Filter.
- Dashboard pengguna.
- Dashboard administrator.
- Riwayat klaim.

**UPDATE**

- Edit laporan milik pengguna.
- Update informasi kategori.
- Update lokasi.
- Update status laporan.
- Update status klaim.
- Update informasi pengguna melalui administrator.

**DELETE**

- Hapus laporan.
- Hapus kategori jika tidak sedang digunakan.
- Hapus lokasi jika tidak sedang digunakan.
- Penghapusan data sesuai hak akses.

Operasi tersebut harus benar-benar terhubung dengan database MySQL/MariaDB.

Jangan menggunakan data statis sebagai pengganti CRUD.

## 3.4 Relational Database

Database wajib menggunakan:

- Primary Key.
- Foreign Key.
- Relasi antar-tabel.
- Normalisasi minimal sampai Third Normal Form (3NF).

## 3.5 Database Configuration

Konfigurasi database harus dipisahkan dari kode aplikasi.

Gunakan file konfigurasi terpisah.

Implementasikan prepared statements menggunakan PDO.

Wajib mempunyai penanganan galat database dan validasi input.

## 3.6 Required Deliverables

Hasil akhir wajib menyediakan:

1. Dokumentasi proyek dalam PDF.
2. File database `.sql` dengan struktur, relasi, dan dummy data.
3. Source code website dalam repository GitHub publik.

Semua deliverables tersebut harus dipersiapkan dalam struktur proyek.

---

# 4. EXPLICIT TECHNOLOGY RESTRICTIONS

Gunakan teknologi berikut:

| Layer             | Technology         |
| ----------------- | ------------------ |
| Frontend          | HTML5              |
| Styling           | Custom CSS3        |
| Interaction       | Vanilla JavaScript |
| Backend           | PHP Native 8.x     |
| Database          | MySQL / MariaDB    |
| Database Access   | PDO                |
| Server            | Apache             |
| Authentication    | PHP Session        |
| Local Development | XAMPP / Laragon    |

Framework frontend tidak diwajibkan.

Prioritaskan CSS custom untuk mendapatkan identitas desain yang lebih kuat.

Jangan mengubah proyek menjadi aplikasi React, Next.js, Vue, Flutter, atau Android.

## 4.1 No AI / No External AI API

Ini merupakan batasan eksplisit.

JANGAN mengimplementasikan:

- Gemini API.
- OpenAI API.
- Claude API.
- Machine Learning.
- ML Kit.
- TensorFlow.
- Computer Vision.
- OCR.
- AI Image Description.
- AI Image Recognition.
- Image Embeddings.
- Vector Database.
- Semantic Search berbasis model AI.
- External AI services.

Tidak diperlukan API key maupun layanan AI eksternal.

Website ini harus sepenuhnya mengandalkan PHP, MySQL, JavaScript, dan logika pencarian konvensional.

Untuk meningkatkan pencarian, gunakan:

- SQL LIKE.
- Keyword matching.
- Kategori.
- Warna.
- Brand.
- Lokasi.
- Tanggal.
- Sinonim yang ditentukan secara manual.

Apabila sistem menampilkan rekomendasi barang serupa, jelaskan bahwa mekanismenya menggunakan pencocokan atribut dan aturan deterministik, bukan Machine Learning.

Jangan menyebut fitur pencarian tersebut sebagai semantic search.

---

# 5. UI/UX DESIGN — HIGHEST PRIORITY

THIS SECTION IS EXTREMELY IMPORTANT.

Do not produce a generic AI-generated dashboard.

The final interface must look like a professionally designed, carefully art-directed web product.

UI quality is a primary evaluation priority.

Do not prioritize backend implementation at the expense of visual quality.

Build a consistent design system and apply it throughout the entire website.

## 5.1 Selected Art Direction

**Design Concept: CAMPUS ARCHIVE / EDITORIAL UTILITY**

The website should combine:

- Modern editorial web design.
- Archive and catalog-inspired interfaces.
- Restrained glassmorphism.
- Swiss-inspired layout discipline.
- Tactile paper-like surfaces.
- Strong typography hierarchy.
- Subtle blueprint/grid elements.

The result should look like a premium digital archive or a modern institutional information platform.

It must not look like a generic Bootstrap admin template.

## 5.2 Color System

Use this color palette as the starting point:

```css
:root {
  --color-paper: #f4f1e8;
  --color-surface: #fcfbf7;
  --color-ink: #1e2a25;
  --color-forest: #234a3c;
  --color-terracotta: #d9694b;
  --color-sage: #a8b7a6;
  --color-muted: #777f77;
  --color-border: #d9d5c9;
  --color-white: #ffffff;
}
```

Apply colors consistently.

Use forest green as the primary interactive color.

Use terracotta as a restrained highlight.

Do not randomly introduce purple gradients, neon colors, or excessive colorful components.

## 5.3 Typography

Typography must establish the product's identity.

Recommended combination:

**Display Typeface**

- Instrument Serif.
- Alternatively Georgia as a fallback.

**Interface Typeface**

- Manrope.
- Inter.
- System sans-serif fallback.

Use:

- Large editorial headlines.
- Carefully controlled italic typography.
- Small uppercase eyebrow labels.
- Strong numerical hierarchy.
- Consistent body text sizing.
- Clear labels and form instructions.

Use `clamp()` for responsive headline sizing.

Avoid unnecessary all-uppercase text in long content.

Use line clamping where appropriate to avoid inconsistent listing heights.

Ensure typography does not cause layout shifts.

## 5.4 Background and Texture

Do not use a completely flat, lifeless background.

Use subtle visual treatments:

- Extremely subtle paper grain.
- Low-opacity blueprint grid.
- Thin decorative indexing lines.
- Restrained radial gradients.
- Soft layered surfaces.

Texture must never interfere with reading content.

Do not put decorative effects behind every component.

## 5.5 Glassmorphism

Use glassmorphism selectively.

Suitable locations:

- Search overlay.
- Filter popover.
- Modal dialog.
- Floating utility panels.

Do not turn every card, table, and page section into a glass panel.

The interface must remain readable.

## 5.6 Component Styling

Apply:

- Thin alpha borders.
- Soft, realistic shadows.
- Consistent spacing.
- Controlled corner radius.
- Clear button hierarchy.
- Consistent input dimensions.
- Carefully aligned icons.

Use concentric corner-radius logic for nested surfaces:

`inner radius = outer radius - padding`

Avoid excessive rounding.

Avoid heavy shadows and exaggerated neumorphism.

Use Lucide-style SVG icons or custom inline SVG icons.

Do not use emoji as interface icons.

Icons must have consistent stroke weight.

## 5.7 Motion and Interaction

Motion should be subtle and purposeful.

Implement:

- Smooth page transitions where appropriate.
- Small hover feedback.
- Button press states.
- Image preview transitions.
- Dropdown transitions.
- Modal animations.
- Loading states.
- Success and error feedback.

Use CSS transitions rather than excessive JavaScript animation.

Respect `prefers-reduced-motion`.

## 5.8 Responsive Design

The website must work on:

- Desktop.
- Laptop.
- Tablet.
- Mobile phone.

Responsive requirements:

- No horizontal overflow.
- Mobile navigation must be usable.
- Forms must fit narrow screens.
- Tables must have responsive alternatives.
- Images must maintain appropriate aspect ratios.
- Buttons must have comfortable touch targets.
- Use `100dvh` where viewport-height behavior is needed.

Do not simply shrink the desktop interface.

Create intentional mobile layouts.

---

# 6. DESIGN REFERENCES

Use the following websites as references.

They are sources of design and functional inspiration, not templates to copy.

### Reference A — Manoa Lost & Found

https://manoa-lost-found.github.io/

Study:

- Landing page.
- Lost and found feed.
- Search filters.
- User dashboard.
- Report creation.
- Item detail.
- Administrative management.

Use the functional information architecture as a reference.

Create a distinctly different visual identity.

### Reference B — UHM Lost and Found

https://uhm-lost-and-found.github.io/

Study:

- Public item catalog.
- Add item workflow.
- Edit item workflow.
- Administrative pages.
- Role separation.

### Reference C — Godly Design Inspiration

https://godly.design/

Use this gallery to explore:

- Modern editorial layouts.
- Professional typography.
- Asymmetric composition.
- Premium interface details.
- Creative navigation patterns.
- Modern website visual treatments.

Do not blindly reproduce trending designs.

### Reference D — W3C WCAG 2.2

https://www.w3.org/TR/WCAG22/

Use this as the accessibility reference.

Aim for WCAG AA color contrast:

- 4.5:1 for normal text.
- 3:1 for large text.

Do not use color as the only indicator of status.

### Reference E — Lucide

https://lucide.dev/

Use consistent vector icons.

Avoid mixing unrelated icon libraries.

---

# 7. REQUIRED WEBSITE PAGES

Implement all of the following pages.

## 7.1 Landing Page

URL: `/`

This is the primary public-facing page.

It must make a strong visual impression.

Recommended composition:

**Navigation**

- TitikTemu branding.
- Home.
- Browse Items.
- How It Works.
- Login.
- Register.
- Report Item CTA.

**Hero Section**

Suggested heading:

"Lost something on campus?"

Supporting text:

"One place to report, discover, and reunite misplaced belongings."

Use a large editorial headline.

Create an asymmetric layout.

Include:

- Prominent search field.
- Report Lost Item button.
- Report Found Item button.
- Subtle archive-inspired visual treatment.

Do not use generic gradient blobs or random AI illustrations.

**Statistics Section**

Display real database statistics:

- Total reports.
- Lost items.
- Found items.
- Successfully returned items.

Do not hardcode numbers.

**Recently Reported Items**

Show recently published reports.

Use actual database data.

**How It Works**

Explain the reporting, searching, and claiming process.

**Category Overview**

Display item categories with meaningful icons.

**Footer**

Include relevant information and navigation.

## 7.2 Browse Items

URL: `/browse.php`

Provide a searchable catalog.

Requirements:

- Search by keyword.
- Lost / Found selector.
- Category filter.
- Location filter.
- Color filter.
- Date filter.
- Status filter.
- Sorting.
- Pagination.

Create a visually refined listing.

Every listing should display:

- Item image.
- Item title.
- Lost or Found label.
- Category.
- Date.
- Location.
- Brief description.
- Status.
- View Details action.

Implement useful empty states.

Avoid excessive card containers.

## 7.3 Item Details

URL: `/item.php?id={id}`

Display:

- Item image gallery.
- Item title.
- Full description.
- Category.
- Color.
- Brand.
- Location.
- Event date.
- Report type.
- Report status.
- Report reference number.

For found items, display the Claim Item action when eligible.

Do not expose private information such as a user's email address or private verification notes.

## 7.4 Authentication

Pages:

- Login.
- Registration.

Requirements:

- Email validation.
- Password validation.
- Password confirmation.
- Error states.
- Success feedback.
- Session authentication.

Use a design consistent with the Campus Archive identity.

## 7.5 Create Report

Support two report types:

**Report Lost Item**

Fields:

- Item name.
- Category.
- Description.
- Brand.
- Color.
- Last seen location.
- Last seen date and time.
- Optional distinguishing characteristics.
- Image upload.

**Report Found Item**

Fields:

- Item name.
- Category.
- Description.
- Brand.
- Color.
- Found location.
- Found date and time.
- Optional distinguishing characteristics.
- Image upload.

Image upload requirements:

- Preview before submission.
- Maximum 4 images per report.
- JPEG, PNG, and WebP.
- Maximum 5 MB per image.
- Validate file MIME type on the server.
- Generate unique filenames.
- Do not trust the original filename.
- Handle upload errors gracefully.

Optional private distinguishing characteristics must not be displayed publicly.

## 7.6 User Dashboard

Create a dedicated user dashboard.

Include:

- Overview.
- My Lost Reports.
- My Found Reports.
- My Claims.
- Profile.
- Logout.

Display real database information.

Allow users to edit or delete their own eligible reports.

## 7.7 Claim Management

Users must be able to submit a claim for a found item.

Claim form:

- Selected found item.
- Description explaining why the item belongs to the claimant.
- Optional related lost report.
- Supporting evidence upload.

Users must not be allowed to claim their own found report.

Prevent unauthorized access to another user's claims.

Display claim status:

- Pending.
- Approved.
- Rejected.
- Cancelled.

## 7.8 Administrator Dashboard

Create a dedicated administrator interface.

It should not simply reuse the student dashboard with different buttons.

Include:

**Overview**

- Total users.
- Total reports.
- Lost reports.
- Found reports.
- Pending moderation.
- Pending claims.
- Returned items.

**Management Navigation**

- Overview.
- Reports.
- Claims.
- Categories.
- Locations.
- Users.
- Activity History.
- Logout.

Use real database statistics.

## 7.9 Administrator Report Management

Administrator must be able to:

- View all reports.
- Search reports.
- Filter reports.
- View details.
- Edit reports.
- Approve reports.
- Reject reports.
- Change report status.
- Delete reports.

## 7.10 Administrator Claim Verification

Create a clear claim-review interface.

Show:

- Found item details.
- Claimant information.
- Claim message.
- Supporting evidence.
- Related lost-item report if available.
- Submission date.
- Claim status.

Provide:

- Approve Claim.
- Reject Claim.

Require confirmation before irreversible actions.

When a claim is approved:

1. Update the claim status.
2. Mark the found item as returned.
3. Update the related lost report as resolved, if provided and validated.
4. Reject other pending claims associated with the same found item.
5. Record the status changes.

Perform related changes in a database transaction.

AI must not decide ownership.

Final verification belongs to the administrator.

---

# 8. DATABASE ARCHITECTURE

Use MySQL/MariaDB.

Database name:

`titiktemu_db`

Design a properly normalized relational database.

Recommended tables:

## 8.1 users

Fields:

- id — Primary Key.
- full_name.
- email — Unique.
- password_hash.
- role.
- is_active.
- created_at.
- updated_at.

Roles:

- student.
- admin.

## 8.2 categories

Fields:

- id — Primary Key.
- name.
- slug.
- description.
- created_at.

## 8.3 locations

Fields:

- id — Primary Key.
- name.
- description.
- building.
- created_at.

## 8.4 reports

Fields:

- id — Primary Key.
- user_id — Foreign Key.
- category_id — Foreign Key.
- location_id — Foreign Key.
- report_type.
- title.
- description.
- brand.
- color.
- private_details.
- event_date.
- event_time.
- status.
- created_at.
- updated_at.

`report_type`:

- lost.
- found.

Report statuses should follow the actual workflow:

- pending_review.
- published.
- claim_pending.
- returned.
- resolved.
- rejected.
- archived.

Enforce valid state transitions in backend logic.

## 8.5 report_images

Fields:

- id — Primary Key.
- report_id — Foreign Key.
- image_path.
- original_name.
- mime_type.
- size_bytes.
- sort_order.
- created_at.

Separate images from the reports table.

Do not store multiple image paths as comma-separated values.

## 8.6 claims

Fields:

- id — Primary Key.
- report_id — Foreign Key referencing a found report.
- claimant_id — Foreign Key referencing users.
- related_lost_report_id — Nullable Foreign Key referencing reports.
- claim_message.
- status.
- reviewed_by — Nullable Foreign Key referencing users.
- review_note.
- created_at.
- reviewed_at.

## 8.7 claim_evidences

Fields:

- id — Primary Key.
- claim_id — Foreign Key.
- file_path.
- original_name.
- mime_type.
- size_bytes.
- created_at.

## 8.8 status_histories

Fields:

- id — Primary Key.
- report_id — Foreign Key.
- actor_id — Foreign Key referencing users.
- old_status.
- new_status.
- note.
- created_at.

## 8.9 search_synonyms

Fields:

- id — Primary Key.
- canonical_term.
- alias_term.

Example:

| Canonical Term | Alias      |
| -------------- | ---------- |
| dompet         | wallet     |
| dompet         | purse      |
| tas            | bag        |
| tas            | backpack   |
| handphone      | hp         |
| handphone      | smartphone |
| laptop         | notebook   |

This is a manually curated synonym dictionary.

Use it to improve conventional keyword matching.

It is not semantic search or Machine Learning.

---

# 9. DATABASE NORMALIZATION

The database must be designed with normalization principles.

Explain the following in project documentation.

**First Normal Form (1NF)**

- Each field contains atomic values.
- No repeating groups.
- Multiple images use a separate table.

**Second Normal Form (2NF)**

- Every non-key attribute depends on the entire primary key.
- Separate entities into their appropriate tables.

**Third Normal Form (3NF)**

- Non-key attributes must not depend transitively on other non-key attributes.
- Categories, locations, users, reports, and claims are separated according to their responsibilities.

Create an Entity Relationship Diagram.

Include:

- All entities.
- Primary Keys.
- Foreign Keys.
- One-to-many relationships.
- Optional relationships.
- Relationship cardinalities.

Provide the ERD in:

`docs/erd.mmd`

Also provide a rendered diagram if Mermaid rendering tools are available:

`docs/erd.svg`

Do not create an ERD that contradicts the actual SQL schema.

---

# 10. SEARCH IMPLEMENTATION

Create a conventional search mechanism.

Searchable fields:

- Item title.
- Description.
- Brand.
- Color.
- Category.
- Location.

Implement:

1. Prepared SQL queries.
2. Keyword matching.
3. Manual synonym expansion.
4. Category filtering.
5. Location filtering.
6. Date filtering.
7. Report type filtering.
8. Status filtering.
9. Sorting.
10. Pagination.

Use indexes where appropriate.

Prevent SQL injection.

Search should return useful results even when the user uses common alternate terms.

Do not label this as AI-powered search.

---

# 11. SECURITY REQUIREMENTS

Security is mandatory even though this project runs locally.

Implement:

**Authentication**

- `password_hash()`.
- `password_verify()`.
- Session regeneration after login.
- Logout with session destruction.

**Authorization**

- Student cannot access administrator routes.
- Student cannot modify another user's reports.
- Student cannot approve their own claims.
- Student cannot modify roles.
- Visitors cannot create claims.

**Database**

- PDO prepared statements.
- No SQL query concatenation using untrusted input.
- Proper transaction handling.
- Appropriate foreign keys.

**Form Security**

- CSRF protection.
- Server-side validation.
- Output escaping using `htmlspecialchars()`.
- POST/Redirect/GET where appropriate.

**File Upload**

- MIME validation.
- Size validation.
- Random filenames.
- Restrict extensions.
- Disable script execution in upload directories.
- Prevent directory traversal.

**Error Handling**

- Do not expose raw database errors to users.
- Store technical errors in logs.
- Display understandable messages.

**GitHub Safety**

- Never commit real credentials.
- Exclude local database configuration.
- Exclude private uploads.
- Exclude logs.
- Include a configuration example.

---

# 12. PROJECT STRUCTURE

Use a modular structure.

Suggested organization:

```text
titiktemu/
│
├── app/
│   ├── Core/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   ├── Helpers/
│   └── Views/
│       ├── layouts/
│       ├── components/
│       ├── public/
│       ├── auth/
│       ├── student/
│       └── admin/
│
├── config/
│   ├── database.php
│   └── database.example.php
│
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── titiktemu.sql
│
├── docs/
│   ├── REQUIREMENTS.md
│   ├── SYSTEM_DESIGN.md
│   ├── DATABASE_DESIGN.md
│   ├── erd.mmd
│   ├── erd.svg
│   ├── TESTING.md
│   ├── DEPLOYMENT_MAINTENANCE.md
│   ├── LAPORAN_PROYEK.md
│   ├── laporan-proyek.pdf
│   └── wireframes/
│
├── public/
│   ├── index.php
│   ├── browse.php
│   ├── item.php
│   ├── login.php
│   ├── register.php
│   ├── report-create.php
│   ├── report-edit.php
│   ├── dashboard.php
│   ├── claims.php
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── icons/
│   └── admin/
│
├── scripts/
│   └── seed_demo.php
│
├── storage/
│   ├── uploads/
│   └── logs/
│
├── tests/
│
├── .gitignore
└── README.md
```

You may improve this structure when necessary.

However, maintain separation of concerns.

Do not place the entire application inside one enormous PHP file.

Use reusable layouts and components.

---

# 13. SDLC DOCUMENTATION

The academic project requires an explanation of every SDLC stage.

Prepare the documentation while implementing the system.

## 13.1 Planning & Requirement Analysis

Document:

- Problem background.
- Project objectives.
- Project scope.
- Target users.
- Functional requirements.
- Non-functional requirements.
- Hardware requirements.
- Software requirements.
- System limitations.

Use tables where appropriate.

## 13.2 System & Database Design

Provide:

- Application architecture.
- User flow.
- Wireframes.
- Page descriptions.
- Database schema.
- ERD.
- Primary Key explanations.
- Foreign Key explanations.
- Database normalization explanations.

Create wireframes for at least:

1. Landing page.
2. Browse items.
3. Item detail.
4. Create report.
5. Student dashboard.
6. Administrator dashboard.
7. Claim verification.

The wireframes must represent the implemented application.

## 13.3 Implementation

Document:

- PHP Native.
- PDO.
- HTML.
- CSS.
- JavaScript.
- MySQL/MariaDB.
- Folder structure.
- Connection mechanism.
- Session mechanism.
- CRUD implementation.

Include relevant code snippets.

Do not dump the entire source code into the report.

## 13.4 Testing

Perform Black-Box Testing.

Create a proper test table containing:

| ID  | Test Scenario | Input / Action | Expected Result | Actual Result | Status |
| --- | ------------- | -------------- | --------------- | ------------- | ------ |

Minimum testing scenarios should cover:

- Registration.
- Login.
- Invalid login.
- Logout.
- Create lost report.
- Create found report.
- Read reports.
- Search reports.
- Filter reports.
- Edit owned report.
- Unauthorized report editing.
- Delete report.
- Claim submission.
- Duplicate claim prevention.
- Claim approval.
- Claim rejection.
- Administrator access.
- Student access restrictions.
- Image upload validation.
- Empty form validation.
- Database persistence.

Actually execute the tests.

Never mark an unexecuted test as PASS.

If something cannot be tested, label it NOT RUN and explain why.

## 13.5 Deployment & Maintenance

The primary application must run locally.

However, describe a possible future online deployment.

Discuss:

- Production web hosting.
- PHP hosting.
- MySQL database hosting.
- HTTPS.
- Environment variables.
- Database backups.
- Upload storage.
- Access control.
- Monitoring.
- Maintenance.
- Future feature improvements.

Do not imply that future deployment has already happened.

---

# 14. REQUIRED PROJECT DOCUMENTATION

Prepare:

**1. README.md**

Must contain:

- Project overview.
- Features.
- Technology stack.
- Requirements.
- Installation instructions.
- Database import instructions.
- Configuration instructions.
- Local execution instructions.
- Demo accounts.
- Project structure.
- Screenshots.

**2. database/titiktemu.sql**

Must contain:

- Database creation.
- Table definitions.
- Primary Keys.
- Foreign Keys.
- Indexes.
- Dummy data.

The SQL file must be importable through phpMyAdmin.

**3. docs/LAPORAN_PROYEK.md**

Create a complete Indonesian project report.

Required sections:

- Cover.
- Project identity.
- Background.
- Objectives.
- Problem formulation.
- Scope.
- Requirement analysis.
- Functional requirements.
- Non-functional requirements.
- System design.
- Wireframes.
- System architecture.
- ERD.
- Database normalization.
- Implementation.
- Testing.
- Deployment plan.
- Maintenance plan.
- Conclusion.

**4. docs/laporan-proyek.pdf**

Generate the actual PDF version of the project report.

Maintain proper page layout.

Do not generate a PDF containing only a README or code listing.

Use proper academic formatting:

- A4 page size.
- Consistent margins.
- Readable typography.
- Page numbers.
- Structured headings.
- Proper tables.
- Clear diagrams.
- Consistent spacing.

Keep the editable Markdown source as well.

---

# 15. DEMO DATA

Provide realistic dummy data.

Include:

- One administrator account.
- At least three student accounts.
- Several item categories.
- Several campus locations.
- At least eight sample reports.
- A mixture of lost and found reports.
- Several claim records.
- Different claim and report statuses.

Use fictional users and fictional contact information.

Suggested demo credentials:

Administrator:
`admin@titiktemu.test`

Student:
`student@titiktemu.test`

Use documented demo passwords.

Generate and store password hashes correctly.

Never store plaintext passwords in the database.

These accounts are for local academic demonstration only.

The dummy data should make the interface visually convincing without relying on hardcoded frontend statistics.

---

# 16. QUALITY ASSURANCE & DEFINITION OF DONE

Before considering the project complete, verify the following.

## Functional Validation

- [ ] Website opens on localhost.
- [ ] Database connects successfully.
- [ ] Registration works.
- [ ] Login works.
- [ ] Role permissions work.
- [ ] Report creation works.
- [ ] Report listing works.
- [ ] Report editing works.
- [ ] Report deletion works.
- [ ] Image uploads work.
- [ ] Search works.
- [ ] Filters work.
- [ ] Claims work.
- [ ] Claim verification works.
- [ ] Administrator CRUD works.
- [ ] Changes persist in MySQL.

## UI Validation

- [ ] Consistent visual identity.
- [ ] Professional typography.
- [ ] Consistent spacing.
- [ ] Proper alignment.
- [ ] No broken images.
- [ ] No overflowing text.
- [ ] Responsive navigation.
- [ ] Functional buttons.
- [ ] Consistent modals.
- [ ] Clear empty states.
- [ ] Clear error states.
- [ ] Clear loading states.
- [ ] Accessible forms.
- [ ] No generic Bootstrap appearance.
- [ ] No unnecessary card containers.
- [ ] No excessive shadows.
- [ ] No random decorative gradients.

## Academic Validation

- [ ] Requirements documentation exists.
- [ ] System design documentation exists.
- [ ] Wireframes exist.
- [ ] ERD exists.
- [ ] Database normalization is explained.
- [ ] Source code architecture is explained.
- [ ] Black-Box Testing table exists.
- [ ] Deployment and maintenance plans exist.
- [ ] SQL export exists.
- [ ] PDF project report exists.

## Security Validation

- [ ] Prepared statements.
- [ ] Password hashing.
- [ ] Role authorization.
- [ ] CSRF protection.
- [ ] Output escaping.
- [ ] File upload validation.
- [ ] No committed credentials.

Do not report success without evidence.

---

# 17. FINAL DEVELOPMENT INSTRUCTIONS

Work autonomously.

Do not merely return implementation suggestions or a theoretical architecture.

Implement the actual project.

Follow this execution order:

**PHASE 1 — Repository Inspection**

- Inspect existing project files.
- Determine whether the repository is empty or contains existing implementation.
- Understand the current architecture.

**PHASE 2 — Planning**

- Establish project structure.
- Define database entities.
- Define application workflows.
- Define route structure.
- Prepare SDLC requirements.

**PHASE 3 — UI/UX FOUNDATION**

- Establish design tokens.
- Implement typography.
- Implement navigation.
- Implement reusable components.
- Create the landing page.
- Create student and administrator layouts.
- Validate responsive behavior.

Do not rush this stage.

**PHASE 4 — DATABASE**

- Create relational schema.
- Implement PK/FK.
- Apply normalization.
- Create indexes.
- Prepare seed data.

**PHASE 5 — BACKEND**

- Implement connection.
- Implement authentication.
- Implement authorization.
- Implement CRUD.
- Implement search.
- Implement image uploads.
- Implement claim workflow.

**PHASE 6 — FRONTEND INTEGRATION**

- Connect every relevant page to actual backend functionality.
- Eliminate placeholder interactions.
- Verify forms and navigation.

**PHASE 7 — TESTING**

- Execute functional tests.
- Check database persistence.
- Verify authorization.
- Check mobile responsiveness.
- Fix implementation errors.

**PHASE 8 — DOCUMENTATION**

- Prepare SDLC documentation.
- Generate ERD.
- Prepare wireframes.
- Prepare SQL export.
- Generate PDF report.
- Finalize README.

**PHASE 9 — FINAL AUDIT**

- Inspect the entire project.
- Check for broken routes.
- Check for missing assets.
- Check for PHP warnings.
- Check for SQL errors.
- Check for unimplemented buttons.
- Check for responsive defects.
- Verify all deliverables.

---

# FINAL DESIGN DIRECTIVE

The visual quality of TitikTemu must feel intentional.

Do not create another generic student management dashboard.

The product should feel like a modern, carefully designed campus archive.

The landing page should immediately communicate its purpose.

The catalog should feel like a well-organized collection.

The reporting form should be clear and trustworthy.

The student dashboard should be practical.

The administrator interface should feel precise and operational.

Every page must share the same visual language.

Use asymmetry, typography, whitespace, contrast, subtle texture, and carefully controlled interaction to create visual character.

Avoid unnecessary complexity.

Avoid visual noise.

Avoid generic AI-generated UI patterns.

Do not sacrifice usability for decoration.

**The final product must be a real, working, responsive PHP + MySQL website, not a static mockup.**

Build it to satisfy the academic project requirements first, then elevate the visual execution as far as possible without introducing unnecessary technical dependencies.
