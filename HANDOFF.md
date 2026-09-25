# MLD Serrurerie: session handoff

**Written 2026-09-07, mis a jour 2026-09-25.** Read this first, then run `php build-preview.php` to confirm the tree is green before touching anything.

---

## 1. Where things stand

- Current version: **1.40.0**, zip at `versions/mld-serrurerie-v1.40.0.zip`. Tout est commite et fusionne dans `main` (PR sur GitHub).
- 1.40.0 : retours de Gautheier du 24/09. Detail en section 1.0 ci-dessous.

### 1.0 Session du 2026-09-25 (1.39.2 -> 1.40.0) : retours Gautheier

Verifie : 111/111 dans `build-preview.php`, `test-google-reviews.php` et `test-contact-form.php` a 0, zip relu par `tools/verify-zip.py`, mesures JS dans le navigateur (aucune capture).

- **Carte FAQ, telephone : « reduire la hauteur de l'image sans masquer son visage ».** Le retour a la ligne de la 1.39.2 etait bien en ligne (mesure a 375px : 3 lignes). Ce qui ne passait pas, c'est la PHOTO : 300 -> 240px ne se voyait pas, parce qu'a `135% / 23%` le quart haut de la rangee etait du noir pur (6% a 24,5% de la source, au-dessus du crane). On ne pouvait pas raccourcir sans rapetisser le sujet. Solution : le cadrage bureau deja valide, `right 49% / auto 170%`, passe dans la regle de BASE (l'override du palier 960px est supprime), et la rangee passe a **190px**. 190 x 1,70 = 323px dessines contre 240 x 1,35 = 324px avant : le serrurier garde exactement sa taille et sa largeur a l'ecran (bouton inchange), seul le noir au-dessus part. Carte a 375px : 463 -> **413px** (521px avant la 1.39.2). Tranche visible 20,2% a 79,0% : tete (24,5%) et sujet (fin a 77%) entiers. **Ne pas depasser ~175%** : la fenetre repasse sous 77% et coupe le buste.
- **Carte FAQ, ordinateur : « image en sticky pour qu'elle suive au scroll ».** `.faq-split__aside { position: sticky; top: 110px; }` sous `@media (min-width: 960px) and (min-height: 700px)`. Ca marche sans JS parce que la zone de grille de l'aside couvre les deux rangees (titre + questions) alors que `align-items: start` le laisse a 520px : ~570px de course a 1440x900. Mesure : la carte tient a 110px (58px d'en-tete retracte + air) puis se libere pile quand la liste de questions finit, sans deborder sur la section suivante. La garde `min-height: 700px` evite qu'une carte de 520px collee a 110px sorte de l'ecran sur un portable bas.
- **Piege :** en mesurant dans un onglet cache, `.reveal` n'est jamais `is-visible` (pas d'IntersectionObserver ni de rAF) : la carte parait collee a 134px, soit 110 + le `translateY(24px)` de l'apparition. Ce n'est pas un bug.
- `build-preview.php` est en realite **entierement CRLF** et `tools/verify-zip.py` a ete mis a jour (190px, 170%/49% partout, 135%/23% absent, sticky present).
- 1.39.2 : retours de Gautheier du 18/09, tous des reglages d'image et de mise en page (aucun texte client touche). Detail en section 1.1 ci-dessous.
- **Nouveau : `tools/`.** Trois scripts qui comblent des manques signales ici depuis des semaines. `tools/hero-phone/build.py` regenere `hero-phone.jpg` (le cadrage avait ete repris trois fois a la main, sans trace) ; `tools/build-zip.py` fabrique le zip par LISTE BLANCHE d'extensions, ce qui rend impossible la fuite du type `.omc` de la 1.39.0 ; `tools/verify-zip.py` relit le zip livrable et echoue s'il manque un des changements. `tools/` est hors de `mld-serrurerie/`, donc jamais empaquete.
- 1.39.1 : mentions legales completees (9.1 / 9.2, confirme par le client le 16/09/2026) : SIREN 943 292 318, SIRET 943 292 318 00020, contrat d'assurance n° 26076846899 (effet 24/07/2026, attestation valable jusqu'au **31/12/2026 : a remplacer par la nouvelle attestation au renouvellement**). Manquent encore le nom de l'assureur et la couverture geographique. `build-preview.php` rend aussi la page Mentions legales (5 pages).
- Branch `feat/mobile-ux-perf-v1.24.0`, HEAD `285e21d`. **Everything is uncommitted.** The whole v1.34.x line lives only in the working tree. A commit has never been requested: ask before making one.
- Verification is green: **111/111** checks in `build-preview.php` (5 pages rendered: accueil, services, tarifs, contact, mentions legales), both modes of `test-google-reviews.php` exit 0, `php test-contact-form.php` exit 0 (le vrai traitement du formulaire rejoue sur 4 soumissions : consentement RGPD, pot de miel, champs requis), all PHP in the zip lints clean.

### 1.1 Session du 2026-09-18 (1.39.1 -> 1.39.2) : retours Gautheier

Tous verifies a 111/111, `test-google-reviews.php` et `test-contact-form.php` a 0, zip relu par `tools/verify-zip.py`.

- **Carte FAQ, telephone.** Retour a la ligne apres « urgences. » (demande explicite) ET rangee photo `min-height` 300 -> 240px. Le retour a la ligne SEUL faisait l'inverse de ce qui etait demande : `.faq-cta__photo` a son propre `min-height`, qui l'emporte sur la piste `1fr`, donc la ligne en plus allongeait la CARTE sans reduire la photo. Carte telephone 521 -> 489px, photo -20%.
- **Carte FAQ, ordinateur.** `background-size` 135% -> 170% au-dessus de 960px, et `background-position` 23% -> **49%**. Les deux vont ensemble : la tranche visible vaut `p x (1 - 100/Z)` puis `100/Z`. Garder 23% a 170% aurait montre 9,5%-68,3% de la source et coupe le buste. A 49% on voit 20,2%-79,0% : tete a 24,5%, sujet fini a 77%, il tient en entier. **Au-dela de ~175% la fenetre repasse sous 77% et le coupe.** La regle de BASE reste a 135%/23% : le telephone garde son cadrage reduit, et le controle de build lit bien ces deux valeurs.
- **Bloc FAQ.** Le titre et le texte quittent l'`<aside>` pour passer au-dessus des questions (placement explicite en colonne 2 au-dessus de 960px). Consequence a signaler au client : l'ecart de 72px du point **1.8** de son document ne separe plus « carte photo -> titre » mais « titre -> questions ». La valeur est conservee, le controle a ete reecrit pour mesurer le nouveau couple.
- **Page Tarifs.** Le visuel cadenas est masque sous 1000px. Il n'est meme plus TELECHARGE la-bas : les deux images du bloc sont en `loading="lazy"`, or une image paresseuse dans un conteneur `display: none` n'a pas de boite, n'entre jamais dans la fenetre, donc n'est jamais demandee. Masque en CSS et non retire du balisage, sinon le controle 8.1 (qui cherche le `<picture>` dans le rendu) tombe.
- **Accueil, bloc « Mes prestations ».** Chapeau au-dessus du titre (la grille `220px 1fr` au-dessus de 760px est supprimee) et `.services-note` sans plafond de `72ch`. **A revoir a l'oeil :** le texte fait desormais ~155 caracteres par ligne dans un `wrap--wide` de 1320px, contre 45-85 confortables. Un plafond a `100ch` (~850px) est le repli si ca se lit mal.
- **Hero telephone.** `hero-phone.jpg` recadre : sujet a 94%, remonte de 113px source. Avant, la 3e ligne du H1 passait sur ses lunettes, son nez et sa bouche ; elle passe maintenant sous la barbe. Menton 189 -> 133px (la bande de texte commence a 130), garde au-dessus du crane 23px, **tete non coupee** : une premiere version l'etait, invisible sur une vignette, trouvee en mesurant. Le visage passe de 23,3% a 21,9% de la largeur d'ecran, donc dans le sens sur (l'ancienne plainte etait « trop zoome »). **Le cadrage BUREAU (`faq-wide.jpg`) n'est pas touche**, il reste celui valide par le client.
- **Accueil, « Ma methode ».** `--box` 340 -> 220px au-dessus de 1000px. Le chiffre passe de 143px a 92px face a un h3 de 37px : la hierarchie etait inversee. Tout le rail suit ce seul nombre. Section raccourcie d'environ 480px.

**Pieges rencontres, a ne pas re-decouvrir :**

- `build-preview.php` est en **CRLF** alors que les fichiers du theme sont en **LF**. Un remplacement multi-lignes ecrit en `
` ne matche rien. Travailler ligne par ligne, ou detecter la fin de ligne du fichier.
- Un `background-position` en pourcentage est un ALIGNEMENT, pas un decalage : il se recalcule des que `background-size` change. Ne jamais toucher l'un sans l'autre.

**Session du 2026-09-16 (1.38.4 → 1.39.0) : document client « Modifications mld serrurerie.docx », sections 1 a 9, revues une par une avec Saad.**

- Accueil : titre SEO, numero en toutes lettres dans l'en-tete, nouveau H1, compteur « 25 avis Google » visible sur telephone (il etait masque sous 400px), galerie d'avis qui defile (CSS seul, liste doublee), bulles sur 2 lignes (taille calculee, controle de largeur dans le build), chiffres cles en blanc (20 km, 0 €), textes au « je », H2 avec la commune, FAQ en H3, carte photo FAQ avec le serrurier en bas a droite (faq.jpg a 135% / 23%, ne pas recadrer le fichier), cartes de services cliquables vers `/services/#ancre`.
- Tarifs / Contact / Services : heros refaits sur un gabarit commun (chapeau, H1, accroche, bouton bleu, note Google). L'etagere d'avis sous le menu est retiree de ces 3 pages (la note est dans le hero) ; elle ne reste que sur les pages legales. Contact : H1 → H2 → 4 H3, `id="formulaire"` sur le formulaire.
- Services : ligne « Transparence tarifaire totale » retiree des 12 blocs, remplacee par un bloc de reassurance 2x2 avant l'appel a l'action ; ids d'ancre sur chaque bloc (liste unique verifiee contre l'accueil et le pied de page).
- SEO : `mld_seo_default()` est la source unique des titres et descriptions ; elle alimente aussi og:title, og:description, twitter:title/description/image et og:type=website. Les balises og: viennent de Yoast (aucune n'est codee dans le theme) : le diagnostic « desactiver les balises du theme » du cahier ne s'appliquait pas. Une saisie manuelle dans Yoast gagne toujours.
- Schema LocalBusiness : geo de la fiche Google, 8 villes typees, sameAs TikTok/Snapchat/AlloVoisins. **Adresse laissee a Fresnes : a trancher avec le client (« arbitrage annexe »).**
- Formulaires : un seul partial `template-parts/contact-form.php` pour la page Contact et la fenetre « Devis en ligne » ; case RGPD non cochee, obligatoire, reverifiee cote serveur, date de l'accord stockee sur la demande.
- WebP : about, cta, tarifs-visual, logo-white (logo en sans perte, identique au pixel la ou il est visible). `picture { display: contents }` global.
- **En attente du client :** SIRET (9.1, a confirmer avant de l'ecrire), assurance (9.2), adresse du schema (7.1), photo de cles pour le hero Tarifs. **Hors theme :** couverture du cache LWS (8.3), a regler dans le panneau LWS.

Zips built so far: 1.34.0 → 1.38.4 in `versions/`. The client has uploaded at least 1.34.0; later ones may not be live yet.

- 1.38.4 : la prestation « Dépannage et rideaux métalliques » manquait sur l'ACCUEIL (elle n'avait ete ajoutee qu'a la page Services en 1.37.2). Ajoutee dans `template-parts/service-cards.php` et dans la prose `.services-note`. Un controle de build la garde desormais sur les deux pages.
- 1.38.3 : sujet de `hero-phone.jpg` encore remonte et decale a droite (dx +110, dy -200 en pixels source). Seule la marge sombre sort du cadre, le sujet reste entier.
- 1.38.1 : « 24h/24 et 7J/7 » en gras, blanc, 1.12em dans l'accroche du hero (`.hero__sub strong`).
- 1.38.2 : le sujet de `hero-phone.jpg` passe en HAUT a droite (au lieu du bas). Le client l'a demande en voyant la 1.38.0 ; consequence assumee : la derniere ligne du H1 passe devant son menton. Le generateur est decrit dans la memoire projet, il n'y a pas de script versionne.
**Session du 2026-09-08 (1.37.3 → 1.38.0)**

- Hero accueil : le bouton d'appel et la note Google sont echanges. Ordre du DOM : H1, appel, accroche, note. Pas de `order` CSS, pour que la lecture au clavier suive l'affichage.
- Nouvel asset `hero-phone.jpg` (1122x2100) : le hero TELEPHONE a sa propre source, le sujet y est reduit a 74% et cale en bas a droite (le client trouvait le visage trop gros). `faq.jpg` reste inchange et sert toujours au bloc FAQ. Le rapport 1122x2100 est obligatoire, sinon `cover` recadre et le zoom revient.
- Le prechargement LCP de l'accueil pointe sur `hero-phone.jpg` sous 1000px (sinon on telechargerait deux images et la vraie LCP arriverait en retard).

**Session du 2026-09-08 (1.37.1 → 1.37.2)**

- `faq.jpg` refait en 1122x2100 pour le cadrage telephone du hero. Ne pas recadrer ce fichier, voir la note dans `style.css` au-dessus de `.hero .wrap`.
- Page Services : nouveau bloc « Dépannage et rideaux métalliques » (+ icone `shutter`).
- Page Tarifs : la grille complete du client remplace l'ancienne liste approximative. Les prix sont un tableau PHP en tete de `page-tarifs.php`, pas du HTML.
- Nouveaux assets : `logo-white.png` (logo blanc, cle doree conservee) et `tarifs-visual.jpg` (793x1983, la photo du cadenas prolongee par IA pour remplir la colonne pleine hauteur).
- `build-preview.php` rend desormais **trois** pages (accueil, services, tarifs) via `mld_render()`. Ajouter un modele = un appel de plus + ses controles.

## 2. BLOCKER — the live site is serving a stale homepage

**Nothing shipped since 5 Sept is visible on the homepage.** The client keeps reporting bugs that are actually the Sept 5 page.

The theme files upload fine. One cached object is stuck: the homepage HTML, held by the **LWS origin cache**.

| URL | origin | Cloudflare | content |
|---|---|---|---|
| `/` clean | HIT | HIT | old, `last-modified: Sat, 05 Sep 2026 18:46` |
| `/` + `?x=1` | MISS | MISS | correct |
| `/services/` | MISS | MISS | correct |

Key facts:

- There is **no caching plugin** in WordPress (no WP Rocket / LiteSpeed / W3TC signature in the HTML). A WordPress-side purge reaches nothing. Only the LWS panel clears this.
- Purging Cloudflare first is useless: it re-fetches `/` from LWS, gets the same stale copy, and re-caches it. The `Age` header resets, the content doesn't. The client has already done this twice and concluded "the purge does nothing".
- Order: purge **LWS first**, verify, then Cloudflare.

Verify with the CLEAN url — never with a cache-busting query string, which bypasses the very cache that's broken (this mistake cost a full round trip on 7 Sept):

```bash
curl -sI "https://mld-serrurerie.fr/" | grep -iE "x-cache-status|cf-cache-status|last-modified"
```

Want `x-cache-status: MISS` and today's `last-modified`. While it says `HIT` with Sept 5, nothing downstream matters.

## 3. What changed in 1.34.x

**1.34.0** — footer "Devis gratuit" label forced white; `.rating-bar` shelf removed from the homepage only (`! is_front_page()`), kept on every other page; social icons moved from the shelf to the footer brand column; hero Google badge given even spacing; header row-gap bug fixed.

**1.34.1** — `MLD_VER` constant introduced; logo URL gets `?ver=`.

**1.34.2** — locksmith photo (`faq.jpg`) becomes the homepage hero background; LCP preload repointed; he stays in the "Prêt à sécuriser" card.

**1.34.3** — removed a Google score card that was added by mistake (see §5); emphasis moved onto the review cards themselves (22px stars, explicit `5/5` per review).

**1.34.4** — hero eyebrow removed; new H1 and sub copy; call button brought above the fold on phone.

**1.34.5** — `.hero__lead` wrapper so the trust chips start below the fold.

**1.34.6** — `<br>` forcing "Chez vous en 15min chrono." onto its own line; hero spacing unified into one flex `gap`.

## 4. Traps that already bit once — do not repeat

**Never write theme files with Python text mode.** `io.open(p,'w')` converts the file to CRLF on Windows. `mld_parse_reviews()` splits on a regex containing **literal newline bytes**, so the conversion silently dropped 2 of 3 testimonials. Nothing errored, `php -l` passed, only the review-count assertion caught it. Use the Edit tool, or Python in binary mode (`'rb'`/`'wb'`). Detect with `grep -qU $'\r' <file>`; repair by replacing `b'\r\n'` with `b'\n'` in binary mode.

**Assets need their own cache key.** The logo URL had no version, so browsers kept the old image forever, surviving every server purge. `MLD_VER` in `functions.php` now versions CSS, JS **and** the logo `src`. It must stay equal to `Version:` in `style.css` — `build-preview.php` asserts it. Bump both when releasing.

**Report the number the client actually sees.** He got angry once over a metric that improved in one part while the total regressed. Related: `build-preview.php` under-reported the header height for a long time because its formula ignored a `row-gap`; and the fold budget was 28px too generous until corrected. If a check prints a number, make sure it's the end-to-end one.

**Screenshot-based verification is banned.** No Playwright, no Puppeteer, no headless-Chrome loops. Verify by reading markup/CSS and asserting in `build-preview.php`.

## 5. Client-feedback history (he flip-flops — check before "fixing")

- The Google score card in the reviews block has now flipped **three times**: present → removed 5 Sept at his request → re-added 7 Sept by me (a misread) → removed again. Tests currently assert it is **absent**. Don't re-add without an explicit ask.
- The hero Google badge is **left-aligned**. Centring it was tried and explicitly rejected.
- Header chrome numbers are client-approved; see the `project-mld-chrome-design` memory node before changing header/hero geometry.

## 6. Open items

1. **Timing claim is inconsistent.** The hero now says "15min chrono" but **13 other places still say 20 minutes**: the stats strip (`< 20 min`), the FAQ answer, the meta description for `accueil`, the `Locksmith` schema, and every "Réactivité maximale" block in `template-parts/service-details*.php`. Needs a client decision, then a global align.
2. **Hero photo is low-res.** `faq.jpg` is 562×455 and upscales ~3.4× on a desktop hero, so it looks soft; on desktop the headline also crosses his face, and a full-bleed background can't be shifted sideways at that width. The theme already has a split hero (`.hero--split`, used on `/services/`) that would show him sharp and uncovered. Offered, not yet decided.
3. **Tarifs and Contact heroes** still use the old cylinder photo (`hero.jpg`). Only the homepage was swapped, per the original ask.
4. **Client spec point 2 was never received.** His numbered phone spec skipped from 1 to 3. Ask Saad before assuming the list is complete.
5. **Nothing is committed to git.**

## 7. Workflow

```bash
php build-preview.php
```

Rebuilds `preview/mld-serrurerie.html` (single self-contained file, images inlined as data URIs) and runs 61 structural checks. Exit 0 = green. Send the HTML to the client with SendUserFile.

```bash
php -d zend.assertions=1 test-google-reviews.php defaults
php -d zend.assertions=1 test-google-reviews.php override
```

Both must exit 0. `override` proves the wp-admin settings still drive the rendered values.

**Release:** bump `Version:` in `style.css` **and** `MLD_VER` in `functions.php` to the same value, re-run the build, then zip into `versions/` (never the repo root), excluding dotfiles and `.omc/`:

```bash
python -c "
import os, zipfile
src='mld-serrurerie'; out='versions/mld-serrurerie-vX.Y.Z.zip'
files=[]
for root,dirs,fs in os.walk(src):
    dirs[:]=[d for d in dirs if not d.startswith('.')]
    for f in sorted(fs):
        if not f.startswith('.'): files.append(os.path.join(root,f))
with zipfile.ZipFile(out,'w',zipfile.ZIP_DEFLATED,compresslevel=9) as z:
    for p in sorted(files): z.write(p, p.replace(os.sep,'/'))
print(out, len(files), 'entries')
"
```

A correct zip has **34 entries** at 1.37.2 (31 a 1.34.6, puis `faq-wide.jpg`, `google-reviews.php`, `logo-white.png`, `tarifs-visual.jpg`) and no `.omc/` or dotfiles. Extract it and `php -l` every file before sending.

## 8. Key files

| File | Role |
|---|---|
| `mld-serrurerie/functions.php` | `MLD_VER`, contact constants, Google reviews settings + parser, SEO/schema, enqueues |
| `mld-serrurerie/header.php` | sticky `.site-chrome`, shelf gated `! is_front_page()` |
| `mld-serrurerie/front-page.php` | hero (`.hero__lead` wrapper), stats, FAQ CTA |
| `mld-serrurerie/footer.php` | footer columns, social icons, mobile call bar, devis modal |
| `mld-serrurerie/style.css` | single stylesheet, mobile-first |
| `build-preview.php` | preview builder + 61 checks (repo root, not in the zip) |
| `test-google-reviews.php` | reviews parser/render tests (repo root, not in the zip) |

`.omc/` directories inside the theme folder are tooling noise — never ship them.
