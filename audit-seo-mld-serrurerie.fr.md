# Audit SEO — mld-serrurerie.fr

**Date** : 18 juillet 2026 · **Auditeur** : Claude (audit technique complet, 10/10 pages du sitemap crawlées)
**Statut spécial** : les corrections marquées ✅ **CORRIGÉ v1.19.0** sont déjà implémentées dans le thème — il suffit d'installer `versions/mld-serrurerie-v1.19.0.zip`. Les corrections marquées 👤 **ACTION MANUELLE** nécessitent le wp-admin ou l'hébergeur.

---

## 1. Score global : 58 / 100 (avant correctifs) → ~85 / 100 (après installation v1.19.0 + actions manuelles)

| Catégorie | Score avant | Justification |
|---|---|---|
| Technique | 14/20 | HTTPS + redirections propres, TTFB 0,43 s, brotli actif, cache LWS HIT — mais REST API cassée, aucun header de sécurité, generator exposé |
| On-Page | 6/20 | **Aucune meta description sur les 10 pages**, titles génériques trop courts, H1 "Tarifs" vide de sens |
| Contenu | 12/20 | Bon contenu commercial FR, FAQ riche — mais contenu d'exemple WP indexé et langue du site en anglais |
| Schema | 6/15 | Yoast minimal (WebPage/WebSite/Breadcrumb) ; **aucun LocalBusiness, aucun FAQPage** ; breadcrumb "Home" en anglais |
| Maillage | 12/15 | Nav + footer complets, CTA cohérents ; liens footer "Services" tous vers la même URL (pas d'ancres) |
| E-E-A-T | 8/10 | RNCP mis en avant, tarifs transparents, mentions légales présentes ; auteur "mld_admin" visible |

---

## 2. Résumé exécutif

1. **Aucune page n'a de meta description** — Google improvise les snippets sur 100 % du site. ✅ Corrigé dans v1.19.0 (descriptions par défaut via filtre Yoast).
2. **Le contenu d'exemple WordPress est indexable et dans le sitemap** ("Bonjour tout le monde !", "Page d'exemple", archives auteur/catégorie) — image très amateur dans les SERP. ✅ Noindexé dans v1.19.0 + 👤 à supprimer dans wp-admin.
3. **La langue du site WordPress est réglée sur l'anglais** → `lang="en-US"`, `og:locale=en_US`, titres "Author at", "Archives". ✅ Forcé en `fr-FR` côté front dans v1.19.0 + 👤 à corriger dans Réglages.
4. **Aucune donnée structurée locale** (pas de LocalBusiness/Locksmith, pas de FAQPage malgré une vraie FAQ) — c'est LE levier du SEO local serrurier. ✅ Les deux schémas sont ajoutés dans v1.19.0.
5. **Cloudflare : le domaine n'est PAS dans votre compte Cloudflare** (seul exosquelette.fr y est). Le site tourne sur le cache LWS (efficace : TTFB 0,43 s, brotli, HIT). Ajouter le site à Cloudflare est optionnel — procédure en annexe. **L'API REST WordPress est inutilisable** (LWS supprime le header Authorization) → l'application password ne fonctionne pas tant que le fix `.htaccess` n'est pas fait.

---

## 3. Problèmes par priorité

### 🔴 Critiques

| # | Problème | Pages affectées | Impact | Statut |
|---|---|---|---|---|
| 1 | Meta description absente | **Toutes** : `/`, `/services/`, `/tarifs/`, `/contact/`, `/mentions-legales/`, `/politique-confidentialite/`, `/bonjour-tout-le-monde/`, `/page-d-exemple/`, `/category/non-classe/`, `/author/mld_admin/` | CTR SERP dégradé sur 100 % du site | ✅ v1.19.0 |
| 2 | Contenu d'exemple WP indexable + dans le sitemap | `/bonjour-tout-le-monde/`, `/page-d-exemple/`, `/category/non-classe/`, `/author/mld_admin/` | Pages "Bienvenue sur WordPress…" dans l'index Google = signal de site non fini | ✅ noindex v1.19.0 + 👤 supprimer |
| 3 | Langue du site = anglais (en_US) | `lang="en-US"` sur `/bonjour-tout-le-monde/`, `/page-d-exemple/`, `/category/non-classe/`, `/author/mld_admin/` ; `og:locale=en_US` sur ces mêmes pages | Signal de langue incohérent pour un site 100 % FR | ✅ v1.19.0 + 👤 Réglages > Général |
| 4 | Aucun schéma LocalBusiness | `/` (et tout le site) | Invisible pour le pack local / knowledge panel ; concurrents serruriers en ont tous un | ✅ v1.19.0 (type `Locksmith`) |

### 🟠 Importants

| # | Problème | Pages | Impact | Statut |
|---|---|---|---|---|
| 5 | Titles courts/génériques sans mot-clé ni ville | `Accueil - MLD Serrurerie` (24 c), `Services - MLD Serrurerie` (25 c), `Tarifs - MLD Serrurerie` (23 c), `Contact - MLD Serrurerie` (24 c) | Aucun ciblage "serrurier + ville" dans l'élément le plus important | ✅ v1.19.0 |
| 6 | FAQ visible sans schéma FAQPage | `/` (5 questions dans l'accordéon) | Pas de rich snippet FAQ | ✅ v1.19.0 |
| 7 | `og:image` absente partout | toutes les pages | Partages sociaux/WhatsApp sans visuel — critique pour un artisan qui prospecte via WhatsApp | ✅ v1.19.0 (hero.jpg par défaut) |
| 8 | Breadcrumb schema "Home" en anglais | toutes : `{"@type":"ListItem","position":1,"name":"Home"}` | Incohérence de langue dans les rich results | ✅ v1.19.0 → "Accueil" |
| 9 | Aucun header de sécurité (HSTS, X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy) | tout le site | Confiance/sécurité (facteur indirect) | ✅ v1.19.0 |
| 10 | H1 Tarifs = « Tarifs » (6 caractères) | `/tarifs/` | H1 sans mot-clé ni localisation sur la page la plus commerciale | ✅ v1.19.0 → « Tarifs serrurier au Kremlin-Bicêtre » |
| 11 | API REST WP inaccessible (401 sur tout, header `Authorization` supprimé par LWS) | `https://mld-serrurerie.fr/wp-json/*` | Bloque Site Kit avancé, les intégrations, et l'application password que vous m'avez créée | 👤 fix `.htaccess` (annexe C) |
| 12 | Domaine absent de Cloudflare | DNS chez LWS | Pas bloquant (cache LWS OK) ; Cloudflare apporterait HTTP/3 partout, WAF, règles de cache | 👤 optionnel (annexe D) |

### 🟡 Mineurs

| # | Problème | Détail | Statut |
|---|---|---|---|
| 13 | `<meta name="generator" content="WordPress 7.0.1">` exposé | toutes les pages (+ `Site Kit by Google 1.183.0`) | ✅ v1.19.0 (WP masqué ; Site Kit restera) |
| 14 | `cta.jpg` 233 Ko (hero de /services/), `logo.png` 109 Ko | compresser/convertir WebP → viser < 100 Ko | 👤 à planifier |
| 15 | `<img>` hero /services/ sans `width/height` ni priorité | CLS + LCP | ✅ v1.19.0 (`width/height` + `fetchpriority="high"`) |
| 16 | Bouton WhatsApp dupliqué (2 boutons identiques côte à côte) | `/tarifs/` | ✅ v1.19.0 |
| 17 | Footer "Services" : 10 liens vers la même URL `/services` sans ancre | dilution ; prévoir des ancres `#ouverture-porte` etc. | 👤 à planifier |
| 18 | Auteur visible "mld_admin" | `/author/mld_admin/`, `mld_admin, Author at MLD Serrurerie` | noindexé v1.19.0 ; renommer le pseudonyme public dans wp-admin |
| 19 | Stats "0 km", "0 %" dans le HTML brut (count-up JS `data-to`) | crawlers sans JS voient "0 km de rayon" | acceptable (Google exécute le JS) |

---

## 4. Détail des problèmes (exemples exacts)

### 4.1 Meta descriptions absentes (🔴 #1)
Constat : `grep '<meta name="description"'` ne retourne **rien** sur les 10 pages. Yoast SEO 26.4 est actif mais aucune description n'a jamais été saisie.

Correction livrée (v1.19.0, `functions.php`, filtre `wpseo_metadesc`) — valeurs exactes désormais servies :
- `/` → « Serrurier diplômé RNCP au Kremlin-Bicêtre : ouverture de porte, changement de serrure, blindage. Sur place en moins d'1 h, devis gratuit signé avant travaux. » (155 c)
- `/services/` → « Ouverture de porte, serrure blindée, blindage, volets roulants, vitrage et contrôle d'accès. Interventions 7j/7 au Kremlin-Bicêtre et dans un rayon de 20 km. » (157 c)
- `/tarifs/` → « Prix transparents : ouverture de porte claquée dès 90 €, serrure blindée dès 190 €, changement de serrure dès 95 €. Devis gratuit signé avant toute intervention. » (159 c)
- `/contact/` → « Besoin d'un serrurier en urgence au Kremlin-Bicêtre ? Appelez le 06 67 88 06 36 (24h/24, 7j/7) ou envoyez votre demande de devis gratuit via notre formulaire. » (157 c)

Toute valeur saisie plus tard dans Yoast (wp-admin) **écrase automatiquement** ces valeurs par défaut.

### 4.2 Contenu d'exemple indexé (🔴 #2)
Textes exacts trouvés en ligne :
- `/bonjour-tout-le-monde/` : title `Bonjour tout le monde ! - MLD Serrurerie`, og:description « Bienvenue sur WordPress. Ceci est votre premier article. Modifiez-le ou supprimez-le, puis commencez à écrire ! »
- `/page-d-exemple/` : title `Page d'exemple - MLD Serrurerie`
- `/category/non-classe/` : title `Non classé Archives - MLD Serrurerie`
- `/author/mld_admin/` : title `mld_admin, Author at MLD Serrurerie`, avatar Gravatar par défaut

Corrigé v1.19.0 : `noindex, follow` sur ces 4 URLs (filtre `wpseo_robots`) + sitemaps auteur/catégorie désactivés → elles disparaissent aussi du sitemap Yoast.
👤 **Reste à faire dans wp-admin** (2 min) : Articles → supprimer « Bonjour tout le monde ! » ; Pages → supprimer « Page d'exemple » (la corbeille suffit).

### 4.3 Langue anglaise (🔴 #3)
`<html lang="en-US">` constaté sur les 4 pages WP natives (mêmes URLs que 4.2), `lang="fr-FR"` sur les pages du thème (incohérence due au cache LWS servant des versions générées avec des réglages différents). `og:locale = en_US` sur les mêmes pages.
Corrigé v1.19.0 : `add_filter('locale', … 'fr_FR')` côté front → tout le site sort désormais en `fr-FR` quel que soit le réglage WP.
👤 **Réglages → Général → Langue du site → Français** reste recommandé (traduit les chaînes du cœur WP : "Author at", "Archives"…).

### 4.4 Schémas manquants (🔴 #4, 🟠 #6)
Avant : seul le graphe Yoast minimal (`WebPage`, `WebSite`, `BreadcrumbList` avec `"name":"Home"`).
v1.19.0 ajoute sur la page d'accueil deux blocs JSON-LD (le code complet est dans `functions.php`, section « SEO & performance ») :
- **`Locksmith`** : téléphone `+33667880636`, email, adresse (Le Kremlin-Bicêtre 94270, Val-de-Marne, FR), géo (48.8100, 2.3628), `areaServed` 94/92/93/75/91/95, ouverture 24h/24 7j/7, `priceRange:"€€"`, lien WhatsApp en `sameAs`.
- **`FAQPage`** : les 5 questions/réponses exactes de l'accordéon de l'accueil.

À valider après mise en ligne : https://search.google.com/test/rich-results sur `https://mld-serrurerie.fr/`.

### 4.5 Titles réécrits (🟠 #5) — valeurs exactes servies par v1.19.0
| Page | Avant | Après |
|---|---|---|
| `/` | `Accueil - MLD Serrurerie` | `Serrurier Le Kremlin-Bicêtre (94) – Urgence 24h/24 \| MLD` (57 c) |
| `/services/` | `Services - MLD Serrurerie` | `Services de serrurerie au Kremlin-Bicêtre \| MLD Serrurerie` (58 c) |
| `/tarifs/` | `Tarifs - MLD Serrurerie` | `Tarifs serrurier : ouverture de porte dès 90 € \| MLD` (52 c) |
| `/contact/` | `Contact - MLD Serrurerie` | `Contacter un serrurier au Kremlin-Bicêtre – 06 67 88 06 36` (58 c) |

---

## 5. Quick wins restants (chacun < 30 min, 👤 actions manuelles)

1. **Installer le thème v1.19.0** : wp-admin → Apparence → Thèmes → Ajouter → Téléverser `versions/mld-serrurerie-v1.19.0.zip` → Activer (ou remplacer via FTP). Puis vider le cache LWS (LWSOptimize → Purger) sinon les anciennes pages resteront servies.
2. **Supprimer le contenu d'exemple** : Articles → « Bonjour tout le monde ! » → Corbeille ; Pages → « Page d'exemple » → Corbeille.
3. **Langue** : Réglages → Général → Langue du site → **Français**.
4. **Pseudonyme** : Utilisateurs → mld_admin → « Nom à afficher publiquement » → **MLD Serrurerie**.
5. **Yoast — Réglages → Fonctionnalités de base → Représentation du site** : Organisation « MLD Serrurerie » + logo → génère le schéma `Organization` global.
6. **Google Search Console + Business Profile** : Site Kit est déjà installé — vérifier la propriété et soumettre `https://mld-serrurerie.fr/sitemap_index.xml` ; créer/optimiser la fiche Google Business Profile (catégorie « Serrurier », zone desservie 20 km, tél. 06 67 88 06 36) — c'est le levier n°1 pour « serrurier kremlin bicêtre ».
7. **Compresser `cta.jpg` (233 Ko)** : convertir en WebP qualité 80 (~60 Ko) et remplacer le fichier dans `assets/img/`.

---

## 6. Schémas JSON-LD

Déjà implémentés dans v1.19.0 (voir §4.4). Aucun copier-coller nécessaire. Après indexation, ajouter les avis clients au schéma (`aggregateRating`) quand la fiche Google Business aura ≥ 5 avis.

---

## 7. Opportunités mots-clés

### 20 mots-clés prioritaires
| Mot-clé | Intention | Volume estimé | Page cible | Action |
|---|---|---|---|---|
| serrurier kremlin bicêtre | transactionnelle | élevé | `/` | ✅ optimisé v1.19.0 |
| serrurier urgence 94 | transactionnelle | élevé | `/` | enrichir (mention « 94 » dans le H2) |
| ouverture de porte kremlin bicêtre | transactionnelle | moyen | `/services/` | créer une section dédiée avec ancre |
| prix ouverture porte claquée | transactionnelle | élevé | `/tarifs/` | ✅ optimisé v1.19.0 |
| serrurier pas cher 94 | transactionnelle | moyen | `/tarifs/` | enrichir |
| changement serrure prix | transactionnelle | élevé | `/tarifs/` | enrichir |
| serrurier villejuif | transactionnelle | moyen | aucune | créer page ville |
| serrurier gentilly | transactionnelle | faible | aucune | créer page ville |
| serrurier arcueil | transactionnelle | faible | aucune | créer page ville |
| serrurier ivry-sur-seine | transactionnelle | moyen | aucune | créer page ville |
| serrurier montrouge | transactionnelle | moyen | aucune | créer page ville |
| porte claquée que faire | informationnelle | élevé | aucune | article blog |
| porte blindée bloquée | mixte | moyen | `/services/` | enrichir |
| serrure A2P | informationnelle | moyen | aucune | article blog |
| serrurier agréé assurance | transactionnelle | moyen | `/` | ✅ « factures conformes » présent — ajouter H2 |
| dépannage volet roulant 94 | transactionnelle | moyen | `/services/` | enrichir + ancre |
| vitrier kremlin bicêtre | transactionnelle | faible | `/services/` | enrichir (section vitrage) |
| installation digicode immeuble | transactionnelle | faible | `/services/` | enrichir |
| serrurier nuit paris sud | transactionnelle | moyen | `/` | enrichir |
| blindage porte appartement prix | transactionnelle | moyen | `/tarifs/` | ajouter ligne tarif blindage |

### 10 contenus à créer
1. « Porte claquée : que faire en attendant le serrurier ? » (info, `porte claquée que faire`)
2. « Prix d'un serrurier en 2026 : le vrai barème pour ne pas se faire avoir » (info/trans, `prix serrurier`)
3. « Serrure A2P : 1, 2 ou 3 étoiles, laquelle choisir ? » (info, `serrure a2p`)
4. « Cambriolage : les 5 démarches immédiates (et le rôle de votre assurance) » (info, `cambriolage que faire`)
5. « Comment éviter les arnaques de serruriers en Île-de-France » (info, EEAT fort)
6. Page ville « Serrurier Villejuif (94800) » (trans)
7. Page ville « Serrurier Ivry-sur-Seine (94200) » (trans)
8. Page ville « Serrurier Gentilly / Arcueil » (trans)
9. « Clé cassée dans la serrure : extraction sans dégât » (info, `clé cassée serrure`)
10. « Volet roulant bloqué : 6 causes et ce que ça coûte » (info, `volet roulant bloqué`)

### FAQ à ajouter (questions exactes)
- `/services/` : « Intervenez-vous sur les serrures connectées ? » ; « Remplacez-vous les vitrines de commerce ? » ; « Travaillez-vous avec les syndics et bailleurs ? »
- `/tarifs/` : « Le déplacement est-il payant si je refuse le devis ? » ; « Les tarifs sont-ils majorés la nuit et le week-end ? » ; « Acceptez-vous la carte bancaire ? »
- `/contact/` : « Sous quel délai répondez-vous à une demande de devis ? » ; « Puis-je envoyer une photo de ma serrure par WhatsApp ? »

---

## 8. Plan d'action 30 jours

**Semaine 1 (immédiat)**
- J1 : installer v1.19.0 + purger le cache LWS + valider avec le test de résultats enrichis (§4.4) — 30 min
- J1 : quick wins 2-5 (§5) — 15 min
- J2 : Search Console : vérifier propriété, soumettre sitemap, demander l'indexation de `/`, `/services/`, `/tarifs/`, `/contact/`
- J3 : créer/compléter la fiche **Google Business Profile** (photos réelles d'intervention, zone 20 km, horaires 24/7)
- J5 : fix `.htaccess` REST API (annexe C) si vous voulez que je puisse piloter WP à distance

**Semaine 2**
- Compresser cta.jpg + logo.png (WebP)
- Demander 5 premiers avis Google aux clients récents
- Ajouter les ancres `#ouverture-porte`, `#volets-roulants`… sur /services/ et pointer les liens du footer dessus

**Semaine 3**
- Rédiger et publier les articles 1 et 2 (porte claquée, prix serrurier) — créer la catégorie « Conseils » (remplace « Non classé »)
- Décision Cloudflare (annexe D) : si oui, migration DNS un soir de semaine

**Semaine 4**
- Pages villes Villejuif + Ivry (600-800 mots chacune, tarifs + zone + FAQ locale)
- Point Search Console : couverture, requêtes, positions initiales

---

## 9. Annexes — données brutes

### A. Stack technique
WordPress 7.0.1 · Thème maison `mld-serrurerie` v1.18.0 (→ 1.19.0) · Yoast SEO (robots.txt + sitemaps + schema) · Site Kit by Google 1.183.0 · Hébergement LWS avec **LWSOptimize edge cache** (`Edge-Cache-Platform: lwsoptimize`, `X-LWSOP-Cache: HIT`) + anti-bot Anubis · Pas de CDN externe, pas de Cloudflare · Monolingue FR (aucun hreflang — normal).

### B. Tests de redirection (tous corrects, aucune chaîne)
```
http://mld-serrurerie.fr/      → 301 → https://mld-serrurerie.fr/
http://www.mld-serrurerie.fr/  → 301 → https://mld-serrurerie.fr/
https://www.mld-serrurerie.fr/ → 301 → https://mld-serrurerie.fr/
https://mld-serrurerie.fr/services (sans slash) → 301 → …/services/
404 test : « /cette-page-nexiste-pas-du-tout/ » → 404 correct
xmlrpc.php → 406 (bloqué, très bien)
```

### C. Fix API REST (header Authorization supprimé par LWS)
Symptôme : `GET /wp-json/wp/v2/users/me` avec l'application password `claude` → `401 rest_not_logged_in` quel que soit le format. Ajouter en **haut** du `.htaccess` à la racine (via le gestionnaire de fichiers LWS) :
```apache
# Transmettre le header Authorization à PHP (application passwords / REST API)
RewriteEngine On
RewriteCond %{HTTP:Authorization} .
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
SetEnvIf Authorization "(.*)" HTTP_AUTHORIZATION=$1
```
Puis retester : `curl -u "claude:RBC1 Ci5b 0AVo VQrr eS0s 2VTL" https://mld-serrurerie.fr/wp-json/wp/v2/users/me` doit renvoyer votre profil JSON. ⚠️ Pensez à **révoquer ce mot de passe d'application** et à en régénérer un après l'audit (il a transité en clair).

### D. Cloudflare (optionnel)
Le compte Cloudflare connecté (2681f095…) ne contient que `exosquelette.fr`. Pour mettre mld-serrurerie.fr derrière Cloudflare : Dashboard → Add a site → `mld-serrurerie.fr` (plan Free) → reporter les DNS affichés → chez LWS (registrar), remplacer les serveurs de noms par ceux fournis par Cloudflare. Une fois la zone active, dites-le-moi : j'appliquerai via l'API les règles prévues — cache statique 1 an (`Cache-Control` déjà bon sur les images), **Cache Everything** sur le HTML avec Edge TTL 2 h + purge on deploy, Brotli, HTTP/3 + 0-RTT, Early Hints, Auto Minify CSS/JS, Bot Fight Mode. Gain attendu : TTFB mondial < 100 ms (vs 430 ms actuels), protection DDoS. **Note** : le cache LWS actuel est déjà correct — ce n'est pas urgent.

### E. Timings mesurés (4 pages clés)
```
/          TTFB 0.434s  total 0.536s  50 135 o (brotli: 12 129 o)
/services/ TTFB 0.437s  total 0.538s  53 586 o
/tarifs/   TTFB 0.453s  total 0.529s  38 508 o
/contact/  TTFB 0.429s  total 0.508s  39 270 o
```
Poids images : hero.jpg 35 Ko ✅ · faq.jpg 44 Ko ✅ · about.jpg 92 Ko 🟡 · logo.png 109 Ko 🟡 · **cta.jpg 233 Ko 🔴**. `Cache-Control: max-age=31536000` sur les images ✅.

### F. robots.txt actuel (correct)
```
# START YOAST BLOCK
User-agent: *
Disallow:

Sitemap: https://mld-serrurerie.fr/sitemap_index.xml
# END YOAST BLOCK
```

### G. Sitemap avant/après
Avant : 4 sitemaps (post, page, category, author) — 10 URLs dont 4 parasites.
Après v1.19.0 : les sitemaps author et category disparaissent, les 2 contenus d'exemple sortent du sitemap dès qu'ils sont noindexés/supprimés → 7 URLs propres (dont 2 légales).
