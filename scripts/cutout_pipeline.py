"""
Real-object alpha-matting & risograph halftone pipeline for TitikTemu.
Converts raw verified Wikimedia / Openverse photos into clean transparent RGBA
PNG cutouts in public/assets/images/cutouts/ and halftone collage layers in
public/assets/images/collage/.
"""
from __future__ import annotations

import pathlib
import cv2
import numpy as np
from PIL import Image, ImageDraw, ImageOps

RAW_DIR = pathlib.Path("public/assets/images/raw")
OUT_DIR = pathlib.Path("public/assets/images/cutouts")
COLLAGE_DIR = pathlib.Path("public/assets/images/collage")
OUT_DIR.mkdir(parents=True, exist_ok=True)
COLLAGE_DIR.mkdir(parents=True, exist_ok=True)


def auto_cutout(
    src_path: pathlib.Path,
    dst_path: pathlib.Path,
    *,
    crop_box: tuple[float, float, float, float] | None = None,
    rect_margin: float = 0.05,
    bg_dist_thresh: float = 15.0,
    fg_dist_thresh: float = 30.0,
    max_dim: int = 760,
    keep_components: int = 1,
    clean_white_holes: bool = False,
    white_thresh: int = 236,
    bg_hue_filter: bool = False,
    fg_box: tuple[float, float, float, float] | None = None,
    erode_px: int = 0,
    protect_navy: bool = False,
) -> tuple[int, int]:
    bgr = cv2.imread(str(src_path), cv2.IMREAD_COLOR)
    if bgr is None:
        raise FileNotFoundError(f"Cannot load image: {src_path}")

    h, w = bgr.shape[:2]
    if crop_box is not None:
        x0 = max(0, int(w * crop_box[0]))
        y0 = max(0, int(h * crop_box[1]))
        x1 = min(w, int(w * crop_box[2]))
        y1 = min(h, int(h * crop_box[3]))
        bgr = bgr[y0:y1, x0:x1]
        h, w = bgr.shape[:2]

    scale = min(1.0, 960.0 / max(h, w))
    if scale < 1.0:
        bgr = cv2.resize(bgr, (int(w * scale), int(h * scale)), interpolation=cv2.INTER_AREA)
        h, w = bgr.shape[:2]

    ring = max(4, int(min(h, w) * 0.02))
    lab = cv2.cvtColor(bgr, cv2.COLOR_BGR2LAB).astype(np.float32)
    hsv = cv2.cvtColor(bgr, cv2.COLOR_BGR2HSV).astype(np.float32)

    border_lab = np.concatenate(
        [
            lab[:ring, :, :].reshape(-1, 3),
            lab[-ring:, :, :].reshape(-1, 3),
            lab[:, :ring, :].reshape(-1, 3),
            lab[:, -ring:, :].reshape(-1, 3),
        ],
        axis=0,
    )
    sample_idx = np.linspace(0, len(border_lab) - 1, num=min(36, len(border_lab)), dtype=int)
    border_samples = border_lab[sample_idx]
    flat_lab = lab.reshape(-1, 3)
    dist = np.linalg.norm(flat_lab[:, None, :] - border_samples[None, :, :], axis=2).min(axis=1).reshape(h, w)

    mask = np.full((h, w), cv2.GC_PR_FGD, dtype=np.uint8)
    mx = max(4, int(w * rect_margin))
    my = max(4, int(h * rect_margin))

    mask[:ring, :] = cv2.GC_BGD
    mask[-ring:, :] = cv2.GC_BGD
    mask[:, :ring] = cv2.GC_BGD
    mask[:, -ring:] = cv2.GC_BGD
    mask[dist < bg_dist_thresh] = cv2.GC_PR_BGD

    flood_cand = (dist < bg_dist_thresh + 5.0).astype(np.uint8) * 255
    ff_pad = np.zeros((h + 2, w + 2), np.uint8)
    edge_seeds = (
        [(x, 0) for x in range(0, w, 14)]
        + [(x, h - 1) for x in range(0, w, 14)]
        + [(0, y) for y in range(0, h, 14)]
        + [(w - 1, y) for y in range(0, h, 14)]
    )
    for sx, sy in edge_seeds:
        if flood_cand[sy, sx] == 255:
            cv2.floodFill(flood_cand, ff_pad, (sx, sy), 128)
    mask[flood_cand == 128] = cv2.GC_BGD

    if bg_hue_filter:
        warm_wood = (
            (hsv[:, :, 0] >= 5)
            & (hsv[:, :, 0] <= 34)
            & (hsv[:, :, 2] >= 120)
            & (hsv[:, :, 1] >= 15)
            & (hsv[:, :, 1] <= 125)
        )
        mask[warm_wood] = cv2.GC_BGD

    sure_fg = np.zeros((h, w), dtype=bool)
    sure_fg[my:-my, mx:-mx] = dist[my:-my, mx:-mx] > fg_dist_thresh
    if bg_hue_filter:
        sure_fg &= ~warm_wood

    if fg_box is not None:
        fx0, fy0 = int(w * fg_box[0]), int(h * fg_box[1])
        fx1, fy1 = int(w * fg_box[2]), int(h * fg_box[3])
        sure_fg[fy0:fy1, fx0:fx1] = True

    if protect_navy:
        b_ch, g_ch, r_ch = bgr[:, :, 0].astype(int), bgr[:, :, 1].astype(int), bgr[:, :, 2].astype(int)
        navy = (b_ch > r_ch + 8) | ((b_ch < 45) & (g_ch < 45) & (r_ch < 45))
        sure_fg[my:-my, mx:-mx] |= navy[my:-my, mx:-mx]
        mask[my:-my, mx:-mx] = np.where(navy[my:-my, mx:-mx], cv2.GC_FGD, mask[my:-my, mx:-mx])

    sure_fg_u8 = cv2.erode(sure_fg.astype(np.uint8), np.ones((3, 3), np.uint8), iterations=1)
    mask[sure_fg_u8 == 1] = cv2.GC_FGD

    if clean_white_holes:
        pure_white = (bgr[:, :, 0] > white_thresh) & (bgr[:, :, 1] > white_thresh) & (bgr[:, :, 2] > white_thresh)
        mask[pure_white] = cv2.GC_BGD

    bgd_model = np.zeros((1, 65), np.float64)
    fgd_model = np.zeros((1, 65), np.float64)
    cv2.grabCut(bgr, mask, None, bgd_model, fgd_model, 7, cv2.GC_INIT_WITH_MASK)

    fg_bin = np.where((mask == cv2.GC_FGD) | (mask == cv2.GC_PR_FGD), 255, 0).astype(np.uint8)
    if clean_white_holes:
        pure_white_strict = (
            (bgr[:, :, 0] > white_thresh + 6)
            & (bgr[:, :, 1] > white_thresh + 6)
            & (bgr[:, :, 2] > white_thresh + 6)
        )
        fg_bin[pure_white_strict] = 0
        # Also remove pale-grey inner plastic stand wings on studio headphones cavity
        if dst_path.stem == "headphones":
            gy = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY)
            cavity = np.zeros_like(fg_bin, dtype=bool)
            cavity[int(h * 0.16) : int(h * 0.68), int(w * 0.24) : int(w * 0.76)] = True
            fg_bin[cavity & (gy > 115)] = 0

    num_labels, labels, stats, _ = cv2.connectedComponentsWithStats(fg_bin, connectivity=8)
    if num_labels > 1:
        areas = [(i, stats[i, cv2.CC_STAT_AREA]) for i in range(1, num_labels)]
        areas.sort(key=lambda x: x[1], reverse=True)
        min_keep = max(250, int(areas[0][1] * 0.04))
        keep_ids = [idx for idx, area in areas[:keep_components] if area >= min_keep] or [areas[0][0]]
        clean = np.isin(labels, keep_ids).astype(np.uint8) * 255
    else:
        clean = fg_bin

    clean = cv2.morphologyEx(clean, cv2.MORPH_CLOSE, np.ones((3, 3), np.uint8))
    if erode_px > 0:
        clean = cv2.erode(clean, np.ones((erode_px, erode_px), np.uint8), iterations=1)

    alpha = cv2.GaussianBlur(clean.astype(np.float32), (3, 3), 0.65)
    alpha = np.clip((alpha - 24.0) / (232.0 - 24.0), 0.0, 1.0)
    alpha_u8 = (alpha * 255.0).astype(np.uint8)

    rgba = cv2.cvtColor(bgr, cv2.COLOR_BGR2RGBA)
    fringe = (alpha > 0.03) & (alpha < 0.92)
    if np.any(fringe):
        bg_bgr = np.median(
            np.concatenate([bgr[:ring, :, :].reshape(-1, 3), bgr[:, :ring, :].reshape(-1, 3)], axis=0),
            axis=0,
        )
        bg_rgb = bg_bgr[::-1]
        a_exp = alpha[fringe][:, None]
        fg_rgb = (rgba[fringe, :3].astype(np.float32) - (1.0 - a_exp) * bg_rgb[None, :]) / np.maximum(a_exp, 0.30)
        rgba[fringe, :3] = np.clip(fg_rgb, 0, 255).astype(np.uint8)

    rgba[:, :, 3] = alpha_u8
    pil = Image.fromarray(rgba, mode="RGBA")

    bbox = pil.getbbox()
    if bbox:
        pad = 8
        x0, y0, x1, y1 = bbox
        cropped = pil.crop((max(0, x0 - pad), max(0, y0 - pad), min(pil.width, x1 + pad), min(pil.height, y1 + pad)))
    else:
        cropped = pil

    if max(cropped.size) > max_dim:
        cropped.thumbnail((max_dim, max_dim), Image.Resampling.LANCZOS)

    cropped.save(dst_path, "PNG", optimize=True)
    return cropped.size


def build_halftone_horizon(src_path: pathlib.Path, dst_path: pathlib.Path) -> tuple[int, int]:
    bgr = cv2.imread(str(src_path), cv2.IMREAD_COLOR)
    if bgr is None:
        raise FileNotFoundError(src_path)

    target_w = 1600
    h0, w0 = bgr.shape[:2]
    target_h = int(h0 * (target_w / w0))
    bgr = cv2.resize(bgr, (target_w, target_h), interpolation=cv2.INTER_AREA)

    gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY).astype(np.float32)
    sky_seed = ((gray > 168) & (np.arange(target_h)[:, None] < target_h * 0.50)).astype(np.uint8) * 255
    ff_pad = np.zeros((target_h + 2, target_w + 2), np.uint8)
    for x in range(0, target_w, 20):
        if sky_seed[2, x] == 255:
            cv2.floodFill(sky_seed, ff_pad, (x, 2), 128)
    sky_connected = sky_seed == 128

    ridge_mask = (~sky_connected).astype(np.uint8) * 255
    num_l, lab_l, st_l, _ = cv2.connectedComponentsWithStats(ridge_mask, connectivity=8)
    if num_l > 1:
        biggest = 1 + int(np.argmax([st_l[i, cv2.CC_STAT_AREA] for i in range(1, num_l)]))
        ridge_mask = (lab_l == biggest).astype(np.uint8) * 255

    ridge_alpha = cv2.GaussianBlur(ridge_mask.astype(np.float32), (7, 7), 1.8)
    ridge_alpha = np.clip((ridge_alpha - 25.0) / 210.0, 0.0, 1.0)

    yy, xx = np.mgrid[0:target_h, 0:target_w]
    screen = 0.5 + 0.5 * np.sin((xx + yy) * 0.62) * np.sin((xx - yy) * 0.62)
    lum = gray / 255.0
    dark_col = np.array([92, 62, 12], dtype=np.float32)
    light_col = np.array([224, 236, 228], dtype=np.float32)
    dot_mix = np.clip(lum * 1.15 - screen * 0.25, 0.0, 1.0)[..., None]
    risograph_bgr = dark_col * (1.0 - dot_mix) + light_col * dot_mix
    blended_bgr = np.clip(bgr.astype(np.float32) * 0.50 + risograph_bgr * 0.50, 0, 255).astype(np.uint8)

    rgba = cv2.cvtColor(blended_bgr, cv2.COLOR_BGR2RGBA)
    rgba[:, :, 3] = (ridge_alpha * 255.0).astype(np.uint8)

    pil = Image.fromarray(rgba, mode="RGBA")
    pil.save(dst_path, "PNG", optimize=True)
    return pil.size


def main() -> None:
    jobs = [
        ("headphones", "headphones_a_1.jpg", {"bg_dist_thresh": 12.0, "fg_dist_thresh": 28.0, "clean_white_holes": True, "white_thresh": 152, "erode_px": 2}),
        ("tumbler", "hydro_purple.jpg", {"crop_box": (0.20, 0.08, 0.78, 0.96), "bg_dist_thresh": 12.0, "fg_dist_thresh": 26.0, "fg_box": (0.28, 0.14, 0.68, 0.88)}),
        ("wallet", "wallet.jpg", {"crop_box": (0.04, 0.06, 0.94, 0.94), "bg_dist_thresh": 18.0, "fg_dist_thresh": 30.0, "fg_box": (0.20, 0.22, 0.80, 0.78), "bg_hue_filter": True}),
        ("smartkeys", "smartkeys.jpg", {"bg_dist_thresh": 12.0, "fg_dist_thresh": 24.0}),
        ("ktm_lanyard", "ktm_lanyard.png", {"crop_box": (0.04, 0.06, 0.96, 0.96), "bg_dist_thresh": 16.0, "fg_dist_thresh": 26.0, "bg_hue_filter": True, "keep_components": 2}),
        ("laptop", "laptop_a_1.jpg", {"crop_box": (0.14, 0.05, 0.87, 0.95), "bg_dist_thresh": 14.0, "fg_dist_thresh": 26.0, "clean_white_holes": True, "white_thresh": 226}),
        ("backpack", "backpack.jpg", {"crop_box": (0.15, 0.05, 0.84, 0.92), "bg_dist_thresh": 16.0, "fg_dist_thresh": 28.0, "bg_hue_filter": True, "protect_navy": True}),
        ("iphone", "iphone.jpg", {"crop_box": (0.12, 0.03, 0.88, 0.97), "bg_dist_thresh": 7.0, "fg_dist_thresh": 15.0, "fg_box": (0.28, 0.14, 0.72, 0.84)}),
        ("smartwatch", "smartwatch.jpg", {"crop_box": (0.64, 0.04, 0.92, 0.96), "bg_dist_thresh": 11.0, "fg_dist_thresh": 22.0, "fg_box": (0.38, 0.08, 0.62, 0.92), "keep_components": 1, "erode_px": 0}),
        ("hoodie", "jumper.jpg", {"bg_dist_thresh": 16.0, "fg_dist_thresh": 24.0, "bg_hue_filter": True, "fg_box": (0.24, 0.14, 0.72, 0.88)}),
    ]

    cutout_paths = []
    for name, fname, kw in jobs:
        src = RAW_DIR / fname
        if not src.exists():
            print("SKIP MISSING:", src)
            continue
        dst = OUT_DIR / f"{name}.png"
        sz = auto_cutout(src, dst, **kw)
        cutout_paths.append((name, dst, sz))
        print(f"CUTOUT OK: {name}.png -> {sz}")

    msrc = RAW_DIR / "mountain.jpg"
    if msrc.exists():
        msz = build_halftone_horizon(msrc, COLLAGE_DIR / "campus-horizon.png")
        print(f"HORIZON OK: campus-horizon.png -> {msz}")

    cols, rows, tw, th = 4, 3, 300, 250
    sheet = Image.new("RGB", (cols * tw, rows * th), (240, 242, 246))
    for idx, (name, pth, sz) in enumerate(cutout_paths[:12]):
        x0, y0 = (idx % cols) * tw, (idx // cols) * th
        cell = Image.new("RGB", (tw, th), (255, 255, 255))
        cd = ImageDraw.Draw(cell)
        for cy in range(26, th, 16):
            for cx in range(0, tw, 16):
                if ((cx // 16) + (cy // 16)) % 2 == 0:
                    cd.rectangle([cx, cy, cx + 15, cy + 15], fill=(224, 229, 236))
        im = Image.open(pth).convert("RGBA")
        im_fit = ImageOps.contain(im, (tw - 24, th - 46))
        px = (tw - im_fit.width) // 2
        py = 26 + (th - 32 - im_fit.height) // 2
        cell.paste(im_fit, (px, py), im_fit)
        cd.rectangle([0, 0, tw, 24], fill=(15, 23, 42))
        cd.text((8, 6), f"{name} ({sz[0]}x{sz[1]})", fill=(255, 255, 255))
        sheet.paste(cell, (x0, y0))

    sheet_out = pathlib.Path(r"C:\Users\fadhl\.gemini\antigravity\brain\9504d467-fe68-4918-92f2-9a27857dbed3\cutout_audit_sheet.png")
    sheet.save(sheet_out)
    print("AUDIT SHEET:", sheet_out)


if __name__ == "__main__":
    main()
