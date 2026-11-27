---
name: TitikTemu
description: Mixed-Media Tactile Collage & Daylight Registry Paper visual design system for campus lost-and-found reconciliation.
colors:
  primary: "#1d4ed8"
  primary-deep: "#1e40af"
  collage-sun: "#facc15"
  collage-sun-hover: "#eab308"
  sky-midnight: "#061b4e"
  sky-cobalt: "#1e4b9c"
  sky-twilight: "#7c6ca6"
  sky-peach: "#f3b268"
  sky-cream: "#fff1d4"
  lost-vermilion: "#c2410c"
  found-emerald: "#047857"
  neutral-bg: "#f4f5f7"
  surface: "#ffffff"
  surface-muted: "#ebedf2"
  mosaic-peach: "#fff3da"
  mosaic-cobalt: "#eaf0ff"
  mosaic-mint: "#e8f7f0"
  ink-primary: "#0b1324"
  ink-body: "#243047"
  ink-muted: "#4b5873"
  border-default: "#dce1ea"
typography:
  display:
    fontFamily: "Archivo, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "clamp(3.35rem, 11.6vw, 9.2rem)"
    fontWeight: 900
    lineHeight: 0.92
    letterSpacing: "-0.05em"
  headline:
    fontFamily: "Archivo, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "clamp(1.65rem, 2.8vw, 2.25rem)"
    fontWeight: 800
    lineHeight: 1.15
    letterSpacing: "-0.03em"
  title:
    fontFamily: "Archivo, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "1.06rem"
    fontWeight: 800
    lineHeight: 1.25
    letterSpacing: "-0.01em"
  body:
    fontFamily: "Public Sans, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.55
    letterSpacing: "0em"
  label:
    fontFamily: "Chivo Mono, ui-monospace, monospace"
    fontSize: "0.75rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0.05em"
rounded:
  xs: "6px"
  sm: "10px"
  md: "14px"
  lg: "18px"
  xl: "24px"
  pill: "9999px"
spacing:
  xs: "8px"
  sm: "12px"
  md: "20px"
  lg: "28px"
  xl: "40px"
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.surface}"
    rounded: "{rounded.pill}"
    padding: "10px 20px"
  button-primary-hover:
    backgroundColor: "{colors.primary-deep}"
  button-sun:
    backgroundColor: "{colors.collage-sun}"
    textColor: "{colors.ink-primary}"
    rounded: "{rounded.pill}"
    padding: "10px 20px"
  button-lost:
    backgroundColor: "{colors.lost-vermilion}"
    textColor: "{colors.surface}"
    rounded: "{rounded.pill}"
    padding: "10px 20px"
  card-item:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-primary}"
    rounded: "{rounded.lg}"
    padding: "19px 20px"
  input-field:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink-primary}"
    rounded: "{rounded.sm}"
    padding: "10px 14px"
---

# Design System: TitikTemu

## Overview

**Creative North Star: "Mixed-Media Tactile Collage & Daylight Registry Paper"**

TitikTemu bridges two contrasting visual registers into one coherent civic utility for Indonesian campus life: an editorial dusk-horizon collage entryway built around **real, background-removed physical photography** (Hydro Flask tumblers, wireless headphones, wallets, vehicle smartkeys, laptops, watches) floating in front of and behind a monumental display wordmark (`titiktemu`), anchored above a crisp, distraction-free daylight registry workspace (`#f4f5f7`) for searching, filing, claiming, and moderating campus lost-and-found reports.

The aesthetic rejects stock illustration templates, AI-generated plastic product renders, ungrounded dark-cyberpunk glassmorphism, and repetitive three-column SaaS feature grids. Below the twilight horizon band, cards adopt subtle sunlit swatch pastels (warm sand, cobalt wash, emerald mint) framed cleanly on crisp white paper with deep obsidian ink (`#0b1324`) and monospaced tracking metadata (`#TT-...`).

**Key Characteristics:**
- Atmospheric dusk gradient paired with fine risograph halftone dots and masked volcanic horizon (`campus-horizon.png`) emerging seamlessly into the sky.
- Monumental lowercase grotesk display wordmark (`Archivo`, 900 weight) interlocked directly with genuine isolated PNG cutouts across front (`z-index: 5`) and rear (`z-index: 3`) focal planes.
- Self-hosted variable typography (`Archivo`, `Public Sans`, `Chivo Mono`) loaded from local WOFF2 assets with tabular numerals enabled across metrics and timestamps.
- Daylight paper operational surfaces (`#f4f5f7` / `#ffffff`) enforcing 10 explicit print-ink status treatments (`published`, `claim_pending`, `pending_review`, `returned`, `resolved`, `approved`, `rejected`, `archived`, `cancelled`, `neutral`).
- Compositor-only micro-interactions driven by custom spring timing curves (`cubic-bezier(0.23, 1, 0.32, 1)`), strict pointer hover gating, and full `prefers-reduced-motion` collapse.

## Colors

TitikTemu pairs a rich dusk-to-daybreak horizon palette in atmospheric Entryway/Auth panes with cool gallery neutrals and semantic print-ink chips across operational views.

### Primary
- **Registry Cobalt** (`primary`): Core primary interactive color for active navigation tabs, submission triggers, focus outlines (`2px` solid), and primary workflow CTAs.
- **Cobalt Deep** (`primary-deep`): Pressed and pointer-hover state for primary triggers, preserving high legibility against crisp white labels.
- **Collage Signal Sun** (`collage-sun` / `collage-sun-hover`): High-visibility warm accent anchoring brand badges, active `"temu"` wordmark half, and sunlit hero triggers over deep midnight blue.

### Secondary
- **Midnight Horizon Blue** (`sky-midnight`) & **Atmosphere Cobalt** (`sky-cobalt`): Deep sky canvas anchors for the hero stage, Auth split collage pane, footer ground, and administrative navigation rail.
- **Twilight Violet** (`sky-twilight`), **Sunrise Peach** (`sky-peach`), & **Horizon Cream** (`sky-cream`): Multi-stop sky gradient bridging dusk blue to warm sunlit morning light across the mixed-media collage.

### Tertiary
- **Lost Vermilion** (`lost-vermilion`): Reserved exclusively for lost-item report semantics (`HILANG` tags, `+ Saya Kehilangan Barang`, missing-report metrics, and rejection warnings).
- **Found Emerald** (`found-emerald`): Reserved for found-item semantics (`TEMUAN` tags, live runtime status pills, resolution chips, and character-length validity indicators).

### Neutral
- **Registry Paper Canvas** (`neutral-bg`): Matte light-neutral page backdrop supporting sustained scanning without glare.
- **Crisp Card Surface** (`surface`) & **Recessed Cutout Stage** (`surface-muted`): Primary card/panel surfaces and subtle photography bays holding object PNG cutouts.
- **Pastel Mosaic Swatches** (`mosaic-peach`, `mosaic-cobalt`, `mosaic-mint`): Light chromatic backdrops inside homepage mosaic media frames (`aspect-ratio` editorial variety without overpowering photos).
- **Obsidian Ink** (`ink-primary`), **Slate Body** (`ink-body`), **Muted Slate** (`ink-muted`), & **Hairline Border** (`border-default`): Deep contrast hierarchy engineered to clear WCAG AA+ (>= 4.5:1) across daylight cards and data tables.

### Named Rules
**The Real Object Integrity Rule.** Decorative cutouts and catalog thumbnails on operational cards sit over clean paper or pastel stages using transparent PNG photographs (`object-fit: contain` for cutouts, `object-fit: cover` for genuine uploads). Never place fake vector emojis or AI-generated illustrations in object bays.
**The Signal Scarcity Rule.** Vermilion (`lost-vermilion`) and Cobalt (`primary`) remain anchored strictly to loss/found classification and primary navigation/action triggers so users parse item states within 100ms.

## Typography

**Display Font:** Archivo (Variable `600–900`, system sans fallback)
**Body Font:** Public Sans (Variable `400–700`, system sans fallback)
**Label / Monospace Font:** Chivo Mono (Variable `400–700`, monospace fallback)

**Character:** Heavy neo-grotesque letterforms (`Archivo`) deliver poster-scale presence at tight `-0.05em` tracking for the wordmark and compact headers, balanced by highly readable humanist `Public Sans` body copy and crisp `Chivo Mono` tabular indices for reference codes (`#TT-202611-0001`), dates, and uppercase status tags.

### Hierarchy
- **Display** (`900`, `clamp(3.35rem, 11.6vw, 9.2rem)`, line-height `0.92`, tracking `-0.05em`): Used strictly on the `titiktemu` collage hero wordmark.
- **Headline** (`800`, `clamp(1.65rem, 2.8vw, 2.25rem)`, line-height `1.15`, tracking `-0.03em`): Section headers (`Mozaik Barang Hilang & Temuan`) and page header titles.
- **Title** (`800`, `1.06rem`, line-height `1.25`, tracking `-0.01em`): Card headings (`item-card-title`), card container headers, and timeline actor headings.
- **Body** (`400–500`, `1rem` / `16px`, line-height `1.55`, constrained prose `.tt-prose` max-width `70ch`): Descriptions, verification notes, and form helper text.
- **Label** (`700`, `0.72–0.75rem`, line-height `1.2`, tracking `0.05–0.07em`, uppercase where tabbed/tagged): Monospace table headers, reference IDs, category breadcrumbs, and status chips (`font-variant-numeric: tabular-nums`).

### Named Rules
**The Zero-Eyebrow Rule.** Major workspace and section headings open directly with bold Archivo titles paired beside inline live count chips when useful; generic stacked uppercase eyebrow kickers above H1s are prohibited.

## Layout

TitikTemu structures public discovery around a full-bleed atmospheric collage canvas capped at `1280px` (`--tt-container-max`) inside `.app-container`, transitioning seamlessly to disciplined operational grids across student (`max-width: 1280px`) and split sidebar/workspace admin dashboards (`262px` fixed left dark rail + flexible `1fr` workspace).

On desktop (`>= 992px`), the landing page arranges 8 curated recent items inside a compact balanced **12-column photographic mosaic** (`.mosaic-grid`): Row 1 pairs two compact horizontal split spotlight cards (`6-col` `.mosaic-slot--featured`); Rows 2–3 present six compact `4-col` cards (3-up x 2 rows) for high visual density without dead whitespace. Below `992px`, mosaic slots collapse uniformly to 2 columns (`span 6`) and stacked single-column cards (`span 12`) under `768px`, while tables decorated with `.table-modern--stackable` convert cleanly into key-value mobile cards with `0px` horizontal overflow down to `320px`.

## Elevation & Depth

Surface hierarchy relies primarily on crisp `1px` structural hairline borders (`#dce1ea` / `#eaedf3`) and contrasting daylight paper/tactile pastel planes rather than heavy drop shadows at rest. Ambient layered shadows engage selectively on floating navigation pills, active interactive hover states (`translateY(-3px)` on mosaic cards), modals (`<dialog>`), and isolated hero PNG cutouts (`drop-shadow(0 18px 24px rgba(6, 20, 56, 0.26))`).

### Shadow Vocabulary
- **Subtle Resting Card** (`0 1px 2px rgba(11, 19, 36, 0.05), 0 4px 12px rgba(11, 19, 36, 0.04)`): Default resting lift on catalog cards and surface cards.
- **Card Hover & Sun Trigger** (`0 4px 10px -2px rgba(11, 19, 36, 0.06), 0 14px 28px -6px rgba(11, 19, 36, 0.08)`): Elevated response strictly under `@media (hover: hover) and (pointer: fine)`.
- **Floating Dialog & Drawer** (`0 12px 24px -6px rgba(6, 27, 78, 0.16), 0 28px 56px -12px rgba(6, 27, 78, 0.22)`): Topmost modal dialogs, nav user dropdown menus, and active search bar decks.

### Named Rules
**The Compositor Motion Rule.** All interactive state transitions explicitly list discrete compositor-safe properties (`transform`, `opacity`, `background-color`, `border-color`, `color`, `box-shadow`) using `--ease-out` (`cubic-bezier(0.23, 1, 0.32, 1)`); `transition: all` is strictly forbidden, pointer hover rules are fenced inside `@media (hover: hover) and (pointer: fine)`, and `@media (prefers-reduced-motion: reduce)` collapses all timings to `0.01ms` with zero hidden opacity locks.

## Shapes

Corner geometry maintains concentric nesting from small monospace badges up to pill triggers and rounded hero panels:
- Monospace tags and secret badges sit on tight crisp corners (`6px`).
- Inputs, select fields, preview thumbnails, and mobile drawer buttons share comfortable ergonomic rounding (`10px` / `14px`).
- Catalog cards and operational tables expand gently to `18px`, with split login panels and manifesto surfaces reaching `24px`.
- Navigation pills, filter switchers, status chips, search capsules, and action buttons adopt full pill capsules (`9999px`) with guaranteed `44px` minimum touch target height (`38px` compact `.btn-tt-sm`).

## Components

Every interactive component enforces an 8-state behavioral baseline (default, hover under fine pointer, keyboard `:focus-visible`, tactile `:active` scale `0.97`, `:disabled` muted cursor lock, `.is-loading` inline spinner state, empty state, and error/validation feedback) without layout shift.

### Buttons
- **Shape:** Full pill capsule (`9999px`) with `white-space: nowrap`, minimum `44px` height (`38px` compact `-sm` variant).
- **Primary / Semantic Triggers:** Solid cobalt (`#1d4ed8`), warm sun (`#facc15` on dark obsidian ink), lost vermilion (`#c2410c`), or found emerald (`#047857`) with crisp white label text (`700` Archivo).
- **Hover / Focus:** Discrete darkening shift under fine pointers; `:focus-visible` emits a clean `2px` cobalt ring offset by `2px`; `:active` depresses cleanly to `scale(0.97)` over `130ms`.
- **Secondary / Ghost / Danger:** Light paper surface with strengthened border (`#c2cad8`), hairline transparent ghost button, or soft red-tinted danger trigger (`#fef2f2` / `#b91c1c`).

### Chips
- **Style:** Pill capsule (`9999px`) status badges pairing an `8px` circular semantic dot via `::before` pseudo-element with crisp monospace/sans label (`700` weight, `0.73rem`).
- **State:** Explicitly distinguishes all active and historical states (`Terbit`, `Sudah Dikembalikan`, `Selesai`, `Disetujui`, `Klaim Diproses`, `Menunggu Review`, `Ditolak`, `Dibatalkan`, `Diarsipkan`). Historical audit trails render neutral tags to avoid visual noise alongside active header chips.

### Cards / Containers
- **Corner Style:** Soft rounded outer corners (`18px` cards / panels; `24px` feature spreads).
- **Background:** Crisp pure white (`#ffffff`) over `#f4f5f7` background paper, with pastel radial halftone media bays inside mosaic slots (`mosaic-peach`, `mosaic-cobalt`, `mosaic-mint`).
- **Shadow Strategy:** Rests flat with Subtle border (`#dce1ea`), elevating smoothly `-3px` on pointer hover (`clamp` clamped imagery inside `.item-card-media`).
- **Internal Padding:** Card headers `16px 20px`, bodies `20px` (consistent `19px 20px` inside item cards).

### Inputs / Fields
- **Style:** Solid white (`#ffffff`) background, uniform `1.5px` border (`#dce1ea`) preventing layout shift on focus, `10px` radius, `min-height: 44px`, and crisp `10px 14px` interior padding.
- **Focus:** Smooth border transition to `#1d4ed8` paired with `0 0 0 3px rgba(29, 78, 216, 0.25)` glow (`caret-color: #1d4ed8`).
- **Error / Disabled:** `.is-invalid` shifts border to vermilion red (`#dc2626`) over `#fffafa`; disabled inputs adopt `#ebedf2` fill cleanly (`cursor: not-allowed`). Drag-and-drop image upload zones frame dotted cobalt hover targets and grid thumbnail previews.

### Navigation
- **Style & Mobile Treatment:** Public hero uses a sticky frosted/transparent header switching on scroll (`window.scrollY > 36`) to crisp daylight white (`rgba(255, 255, 255, 0.94)` with backdrop blur); internal pages open directly on daylight solid mastheads with centered pill link clusters, search bar, user dropdown (no duplicate JS handlers), and accessible off-canvas mobile drawer (`inert` + Escape + focus restoration) below `992px`. Admin views lock a `262px` midnight navy rail (`#09132b`) sliding off-canvas on viewports `< 992px`.

### Collage Stage & Mosaic Spread
The landing page's signature component layers an `8-stop` dawn-to-dusk gradient, fine `5px` risograph halftone screen, multi-plane Mount Bromo volcanic skyline PNG (`campus-horizon.png`, `z-index: 3`) interleaving occluded cutouts behind the ridge (`tumbler.png`, `smartwatch.png` at `z-index: 2`), directional multi-edge entrance animations (`tt-enter-from-tl`, `tt-enter-from-tr`, `tt-enter-from-left`, `tt-enter-from-bl`, `tt-enter-from-br`, `tt-enter-from-behind`), midground/foreground objects framing the monumental `titiktemu` wordmark with desktop pointer parallax, plus smooth inertial desktop wheel scrolling (`initSmoothScroll`) and `IntersectionObserver` scroll-triggered reveals (`[data-reveal]`) across cards, catalog filters, and tactile neo-skeuomorphic forms.

## Do's and Don'ts

### Do:
- **Do** isolate genuine physical product photography as transparent PNG cutouts floating cleanly around hero/auth canvases and centered within catalog studio bays (`object-fit: contain` for cutouts, `object-fit: cover` for user photos).
- **Do** enforce uniform `min-height: 44px` touch targets, explicit `white-space: nowrap` on clickable text buttons/badges, and `.table-modern--stackable` conversion below `768px`.
- **Do** guard every motion hover rule inside `@media (hover: hover) and (pointer: fine)` and keep transitions restricted to `transform`, `opacity`, `background-color`, `border-color`, and `box-shadow`.
- **Do** keep `private_details` visually isolated in yellow verification callouts (`.secret-box-modern`) strictly inside creator edit/owner views and Admin review workspaces, never exposed on public catalog tiles.

### Don't:
- **Don't** introduce `transition: all`, arbitrary `linear` UI easing, inline `style=` attributes, inline `onclick=`/`onsubmit=` attributes, or decorative UI emojis in `app/Views/**/*.php`.
- **Don't** generate AI-illustrated product artwork or generic floating gradients to stand in for lost/found items.
- **Don't** stack generic eyebrow kickers over page H1 titles or reintroduce multi-column template marketing rows below the hero.
- **Don't** strip historical `status_label()` neutral tags into loud active status chips inside chronological audit timelines.
