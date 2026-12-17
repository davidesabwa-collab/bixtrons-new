"""Draws Bixtron's own flat illustrations (SVG) for product lines, services and catalogue items."""
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'assets', 'images', 'catalog')
B, G, R, K, S, W = '#1973ac', '#2bac4d', '#ed1e24', '#27323f', '#cfe3f1', '#ffffff'


def r(x, y, w, h, f, rx=6, extra=''):
    return f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{rx}" fill="{f}" {extra}/>'


def c(x, y, rad, f, extra=''):
    return f'<circle cx="{x}" cy="{y}" r="{rad}" fill="{f}" {extra}/>'


def p(d, f='none', s=None, w=8):
    st = f' stroke="{s}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round"' if s else ''
    return f'<path d="{d}" fill="{f}"{st}/>'


def t(x, y, txt, size, f=W):
    return f'<text x="{x}" y="{y}" font-family="Arial,sans-serif" font-weight="700" font-size="{size}" fill="{f}" text-anchor="middle">{txt}</text>'


ICONS = {
    'ppe': p('M48 112c0-40 32-66 72-66s72 26 72 66z', B) + r(108, 40, 24, 40, G) + r(36, 108, 168, 20, K, 10)
           + r(58, 142, 56, 34, S, 16, f'stroke="{K}" stroke-width="8"') + r(126, 142, 56, 34, S, 16, f'stroke="{K}" stroke-width="8"') + p('M114 156h12', s=K),
    'loto': p('M84 112V82c0-48 72-48 72 0v30', s=K, w=16) + r(62, 108, 116, 92, R, 14) + c(120, 144, 14, W) + r(114, 148, 12, 28, W, 4)
            + p('M178 160l32 24-18 28-30-20z', G),
    'shower': p('M62 214V46h88v26', s=B, w=14) + p('M118 72h64l-10 24h-44z', K) + ''.join(p(f'M{x} 112l-6 26', s=S, w=9) for x in (136, 156, 176))
              + r(86, 150, 100, 26, G, 12) + p('M112 150c0-16 8-22 12-34M160 150c0-16-8-22-12-34', s=B, w=7),
    'eyewash': r(52, 118, 136, 34, G, 16) + p('M84 118c0-22 6-34 14-48M156 118c0-22-6-34-14-48', s=B, w=10) + r(110, 152, 20, 62, K, 4) + r(82, 208, 76, 14, K, 6)
               + p('M58 66c20-30 62-30 82 0-20 30-62 30-82 0z', W, K, 7) + c(99, 66, 11, B),
    'combined': p('M58 218V34h86v22', s=B, w=12) + p('M112 56h62l-10 22h-42z', K) + ''.join(p(f'M{x} 90l-5 24', s=S, w=8) for x in (128, 144, 160))
                + r(58, 140, 112, 26, G, 12) + p('M92 140c0-14 6-20 10-28M142 140c0-14-6-20-10-28', s=B, w=7) + r(30, 214, 90, 12, K, 5),
    'fire': r(78, 82, 78, 130, R, 26) + r(96, 56, 42, 30, K, 6) + p('M96 66H62c-18 0-20 16-20 46', s=K, w=10) + p('M134 58h38', s=K, w=12) + r(92, 122, 50, 46, W, 6) + p('M117 130c14 14 12 30 0 30s-14-12-6-22c2 8 8 8 6-8z', R),
    'alarm': r(54, 70, 132, 132, R, 20) + r(76, 92, 88, 88, W, 10) + c(120, 136, 26, K) + c(120, 136, 12, R) + p('M36 54l18 16M204 54l-18 16M120 30v22', s=K, w=10),
    'suppression': r(36, 44, 168, 22, K, 8) + r(108, 66, 24, 30, K, 4) + p('M84 108h72l-14 22h-44z', R) + ''.join(p(f'M{x} {y}l{dx} 26', s=B, w=9) for x, y, dx in ((86, 146, -14), (120, 150, 0), (154, 146, 14), (100, 190, -12), (140, 190, 12))),
    'firstaid': r(92, 50, 56, 36, 'none', 8, f'stroke="{K}" stroke-width="12"') + r(34, 76, 172, 132, G, 18) + r(104, 104, 32, 78, W, 4) + r(81, 127, 78, 32, W, 4),
    'spill': r(52, 58, 82, 130, B, 14) + r(52, 92, 82, 10, K, 2) + r(52, 148, 82, 10, K, 2) + p('M160 92c20 28 30 40 30 56a30 30 0 01-60 0c0-16 10-28 30-56z', G) + p('M30 204c40-16 72 12 112 0s58-4 68 4', s=K, w=10),
    'gas': r(68, 46, 104, 166, K, 20) + r(84, 66, 72, 56, S, 8) + t(120, 104, '20.9', 30, K) + c(100, 150, 11, G) + c(140, 150, 11, R) + ''.join(p(f'M{x} 178v18', s=S, w=7) for x in (96, 112, 128, 144)) + r(102, 30, 36, 18, B, 6),
    'noise': r(92, 34, 56, 40, K, 24) + r(78, 70, 84, 144, B, 18) + r(92, 88, 56, 44, W, 6) + t(120, 119, 'dB', 28, K) + c(104, 158, 9, W) + c(136, 158, 9, W) + p('M54 40c-14 16-14 34 0 50M186 40c14 16 14 34 0 50', s=G, w=9),
    'temperature': r(96, 28, 48, 150, W, 24, f'stroke="{K}" stroke-width="10"') + c(120, 180, 40, W, f'stroke="{K}" stroke-width="10"') + c(120, 180, 24, R) + r(111, 80, 18, 100, R, 8) + p('M160 58h30M160 88h20M160 118h30', s=B, w=9),
    'rapidtest': r(66, 36, 108, 176, W, 20, f'stroke="{K}" stroke-width="10"') + r(94, 62, 52, 74, S, 10) + p('M102 86h36', s=R, w=8) + p('M102 112h36', s=R, w=8) + c(120, 172, 20, B) + t(78, 60, 'C', 20, K),
    'breathalyzer': r(68, 70, 104, 146, K, 20) + r(98, 24, 44, 50, B, 6) + r(82, 90, 76, 52, S, 8) + t(120, 127, '0.00', 30, K) + c(120, 176, 18, G),
    'datalogger': r(46, 58, 148, 132, B, 18) + r(64, 76, 112, 70, W, 8) + p('M74 132l22-22 20 12 24-34 26 16', s=G, w=8) + c(90, 168, 9, W) + c(120, 168, 9, W) + c(150, 168, 9, R),
    'fumehood': r(36, 36, 168, 176, K, 12) + r(54, 66, 132, 96, S, 6) + r(54, 66, 132, 30, B, 2) + p('M94 142l12-26v-12h-8M106 116l14 26zM84 142h40', s=K, w=6) + p('M148 118v24h20v-24', s=K, w=6) + r(54, 176, 60, 22, W, 4) + r(126, 176, 60, 22, W, 4) + r(92, 20, 56, 18, K, 4),
    'bsc': r(36, 30, 168, 132, W, 14, f'stroke="{K}" stroke-width="10"') + r(56, 66, 128, 74, S, 6) + r(56, 46, 128, 12, G, 4) + p('M60 162v54M180 162v54', s=K, w=12) + c(120, 104, 9, R) + ''.join(c(120 + dx, 104 + dy, 16, 'none', f'stroke="{R}" stroke-width="7"') for dx, dy in ((0, -18), (16, 10), (-16, 10))),
    'laminar': r(40, 40, 160, 46, B, 10) + r(40, 40, 22, 130, B, 4) + r(178, 40, 22, 130, B, 4) + ''.join(p(f'M{x} 100v42m-9-10l9 10 9-10', s=G, w=7) for x in (86, 120, 154)) + r(30, 162, 180, 22, K, 6) + p('M54 184v32M186 184v32', s=K, w=12),
    'electrical': p('M120 26l76 28v62c0 52-38 82-76 100-38-18-76-48-76-100V54z', B) + p('M132 60l-44 72h30l-10 52 46-76h-30z', '#ffd21f'),
    'storage': r(44, 40, 152, 168, K, 12) + p('M120 54v140', s=S, w=6) + r(100, 108, 10, 30, W, 3) + r(130, 108, 10, 30, W, 3) + p('M78 66l-14 28h12l-4 24 18-32H78z', '#ffd21f') + r(152, 70, 28, 40, R, 5) + p('M56 214h28M156 214h28', s=K, w=12),
    'liveline': p('M50 196L172 74', s='#ffd21f', w=20) + p('M50 196l22-22', s=K, w=26) + p('M168 78c-4-30 36-52 54-24', s=K, w=14) + p('M28 50h184', s=B, w=9) + p('M96 24l-8 26M150 26l8 24', s=R, w=8),
    'voltage': p('M62 214l70-118', s=K, w=34) + p('M132 96l26-44', s=R, w=18) + p('M158 52l14-24', s=K, w=8) + p('M184 70l24-8M180 96l24 10M150 30l-6-18', s='#ffd21f', w=10) + c(104, 143, 9, G),
    'earthing': p('M58 40h124', s=K, w=14) + p('M78 40c0 60 42 40 42 96M162 40c0 60-42 40-42 96', s=G, w=12) + p('M120 136v34M70 170h100M88 192h64M106 214h28', s=K, w=12),
    'mats': p('M50 92h140l30 96H20z', B) + p('M58 112h126M50 134h142M42 158h158', s=S, w=6) + p('M126 26l-30 46h22l-6 34 30-50h-22z', '#ffd21f'),
    'ventilation': c(120, 120, 92, W, f'stroke="{K}" stroke-width="14"') + ''.join(p('M120 120c-4-36 8-62 36-66 16 20 2 52-36 66z', B).replace('<path ', f'<path transform="rotate({a} 120 120)" ') for a in (0, 90, 180, 270)) + c(120, 120, 18, K),
    'audit': r(52, 40, 136, 176, W, 14, f'stroke="{K}" stroke-width="10"') + r(92, 26, 56, 28, K, 6) + ''.join(p(f'M76 {y}l12 12 20-24', s=G, w=9) + p(f'M122 {y}h42', s=K, w=8) for y in (88, 130, 172)),
    'training': r(30, 36, 180, 116, K, 10) + p('M54 118l34-34 26 20 44-44', s=G, w=10) + c(70, 172, 20, B) + p('M38 222c0-42 64-42 64 0z', B) + c(160, 172, 20, B) + p('M128 222c0-42 64-42 64 0z', B),
    'knee': r(62, 40, 116, 160, B, 50) + c(120, 110, 40, K) + c(120, 110, 18, G) + r(40, 62, 160, 20, K, 10) + r(40, 150, 160, 20, K, 10),
    'elbow': p('M60 46c80 0 130 40 130 100l-60 54c0-50-30-90-90-100z', B) + c(128, 116, 30, K) + p('M52 96h60M110 190h62', s=G, w=14),
    'iso': c(120, 98, 70, B) + c(120, 98, 52, W) + t(120, 112, 'ISO', 38, B) + p('M82 154l-18 66 34-16 18 30 12-70z', G) + p('M158 154l18 66-34-16-18 30-12-70z', G),
}

os.makedirs(OUT, exist_ok=True)
for name, body in ICONS.items():
    svg = f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" width="240" height="240">{body}</svg>'
    with open(os.path.join(OUT, name + '.svg'), 'w', encoding='utf8') as fh:
        fh.write(svg)
print(len(ICONS), 'illustrations written to', OUT)
