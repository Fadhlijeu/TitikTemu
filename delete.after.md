# TITIKTEMU

## DASHBOARD-FIRST UI REPLACEMENT & FRONTEND INTEGRATION

Repository: Fadhlijeu/TitikTemu

Working Directory: D:/PROJECT/TitikTemu

Primary Task: Replace the current marketing-oriented interface with a complete, responsive, dashboard-first web application interface.

This is a UI replacement and integration task.

The existing PHP application is already implemented. Preserve its backend, database, business logic, authentication, and CRUD functionality.

---

# 1. UNDERSTAND THE DESIGN PROBLEM

The current interface does not represent the type of product I want.

I do not want a marketing website.

I do not want a landing page with oversized promotional headlines, decorative paragraphs, fake archive panels, or unnecessary sections.

I want a real application interface.

The visual direction should resemble a modern SaaS management dashboard, administrative application, or professional information management system.

Think of interfaces such as:

- CoreUI Dashboard.
- Tabler Dashboard.
- Modern management applications.
- Professional administrative workspaces.

The website should immediately feel like software that people use to perform tasks.

Not a promotional website explaining why the software exists.

## Remove the Existing Marketing-First Design

The following elements should be removed from the public homepage when they are only decorative:

- Oversized promotional hero section.
- Large marketing tagline.
- "Campus Archive Index" decorative panel.
- "Prinsip Rekonsiliasi Terbuka" decorative card.
- Long promotional paragraphs.
- Decorative operational instructions without a real application function.
- Oversized "How It Works" marketing sections.
- Fake system status labels such as "PRODUCTION READY".
- Unnecessary long footer content.

Do not replace these elements with different decorative filler.

Replace them with useful application functionality.

---

# 2. PRIMARY DESIGN REFERENCE — DIRECT SOURCE ADAPTATION

Use the official open-source project:

https://github.com/coreui/coreui-free-bootstrap-admin-template

Repository:

`coreui/coreui-free-bootstrap-admin-template`

License:

MIT.

Inspect its actual source code and use its dashboard interface as the primary implementation foundation.

I explicitly authorize using Bootstrap 5 and CoreUI Free assets for this redesign.

## Important Reference Files

Study and adapt:

`src/views/index.html`

Use for:

- Main application shell.
- Sidebar navigation.
- Header.
- Main content area.
- Navigation states.
- Dashboard layout.

`src/views/widgets.html`

Use for:

- Metric widgets.
- Dashboard summaries.
- Statistical components.
- Information panels.

`src/views/components/tables.html`

Use for:

- Data table structure.
- Table controls.
- Responsive table patterns.

`src/views/components/modals.html`

Use for:

- Confirmation dialogs.
- Modal interactions.

`src/views/forms/layout.html`

Use for:

- Form composition.
- Input groups.
- Form spacing.
- Validation presentation.

`src/views/authentication/login.html`

Use for:

- Authentication layout.

## Implementation Requirement

Do not merely take inspiration from CoreUI.

Actually inspect its HTML, stylesheets, JavaScript, and component structure.

Reuse and adapt the relevant implementation.

Where possible:

1. Obtain the repository in a temporary reference directory.
2. Inspect the version and package structure.
3. Read the license.
4. Build or retrieve the required compiled CSS and JavaScript assets.
5. Copy only the required assets and component patterns into the existing project.
6. Rebrand the interface as TitikTemu.
7. Integrate the components with existing PHP views.

Do not commit an entire unrelated CoreUI template.

Do not display CoreUI branding.

Keep required MIT license and copyright notices in a third-party notices document.

The application must continue working on localhost without requiring a separate Node server at runtime.

---

# 3. NEW APPLICATION STRUCTURE

Use a dashboard-first architecture.

## Main Layout

```text
┌────────────────────────────────────────────────┐
│ SIDEBAR │ TOPBAR                               │
│         ├──────────────────────────────────────┤
│         │                                      │
│ NAV     │ PAGE HEADER                          │
│         │                                      │
│         │ DASHBOARD CONTENT                    │
│         │                                      │
│         │ DATA TABLE / WIDGETS / FORMS         │
│         │                                      │
│         │                                      │
└─────────┴──────────────────────────────────────┘
```

## Sidebar

Use a proper application sidebar.

Desktop:

- Fixed or sticky sidebar.
- Collapsible navigation.
- Icon + label.
- Grouped navigation.
- Clear active states.
- Optional compact mode.

Mobile:

- Off-canvas navigation.
- Hamburger trigger.
- Backdrop overlay.
- Smooth opening and closing.
- Escape-key support.
- Close after selecting navigation.
- Prevent background scrolling when open.

Do not simply hide the sidebar on mobile.

## Topbar

Include:

- Sidebar toggle.
- Current page title or breadcrumb.
- Search entry where relevant.
- User profile menu.
- Notifications only when backed by actual application data.
- Contextual page actions.

Keep it compact.

Do not fill the topbar with decorative controls that do nothing.

---

# 4. ROLE-BASED APPLICATION NAVIGATION

Build three navigation configurations.

## A. Public Visitor

Sidebar:

- Overview.
- Browse Items.
- Lost Items.
- Found Items.

Account section:

- Login.
- Register.

The visitor must be able to browse and search publicly available reports.

## B. Registered User

Sidebar:

Overview:

- Dashboard.
- Browse Items.

My Activity:

- My Lost Reports.
- My Found Reports.
- My Claims.

Account:

- Profile.
- Logout.

Primary actions:

- Report Lost Item.
- Report Found Item.

## C. Administrator

Sidebar:

Overview:

- Dashboard.

Management:

- All Reports.
- Claim Verification.
- Categories.
- Locations.
- Users.

System:

- Activity History.
- Logout.

The administrator interface must have its own dedicated workspace.

---

# 5. HOMEPAGE REDESIGN

The current public homepage should become an operational overview dashboard.

Do not create another promotional hero.

Recommended content:

## Page Header

Title:

`Overview`

Description:

`Ringkasan laporan barang hilang dan temuan.`

Keep it short and informative.

## Statistics

Display real database values:

- Total Reports.
- Lost Items.
- Found Items.
- Returned Items.

Use actual SQL aggregate queries.

Do not hardcode numbers.

Use dashboard widgets similar to CoreUI.

Each widget should contain:

- Label.
- Actual value.
- Relevant icon.
- Optional comparison or secondary information only when supported by real data.

## Quick Actions

Provide compact action buttons:

- Report Lost Item.
- Report Found Item.
- Browse Items.

Do not create oversized promotional buttons.

## Recent Reports

Display actual database records.

Use a compact table or a well-designed list.

Columns:

- Item.
- Type.
- Location.
- Date.
- Status.
- Action.

Use actual report images where appropriate.

## Recent Activity

If actual status history records are available, show the latest activities.

Otherwise, display a useful empty state.

Do not fabricate timeline entries.

## Search

Create a functional search field.

Connect it to the existing PHP search functionality.

---

# 6. STUDENT DASHBOARD

Replace the current conventional table-heavy workspace with a polished management dashboard.

Suggested layout:

Page header:
`My Dashboard`

Statistics:

- My Lost Reports.
- My Found Reports.
- Pending Claims.
- Resolved Reports.

Main section:

- Recent Reports.
- Recent Claims.
- Latest Status Changes.

Quick actions:

- New Lost Report.
- New Found Report.

Display real records belonging to the authenticated user.

Use a sensible mixture of:

- Dashboard widgets.
- Compact tables.
- Activity lists.
- Status badges.

Do not show unrelated information.

All CRUD actions must remain functional.

---

# 7. ADMINISTRATOR DASHBOARD

This page should resemble a professional administration system.

Use CoreUI dashboard patterns directly.

## Overview Widgets

- Total Reports.
- Pending Moderation.
- Pending Claims.
- Returned Items.
- Registered Users.

All values must come from MySQL.

## Main Workspace

Prioritize operational information:

1. Pending Claims.
2. Reports Requiring Moderation.
3. Recent Report Activity.
4. Latest Status Changes.

Use proper data tables.

Provide filters and actions.

Do not create decorative dashboards with statistics that have no operational meaning.

## Claim Review

Build a dedicated claim review interface.

Use:

- Clear item information.
- Claimant information.
- Supporting evidence preview.
- Claim status.
- Approve action.
- Reject action.
- Confirmation modal.

Keep the existing backend verification rules.

---

# 8. BROWSE ITEMS

The catalog should be integrated into the same application design language.

Use a dashboard-style catalog workspace.

Header:
`Browse Items`

Search and filtering:

- Keyword.
- Report Type.
- Category.
- Location.
- Color.
- Date.
- Status.

Desktop:

- Proper filter toolbar.
- Responsive table or card grid.
- Clear result count.

Mobile:

- Single-column cards or compact list.
- Expandable filter panel.
- Comfortable touch interactions.

Keep all existing search and filter functionality.

Do not use decorative archive descriptions.

---

# 9. ITEM DETAILS

The item detail page should focus on information and actions.

Recommended layout:

Left section:

- Main image.
- Image gallery.

Right section:

- Item title.
- Type badge.
- Status.
- Reference number.
- Location.
- Date.
- Category.
- Brand.
- Color.
- Description.

Primary action:

- Claim Item, when eligible.

Additional:

- Report history.
- Claim status where appropriate.

Avoid unnecessary promotional boxes.

On mobile, stack image and information vertically.

---

# 10. FORMS AND AUTHENTICATION

Adapt CoreUI form patterns.

Apply to:

- Login.
- Registration.
- Create Report.
- Edit Report.
- Submit Claim.
- Profile.
- Category Management.
- Location Management.

Use consistent:

- Form labels.
- Input groups.
- Validation messages.
- Required indicators.
- Help text.
- Submit buttons.
- Cancel actions.

Image uploads should support:

- File preview.
- Remove selected file.
- Upload status.
- Clear errors.

Do not break existing PHP form submissions or CSRF protection.

---

# 11. VISUAL STYLE

Use CoreUI's component structure as the foundation.

Customize the theme for TitikTemu.

Preferred visual direction:

- Clean.
- Modern.
- Dashboard-oriented.
- Professional.
- Compact but breathable.
- Strong information hierarchy.

Suggested colors:

```css
:root {
  --tt-primary: #285b49;
  --tt-primary-hover: #1f4739;

  --tt-background: #f5f6f8;
  --tt-surface: #ffffff;

  --tt-text: #252c32;
  --tt-secondary: #69747d;

  --tt-border: #e4e8ec;

  --tt-success: #23865a;
  --tt-warning: #d99a32;
  --tt-danger: #cc4c4c;
  --tt-info: #4789c8;
}
```

Adjust as necessary to fit the chosen CoreUI theme.

Avoid excessive gradients and glassmorphism.

Do not turn the dashboard into a collection of floating cards with oversized corner radii.

Use consistent spacing, typography, and component sizes.

Use CoreUI's native icon system consistently or another single SVG icon library.

---

# 12. RESPONSIVE DESIGN

Responsive support is mandatory.

Test:

- 320px.
- 360px.
- 375px.
- 390px.
- 430px.
- 768px.
- 1024px.
- 1280px.
- 1440px.
- 1920px.

Mobile must feel like an actual application.

Implement:

- Off-canvas sidebar.
- Compact topbar.
- Responsive widgets.
- Mobile-friendly data tables.
- Responsive forms.
- Responsive dialogs.
- Proper image scaling.
- Accessible buttons.

Never hide navigation without replacing it.

Never force desktop tables to overflow uncontrollably.

For complex tables, use an appropriate mobile card representation.

No horizontal overflow is acceptable at 320px.

---

# 13. MOTION AND INTERACTION

Use CoreUI and Bootstrap's built-in interactive components where appropriate.

Add subtle motion:

- Sidebar transition.
- Dropdown transition.
- Modal transition.
- Toast entrance and exit.
- Button interaction feedback.
- Widget entrance.
- Table row hover.
- Upload preview transition.
- Loading indicators.

Do not add unnecessary cinematic landing-page animations.

Do not introduce multiple animation frameworks.

Use CSS transitions and existing CoreUI JavaScript interactions first.

Use GSAP only if a specific interaction genuinely requires it.

Respect `prefers-reduced-motion`.

Motion should make the software feel responsive, not distract users.

---

# 14. REAL DATA ONLY

This requirement is important.

Do not add fictional sections or arbitrary hardcoded content.

All:

- Statistics.
- Reports.
- Claims.
- Activity entries.
- User information.
- Categories.
- Locations.

must come from the existing database.

Existing SQL seed records are acceptable for local testing.

However, never hardcode fake dashboard statistics or duplicate item data inside PHP views.

When the database has no records, show a meaningful empty state.

Examples:

`Belum ada laporan barang.`

`Buat laporan pertama untuk mulai menggunakan sistem.`

Every visible action must perform a real action.

Remove decorative buttons without functionality.

---

# 15. TECHNICAL INTEGRATION

Preserve:

- Existing PHP Native architecture.
- Existing controllers.
- Existing models.
- Existing routes.
- MySQL database.
- PDO.
- Authentication.
- Role permissions.
- CSRF protection.
- CRUD operations.
- Search.
- Claim verification.
- Image uploads.

Bootstrap 5 and CoreUI are explicitly authorized for this UI replacement.

You may refactor existing layouts and views to integrate the template properly.

Do not rewrite backend logic without a concrete reason.

Do not alter database schema unnecessarily.

All assets required at runtime should be available locally inside the project.

The website must not require a Node development server when running through localhost.

---

# 16. CLEAN UP EXISTING UI

Audit:

- public/assets/css/main.css
- public/assets/js/main.js
- Existing view inline styles.
- Existing shared layouts.
- Navigation components.

Replace obsolete design patterns.

Do not append hundreds of conflicting CSS overrides to the old stylesheet.

Consolidate styles.

Remove unused classes.

Update:

- AGENT_NOTICE.md.
- workflows/06_ui_design_system.md.
- README.md.
- progress.md.

Document the adopted CoreUI source and MIT licensing.

---

# 17. VALIDATION

Run the actual application.

Inspect the rendered interface.

Use browser automation if available.

Test:

- Guest navigation.
- Student navigation.
- Administrator navigation.
- Sidebar collapse.
- Mobile drawer.
- Search.
- Filters.
- Forms.
- Modal interactions.
- CRUD actions.
- Claim verification.

Capture actual screenshots.

Required screenshot set:

1. Public overview desktop.
2. Public overview mobile.
3. Browse items desktop.
4. Browse items mobile.
5. Student dashboard desktop.
6. Student dashboard mobile.
7. Administrator dashboard desktop.
8. Administrator dashboard mobile.
9. Claim verification desktop.
10. Claim verification mobile.

Save them under:

`docs/ui-review/`

Run existing automated tests.

Do not claim completion if browser validation has not occurred.

---

# FINAL DESIGN DECISION

This project is no longer a marketing website.

It is a dashboard-first web application.

Use the actual CoreUI Free Bootstrap Admin Template as the foundation.

Adapt its real layout and components.

Do not invent another design direction.

Do not create another oversized promotional hero.

Do not generate filler text.

Do not fabricate statistics.

Do not add decorative sections that do not help users accomplish a task.

I want a professional dashboard application with a real sidebar, topbar, widgets, tables, forms, responsive navigation, and consistent interactions.

Prioritize working application interfaces over marketing presentation.

Make the existing product feel like a coherent software application.
