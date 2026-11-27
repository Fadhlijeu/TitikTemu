# TitikTemu UI & Motion Verification Summary

- **Timestamp (UTC)**: `2026-11-27T18:46:00.218940+00:00`
- **Base URL**: `http://127.0.0.1:8000`
- **Mode**: `static + playwright (chrome)`
- **Overall Passed**: `PASS`

## 1. Static CSS/JS Compliance (Rules S1-S7)
- **Status**: `PASS` (0 violation(s), 7 advisory note(s))

| File | Role | Reduced Motion | Violations |
|---|---|---|---:|
| `public/assets/css/main.css` | active | True | 0 |
| `public/assets/js/campus-map.js` | active | True | 0 |
| `public/assets/js/main.js` | active | True | 0 |

### Advisory View Hygiene Counts (`app/Views/**/*.php`)
- Inline `style=`: `0` | Inline `onclick`/`onsubmit`: `0` | Legacy `var(--color-`: `0` | Emoji markers: `0`

## 2. Playwright Route Matrix (46/46 Checks Passed)

| Route | Viewport | Status | Console/Page Err | Broken Img | Zero SVG | Overflow | Result |
|---|---|---:|---:|---:|---:|---:|---|
| `/` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/browse.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/browse.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/map.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/map.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/item.php?id=20` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/item.php?id=20` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/item.php?id=999999` | 1440x900 | 404 | 1 | 0 | 0 | 0px | PASS |
| `/item.php?id=999999` | 390x844 | 404 | 1 | 0 | 0 | 0px | PASS |
| `/login.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/login.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/register.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/register.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/dashboard.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/dashboard.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/report-create.php?type=lost` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/report-create.php?type=lost` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/report-create.php?type=found` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/report-create.php?type=found` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/report-edit.php?id=8` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/report-edit.php?id=8` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/claim-create.php?report_id=7` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/claim-create.php?report_id=7` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/claims.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/claims.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/profile.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/profile.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/index.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/index.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/reports.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/reports.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/report-detail.php?id=20` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/report-detail.php?id=20` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/claims.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/claims.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/claim-review.php?id=3` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/claim-review.php?id=3` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/categories.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/categories.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/locations.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/locations.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/users.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/users.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/activity.php` | 1440x900 | 200 | 0 | 0 | 0 | 0px | PASS |
| `/admin/activity.php` | 390x844 | 200 | 0 | 0 | 0 | 0px | PASS |

## 3. Narrow Mobile (320x720) & Interactive Checks

| Check | Result | Detail |
|---|---|---|
| `320x720:landing` | PASS | status=200, overflow=0px |
| `320x720:browse` | PASS | status=200, overflow=0px |
| `320x720:campus_map` | PASS | status=200, overflow=0px |
| `320x720:item_detail` | PASS | status=200, overflow=0px |
| `320x720:auth_login` | PASS | status=200, overflow=0px |
| `320x720:student_dashboard` | PASS | status=200, overflow=0px |
| `320x720:student_report_create_lost` | PASS | status=200, overflow=0px |
| `320x720:admin_overview` | PASS | status=200, overflow=0px |
| `320x720:admin_reports` | PASS | status=200, overflow=0px |
| `320x720:admin_claim_review` | PASS | status=200, overflow=0px |
| `home_discovery_filter_tabs` | PASS | all=8, lost=3, found=5 |
| `public_mobile_drawer` | PASS | Opened & closed cleanly on 390x844 |
| `admin_mobile_drawer` | PASS | Opened & closed cleanly on 390x844 |
| `item_gallery_switcher` | PASS | Single-image item (id=20); switcher skipped cleanly |
| `navbar_user_dropdown` | PASS | Dropdown opened cleanly |
| `prefers_reduced_motion_emulation` | PASS | opacities={'.hero-title': '1', '.hero-lead': '1', '.stats-ribbon': '1'} |
| `campus_map_interactive_flow` | PASS | K2 floors=12, compass+lt3_prk+wc_mf+win=ok, search_jump=K2-1202, lt2_void=ok, lt4_classes=9, 3d_h=720px_locked |
