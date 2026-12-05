#!/usr/bin/env python3
"""
TitikTemu Playwright & Static CSS/JS Compliance Harness.

Zero-arg runnable (`python scripts/capture_ui_review.py`) with CLI flags for
custom `--base-url`, `--out-dir`, `--static-only`, and `--browser-channel`.
Verifies all 22 GET routes across desktop (1440x900), mobile (390x844), and
narrow mobile (320x720), interactive controls, prefers-reduced-motion emulation,
and static CSS/JS motion compliance rules (S1-S7).
"""

from __future__ import annotations

import argparse
import json
import os
import re
import sys
import time
import urllib.error
import urllib.parse
import urllib.request
from dataclasses import dataclass, field
from datetime import datetime, timezone
from pathlib import Path
from typing import Any


PROJECT_ROOT = Path(__file__).resolve().parents[1]
DEFAULT_BASE_URL = "http://127.0.0.1:8000"
DEFAULT_OUT_DIR = PROJECT_ROOT / "docs" / "ui-review"

PHP_ERROR_RE = re.compile(
    r"(?:<b>)?(?:Fatal error|Parse error|Warning|Notice|Deprecated)(?:</b>)?\s*:[\s\S]{0,400}?\bon line\s+(?:<b>)?\d+"
    r"|Uncaught\s+(?:Error|Exception|[A-Z]\w*(?:Error|Exception))\s*:",
    re.IGNORECASE,
)

DISALLOWED_TRANSITION_PROPS = {
    "width",
    "height",
    "min-width",
    "max-width",
    "min-height",
    "max-height",
    "top",
    "left",
    "right",
    "bottom",
    "inset",
    "margin",
    "margin-top",
    "margin-right",
    "margin-bottom",
    "margin-left",
    "padding",
    "padding-top",
    "padding-right",
    "padding-bottom",
    "padding-left",
    "border-width",
    "font-size",
    "line-height",
    "gap",
    "background-position",
    "background-size",
    "visibility",
}

TRANSITION_KEYWORDS = {
    "none",
    "all",
    "ease",
    "linear",
    "ease-in",
    "ease-out",
    "ease-in-out",
    "step-start",
    "step-end",
    "steps",
    "cubic-bezier",
    "var",
    "inherit",
    "initial",
    "unset",
    "revert",
    "allow-discrete",
    "normal",
}

COMPOSITOR_ONLY_PROPS = {"transform", "opacity", "clip-path", "filter"}
MOTION_TRANSITION_PROPS = {"transform", "opacity", "clip-path", "filter", "all"}


# ---------------------------------------------------------------------------
# Line-Preserving Comment Strippers & Static CSS/JS Engine
# ---------------------------------------------------------------------------

def strip_css_comments(text: str) -> str:
    """Strip CSS /* ... */ comments outside quoted strings while preserving line numbers."""
    out: list[str] = []
    i = 0
    n = len(text)
    in_quote: str | None = None
    while i < n:
        ch = text[i]
        if in_quote:
            out.append(ch)
            if ch == "\\" and i + 1 < n:
                out.append(text[i + 1])
                i += 2
                continue
            if ch == in_quote:
                in_quote = None
            i += 1
        elif ch in ('"', "'"):
            in_quote = ch
            out.append(ch)
            i += 1
        elif ch == "/" and i + 1 < n and text[i + 1] == "*":
            out.append("  ")
            i += 2
            while i < n and not (text[i] == "*" and i + 1 < n and text[i + 1] == "/"):
                out.append("\n" if text[i] == "\n" else " ")
                i += 1
            if i < n:
                out.append("  ")
                i += 2
        else:
            out.append(ch)
            i += 1
    return "".join(out)


def strip_js_comments(text: str) -> str:
    """Strip JS /* ... */ and // ... comments outside strings while preserving line numbers."""
    out: list[str] = []
    i = 0
    n = len(text)
    in_quote: str | None = None
    while i < n:
        ch = text[i]
        if in_quote:
            out.append(ch)
            if ch == "\\" and i + 1 < n:
                out.append(text[i + 1])
                i += 2
                continue
            if ch == in_quote:
                in_quote = None
            i += 1
        elif ch in ('"', "'", "`"):
            in_quote = ch
            out.append(ch)
            i += 1
        elif ch == "/" and i + 1 < n and text[i + 1] == "*":
            out.append("  ")
            i += 2
            while i < n and not (text[i] == "*" and i + 1 < n and text[i + 1] == "/"):
                out.append("\n" if text[i] == "\n" else " ")
                i += 1
            if i < n:
                out.append("  ")
                i += 2
        elif ch == "/" and i + 1 < n and text[i + 1] == "/":
            out.append("  ")
            i += 2
            while i < n and text[i] != "\n":
                out.append(" ")
                i += 1
        else:
            out.append(ch)
            i += 1
    return "".join(out)


def _split_top_level_commas(value: str) -> list[str]:
    parts: list[str] = []
    buf: list[str] = []
    depth = 0
    in_q: str | None = None
    for ch in value:
        if in_q:
            buf.append(ch)
            if ch == in_q:
                in_q = None
            continue
        if ch in ('"', "'"):
            in_q = ch
            buf.append(ch)
        elif ch == "(":
            depth += 1
            buf.append(ch)
        elif ch == ")":
            depth = max(0, depth - 1)
            buf.append(ch)
        elif ch == "," and depth == 0:
            parts.append("".join(buf).strip())
            buf = []
        else:
            buf.append(ch)
    tail = "".join(buf).strip()
    if tail:
        parts.append(tail)
    return parts


def _strip_parens_content(clause: str) -> str:
    cleaned = clause
    while True:
        nxt = re.sub(r"[a-zA-Z_-]*\([^()]*\)", " ", cleaned)
        if nxt == cleaned:
            break
        cleaned = nxt
    return cleaned


def _extract_transition_props(value: str) -> list[str]:
    props: list[str] = []
    for clause in _split_top_level_commas(value):
        bare = _strip_parens_content(clause)
        for tok in re.findall(r"[a-zA-Z_-][a-zA-Z0-9_-]*|\d+(?:\.\d+)?(?:ms|s)?", bare):
            low = tok.lower()
            if re.match(r"^\d", low):
                continue
            if low.startswith("--") or low.startswith("!"):
                continue
            if low in TRANSITION_KEYWORDS:
                continue
            props.append(low)
            break  # property token in a transition clause appears once
    return props


@dataclass
class CssBlock:
    kind: str  # 'media' | 'keyframes' | 'atrule' | 'rule'
    header: str
    start_line: int
    has_decls: bool = False


def analyze_css_file(
    path: Path,
    rel_path: str,
    is_active: bool,
) -> tuple[list[dict[str, Any]], list[dict[str, Any]], bool]:
    """Parse stripped CSS with brace tracking to evaluate S1-S6 accurately."""
    raw = path.read_text(encoding="utf-8", errors="replace")
    stripped = strip_css_comments(raw)

    violations: list[dict[str, Any]] = []
    advisories: list[dict[str, Any]] = []
    has_reduced_motion_block = False

    stack: list[CssBlock] = []
    buf: list[str] = []
    buf_start_line = 1
    line = 1
    in_quote: str | None = None
    i = 0
    n = len(stripped)

    def flush_declaration(decl_text: str, decl_line: int) -> None:
        nonlocal has_reduced_motion_block
        clean = decl_text.strip()
        if not clean or ":" not in clean:
            return
        prop_raw, val_raw = clean.split(":", 1)
        prop = prop_raw.strip().lower()
        val = val_raw.strip()
        if not prop or prop.startswith("--"):
            return

        if stack:
            stack[-1].has_decls = True
            for b in stack:
                if b.kind == "media" and re.search(r"prefers-reduced-motion\s*:\s*reduce", b.header, re.I):
                    has_reduced_motion_block = True

        # S1: Zero transition: all
        if prop in ("transition", "transition-property"):
            for clause in _split_top_level_commas(val):
                bare = _strip_parens_content(clause)
                if re.search(r"\ball\b", bare, re.I):
                    violations.append({
                        "rule": "S1",
                        "file": rel_path,
                        "active": is_active,
                        "line": decl_line,
                        "message": f"Disallowed `{prop}: all` declaration (`{clean[:90]}`)",
                    })

        # S2: Disallowed layout/paint transition properties
        if prop in ("transition", "transition-property"):
            tprops = _extract_transition_props(val)
            for tp in tprops:
                if tp in DISALLOWED_TRANSITION_PROPS:
                    violations.append({
                        "rule": "S2",
                        "file": rel_path,
                        "active": is_active,
                        "line": decl_line,
                        "message": f"Disallowed layout/paint transition property `{tp}` (`{clean[:90]}`)",
                    })
                elif tp == "box-shadow":
                    advisories.append({
                        "rule": "S2-advisory",
                        "file": rel_path,
                        "active": is_active,
                        "line": decl_line,
                        "message": f"Box-shadow transition detected (`{clean[:80]}`)",
                    })

        # S3: Compositor-only @keyframes
        if any(b.kind == "keyframes" for b in stack):
            if prop not in COMPOSITOR_ONLY_PROPS:
                violations.append({
                    "rule": "S3",
                    "file": rel_path,
                    "active": is_active,
                    "line": decl_line,
                    "message": f"Non-compositor property `{prop}` inside @keyframes",
                })

        # S4: No scale(0), scale3d(0,0,...), ease-in, or var(--ease-in) (excluding ease-in-out / --ease-in-out)
        if re.search(
            r"\bscale\(\s*0(?:\.0+)?\s*(?:,\s*0(?:\.0+)?\s*)?\)"
            r"|\bscale3d\(\s*0(?:\.0+)?\s*,\s*0(?:\.0+)?\s*,\s*[^)]+\)",
            val,
            re.I,
        ):
            violations.append({
                "rule": "S4",
                "file": rel_path,
                "active": is_active,
                "line": decl_line,
                "message": f"Disallowed `scale(0)`/`scale3d(0,0,...)` transform (`{clean[:90]}`)",
            })
        if prop in ("transition", "transition-timing-function", "animation", "animation-timing-function"):
            if re.search(r"(?:(?<![\w-])|--)ease-in(?![\w-])", val, re.I):
                violations.append({
                    "rule": "S4",
                    "file": rel_path,
                    "active": is_active,
                    "line": decl_line,
                    "message": f"Disallowed `ease-in` / `--ease-in` easing curve (`{clean[:90]}`)",
                })

        # S5: :hover rules containing transform or motion transition must be inside @media (hover: hover)
        current_rule = stack[-1] if stack and stack[-1].kind == "rule" else None
        if current_rule and re.search(r":hover\b", current_rule.header):
            clean_val = val.replace("!important", "").strip().lower()
            is_reset_none = clean_val == "none"
            is_motion_hover = (not is_reset_none) and (
                prop == "transform"
                or (
                    prop in ("transition", "transition-property")
                    and any(tp in MOTION_TRANSITION_PROPS for tp in _extract_transition_props(val))
                )
            )
            if is_motion_hover:
                in_hover_media = any(
                    b.kind == "media" and re.search(r"hover\s*:\s*hover", b.header, re.I)
                    for b in stack
                )
                if not in_hover_media:
                    violations.append({
                        "rule": "S5",
                        "file": rel_path,
                        "active": is_active,
                        "line": decl_line,
                        "message": f"`:hover` rule with `{prop}` is not gated inside `@media (hover: hover)` ({current_rule.header[:60]})",
                    })

    while i < n:
        ch = stripped[i]
        if ch == "\n":
            line += 1

        if in_quote:
            buf.append(ch)
            if ch == "\\" and i + 1 < n:
                nxt = stripped[i + 1]
                if nxt == "\n":
                    line += 1
                buf.append(nxt)
                i += 2
                continue
            if ch == in_quote:
                in_quote = None
            i += 1
            continue

        if ch in ('"', "'"):
            if not any(c.strip() for c in buf):
                buf_start_line = line
            in_quote = ch
            buf.append(ch)
            i += 1
            continue

        if ch == "{":
            header = re.sub(r"\s+", " ", "".join(buf)).strip()
            buf = []
            low = header.lower()
            if low.startswith("@media"):
                kind = "media"
            elif re.match(r"^@(?:-\w+-)?keyframes\b", low):
                kind = "keyframes"
            elif low.startswith("@"):
                kind = "atrule"
            else:
                kind = "rule"
            stack.append(CssBlock(kind=kind, header=header, start_line=buf_start_line))
            buf_start_line = line
        elif ch == ";":
            decl_text = "".join(buf)
            buf = []
            flush_declaration(decl_text, buf_start_line)
            buf_start_line = line
        elif ch == "}":
            tail_decl = "".join(buf)
            buf = []
            flush_declaration(tail_decl, buf_start_line)
            if stack:
                stack.pop()
            buf_start_line = line
        else:
            if not buf or all(c.isspace() for c in buf):
                if not ch.isspace():
                    buf_start_line = line
            buf.append(ch)
        i += 1

    return violations, advisories, has_reduced_motion_block


def detect_active_assets(project_root: Path) -> tuple[set[str], set[str]]:
    """Inspect app/Views/layouts/*.php to classify active vs orphaned CSS/JS assets."""
    active_css: set[str] = set()
    active_js: set[str] = set()
    layouts_dir = project_root / "app" / "Views" / "layouts"
    if layouts_dir.exists():
        for php_file in layouts_dir.glob("*.php"):
            txt = php_file.read_text(encoding="utf-8", errors="replace")
            # Strip HTML comments and PHP block/line comments before scanning asset links
            txt = re.sub(r"<!--[\s\S]*?-->", " ", txt)
            txt = re.sub(
                r"<\?(?:php|=)([\s\S]*?)\?>",
                lambda m: strip_js_comments(m.group(0)),
                txt,
            )
            for m in re.finditer(r"css/([A-Za-z0-9_.-]+\.css)", txt):
                active_css.add(m.group(1))
            for m in re.finditer(r"js/([A-Za-z0-9_.-]+\.js)", txt):
                active_js.add(m.group(1))
    if not active_css:
        active_css.add("main.css")
    if not active_js:
        active_js.add("main.js")
    return active_css, active_js


def collect_view_hygiene(project_root: Path) -> dict[str, int]:
    """Advisory counts of inline styles, inline confirm/onclick, legacy --color- tokens, and emojis in views."""
    views_dir = project_root / "app" / "Views"
    counts = {
        "inline_style_attrs": 0,
        "inline_confirm_or_onclick": 0,
        "legacy_var_color_refs": 0,
        "ui_emoji_markers": 0,
    }
    emoji_re = re.compile(r"[\U0001F300-\U0001FAFF\u2600-\u27BF]")
    if views_dir.exists():
        for p in views_dir.rglob("*.php"):
            txt = p.read_text(encoding="utf-8", errors="replace")
            counts["inline_style_attrs"] += len(re.findall(r'\bstyle\s*=\s*["\']', txt, re.I))
            counts["inline_confirm_or_onclick"] += len(re.findall(r'\bon(?:click|submit)\s*=\s*["\']', txt, re.I))
            counts["legacy_var_color_refs"] += len(re.findall(r"var\(--color-", txt))
            counts["ui_emoji_markers"] += len(emoji_re.findall(txt))
    return counts


def run_static_checks(project_root: Path) -> dict[str, Any]:
    css_files = sorted((project_root / "public" / "assets" / "css").glob("*.css"))
    js_files = sorted((project_root / "public" / "assets" / "js").glob("*.js"))
    active_css_names, active_js_names = detect_active_assets(project_root)

    violations: list[dict[str, Any]] = []
    advisories: list[dict[str, Any]] = []
    scanned_css: list[dict[str, Any]] = []
    scanned_js: list[dict[str, Any]] = []

    if not css_files:
        violations.append({"rule": "S0", "file": "public/assets/css", "active": True, "line": 0, "message": "No CSS files found"})
    if not js_files:
        violations.append({"rule": "S0", "file": "public/assets/js", "active": True, "line": 0, "message": "No JS files found"})

    any_active_reduced_motion_css = False
    for css_path in css_files:
        rel = str(css_path.relative_to(project_root)).replace("\\", "/")
        is_active = css_path.name in active_css_names
        v, a, has_rm = analyze_css_file(css_path, rel, is_active)
        violations.extend(v)
        advisories.extend(a)
        if is_active and has_rm:
            any_active_reduced_motion_css = True
        scanned_css.append({"file": rel, "active": is_active, "has_reduced_motion": has_rm, "violations": len(v)})

    if not any_active_reduced_motion_css:
        violations.append({
            "rule": "S6",
            "file": "public/assets/css",
            "active": True,
            "line": 0,
            "message": "Active CSS missing non-empty `@media (prefers-reduced-motion: reduce)` block",
        })

    any_active_reduced_motion_js = False
    for js_path in js_files:
        rel = str(js_path.relative_to(project_root)).replace("\\", "/")
        is_active = js_path.name in active_js_names
        raw_js = js_path.read_text(encoding="utf-8", errors="replace")
        stripped_js = strip_js_comments(raw_js)
        has_rm_js = "prefers-reduced-motion" in stripped_js
        if is_active and has_rm_js:
            any_active_reduced_motion_js = True
        scanned_js.append({"file": rel, "active": is_active, "has_reduced_motion": has_rm_js})

    if not any_active_reduced_motion_js:
        violations.append({
            "rule": "S7",
            "file": "public/assets/js",
            "active": True,
            "line": 0,
            "message": "Active JS missing `prefers-reduced-motion` awareness",
        })

    hygiene = collect_view_hygiene(project_root)
    return {
        "passed": len(violations) == 0,
        "violations_count": len(violations),
        "violations": violations,
        "advisories_count": len(advisories),
        "advisories": advisories,
        "scanned_css": scanned_css,
        "scanned_js": scanned_js,
        "advisory_view_hygiene": hygiene,
    }


# ---------------------------------------------------------------------------
# Runtime Playwright Verification
# ---------------------------------------------------------------------------

def check_server_reachable(base_url: str) -> tuple[bool, str]:
    try:
        req = urllib.request.Request(f"{base_url.rstrip('/')}/", method="GET")
        with urllib.request.urlopen(req, timeout=8) as resp:
            return resp.status < 500, f"HTTP {resp.status}"
    except urllib.error.HTTPError as err:
        return err.code < 500, f"HTTP {err.code}"
    except Exception as exc:
        return False, str(exc)


def launch_browser(p: Any, channel_pref: str) -> tuple[Any, str]:
    order = ["chrome", "msedge", "chromium"] if channel_pref == "auto" else [channel_pref]
    last_err: Exception | None = None
    for ch in order:
        try:
            if ch == "chromium":
                b = p.chromium.launch(headless=True)
            else:
                b = p.chromium.launch(channel=ch, headless=True)
            return b, ch
        except Exception as exc:
            last_err = exc
    raise RuntimeError(f"Could not launch Playwright browser (tried {order}): {last_err}")


def login_page(page: Any, base_url: str, email: str, password: str) -> None:
    page.goto(f"{base_url}/login.php", wait_until="networkidle")
    email_loc = page.locator("#login-email, input[name='email']").first
    pass_loc = page.locator("#login-password, input[name='password']").first
    email_loc.fill(email)
    pass_loc.fill(password)
    page.locator("button[type='submit']").first.click()
    page.wait_for_load_state("networkidle")
    current_path = urllib.parse.urlparse(page.url).path
    if current_path.endswith("/login.php"):
        raise AssertionError(f"Login failed for {email}: remained on {page.url}")


def discover_dynamic_ids(
    guest_page: Any,
    student_page: Any,
    admin_page: Any,
    base_url: str,
) -> dict[str, int]:
    ids = {
        "public_item_id": 1,
        "student_editable_id": 2,
        "student_claimable_id": 1,
        "admin_report_id": 1,
        "admin_claim_id": 3,
    }

    # 1. Public item ID from /browse.php
    guest_page.goto(f"{base_url}/browse.php", wait_until="networkidle")
    hrefs = guest_page.eval_on_selector_all(
        "a[href*='item.php?id=']",
        "els => els.map(e => e.getAttribute('href') || '')",
    )
    for h in hrefs:
        m = re.search(r"item\.php\?id=(\d+)", h)
        if m:
            ids["public_item_id"] = int(m.group(1))
            break

    # 2. Student claimable report_id from /browse.php?type=found -> item page with claim link
    student_page.goto(f"{base_url}/browse.php?type=found", wait_until="networkidle")
    found_hrefs = student_page.eval_on_selector_all(
        "a[href*='item.php?id=']",
        "els => els.map(e => e.getAttribute('href') || '')",
    )
    seen_ids: list[int] = []
    for h in found_hrefs:
        m = re.search(r"item\.php\?id=(\d+)", h)
        if m:
            val = int(m.group(1))
            if val not in seen_ids:
                seen_ids.append(val)
    for cand_id in seen_ids[:6]:
        student_page.goto(f"{base_url}/item.php?id={cand_id}", wait_until="networkidle")
        claim_links = student_page.locator("a[href*='claim-create.php?report_id=']").count()
        if claim_links > 0:
            ids["student_claimable_id"] = cand_id
            break

    # 3. Student editable report_id from /dashboard.php
    student_page.goto(f"{base_url}/dashboard.php", wait_until="networkidle")
    edit_hrefs = student_page.eval_on_selector_all(
        "a[href*='report-edit.php?id=']",
        "els => els.map(e => e.getAttribute('href') || '')",
    )
    for h in edit_hrefs:
        m = re.search(r"report-edit\.php\?id=(\d+)", h)
        if m:
            ids["student_editable_id"] = int(m.group(1))
            break

    # 4. Admin report_id from /admin/reports.php
    admin_page.goto(f"{base_url}/admin/reports.php", wait_until="networkidle")
    adm_rep_hrefs = admin_page.eval_on_selector_all(
        "a[href*='report-detail.php?id=']",
        "els => els.map(e => e.getAttribute('href') || '')",
    )
    for h in adm_rep_hrefs:
        m = re.search(r"report-detail\.php\?id=(\d+)", h)
        if m:
            ids["admin_report_id"] = int(m.group(1))
            break

    # 5. Admin pending claim_id from /admin/claims.php?status=pending (fallback /admin/claims.php)
    for c_url in (f"{base_url}/admin/claims.php?status=pending", f"{base_url}/admin/claims.php"):
        admin_page.goto(c_url, wait_until="networkidle")
        adm_cl_hrefs = admin_page.eval_on_selector_all(
            "a[href*='claim-review.php?id=']",
            "els => els.map(e => e.getAttribute('href') || '')",
        )
        found_cid = None
        for h in adm_cl_hrefs:
            m = re.search(r"claim-review\.php\?id=(\d+)", h)
            if m:
                found_cid = int(m.group(1))
                break
        if found_cid is not None:
            ids["admin_claim_id"] = found_cid
            break

    return ids


def verify_single_route(
    page: Any,
    base_url: str,
    route_key: str,
    path: str,
    expected_status: int,
    viewport_label: str,
    screenshot_names: list[str],
    out_dir: Path,
    capture_full_page: bool = False,
) -> dict[str, Any]:
    origin = f"{urllib.parse.urlparse(base_url).scheme}://{urllib.parse.urlparse(base_url).netloc}"
    console_errors: list[str] = []
    page_errors: list[str] = []
    same_origin_failures: list[str] = []
    external_failures: list[str] = []

    def on_console(msg: Any) -> None:
        if msg.type == "error":
            console_errors.append(msg.text)

    def on_pageerror(err: Any) -> None:
        page_errors.append(str(err))

    def on_response(resp: Any) -> None:
        url = resp.url
        status = resp.status
        if url.startswith(origin):
            is_expected_404 = expected_status == 404 and urllib.parse.urlparse(url).path == urllib.parse.urlparse(f"{base_url}{path}").path
            if status >= 400 and not is_expected_404:
                same_origin_failures.append(f"{status} {url}")
        elif status >= 400:
            external_failures.append(f"{status} {url}")

    def on_requestfailed(req: Any) -> None:
        url = req.url
        reason = req.failure or "failed"
        if url.startswith(origin):
            same_origin_failures.append(f"FAILED {url} ({reason})")
        else:
            external_failures.append(f"FAILED {url} ({reason})")

    page.on("console", on_console)
    page.on("pageerror", on_pageerror)
    page.on("response", on_response)
    page.on("requestfailed", on_requestfailed)

    target_url = f"{base_url}{path}"
    status = 0
    try:
        resp = page.goto(target_url, wait_until="networkidle")
        status = resp.status if resp else 0
        page.evaluate("() => document.fonts ? document.fonts.ready : Promise.resolve()")
        time.sleep(0.45 if route_key == "landing" else 0.15)

        # Trigger loading of any visible below-the-fold lazy images, then restore top scroll position
        page.evaluate(
            """async () => {
                const isAncestorVisible = (el) => {
                    let cur = el;
                    while (cur && cur !== document.documentElement) {
                        if (cur.hasAttribute && cur.hasAttribute('hidden')) return false;
                        const st = window.getComputedStyle(cur);
                        if (st.display === 'none' || st.visibility === 'hidden') return false;
                        cur = cur.parentElement;
                    }
                    return true;
                };
                const lazyImgs = Array.from(document.querySelectorAll('img[loading="lazy"]')).filter(isAncestorVisible);
                for (const img of lazyImgs) {
                    img.scrollIntoView({ behavior: 'instant', block: 'center' });
                    if (!img.complete) {
                        await new Promise((resolve) => {
                            const timer = setTimeout(resolve, 3000);
                            img.addEventListener('load', () => { clearTimeout(timer); resolve(); }, { once: true });
                            img.addEventListener('error', () => { clearTimeout(timer); resolve(); }, { once: true });
                        });
                    }
                }
                if (lazyImgs.length > 0) {
                    window.scrollTo(0, 0);
                }
            }"""
        )

        final_path = urllib.parse.urlparse(page.url).path
        expected_path = urllib.parse.urlparse(target_url).path
        url_match = (final_path == expected_path) or (expected_path == "/" and final_path in ("/", "/index.php"))

        html_text = page.content()
        php_err = PHP_ERROR_RE.search(html_text)

        dom_audit = page.evaluate(
            """() => {
                const isVisible = (el) => {
                    let cur = el;
                    while (cur && cur !== document.documentElement) {
                        if (cur.hasAttribute && cur.hasAttribute('hidden')) return false;
                        const st = window.getComputedStyle(cur);
                        if (st.display === 'none' || st.visibility === 'hidden') return false;
                        cur = cur.parentElement;
                    }
                    if (el.getClientRects().length === 0) return false;
                    return true;
                };
                const brokenImages = [];
                const missingAltImages = [];
                for (const img of document.querySelectorAll('img')) {
                    if (!isVisible(img)) continue;
                    if (!img.complete || img.naturalWidth === 0) {
                        brokenImages.push(img.getAttribute('src') || '(no src)');
                    }
                    if (!img.hasAttribute('alt') || img.getAttribute('alt').trim() === '') {
                        missingAltImages.push(img.getAttribute('src') || '(no src)');
                    }
                }
                const zeroSvgs = [];
                for (const svg of document.querySelectorAll('svg')) {
                    if (!isVisible(svg)) continue;
                    const r = svg.getBoundingClientRect();
                    if (r.width === 0 || r.height === 0) {
                        zeroSvgs.push(svg.outerHTML.slice(0, 80));
                    }
                }
                const scrollWidth = document.documentElement.scrollWidth;
                const innerWidth = window.innerWidth;
                return {
                    brokenImages,
                    missingAltImages,
                    zeroSvgs,
                    scrollWidth,
                    innerWidth,
                    overflowPx: Math.max(0, scrollWidth - innerWidth),
                };
            }"""
        )

        for fname in screenshot_names:
            page.screenshot(path=str(out_dir / fname), full_page=False)
        if capture_full_page:
            # Scroll progressively down the page to exercise real scroll-triggered reveals before full_page capture
            page.evaluate(
                """async () => {
                    const maxY = document.documentElement.scrollHeight;
                    const step = Math.max(360, Math.floor(window.innerHeight * 0.65));
                    for (let y = 0; y <= maxY; y += step) {
                        window.scrollTo(0, y);
                        await new Promise(r => setTimeout(r, 90));
                    }
                    window.scrollTo(0, maxY);
                    await new Promise(r => setTimeout(r, 980));
                    window.scrollTo(0, 0);
                    await new Promise(r => setTimeout(r, 250));
                }"""
            )
            page.screenshot(path=str(out_dir / "landing_full_desktop.png"), full_page=True)

        effective_console_errors = [
            msg for msg in console_errors
            if not (
                expected_status == 404
                and not same_origin_failures
                and "the server responded with a status of 404" in msg
            )
        ]

        reasons: list[str] = []
        if status != expected_status:
            reasons.append(f"HTTP {status} != expected {expected_status}")
        if not url_match:
            reasons.append(f"Unexpected redirect to {page.url}")
        if same_origin_failures:
            reasons.append(f"Same-origin request failures: {same_origin_failures}")
        if effective_console_errors:
            reasons.append(f"console.error: {effective_console_errors}")
        if page_errors:
            reasons.append(f"pageerror: {page_errors}")
        if php_err:
            reasons.append(f"PHP runtime error text: {php_err.group(0)}")
        if dom_audit["brokenImages"]:
            reasons.append(f"Broken images: {dom_audit['brokenImages']}")
        if dom_audit["zeroSvgs"]:
            reasons.append(f"Zero-sized SVGs: {len(dom_audit['zeroSvgs'])}")
        if dom_audit["overflowPx"] > 0:
            reasons.append(f"Horizontal overflow {dom_audit['overflowPx']}px ({dom_audit['scrollWidth']} > {dom_audit['innerWidth']})")

        return {
            "route_key": route_key,
            "path": path,
            "viewport": viewport_label,
            "passed": len(reasons) == 0,
            "status": status,
            "expected_status": expected_status,
            "final_url": page.url,
            "console_errors": console_errors,
            "page_errors": page_errors,
            "same_origin_failures": same_origin_failures,
            "external_failures": external_failures,
            "broken_images": dom_audit["brokenImages"],
            "missing_alt_images": dom_audit["missingAltImages"],
            "zero_svgs": len(dom_audit["zeroSvgs"]),
            "overflow_px": dom_audit["overflowPx"],
            "screenshots": screenshot_names,
            "reasons": reasons,
        }
    finally:
        page.remove_listener("console", on_console)
        page.remove_listener("pageerror", on_pageerror)
        page.remove_listener("response", on_response)
        page.remove_listener("requestfailed", on_requestfailed)


def run_interactive_checks(
    browser: Any,
    base_url: str,
    ids: dict[str, int],
) -> list[dict[str, Any]]:
    checks: list[dict[str, Any]] = []

    # 1. Home Discovery Filter Tabs (1440x900)
    try:
        ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        p = ctx.new_page()
        p.goto(f"{base_url}/", wait_until="networkidle")
        tabs = p.locator("[data-filter-tab], .filter-tab[data-filter]")
        if tabs.count() == 0:
            raise AssertionError("No discovery filter tabs found on /")
        count_visible = lambda: p.evaluate(
            """() => Array.from(document.querySelectorAll('[data-filter-item], .discovery-card-item')).filter(el => window.getComputedStyle(el).display !== 'none').length"""
        )
        all_before = count_visible()
        p.locator("[data-filter-tab='lost'], .filter-tab[data-filter='lost']").first.click()
        time.sleep(0.2)
        lost_count = count_visible()
        p.locator("[data-filter-tab='found'], .filter-tab[data-filter='found']").first.click()
        time.sleep(0.2)
        found_count = count_visible()
        p.locator("[data-filter-tab='all'], .filter-tab[data-filter='all']").first.click()
        time.sleep(0.2)
        all_after = count_visible()
        assert lost_count > 0 and found_count > 0 and all_after >= lost_count and all_after == all_before, (
            f"Filter tab counts unexpected: all={all_before}, lost={lost_count}, found={found_count}, all_after={all_after}"
        )
        checks.append({"name": "home_discovery_filter_tabs", "passed": True, "detail": f"all={all_before}, lost={lost_count}, found={found_count}"})
        ctx.close()
    except Exception as exc:
        checks.append({"name": "home_discovery_filter_tabs", "passed": False, "detail": str(exc)})

    # 2. Public Mobile Drawer open/close (390x844)
    try:
        ctx = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)
        p = ctx.new_page()
        p.goto(f"{base_url}/", wait_until="networkidle")
        open_btn = p.locator("[data-drawer-open]").first
        if open_btn.count() == 0:
            raise AssertionError("Missing [data-drawer-open] button on mobile /")
        open_btn.click()
        time.sleep(0.25)
        is_open = p.evaluate(
            """() => {
                const d = document.querySelector('[data-drawer], .tt-mobile-drawer, .mobile-drawer, .drawer.is-open');
                if (!d) return false;
                const st = window.getComputedStyle(d);
                return st.display !== 'none' && st.visibility !== 'hidden' && d.getBoundingClientRect().width > 0;
            }"""
        )
        assert is_open, "Public mobile drawer did not become visible after clicking [data-drawer-open]"
        close_btn = p.locator("[data-drawer='public-nav-drawer'] button[data-drawer-close], #public-nav-drawer button[data-drawer-close], .tt-drawer button[data-drawer-close]").first
        if close_btn.count() > 0 and close_btn.is_visible():
            close_btn.click()
        else:
            p.keyboard.press("Escape")
        time.sleep(0.4)
        is_closed = p.evaluate(
            """() => {
                const d = document.querySelector("[data-drawer='public-nav-drawer'], #public-nav-drawer, .tt-drawer");
                if (!d) return false;
                const st = window.getComputedStyle(d);
                const hiddenOrOffscreen = d.hidden || d.getAttribute('aria-hidden') === 'true' || st.display === 'none' || st.visibility === 'hidden' || d.getBoundingClientRect().left >= window.innerWidth;
                return !d.classList.contains('is-open') && hiddenOrOffscreen;
            }"""
        )
        assert is_closed, "Public mobile drawer did not close cleanly after clicking close button"
        checks.append({"name": "public_mobile_drawer", "passed": True, "detail": "Opened & closed cleanly on 390x844"})
        ctx.close()
    except Exception as exc:
        checks.append({"name": "public_mobile_drawer", "passed": False, "detail": str(exc)})

    # 3. Admin Mobile Drawer open/close (390x844)
    try:
        ctx = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)
        p = ctx.new_page()
        login_page(p, base_url, "admin@titiktemu.test", "admin123")
        p.goto(f"{base_url}/admin/index.php", wait_until="networkidle")
        open_btn = p.locator("[data-drawer-open]").first
        if open_btn.count() == 0:
            raise AssertionError("Missing [data-drawer-open] button on mobile /admin/index.php")
        open_btn.click()
        time.sleep(0.25)
        sidebar_visible = p.evaluate(
            """() => {
                const s = document.querySelector('.admin-sidebar, [data-drawer]');
                if (!s) return false;
                const r = s.getBoundingClientRect();
                return window.getComputedStyle(s).display !== 'none' && r.width > 0 && r.right > 0;
            }"""
        )
        assert sidebar_visible, "Admin mobile drawer/sidebar not visible after clicking [data-drawer-open]"
        close_btn = p.locator("[data-drawer='admin-sidebar-drawer'] button[data-drawer-close], .admin-sidebar button[data-drawer-close], #sidebar button[data-drawer-close]").first
        if close_btn.count() > 0 and close_btn.is_visible():
            close_btn.click()
        else:
            p.keyboard.press("Escape")
        time.sleep(0.4)
        sidebar_closed = p.evaluate(
            """() => {
                const s = document.querySelector("[data-drawer='admin-sidebar-drawer'], .admin-sidebar");
                if (!s) return false;
                const st = window.getComputedStyle(s);
                const r = s.getBoundingClientRect();
                const hiddenOrOffscreen = s.hidden || s.getAttribute('aria-hidden') === 'true' || st.display === 'none' || st.visibility === 'hidden' || r.right <= 0;
                return !s.classList.contains('is-open') && hiddenOrOffscreen;
            }"""
        )
        assert sidebar_closed, "Admin mobile drawer did not close cleanly after clicking close button"
        checks.append({"name": "admin_mobile_drawer", "passed": True, "detail": "Opened & closed cleanly on 390x844"})
        ctx.close()
    except Exception as exc:
        checks.append({"name": "admin_mobile_drawer", "passed": False, "detail": str(exc)})

    # 4. Item Gallery Thumbnail Switcher (1440x900)
    try:
        ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        p = ctx.new_page()
        p.goto(f"{base_url}/item.php?id={ids['public_item_id']}", wait_until="networkidle")
        thumbs = p.locator("[data-gallery-thumb], .gallery-thumb")
        if thumbs.count() >= 2:
            main_img = p.locator("[data-gallery-main], #main-item-img").first
            before_src = main_img.get_attribute("src")
            thumbs.nth(1).click()
            time.sleep(0.15)
            after_src = main_img.get_attribute("src")
            assert after_src and after_src != before_src, "Gallery thumbnail click did not update main image src"
            detail = f"Updated src {before_src} -> {after_src}"
        else:
            detail = f"Single-image item (id={ids['public_item_id']}); switcher skipped cleanly"
        checks.append({"name": "item_gallery_switcher", "passed": True, "detail": detail})
        ctx.close()
    except Exception as exc:
        checks.append({"name": "item_gallery_switcher", "passed": False, "detail": str(exc)})

    # 5. Navbar User Dropdown Toggle (1440x900)
    try:
        ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        p = ctx.new_page()
        login_page(p, base_url, "student@titiktemu.test", "student123")
        p.goto(f"{base_url}/dashboard.php", wait_until="networkidle")
        toggle = p.locator(".dropdown-toggle").first
        assert toggle.count() > 0, "Navbar .dropdown-toggle not found"
        toggle.click()
        time.sleep(0.2)
        menu_visible = p.locator(".dropdown-menu.show").first.is_visible()
        assert menu_visible, "Navbar .dropdown-menu.show did not become visible"
        checks.append({"name": "navbar_user_dropdown", "passed": True, "detail": "Dropdown opened cleanly"})
        ctx.close()
    except Exception as exc:
        checks.append({"name": "navbar_user_dropdown", "passed": False, "detail": str(exc)})

    # 6. prefers-reduced-motion: reduce Emulation
    try:
        ctx = browser.new_context(viewport={"width": 1440, "height": 900}, reduced_motion="reduce")
        p = ctx.new_page()
        rm_errors: list[str] = []
        p.on("pageerror", lambda e: rm_errors.append(str(e)))
        p.on("console", lambda m: rm_errors.append(m.text) if m.type == "error" else None)
        p.goto(f"{base_url}/", wait_until="networkidle")
        time.sleep(0.2)
        rm_state = p.evaluate(
            """() => {
                const matches = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const opacities = {};
                for (const sel of ['.hero-title', '.hero-lead', '.stats-ribbon']) {
                    const el = document.querySelector(sel);
                    if (el) opacities[sel] = window.getComputedStyle(el).opacity;
                }
                return { matches, opacities };
            }"""
        )
        assert rm_state["matches"] is True
        assert rm_state["opacities"], "No hero/stats elements (.hero-title, .hero-lead, .stats-ribbon) found for reduced-motion check"
        for sel, op in rm_state["opacities"].items():
            assert op == "1", f"Element {sel} stuck at opacity={op} under reduced motion"
        login_page(p, base_url, "student@titiktemu.test", "student123")
        p.goto(f"{base_url}/dashboard.php", wait_until="networkidle")
        assert not rm_errors, f"Errors under reduced-motion emulation: {rm_errors}"
        checks.append({"name": "prefers_reduced_motion_emulation", "passed": True, "detail": f"opacities={rm_state['opacities']}"})
        ctx.close()
    except Exception as exc:
        checks.append({"name": "prefers_reduced_motion_emulation", "passed": False, "detail": str(exc)})

    # 7. Peer-to-Peer Dual-Direction Handover & Map-Removal UI Check (1440x900)
    try:
        ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        p = ctx.new_page()
        p2p_errors: list[str] = []
        p.on("pageerror", lambda e: p2p_errors.append(str(e)))
        p.on("console", lambda m: p2p_errors.append(m.text) if m.type == "error" else None)

        p.goto(f"{base_url}/", wait_until="networkidle")
        assert p.locator("a[href*='map.php']").count() == 0, "Unexpected map.php link still present on landing page"

        login_page(p, base_url, "student@titiktemu.test", "student123")
        p.goto(f"{base_url}/browse.php?type=lost", wait_until="networkidle")
        lost_hrefs = p.eval_on_selector_all(
            "a[href*='item.php?id=']",
            "els => els.map(e => e.getAttribute('href') || '')",
        )
        found_offer_item_url = None
        for h in lost_hrefs[:8]:
            m = re.search(r"item\.php\?id=(\d+)", h)
            if not m:
                continue
            p.goto(f"{base_url}/item.php?id={m.group(1)}", wait_until="networkidle")
            if p.locator("a[href*='claim-create.php?report_id=']").count() > 0:
                cta_txt = p.locator("a[href*='claim-create.php?report_id=']").first.inner_text()
                if "Menemukan" in cta_txt:
                    found_offer_item_url = f"{base_url}/claim-create.php?report_id={m.group(1)}"
                    break

        assert found_offer_item_url is not None, "No LOST item showed 'Saya Menemukan Barang Ini' CTA for student"
        p.goto(found_offer_item_url, wait_until="networkidle")
        offer_h1 = p.locator("h1").first.inner_text()
        assert "Konfirmasi Penemuan" in offer_h1, f"Expected Found Offer heading, got: {offer_h1}"

        p.goto(f"{base_url}/claims.php", wait_until="networkidle")
        claims_text = p.locator("#main-content, main").first.inner_text()
        assert "Serah Terima Masuk" in claims_text and "Pengajuan Klaim" in claims_text, (
            "P2P dual-panel sections missing in /claims.php"
        )
        assert not p2p_errors, f"P2P UI flow console/page errors: {p2p_errors}"
        checks.append({
            "name": "p2p_handover_dual_direction_flow",
            "passed": True,
            "detail": f"no map links, lost found-offer CTA verified ({found_offer_item_url}), dual /claims.php panels verified",
        })
        ctx.close()
    except Exception as exc:
        checks.append({"name": "p2p_handover_dual_direction_flow", "passed": False, "detail": str(exc)})

    # 8. IMK UI Polish Audit: Topbar No-Overflow (1100px & 1440px), Returned Watermark & Bottom Sort,
    #    Spec Sheet, Floating Popover, Upload Thumbnail Preview, Dashboard Tabs, & Admin Pagination
    try:
        import base64
        ctx = browser.new_context(viewport={"width": 1100, "height": 900})
        p = ctx.new_page()
        imk_errors: list[str] = []
        p.on("pageerror", lambda e: imk_errors.append(str(e)))
        p.on("console", lambda m: imk_errors.append(m.text) if m.type == "error" else None)

        login_page(p, base_url, "student@titiktemu.test", "student123")
        p.goto(f"{base_url}/browse.php", wait_until="networkidle")
        nav_fit = p.evaluate(
            """() => {
                const btn = document.querySelector('.nav-user-btn');
                if (!btn) return null;
                const r = btn.getBoundingClientRect();
                return { right: r.right, left: r.left, iw: window.innerWidth, sw: document.documentElement.scrollWidth };
            }"""
        )
        assert nav_fit and nav_fit["right"] <= nav_fit["iw"] - 4 and nav_fit["sw"] <= nav_fit["iw"], (
            f"Topbar profile pill overflowed viewport at 1100px: {nav_fit}"
        )

        # Returned/resolved watermark on catalog & historical items ordered last
        browse_state = p.evaluate(
            """() => {
                const cards = Array.from(document.querySelectorAll('.item-card'));
                const states = cards.map(c => ({
                    hist: c.classList.contains('item-card--historical'),
                    hasWatermark: !!c.querySelector('.item-returned-watermark'),
                    hasChip: !!c.querySelector('.status-chip'),
                }));
                return states;
            }"""
        )
        hist_cards = [s for s in browse_state if s["hist"]]
        assert hist_cards, "Expected historical returned cards in /browse.php"
        assert all(s["hasWatermark"] and not s["hasChip"] for s in hist_cards), (
            f"Historical card must have watermark without status-chip tag: {hist_cards}"
        )
        seen_hist = False
        for s in browse_state:
            if s["hist"]:
                seen_hist = True
            elif seen_hist:
                raise AssertionError("Active item appeared AFTER historical returned item in /browse.php")

        # Floating info popover & upload PNG thumbnail preview on /report-create.php
        p.goto(f"{base_url}/report-create.php?type=lost", wait_until="networkidle")
        pop_btn = p.locator("[data-popover-toggle]").first
        pop_panel = p.locator("[data-popover-panel]").first
        assert pop_panel.is_hidden(), "Guide popover should be hidden initially"
        pop_btn.click()
        assert pop_panel.is_visible(), "Guide popover did not open when clicking ! button"

        # Inject valid 1x1 PNG file to test real thumbnail preview generation
        png_b64 = "iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=="
        tmp_png = DEFAULT_OUT_DIR / "_tmp_preview_test.png"
        tmp_png.write_bytes(base64.b64decode(png_b64))
        try:
            p.locator("#image-input").set_input_files(str(tmp_png))
            time.sleep(0.25)
            thumb_src = p.locator("#image-preview img.upload-preview-img").first.get_attribute("src") or ""
            assert thumb_src.startswith("data:image/"), f"Expected FileReader data:image thumbnail preview, got: {thumb_src[:40]}"
        finally:
            tmp_png.unlink(missing_ok=True)

        # Student dashboard tabs MUST visually hide opposite .ledger-item rows (display: none)
        p.goto(f"{base_url}/dashboard.php", wait_until="networkidle")
        assert p.locator("[data-tab-scope] [data-filter-tab]").count() >= 3, "Student dashboard filter tabs missing"
        p.locator("[data-tab-scope] [data-filter-tab='lost']").first.click()
        lost_tab_state = p.evaluate(
            """() => Array.from(document.querySelectorAll('[data-tab-scope] [data-filter-item]')).map(el => ({
                type: el.getAttribute('data-filter-type'),
                display: getComputedStyle(el).display,
            }))"""
        )
        assert lost_tab_state and any(x["type"] == "lost" and x["display"] != "none" for x in lost_tab_state), (
            f"Expected visible lost rows under Hilang tab: {lost_tab_state}"
        )
        assert all(x["display"] == "none" for x in lost_tab_state if x["type"] != "lost"), (
            f"Found items must be hidden when Hilang tab is active: {lost_tab_state}"
        )
        p.locator("[data-tab-scope] [data-filter-tab='found']").first.click()
        found_tab_state = p.evaluate(
            """() => Array.from(document.querySelectorAll('[data-tab-scope] [data-filter-item]')).map(el => ({
                type: el.getAttribute('data-filter-type'),
                display: getComputedStyle(el).display,
            }))"""
        )
        assert all(x["display"] == "none" for x in found_tab_state if x["type"] != "found"), (
            f"Lost items must be hidden when Temuan tab is active: {found_tab_state}"
        )
        p.locator("[data-tab-scope] [data-filter-tab='all']").first.click()
        if p.locator(".match-card-list").count() > 0:
            p.locator(".match-card-list").first.scroll_into_view_if_needed()
            time.sleep(0.2)
            p.screenshot(path=str(DEFAULT_OUT_DIR / "dashboard_matches_desktop.png"), full_page=False)

        # Item Detail: Equal-height Photo & Detail cards + Expandable Rekomendasi Pencocokan Desk Sheet w/ thumbs
        p.set_viewport_size({"width": 1280, "height": 900})
        p.goto(f"{base_url}/item.php?id=7", wait_until="networkidle")
        rect_align = p.evaluate(
            """() => {
                const g = document.querySelector('.item-detail-gallery > .surface-card')?.getBoundingClientRect();
                const m = document.querySelector('.item-detail-main > .surface-card')?.getBoundingClientRect();
                const sheet = document.querySelector('[data-match-sheet]');
                const body = document.querySelector('#rekomendasi-pencocokan-body');
                return g && m ? {
                    gTop: g.top, mTop: m.top,
                    gBottom: g.bottom, mBottom: m.bottom,
                    sheetExists: !!sheet,
                    initiallyOpen: sheet ? sheet.classList.contains('is-open') : null,
                    bodyDisplayBefore: body ? getComputedStyle(body).display : null,
                } : null;
            }"""
        )
        assert rect_align and abs(rect_align["gBottom"] - rect_align["mBottom"]) <= 2.5, (
            f"Gallery and Detail cards must have equal height on desktop: {rect_align}"
        )
        if rect_align["sheetExists"]:
            assert rect_align["bodyDisplayBefore"] == "none", (
                f"Match sheet should start compact before expand click on desktop: {rect_align}"
            )
            p.locator("[data-open-match-sheet]").first.click()
            time.sleep(0.3)
            after_expand = p.evaluate(
                """() => {
                    const sheet = document.querySelector('[data-match-sheet]');
                    const body = document.querySelector('#rekomendasi-pencocokan-body');
                    const thumbs = Array.from(document.querySelectorAll('#rekomendasi-pencocokan .match-card-thumb'));
                    return {
                        isOpen: sheet?.classList.contains('is-open'),
                        bodyDisplay: body ? getComputedStyle(body).display : null,
                        thumbCount: thumbs.length,
                        loadedThumbs: thumbs.filter(img => img.complete && img.naturalWidth > 0).length,
                    };
                }"""
            )
            assert after_expand["isOpen"] and after_expand["bodyDisplay"] != "none" and after_expand["thumbCount"] >= 1, (
                f"Match desk sheet did not open with thumbnails: {after_expand}"
            )
            p.locator("#rekomendasi-pencocokan").scroll_into_view_if_needed()
            time.sleep(0.2)
            p.screenshot(path=str(DEFAULT_OUT_DIR / "item_detail_desktop_expanded.png"), full_page=False)

        # Returned item detail page screenshot check (for softer detail watermark & Panel Serah Terima Pelapor inspection)
        p.goto(f"{base_url}/item.php?id=4", wait_until="networkidle")
        p.screenshot(path=str(DEFAULT_OUT_DIR / "item_returned_desktop.png"), full_page=False)
        if p.locator("#serah-terima").count() > 0:
            p.locator("#serah-terima").scroll_into_view_if_needed()
            time.sleep(0.2)
            p.screenshot(path=str(DEFAULT_OUT_DIR / "item_returned_handover_desktop.png"), full_page=False)

        # Verify handover_pending skeuomorph confirmation cards as reporter (siti accepts claim #3 temporarily in test session)
        siti_ctx = browser.new_context(viewport={"width": 1280, "height": 900})
        siti_p = siti_ctx.new_page()
        login_page(siti_p, base_url, "siti@titiktemu.test", "siti123")
        siti_p.goto(f"{base_url}/item.php?id=3#serah-terima", wait_until="networkidle")
        acc_btn = siti_p.locator("#serah-terima button[value='reporter_accept']").first
        if acc_btn.count() > 0:
            acc_btn.click()
            siti_p.wait_for_load_state("networkidle")
            conf_btn = siti_p.locator("#serah-terima button[value='confirm_handover']").first
            if conf_btn.count() > 0:
                conf_btn.click()
                siti_p.wait_for_load_state("networkidle")
            if siti_p.locator("#serah-terima").count() > 0:
                siti_p.locator("#serah-terima").scroll_into_view_if_needed()
                time.sleep(0.2)
                siti_p.screenshot(path=str(DEFAULT_OUT_DIR / "handover_pending_skeuomorph_desktop.png"), full_page=False)
        siti_ctx.close()

        # Verify claimant view inside .item-detail-main on /item.php?id=3 has zero overlapping confirmation pills
        cl_ctx = browser.new_context(viewport={"width": 1280, "height": 900})
        cl_p = cl_ctx.new_page()
        login_page(cl_p, base_url, "student@titiktemu.test", "student123")
        cl_p.goto(f"{base_url}/item.php?id=3", wait_until="networkidle")
        tile_check = cl_p.evaluate(
            """() => {
                const rows = Array.from(document.querySelectorAll('.item-detail-main .handover-status-row'));
                if (!rows.length) return null;
                return rows.map(r => {
                    const rr = r.getBoundingClientRect();
                    const pill = r.querySelector('.handover-confirm-pill')?.getBoundingClientRect();
                    const role = r.firstElementChild?.getBoundingClientRect();
                    return {
                        rowLeft: rr.left, rowRight: rr.right,
                        pillLeft: pill ? pill.left : null, pillRight: pill ? pill.right : null,
                        sideBySide: (pill && role) ? (pill.left >= role.right - 1 && Math.abs((pill.top + pill.height / 2) - (role.top + role.height / 2)) < 12) : false,
                        fits: pill ? (pill.right <= rr.right + 1 && pill.left >= rr.left - 1) : true,
                    };
                });
            }"""
        )
        assert tile_check and all(t["fits"] and t["sideBySide"] for t in tile_check), (
            f"Confirmation pill overflowed or not side-by-side inside .item-detail-main: {tile_check}"
        )
        cl_p.screenshot(path=str(DEFAULT_OUT_DIR / "item_claimant_handover_desktop.png"), full_page=False)
        cl_ctx.close()

        assert not imk_errors, f"IMK UI check console/page errors: {imk_errors}"
        checks.append({
            "name": "imk_ui_polish_and_interactions",
            "passed": True,
            "detail": f"1100px nav right={nav_fit['right']:.0f}px<=iw={nav_fit['iw']}, hist={len(hist_cards)} bottom+watermark=ok, tabs=ok, rect_diff={abs(rect_align['gBottom'] - rect_align['mBottom']):.1f}px, desk_sheet=ok",
        })
        ctx.close()

        # Verify Admin /admin/reports.php has no horizontal table clipping at 1440px
        adm_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        adm_p = adm_ctx.new_page()
        login_page(adm_p, base_url, "admin@titiktemu.test", "admin123")
        adm_p.goto(f"{base_url}/admin/reports.php", wait_until="networkidle")
        adm_fit = adm_p.evaluate(
            """() => {
                const wrap = document.querySelector('.table-responsive-wrap');
                const btn = document.querySelector('.table-modern tbody tr td:last-child a');
                if (!wrap || !btn) return null;
                const wr = wrap.getBoundingClientRect();
                const br = btn.getBoundingClientRect();
                return {
                    wrapSw: wrap.scrollWidth,
                    wrapCw: wrap.clientWidth,
                    btnRight: br.right,
                    wrapRight: wr.right,
                    pageSw: document.documentElement.scrollWidth,
                    iw: window.innerWidth,
                };
            }"""
        )
        assert adm_fit and adm_fit["btnRight"] <= adm_fit["wrapRight"] + 1 and adm_fit["pageSw"] <= adm_fit["iw"], (
            f"Admin reports table clipped action button or overflowed desktop: {adm_fit}"
        )
        adm_p.screenshot(path=str(DEFAULT_OUT_DIR / "admin_reports_desktop_check.png"), full_page=False)
        adm_ctx.close()
    except Exception as exc:
        checks.append({"name": "imk_ui_polish_and_interactions", "passed": False, "detail": str(exc)})

    return checks


def run_runtime_checks(base_url: str, out_dir: Path, browser_channel: str) -> dict[str, Any]:
    from playwright.sync_api import sync_playwright

    out_dir.mkdir(parents=True, exist_ok=True)
    with sync_playwright() as p:
        browser, used_channel = launch_browser(p, browser_channel)
        try:
            # Create contexts
            guest_d = browser.new_context(viewport={"width": 1440, "height": 900})
            guest_m = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)
            stu_d = browser.new_context(viewport={"width": 1440, "height": 900})
            stu_m = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)
            adm_d = browser.new_context(viewport={"width": 1440, "height": 900})
            adm_m = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True)

            gd_page = guest_d.new_page()
            gm_page = guest_m.new_page()
            sd_page = stu_d.new_page()
            sm_page = stu_m.new_page()
            ad_page = adm_d.new_page()
            am_page = adm_m.new_page()

            login_page(sd_page, base_url, "student@titiktemu.test", "student123")
            login_page(sm_page, base_url, "student@titiktemu.test", "student123")
            login_page(ad_page, base_url, "admin@titiktemu.test", "admin123")
            login_page(am_page, base_url, "admin@titiktemu.test", "admin123")

            ids = discover_dynamic_ids(gd_page, sd_page, ad_page, base_url)

            routes_spec = [
                # (key, path, role, expected_status, desktop_shots, mobile_shots, full_page)
                ("landing", "/", "guest", 200, ["landing_desktop.png", "public_overview_desktop.png"], ["landing_mobile.png", "public_overview_mobile.png"], True),
                ("browse", "/browse.php", "guest", 200, ["browse_desktop.png", "browse_items_desktop.png"], ["browse_mobile.png", "browse_items_mobile.png"], False),
                ("item_detail", f"/item.php?id={ids['public_item_id']}", "guest", 200, ["item_detail_desktop.png"], ["item_detail_mobile.png"], False),
                ("public_404", "/item.php?id=999999", "guest", 404, ["public_404_desktop.png"], ["public_404_mobile.png"], False),
                ("auth_login", "/login.php", "guest", 200, ["auth_login_desktop.png"], ["auth_login_mobile.png"], False),
                ("auth_register", "/register.php", "guest", 200, ["auth_register_desktop.png"], ["auth_register_mobile.png"], False),
                ("student_dashboard", "/dashboard.php", "student", 200, ["student_dashboard_desktop.png"], ["student_dashboard_mobile.png"], False),
                ("student_report_create_lost", "/report-create.php?type=lost", "student", 200, ["student_report_create_lost_desktop.png"], ["student_report_create_lost_mobile.png"], False),
                ("student_report_create_found", "/report-create.php?type=found", "student", 200, ["student_report_create_found_desktop.png"], ["student_report_create_found_mobile.png"], False),
                ("student_report_edit", f"/report-edit.php?id={ids['student_editable_id']}", "student", 200, ["student_report_edit_desktop.png"], ["student_report_edit_mobile.png"], False),
                ("student_claim_create", f"/claim-create.php?report_id={ids['student_claimable_id']}", "student", 200, ["student_claim_create_desktop.png"], ["student_claim_create_mobile.png"], False),
                ("student_claims", "/claims.php", "student", 200, ["student_claims_desktop.png"], ["student_claims_mobile.png"], False),
                ("student_profile", "/profile.php", "student", 200, ["student_profile_desktop.png"], ["student_profile_mobile.png"], False),
                ("admin_overview", "/admin/index.php", "admin", 200, ["admin_overview_desktop.png", "admin_dashboard_desktop.png"], ["admin_overview_mobile.png", "admin_dashboard_mobile.png"], False),
                ("admin_reports", "/admin/reports.php", "admin", 200, ["admin_reports_desktop.png"], ["admin_reports_mobile.png"], False),
                ("admin_report_detail", f"/admin/report-detail.php?id={ids['admin_report_id']}", "admin", 200, ["admin_report_detail_desktop.png"], ["admin_report_detail_mobile.png"], False),
                ("admin_claims", "/admin/claims.php", "admin", 200, ["admin_claims_desktop.png"], ["admin_claims_mobile.png"], False),
                ("admin_claim_review", f"/admin/claim-review.php?id={ids['admin_claim_id']}", "admin", 200, ["claim_review_desktop.png", "claim_verification_desktop.png"], ["claim_review_mobile.png", "claim_verification_mobile.png"], False),
                ("admin_categories", "/admin/categories.php", "admin", 200, ["admin_categories_desktop.png"], ["admin_categories_mobile.png"], False),
                ("admin_locations", "/admin/locations.php", "admin", 200, ["admin_locations_desktop.png"], ["admin_locations_mobile.png"], False),
                ("admin_users", "/admin/users.php", "admin", 200, ["admin_users_desktop.png"], ["admin_users_mobile.png"], False),
                ("admin_activity", "/admin/activity.php", "admin", 200, ["admin_activity_desktop.png"], ["admin_activity_mobile.png"], False),
            ]

            role_pages = {
                "guest": (gd_page, gm_page),
                "student": (sd_page, sm_page),
                "admin": (ad_page, am_page),
            }

            route_results: list[dict[str, Any]] = []
            for key, path, role, exp_status, d_shots, m_shots, full_pg in routes_spec:
                dp, mp = role_pages[role]
                route_results.append(verify_single_route(dp, base_url, key, path, exp_status, "1440x900", d_shots, out_dir, capture_full_page=full_pg))
                route_results.append(verify_single_route(mp, base_url, key, path, exp_status, "390x844", m_shots, out_dir, capture_full_page=False))

            # Narrow 320x720 overflow smoke checks across key routes
            narrow_checks: list[dict[str, Any]] = []
            narrow_specs = [
                ("landing", "/", "guest"),
                ("browse", "/browse.php", "guest"),
                ("item_detail", f"/item.php?id={ids['public_item_id']}", "guest"),
                ("auth_login", "/login.php", "guest"),
                ("student_dashboard", "/dashboard.php", "student"),
                ("student_report_create_lost", "/report-create.php?type=lost", "student"),
                ("admin_overview", "/admin/index.php", "admin"),
                ("admin_reports", "/admin/reports.php", "admin"),
                ("admin_claim_review", f"/admin/claim-review.php?id={ids['admin_claim_id']}", "admin"),
            ]
            n_guest = browser.new_context(viewport={"width": 320, "height": 720}, is_mobile=True)
            n_stu = browser.new_context(viewport={"width": 320, "height": 720}, is_mobile=True)
            n_adm = browser.new_context(viewport={"width": 320, "height": 720}, is_mobile=True)
            ng_p, ns_p, na_p = n_guest.new_page(), n_stu.new_page(), n_adm.new_page()
            login_page(ns_p, base_url, "student@titiktemu.test", "student123")
            login_page(na_p, base_url, "admin@titiktemu.test", "admin123")
            nmap = {"guest": ng_p, "student": ns_p, "admin": na_p}
            for key, path, role in narrow_specs:
                pg = nmap[role]
                resp = pg.goto(f"{base_url}{path}", wait_until="networkidle")
                time.sleep(0.15)
                dims = pg.evaluate("() => ({ sw: document.documentElement.scrollWidth, iw: window.innerWidth })")
                overflow_px = max(0, dims["sw"] - dims["iw"])
                narrow_checks.append({
                    "route_key": key,
                    "path": path,
                    "viewport": "320x720",
                    "status": resp.status if resp else 0,
                    "overflow_px": overflow_px,
                    "passed": (resp is not None and resp.status == 200 and overflow_px == 0),
                })

            interactive_checks = run_interactive_checks(browser, base_url, ids)

            for ctx in (guest_d, guest_m, stu_d, stu_m, adm_d, adm_m, n_guest, n_stu, n_adm):
                ctx.close()

            all_routes_ok = all(r["passed"] for r in route_results)
            all_narrow_ok = all(c["passed"] for c in narrow_checks)
            all_inter_ok = all(c["passed"] for c in interactive_checks)

            return {
                "executed": True,
                "passed": all_routes_ok and all_narrow_ok and all_inter_ok,
                "browser_channel": used_channel,
                "discovered_ids": ids,
                "routes": route_results,
                "narrow_320_checks": narrow_checks,
                "interactive_checks": interactive_checks,
            }
        finally:
            browser.close()


# ---------------------------------------------------------------------------
# Report Generation
# ---------------------------------------------------------------------------

def write_reports(out_dir: Path, report: dict[str, Any]) -> None:
    out_dir.mkdir(parents=True, exist_ok=True)
    (out_dir / "report.json").write_text(json.dumps(report, indent=2), encoding="utf-8")

    st = report["static_checks"]
    rt = report.get("runtime_checks") or {}
    lines: list[str] = [
        "# TitikTemu UI & Motion Verification Summary",
        "",
        f"- **Timestamp (UTC)**: `{report['timestamp']}`",
        f"- **Base URL**: `{report['base_url']}`",
        f"- **Mode**: `{'static-only' if not rt.get('executed') else 'static + playwright (' + str(rt.get('browser_channel')) + ')'}`",
        f"- **Overall Passed**: `{'PASS' if report['passed'] else 'FAIL'}`",
        "",
        "## 1. Static CSS/JS Compliance (Rules S1-S7)",
        f"- **Status**: `{'PASS' if st['passed'] else 'FAIL'}` ({st['violations_count']} violation(s), {st['advisories_count']} advisory note(s))",
        "",
        "| File | Role | Reduced Motion | Violations |",
        "|---|---|---|---:|",
    ]
    for item in st["scanned_css"]:
        lines.append(f"| `{item['file']}` | {'active' if item['active'] else 'orphaned'} | {item['has_reduced_motion']} | {item['violations']} |")
    for item in st["scanned_js"]:
        js_viol_count = len([v for v in st["violations"] if v["file"] == item["file"]])
        lines.append(f"| `{item['file']}` | {'active' if item['active'] else 'orphaned'} | {item['has_reduced_motion']} | {js_viol_count} |")

    if st["violations"]:
        lines.append("\n### Static Violations")
        for v in st["violations"]:
            lines.append(f"- **[{v['rule']}]** `{v['file']}:{v['line']}` ({'active' if v['active'] else 'orphaned'}): {v['message']}")

    hyg = st["advisory_view_hygiene"]
    lines.extend([
        "",
        "### Advisory View Hygiene Counts (`app/Views/**/*.php`)",
        f"- Inline `style=`: `{hyg['inline_style_attrs']}` | Inline `onclick`/`onsubmit`: `{hyg['inline_confirm_or_onclick']}` | Legacy `var(--color-`: `{hyg['legacy_var_color_refs']}` | Emoji markers: `{hyg['ui_emoji_markers']}`",
    ])

    if rt.get("executed"):
        routes = rt["routes"]
        passed_routes = sum(1 for r in routes if r["passed"])
        lines.extend([
            "",
            f"## 2. Playwright Route Matrix ({passed_routes}/{len(routes)} Checks Passed)",
            "",
            "| Route | Viewport | Status | Console/Page Err | Broken Img | Zero SVG | Overflow | Result |",
            "|---|---|---:|---:|---:|---:|---:|---|",
        ])
        for r in routes:
            errs = len(r["console_errors"]) + len(r["page_errors"]) + len(r["same_origin_failures"])
            res_str = "PASS" if r["passed"] else f"FAIL ({'; '.join(r['reasons'])})"
            lines.append(
                f"| `{r['path']}` | {r['viewport']} | {r['status']} | {errs} | {len(r['broken_images'])} | {r['zero_svgs']} | {r['overflow_px']}px | {res_str} |"
            )

        lines.extend([
            "",
            "## 3. Narrow Mobile (320x720) & Interactive Checks",
            "",
            "| Check | Result | Detail |",
            "|---|---|---|",
        ])
        for c in rt["narrow_320_checks"]:
            lines.append(f"| `320x720:{c['route_key']}` | {'PASS' if c['passed'] else 'FAIL'} | status={c['status']}, overflow={c['overflow_px']}px |")
        for c in rt["interactive_checks"]:
            lines.append(f"| `{c['name']}` | {'PASS' if c['passed'] else 'FAIL'} | {c['detail']} |")

    (out_dir / "summary.md").write_text("\n".join(lines) + "\n", encoding="utf-8")


# ---------------------------------------------------------------------------
# Entrypoint
# ---------------------------------------------------------------------------

def main() -> int:
    parser = argparse.ArgumentParser(description="TitikTemu Playwright & Static CSS/JS Compliance Harness")
    parser.add_argument("--base-url", default=DEFAULT_BASE_URL, help="Target server URL (default: http://127.0.0.1:8000)")
    parser.add_argument("--out-dir", default=str(DEFAULT_OUT_DIR), help="Directory for screenshots, report.json & summary.md")
    parser.add_argument("--static-only", action="store_true", help="Run static CSS/JS & view hygiene checks only (no browser/server)")
    parser.add_argument(
        "--browser-channel",
        choices=["auto", "chrome", "msedge", "chromium"],
        default="auto",
        help="Playwright browser channel (default: auto -> chrome -> msedge -> chromium)",
    )
    args = parser.parse_args()

    out_dir = Path(args.out_dir)
    if not out_dir.is_absolute():
        out_dir = PROJECT_ROOT / out_dir

    static_res = run_static_checks(PROJECT_ROOT)
    print(f"[Static] passed={static_res['passed']} violations={static_res['violations_count']} advisories={static_res['advisories_count']}")
    for v in static_res["violations"]:
        print(f"  - [{v['rule']}] {v['file']}:{v['line']} -> {v['message']}")

    runtime_res: dict[str, Any] = {"executed": False}
    if not args.static_only:
        reachable, info = check_server_reachable(args.base_url)
        if not reachable:
            print(f"[ERROR] Target server {args.base_url} unreachable ({info}).", file=sys.stderr)
            report = {
                "timestamp": datetime.now(timezone.utc).isoformat(),
                "base_url": args.base_url,
                "passed": False,
                "static_checks": static_res,
                "runtime_checks": {"executed": False, "error": f"Server unreachable: {info}"},
            }
            write_reports(out_dir, report)
            return 2

        runtime_res = run_runtime_checks(args.base_url.rstrip("/"), out_dir, args.browser_channel)
        r_pass = sum(1 for r in runtime_res["routes"] if r["passed"])
        r_tot = len(runtime_res["routes"])
        print(f"[Playwright] channel={runtime_res['browser_channel']} routes={r_pass}/{r_tot} passed={runtime_res['passed']}")
        for r in runtime_res["routes"]:
            if not r["passed"]:
                print(f"  [FAIL] {r['route_key']} ({r['viewport']}): {'; '.join(r['reasons'])}")
        for c in runtime_res["interactive_checks"]:
            if not c["passed"]:
                print(f"  [FAIL] interactive:{c['name']}: {c['detail']}")

    overall_passed = static_res["passed"] and (True if args.static_only else bool(runtime_res.get("passed")))
    report = {
        "timestamp": datetime.now(timezone.utc).isoformat(),
        "base_url": args.base_url,
        "passed": overall_passed,
        "static_checks": static_res,
        "runtime_checks": runtime_res,
    }
    write_reports(out_dir, report)
    print(f"[Report] Written to {out_dir / 'report.json'} and {out_dir / 'summary.md'}")
    return 0 if overall_passed else 1


if __name__ == "__main__":
    sys.exit(main())
