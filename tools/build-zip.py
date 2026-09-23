"""Fabrique versions/mld-serrurerie-vX.Y.Z.zip a partir du dossier du theme.

Ecrit le 18/09/2026. Jusqu'ici les zips etaient assembles a la main, et la 1.39.0 est
partie avec le dossier de developpement .omc a l'interieur : il a fallu la refaire. Le
tri est donc une LISTE BLANCHE d'extensions plus une liste noire de dossiers, pas un
« copie tout sauf ce que j'ai pense a exclure ».

La version n'est pas un argument : elle est lue dans functions.php, et style.css doit
annoncer la meme, sinon on s'arrete. C'est la meme regle que le controle de build.

Usage :  python tools/build-zip.py
"""
import io
import os
import re
import zipfile

THEME = 'mld-serrurerie'
OUT_DIR = 'versions'                      # jamais la racine du depot
EXT_OK = {'.php', '.css', '.js', '.txt', '.jpg', '.jpeg', '.png', '.webp', '.svg', '.woff2', '.ico'}
DIRS_KO = {'.omc', '.git', '.claude', 'node_modules', '__pycache__', '.playwright-mcp', '.tokensave'}
FILES_KO = {'.DS_Store', 'Thumbs.db', '.gitignore', '.env'}


def version():
    fn = io.open(f'{THEME}/functions.php', encoding='utf-8').read()
    css = io.open(f'{THEME}/style.css', encoding='utf-8').read()
    v = re.search(r"define\(\s*'MLD_VER',\s*'([\d.]+)'\s*\)", fn).group(1)
    v_css = re.search(r'^Version:\s*([\d.]+)', css, re.M).group(1)
    if v != v_css:
        raise SystemExit(f'ARRET : functions.php dit {v}, style.css dit {v_css}')
    return v


def collect():
    keep, skip = [], []
    for root, dirs, files in os.walk(THEME):
        dirs[:] = [d for d in dirs if d not in DIRS_KO]
        for f in files:
            path = os.path.join(root, f).replace('\\', '/')
            if f in FILES_KO or os.path.splitext(f)[1].lower() not in EXT_OK:
                skip.append(path)
            else:
                keep.append(path)
    return sorted(keep), sorted(skip)


v = version()
keep, skip = collect()
os.makedirs(OUT_DIR, exist_ok=True)
dest = f'{OUT_DIR}/{THEME}-v{v}.zip'
with zipfile.ZipFile(dest, 'w', zipfile.ZIP_DEFLATED) as z:
    for p in keep:
        z.write(p, p)
print(f'{dest}  version {v}  {len(keep)} fichiers  {os.path.getsize(dest) / 1024:.0f} Ko')
for p in skip:
    print('  ecarte :', p)
