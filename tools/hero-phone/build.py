"""Regenere mld-serrurerie/assets/img/hero-phone.jpg (hero TELEPHONE, < 1000px).

Le cadrage a ete repris trois fois (1.38.2, 1.38.3, 1.39.2) sans script : ce fichier
comble ce manque. L'entree est source-v1.38.3.jpg, l'etat livre en 1.38.3, jamais
modifie. Le script est donc idempotent : le relancer redonne le meme resultat.

Reperes mesures sur la source (pixels, canevas 1122x2100) :
    sommet du crane 185, lunettes 285-340, bouche 390-410, bas de la barbe 470.

Contrainte resolue en 1.39.2 (retour Gautheier : « il faut qu'on voit son visage ») :
sur un iPhone 14 le hero fait 390x850, donc `cover` reduit l'image de 0,4048 et la
3e ligne du H1 (« Depannage 24h/24 et 7j/7 ») occupe la bande 130-148px. Il faut
    menton  <= 130px  ->  la ligne passe sous la barbe, plus devant la bouche
    crane   >= 20px   ->  la tete n'est pas collee a l'en-tete, et n'est jamais coupee
Le visage fait 115px de haut a l'echelle 1 : les deux conditions ne tiennent ensemble
que si on reduit legerement le sujet, d'ou SCALE. A 0,94 le visage perd 6% (21,9% de
la largeur d'ecran contre 23,3%), ce qui est invisible, et on gagne les 25px de garde.

Le sujet reste colle au bord DROIT (il l'etait deja, la colonne 1121 est occupee) :
l'ancrage a droite est donc conserve tel quel.
"""
from PIL import Image

SCALE, DY = 0.94, -113          # reduction du sujet, puis decalage vertical en pixels source
SRC = 'tools/hero-phone/source-v1.38.3.jpg'
DST = 'mld-serrurerie/assets/img/hero-phone.jpg'

src = Image.open(SRC).convert('RGB')
W, H = src.size                  # 1122x2100 : ratio impose, sinon `cover` rogne et le zoom revient
out = Image.new('RGB', (W, H), (1, 1, 1))          # #010101 = le noir des bords de la photo
out.paste(src.resize((int(W * SCALE), int(H * SCALE)), Image.LANCZOS),
          (W - int(W * SCALE), DY))                 # cale a droite, remonte de DY
out.save(DST, quality=86, optimize=True, progressive=True)
print(f'{DST} {out.size} scale={SCALE} dy={DY}')
