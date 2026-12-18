"""
Génère la version "carte" d'une image de voiture détourée (fond transparent).

Toutes les voitures ressortent avec le même cadrage :
  - toile 16:9 (720x405), fond transparent ;
  - voiture à la même largeur, posée sur la même ligne de sol ;
  - contours adoucis si le détourage est "en escalier" ;
  - ombre au sol douce et identique pour tous les véhicules.

Usage (Pillow requis : pip install pillow) :
  python tools/car_card_thumbnail.py public/img/car/1/mustang-wobg.webp

Options (pour harmoniser une voiture avec les autres) :
  --flip        retourne l'image horizontalement (toutes les voitures regardent vers la droite)
  --rotate=DEG  redresse la voiture (degrés, sens antihoraire ; appliqué après --flip)
  --strip-shadow  retire l'ombre d'origine du détourage (remplacée par l'ombre commune)

  python tools/car_card_thumbnail.py --flip --strip-shadow public/img/car/3/firebird-wobg.webp

Crée public/img/car/1/mustang-wobg-card.webp à côté de l'original (qui n'est pas modifié).
Le site utilise automatiquement la version "-card" si elle existe (voir Car::cardThumbnail).
"""

import math
import sys
from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageOps

CANVAS = (720, 405)
TARGET_AREA = 0.37      # surface visible de la voiture, en part de la toile (taille perçue identique)
MAX_CAR_WIDTH = 0.90    # garde-fous
MAX_CAR_HEIGHT = 0.75
GROUND_LINE = 0.86      # contact du pneu avant, en part de la hauteur
SHADOW_OPACITY = 0.6


def opaque_bbox(alpha: Image.Image, threshold: int):
    return alpha.point(lambda v: 255 if v > threshold else 0).getbbox()


def smooth_jagged_edges(img: Image.Image) -> Image.Image:
    """Adoucit un masque presque binaire (détourage sans anticrénelage)."""
    alpha = img.getchannel("A")
    hist = alpha.histogram()
    semi = sum(hist[1:255]) / (img.width * img.height)
    if semi > 0.02:  # déjà anticrénelé : on n'y touche pas
        return img
    alpha = alpha.filter(ImageFilter.MinFilter(3)).filter(ImageFilter.GaussianBlur(0.9))
    out = img.copy()
    out.putalpha(alpha)
    return out


def tire_contacts(img: Image.Image):
    """Points de contact au sol des deux pneus visibles (voiture tournée vers la droite) :
    le point le plus bas (pneu avant) et le plus bas nettement à sa gauche (pneu arrière)."""
    alpha = img.getchannel("A").load()
    bottoms = {}
    for x in range(img.width):
        for y in range(img.height - 1, -1, -1):
            if alpha[x, y] > 200:
                bottoms[x] = y
                break
    xs = sorted(bottoms)
    front_x = max(xs, key=lambda x: (bottoms[x], -x))
    width = xs[-1] - xs[0]
    rear_candidates = [x for x in xs if x < front_x - width * 0.22]
    rear_x = max(rear_candidates, key=lambda x: bottoms[x]) if rear_candidates else xs[0]
    return (rear_x, bottoms[rear_x]), (front_x, bottoms[front_x])


def ground_shadow(size, rear, front) -> Image.Image:
    """Ombre douce qui suit la ligne entre les deux pneus, plus un léger halo sous la voiture."""
    layer = Image.new("RGBA", size, (0, 0, 0, 0))
    draw = ImageDraw.Draw(layer)
    (x0, y0), (x1, y1) = rear, front
    dx, dy = x1 - x0, y1 - y0
    length = math.hypot(dx, dy) or 1
    ux, uy = dx / length, dy / length         # le long de la voiture
    nx, ny = -uy, ux                          # perpendiculaire
    cx, cy = (x0 + x1) / 2, (y0 + y1) / 2
    half_len, half_thick = length * 0.72, size[1] * 0.03
    points = []
    for i in range(72):
        t = 2 * math.pi * i / 72
        a, b = math.cos(t) * half_len, math.sin(t) * half_thick
        points.append((cx + a * ux + b * nx, cy + a * uy + b * ny))
    draw.polygon(points, fill=(0, 0, 0, int(255 * SHADOW_OPACITY)))
    return layer.filter(ImageFilter.GaussianBlur(half_thick * 1.1))


def strip_shadow(img: Image.Image) -> Image.Image:
    """Rend transparents les pixels d'ombre : sombres ET semi-transparents.
    La carrosserie et les pneus (opaques) ne sont pas touchés."""
    out = img.copy()
    px = out.load()
    for y in range(out.height):
        for x in range(out.width):
            r, g, b, a = px[x, y]
            if 0 < a < 235 and max(r, g, b) < 70:
                px[x, y] = (r, g, b, 0)
    return out


def build_card(src: Path, flip: bool = False, rotate: float = 0.0, no_shadow: bool = False,
               out: Path | None = None) -> Path:
    img = Image.open(src).convert("RGBA")
    if no_shadow:
        img = strip_shadow(img)
    img = smooth_jagged_edges(img)
    if flip:
        img = ImageOps.mirror(img)
    if rotate:
        img = img.rotate(rotate, resample=Image.BICUBIC, expand=True)

    alpha = img.getchannel("A")
    img = img.crop(opaque_bbox(alpha, 8))
    body = opaque_bbox(img.getchannel("A"), 200)   # carrosserie et roues, sans l'ombre d'origine
    body_w, body_h = body[2] - body[0], body[3] - body[1]
    area = sum(1 for v in img.getchannel("A").getdata() if v > 200)

    # Même surface visible pour toutes les voitures, dans la limite des garde-fous.
    scale = min(
        math.sqrt(CANVAS[0] * CANVAS[1] * TARGET_AREA / area),
        CANVAS[0] * MAX_CAR_WIDTH / body_w,
        CANVAS[1] * MAX_CAR_HEIGHT / body_h,
    )
    img = img.resize((round(img.width * scale), round(img.height * scale)), Image.LANCZOS)
    if scale > 1.2:  # image source trop petite : on récupère un peu de netteté
        img = img.filter(ImageFilter.UnsharpMask(radius=1.2, percent=60, threshold=2))

    body = opaque_bbox(img.getchannel("A"), 200)
    rear, front = tire_contacts(img)

    x = round((CANVAS[0] - (body[2] - body[0])) / 2 - body[0])
    y = round(CANVAS[1] * GROUND_LINE - front[1])

    canvas = Image.new("RGBA", CANVAS, (0, 0, 0, 0))
    canvas.alpha_composite(ground_shadow(CANVAS, (rear[0] + x, rear[1] + y), (front[0] + x, front[1] + y)))
    canvas.alpha_composite(img, (x, y))

    out = out or src.with_name(src.stem + "-card.webp")
    canvas.save(out, "WEBP", quality=88, method=6)
    return out


if __name__ == "__main__":
    options = [a for a in sys.argv[1:] if a.startswith("--")]
    files = [a for a in sys.argv[1:] if not a.startswith("--")]
    if not files:
        sys.exit(__doc__)
    flip = "--flip" in options
    rotate = next((float(o.split("=", 1)[1]) for o in options if o.startswith("--rotate=")), 0.0)
    for arg in files:
        path = build_card(Path(arg), flip=flip, rotate=rotate, no_shadow="--strip-shadow" in options)
        print(f"{arg} -> {path} ({path.stat().st_size // 1024} Ko)")
