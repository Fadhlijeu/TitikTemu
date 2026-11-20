# TITIKTEMU 2.0

## UI/UX EVOLUTION — DESIGN PARTNER & FRONTEND ENGINEERING BRIEF

Repository: `Fadhlijeu/TitikTemu`

Working Directory: `D:/PROJECT/TitikTemu`

Objective: Transform the existing website into a visually refined, responsive, animated, and professionally designed digital product.

Primary Focus:

- UI/UX redesign
- Responsive engineering
- Motion design
- Component refinement
- Visual consistency
- Interaction quality
- Cross-device experience

Existing Backend:

- PHP Native 8.x
- MySQL / MariaDB
- PDO
- HTML5
- Vanilla CSS
- Vanilla JavaScript

---

# 01. YOUR ROLE

Work alongside me as a senior product designer, UI/UX engineer, and frontend development partner.

Do not approach this task as a code-generation exercise.

I expect you to understand the current product, identify visual weaknesses, investigate design alternatives, and help evolve the existing implementation into a significantly better experience.

Think like someone responsible for the quality of a real digital product.

Your responsibilities:

1. Understand the existing system before changing it.
2. Identify why the current interface looks generic, rigid, or incomplete.
3. Research suitable design and interaction patterns.
4. Evaluate different implementation approaches.
5. Propose a coherent visual direction.
6. Implement the improvements directly.
7. Test the actual result across devices.
8. Explain important design and engineering decisions.

You are allowed to exercise design judgment.

Do not blindly follow an arbitrary checklist when a better implementation is available.

However, maintain the product's functionality, identity, and technical constraints.

I value thoughtful collaboration over mechanical instruction-following.

---

# 02. UNDERSTAND THE EXISTING PRODUCT FIRST

Before implementing anything, inspect:

- AGENT_NOTICE.md
- progress.md
- project.md
- README.md
- workflows/00_overview.md
- workflows/01_requirements.md
- workflows/02_architecture.md
- workflows/06_ui_design_system.md
- public/assets/css/main.css
- public/assets/js/main.js
- All existing public views
- All authentication views
- All student dashboard views
- All administrator views

The repository already contains an implemented PHP application.

Do not initialize a new project.

Do not replace the existing architecture with React, Next.js, Vue, Laravel, Bootstrap, Tailwind, or another framework.

Keep PHP Native + MySQL + Vanilla CSS + Vanilla JavaScript.

The task is to improve the existing product, not rebuild its backend.

## Existing UI Issues to Investigate

The current implementation has several known problems:

- Only two major responsive breakpoints.
- Mobile navigation disappears without a proper replacement.
- Landing-page hero relies on inline grid styles.
- Item-detail layout uses fixed two-column inline grid declarations.
- Many components have inline styles.
- Dashboard sidebars are not properly optimized for mobile.
- Global CSS lacks a dedicated motion system.
- JavaScript has almost no visual interaction logic.
- Design documentation and actual CSS tokens are inconsistent.
- Several pages look like static forms or conventional administrative tables.

Verify these observations against your working copy.

Do not assume that fixing the existing CSS alone will resolve every issue.

Look at the actual component hierarchy and layout relationships.

---

# 03. RESEARCH BEFORE DESIGNING

Use these GitHub repositories as design and implementation references.

They are references to study, not complete templates to install.

## GSAP

https://github.com/greensock/GSAP

Explore:

- Timelines.
- ScrollTrigger.
- Staggered transitions.
- Responsive animations.
- matchMedia.
- Animation cleanup.

## Free GSAP Effects

https://github.com/jaydickinson/free-gsap-effects

Explore:

- Fullscreen Hamburger Menu.
- Collapsible Sidebar.
- Progress Stepper.
- Animated Tabs.
- Skeleton Loader.
- Image Clip Reveal.
- Hover Underline.
- CSS Scroll Reveal.

Inspect the actual implementation of relevant examples.

Do not blindly copy the entire components.

## Tabler

https://github.com/tabler/tabler

Explore:

- Dashboard composition.
- Tables.
- Responsive administrative layouts.
- Form design.
- Sidebar behavior.
- Status indicators.

Study the layout patterns without importing the Bootstrap framework.

## shadcn/ui

https://github.com/shadcn-ui/ui

Explore:

- Component hierarchy.
- Input states.
- Dropdown behavior.
- Dialog interaction.
- Accessibility.
- Consistent component variants.

Translate the design principles into our existing HTML/CSS/JavaScript architecture.

## Lucide

https://github.com/lucide-icons/lucide

Use its icon language as the primary icon reference.

Use local SVG assets or inline SVG.

Avoid unnecessary runtime dependencies.

## Research Deliverable

Create:

`docs/UI_RESEARCH.md`

Document:

- Repositories investigated.
- Relevant components.
- What is useful for TitikTemu.
- What should not be copied.
- Proposed implementation choices.
- Dependency and licensing considerations.

Keep this document concise and useful.

Do not turn it into a list of links without analysis.

---

# 04. VISUAL DIRECTION

## Art Direction: ORGANIC EDITORIAL INTERFACE

Evolve the existing Campus Archive identity.

The new direction should feel:

- Contemporary.
- Expressive.
- Refined.
- Interactive.
- Welcoming.
- Premium.
- Human-designed.

A combination of:

1. Editorial typography.
2. Tactile digital surfaces.
3. Restrained glassmorphism.
4. Organic layout compositions.
5. Carefully controlled asymmetry.
6. Smooth motion design.

The website should not resemble a generic AI-generated SaaS dashboard.

## Color

Start from the existing warm palette, then refine it.

Suggested tokens:

```css
:root {
  --tt-bg: #f7f5ef;
  --tt-surface: #fffefa;
  --tt-ink: #202923;
  --tt-forest: #244b3c;
  --tt-coral: #e47758;
  --tt-sage: #aabba9;
  --tt-muted: #737c74;
  --tt-border: #e3ded2;

  --tt-radius-sm: 6px;
  --tt-radius-md: 12px;
  --tt-radius-lg: 20px;
  --tt-radius-xl: 28px;

  --tt-shadow-soft: 0 8px 24px rgba(32, 41, 35, 0.06);

  --tt-shadow-float: 0 20px 50px rgba(32, 41, 35, 0.1);
}
```

These tokens are starting points.

You may refine them based on contrast, hierarchy, and component requirements.

Avoid arbitrary hardcoded colors.

## Typography

Retain the possibility of an editorial serif combined with a modern sans-serif.

Suggested:

- Instrument Serif for expressive display headlines.
- Manrope or a suitable contemporary sans-serif for interface text.
- JetBrains Mono for reference numbers and metadata only.

Use:

- Fluid typography with clamp().
- Controlled letter spacing.
- Strong headline hierarchy.
- Consistent line lengths.
- Readable text sizes.
- Proper text wrapping.

Do not use decorative typography everywhere.

## Surface Treatment

Use glassmorphism selectively.

Suitable elements:

- Sticky navigation.
- Dialog backdrops.
- Filter panels.
- Floating utility controls.
- Image gallery overlays.

Do not make all cards translucent.

Do not use excessive blur.

Use actual surface contrast instead of stacking unnecessary shadows.

## Texture

Explore:

- Very subtle grain.
- Soft noise.
- Restrained gradient lighting.
- Fine editorial separators.
- Layered surfaces.
- Small graphical annotations.

Avoid putting a full-page grid over every section.

The page must have visual breathing room.

---

# 05. MAKE THE WEBSITE FEEL ALIVE

The absence of animation is a major weakness in the current website.

Introduce a coherent motion language.

Do not add animations randomly.

Every animation should improve feedback, hierarchy, navigation, or visual continuity.

## Motion Reference

Use GSAP as the preferred animation tool when a timeline or scroll choreography genuinely benefits from it.

I explicitly authorize evaluating and integrating GSAP as the primary animation dependency.

Use an exact pinned version rather than an unpinned `@latest` dependency.

Document the selected version and license.

Do not simultaneously introduce GSAP, AOS, Lenis, and several other animation libraries.

Prefer one coherent animation approach.

## Recommended Motion Patterns

### A. Page Entrance

When a page loads:

- Header appears with a subtle entrance.
- Main heading reveals smoothly.
- Supporting text follows.
- Primary actions enter with a small stagger.
- Main imagery settles into place.

Avoid exaggerated zooms.

### B. Scroll Reveal

Use ScrollTrigger or IntersectionObserver for:

- Section entrances.
- Catalog image reveals.
- Statistics.
- Editorial content.
- Timeline sections.

Use small vertical movement and opacity transitions.

### C. Item Card Interaction

When a pointer hovers over a card:

- Image scales slightly.
- Card elevates subtly.
- Metadata remains stable.
- Arrow or action indicator moves naturally.

Touch devices must not depend on hover.

### D. Navigation

Implement an animated mobile menu.

The menu should:

- Open with a smooth transition.
- Stagger navigation links.
- Show the correct active page.
- Close with Escape.
- Close when a navigation link is selected.
- Support keyboard navigation.
- Manage focus appropriately.
- Prevent background scrolling while open.

### E. Modal and Dialog

Implement:

- Backdrop fade.
- Small scale/opacity entrance.
- Smooth exit.
- Escape handling.
- Click-outside handling where appropriate.

Maintain accessible focus behavior.

### F. Buttons

Introduce meaningful microinteractions:

- Hover feedback.
- Press feedback.
- Focus-visible state.
- Loading state.
- Disabled state.
- Success feedback.

Avoid magnetic cursor effects or hover-only essential controls.

### G. Form Interactions

Improve:

- Focus transitions.
- Validation feedback.
- Upload preview.
- Drag-and-drop upload zone where appropriate.
- Step indicators for multi-step workflows.
- Inline error messages.

Do not animate the layout in a way that causes disruptive movement.

## Performance

Prefer transform and opacity animations.

Avoid continuously animating expensive properties.

Respect:

```css
@media (prefers-reduced-motion: reduce) {
  /* Disable or simplify nonessential motion */
}
```

Provide static fallbacks.

Animation must remain optional to functionality.

---

# 06. RESPONSIVE ENGINEERING

This is a critical requirement.

The existing website is too desktop-oriented.

Design the layouts from the smallest screen upward.

Do not treat mobile as a compressed desktop.

## Required Viewport Tests

Test at:

| Device Category  |  Width |
| ---------------- | -----: |
| Small Mobile     |  320px |
| Standard Mobile  |  360px |
| Mobile           |  375px |
| Modern Mobile    |  390px |
| Large Mobile     |  430px |
| Tablet Portrait  |  768px |
| Tablet Landscape | 1024px |
| Laptop           | 1280px |
| Desktop          | 1440px |
| Wide Desktop     | 1920px |

## Navigation

Desktop:

- Horizontal navigation.
- Proper active state.
- Balanced spacing.

Mobile:

- Compact brand area.
- Hamburger button.
- Animated overlay or drawer.
- Accessible close control.

Never simply hide all navigation links.

## Landing Page

Desktop:

- Asymmetric editorial hero.
- Distinctive display typography.
- Prominent search.
- Carefully positioned image composition.

Tablet:

- Reduced spacing.
- Adjusted typography.
- Balanced two-column or transitional layout.

Mobile:

- Single-column composition.
- Strong headline.
- Full-width search.
- Properly stacked actions.
- No fixed-width content.
- No horizontal scrolling.

## Browse Page

Desktop:

- Search and filters arranged efficiently.
- Responsive item catalog.
- Clear sorting controls.

Mobile:

- Search occupies the available width.
- Filters can open in a bottom sheet or compact expandable panel.
- Results remain readable.
- Cards use a single-column or suitable compact grid.
- Pagination remains accessible.

Do not force four filter columns into narrow screens.

## Item Detail

Desktop:

- Image gallery and information side by side.

Mobile:

- Image gallery first.
- Information follows.
- Metadata uses a readable layout.
- Claim action remains prominent.
- No clipped content.

## Student Dashboard

Desktop:

- Proper sidebar.
- Clear workspace.
- Content hierarchy.

Mobile:

- Compact navigation.
- Off-canvas sidebar or another suitable mobile navigation pattern.
- Dashboard metrics reflow.
- Tables become readable card lists where appropriate.
- Primary actions remain accessible.

## Administrator Dashboard

Give administrator pages the same attention as the public website.

Implement:

- Responsive operational metrics.
- Responsive tables.
- Mobile claim-review layout.
- Compact navigation.
- Readable filters.
- Proper action placement.

Do not optimize only the landing page and leave administrative pages unusable on mobile.

## Form Responsiveness

All forms must be usable at 320px.

Check:

- Input widths.
- Select controls.
- Date/time fields.
- Upload areas.
- Labels.
- Error messages.
- Submit buttons.
- Modal widths.

Use CSS Grid and Flexbox correctly.

Avoid hardcoded widths that exceed the available viewport.

---

# 07. PAGE-BY-PAGE DESIGN EVOLUTION

Improve every existing page, not just the homepage.

## Public Pages

1. Landing Page.
2. Browse Catalog.
3. Item Details.

## Authentication

4. Login.
5. Registration.

## Student Workspace

6. Student Dashboard.
7. Create Lost Report.
8. Create Found Report.
9. Edit Report.
10. Claims.
11. Claim Submission.
12. Profile.

## Administrator Workspace

13. Admin Overview.
14. Report Management.
15. Report Details.
16. Claim Review.
17. Category Management.
18. Location Management.
19. User Management.
20. Activity History.

The exact existing routes and PHP controller structure must be preserved.

Improve the views without breaking backend integration.

---

# 08. COMPONENT ARCHITECTURE

The current heavy use of inline styles makes design refinement difficult.

Gradually refactor inline styles into reusable CSS classes.

Do not rewrite all views blindly.

Create reusable UI patterns for:

- Buttons.
- Navigation.
- Dropdowns.
- Search fields.
- Filter controls.
- Item cards.
- Status badges.
- Dialogs.
- Forms.
- Upload zones.
- Tables.
- Empty states.
- Alerts.
- Pagination.
- Dashboard metrics.
- Sidebar navigation.
- Timeline.
- Toast notifications.

Organize the CSS in a maintainable manner.

A suitable direction:

```text
public/assets/
├── css/
│   ├── main.css
│   ├── tokens.css
│   ├── base.css
│   ├── layout.css
│   ├── components.css
│   ├── public-pages.css
│   ├── dashboard.css
│   ├── forms.css
│   ├── responsive.css
│   └── motion.css
│
├── js/
│   ├── main.js
│   ├── navigation.js
│   ├── motion.js
│   ├── interactions.js
│   └── upload-preview.js
│
└── images/
```

You may retain a simpler structure if it better fits the existing PHP architecture.

Avoid unnecessary fragmentation.

Keep all assets locally accessible whenever practical.

Do not rely on external image hotlinks for essential content.

---

# 09. VISUAL QUALITY ASSURANCE

Do not judge the result solely by reading CSS.

A responsive interface must be inspected visually.

When browser automation is available:

1. Start the actual PHP application.
2. Connect to the existing database.
3. Use demo accounts.
4. Open each important page.
5. Capture desktop screenshots.
6. Capture mobile screenshots.
7. Inspect overflows.
8. Inspect navigation interactions.
9. Inspect animations.
10. Fix visual defects.

Use Playwright or an already available browser automation tool when practical.

Do not install unnecessary heavy tooling only for screenshot generation.

If browser automation is unavailable, explain the limitation and conduct the strongest available validation.

## Screenshot Deliverables

Prepare screenshots for at least:

- Public landing page — Desktop.
- Public landing page — Mobile.
- Browse catalog — Desktop.
- Browse catalog — Mobile.
- Item detail — Mobile.
- Student dashboard — Desktop.
- Student dashboard — Mobile.
- Administrator dashboard — Desktop.
- Administrator dashboard — Mobile.
- Claim verification — Mobile.

Save them in:

`docs/ui-review/`

Capture genuine application screenshots, not Figma mockups presented as implemented pages.

---

# 10. ACCESSIBILITY

Maintain accessibility throughout the redesign.

Implement:

- Semantic HTML.
- Keyboard navigation.
- Visible focus states.
- Appropriate ARIA labels.
- Accessible modal behavior.
- Color contrast.
- Reduced-motion support.
- Input labels.
- Descriptive errors.
- Touch-friendly controls.

Target WCAG 2.2 AA where practical.

Do not sacrifice accessibility for animation.

---

# 11. FUNCTIONAL PRESERVATION

This is a UI/UX evolution task.

Do not accidentally remove existing functionality.

Preserve:

- Authentication.
- Session management.
- Role permissions.
- Report CRUD.
- Image uploads.
- Search and filters.
- Manual synonym matching.
- Claim submissions.
- Claim verification.
- Database transactions.
- Status history.
- Administrator CRUD.

Do not introduce AI.

Do not introduce external AI APIs.

Do not add Machine Learning.

Do not change the database schema unless an actual problem is discovered that requires a documented migration.

All forms must remain functional.

All navigation links must remain valid.

All actions must remain connected to their PHP controllers.

---

# 12. DESIGN DOCUMENTATION RECONCILIATION

Update the existing design documentation to reflect the actual new implementation.

Important:

The old `workflows/06_ui_design_system.md` and current `main.css` are inconsistent.

Reconcile them.

Document:

- New art direction.
- Final color tokens.
- Typography.
- Component styles.
- Responsive breakpoints.
- Motion principles.
- Accessibility rules.
- Iconography.

Also review the outdated Vite reference in AGENT_NOTICE.md.

Do not change the actual technology stack.

Keep the project PHP Native.

Create a new:

`docs/UI_AUDIT.md`

Include:

- Initial weaknesses.
- Improvements made.
- Before/after comparisons.
- Responsive validation.
- Motion validation.
- Remaining limitations.

---

# 13. IMPLEMENTATION APPROACH

Work collaboratively and iteratively.

I do not want you to rush into replacing the entire stylesheet.

Use this process:

## Stage A — Understand

Inspect the current code.

Trace how views, layouts, controllers, and CSS connect.

Identify reusable components.

Check which pages share layouts.

Determine the safest way to improve the visual system.

## Stage B — Diagnose

Prepare a clear UI audit.

Separate problems into:

- Visual hierarchy.
- Typography.
- Layout.
- Responsive behavior.
- Component inconsistency.
- Missing interactions.
- Missing motion.

Prioritize issues by their effect on the experience.

## Stage C — Establish the Design Direction

Define the new visual language.

Before coding every page, establish:

- Color tokens.
- Typography scale.
- Spacing.
- Surface treatments.
- Button styles.
- Form styles.
- Navigation.
- Motion principles.

Create a small representative implementation using the landing page and catalog.

Use those pages to validate the design direction.

## Stage D — Expand

Once the visual direction is coherent:

- Update public pages.
- Update authentication.
- Update student pages.
- Update administrator pages.
- Implement responsive navigation.
- Implement interaction patterns.
- Implement motion.

Share reusable styles rather than duplicating CSS.

## Stage E — Validate

Inspect the actual rendered application.

Do not consider the redesign complete just because the code compiles.

Fix issues discovered during browser inspection.

## Stage F — Consolidate

Remove obsolete styles.

Resolve conflicting CSS rules.

Remove unused JavaScript.

Update design documentation.

Update progress.md.

Preserve the existing application architecture.

---

# 14. COMMUNICATION EXPECTATIONS

Treat me as the product owner, not as someone who only gives commands.

When you encounter an important design decision:

- Explain the issue.
- Present the practical alternatives.
- Explain the tradeoffs.
- Select the option that best fits the product.
- Implement it when it is within the agreed scope.

Do not ask for approval on every small CSS adjustment.

Do not silently make major architectural changes.

If you discover that a proposed animation would hurt mobile performance, explain why and choose a better implementation.

If a visual effect is unnecessary, leave it out.

Do not invent features simply to make the UI look impressive.

The goal is not to maximize animation count.

The goal is to make the actual product enjoyable, clear, and professionally presented.

---

# 15. DEFINITION OF DONE

The redesign is complete when:

### Visual

- [ ] A coherent new visual identity exists.
- [ ] Typography has clear hierarchy.
- [ ] Layouts are visually balanced.
- [ ] Components are consistent.
- [ ] Images are presented properly.
- [ ] The result does not resemble a generic AI dashboard.

### Responsive

- [ ] 320px works.
- [ ] 360px works.
- [ ] 390px works.
- [ ] 430px works.
- [ ] Tablet works.
- [ ] Laptop works.
- [ ] Desktop works.
- [ ] No unintended horizontal overflow.

### Motion

- [ ] Hero entrance works.
- [ ] Section reveals work.
- [ ] Item interactions work.
- [ ] Mobile menu animates.
- [ ] Dialogs animate.
- [ ] Form feedback works.
- [ ] Reduced-motion preferences are respected.

### Functionality

- [ ] Existing CRUD remains functional.
- [ ] Authentication works.
- [ ] Claims work.
- [ ] Administration works.
- [ ] Database persistence remains intact.

### Validation

- [ ] Screenshots are captured.
- [ ] Mobile navigation is tested.
- [ ] Forms are tested.
- [ ] Existing automated tests are executed.
- [ ] No unreported errors remain.

### Documentation

- [ ] UI_RESEARCH.md exists.
- [ ] UI_AUDIT.md exists.
- [ ] UI design system is updated.
- [ ] progress.md is updated.

---

# FINAL EXPECTATION

I want to see a meaningful evolution of TitikTemu.

Not simply:

- More shadows.
- More rounded cards.
- More gradients.
- More animations.
- A different color palette.

I want a website with strong visual identity, thoughtful composition, responsive behavior, polished interactions, and a sense of motion.

The product must feel designed rather than assembled.

Study the references, understand why their interfaces work, and translate the relevant principles into our existing architecture.

Make informed decisions.

Preserve what already works.

Improve what does not.

And most importantly, inspect the actual result rather than assuming that the code looks good.
