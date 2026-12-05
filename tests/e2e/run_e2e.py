#!/usr/bin/env python3
"""
TitikTemu Opaque-Box 4-Tier HTTP E2E Test Suite.

Zero external dependencies (Python 3 stdlib only).
Exercises live HTTP endpoints as independent actors with real CookieJars,
live HTML form/CSRF parsing, binary PNG/PDF/SVG multipart payloads,
and byte-offset storage/logs/app.log error monitoring.
"""

from __future__ import annotations

import argparse
import html as html_lib
import http.cookiejar
import http.server
import json
import os
import re
import shutil
import struct
import subprocess
import sys
import tempfile
import threading
import time
import urllib.error
import urllib.parse
import urllib.request
import uuid
import zlib
from dataclasses import dataclass, field
from html.parser import HTMLParser
from pathlib import Path
from typing import Any, Callable


PROJECT_ROOT = Path(__file__).resolve().parents[2]
DEFAULT_BASE_URL = "http://127.0.0.1:8000"
DEFAULT_LOG_PATH = PROJECT_ROOT / "storage" / "logs" / "app.log"
DEFAULT_LARAGON_PHP = r"C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe"

PHP_BODY_ERROR_RE = re.compile(
    r"(?:<b>)?(?:Fatal error|Parse error|Warning|Notice|Deprecated)(?:</b>)?\s*:[\s\S]{0,400}?\bon line\s+(?:<b>)?\d+"
    r"|Uncaught\s+(?:Error|Exception|[A-Z]\w*(?:Error|Exception))\s*:",
    re.IGNORECASE,
)

APP_LOG_ERROR_RE = re.compile(
    r"PHP\s+(?:Fatal error|Parse error|Warning|Notice|Deprecated)\b"
    r"|Uncaught\s+\w*(?:Error|Exception)"
    r"|\[TitikTemu\b[^\]]*Error\]",
    re.IGNORECASE,
)


# ---------------------------------------------------------------------------
# Binary Payload Builders (in-memory, zero temp files needed)
# ---------------------------------------------------------------------------

def make_valid_png_bytes(width: int = 2, height: int = 2) -> bytes:
    """Construct a valid minimal RGB PNG with genuine signature, IHDR, IDAT, IEND."""
    def png_chunk(chunk_type: bytes, data: bytes) -> bytes:
        crc = zlib.crc32(chunk_type + data) & 0xFFFFFFFF
        return struct.pack(">I", len(data)) + chunk_type + data + struct.pack(">I", crc)

    signature = b"\x89PNG\r\n\x1a\n"
    ihdr_data = struct.pack(">IIBBBBB", width, height, 8, 2, 0, 0, 0)
    raw_scanlines = b"".join(b"\x00" + (b"\x16\x36\x29" * width) for _ in range(height))
    idat_data = zlib.compress(raw_scanlines, level=6)
    return (
        signature
        + png_chunk(b"IHDR", ihdr_data)
        + png_chunk(b"IDAT", idat_data)
        + png_chunk(b"IEND", b"")
    )


def make_valid_pdf_bytes() -> bytes:
    """Construct a valid minimal %PDF-1.4 document recognized by finfo."""
    objects = [
        b"1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
        b"2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
        b"3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 200 200] >>\nendobj\n",
    ]
    header = b"%PDF-1.4\n"
    offsets = []
    body = bytearray(header)
    for obj in objects:
        offsets.append(len(body))
        body.extend(obj)
    xref_pos = len(body)
    body.extend(f"xref\n0 {len(objects) + 1}\n".encode("ascii"))
    body.extend(b"0000000000 65535 f \n")
    for off in offsets:
        body.extend(f"{off:010d} 00000 n \n".encode("ascii"))
    body.extend(
        f"trailer\n<< /Size {len(objects) + 1} /Root 1 0 R >>\nstartxref\n{xref_pos}\n%%EOF\n".encode("ascii")
    )
    return bytes(body)


def make_malicious_svg_bytes() -> bytes:
    """Construct an adversarial SVG containing an inline <script> payload."""
    return (
        b'<?xml version="1.0" encoding="UTF-8"?>\n'
        b'<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64">'
        b'<script>alert("xss")</script>'
        b'<rect width="64" height="64" fill="#c33c18"/>'
        b"</svg>"
    )


# ---------------------------------------------------------------------------
# HTML Form & Alert Parser
# ---------------------------------------------------------------------------

def _strip_tags(raw: str) -> str:
    text = re.sub(r"<[^>]+>", " ", raw)
    return re.sub(r"\s+", " ", html_lib.unescape(text)).strip()


@dataclass
class ParsedForm:
    action: str
    method: str
    enctype: str
    inputs: list[dict[str, Any]] = field(default_factory=list)
    selects: dict[str, list[dict[str, Any]]] = field(default_factory=dict)
    textareas: dict[str, str] = field(default_factory=dict)
    raw_html: str = ""

    def csrf_token(self) -> str:
        for inp in self.inputs:
            if inp.get("name") == "_token":
                return str(inp.get("value", ""))
        return ""

    def defaults(self) -> dict[str, str]:
        data: dict[str, str] = {}
        for inp in self.inputs:
            name = inp.get("name")
            if not name:
                continue
            itype = (inp.get("type") or "text").lower()
            if itype in ("submit", "button", "reset", "file", "image"):
                continue
            if itype in ("checkbox", "radio"):
                if inp.get("checked"):
                    data[name] = str(inp.get("value", "on"))
                continue
            data[name] = str(inp.get("value", ""))
        for name, opts in self.selects.items():
            selected = [o["value"] for o in opts if o.get("selected")]
            if selected:
                data[name] = selected[0]
            elif opts:
                data[name] = opts[0]["value"]
        for name, val in self.textareas.items():
            data[name] = val
        return data


class FormParser(HTMLParser):
    def __init__(self) -> None:
        super().__init__(convert_charrefs=True)
        self.forms: list[ParsedForm] = []
        self._current_form: ParsedForm | None = None
        self._current_select: str | None = None
        self._current_option: dict[str, Any] | None = None
        self._current_textarea: str | None = None
        self._text_buf: list[str] = []

    def handle_starttag(self, tag: str, attrs: list[tuple[str, str | None]]) -> None:
        attr_map = {k.lower(): (v if v is not None else "") for k, v in attrs}
        t = tag.lower()
        if t == "form":
            self._current_form = ParsedForm(
                action=attr_map.get("action", ""),
                method=attr_map.get("method", "GET").upper(),
                enctype=attr_map.get("enctype", ""),
            )
        elif self._current_form is not None:
            if t == "input":
                self._current_form.inputs.append({
                    "name": attr_map.get("name", ""),
                    "type": attr_map.get("type", "text").lower(),
                    "value": attr_map.get("value", ""),
                    "checked": "checked" in attr_map,
                })
            elif t == "select":
                sname = attr_map.get("name", "")
                if sname:
                    self._current_select = sname
                    self._current_form.selects.setdefault(sname, [])
            elif t == "option" and self._current_select is not None:
                self._current_option = {
                    "value": attr_map.get("value", ""),
                    "has_value_attr": "value" in attr_map,
                    "selected": "selected" in attr_map,
                    "text": "",
                }
                self._text_buf = []
            elif t == "textarea":
                tname = attr_map.get("name", "")
                if tname:
                    self._current_textarea = tname
                    self._text_buf = []
            elif t == "button":
                bname = attr_map.get("name", "")
                if bname:
                    self._current_form.inputs.append({
                        "name": bname,
                        "type": attr_map.get("type", "submit").lower(),
                        "value": attr_map.get("value", ""),
                        "checked": False,
                    })

    def handle_data(self, data: str) -> None:
        if self._current_option is not None or self._current_textarea is not None:
            self._text_buf.append(data)

    def handle_endtag(self, tag: str) -> None:
        t = tag.lower()
        if t == "option" and self._current_option is not None and self._current_select is not None and self._current_form is not None:
            text = "".join(self._text_buf).strip()
            self._current_option["text"] = text
            if not self._current_option["has_value_attr"]:
                self._current_option["value"] = text
            self._current_form.selects[self._current_select].append(self._current_option)
            self._current_option = None
            self._text_buf = []
        elif t == "select":
            self._current_select = None
        elif t == "textarea" and self._current_textarea is not None and self._current_form is not None:
            self._current_form.textareas[self._current_textarea] = "".join(self._text_buf)
            self._current_textarea = None
            self._text_buf = []
        elif t == "form" and self._current_form is not None:
            self.forms.append(self._current_form)
            self._current_form = None


def parse_forms(html_text: str) -> list[ParsedForm]:
    parser = FormParser()
    parser.feed(html_text)
    parser.close()
    return parser.forms


def find_form(
    html_text: str,
    action_contains: str | None = None,
    input_match: dict[str, str] | None = None,
) -> ParsedForm | None:
    for f in parse_forms(html_text):
        if action_contains and action_contains not in f.action:
            continue
        if input_match:
            defs = f.defaults()
            if not all(defs.get(k) == v for k, v in input_match.items()):
                continue
        return f
    return None


def extract_csrf(html_text: str, action_contains: str | None = None) -> str:
    form = find_form(html_text, action_contains=action_contains)
    if form and form.csrf_token():
        return form.csrf_token()
    for f in parse_forms(html_text):
        tok = f.csrf_token()
        if tok:
            return tok
    m = re.search(r'name=["\']_token["\']\s+value=["\']([^"\']+)["\']', html_text)
    if m:
        return m.group(1)
    m2 = re.search(r'value=["\']([^"\']+)["\']\s+name=["\']_token["\']', html_text)
    return m2.group(1) if m2 else ""


def extract_alerts(html_text: str) -> dict[str, list[str]]:
    alerts: dict[str, list[str]] = {"success": [], "danger": []}
    for kind in ("success", "danger"):
        for m in re.finditer(
            rf'<div\b[^>]*\bclass=(["\'])[^"\']*\balert-{kind}\b[^"\']*\1[^>]*>',
            html_text,
            re.IGNORECASE,
        ):
            start = m.end()
            depth = 1
            pos = start
            for tag_m in re.finditer(r"<(/?)div\b[^>]*>", html_text[start:], re.IGNORECASE):
                if tag_m.group(1) == "/":
                    depth -= 1
                else:
                    depth += 1
                if depth == 0:
                    pos = start + tag_m.start()
                    break
            else:
                pos = min(len(html_text), start + 1000)
            alerts[kind].append(_strip_tags(html_text[start:pos]))
    return alerts


# ---------------------------------------------------------------------------
# Multipart Builder & HTTP Actor
# ---------------------------------------------------------------------------

def build_multipart(
    fields: list[tuple[str, str]] | dict[str, str],
    files: list[tuple[str, str, str, bytes]] | None = None,
) -> tuple[bytes, str]:
    boundary = f"----TitikTemuE2E{uuid.uuid4().hex}"
    body = bytearray()
    items = list(fields.items()) if isinstance(fields, dict) else list(fields)
    for name, value in items:
        body.extend(f"--{boundary}\r\n".encode("ascii"))
        body.extend(f'Content-Disposition: form-data; name="{name}"\r\n\r\n'.encode("utf-8"))
        body.extend(str(value).encode("utf-8"))
        body.extend(b"\r\n")
    for field_name, filename, content_type, data in (files or []):
        body.extend(f"--{boundary}\r\n".encode("ascii"))
        body.extend(
            f'Content-Disposition: form-data; name="{field_name}"; filename="{filename}"\r\n'.encode("utf-8")
        )
        body.extend(f"Content-Type: {content_type}\r\n\r\n".encode("ascii"))
        body.extend(data)
        body.extend(b"\r\n")
    body.extend(f"--{boundary}--\r\n".encode("ascii"))
    return bytes(body), f"multipart/form-data; boundary={boundary}"


class _NoAutoRedirectHandler(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

    def http_error_301(self, req, fp, code, msg, headers):
        return fp

    def http_error_302(self, req, fp, code, msg, headers):
        return fp

    def http_error_303(self, req, fp, code, msg, headers):
        return fp

    def http_error_307(self, req, fp, code, msg, headers):
        return fp

    def http_error_308(self, req, fp, code, msg, headers):
        return fp


@dataclass
class HttpResponse:
    status: int
    url: str
    headers: dict[str, str]
    text: str
    raw_bytes: bytes
    history: list[tuple[int, str, str]]  # (status, url, location)
    alerts: dict[str, list[str]] = field(default_factory=dict)


class HttpActor:
    def __init__(self, name: str, base_url: str) -> None:
        self.name = name
        self.base_url = base_url.rstrip("/")
        self.cookie_jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(self.cookie_jar),
            _NoAutoRedirectHandler(),
        )

    def cookie_value(self, name: str) -> str | None:
        for c in self.cookie_jar:
            if c.name == name:
                return c.value
        return None

    def _abs_url(self, path_or_url: str) -> str:
        if path_or_url.startswith("http://") or path_or_url.startswith("https://"):
            return path_or_url
        if not path_or_url.startswith("/"):
            path_or_url = "/" + path_or_url
        return self.base_url + path_or_url

    def _send_once(
        self,
        url: str,
        method: str = "GET",
        body: bytes | None = None,
        headers: dict[str, str] | None = None,
    ) -> tuple[int, str, dict[str, str], bytes]:
        req = urllib.request.Request(url, data=body, method=method)
        req.add_header("User-Agent", "TitikTemu-E2E/1.0")
        for k, v in (headers or {}).items():
            req.add_header(k, v)
        try:
            resp = self.opener.open(req, timeout=15)
            status = getattr(resp, "status", resp.getcode())
            resp_headers = {k.lower(): v for k, v in resp.headers.items()}
            raw = resp.read()
            return status, resp.geturl(), resp_headers, raw
        except urllib.error.HTTPError as err:
            raw = err.read() if err.fp else b""
            resp_headers = {k.lower(): v for k, v in err.headers.items()} if err.headers else {}
            return err.code, err.geturl() or url, resp_headers, raw

    def request(
        self,
        method: str,
        path_or_url: str,
        body: bytes | None = None,
        headers: dict[str, str] | None = None,
        follow: bool = True,
        max_hops: int = 10,
    ) -> HttpResponse:
        current_url = self._abs_url(path_or_url)
        current_method = method.upper()
        current_body = body
        current_headers = dict(headers or {})
        history: list[tuple[int, str, str]] = []

        for _ in range(max_hops + 1):
            status, final_url, resp_headers, raw = self._send_once(
                current_url, current_method, current_body, current_headers
            )
            text = raw.decode("utf-8", errors="replace")
            if status >= 500:
                raise AssertionError(
                    f"[{self.name}] HTTP {status} on {current_method} {current_url}\nSnippet: {text[:400]}"
                )
            php_err = PHP_BODY_ERROR_RE.search(text)
            if php_err:
                raise AssertionError(
                    f"[{self.name}] PHP runtime error in response on {current_method} {current_url}: {php_err.group(0)}"
                )

            location = resp_headers.get("location", "")
            if follow and status in (301, 302, 303, 307, 308) and location:
                history.append((status, current_url, location))
                current_url = urllib.parse.urljoin(current_url, location)
                if status in (301, 302, 303):
                    current_method = "GET"
                    current_body = None
                    current_headers.pop("Content-Type", None)
                continue

            return HttpResponse(
                status=status,
                url=final_url,
                headers=resp_headers,
                text=text,
                raw_bytes=raw,
                history=history,
                alerts=extract_alerts(text),
            )

        raise AssertionError(f"[{self.name}] Exceeded max redirects ({max_hops}) starting at {path_or_url}")

    def get(self, path_or_url: str, follow: bool = True) -> HttpResponse:
        return self.request("GET", path_or_url, follow=follow)

    def post_form(
        self,
        path_or_url: str,
        fields: dict[str, str] | list[tuple[str, str]],
        follow: bool = True,
    ) -> HttpResponse:
        encoded = urllib.parse.urlencode(fields).encode("utf-8")
        return self.request(
            "POST",
            path_or_url,
            body=encoded,
            headers={"Content-Type": "application/x-www-form-urlencoded"},
            follow=follow,
        )

    def post_multipart(
        self,
        path_or_url: str,
        fields: dict[str, str] | list[tuple[str, str]],
        files: list[tuple[str, str, str, bytes]] | None = None,
        follow: bool = True,
    ) -> HttpResponse:
        payload, content_type = build_multipart(fields, files)
        return self.request(
            "POST",
            path_or_url,
            body=payload,
            headers={"Content-Type": content_type},
            follow=follow,
        )

    def login(self, email: str, password: str) -> HttpResponse:
        page = self.get("/login.php")
        token = extract_csrf(page.text, "/login.php")
        assert token, f"[{self.name}] Missing CSRF _token on /login.php"
        resp = self.post_form("/login.php", {"_token": token, "email": email, "password": password})
        assert resp.status == 200, f"[{self.name}] Login final status {resp.status}"
        assert "/login.php" not in urllib.parse.urlparse(resp.url).path, (
            f"[{self.name}] Login failed for {email}: {resp.alerts}"
        )
        return resp

    def logout(self) -> HttpResponse:
        # Discover logout form from current dashboard/home/admin page
        probe = self.get("/")
        form = find_form(probe.text, action_contains="logout.php")
        if form is None:
            probe = self.get("/dashboard.php")
            form = find_form(probe.text, action_contains="logout.php")
        if form is not None:
            fields = form.defaults()
            return self.post_form(form.action or "/logout.php", fields)
        token = extract_csrf(probe.text)
        return self.post_form("/logout.php", {"_token": token})


# ---------------------------------------------------------------------------
# App Log Delta Monitor
# ---------------------------------------------------------------------------

class AppLogMonitor:
    def __init__(self, log_path: Path) -> None:
        self.log_path = log_path
        self.start_offset = log_path.stat().st_size if log_path.exists() else 0

    def check(self) -> tuple[bool, list[str], int]:
        if not self.log_path.exists():
            return True, [], 0
        size = self.log_path.stat().st_size
        offset = 0 if size < self.start_offset else self.start_offset
        with self.log_path.open("rb") as fh:
            fh.seek(offset)
            new_bytes = fh.read()
        text = new_bytes.decode("utf-8", errors="replace")
        bad_lines = [line.strip() for line in text.splitlines() if line.strip() and APP_LOG_ERROR_RE.search(line)]
        return len(bad_lines) == 0, bad_lines, len(new_bytes)


# ---------------------------------------------------------------------------
# Test Runner Core
# ---------------------------------------------------------------------------

@dataclass
class TestResult:
    tier: str
    name: str
    passed: bool
    duration_ms: float
    detail: str = ""


class E2ERunner:
    def __init__(self, base_url: str) -> None:
        self.base_url = base_url.rstrip("/")
        self.results: list[TestResult] = []
        self.run_tag = f"E2E-{uuid.uuid4().hex[:6].upper()}"

    def run_case(self, tier: str, name: str, fn: Callable[[], str | None]) -> None:
        t0 = time.perf_counter()
        try:
            detail = fn() or "OK"
            dt = (time.perf_counter() - t0) * 1000.0
            self.results.append(TestResult(tier, name, True, dt, detail))
            print(f"  [PASS] [{tier}] {name} ({dt:.0f}ms) - {detail}")
        except Exception as exc:
            dt = (time.perf_counter() - t0) * 1000.0
            msg = str(exc).strip() or exc.__class__.__name__
            self.results.append(TestResult(tier, name, False, dt, msg))
            print(f"  [FAIL] [{tier}] {name} ({dt:.0f}ms) - {msg}")

    # -- Shared Helpers --
    def new_actor(self, name: str) -> HttpActor:
        return HttpActor(name, self.base_url)

    def ensure_report_published(self, admin: HttpActor, report_id: int) -> None:
        detail = admin.get(f"/admin/report-detail.php?id={report_id}")
        if "chip-pending_review" in detail.text or 'value="pending_review" selected' in detail.text:
            form = find_form(detail.text, action_contains="report-status.php")
            token = form.csrf_token() if form else extract_csrf(detail.text)
            admin.post_form(
                "/admin/report-status.php",
                {
                    "_token": token,
                    "id": str(report_id),
                    "status": "published",
                    "note": f"Published by {self.run_tag}",
                },
            )

    def create_report_via_http(
        self,
        actor: HttpActor,
        report_type: str,
        title: str,
        category_id: str = "1",
        location_id: str = "4",
        event_date: str = "2026-11-20",
        event_time: str = "10:30",
        color: str = "Hitam",
        brand: str = "Lenovo",
        description: str = "Deskripsi lengkap barang untuk pengujian E2E TitikTemu.",
        private_details: str = "Ciri rahasia stiker emas di sudut bawah.",
        png_upload: bool = True,
    ) -> int:
        form_page = actor.get(f"/report-create.php?type={report_type}")
        assert form_page.status == 200
        token = extract_csrf(form_page.text, "report-create.php")
        fields = {
            "_token": token,
            "report_type": report_type,
            "title": title,
            "category_id": category_id,
            "location_id": location_id,
            "event_date": event_date,
            "event_time": event_time,
            "color": color,
            "brand": brand,
            "description": description,
            "private_details": private_details,
        }
        files = []
        if png_upload:
            files.append(("images[]", "photo.png", "image/png", make_valid_png_bytes()))
        resp = actor.post_multipart("/report-create.php", fields, files, follow=True)
        assert resp.status == 200, f"Unexpected status {resp.status} creating report"
        m = re.search(r"[?&]id=(\d+)", resp.url)
        if m:
            return int(m.group(1))
        # Fallback: find link on dashboard
        dash = actor.get("/dashboard.php")
        m_row = re.search(
            rf'href="[^"]*item\.php\?id=(\d+)"[^>]*>\s*{re.escape(title)}',
            dash.text,
            re.IGNORECASE,
        )
        assert m_row, f"Could not resolve created report ID for '{title}'. Final URL={resp.url}, Alerts={resp.alerts}"
        return int(m_row.group(1))

    def delete_report_via_http(self, actor: HttpActor, report_id: int) -> None:
        dash = actor.get("/dashboard.php")
        token = extract_csrf(dash.text)
        resp = actor.post_form("/report-delete.php", {"_token": token, "id": str(report_id)})
        assert resp.status == 200, f"Unexpected status {resp.status} deleting report #{report_id}"
        assert not resp.alerts["danger"], f"Failed deleting report #{report_id}: {resp.alerts['danger']}"

    def list_upload_svgs(self) -> set[str]:
        uploads_dir = PROJECT_ROOT / "public" / "uploads"
        if not uploads_dir.exists():
            return set()
        return {str(p.relative_to(PROJECT_ROOT)) for p in uploads_dir.rglob("*.svg")}

    def find_claim_id_for_report(
        self,
        admin: HttpActor,
        report_id: int,
        claimant_name: str | None = None,
        report_title: str | None = None,
        reference_code: str | None = None,
    ) -> int:
        detail = admin.get(f"/admin/report-detail.php?id={report_id}")
        if not claimant_name:
            m = re.search(r"claim-review\.php\?id=(\d+)", detail.text)
            if m:
                return int(m.group(1))
        if not reference_code:
            ref_m = re.search(r"#(TT-\d+-\d+)", detail.text)
            if ref_m:
                reference_code = ref_m.group(1)
        claims_page = admin.get("/admin/claims.php?status=pending")
        for block in re.findall(r"<tr\b.*?</tr>", claims_page.text, re.DOTALL | re.IGNORECASE):
            if claimant_name and claimant_name.lower() not in block.lower():
                continue
            mc = re.search(r"claim-review\.php\?id=(\d+)", block)
            if mc:
                cid = int(mc.group(1))
                rev = admin.get(f"/admin/claim-review.php?id={cid}")
                if f"item.php?id={report_id}" in rev.text:
                    return cid
                if report_title and report_title in rev.text:
                    return cid
                if reference_code and reference_code in rev.text:
                    return cid
        raise AssertionError(
            f"Could not find claim ID for report {report_id} (claimant={claimant_name}, title={report_title}, ref={reference_code})"
        )

    # -----------------------------------------------------------------------
    # TIER 1: Feature Coverage
    # -----------------------------------------------------------------------
    def run_tier1(self) -> None:
        tier = "Tier 1"
        print(f"\n=== Running {tier}: Feature Coverage ===")

        def t1_public_routes() -> str:
            guest = self.new_actor("t1_guest")
            for path in ("/", "/browse.php", "/item.php?id=1", "/item.php?ref=TT-202611-0001"):
                r = guest.get(path)
                assert r.status == 200, f"{path} returned {r.status}"
            r_home = guest.get("/")
            assert "Temukan kembali yang berharga di kampus" in r_home.text
            r_item = guest.get("/item.php?id=1")
            assert "TT-202611-0001" in r_item.text
            r_404 = guest.get("/item.php?id=999999")
            assert r_404.status == 404, f"Expected 404 for /item.php?id=999999, got {r_404.status}"
            return "Public GET routes & 404 verified"

        def t1_auth_register_login_logout() -> str:
            actor = self.new_actor("t1_reg")
            reg_get = actor.get("/register.php")
            assert reg_get.status == 200
            token = extract_csrf(reg_get.text, "register.php")
            email = f"e2e_{self.run_tag.lower()}@titiktemu.test"
            reg_post = actor.post_form(
                "/register.php",
                {
                    "_token": token,
                    "full_name": f"Mahasiswa {self.run_tag}",
                    "email": email,
                    "phone": "081234560000",
                    "password": "password123",
                    "password_confirmation": "password123",
                },
            )
            assert reg_post.status == 200 and "/dashboard.php" in reg_post.url, f"Register URL={reg_post.url}"
            out_resp = actor.logout()
            assert "/login.php" in out_resp.url, f"Logout URL={out_resp.url}"
            check_after = actor.get("/dashboard.php", follow=False)
            assert check_after.status == 302 and "/login.php" in check_after.headers.get("location", "")
            actor.login(email, "password123")
            actor.logout()
            return f"Registered, logged out via POST+CSRF, re-logged in ({email})"

        def t1_browse_filters_and_synonyms() -> str:
            guest = self.new_actor("t1_browse")
            queries = [
                "/browse.php?q=iPhone",
                "/browse.php?type=lost",
                "/browse.php?type=found",
                "/browse.php?category=1",
                "/browse.php?location=3",
                "/browse.php?building=GKB",
                "/browse.php?building=Gedung+Perpustakaan",
                "/browse.php?color=Hitam",
                "/browse.php?status=published",
                "/browse.php?sort=latest",
                "/browse.php?sort=oldest",
                "/browse.php?sort=date_desc",
                "/browse.php?sort=title_asc",
                "/browse.php?date_from=2026-01-01&date_to=2026-12-31",
            ]
            for q in queries:
                r = guest.get(q)
                assert r.status == 200, f"{q} returned {r.status}"

            # Semantic filter assertions against seeded public dataset
            r_lost = guest.get("/browse.php?type=lost")
            assert "Dompet Kulit Pria" in r_lost.text, "type=lost missing seeded lost report #2"
            assert "iPhone 13 Pro" not in r_lost.text, "type=lost leaked found report #1"

            r_found = guest.get("/browse.php?type=found")
            assert "iPhone 13 Pro" in r_found.text, "type=found missing seeded found report #1"
            assert "Dompet Kulit Pria" not in r_found.text, "type=found leaked lost report #2"

            r_bldg = guest.get("/browse.php?building=Gedung+Perpustakaan")
            assert "Dompet Kulit Pria" in r_bldg.text or "Tumbler Hydro Flask" in r_bldg.text, (
                "building=Gedung Perpustakaan missing Perpustakaan reports"
            )
            assert "iPhone 13 Pro" not in r_bldg.text, "building=Gedung Perpustakaan leaked Kantin report #1"

            r_color = guest.get("/browse.php?color=Hitam")
            assert "Dompet Kulit Pria" in r_color.text or "Smartwatch Samsung" in r_color.text, (
                "color=Hitam missing black items"
            )
            assert "iPhone 13 Pro" not in r_color.text, "color=Hitam leaked Sierra Blue report #1"

            r_date_in = guest.get("/browse.php?date_from=2026-11-19&date_to=2026-11-20")
            assert "Tumbler Hydro Flask" in r_date_in.text or "Smartwatch Samsung" in r_date_in.text, (
                "date_from/date_to missing 2026-11-19..20 items"
            )
            assert "iPhone 13 Pro" not in r_date_in.text, "date_from/date_to leaked 2026-11-18 report #1"

            r_date_empty = guest.get("/browse.php?date_from=2099-01-01&date_to=2099-12-31")
            assert r_date_empty.status == 200 and "iPhone 13 Pro" not in r_date_empty.text, (
                "Future date range unexpectedly matched seeded reports"
            )

            syn = guest.get("/browse.php?q=wallet")
            assert syn.status == 200 and "Dompet" in syn.text, "Synonym search 'wallet' did not match 'Dompet'"
            return "All 14 browse filter queries, filter semantics & synonym 'wallet' -> 'Dompet' verified"

        def t1_student_crud_claim_cancel_profile_notif() -> str:
            budi = self.new_actor("t1_budi")
            budi.login("budi@titiktemu.test", "budi123")
            siti = self.new_actor("t1_siti")
            siti.login("siti@titiktemu.test", "siti123")
            admin = self.new_actor("t1_admin")
            admin.login("admin@titiktemu.test", "admin123")

            assert budi.get("/dashboard.php").status == 200

            # Create lost report -> edit -> delete
            lost_title = f"{self.run_tag} Dompet Hilang"
            lost_id = self.create_report_via_http(budi, "lost", lost_title, category_id="2", location_id="1")
            edit_get = budi.get(f"/report-edit.php?id={lost_id}")
            assert edit_get.status == 200
            edit_form = find_form(edit_get.text, action_contains="report-edit.php")
            assert edit_form is not None
            fields = edit_form.defaults()
            edited_title = f"{self.run_tag} Dompet Hilang Updated"
            fields["title"] = edited_title
            fields["description"] = "Deskripsi telah diperbarui untuk verifikasi Tier 1."
            edit_post = budi.post_multipart("/report-edit.php", fields, [])
            assert edit_post.status == 200 and edited_title in edit_post.text
            self.delete_report_via_http(budi, lost_id)
            assert budi.get(f"/item.php?id={lost_id}").status == 404

            # Create found report with PNG -> publish -> siti submits claim with PDF -> siti cancels claim -> budi deletes
            found_title = f"{self.run_tag} Charger GaN Temuan"
            found_id = self.create_report_via_http(budi, "found", found_title, category_id="1", location_id="2", png_upload=True)
            self.ensure_report_published(admin, found_id)

            claim_get = siti.get(f"/claim-create.php?report_id={found_id}")
            assert claim_get.status == 200
            ctoken = extract_csrf(claim_get.text, "claim-create.php")
            claim_post = siti.post_multipart(
                "/claim-create.php",
                {
                    "_token": ctoken,
                    "report_id": str(found_id),
                    "claim_message": f"{self.run_tag} Ada stiker inisial SN dan goresan di sisi kanan adaptor.",
                },
                [("evidence", "nota.pdf", "application/pdf", make_valid_pdf_bytes())],
            )
            assert claim_post.status == 200 and "/claims.php" in claim_post.url
            assert found_title in claim_post.text

            # Notification read on budi dashboard (if form rendered)
            budi_dash = budi.get("/dashboard.php")
            notif_form = find_form(budi_dash.text, action_contains="notifications-read.php")
            if notif_form:
                nresp = budi.post_form(notif_form.action or "/notifications-read.php", notif_form.defaults())
                assert nresp.status == 200

            # Cancel claim via form discovered on /claims.php
            claims_page = siti.get("/claims.php")
            cancel_form = None
            for block in re.findall(r"<article\b[^>]*handover-p2p-card[^>]*>.*?</article>|<tr\b.*?</tr>", claims_page.text, re.DOTALL | re.IGNORECASE):
                if found_title in block:
                    cancel_form = find_form(block, action_contains="claim-cancel")
                    if cancel_form:
                        break
            assert cancel_form is not None, "Cancel claim form not found on /claims.php"
            cancel_resp = siti.post_form(cancel_form.action or "/claim-cancel.php", cancel_form.defaults())
            assert cancel_resp.status == 200 and "cancelled" in cancel_resp.text.lower()

            # Profile update & restore
            prof_get = siti.get("/profile.php")
            assert prof_get.status == 200
            pform = find_form(prof_get.text, action_contains="profile.php")
            assert pform is not None
            pfields = pform.defaults()
            orig_phone = pfields.get("phone", "081345678901")
            pfields["phone"] = "081399998888"
            p_upd = siti.post_form("/profile.php", pfields)
            assert p_upd.status == 200 and "081399998888" in p_upd.text
            pfields["phone"] = orig_phone
            pfields["_token"] = extract_csrf(p_upd.text, "profile.php")
            siti.post_form("/profile.php", pfields)

            # Cleanup temporary found report
            self.delete_report_via_http(budi, found_id)
            return "Student create/edit/delete, PNG/PDF uploads, claim/cancel, notification-read, profile verified"

        def t1_admin_routes_and_crud() -> str:
            admin = self.new_actor("t1_admin_crud")
            admin.login("admin@titiktemu.test", "admin123")
            for p in (
                "/admin/index.php",
                "/admin/reports.php",
                "/admin/report-detail.php?id=1",
                "/admin/claims.php",
                "/admin/claim-review.php?id=1",
                "/admin/categories.php",
                "/admin/locations.php",
                "/admin/users.php",
                "/admin/activity.php",
            ):
                r = admin.get(p)
                assert r.status == 200, f"{p} returned {r.status}"

            # Category create -> update -> delete
            cat_name = f"{self.run_tag} Kategori"
            cat_page = admin.get("/admin/categories.php")
            ctok = extract_csrf(cat_page.text)
            c_add = admin.post_form(
                "/admin/categories.php",
                {"_token": ctok, "action": "create", "name": cat_name, "description": "Temp cat"},
            )
            assert c_add.status == 200 and cat_name in c_add.text
            cat_id_m = None
            for row in re.findall(r"<tr\b.*?</tr>", c_add.text, re.DOTALL | re.IGNORECASE):
                if cat_name in row:
                    cat_id_m = re.search(r'name=["\']id["\']\s+value=["\'](\d+)["\']', row)
                    if cat_id_m:
                        break
            assert cat_id_m, "Created category ID not found"
            cat_id = cat_id_m.group(1)

            cat_upd_name = f"{cat_name} Updated"
            c_upd = admin.post_form(
                "/admin/categories.php",
                {
                    "_token": extract_csrf(c_add.text),
                    "action": "update",
                    "id": cat_id,
                    "name": cat_upd_name,
                    "description": "Updated desc",
                },
            )
            assert c_upd.status == 200 and cat_upd_name in c_upd.text, "Category update failed"
            c_del = admin.post_form(
                "/admin/categories.php",
                {"_token": extract_csrf(c_upd.text), "action": "delete", "id": cat_id},
            )
            assert c_del.status == 200 and cat_upd_name not in c_del.text

            # Location create -> update -> delete
            loc_name = f"{self.run_tag} Ruang"
            loc_page = admin.get("/admin/locations.php")
            l_add = admin.post_form(
                "/admin/locations.php",
                {
                    "_token": extract_csrf(loc_page.text),
                    "action": "create",
                    "name": loc_name,
                    "building": "Gedung Uji",
                    "description": "Temp loc",
                },
            )
            assert l_add.status == 200 and loc_name in l_add.text
            loc_id_m = None
            for row in re.findall(r"<tr\b.*?</tr>", l_add.text, re.DOTALL | re.IGNORECASE):
                if loc_name in row:
                    loc_id_m = re.search(r'name=["\']id["\']\s+value=["\'](\d+)["\']', row)
                    if loc_id_m:
                        break
            assert loc_id_m, "Created location ID not found"
            loc_id = loc_id_m.group(1)

            loc_upd_name = f"{loc_name} Updated"
            l_upd = admin.post_form(
                "/admin/locations.php",
                {
                    "_token": extract_csrf(l_add.text),
                    "action": "update",
                    "id": loc_id,
                    "name": loc_upd_name,
                    "building": "Gedung Uji 2",
                    "description": "Updated loc desc",
                },
            )
            assert l_upd.status == 200 and loc_upd_name in l_upd.text, "Location update failed"
            l_del = admin.post_form(
                "/admin/locations.php",
                {"_token": extract_csrf(l_upd.text), "action": "delete", "id": loc_id},
            )
            assert l_del.status == 200 and loc_upd_name not in l_del.text

            # Report status change + restore on temporary report & claim reject
            budi = self.new_actor("t1_budi2")
            budi.login("budi@titiktemu.test", "budi123")
            siti = self.new_actor("t1_siti2")
            siti.login("siti@titiktemu.test", "siti123")
            admin_status_title = f"{self.run_tag} Admin Status Test"
            temp_id = self.create_report_via_http(budi, "found", admin_status_title, png_upload=False)
            self.ensure_report_published(admin, temp_id)
            rd = admin.get(f"/admin/report-detail.php?id={temp_id}")
            st_resp = admin.post_form(
                "/admin/report-status.php",
                {"_token": extract_csrf(rd.text), "id": str(temp_id), "status": "published", "note": "Audit T1"},
            )
            assert st_resp.status == 200

            cg = siti.get(f"/claim-create.php?report_id={temp_id}")
            siti.post_multipart(
                "/claim-create.php",
                {
                    "_token": extract_csrf(cg.text),
                    "report_id": str(temp_id),
                    "claim_message": f"{self.run_tag} Klaim ini untuk diuji penolakannya oleh admin.",
                },
                [],
            )
            cid = self.find_claim_id_for_report(admin, temp_id, "Siti", report_title=admin_status_title)
            cr = admin.get(f"/admin/claim-review.php?id={cid}")
            rej = admin.post_form(
                "/admin/claim-verify.php",
                {
                    "_token": extract_csrf(cr.text),
                    "claim_id": str(cid),
                    "action": "reject",
                    "note": "Ciri fisik tidak sesuai catatan pelapor.",
                },
            )
            assert rej.status == 200 and "rejected" in rej.text.lower()
            self.delete_report_via_http(admin, temp_id)
            return "All admin GETs, report-status, claim-verify reject, cat/loc create+update+delete verified"

        self.run_case(tier, "Public GET routes & 404", t1_public_routes)
        self.run_case(tier, "Auth register, POST+CSRF logout & login", t1_auth_register_login_logout)
        self.run_case(tier, "Browse filters & search synonyms", t1_browse_filters_and_synonyms)
        self.run_case(tier, "Student CRUD, uploads, claim/cancel, profile & notif", t1_student_crud_claim_cancel_profile_notif)
        self.run_case(tier, "Admin routes, report-status, claim-verify & cat/loc CRUD", t1_admin_routes_and_crud)

    # -----------------------------------------------------------------------
    # TIER 2: Boundary, Security & Corner Cases
    # -----------------------------------------------------------------------
    def run_tier2(self) -> None:
        tier = "Tier 2"
        print(f"\n=== Running {tier}: Boundary, Security & Corner Cases ===")

        def t2_unauth_redirects() -> str:
            guest = self.new_actor("t2_guest")
            protected = [
                "/dashboard.php",
                "/profile.php",
                "/report-create.php",
                "/report-edit.php?id=2",
                "/claim-create.php?report_id=1",
                "/claims.php",
                "/admin/index.php",
                "/admin/reports.php",
                "/admin/claims.php",
                "/admin/categories.php",
                "/admin/locations.php",
                "/admin/users.php",
                "/admin/activity.php",
            ]
            for route in protected:
                r = guest.get(route, follow=False)
                loc = r.headers.get("location", "")
                assert r.status == 302 and "/login.php" in loc, f"Unauth {route} -> {r.status} loc={loc}"
            return f"All {len(protected)} protected routes redirect 302 -> /login.php"

        def t2_student_admin_rbac() -> str:
            stu = self.new_actor("t2_stu_rbac")
            stu.login("student@titiktemu.test", "student123")
            for route in ("/admin/index.php", "/admin/reports.php", "/admin/claims.php", "/admin/users.php", "/admin/categories.php"):
                r = stu.get(route, follow=False)
                loc = r.headers.get("location", "")
                assert r.status in (302, 403), f"Student accessing {route} got {r.status}"
                if r.status == 302:
                    assert "/admin/" not in loc, f"Student stayed in /admin/ via Location={loc}"
                assert "Manajemen Seluruh Laporan" not in r.text and "Pusat Kontrol Administrator" not in r.text
            return "Student blocked from all /admin/* endpoints with zero admin markup"

        def t2_csrf_and_get_logout_guard() -> str:
            stu = self.new_actor("t2_csrf_stu")
            stu.login("student@titiktemu.test", "student123")
            admin = self.new_actor("t2_csrf_admin")
            admin.login("admin@titiktemu.test", "admin123")

            # GET /logout.php must NOT destroy active session
            get_out = stu.get("/logout.php", follow=True)
            dash_check = stu.get("/dashboard.php", follow=False)
            assert dash_check.status == 200, f"GET /logout.php invalidated active session (status={dash_check.status})"

            # Invalid CSRF on POST endpoints
            checks = [
                (stu, "/report-create.php", {"_token": "invalid_tok", "report_type": "lost", "title": "CSRF_FAIL_TEST"}, True),
                (stu, "/claim-create.php", {"_token": "invalid_tok", "report_id": "1", "claim_message": "X" * 30}, True),
                (stu, "/logout.php", {"_token": "invalid_tok"}, False),
                (admin, "/admin/report-status.php", {"_token": "invalid_tok", "id": "1", "status": "rejected", "note": "x"}, False),
                (admin, "/admin/claim-verify.php", {"_token": "invalid_tok", "claim_id": "3", "action": "reject", "note": "x"}, False),
            ]
            for actor, ep, payload, multipart in checks:
                if multipart:
                    resp = actor.post_multipart(ep, payload, [], follow=False)
                else:
                    resp = actor.post_form(ep, payload, follow=False)
                assert resp.status in (302, 403), f"CSRF bypass? {ep} returned {resp.status}"
                if resp.status == 302:
                    # Follow redirect to ensure error flash or non-mutation
                    followed = actor.get(resp.headers.get("location", "/"))
                    assert not followed.alerts["success"], f"Unexpected success flash after bad CSRF on {ep}"

            # Ensure student session STILL active after bad-CSRF POST /logout.php
            assert stu.get("/dashboard.php", follow=False).status == 200, "Bad CSRF POST /logout.php logged user out"
            return "CSRF rejections + GET /logout.php session preservation verified"

        def t2_svg_upload_rejected() -> str:
            stu = self.new_actor("t2_svg")
            stu.login("student@titiktemu.test", "student123")
            before_svgs = self.list_upload_svgs()

            # 1. /report-create.php with .svg AND spoofed .png containing SVG
            for fname, ctype in [("xss.svg", "image/svg+xml"), ("spoof.png", "image/png")]:
                p = stu.get("/report-create.php?type=lost")
                resp = stu.post_multipart(
                    "/report-create.php",
                    {
                        "_token": extract_csrf(p.text),
                        "report_type": "lost",
                        "title": f"{self.run_tag} SVG Test {fname}",
                        "category_id": "1",
                        "location_id": "1",
                        "event_date": "2026-11-20",
                        "description": "Pengujian penolakan file SVG berbahaya pada upload.",
                    },
                    [("images[]", fname, ctype, make_malicious_svg_bytes())],
                    follow=True,
                )
                assert resp.alerts["danger"], f"Expected danger alert for SVG {fname} on /report-create.php"

            # 2. /claim-create.php with .svg AND spoofed .png containing SVG
            for fname, ctype in [("ev.svg", "image/svg+xml"), ("ev_spoof.png", "image/png")]:
                cg = stu.get("/claim-create.php?report_id=1")
                resp = stu.post_multipart(
                    "/claim-create.php",
                    {
                        "_token": extract_csrf(cg.text),
                        "report_id": "1",
                        "claim_message": f"{self.run_tag} Pengujian penolakan SVG pada bukti klaim kepemilikan.",
                    },
                    [("evidence", fname, ctype, make_malicious_svg_bytes())],
                    follow=True,
                )
                assert resp.alerts["danger"], f"Expected danger alert for SVG {fname} on /claim-create.php"

            after_svgs = self.list_upload_svgs()
            assert after_svgs == before_svgs, f"New SVG files leaked into uploads: {after_svgs - before_svgs}"
            return "SVG & spoofed-SVG uploads rejected on both report-create and claim-create"

        def t2_idor_and_claim_state_guards() -> str:
            stu1 = self.new_actor("t2_stu1")
            stu1.login("student@titiktemu.test", "student123")  # user_id=2
            budi = self.new_actor("t2_budi")
            budi.login("budi@titiktemu.test", "budi123")  # user_id=3

            def assert_non_csrf_danger(resp: HttpResponse, ctx_msg: str) -> None:
                assert resp.alerts["danger"], ctx_msg
                joined = " ".join(resp.alerts["danger"]).lower()
                assert "csrf" not in joined, f"Unexpected CSRF rejection instead of domain guard ({ctx_msg}): {resp.alerts['danger']}"

            # IDOR: student1 claims found report #1 (owned by Budi) linking Siti's lost report #6
            cg1 = stu1.get("/claim-create.php?report_id=1")
            r_idor = stu1.post_multipart(
                "/claim-create.php",
                {
                    "_token": extract_csrf(cg1.text),
                    "report_id": "1",
                    "related_lost_report_id": "6",  # owned by Siti (id=4)!
                    "claim_message": f"{self.run_tag} Mencoba menautkan laporan hilang milik pengguna lain.",
                },
                [],
            )
            assert_non_csrf_danger(r_idor, f"IDOR related_lost_report_id=6 was not rejected! URL={r_idor.url}")

            # Duplicate pending claim: student1 already has pending claim #3 on report #3
            r_dup = stu1.post_multipart(
                "/claim-create.php",
                {
                    "_token": extract_csrf(r_idor.text) or extract_csrf(stu1.get("/claims.php").text),
                    "report_id": "3",
                    "claim_message": f"{self.run_tag} Mencoba mengirim klaim ganda pada laporan yang sama.",
                },
                [],
            )
            assert_non_csrf_danger(r_dup, "Duplicate pending claim on report #3 was not rejected")

            # Closed / non-found reports: #4 (returned), #5 (resolved), #8 (pending_review), #2 (lost)
            tok = extract_csrf(stu1.get("/claims.php").text)
            for bad_id in ("4", "5", "8", "2"):
                r_bad = stu1.post_multipart(
                    "/claim-create.php",
                    {
                        "_token": tok,
                        "report_id": bad_id,
                        "claim_message": f"{self.run_tag} Mencoba mengklaim laporan tertutup/tidak valid #{bad_id}.",
                    },
                    [],
                )
                assert_non_csrf_danger(r_bad, f"Claim on invalid/closed report #{bad_id} was not rejected")
                tok = extract_csrf(r_bad.text) or tok

            # Owner claiming own found report (#1 owned by Budi)
            tok_b = extract_csrf(budi.get("/dashboard.php").text)
            r_self = budi.post_multipart(
                "/claim-create.php",
                {
                    "_token": tok_b,
                    "report_id": "1",
                    "claim_message": f"{self.run_tag} Pemilik laporan temuan mencoba mengklaim barang sendiri.",
                },
                [],
            )
            assert_non_csrf_danger(r_self, "Owner self-claim on report #1 was not rejected")

            # Student edit/delete of returned (#4 owned by student1) & claim_pending (#3 owned by Siti)
            r_edit_closed = stu1.get("/report-edit.php?id=4")
            assert r_edit_closed.alerts["danger"] or "/dashboard.php" in r_edit_closed.url, (
                "Student allowed to open edit form on returned report #4"
            )
            tok_edit = extract_csrf(r_edit_closed.text) or extract_csrf(stu1.get("/dashboard.php").text)
            r_edit_closed_post = stu1.post_multipart(
                "/report-edit.php",
                {
                    "_token": tok_edit,
                    "id": "4",
                    "title": f"{self.run_tag} Tampered Closed Report #4",
                    "category_id": "4",
                    "location_id": "6",
                    "event_date": "2026-11-20",
                    "description": "Mencoba mengubah laporan berstatus returned melalui POST langsung.",
                },
                [],
            )
            assert_non_csrf_danger(r_edit_closed_post, "POST /report-edit.php on returned report #4 was not rejected")
            assert f"{self.run_tag} Tampered Closed Report #4" not in stu1.get("/item.php?id=4").text, (
                "Returned report #4 title was mutated by POST /report-edit.php!"
            )

            tok_del = extract_csrf(r_edit_closed_post.text) or extract_csrf(stu1.get("/dashboard.php").text)
            r_del_closed = stu1.post_form("/report-delete.php", {"_token": tok_del, "id": "4"})
            assert_non_csrf_danger(r_del_closed, "Student allowed to delete returned report #4")
            assert stu1.get("/item.php?id=4").status == 200, "Returned report #4 was deleted!"

            siti = self.new_actor("t2_siti")
            siti.login("siti@titiktemu.test", "siti123")
            tok_s = extract_csrf(siti.get("/dashboard.php").text)
            r_del_claimed = siti.post_form("/report-delete.php", {"_token": tok_s, "id": "3"})
            assert_non_csrf_danger(r_del_claimed, "Student allowed to delete claim_pending report #3")
            assert siti.get("/item.php?id=3").status == 200, "Claim-pending report #3 was deleted!"
            return "IDOR, duplicate/closed/lost/self claims, and closed/claimed edit/delete guards verified"

        def t2_public_visibility_and_privacy() -> str:
            guest = self.new_actor("t2_vis_guest")
            budi = self.new_actor("t2_vis_budi")
            budi.login("budi@titiktemu.test", "budi123")
            stu1 = self.new_actor("t2_vis_stu1")
            stu1.login("student@titiktemu.test", "student123")  # owner of #8
            admin = self.new_actor("t2_vis_admin")
            admin.login("admin@titiktemu.test", "admin123")

            # Seeded #8 is pending_review owned by user 2 (student1)
            br = guest.get("/browse.php?status=pending_review")
            assert "TT-202611-0008" not in br.text, "pending_review #8 leaked in /browse.php?status=pending_review"
            hm = guest.get("/")
            assert "TT-202611-0008" not in hm.text, "pending_review #8 leaked on homepage"
            assert guest.get("/item.php?id=8").status == 404, "Guest accessed pending_review #8"
            assert budi.get("/item.php?id=8").status == 404, "Non-owner accessed pending_review #8"
            assert stu1.get("/item.php?id=8").status == 200, "Owner could not view own pending_review #8"
            assert admin.get("/item.php?id=8").status == 200, "Admin could not view pending_review #8"

            # Rejected report hidden from public
            rej_id = self.create_report_via_http(budi, "lost", f"{self.run_tag} Rejected Item", png_upload=False)
            rd = admin.get(f"/admin/report-detail.php?id={rej_id}")
            admin.post_form(
                "/admin/report-status.php",
                {"_token": extract_csrf(rd.text), "id": str(rej_id), "status": "rejected", "note": "Spam test"},
            )
            assert f"{self.run_tag} Rejected Item" not in guest.get("/browse.php?status=rejected").text
            assert guest.get(f"/item.php?id={rej_id}").status == 404
            self.delete_report_via_http(admin, rej_id)

            # private_details leak check on both ?id= and ?ref=
            secret_marker = f"SECRET_{self.run_tag}_LOCKER_99"
            sec_id = self.create_report_via_http(
                budi,
                "found",
                f"{self.run_tag} Privacy Item",
                private_details=secret_marker,
                png_upload=False,
            )
            self.ensure_report_published(admin, sec_id)
            owner_view = budi.get(f"/item.php?id={sec_id}")
            ref_m = re.search(r"#(TT-\d+-\d+)", owner_view.text)
            assert ref_m, "Could not find reference_code on item page"
            ref_code = ref_m.group(1)
            assert secret_marker in owner_view.text, "Owner missing private_details"
            assert secret_marker in admin.get(f"/item.php?ref={ref_code}").text, "Admin missing private_details via ?ref="

            g_id = guest.get(f"/item.php?id={sec_id}")
            g_ref = guest.get(f"/item.php?ref={ref_code}")
            s_id = stu1.get(f"/item.php?id={sec_id}")
            s_ref = stu1.get(f"/item.php?ref={ref_code}")
            for label, resp in [("guest?id", g_id), ("guest?ref", g_ref), ("other?id", s_id), ("other?ref", s_ref)]:
                assert resp.status == 200
                assert secret_marker not in resp.text, f"private_details leaked on {label}!"

            self.delete_report_via_http(budi, sec_id)
            return "pending_review, rejected, and private_details (?id= & ?ref=) guards verified"

        def t2_strict_mode_empty_fields_and_404s() -> str:
            budi = self.new_actor("t2_strict")
            budi.login("budi@titiktemu.test", "budi123")
            rid = self.create_report_via_http(
                budi,
                "lost",
                f"{self.run_tag} Strict Empty Optionals",
                event_time="",
                color="",
                brand="",
                private_details="",
                png_upload=False,
            )
            assert budi.get(f"/item.php?id={rid}").status == 200
            self.delete_report_via_http(budi, rid)

            guest = self.new_actor("t2_404")
            assert guest.get("/item.php?id=999999").status == 404
            assert guest.get("/item.php?ref=NOPE-9999").status == 404
            return "MySQL strict-mode empty optional fields + invalid id/ref 404 verified"

        self.run_case(tier, "Unauthenticated redirects to /login.php", t2_unauth_redirects)
        self.run_case(tier, "Student -> /admin/* RBAC block", t2_student_admin_rbac)
        self.run_case(tier, "CSRF rejection & GET /logout.php preservation", t2_csrf_and_get_logout_guard)
        self.run_case(tier, "SVG & spoofed-SVG upload rejection", t2_svg_upload_rejected)
        self.run_case(tier, "IDOR, duplicate/closed claims & closed edit/delete guards", t2_idor_and_claim_state_guards)
        self.run_case(tier, "Public visibility & private_details guards", t2_public_visibility_and_privacy)
        self.run_case(tier, "MySQL strict mode empty optional fields & 404s", t2_strict_mode_empty_fields_and_404s)

    # -----------------------------------------------------------------------
    # TIER 3: Cross-Feature Multi-Actor Workflow
    # -----------------------------------------------------------------------
    def run_tier3(self) -> None:
        tier = "Tier 3"
        print(f"\n=== Running {tier}: Cross-Feature Combinations ===")

        def t3_full_multi_actor_lifecycle() -> str:
            budi = self.new_actor("t3_budi")
            budi.login("budi@titiktemu.test", "budi123")
            siti = self.new_actor("t3_siti")
            siti.login("siti@titiktemu.test", "siti123")
            stu1 = self.new_actor("t3_stu1")
            stu1.login("student@titiktemu.test", "student123")
            admin = self.new_actor("t3_admin")
            admin.login("admin@titiktemu.test", "admin123")

            lost_title = f"{self.run_tag} Laptop Lenovo ThinkPad Hitam"
            found_title = f"{self.run_tag} Temuan Notebook Lenovo Hitam"

            lost_id = self.create_report_via_http(
                budi, "lost", lost_title, category_id="1", location_id="4", color="Hitam", brand="Lenovo", png_upload=False
            )
            self.ensure_report_published(admin, lost_id)

            found_id = self.create_report_via_http(
                siti, "found", found_title, category_id="1", location_id="4", color="Hitam", brand="Lenovo", png_upload=True
            )
            self.ensure_report_published(admin, found_id)

            # Match suggestion visible to budi on dashboard or item page
            budi_dash = budi.get("/dashboard.php")
            budi_lost_item = budi.get(f"/item.php?id={lost_id}")
            budi_found_item = budi.get(f"/item.php?id={found_id}")
            match_seen = (
                found_title in budi_dash.text
                or f"item.php?id={found_id}" in budi_dash.text
                or found_title in budi_lost_item.text
                or f"item.php?id={found_id}" in budi_lost_item.text
                or lost_title in budi_found_item.text
            )
            assert match_seen, "ItemMatcher did not surface matching found item on dashboard or item view"

            # Budi submits claim linking related_lost_report_id
            cg_b = budi.get(f"/claim-create.php?report_id={found_id}")
            assert str(lost_id) in cg_b.text, "Linked lost report option missing on /claim-create.php"
            b_claim_post = budi.post_multipart(
                "/claim-create.php",
                {
                    "_token": extract_csrf(cg_b.text),
                    "report_id": str(found_id),
                    "related_lost_report_id": str(lost_id),
                    "claim_message": f"{self.run_tag} ThinkPad milik saya ada stiker emas di bawah dan serial SN123.",
                },
                [("evidence", "bukti.pdf", "application/pdf", make_valid_pdf_bytes())],
            )
            assert b_claim_post.status == 200 and "/claims.php" in b_claim_post.url

            # Siti (found owner) sees notification evidence on dashboard
            siti_dash = siti.get("/dashboard.php")
            has_notif_ui = (
                "notifications-read.php" in siti_dash.text
                or "nav-notif-badge" in siti_dash.text
            )
            assert has_notif_ui and "notifikasi" in siti_dash.text.lower() and found_title in siti_dash.text, (
                "Found owner dashboard missing active notification UI/badge or found-item notification"
            )

            # Student1 submits competing claim
            cg_s = stu1.get(f"/claim-create.php?report_id={found_id}")
            s_claim_post = stu1.post_multipart(
                "/claim-create.php",
                {
                    "_token": extract_csrf(cg_s.text),
                    "report_id": str(found_id),
                    "claim_message": f"{self.run_tag} Klaim pesaing atas laptop yang ditemukan di Lab 2.",
                },
                [],
            )
            assert s_claim_post.status == 200 and "/claims.php" in s_claim_post.url

            # Admin reviews Budi's claim
            budi_claim_id = self.find_claim_id_for_report(admin, found_id, "Budi", report_title=found_title)
            rev = admin.get(f"/admin/claim-review.php?id={budi_claim_id}")
            assert rev.status == 200
            assert lost_title in rev.text or f"id={lost_id}" in rev.text, "Linked lost report missing on claim-review"
            has_competing_indicator = bool(
                re.search(
                    r"\b1\s+(?:pengajuan\s+)?klaim\b|\bklaim\s+(?:bersaing|pesaing)\b|\bcompeting\b",
                    rev.text,
                    re.IGNORECASE,
                )
            )
            assert has_competing_indicator, (
                "Competing claim indicator/count missing on /admin/claim-review.php"
            )

            # Admin approves Budi's claim -> atomic cascade
            app_resp = admin.post_form(
                "/admin/claim-verify.php",
                {
                    "_token": extract_csrf(rev.text),
                    "claim_id": str(budi_claim_id),
                    "action": "approve",
                    "note": "Cocok dengan laporan kehilangan tertaut & bukti PDF.",
                },
            )
            assert app_resp.status == 200 and "approved" in app_resp.text.lower()

            # Verify statuses: found=returned, lost=resolved, competing claim=rejected
            f_after = admin.get(f"/item.php?id={found_id}")
            l_after = admin.get(f"/item.php?id={lost_id}")
            assert "returned" in f_after.text.lower(), "Found report did not transition to returned"
            assert "resolved" in l_after.text.lower(), "Linked lost report did not transition to resolved"

            stu1_claims = stu1.get("/claims.php")
            competing_rejected = False
            for row in re.findall(r"<article\b[^>]*handover-p2p-card[^>]*>.*?</article>|<tr\b.*?</tr>", stu1_claims.text, re.DOTALL | re.IGNORECASE):
                if found_title in row and "rejected" in row.lower():
                    competing_rejected = True
                    break
            assert competing_rejected, "Competing claim by student1 was not auto-rejected"

            # Verify notifications mark-read on budi dashboard
            budi_dash_after = budi.get("/dashboard.php")
            nf = find_form(budi_dash_after.text, action_contains="notifications-read.php")
            assert nf is not None, "Notification mark-read form missing on dashboard"
            nres = budi.post_form(nf.action or "/notifications-read.php", nf.defaults())
            assert nres.status == 200

            # Status timeline visible on /item.php and /admin/activity.php
            assert "returned" in f_after.text.lower()
            act = admin.get("/admin/activity.php")
            assert act.status == 200 and found_title in act.text, (
                f"Approved report '{found_title}' not recorded on /admin/activity.php"
            )

            return "Lost->Found->Match->CompetingClaims->Approve->AutoReject->Resolved->Notifications->Timeline verified"

        self.run_case(tier, "Full multi-actor lost/found match, claim, approve & cascade", t3_full_multi_actor_lifecycle)

        def t3_p2p_dual_handover_lifecycle() -> str:
            budi = self.new_actor("t3_p2p_budi")
            budi.login("budi@titiktemu.test", "budi123")
            siti = self.new_actor("t3_p2p_siti")
            siti.login("siti@titiktemu.test", "siti123")
            stu1 = self.new_actor("t3_p2p_stu1")
            stu1.login("student@titiktemu.test", "student123")
            admin = self.new_actor("t3_p2p_admin")
            admin.login("admin@titiktemu.test", "admin123")

            home_resp = stu1.get("/")
            assert home_resp.status == 200 and "map.php" not in home_resp.text, "Removed map.php link appeared on landing"
            map_resp = stu1.get("/map.php")
            assert (
                map_resp.status == 404
                or ("#campus-map-app" not in map_resp.text and "campus-map-app" not in map_resp.text)
            ), "Map module UI still active at /map.php"

            lost_title = f"{self.run_tag} Kalkulator P2P Lost"
            lost_id = self.create_report_via_http(
                budi, "lost", lost_title, category_id="1", location_id="4", color="Hitam", brand="Casio", png_upload=False
            )
            self.ensure_report_published(admin, lost_id)

            # Finder sees 'Saya Menemukan Barang Ini' CTA on lost item and submits found_offer
            siti_item = siti.get(f"/item.php?id={lost_id}")
            assert "Saya Menemukan Barang Ini" in siti_item.text, "Found-offer CTA missing on lost item page"
            cg = siti.get(f"/claim-create.php?report_id={lost_id}")
            assert "Konfirmasi Penemuan Barang" in cg.text
            sub = siti.post_multipart(
                "/claim-create.php",
                {
                    "_token": extract_csrf(cg.text),
                    "report_id": str(lost_id),
                    "claim_message": f"{self.run_tag} Saya menemukan kalkulator Casio Anda di dekat meja depan lab.",
                },
                [],
            )
            assert sub.status == 200 and "/claims.php" in sub.url

            # Unrelated bystander cannot view private emails or respond to handover (IDOR check)
            stu1_item = stu1.get(f"/item.php?id={lost_id}")
            assert "budi@titiktemu.test" not in stu1_item.text and "siti@titiktemu.test" not in stu1_item.text

            # Reporter sees Panel Serah Terima Pelapor and claim_id
            budi_item = budi.get(f"/item.php?id={lost_id}")
            assert "Panel Serah Terima Pelapor" in budi_item.text
            hf = find_form(budi_item.text, action_contains="handover-respond.php")
            assert hf is not None, "Reporter handover-respond form missing on item detail"
            claim_id_val = hf.defaults().get("claim_id", "")
            assert claim_id_val.isdigit()

            stu1_forged_item = stu1.get(f"/claims.php")
            stu1.post_form(
                "/handover-respond.php",
                {
                    "_token": extract_csrf(stu1_forged_item.text),
                    "claim_id": claim_id_val,
                    "action": "reporter_accept",
                    "return_to": "/claims.php",
                },
            )
            budi_check_still_pending = budi.get(f"/item.php?id={lost_id}")
            assert "Menunggu Tanggapan" in budi_check_still_pending.text

            # Reporter accepts request -> contacts revealed for both parties
            budi.post_form(
                "/handover-respond.php",
                {
                    "_token": extract_csrf(budi_check_still_pending.text),
                    "claim_id": claim_id_val,
                    "action": "reporter_accept",
                    "note": "Bertemu di lobi lantai 1 jam 13.00.",
                    "return_to": f"/item.php?id={lost_id}#serah-terima",
                },
            )
            budi_ready = budi.get(f"/item.php?id={lost_id}")
            siti_ready = siti.get(f"/item.php?id={lost_id}")
            assert "Siap Serah Terima" in budi_ready.text and "siti@titiktemu.test" in budi_ready.text
            assert "Siap Serah Terima" in siti_ready.text and "budi@titiktemu.test" in siti_ready.text

            # First party confirms handover -> remains handover_pending until partner confirms
            budi.post_form(
                "/handover-respond.php",
                {
                    "_token": extract_csrf(budi_ready.text),
                    "claim_id": claim_id_val,
                    "action": "confirm_handover",
                    "return_to": f"/item.php?id={lost_id}#serah-terima",
                },
            )
            siti_half = siti.get(f"/item.php?id={lost_id}")
            assert re.search(
                r"Pelapor</span>\s*<span[^>]*>\s*(?:<span[^>]*></span>\s*)?Sudah Konfirmasi",
                siti_half.text,
                re.DOTALL,
            ) and "Siap Serah Terima" in siti_half.text

            # Second party confirms -> completes P2P without any admin action
            siti.post_form(
                "/handover-respond.php",
                {
                    "_token": extract_csrf(siti_half.text),
                    "claim_id": claim_id_val,
                    "action": "confirm_handover",
                    "return_to": f"/item.php?id={lost_id}",
                },
            )
            final_item = budi.get(f"/item.php?id={lost_id}")
            assert "chip-resolved" in final_item.text and "Selesai Serah Terima" in final_item.text
            siti_claims = siti.get("/claims.php")
            assert "Selesai Serah Terima" in siti_claims.text
            self.delete_report_via_http(admin, lost_id)
            return "P2P Lost->FoundOffer->ReporterAccept->ContactReveal->MutualConfirmHandover->Resolved + Map 404 verified"

        self.run_case(tier, "P2P mutual student handover on lost item (no admin bottleneck) & map 404", t3_p2p_dual_handover_lifecycle)

    # -----------------------------------------------------------------------
    # TIER 4: Real-World Campus Scenarios
    # -----------------------------------------------------------------------
    def run_tier4(self) -> None:
        tier = "Tier 4"
        print(f"\n=== Running {tier}: Real-World Campus Scenarios ===")

        def t4_wrong_claim_cancellation() -> str:
            siti = self.new_actor("t4_siti")
            siti.login("siti@titiktemu.test", "siti123")
            budi = self.new_actor("t4_budi")
            budi.login("budi@titiktemu.test", "budi123")
            admin = self.new_actor("t4_admin")
            admin.login("admin@titiktemu.test", "admin123")

            title = f"{self.run_tag} Scenario1 Kalkulator Casio"
            fid = self.create_report_via_http(siti, "found", title, png_upload=False)
            self.ensure_report_published(admin, fid)

            cg = budi.get(f"/claim-create.php?report_id={fid}")
            budi.post_multipart(
                "/claim-create.php",
                {
                    "_token": extract_csrf(cg.text),
                    "report_id": str(fid),
                    "claim_message": f"{self.run_tag} Salah klik klaim barang yang mirip punya teman.",
                },
                [],
            )
            assert "claim_pending" in budi.get(f"/item.php?id={fid}").text.lower() or "claim pending" in budi.get(f"/item.php?id={fid}").text.lower()

            claims_html = budi.get("/claims.php").text
            cform = None
            for block in re.findall(r"<article\b[^>]*handover-p2p-card[^>]*>.*?</article>|<tr\b.*?</tr>", claims_html, re.DOTALL | re.IGNORECASE):
                if title in block:
                    cform = find_form(block, action_contains="claim-cancel")
                    if cform:
                        break
            assert cform is not None, "Missing cancel form on /claims.php"
            cres = budi.post_form(cform.action or "/claim-cancel.php", cform.defaults())
            assert cres.status == 200 and "cancelled" in cres.text.lower()

            item_after = budi.get(f"/item.php?id={fid}")
            assert "chip-published" in item_after.text and "chip-claim_pending" not in item_after.text, (
                "Report did not revert to published (chip-published without chip-claim_pending) after cancelling last pending claim"
            )
            self.delete_report_via_http(siti, fid)
            return "Wrong-claim cancellation reverted report claim_pending -> published"

        def t4_master_data_lifecycle() -> str:
            admin = self.new_actor("t4_admin_md")
            admin.login("admin@titiktemu.test", "admin123")
            budi = self.new_actor("t4_budi_md")
            budi.login("budi@titiktemu.test", "budi123")

            cname = f"{self.run_tag} Alat Lab"
            lname = f"{self.run_tag} Gudang Lab"

            cat_p = admin.get("/admin/categories.php")
            c_add = admin.post_form("/admin/categories.php", {"_token": extract_csrf(cat_p.text), "action": "create", "name": cname, "description": "Uji"})
            cat_id = None
            for row in re.findall(r"<tr\b.*?</tr>", c_add.text, re.DOTALL | re.IGNORECASE):
                if cname in row:
                    m = re.search(r'name=["\']id["\']\s+value=["\'](\d+)["\']', row)
                    if m:
                        cat_id = m.group(1)
                        break
            assert cat_id, "Failed to create category"

            # Duplicate category graceful error (no 500)
            c_dup = admin.post_form("/admin/categories.php", {"_token": extract_csrf(c_add.text), "action": "create", "name": cname, "description": "Dup"})
            assert c_dup.alerts["danger"], "Duplicate category did not produce friendly danger alert"

            loc_p = admin.get("/admin/locations.php")
            l_add = admin.post_form("/admin/locations.php", {"_token": extract_csrf(loc_p.text), "action": "create", "name": lname, "building": "Gedung Lab", "description": "Uji"})
            loc_id = None
            for row in re.findall(r"<tr\b.*?</tr>", l_add.text, re.DOTALL | re.IGNORECASE):
                if lname in row:
                    m = re.search(r'name=["\']id["\']\s+value=["\'](\d+)["\']', row)
                    if m:
                        loc_id = m.group(1)
                        break
            assert loc_id, "Failed to create location"

            # Duplicate location graceful error (no 500)
            l_dup = admin.post_form("/admin/locations.php", {"_token": extract_csrf(l_add.text), "action": "create", "name": lname, "building": "Gedung Lab", "description": "Dup"})
            assert l_dup.alerts["danger"], "Duplicate location did not produce friendly danger alert"

            # Create report referencing both -> in-use delete blocked -> delete report -> delete succeeds
            rep_id = self.create_report_via_http(budi, "lost", f"{self.run_tag} Master Ref Item", category_id=cat_id, location_id=loc_id, png_upload=False)
            c_del_blk = admin.post_form("/admin/categories.php", {"_token": extract_csrf(c_dup.text), "action": "delete", "id": cat_id})
            assert c_del_blk.alerts["danger"] and cname in c_del_blk.text, "In-use category delete was not blocked"
            l_del_blk = admin.post_form("/admin/locations.php", {"_token": extract_csrf(l_dup.text), "action": "delete", "id": loc_id})
            assert l_del_blk.alerts["danger"] and lname in l_del_blk.text, "In-use location delete was not blocked"

            self.delete_report_via_http(budi, rep_id)
            c_del_ok = admin.post_form("/admin/categories.php", {"_token": extract_csrf(c_del_blk.text), "action": "delete", "id": cat_id})
            assert cname not in c_del_ok.text, "Category delete failed after removing referencing report"
            l_del_ok = admin.post_form("/admin/locations.php", {"_token": extract_csrf(l_del_blk.text), "action": "delete", "id": loc_id})
            assert lname not in l_del_ok.text, "Location delete failed after removing referencing report"
            return "Category/Location duplicate guard + in-use block + post-cleanup delete verified"

        def t4_user_deactivation_invalidates_session() -> str:
            admin = self.new_actor("t4_admin_usr")
            admin.login("admin@titiktemu.test", "admin123")
            siti = self.new_actor("t4_siti_deact")
            siti.login("siti@titiktemu.test", "siti123")
            assert siti.get("/dashboard.php", follow=False).status == 200

            def find_siti_toggle_form(html_txt: str) -> ParsedForm:
                for row in re.findall(r"<tr\b.*?</tr>", html_txt, re.DOTALL | re.IGNORECASE):
                    if "siti@titiktemu.test" in row:
                        f = find_form(row)
                        if f:
                            return f
                raise AssertionError("Toggle active/inactive form for siti@titiktemu.test not found on /admin/users.php")

            try:
                u_page = admin.get("/admin/users.php")
                tform = find_siti_toggle_form(u_page.text)
                deact_resp = admin.post_form(tform.action or "/admin/users.php", tform.defaults())
                assert deact_resp.status == 200, f"Deactivation returned HTTP {deact_resp.status}"
                siti_deact_row = any(
                    "siti@titiktemu.test" in row and ("NONAKTIF" in row.upper() or "INACTIVE" in row.upper())
                    for row in re.findall(r"<tr\b.*?</tr>", deact_resp.text, re.DOTALL | re.IGNORECASE)
                )
                assert siti_deact_row, "siti@titiktemu.test row did not show NONAKTIF/INACTIVE after deactivation"

                # Siti's existing session cookie MUST be rejected immediately
                siti_next = siti.get("/dashboard.php", follow=False)
                assert siti_next.status == 302 and "/login.php" in siti_next.headers.get("location", ""), (
                    f"Deactivated user kept active session! status={siti_next.status}"
                )

                # Re-login while deactivated MUST fail
                siti_re = self.new_actor("t4_siti_blocked")
                lp = siti_re.get("/login.php")
                bad_login = siti_re.post_form(
                    "/login.php",
                    {"_token": extract_csrf(lp.text), "email": "siti@titiktemu.test", "password": "siti123"},
                )
                assert "/login.php" in bad_login.url and bad_login.alerts["danger"], "Deactivated user allowed to log in"
            finally:
                # Always restore Siti active status
                u_check = admin.get("/admin/users.php")
                for row in re.findall(r"<tr\b.*?</tr>", u_check.text, re.DOTALL | re.IGNORECASE):
                    if "siti@titiktemu.test" in row and ("NONAKTIF" in row.upper() or "INACTIVE" in row.upper()):
                        rform = find_form(row)
                        if rform:
                            admin.post_form(rform.action or "/admin/users.php", rform.defaults())

            # Verify restored login succeeds
            siti_ok = self.new_actor("t4_siti_restored")
            siti_ok.login("siti@titiktemu.test", "siti123")
            return "User deactivation immediately invalidated active cookie & blocked login; reactivation restored access"

        def t4_profile_password_verification() -> str:
            budi = self.new_actor("t4_budi_pwd")
            budi.login("budi@titiktemu.test", "budi123")
            new_pw = "BudiNewPass2026!"

            try:
                pg = budi.get("/profile.php")
                pform = find_form(pg.text, action_contains="profile.php")
                assert pform is not None

                # Wrong current_password rejected
                bad_fields = pform.defaults()
                bad_fields["current_password"] = "wrongpass123"
                bad_fields["new_password"] = new_pw
                bad_fields["new_password_confirmation"] = new_pw
                bad_resp = budi.post_form("/profile.php", bad_fields)
                assert bad_resp.alerts["danger"], "Wrong current_password was not rejected on /profile.php"

                # Valid current_password + confirmation succeeds
                good_fields = pform.defaults()
                good_fields["_token"] = extract_csrf(bad_resp.text, "profile.php")
                good_fields["current_password"] = "budi123"
                good_fields["new_password"] = new_pw
                good_fields["new_password_confirmation"] = new_pw
                good_resp = budi.post_form("/profile.php", good_fields)
                assert good_resp.alerts["success"], f"Valid password change failed: {good_resp.alerts}"

                # Authenticate with new password
                budi2 = self.new_actor("t4_budi_newpw")
                budi2.login("budi@titiktemu.test", new_pw)
            finally:
                # Restore original password budi123
                checker = self.new_actor("t4_budi_restore")
                try:
                    checker.login("budi@titiktemu.test", new_pw)
                    pg_r = checker.get("/profile.php")
                    rf = find_form(pg_r.text, action_contains="profile.php")
                    if rf:
                        rfields = rf.defaults()
                        rfields["current_password"] = new_pw
                        rfields["new_password"] = "budi123"
                        rfields["new_password_confirmation"] = "budi123"
                        checker.post_form("/profile.php", rfields)
                except AssertionError:
                    pass

            return "Profile current_password rejection, password rotation & login verification succeeded"

        self.run_case(tier, "Scenario 1: Wrong-claim cancellation reverts to published", t4_wrong_claim_cancellation)
        self.run_case(tier, "Scenario 2: Category & Location lifecycle + duplicate/in-use guards", t4_master_data_lifecycle)
        self.run_case(tier, "Scenario 3: User deactivation invalidates active session cookie", t4_user_deactivation_invalidates_session)
        self.run_case(tier, "Scenario 4: Profile current_password verification & rotation", t4_profile_password_verification)


# ---------------------------------------------------------------------------
# Self-Test Harness (In-Process Mock Server for Harness Primitives Only)
# ---------------------------------------------------------------------------

def run_self_test() -> int:
    print("Running tests/e2e/run_e2e.py --self-test (harness primitives verification)...")
    expected_png = make_valid_png_bytes()
    expected_pdf = make_valid_pdf_bytes()
    expected_svg = make_malicious_svg_bytes()
    assert expected_png.startswith(b"\x89PNG\r\n\x1a\n")
    assert expected_pdf.startswith(b"%PDF-1.4") and b"%%EOF" in expected_pdf
    assert b"<svg" in expected_svg and b"<script>" in expected_svg

    captured: dict[str, Any] = {"uploads": []}

    class SelfTestHandler(http.server.BaseHTTPRequestHandler):
        def log_message(self, format: str, *args: Any) -> None:
            return

        def do_GET(self) -> None:
            cookie_hdr = self.headers.get("Cookie", "")
            if self.path == "/form":
                html = (
                    '<!doctype html><html><body>'
                    '<form action="/submit" method="POST" enctype="multipart/form-data">'
                    '<input type="hidden" name="_token" value="tok_alpha_123">'
                    '<input type="hidden" name="claim_id" value="42">'
                    '<select name="category_id"><option value="1" selected>Cat1</option></select>'
                    '<textarea name="note">initial</textarea>'
                    '</form></body></html>'
                ).encode("utf-8")
                self.send_response(200)
                self.send_header("Set-Cookie", "PHPSESSID=sess_initial; Path=/; HttpOnly")
                self.send_header("Content-Type", "text/html; charset=utf-8")
                self.end_headers()
                self.wfile.write(html)
            elif self.path == "/done":
                self.send_response(200)
                self.send_header("Content-Type", "text/html; charset=utf-8")
                self.end_headers()
                ok = "PHPSESSID=sess_rotated" in cookie_hdr
                body = (
                    '<div class="alert alert-success">Rotated OK</div>' if ok else '<div class="alert alert-danger">No Cookie</div>'
                )
                self.wfile.write(body.encode("utf-8"))
            else:
                self.send_response(404)
                self.end_headers()

        def do_POST(self) -> None:
            length = int(self.headers.get("Content-Length", "0"))
            raw = self.rfile.read(length)
            if self.path == "/submit":
                captured["uploads"].append(raw)
                self.send_response(302)
                self.send_header("Set-Cookie", "PHPSESSID=sess_rotated; Path=/; HttpOnly")
                self.send_header("Location", "/done")
                self.end_headers()
            else:
                self.send_response(404)
                self.end_headers()

    server = http.server.ThreadingHTTPServer(("127.0.0.1", 0), SelfTestHandler)
    port = server.server_address[1]
    thread = threading.Thread(target=server.serve_forever, daemon=True)
    thread.start()

    scratch_root = Path(os.environ.get("LOCALAPPDATA", tempfile.gettempdir()))
    # Keep temp dir clean under appDataDir/scratch/teamwork_tmp or fallback
    gemini_tmp = Path(r"C:\Users\fadhl\.gemini\antigravity\scratch\teamwork_tmp\selftest_run_e2e")
    if gemini_tmp.parent.parent.exists():
        tmp_dir = gemini_tmp
        tmp_dir.mkdir(parents=True, exist_ok=True)
    else:
        tmp_dir = Path(tempfile.mkdtemp(prefix="tt_e2e_selftest_"))

    try:
        actor = HttpActor("selftest", f"http://127.0.0.1:{port}")
        page = actor.get("/form")
        assert page.status == 200
        assert actor.cookie_value("PHPSESSID") == "sess_initial"
        form = find_form(page.text, "/submit")
        assert form is not None and form.csrf_token() == "tok_alpha_123"
        defs = form.defaults()
        assert defs["claim_id"] == "42" and defs["category_id"] == "1" and defs["note"] == "initial"

        resp = actor.post_multipart(
            "/submit",
            defs,
            [
                ("images[]", "test.png", "image/png", expected_png),
                ("evidence", "ev.pdf", "application/pdf", expected_pdf),
                ("evil", "xss.svg", "image/svg+xml", expected_svg),
            ],
            follow=True,
        )
        assert resp.status == 200 and "/done" in resp.url
        assert actor.cookie_value("PHPSESSID") == "sess_rotated"
        assert resp.alerts["success"] == ["Rotated OK"]
        raw_upload = captured["uploads"][0]
        assert expected_png in raw_upload and expected_pdf in raw_upload and expected_svg in raw_upload

        # Verify AppLogMonitor byte-offset delta detection
        log_file = tmp_dir / "test_app.log"
        log_file.write_text("[01-Jan-2026 00:00:00 UTC] PHP Warning: old historical line\n", encoding="utf-8")
        mon = AppLogMonitor(log_file)
        ok_before, lines_before, _ = mon.check()
        assert ok_before and not lines_before, "Historical log line before start_offset should be ignored"

        with log_file.open("a", encoding="utf-8") as fh:
            fh.write("[26-Nov-2026 09:00:00 UTC] PHP Notice: Undefined index foo in bar.php on line 10\n")
        ok_after, lines_after, delta_bytes = mon.check()
        assert not ok_after and len(lines_after) == 1 and delta_bytes > 0, "New PHP Notice should fail delta check"

        print("  [PASS] FormParser, CookieJar rotation across 302, PNG/PDF/SVG multipart, and AppLogMonitor delta verified.")
        return 0
    finally:
        server.shutdown()
        server.server_close()
        shutil.rmtree(tmp_dir, ignore_errors=True)


# ---------------------------------------------------------------------------
# Entrypoint
# ---------------------------------------------------------------------------

def resolve_php_bin(cli_php: str | None) -> str:
    if cli_php:
        return cli_php
    on_path = shutil.which("php")
    if on_path:
        return on_path
    return DEFAULT_LARAGON_PHP


def run_reseed(php_bin: str) -> None:
    seed_script = PROJECT_ROOT / "scripts" / "seed_demo.php"
    if not Path(php_bin).exists() and shutil.which(php_bin) is None:
        raise RuntimeError(f"PHP binary not found: {php_bin}")
    proc = subprocess.run([php_bin, str(seed_script)], cwd=str(PROJECT_ROOT), capture_output=True, text=True)
    if proc.returncode != 0:
        raise RuntimeError(f"seed_demo.php failed (exit {proc.returncode}):\n{proc.stdout}\n{proc.stderr}")
    print("[Reseed] Database reset via scripts/seed_demo.php succeeded.")


def main() -> int:
    parser = argparse.ArgumentParser(description="TitikTemu Opaque-Box 4-Tier HTTP E2E Suite")
    parser.add_argument("--base-url", default=DEFAULT_BASE_URL, help="Target server base URL (default: http://127.0.0.1:8000)")
    parser.add_argument("--tier", choices=["all", "1", "2", "3", "4"], default="all", help="Tier to execute (default: all)")
    parser.add_argument("--log-path", default=str(DEFAULT_LOG_PATH), help="Path to storage/logs/app.log")
    parser.add_argument("--report-json", default="", help="Optional path to write JSON test report")
    parser.add_argument("--reseed", action="store_true", help="Run scripts/seed_demo.php before executing live tests")
    parser.add_argument("--php-bin", default="", help="Path to PHP 8.3 CLI binary for --reseed")
    parser.add_argument("--self-test", action="store_true", help="Run internal harness primitive tests against mock http.server")
    args = parser.parse_args()

    if args.self_test:
        return run_self_test()

    if args.reseed:
        try:
            run_reseed(resolve_php_bin(args.php_bin or None))
        except Exception as exc:
            print(f"[ERROR] {exc}", file=sys.stderr)
            return 2

    # Reachability pre-flight
    probe = HttpActor("preflight", args.base_url)
    try:
        r0 = probe.get("/")
        if r0.status >= 500:
            print(f"[ERROR] Server returned HTTP {r0.status} on /", file=sys.stderr)
            return 2
    except Exception as exc:
        print(f"[ERROR] Target server {args.base_url} unreachable: {exc}", file=sys.stderr)
        return 2

    log_path = Path(args.log_path)
    if not log_path.is_absolute():
        log_path = PROJECT_ROOT / log_path
    monitor = AppLogMonitor(log_path)

    runner = E2ERunner(args.base_url)
    if args.tier in ("all", "1"):
        runner.run_tier1()
    if args.tier in ("all", "2"):
        runner.run_tier2()
    if args.tier in ("all", "3"):
        runner.run_tier3()
    if args.tier in ("all", "4"):
        runner.run_tier4()

    log_ok, log_errors, delta_bytes = monitor.check()
    passed_count = sum(1 for r in runner.results if r.passed)
    failed_count = sum(1 for r in runner.results if not r.passed)

    print("\n=== E2E Summary ===")
    print(f"Passed: {passed_count} | Failed: {failed_count} | AppLog delta bytes: {delta_bytes} | AppLog errors: {len(log_errors)}")
    if not log_ok:
        print("New app.log errors detected:")
        for line in log_errors[:20]:
            print(f"  - {line}")

    if args.report_json:
        report_path = Path(args.report_json)
        report_path.parent.mkdir(parents=True, exist_ok=True)
        payload = {
            "base_url": args.base_url,
            "tier": args.tier,
            "passed": failed_count == 0 and log_ok,
            "passed_count": passed_count,
            "failed_count": failed_count,
            "app_log": {
                "path": str(log_path),
                "ok": log_ok,
                "delta_bytes": delta_bytes,
                "errors": log_errors,
            },
            "results": [
                {
                    "tier": r.tier,
                    "name": r.name,
                    "passed": r.passed,
                    "duration_ms": round(r.duration_ms, 2),
                    "detail": r.detail,
                }
                for r in runner.results
            ],
        }
        report_path.write_text(json.dumps(payload, indent=2), encoding="utf-8")

    return 0 if (failed_count == 0 and log_ok) else 1


if __name__ == "__main__":
    sys.exit(main())
