#!/usr/bin/env python3
"""Scale shoot.mjs's raw captures into the product page's images.

Section shots: 1440x1000 -> exactly 1140x792, LANCZOS, progressive JPEG q82.
Cards: 1200x800 and 1200x900, written as captured.
Palettes: eight tiles four across, 12px gutters, a label under each, exactly
1140 wide.

    python3 .dev/publish/finish.py <raw-dir>
"""

import os
import sys

from PIL import Image, ImageDraw, ImageFont

raw = sys.argv[1]
out = os.path.join(os.path.dirname(os.path.abspath(__file__)), "images")
os.makedirs(out, exist_ok=True)


def save(im, name):
    path = os.path.join(out, name + ".jpg")
    im.convert("RGB").save(path, quality=82, progressive=True, optimize=True)
    print("%s.jpg %dx%d" % (name, im.width, im.height))


for f in sorted(os.listdir(raw)):
    if not f.endswith(".png") or f.startswith("palette-"):
        continue
    name = f[:-4]
    im = Image.open(os.path.join(raw, f))
    if name == "card-800":
        save(im, "lagoon-free-logistics-wordpress-theme")
    elif name == "card-900":
        save(im, "lagoon-free-logistics-wordpress-theme-card")
    else:
        assert im.size == (1440, 1000), (f, im.size)
        save(im.resize((1140, 792), Image.LANCZOS), name)

PALETTES = [
    ("colors-1-lagoon", "Lagoon"), ("colors-2-harbour", "Harbour"), ("colors-3-tanker", "Tanker"),
    ("colors-4-cargo", "Cargo"), ("colors-5-customs", "Customs"), ("colors-6-plum", "Plum"),
    ("colors-7-night-port", "Night port"), ("colors-8-deep-sea", "Deep sea"),
]
GAP, COLS, WIDTH, LABEL = 12, 4, 1140, 30
tile_w = (WIDTH - GAP * (COLS - 1)) // COLS          # 276
tile_h = round(tile_w * 1000 / 1440)                  # 192
rows = (len(PALETTES) + COLS - 1) // COLS
height = rows * (tile_h + LABEL) + (rows - 1) * GAP
grid = Image.new("RGB", (WIDTH, height), "white")
draw = ImageDraw.Draw(grid)
try:
    font = ImageFont.truetype("/System/Library/Fonts/Supplemental/Arial Bold.ttf", 16)
except OSError:
    font = ImageFont.load_default()
left_over = WIDTH - (tile_w * COLS + GAP * (COLS - 1))
for i, (slug, label) in enumerate(PALETTES):
    tile = Image.open(os.path.join(raw, "palette-%s.png" % slug)).resize((tile_w, tile_h), Image.LANCZOS)
    col, row = i % COLS, i // COLS
    x = col * (tile_w + GAP) + (left_over if col == COLS - 1 else 0)
    y = row * (tile_h + LABEL + GAP)
    grid.paste(tile, (x, y))
    draw.text((x, y + tile_h + 7), label, fill="#1d2230", font=font)
save(grid, "lagoon-block-theme-colour-palettes")
