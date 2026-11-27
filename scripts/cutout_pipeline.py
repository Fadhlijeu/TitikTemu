"""
Real-object neural alpha-matting, editorial color grading & risograph halftone pipeline for TitikTemu.
Converts genuine studio photographs into smooth anti-aliased transparent RGBA PNG cutouts
with warm dusk rim lighting & unified film contrast, plus the Mount Bromo halftone horizon.
"""
from __future__ import annotations

import pathlib
from typing import Any

import cv2
import numpy as np
from PIL import Image, ImageDraw, ImageOps
from rembg import new_session, remove

RAW_DIR = pathlib.Path("public/assets/images/raw")
OUT_DIR = pathlib.Path("public/assets/images/cutouts")
COLLAGE_DIR = pathlib.Path("public/assets/images/collage")
OUT_DIR.mkdir(parents=True, exist_ok=True)
COLLAGE_DIR.mkdir(parents=True, exist_ok=True)

_REMBG_SESSION: Any = None


def get_session() -> Any:
    global _REMBG_SESSION
    if _REMBG_SESSION is None:
        _REMBG_SESSION = new_session("u2net")
    return _REMBG_SESSION


def apply_s_curve(rgb_f: np.ndarray, strength: float = 0.24) -> np.ndarray:
    """Smooth photographic contrast S-curve preserving shadow detail & highlight roll-off."""
    x = np.clip(rgb_f / 255.0, 0.0, 1.0)
    s = x * x * (3.0 - 2.0 * x)
    out = x * (1.0 - strength) + s * strength
    return np.clip(out * 255.0, 0.0, 255.0)


def decontaminate_edges(rgba: np.ndarray) -> np.ndarray:
    """
    Replace fringe background bleed on semi-transparent boundary pixels with
    nearby opaque interior pixels, eliminating white/grey halos smoothly.
    """
    rgb = rgba[:, :, :3].astype(np.float32)
    alpha = rgba[:, :, 3].astype(np.float32) / 255.0

    # Smooth alpha slightly with anti-aliased edge tighten
    alpha_soft = cv2.GaussianBlur(alpha, (3, 3), 0.75)
    alpha = np.where((alpha > 0.04) & (alpha < 0.98), np.clip((alpha_soft - 0.08) / 0.88, 0.0, 1.0), alpha)

    core = alpha > 0.88
    dilated_core = cv2.dilate(core.astype(np.uint8), cv2.getStructuringElement(cv2.MORPH_ELLIPSE, (7, 7))) > 0

    # Nearest interior RGB fallback via blur propagation
    interior_rgb = np.where(core[:, :, None], rgb, 0.0)
    interior_w = core.astype(np.float32)
    num = cv2.GaussianBlur(interior_rgb, (15, 15), 4.5)
    den = np.maximum(cv2.GaussianBlur(interior_w, (15, 15), 4.5)[:, :, None], 1e-4)
    propagated = np.clip(num / den, 0.0, 255.0)

    boundary = (alpha > 0.02) & (alpha < 0.88) & dilated_core
    rgb_clean = np.where(boundary[:, :, None], rgb * 0.25 + propagated * 0.75, rgb)

    out = rgba.copy()
    out[:, :, :3] = np.clip(rgb_clean, 0, 255).astype(np.uint8)
    out[:, :, 3] = np.clip(alpha * 255.0, 0, 255).astype(np.uint8)
    return out


def grade_and_highlight_object(
    rgba: np.ndarray,
    *,
    warmth: float = 1.0,
    exposure: float = 1.0,
    vibrance: float = 1.15,
    rim_strength: float = 0.28,
    light_side: str = "right",
) -> np.ndarray:
    """
    Editorial color grading matching TitikTemu's twilight horizon:
    - Shadow depth retention + gentle S-curve film roll-off
    - Directional falloff & key-light facing center text `titiktemu`
      (light_side='right' for left-side objects; 'left' for right-side objects)
    - Cool midnight-cobalt shadow tint paired with golden sunset highlight kiss
    - Directional backlit rim glow along silhouette facing `titiktemu`
    - Crisp detail unsharp mask
    """
    rgb_f = rgba[:, :, :3].astype(np.float32) * exposure
    alpha = rgba[:, :, 3].astype(np.float32) / 255.0

    # Mild auto-levels stretch within 1.5..99th opaque percentile
    fg_px = alpha > 0.6
    if np.any(fg_px):
        lum_fg = 0.299 * rgb_f[:, :, 0] + 0.587 * rgb_f[:, :, 1] + 0.114 * rgb_f[:, :, 2]
        lo = float(np.percentile(lum_fg[fg_px], 1.5))
        hi = float(np.percentile(lum_fg[fg_px], 99.0))
        if hi - lo > 40.0 and lo > 8.0:
            scale = 242.0 / max(hi - lo * 0.65, 1.0)
            rgb_f = (rgb_f - lo * 0.65) * min(scale, 1.25)

    rgb_f = apply_s_curve(rgb_f, strength=0.22)

    # Rich vibrance boost in Lab color space
    bgr_u8 = np.clip(rgb_f[:, :, ::-1], 0, 255).astype(np.uint8)
    lab = cv2.cvtColor(bgr_u8, cv2.COLOR_BGR2LAB).astype(np.float32)
    lab[:, :, 1] = 128.0 + (lab[:, :, 1] - 128.0) * vibrance
    lab[:, :, 2] = 128.0 + (lab[:, :, 2] - 128.0) * vibrance
    rgb_f = cv2.cvtColor(np.clip(lab, 0, 255).astype(np.uint8), cv2.COLOR_LAB2RGB).astype(np.float32)

    # Directional lighting toward `titiktemu` center wordmark
    h, w = alpha.shape
    xs_fg = np.where(alpha.max(axis=0) > 0.15)[0]
    x0, x1 = (int(xs_fg[0]), int(xs_fg[-1])) if len(xs_fg) else (0, w - 1)
    span_x = max(1, x1 - x0)
    xx = np.clip((np.arange(w, dtype=np.float32)[None, :] - x0) / span_x, 0.0, 1.0)

    if light_side == "left":
        dir_factor = 1.0 - xx  # 1 at left edge (facing titiktemu), 0 at outer right
        light_vec_x = -0.82
    elif light_side == "right":
        dir_factor = xx        # 1 at right edge (facing titiktemu), 0 at outer left
        light_vec_x = 0.82
    else:
        dir_factor = np.full((1, w), 0.5, dtype=np.float32)
        light_vec_x = 0.72

    # Smooth illumination falloff: facing side boosted & warmed, away side sculpted into depth shadow
    gain = (0.84 + 0.32 * dir_factor)[:, :, None]
    rgb_f = rgb_f * gain + (dir_factor[:, :, None] * np.array([12.0 * warmth, 6.5 * warmth, -2.5], dtype=np.float32))
    rgb_f += ((1.0 - dir_factor)[:, :, None] * np.array([-4.0, -1.0, 8.0], dtype=np.float32))

    # Split toning: cool cobalt deep shadows + warm sunset highlights
    lum = (0.299 * rgb_f[:, :, 0] + 0.587 * rgb_f[:, :, 1] + 0.114 * rgb_f[:, :, 2]) / 255.0
    shad_w = np.clip((0.42 - lum) / 0.42, 0.0, 1.0)[:, :, None]
    high_w = np.clip((lum - 0.48) / 0.52, 0.0, 1.0)[:, :, None]
    rgb_f += shad_w * np.array([-3.0, -1.0, 7.5], dtype=np.float32)
    rgb_f += high_w * np.array([9.0 * warmth, 4.0 * warmth, -6.0 * warmth], dtype=np.float32)

    # Directional golden specular rim light on contour edge facing `titiktemu`
    if rim_strength > 0:
        inner = cv2.erode((alpha > 0.5).astype(np.uint8), np.ones((7, 7), np.uint8), iterations=1).astype(np.float32)
        rim_band = np.clip(alpha - cv2.GaussianBlur(inner, (9, 9), 2.8), 0.0, 1.0)
        gy, gx = np.gradient(alpha)
        # Normal points out (-gx, -gy); dot with vector toward light center (light_vec_x, -0.35)
        dot_light = (-gx * light_vec_x + gy * 0.35)
        light_facing = np.clip(dot_light * 2.0 + 0.08, 0.0, 1.0) * (0.35 + 0.65 * dir_factor)
        rim_mask = cv2.GaussianBlur(rim_band * light_facing, (5, 5), 1.4)[:, :, None]
        rim_col = np.array([255.0, 228.0, 158.0], dtype=np.float32)
        rgb_f = rgb_f * (1.0 - rim_mask * rim_strength) + (255.0 - (255.0 - rgb_f) * (1.0 - rim_col / 255.0)) * (rim_mask * rim_strength)

    # Subtle micro-sharpening (unsharp mask)
    blur = cv2.GaussianBlur(rgb_f, (0, 0), 1.15)
    rgb_sharp = rgb_f + 0.28 * (rgb_f - blur)

    out = np.zeros_like(rgba)
    out[:, :, :3] = np.clip(rgb_sharp, 0, 255).astype(np.uint8)
    out[:, :, 3] = rgba[:, :, 3]
    return out


def process_cutout(
    src_path: pathlib.Path,
    dst_path: pathlib.Path,
    *,
    crop_box: tuple[float, float, float, float] | None = None,
    rotate_deg: float = 0.0,
    flip_x: bool = False,
    flush_left: bool = False,
    flush_right: bool = False,
    light_side: str = "right",
    max_dim: int = 760,
    warmth: float = 1.0,
    exposure: float = 1.0,
    vibrance: float = 1.16,
    rim_strength: float = 0.32,
    alpha_erode: int = 5,
    mode: str = "rembg",
    clear_enclosed_white: bool = False,
    clear_headband_cavity: bool = False,
    clear_pale_shadow: bool = False,
) -> tuple[int, int]:
    if mode == "psd_pixel":
        from psd_tools import PSDImage
        psd = PSDImage.open(src_path)
        pix_layers = [l for l in psd if l.kind == "pixel" and l.visible]
        layer = pix_layers[0] if pix_layers else psd[-1]
        im = layer.composite().convert("RGBA")
    else:
        im = ImageOps.exif_transpose(Image.open(src_path)).convert("RGBA")

    if crop_box is not None:
        w0, h0 = im.size
        im = im.crop((int(w0 * crop_box[0]), int(h0 * crop_box[1]), int(w0 * crop_box[2]), int(h0 * crop_box[3])))
    if flip_x:
        im = ImageOps.mirror(im)
    if rotate_deg:
        im = im.rotate(rotate_deg, resample=Image.Resampling.BICUBIC, expand=True)

    if max(im.size) > max(1200, max_dim):
        im.thumbnail((max(1200, max_dim), max(1200, max_dim)), Image.Resampling.LANCZOS)

    if mode == "rgba_existing" or mode == "psd_pixel":
        arr = np.array(im, dtype=np.uint8)
    elif mode == "hand_sleeve":
        # Preserve bright white knit sleeve connected at far-left edge against mid-grey backdrop (~205 lum)
        cut = remove(im, session=get_session(), alpha_matting=True, alpha_matting_foreground_threshold=238, alpha_matting_background_threshold=18, alpha_matting_erode_size=3, post_process_mask=True)
        arr = np.array(cut, dtype=np.uint8)
        rgb = np.array(im.convert("RGB"), dtype=np.float32)
        bg_sample = rgb[:40, -120:].mean(axis=(0, 1))
        h_s, w_s = rgb.shape[:2]
        lum_bg = float(bg_sample.mean())
        lum_px = rgb.mean(axis=2)
        sat_px = rgb.max(axis=2) - rgb.min(axis=2)
        xx_s = np.linspace(0.0, 1.0, w_s, dtype=np.float32)[None, :]
        yy_s = np.linspace(0.0, 1.0, h_s, dtype=np.float32)[:, None]
        sleeve_candidate = (xx_s < 0.30) & (yy_s > 0.34) & ((lum_px > lum_bg + 12.0) | (sat_px > 18.0))
        sleeve_mask = cv2.morphologyEx(sleeve_candidate.astype(np.uint8) * 255, cv2.MORPH_CLOSE, np.ones((15, 15), np.uint8))
        num_l, labels, stats, _ = cv2.connectedComponentsWithStats((sleeve_mask > 0).astype(np.uint8), connectivity=8)
        target_lbl = labels[h_s - 4, 4]
        if target_lbl > 0:
            sleeve_clean = cv2.GaussianBlur((labels == target_lbl).astype(np.float32) * 255.0, (5, 5), 1.0)
            arr[:, :, 3] = np.maximum(arr[:, :, 3], np.clip(sleeve_clean, 0, 255).astype(np.uint8))
    elif mode == "macbook_clean":
        # Clean isolated studio laptop silhouette (fills glossy display contrast cleanly via GrabCut + floodfill)
        bgr = cv2.cvtColor(np.array(im.convert("RGB")), cv2.COLOR_RGB2BGR)
        h, w = bgr.shape[:2]
        gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY).astype(np.float32)
        sat = cv2.cvtColor(bgr, cv2.COLOR_BGR2HSV)[:, :, 1].astype(np.float32)
        # Try darkroom floodfill for macbook_2015 / neutral studio for other laptops
        if np.median(gray[:10, :]) < 55:
            # Dark backdrop laptop (macbook_2015/gold): keep laptop + fill straight display lid gap
            bg = ((gray < 42) & (sat < 88)).astype(np.uint8) * 255
            ff = np.zeros((h + 2, w + 2), np.uint8)
            for sx, sy in [(x, 0) for x in range(0, w, 8)] + [(x, h - 1) for x in range(0, w, 8)] + [(0, y) for y in range(0, h, 8)] + [(w - 1, y) for y in range(0, h, 8)]:
                if bg[sy, sx] == 255:
                    cv2.floodFill(bg, ff, (sx, sy), 128)
            fg = (bg != 128).astype(np.uint8) * 255
            fg = cv2.morphologyEx(fg, cv2.MORPH_CLOSE, np.ones((9, 9), np.uint8))
            fg = cv2.erode(fg, np.ones((2, 2), np.uint8), iterations=1)
            alpha = cv2.GaussianBlur(fg.astype(np.float32), (3, 3), 0.7)
            arr = cv2.cvtColor(bgr, cv2.COLOR_BGR2RGBA)
            arr[:, :, 3] = np.clip(alpha, 0, 255).astype(np.uint8)
        else:
            cut = remove(im, session=get_session(), alpha_matting=True, alpha_matting_foreground_threshold=235, alpha_matting_background_threshold=18, alpha_matting_erode_size=5, post_process_mask=True)
            arr = np.array(cut, dtype=np.uint8)
    elif mode == "iphone_bezel_rect":
        bgr = cv2.cvtColor(np.array(im.convert("RGB")), cv2.COLOR_RGB2BGR)
        h, w = bgr.shape[:2]
        gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY)
        edges = cv2.Canny(cv2.GaussianBlur(gray, (5, 5), 1.0), 22, 75)
        col_energy = edges[int(h * 0.10) : int(h * 0.90), :].sum(axis=0)
        row_energy = edges[:, int(w * 0.22) : int(w * 0.78)].sum(axis=1)
        # Scan symmetrically from outer left/right edges inward to lock onto thin aluminum outer rails
        c_thresh = max(1.0, col_energy.max() * 0.14)
        r_thresh = max(1.0, row_energy.max() * 0.14)
        xs = np.where(col_energy > c_thresh)[0]
        ys = np.where(row_energy > r_thresh)[0]
        x0 = max(2, int(xs[0])) if len(xs) else int(w * 0.20)
        x1 = min(w - 2, int(xs[-1])) if len(xs) else int(w * 0.80)
        y0 = max(2, int(ys[0])) if len(ys) else int(h * 0.04)
        y1 = min(h - 2, int(ys[-1])) if len(ys) else int(h * 0.96)
        # Enforce exact iPhone 13 Pro body aspect (~0.49 w/h) centered on found chassis if slightly skewed
        expected_w = int((y1 - y0) * 0.49)
        if (x1 - x0) < expected_w * 0.88:
            cx = (x0 + x1) // 2
            x0 = max(2, cx - expected_w // 2)
            x1 = min(w - 2, cx + expected_w // 2)
        rad = max(22, int((x1 - x0) * 0.145))
        mask_pil = Image.new("L", (w, h), 0)
        draw = ImageDraw.Draw(mask_pil)
        draw.rounded_rectangle([x0, y0, x1, y1], radius=rad, fill=255)
        alpha = cv2.GaussianBlur(np.array(mask_pil, dtype=np.float32), (3, 3), 0.65)
        arr = cv2.cvtColor(bgr, cv2.COLOR_BGR2RGBA)
        arr[:, :, 3] = np.clip(alpha, 0, 255).astype(np.uint8)
    elif mode == "grabcut_rect":
        bgr = cv2.cvtColor(np.array(im.convert("RGB")), cv2.COLOR_RGB2BGR)
        h, w = bgr.shape[:2]
        ring = max(6, int(min(h, w) * 0.03))
        lab = cv2.cvtColor(bgr, cv2.COLOR_BGR2LAB).astype(np.float32)
        border = np.concatenate(
            [lab[:ring].reshape(-1, 3), lab[-ring:].reshape(-1, 3), lab[:, :ring].reshape(-1, 3), lab[:, -ring:].reshape(-1, 3)],
            axis=0,
        )
        samples = border[np.linspace(0, len(border) - 1, 32, dtype=int)]
        dist = np.linalg.norm(lab.reshape(-1, 3)[:, None, :] - samples[None, :, :], axis=2).min(axis=1).reshape(h, w)
        mask = np.full((h, w), cv2.GC_PR_FGD, dtype=np.uint8)
        mask[:ring, :] = cv2.GC_BGD
        mask[-ring:, :] = cv2.GC_BGD
        mask[:, :ring] = cv2.GC_BGD
        mask[:, -ring:] = cv2.GC_BGD
        mask[dist < 10.0] = cv2.GC_BGD
        mask[(dist >= 10.0) & (dist < 18.0)] = cv2.GC_PR_BGD
        mask[ring:-ring, ring:-ring] = np.where(dist[ring:-ring, ring:-ring] > 20.0, cv2.GC_FGD, mask[ring:-ring, ring:-ring])
        bgd, fgd = np.zeros((1, 65), np.float64), np.zeros((1, 65), np.float64)
        cv2.grabCut(bgr, mask, None, bgd, fgd, 7, cv2.GC_INIT_WITH_MASK)
        fg = np.where((mask == cv2.GC_FGD) | (mask == cv2.GC_PR_FGD), 255, 0).astype(np.uint8)
        fg = cv2.morphologyEx(fg, cv2.MORPH_CLOSE, np.ones((7, 7), np.uint8))
        fg = cv2.erode(fg, np.ones((2, 2), np.uint8), iterations=1)
        alpha = cv2.GaussianBlur(fg.astype(np.float32), (3, 3), 0.7)
        arr = cv2.cvtColor(bgr, cv2.COLOR_BGR2RGBA)
        arr[:, :, 3] = np.clip(alpha, 0, 255).astype(np.uint8)
    else:
        cut = remove(
            im,
            session=get_session(),
            alpha_matting=True,
            alpha_matting_foreground_threshold=245,
            alpha_matting_background_threshold=22,
            alpha_matting_erode_size=alpha_erode,
            post_process_mask=True,
        )
        arr = np.array(cut, dtype=np.uint8)

    if clear_enclosed_white:
        pure_white = (arr[:, :, 0] > 236) & (arr[:, :, 1] > 236) & (arr[:, :, 2] > 236)
        arr[pure_white, 3] = 0

    if clear_pale_shadow:
        # Remove neutral bright/grey soft studio drop shadows from semi-opaque outer edges
        rgb_u = arr[:, :, :3].astype(np.float32)
        ch_spread = rgb_u.max(axis=2) - rgb_u.min(axis=2)
        lum_u = rgb_u.mean(axis=2)
        pale_neutral = (lum_u > 195.0) & (ch_spread < 16.0) & (arr[:, :, 3] < 245)
        arr[pale_neutral, 3] = 0

    if clear_headband_cavity:
        # Remove inner enclosed studio backdrop trapped inside headphone headband arch
        bgr_c = arr[:, :, :3][:, :, ::-1]
        h, w = bgr_c.shape[:2]
        seed_patch = cv2.cvtColor(bgr_c[int(h * 0.20) : int(h * 0.34), int(w * 0.38) : int(w * 0.62)], cv2.COLOR_BGR2LAB).astype(np.float32)
        mean_bg = seed_patch.reshape(-1, 3).mean(axis=0)
        lab_full = cv2.cvtColor(bgr_c, cv2.COLOR_BGR2LAB).astype(np.float32)
        hsv_full = cv2.cvtColor(bgr_c, cv2.COLOR_BGR2HSV).astype(np.float32)
        d_bg = np.linalg.norm(lab_full - mean_bg[None, None, :], axis=2)
        # For warm/light headphones: clean flat near-white enclosed studio gap without hurting creamy leather
        lum_c = bgr_c.mean(axis=2)
        sat_c = hsv_full[:, :, 1]
        is_flat_white_hole = ((d_bg < 22.0) | ((lum_c > 242.0) & (sat_c < 14.0))) & (arr[:, :, 3] > 10)
        hole = is_flat_white_hole.astype(np.uint8) * 255
        ff = np.zeros((h + 2, w + 2), np.uint8)
        for sx, sy in [(int(w * 0.48), int(h * 0.28)), (int(w * 0.50), int(h * 0.36))]:
            if hole[sy, sx] == 255:
                cv2.floodFill(hole, ff, (sx, sy), 128)
        clean_cavity = (hole == 128)
        arr[clean_cavity, 3] = 0

    # Keep only meaningful contiguous components (drop stray speckles < 2.5% area)
    bin_mask = (arr[:, :, 3] > 32).astype(np.uint8)
    num_l, labels, stats, _ = cv2.connectedComponentsWithStats(bin_mask, connectivity=8)
    if num_l > 1:
        areas = [(i, stats[i, cv2.CC_STAT_AREA]) for i in range(1, num_l)]
        areas.sort(key=lambda x: x[1], reverse=True)
        min_area = max(350, int(areas[0][1] * 0.03))
        keep_ids = [idx for idx, area in areas if area >= min_area] or [areas[0][0]]
        keep_mask = np.isin(labels, keep_ids)
        arr[~keep_mask, 3] = 0

    arr = decontaminate_edges(arr)
    arr = grade_and_highlight_object(
        arr,
        warmth=warmth,
        exposure=exposure,
        vibrance=vibrance,
        rim_strength=rim_strength,
        light_side=light_side,
    )

    pil = Image.fromarray(arr, mode="RGBA")
    bbox = pil.getbbox()
    if bbox:
        pad = 10
        x0, y0, x1, y1 = bbox
        x_left = 0 if flush_left else max(0, x0 - pad)
        x_right = pil.width if flush_right else min(pil.width, x1 + pad)
        pil = pil.crop((x_left, max(0, y0 - pad), x_right, min(pil.height, y1 + pad)))

    if max(pil.size) > max_dim:
        pil.thumbnail((max_dim, max_dim), Image.Resampling.LANCZOS)

    pil.save(dst_path, "PNG", optimize=True)
    return pil.size


def build_bromo_halftone_horizon(src_path: pathlib.Path, dst_path: pathlib.Path) -> tuple[int, int]:
    """
    Segment the true jagged skyline of Mount Bromo from its panorama photo, keep sky
    100% transparent above the smoothed ridgeline, and grade slopes from teal-cyan
    shadow (left) to golden amber sunset glow (right) with diagonal risograph halftones.
    """
    # Build ultra-smooth skyline via Lab saturation + vertical gradient contour
    bgr = cv2.imread(str(src_path), cv2.IMREAD_COLOR)
    if bgr is None:
        raise FileNotFoundError(src_path)

    # Crop lush volcanic Mount Batok & Tengger crater cones cleanly (away from edge sky hazes)
    h0, w0 = bgr.shape[:2]
    bgr = bgr[int(h0 * 0.14) : int(h0 * 0.94), int(w0 * 0.44) : int(w0 * 0.95)]

    target_w = 1800
    h1, w1 = bgr.shape[:2]
    target_h = int(h1 * (target_w / w1))
    bgr = cv2.resize(bgr, (target_w, target_h), interpolation=cv2.INTER_AREA)

    pil_in = Image.fromarray(cv2.cvtColor(bgr, cv2.COLOR_BGR2RGB))
    fg_pil = remove(pil_in, session=get_session(), alpha_matting=True, alpha_matting_foreground_threshold=220, alpha_matting_background_threshold=24, post_process_mask=True)
    fg_alpha = np.array(fg_pil, dtype=np.uint8)[:, :, 3]

    gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY).astype(np.float32) / 255.0
    xs_valid, ys_valid = [], []
    for x in range(target_w):
        hits = np.where((fg_alpha[:, x] > 110) & (np.arange(target_h) > int(target_h * 0.04)))[0]
        if len(hits):
            xs_valid.append(x)
            ys_valid.append(float(hits[0]))
    if len(xs_valid) >= 4:
        top_ys = np.interp(np.arange(target_w), xs_valid, ys_valid).astype(np.float32)
    else:
        top_ys = np.full(target_w, int(target_h * 0.35), dtype=np.float32)

    pad_y = np.pad(top_ys, 16, mode="edge")
    top_ys = np.array([np.median(pad_y[i : i + 33]) for i in range(target_w)], dtype=np.float32)
    top_ys = cv2.GaussianBlur(top_ys.reshape(1, -1), (25, 1), 5.0).ravel()

    ridge_mask = (np.arange(target_h, dtype=np.float32)[:, None] >= top_ys[None, :]).astype(np.uint8) * 255
    alpha = cv2.GaussianBlur(ridge_mask.astype(np.float32), (5, 5), 1.0)
    alpha = np.clip((alpha - 24.0) / 210.0, 0.0, 1.0)

    gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY).astype(np.float32) / 255.0
    gray_c = np.clip((gray - 0.08) / 0.80, 0.0, 1.0)

    xx = np.linspace(0.0, 1.0, target_w, dtype=np.float32)[None, :]
    yy, xi = np.mgrid[0:target_h, 0:target_w]
    screen = 0.5 + 0.5 * np.sin((xi + yy) * 0.52) * np.sin((xi - yy) * 0.52)

    left_dark = np.array([44.0, 58.0, 14.0], dtype=np.float32)
    left_mid = np.array([144.0, 158.0, 44.0], dtype=np.float32)
    left_hi = np.array([232.0, 236.0, 212.0], dtype=np.float32)

    right_dark = np.array([34.0, 62.0, 78.0], dtype=np.float32)
    right_mid = np.array([58.0, 138.0, 178.0], dtype=np.float32)
    right_hi = np.array([156.0, 216.0, 246.0], dtype=np.float32)

    t = np.clip(gray_c * 1.18 - screen * 0.22, 0.0, 1.0)[..., None]
    w_right = np.clip((xx - 0.30) / 0.60, 0.0, 1.0)[..., None]

    dark_mix = left_dark * (1.0 - w_right) + right_dark * w_right
    mid_mix = left_mid * (1.0 - w_right) + right_mid * w_right
    hi_mix = left_hi * (1.0 - w_right) + right_hi * w_right

    duo_bgr = np.where(
        t < 0.5,
        dark_mix + (mid_mix - dark_mix) * (t * 2.0),
        mid_mix + (hi_mix - mid_mix) * ((t - 0.5) * 2.0),
    )

    blended_bgr = np.clip(bgr.astype(np.float32) * 0.36 + duo_bgr * 0.64, 0, 255).astype(np.uint8)
    rgba = cv2.cvtColor(blended_bgr, cv2.COLOR_BGR2RGBA)
    rgba[:, :, 3] = (alpha * 255.0).astype(np.uint8)

    pil_out = Image.fromarray(rgba, mode="RGBA")
    bbox = pil_out.getbbox()
    if bbox:
        pil_out = pil_out.crop((0, max(0, bbox[1] - 4), pil_out.width, pil_out.height))
    pil_out.save(dst_path, "PNG", optimize=True)
    return pil_out.size


def main() -> None:
    jobs: list[tuple[str, str, dict[str, Any]]] = [
        ("headphones", "sennheiser_hd555.jpg", {"crop_box": (0.12, 0.04, 0.86, 0.96), "warmth": 1.15, "vibrance": 1.22, "rim_strength": 0.32, "clear_headband_cavity": True}),
        ("tumbler", "klean_kanteen.jpg", {"crop_box": (0.12, 0.22, 0.55, 0.90), "warmth": 1.25, "vibrance": 1.12, "rim_strength": 0.38}),
        ("wallet", "wallet_mens.jpg", {"warmth": 1.15, "vibrance": 1.24, "exposure": 1.06, "rim_strength": 0.30}),
        ("smartkeys", "key_bmw.jpg", {"crop_box": (0.28, 0.15, 0.72, 0.85), "warmth": 1.10, "exposure": 1.08, "rim_strength": 0.34, "alpha_erode": 9}),
        ("ktm_lanyard", "lanyard_usb.jpg", {"warmth": 1.15, "vibrance": 1.25, "rim_strength": 0.30, "clear_enclosed_white": True}),
        ("laptop", "macbook_black.jpg", {"mode": "rembg", "warmth": 1.08, "vibrance": 1.18, "exposure": 1.06, "rim_strength": 0.34}),
        ("backpack", "jansport_1.jpg", {"warmth": 1.08, "vibrance": 1.20, "exposure": 1.06, "rim_strength": 0.28}),
        ("iphone", "iphone_blue.jpg", {"crop_box": (0.12, 0.02, 0.88, 0.98), "mode": "iphone_bezel_rect", "warmth": 1.12, "vibrance": 1.18, "rim_strength": 0.34}),
        ("smartwatch", "apple_watch_yellow.jpg", {"warmth": 1.10, "vibrance": 1.20, "rim_strength": 0.32}),
        ("hoodie", "bomber_jacket.jpg", {"warmth": 1.12, "vibrance": 1.22, "exposure": 1.04, "rim_strength": 0.26}),
    ]

    cutout_paths = []
    for name, fname, kw in jobs:
        src = RAW_DIR / fname
        if not src.exists():
            print("SKIP MISSING:", src)
            continue
        dst = OUT_DIR / f"{name}.png"
        sz = process_cutout(src, dst, **kw)
        cutout_paths.append((name, dst, sz))
        print(f"CUTOUT V3 OK: {name}.png -> {sz}")

    msrc = RAW_DIR / "bromo_caldera.jpg"
    if not msrc.exists():
        msrc = RAW_DIR / "bromo_wide.jpg"
    if msrc.exists():
        msz = build_bromo_halftone_horizon(msrc, COLLAGE_DIR / "campus-horizon.png")
        print(f"HORIZON V3 OK: campus-horizon.png -> {msz}")

    # Visual verification sheet across checkerboard + twilight sky strips
    cols, rows, tw, th = 5, 2, 300, 260
    sheet = Image.new("RGB", (cols * tw, rows * th + 240), (242, 245, 249))
    for idx, (name, pth, sz) in enumerate(cutout_paths[:10]):
        x0, y0 = (idx % cols) * tw, (idx // cols) * th
        cell = Image.new("RGB", (tw, th), (255, 255, 255))
        cd = ImageDraw.Draw(cell)
        for cy in range(26, th, 16):
            for cx in range(0, tw, 16):
                if ((cx // 16) + (cy // 16)) % 2 == 0:
                    cd.rectangle([cx, cy, cx + 15, cy + 15], fill=(224, 229, 236))
        im = Image.open(pth).convert("RGBA")
        im_fit = ImageOps.contain(im, (tw - 24, th - 48))
        px = (tw - im_fit.width) // 2
        py = 26 + (th - 32 - im_fit.height) // 2
        cell.paste(im_fit, (px, py), im_fit)
        cd.rectangle([0, 0, tw, 24], fill=(15, 23, 42))
        cd.text((8, 6), f"{name} ({sz[0]}x{sz[1]})", fill=(255, 255, 255))
        sheet.paste(cell, (x0, y0))

    h_path = COLLAGE_DIR / "campus-horizon.png"
    if h_path.exists():
        him = Image.open(h_path).convert("RGBA")
        # Composite onto a sample sunset blue->amber sky strip to check skyline cutout
        sky_w, sky_h = cols * tw, 240
        yy_s = np.linspace(0, 1, sky_h)[:, None]
        xx_s = np.linspace(0, 1, sky_w)[None, :]
        sky_arr = np.zeros((sky_h, sky_w, 3), dtype=np.uint8)
        sky_arr[:, :, 0] = np.clip(10 + xx_s * 235, 0, 255)
        sky_arr[:, :, 1] = np.clip(45 + xx_s * 145 + yy_s * 30, 0, 255)
        sky_arr[:, :, 2] = np.clip(125 - xx_s * 30 + yy_s * 55, 0, 255)
        sky_pil = Image.fromarray(sky_arr, mode="RGB")
        h_fit = ImageOps.contain(him, (sky_w, sky_h - 30))
        sky_pil.paste(h_fit, ((sky_w - h_fit.width) // 2, sky_h - h_fit.height), h_fit)
        sheet.paste(sky_pil, (0, rows * th))

    sheet_out = pathlib.Path(r"C:\Users\fadhl\.gemini\antigravity\brain\9504d467-fe68-4918-92f2-9a27857dbed3\cutout_audit_sheet.png")
    sheet.save(sheet_out)
    print("AUDIT SHEET SAVED:", sheet_out)


def run_user_assets_refresh() -> None:
    """Process user-provided PSD/PNG/JPG hero cutouts with center-facing directional light toward `titiktemu`."""
    import shutil

    art = pathlib.Path(r"C:\Users\fadhl\.gemini\antigravity\brain\9504d467-fe68-4918-92f2-9a27857dbed3")
    uploads = art / ".user_uploaded"
    zips = art / "scratch" / "user_assets"
    scratch = art / "scratch"

    # Preserve clean laptop original before applying center-left directional light toward `titiktemu`
    laptop_dst = OUT_DIR / "laptop.png"
    laptop_bak = scratch / "laptop_orig.png"
    if not laptop_bak.exists() and laptop_dst.exists():
        shutil.copy2(laptop_dst, laptop_bak)

    jobs: list[tuple[str, pathlib.Path, dict[str, Any]]] = [
        # Left side of `titiktemu` -> light comes from RIGHT
        ("headphones", uploads / "media_1795766947471_f20121c5.jpg", {"light_side": "right", "warmth": 1.15, "vibrance": 1.18, "rim_strength": 0.34, "clear_headband_cavity": True, "clear_pale_shadow": True}),
        ("hand_key", uploads / "media_1795766963117_eeb83ebb.jpg", {"mode": "rembg", "crop_box": (0.04, 0.22, 0.70, 0.99), "rotate_deg": -14.0, "light_side": "right", "flush_left": True, "warmth": 1.10, "vibrance": 1.16, "rim_strength": 0.30, "alpha_erode": 4}),
        ("tumbler", zips / "bottle_zip" / "0d41b596-b0b7-4f99-b668-5db00bf8d8db.psd", {"mode": "psd_pixel", "flip_x": True, "light_side": "right", "warmth": 1.12, "vibrance": 1.16, "rim_strength": 0.34}),
        ("smartkeys", uploads / "media_1795766704648_1e141d41.png", {"flip_x": True, "light_side": "right", "warmth": 1.10, "exposure": 1.05, "vibrance": 1.12, "rim_strength": 0.34, "clear_pale_shadow": True, "alpha_erode": 4}),
        # Right side of `titiktemu` -> light comes from LEFT
        ("laptop", laptop_bak, {"mode": "rgba_existing", "light_side": "left", "warmth": 1.12, "exposure": 1.04, "vibrance": 1.14, "rim_strength": 0.34}),
        ("smartwatch", zips / "watch_zip" / "d4926c28-5d0a-4ee1-a6ce-baebcc740c7d.psd", {"mode": "psd_pixel", "light_side": "left", "warmth": 1.12, "vibrance": 1.20, "rim_strength": 0.34}),
        ("wallet", uploads / "media_1795766958223_aeaa051e.jpg", {"crop_box": (0.14, 0.48, 0.86, 0.92), "light_side": "left", "warmth": 1.12, "exposure": 1.08, "vibrance": 1.14, "rim_strength": 0.36, "clear_pale_shadow": True, "alpha_erode": 3}),
    ]

    results = []
    for name, src, kw in jobs:
        dst = OUT_DIR / f"{name}.png"
        sz = process_cutout(src, dst, **kw)
        results.append((name, dst, sz))
        print(f"USER CUTOUT OK: {name}.png -> {sz}")

    # Visual checkerboard verification sheet for the 7 hero items
    cols, rows, tw, th = 4, 2, 320, 270
    sheet = Image.new("RGB", (cols * tw, rows * th), (240, 244, 248))
    for idx, (name, pth, sz) in enumerate(results):
        x0, y0 = (idx % cols) * tw, (idx // cols) * th
        cell = Image.new("RGB", (tw, th), (255, 255, 255))
        cd = ImageDraw.Draw(cell)
        for cy in range(28, th, 16):
            for cx in range(0, tw, 16):
                if ((cx // 16) + (cy // 16)) % 2 == 0:
                    cd.rectangle([cx, cy, cx + 15, cy + 15], fill=(224, 229, 236))
        im = Image.open(pth).convert("RGBA")
        im_fit = ImageOps.contain(im, (tw - 24, th - 48))
        px = (tw - im_fit.width) // 2
        py = 28 + (th - 34 - im_fit.height) // 2
        cell.paste(im_fit, (px, py), im_fit)
        cd.rectangle([0, 0, tw, 26], fill=(11, 24, 56))
        cd.text((8, 7), f"{name} ({sz[0]}x{sz[1]})", fill=(250, 204, 21))
        sheet.paste(cell, (x0, y0))

    sheet_out = art / "cutout_audit_sheet.png"
    sheet.save(sheet_out)
    print("USER AUDIT SHEET SAVED:", sheet_out)


def run_images_zip_refresh() -> None:
    """Process all 9 transparent RGBA PNGs from D:\\DOWNLOAD\\images.zip plus preserved laptop.png."""
    import shutil

    art = pathlib.Path(r"C:\Users\fadhl\.gemini\antigravity\brain\9504d467-fe68-4918-92f2-9a27857dbed3")
    zip_dir = art / "scratch" / "images_zip"
    scratch = art / "scratch"

    # Remove old hand_key asset explicitly dropped per user instruction
    old_hand_key = OUT_DIR / "hand_key.png"
    if old_hand_key.exists():
        old_hand_key.unlink()

    laptop_dst = OUT_DIR / "laptop.png"
    laptop_bak = scratch / "laptop_orig.png"
    if not laptop_bak.exists() and laptop_dst.exists():
        shutil.copy2(laptop_dst, laptop_bak)

    wallet_dst = OUT_DIR / "wallet.png"
    wallet_bak = scratch / "wallet_orig.png"
    if not wallet_bak.exists() and wallet_dst.exists():
        # Strip any subtle light studio fringe from original wallet cutout before backup
        w_im = Image.open(wallet_dst).convert("RGBA")
        w_arr = np.array(w_im, dtype=np.float32)
        fg_bin = (w_arr[:, :, 3] > 20).astype(np.uint8)
        eroded = cv2.erode(fg_bin, np.ones((5, 5), np.uint8), iterations=1) > 0
        rim = (fg_bin > 0) & (~eroded)
        lum_w = 0.299 * w_arr[:, :, 0] + 0.587 * w_arr[:, :, 1] + 0.114 * w_arr[:, :, 2]
        white_halo = rim & (lum_w > 135.0)
        w_arr[white_halo, 3] = 0.0
        # Soften 1px outer alpha contour cleanly
        w_arr[:, :, 3] = cv2.GaussianBlur(w_arr[:, :, 3], (3, 3), 0.75)
        Image.fromarray(np.clip(w_arr, 0, 255).astype(np.uint8), mode="RGBA").save(wallet_bak)

    jobs: list[tuple[str, pathlib.Path, dict[str, Any]]] = [
        # Left side of `titiktemu` (light_side='right')
        ("headphones", zip_dir / "Gemini_Generated_Image_v1lkxav1lkxav1lk 1-2.png", {"mode": "rgba_existing", "light_side": "right", "warmth": 1.12, "vibrance": 1.16, "rim_strength": 0.34}),
        ("notebook", pathlib.Path(r"D:\DOWNLOAD\images (2)\Gemini_Generated_Image_c5pr6mc5pr6mc5pr 1-1.png"), {"mode": "rgba_existing", "light_side": "right", "warmth": 1.10, "exposure": 1.04, "vibrance": 1.15, "rim_strength": 0.32}),
        ("tumbler", zip_dir / "Gemini_Generated_Image_1mts9k1mts9k1mts 1-8.png", {"mode": "rgba_existing", "flip_x": True, "light_side": "right", "warmth": 1.12, "exposure": 1.08, "vibrance": 1.18, "rim_strength": 0.36}),
        ("smartkeys", zip_dir / "Gemini_Generated_Image_pn1nfypn1nfypn1n 1-3.png", {"mode": "rgba_existing", "rotate_deg": 140.0, "light_side": "right", "warmth": 1.10, "exposure": 1.08, "vibrance": 1.16, "rim_strength": 0.36}),
        ("wallet", wallet_bak, {"mode": "rgba_existing", "light_side": "right", "warmth": 1.12, "exposure": 1.10, "vibrance": 1.16, "rim_strength": 0.36}),
        # Right side of `titiktemu` (light_side='left')
        ("laptop", laptop_bak, {"mode": "rgba_existing", "light_side": "left", "warmth": 1.12, "exposure": 1.04, "vibrance": 1.14, "rim_strength": 0.34}),
        ("smartwatch", zip_dir / "Gemini_Generated_Image_6pha646pha646pha 1-4.png", {"mode": "rgba_existing", "light_side": "left", "warmth": 1.10, "exposure": 1.06, "vibrance": 1.16, "rim_strength": 0.34}),
        ("ktm_lanyard", zip_dir / "Gemini_Generated_Image_bociyhbociyhboci 1-5.png", {"mode": "rgba_existing", "light_side": "left", "warmth": 1.08, "exposure": 1.04, "vibrance": 1.14, "rim_strength": 0.30}),
        ("earbuds", zip_dir / "Gemini_Generated_Image_s05pa7s05pa7s05p 1-9.png", {"mode": "rgba_existing", "light_side": "left", "warmth": 1.10, "exposure": 1.05, "vibrance": 1.16, "rim_strength": 0.32}),
        ("sunglasses", zip_dir / "Gemini_Generated_Image_la8r7gla8r7gla8r 1-6.png", {"mode": "rgba_existing", "light_side": "left", "warmth": 1.12, "exposure": 1.10, "vibrance": 1.14, "rim_strength": 0.34}),
        # Smooth full-res RGBA handover from D:\DOWNLOAD\images (1)
        ("handover_tumbler", pathlib.Path(r"D:\DOWNLOAD\images (1)\Gemini_Generated_Image_gxa8zagxa8zagxa8 (1) 1-1.png"), {"mode": "rgba_existing", "flush_left": True, "flush_right": True, "light_side": "none", "max_dim": 2400, "warmth": 1.06, "exposure": 1.03, "vibrance": 1.14, "rim_strength": 0.14}),
    ]

    def process_rgba_handover_smooth(src_path: pathlib.Path, dst_path: pathlib.Path) -> tuple[int, int]:
        """Process full-res RGBA handover image (2752x1536), cleaning dark finger-gap pockets safely."""
        im = Image.open(src_path).convert("RGBA")
        arr = np.array(im, dtype=np.uint8)
        h, w = arr.shape[:2]

        # Surgical cleanup of small jet-black inner pockets strictly between fingers (x=0.515..0.585, y=0.59..0.81)
        roi_y0, roi_y1 = int(h * 0.59), int(h * 0.81)
        roi_x0, roi_x1 = int(w * 0.515), int(w * 0.585)
        roi = arr[roi_y0:roi_y1, roi_x0:roi_x1]
        lum = 0.299 * roi[:, :, 0] + 0.587 * roi[:, :, 1] + 0.114 * roi[:, :, 2]
        dark_mask = ((roi[:, :, 3] > 20) & (lum < 34.0)).astype(np.uint8)
        num_labels, labels, stats, _ = cv2.connectedComponentsWithStats(dark_mask, connectivity=8)
        clean_roi_alpha = roi[:, :, 3].copy().astype(np.float32)
        for lbl in range(1, num_labels):
            area = int(stats[lbl, cv2.CC_STAT_AREA])
            # Only zero true pocket gaps between fingers (small-to-mid blobs, never massive continuous solids)
            if 12 <= area <= 8500:
                clean_roi_alpha[labels == lbl] = 0.0
        # Soft feather boundary around cleaned finger slots
        feather = cv2.GaussianBlur(clean_roi_alpha, (3, 3), 0.75)
        roi[:, :, 3] = np.clip(np.where(clean_roi_alpha < roi[:, :, 3], feather, roi[:, :, 3]), 0, 255).astype(np.uint8)
        arr[roi_y0:roi_y1, roi_x0:roi_x1] = roi

        # Slight halo polish & editorial twilight grading
        rgba_clean = decontaminate_edges(arr)
        graded = grade_and_highlight_object(rgba_clean, light_side="none", warmth=1.06, exposure=1.03, vibrance=1.14, rim_strength=0.14)

        pil_out = Image.fromarray(graded, mode="RGBA")
        a_col = graded[:, :, 3]
        ys = np.where(a_col > 6)[0]
        if len(ys):
            pil_out = pil_out.crop((0, max(0, int(ys.min()) - 2), pil_out.width, min(pil_out.height, int(ys.max()) + 3)))
        pil_out.thumbnail((2400, 960), Image.Resampling.LANCZOS)
        pil_out.save(dst_path, "PNG", optimize=True)
        return pil_out.size

    def build_hero_mist_layers() -> None:
        """
        Build 4 seamless atmospheric fractal cloud & dusk backdrop layers:
        - mist-back.png: undulating alpine clouds behind wallet, center valley & sunglasses
        - mist-front.png: tall organic cloud bridge straddling hero bottom down behind hands (zero hard line)
        - handover-clouds-bg.png: rich nocturnal Bromo ridges + aurora + clouds filling the sky behind arms
        - handover-mist-veil.png: subtle soft central cloud veil gently diffusing lower tumbler rim into dusk
        """
        rng = np.random.default_rng(2026)

        def fbm_noise(h: int, w: int, octaves: tuple[tuple[int, float], ...]) -> np.ndarray:
            acc = np.zeros((h, w), dtype=np.float32)
            for scale, amp in octaves:
                gw = max(4, w // scale)
                gh = max(4, h // scale)
                grid = rng.uniform(0.0, 1.0, (gh, gw)).astype(np.float32)
                up = cv2.resize(grid, (w, h), interpolation=cv2.INTER_CUBIC)
                acc += up * amp
            acc = (acc - acc.min()) / max(1e-5, acc.max() - acc.min())
            return acc

        w = 1800
        x_u = np.linspace(0.0, 1.0, w, dtype=np.float32)[None, :]
        navy = np.array([8.0, 21.0, 56.0], dtype=np.float32)

        # 1. Back Mist Layer (1800x400): sweeps across left, center & right; soft fade bottom (NO flat bar)
        hb = 400
        y_b = np.linspace(0.0, 1.0, hb, dtype=np.float32)[:, None]
        ridge_b = (
            0.38
            + 0.25 * np.exp(-((x_u - 0.14) / 0.15) ** 2)
            + 0.14 * np.exp(-((x_u - 0.50) / 0.22) ** 2)
            + 0.24 * np.exp(-((x_u - 0.86) / 0.15) ** 2)
            + 0.06 * np.sin(x_u * np.pi * 5.2 + 0.4)
        )
        n_b = fbm_noise(hb, w, ((260, 0.50), (110, 0.32), (44, 0.18)))
        dist_b = (y_b - (1.0 - ridge_b)) + (n_b - 0.5) * 0.28
        alpha_b = np.clip(dist_b / 0.34, 0.0, 1.0) ** 1.15 * 0.84
        # Smooth organic fade-out at bottom edge too so it never draws a sharp seam
        alpha_b *= np.clip((1.0 - y_b) / 0.22, 0.0, 1.0)
        alpha_b = cv2.GaussianBlur(alpha_b, (21, 21), 5.0)

        col_l = np.array([138.0, 174.0, 216.0], dtype=np.float32)
        col_m = np.array([156.0, 174.0, 214.0], dtype=np.float32)
        col_r = np.array([228.0, 198.0, 182.0], dtype=np.float32)
        rgb_b = np.where(
            x_u[..., None] < 0.5,
            col_l * (1.0 - x_u[..., None] * 2.0) + col_m * (x_u[..., None] * 2.0),
            col_m * (2.0 - x_u[..., None] * 2.0) + col_r * (x_u[..., None] * 2.0 - 1.0),
        )
        rgb_b = rgb_b * (0.88 + 0.22 * n_b[:, :, None])
        rgba_b = np.dstack([np.clip(rgb_b, 0, 255), np.clip(alpha_b * 255.0, 0, 255)]).astype(np.uint8)
        Image.fromarray(rgba_b, mode="RGBA").save(COLLAGE_DIR / "mist-back.png", "PNG", optimize=True)

        # 2. Front Two-Way Bridge Cloud Layer (1800x440): upper waves over wallet/center/sunglasses, lower wisps dissolve down behind hands
        hf = 440
        y_f = np.linspace(0.0, 1.0, hf, dtype=np.float32)[:, None]
        top_crest = (
            0.30
            + 0.22 * np.exp(-((x_u - 0.11) / 0.13) ** 2)
            + 0.12 * np.exp(-((x_u - 0.50) / 0.24) ** 2)
            + 0.22 * np.exp(-((x_u - 0.89) / 0.13) ** 2)
            + 0.05 * np.cos(x_u * np.pi * 6.4)
        )
        n_f = fbm_noise(hf, w, ((240, 0.48), (96, 0.30), (36, 0.22)))
        upper_env = np.clip((y_f - (0.64 - top_crest) + (n_f - 0.48) * 0.20) / 0.22, 0.0, 1.0)
        # Organic uneven bottom cloud skirt dissolving smoothly over 0.62..1.00 vertically
        bot_skirt = 0.20 + 0.18 * n_f + 0.08 * np.sin(x_u * np.pi * 4.5 + 1.1)
        lower_env = np.clip(((1.0 - y_f) - (0.04 + bot_skirt * 0.55) + (n_f - 0.5) * 0.22) / 0.32, 0.0, 1.0)
        alpha_f = (upper_env * lower_env) ** 1.05 * 0.94
        alpha_f = cv2.GaussianBlur(alpha_f, (19, 19), 4.8)

        col_fl = np.array([178.0, 210.0, 240.0], dtype=np.float32)
        col_fm = np.array([202.0, 216.0, 236.0], dtype=np.float32)
        col_fr = np.array([248.0, 224.0, 204.0], dtype=np.float32)
        rgb_f = np.where(
            x_u[..., None] < 0.5,
            col_fl * (1.0 - x_u[..., None] * 2.0) + col_fm * (x_u[..., None] * 2.0),
            col_fm * (2.0 - x_u[..., None] * 2.0) + col_fr * (x_u[..., None] * 2.0 - 1.0),
        )
        rgb_f = rgb_f * (0.86 + 0.24 * n_f[:, :, None])
        # Cool dusk blue shading along lower trailing cloud undersides
        under_mix = np.clip((y_f - 0.48) / 0.52, 0.0, 1.0)[..., None] * 0.52
        rgb_f = rgb_f * (1.0 - under_mix) + np.array([32.0, 60.0, 118.0], dtype=np.float32) * under_mix
        rgba_f = np.dstack([np.clip(rgb_f, 0, 255), np.clip(alpha_f * 255.0, 0, 255)]).astype(np.uint8)
        Image.fromarray(rgba_f, mode="RGBA").save(COLLAGE_DIR / "mist-front.png", "PNG", optimize=True)

        # 3. Handover Backdrop Scenery (1800x560): rich dusk clouds, sunset aurora behind tumbler, distant ridges & halftone grain
        hh = 560
        y_h = np.linspace(0.0, 1.0, hh, dtype=np.float32)[:, None]
        n_h = fbm_noise(hh, w, ((280, 0.50), (115, 0.30), (42, 0.20)))

        # Base dusk gradient left-cobalt to right-twilight
        base_l = np.array([10.0, 28.0, 74.0], dtype=np.float32)
        base_m = np.array([18.0, 42.0, 96.0], dtype=np.float32)
        base_r = np.array([44.0, 52.0, 92.0], dtype=np.float32)
        bg_h = np.broadcast_to(
            np.where(
                x_u[..., None] < 0.5,
                base_l * (1.0 - x_u[..., None] * 2.0) + base_m * (x_u[..., None] * 2.0),
                base_m * (2.0 - x_u[..., None] * 2.0) + base_r * (x_u[..., None] * 2.0 - 1.0),
            ),
            (hh, w, 3),
        ).copy()

        # Central warm golden-peach & sky-blue aurora glow behind the exchanging hands & tumbler
        dist_center = np.sqrt(((x_u - 0.50) / 0.24) ** 2 + ((y_h - 0.44) / 0.36) ** 2)
        aurora_inner = np.exp(-(dist_center ** 2) * 1.45)[..., None]
        aurora_outer = np.exp(-((x_u - 0.50) / 0.42) ** 2 - ((y_h - 0.42) / 0.48) ** 2)[..., None]
        bg_h += aurora_inner * np.array([86.0, 62.0, 18.0], dtype=np.float32)
        bg_h += aurora_outer * np.array([22.0, 48.0, 88.0], dtype=np.float32)

        # Two distant smoky twilight ridge silhouettes framing left & right behind arms
        ridge_l = 0.56 - 0.16 * np.exp(-((x_u - 0.16) / 0.18) ** 2) + 0.05 * np.sin(x_u * 12.0)
        ridge_r = 0.52 - 0.18 * np.exp(-((x_u - 0.84) / 0.18) ** 2) + 0.04 * np.cos(x_u * 10.5)
        sil_mask = np.clip((y_h - np.minimum(ridge_l, ridge_r)) / 0.06, 0.0, 1.0)[..., None]
        bg_h = bg_h * (1.0 - sil_mask * 0.45) + np.array([9.0, 22.0, 56.0], dtype=np.float32) * (sil_mask * 0.45)

        # Swaths of drifting dusk cloud banks behind the arms (left cool-cobalt, right dusk-amber)
        cloud_band_1 = np.clip(1.0 - np.abs(y_h - (0.38 + 0.08 * np.sin(x_u * 6.0))) / 0.26, 0.0, 1.0) * (n_h ** 1.15)
        cloud_band_2 = np.clip(1.0 - np.abs(y_h - (0.64 + 0.06 * np.cos(x_u * 7.5))) / 0.24, 0.0, 1.0) * (n_h ** 1.05)
        c_col_l = np.array([96.0, 146.0, 212.0], dtype=np.float32)
        c_col_r = np.array([218.0, 178.0, 154.0], dtype=np.float32)
        cloud_tint = c_col_l * (1.0 - x_u[..., None]) + c_col_r * x_u[..., None]
        cloud_w = np.clip(cloud_band_1 * 0.55 + cloud_band_2 * 0.48, 0.0, 0.65)[..., None]
        bg_h = bg_h * (1.0 - cloud_w) + cloud_tint * cloud_w

        # Fine risograph halftone dot pattern across sky + subtle top & bottom navy ease
        yi, xi = np.mgrid[0:hh, 0:w]
        dot_grid = (0.5 + 0.5 * np.sin(xi * (2.0 * np.pi / 6.0)) * np.sin(yi * (2.0 * np.pi / 6.0)))[..., None]
        bg_h *= (0.94 + 0.08 * dot_grid)

        # Fade bottom softly into #081538 above .stats-ribbon, fade top alpha smoothly from 0..1
        bot_fade = np.clip((y_h - 0.72) / 0.28, 0.0, 1.0)[..., None]
        bg_h = bg_h * (1.0 - bot_fade) + navy * bot_fade
        alpha_h = np.broadcast_to(np.clip(y_h / 0.16, 0.0, 1.0), (hh, w))
        rgba_h = np.dstack([np.clip(bg_h, 0, 255), np.clip(alpha_h * 255.0, 0, 255)]).astype(np.uint8)
        Image.fromarray(rgba_h, mode="RGBA").save(COLLAGE_DIR / "handover-clouds-bg.png", "PNG", optimize=True)

        # 4. Subtle Central Foreground Mist Veil (1800x240): gently mists lower ~18% rim of tumbler & side haze into stats bar
        hv = 240
        y_v = np.linspace(0.0, 1.0, hv, dtype=np.float32)[:, None]
        n_v = fbm_noise(hv, w, ((200, 0.50), (88, 0.32), (34, 0.18)))
        # Center puff dome at bottom center (tumbler base fade) + very low wisp haze outward
        v_crest = 0.20 + 0.46 * np.exp(-((x_u - 0.50) / 0.14) ** 2) + 0.10 * np.sin(x_u * np.pi * 5.0)
        dist_v = (y_v - (1.0 - v_crest)) + (n_v - 0.5) * 0.26
        alpha_v = np.clip(dist_v / 0.34, 0.0, 1.0) ** 1.35 * 0.62
        alpha_v *= np.clip((1.0 - y_v) / 0.18, 0.0, 1.0) + np.clip((y_v - 0.84) / 0.16, 0.0, 1.0) * 0.22
        alpha_v = cv2.GaussianBlur(np.clip(alpha_v, 0.0, 0.68), (19, 19), 5.0)

        col_vl = np.array([154.0, 192.0, 232.0], dtype=np.float32)
        col_vm = np.array([218.0, 224.0, 238.0], dtype=np.float32)
        col_vr = np.array([232.0, 206.0, 192.0], dtype=np.float32)
        rgb_v = np.where(
            x_u[..., None] < 0.5,
            col_vl * (1.0 - x_u[..., None] * 2.0) + col_vm * (x_u[..., None] * 2.0),
            col_vm * (2.0 - x_u[..., None] * 2.0) + col_vr * (x_u[..., None] * 2.0 - 1.0),
        )
        rgb_v = rgb_v * (0.88 + 0.20 * n_v[:, :, None])
        rgba_v = np.dstack([np.clip(rgb_v, 0, 255), np.clip(alpha_v * 255.0, 0, 255)]).astype(np.uint8)
        Image.fromarray(rgba_v, mode="RGBA").save(COLLAGE_DIR / "handover-mist-veil.png", "PNG", optimize=True)

        # 5. Upper Wing Cloud Layers Beside `titiktemu`: wrapping left (around tumbler) & right (around KTM)
        hu = 360
        y_u = np.linspace(0.0, 1.0, hu, dtype=np.float32)[:, None]
        n_u = fbm_noise(hu, w, ((220, 0.48), (92, 0.32), (36, 0.20)))
        n_ub = fbm_noise(hu, w, ((260, 0.52), (112, 0.30), (44, 0.18)))

        # Targeted horizontal cloud envelopes strictly beside wordmark:
        # Left lobe covers x ~ 0.10..0.28 around tumbler; right lobe covers x ~ 0.80..0.99 around KTM
        left_wing = np.exp(-((x_u - 0.175) / 0.085) ** 2)
        right_wing = np.exp(-((x_u - 0.90) / 0.085) ** 2)
        vert_env = np.exp(-((y_u - 0.56) / 0.26) ** 2)

        # Upper back clouds (z-index: 4, swirling behind KTM & Bromo flanks)
        alpha_ub = np.clip((left_wing * 0.85 + right_wing * 0.95) * np.exp(-((y_u - 0.50) / 0.29) ** 2) * (n_ub ** 0.95) * 1.15, 0.0, 0.78)
        alpha_ub = cv2.GaussianBlur(alpha_ub, (23, 23), 6.0)
        col_ul = np.array([152.0, 194.0, 236.0], dtype=np.float32)
        col_ur = np.array([248.0, 212.0, 184.0], dtype=np.float32)
        rgb_ub = np.where(x_u[..., None] < 0.5, col_ul, col_ur) * (0.90 + 0.18 * n_ub[:, :, None])
        rgba_ub = np.dstack([np.clip(rgb_ub, 0, 255), np.clip(alpha_ub * 255.0, 0, 255)]).astype(np.uint8)
        Image.fromarray(rgba_ub, mode="RGBA").save(COLLAGE_DIR / "mist-upper-back.png", "PNG", optimize=True)

        # Upper front cloud veil (z-index: 7, gently veiling lower/outer contour of tumbler & KTM beside titiktemu)
        alpha_uf = np.clip((left_wing * 0.90 + right_wing * 0.96) * vert_env * (n_u ** 0.92) * 1.25, 0.0, 0.82)
        alpha_uf = cv2.GaussianBlur(alpha_uf, (19, 19), 5.0)
        col_ufl = np.array([194.0, 224.0, 250.0], dtype=np.float32)
        col_ufr = np.array([254.0, 234.0, 214.0], dtype=np.float32)
        rgb_uf = np.where(x_u[..., None] < 0.5, col_ufl, col_ufr) * (0.90 + 0.18 * n_u[:, :, None])
        rgba_uf = np.dstack([np.clip(rgb_uf, 0, 255), np.clip(alpha_uf * 255.0, 0, 255)]).astype(np.uint8)
        Image.fromarray(rgba_uf, mode="RGBA").save(COLLAGE_DIR / "mist-upper-front.png", "PNG", optimize=True)
        print("MIST & BACKDROP LAYERS OK: mist-back, mist-front, handover-clouds-bg, handover-mist-veil, mist-upper-*")

    results = []
    for name, src, kw in jobs:
        dst = OUT_DIR / f"{name}.png"
        if name == "handover_tumbler":
            sz = process_rgba_handover_smooth(src, dst)
        else:
            sz = process_cutout(src, dst, **kw)
        results.append((name, dst, sz))
        print(f"ZIP CUTOUT OK: {name}.png -> {sz}")

    build_hero_mist_layers()

    cols, rows, tw, th = 4, 3, 320, 250
    sheet = Image.new("RGB", (cols * tw, rows * th), (240, 244, 248))
    for idx, (name, pth, sz) in enumerate(results):
        x0, y0 = (idx % cols) * tw, (idx // cols) * th
        cell = Image.new("RGB", (tw, th), (255, 255, 255))
        cd = ImageDraw.Draw(cell)
        for cy in range(28, th, 16):
            for cx in range(0, tw, 16):
                if ((cx // 16) + (cy // 16)) % 2 == 0:
                    cd.rectangle([cx, cy, cx + 15, cy + 15], fill=(224, 229, 236))
        im = Image.open(pth).convert("RGBA")
        im_fit = ImageOps.contain(im, (tw - 20, th - 46))
        px = (tw - im_fit.width) // 2
        py = 28 + (th - 34 - im_fit.height) // 2
        cell.paste(im_fit, (px, py), im_fit)
        cd.rectangle([0, 0, tw, 26], fill=(11, 24, 56))
        cd.text((8, 7), f"{name} ({sz[0]}x{sz[1]})", fill=(250, 204, 21))
        sheet.paste(cell, (x0, y0))

    sheet_out = art / "cutout_audit_sheet.png"
    sheet.save(sheet_out)
    print("ZIP AUDIT SHEET SAVED:", sheet_out)


if __name__ == "__main__":
    import sys
    if "--images-zip" in sys.argv:
        run_images_zip_refresh()
    elif "--user-refresh" in sys.argv:
        run_user_assets_refresh()
    else:
        main()
