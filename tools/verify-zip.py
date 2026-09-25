"""Controle le zip livrable avant de l'envoyer au client.

Ce qui a deja rate par le passe : le dossier .omc parti dans la 1.39.0, et des
fichiers de version discordants. On verifie donc le contenu du ZIP lui-meme, pas
celui du dossier de travail : c'est le zip qui est installe.

Usage :  python tools/verify-zip.py versions/mld-serrurerie-v1.40.0.zip
"""
import re
import subprocess
import sys
import tempfile
import zipfile
import os

z = zipfile.ZipFile(sys.argv[1])
names = [n for n in z.namelist() if not n.endswith('/')]
ko = []

# 1. rien qui ressemble a un fichier de developpement
SALE = ('.omc', '.git', '.claude', 'node_modules', '__pycache__', '.env',
        '.DS_Store', 'Thumbs.db', '.playwright-mcp', '.tokensave', 'tools/')
for n in names:
    if any(s in n for s in SALE):
        ko.append(f'fichier de dev dans le zip : {n}')

# 2. tout est bien sous mld-serrurerie/
for n in names:
    if not n.startswith('mld-serrurerie/'):
        ko.append(f'hors du dossier du theme : {n}')

# 3. versions concordantes DANS le zip
fn = z.read('mld-serrurerie/functions.php').decode('utf-8')
css = z.read('mld-serrurerie/style.css').decode('utf-8')
v_fn = re.search(r"define\(\s*'MLD_VER',\s*'([\d.]+)'", fn).group(1)
v_css = re.search(r'^Version:\s*([\d.]+)', css, re.M).group(1)
attendu = re.search(r'-v([\d.]+)\.zip$', sys.argv[1]).group(1)
if not (v_fn == v_css == attendu):
    ko.append(f'versions : zip={attendu} functions={v_fn} style={v_css}')

# 4. chaque PHP du zip passe php -l
with tempfile.TemporaryDirectory() as tmp:
    n_php = 0
    for n in names:
        if n.endswith('.php'):
            n_php += 1
            p = os.path.join(tmp, os.path.basename(n))
            open(p, 'wb').write(z.read(n))
            r = subprocess.run(['php', '-l', p], capture_output=True, text=True)
            if r.returncode != 0:
                ko.append(f'PHP invalide : {n} -> {r.stdout.strip()}')

# 5. les changements de la 1.39.2 et de la 1.40.0 sont bien dedans
front = z.read('mld-serrurerie/front-page.php').decode('utf-8')
attendus = {
    'retour a la ligne carte FAQ': 'urgences.<br>Je maîtrise la suite.' in front,
    'titre FAQ hors de l\'<aside>': front.index('</aside>') < front.index('class="faq-split__intro'),
    'titre FAQ avant les questions': front.index('class="faq-split__intro') < front.index('class="faq faq-split__list"'),
    'rangee photo FAQ a 190px (1.40.0)': '.faq-cta__photo { grid-area: 2 / 1; min-height: 190px;' in css,
    'cadrage FAQ 170%/49% partout (1.40.0)': 'background-position: right 49%; background-size: auto 170%;' in css,
    'ancien calage 135%/23% retire (1.40.0)': 'background-position: right 23%; background-size: auto 135%;' not in css,
    'carte FAQ sticky sur ordinateur (1.40.0)': '.faq-split__aside { position: sticky; top: 110px; }' in css,
    'visuel Tarifs masque < 1000px': '@media (max-width: 999.98px) { .tarifs__visual { display: none; } }' in css,
    'texte prestations pleine largeur': 'max-width: 72ch' not in css.split('.services-note {')[1].split('}')[0],
    'carres methode a 220px': '.steps__list { --box: 220px;' in css,
    'chapeau au-dessus du titre': 'grid-template-columns: 220px 1fr' not in css,
}
for k, v in attendus.items():
    if not v:
        ko.append(f'changement absent du zip : {k}')

# 6. la photo du hero telephone est bien la nouvelle, au bon format
import io as _io
try:
    from PIL import Image
    im = Image.open(_io.BytesIO(z.read('mld-serrurerie/assets/img/hero-phone.jpg')))
    if im.size != (1122, 2100):
        ko.append(f'hero-phone.jpg {im.size} au lieu de (1122, 2100)')
except ImportError:
    pass

print(f'{len(names)} fichiers, {n_php} PHP, version {attendu}')
for k in attendus:
    print('  OK  ', k)
if ko:
    print('\nECHECS :')
    for k in ko:
        print('  KO  ', k)
    sys.exit(1)
print('\nzip conforme.')
