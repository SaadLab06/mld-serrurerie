# MLD SERRURERIE — Project Context

> Context file for Claude Code. Read this before touching anything.

---

## 1. What this is

A 4-page marketing site for **MLD SERRURERIE**, a solo locksmith (artisan serrurier) operating out of **Le Kremlin-Bicêtre (94)**, covering a ~20km radius across the Val-de-Marne.

**Client:** Michael LETEISSIER
**Language:** French only. No i18n, no EN version.
**Reference site to clone:** https://www.vds-serrurerie-vitrerie.fr/
The client wants this layout/structure reproduced, with his own content swapped in. Treat it as the design source of truth for anything the brief doesn't explicitly override.

### The one requirement that outranks everything

> **95% of potential clients will hit this site from their phone.** Mobile must be flawless — fast, fluid, thumb-friendly. The client called this out as "très important" and he's right: someone locked out of their flat at 11pm is on a phone, one-handed, stressed, on 4G.

Design mobile-first. Tap-to-call must be one tap, always reachable. Don't ship anything that scores badly on mobile Lighthouse.

---

## 2. Infrastructure

| Thing | Where | Notes |
|---|---|---|
| **Hosting** | **LWS** (Ligne Web Services) — `panel.lws.fr` | This is where the site lives. Confirm what's provisioned once inside the panel. |
| **Domain registrar** | Squarespace (currently) | Registrar only — no site there. A transfer code exists to move it to LWS. Irrelevant to the build. |
| **Email** | `contact@mld-serrurerie.fr` | |

**Credentials are NOT in this file and must never be committed.** They live in the password manager / WhatsApp thread. If Claude Code needs access to something, ask.

### Stack — decision still open

Not yet confirmed what's provisioned on LWS. Two viable paths, and they pull against each other:

- **WordPress** (LWS has a one-click installer + WP Manager). Pro: client can edit his own copy later. Con: heavier, and the mobile perf bar here is high.
- **Static / Astro / hand-rolled**. Pro: will absolutely crush the mobile requirement. Con: client can't self-edit without a CMS layer.

Given the perf mandate and that this is 4 static pages with copy that rarely changes, static is the technically stronger call — but check what Michael expects re: editing his own prices/promos before committing. **Resolve this before writing code.**

---

## 3. Site structure

Four pages, in this nav order:

```
Accueil  →  Services  →  Tarifs  →  Contact
```

`Tarifs` is **new** (does not exist on the reference site) and sits **between Services and Contact**.

---

## 4. Global elements

**Contact info — appears in header, footer, and contact page:**
- Email: `contact@mld-serrurerie.fr`
- Phone: `06 67 88 06 36`

**Header CTAs to keep from reference site:**
- "Demande rapide" button
- "Devis gratuit" button
- Call button (with the phone number)

**Logo:** client-supplied, replaces the reference site's logo.

**Footer:**
- Tagline: *L'exigence de votre sécurité* (keep the "Devis gratuit" button beneath it)
- Navigation: Accueil · Services · Tarifs · Contact
- Services column (10 items):
  - Ouverture de porte
  - Ouverture de porte blindée
  - Ouverture de serrure blindée
  - Blindage de porte
  - Dépannage serrurerie
  - Changement de serrure
  - Ouverture de boîte aux lettres
  - Dépannages et interventions sur volets roulants
  - Dépannages et interventions sur du vitrage
  - Dépannages et interventions pour le contrôle d'accès
- Contact column: email + phone
- Legal line: `@MLD SERRURERIE – Tous droits réservés. Politique de confidentialité.`

---

## 5. Page: Accueil

### Hero
Background image: **replace** the reference site's hero with the client-supplied high-security cylinder photo.

Hero copy (verbatim):

> Artisan serrurier diplômé RNCP, mobile sur Le Kremlin-Bicêtre et dans un rayon de 20km. Ouverture de porte claquée, bloquée, verrouillée, changement de serrure, de cylindre, porte de garage, contrôle d'accès, pose de ferme porte, blindage de porte, dépannage volets roulants, vitrage et boîtes aux lettres — un devis clair avant chaque intervention, jamais de mauvaise surprise. Nous agissons dans la déontologie professionnelle du secteur de la serrurerie, nos factures sont conformes pour une prise en charge par les compagnies d'assurance.

### Services section

Heading + intro (verbatim):

> **Mes prestations globales en serrurerie**
>
> Je mets mon expertise technique au service de votre sécurité. Du dépannage d'urgence à la sécurisation en passant par le vitrage et les contrôles d'accès, découvrez mes prestations sur mesure pour particuliers et professionnels.

Then the service cards. Keep the reference site's existing cards, and **add the four below** (full copy in §8 — same blocks are reused on the Services page).

### Trust / about section

> Artisan diplômé RNCP (reconnu par l'État), je place la réactivité, l'honnêteté et le professionnalisme au cœur de mes interventions. Je sélectionne des équipements certifiés pour offrir à chaque client une tranquillité d'esprit totale et durable, de jour comme de nuit.

### "Méthode d'intervention en 4 étapes"

Heading:
> **Ma méthode d'intervention en 4 étapes**

Sub:
> Découvrez comment je m'organise pour vous garantir une prise en charge rapide, transparente et totalement sécurisée à chaque appel.

Body:
> Parce qu'une situation d'urgence est toujours stressante, j'ai optimisé mon processus de travail. De votre appel initial jusqu'à la fin des travaux, chaque étape est validée pour vous assurer un dépannage sans aucune surprise.

Steps:
1. Vous me contactez par téléphone pour m'expliquer votre urgence.
2. Estimation et devis : j'analyse la situation et je vous propose un devis transparent.
3. J'interviens sur place avec mon matériel.
4. Je vérifie les travaux avec vous et je nettoie la zone d'intervention.

> ⚠️ The client marked **two elements at the bottom of this section for deletion** (red X in the brief). Identify them against the reference site before building.

### CTA section
Photo: **replace** with client-supplied image.

Copy:
> Prêt à sécuriser et à moderniser vos installations ? Confiez-moi vos idées ou vos urgences. Je maîtrise la suite.

### FAQ
> 🚫 **BLOCKED — content missing.** The brief supplies FAQ content as **screenshots only** (5 images), with no transcribed text. The Q&A pairs need to be read off those images before this section can be built. See §10.

---

## 6. Page: Services

Reproduce the reference site's Services page structure and content **exactly** as shown in the brief's screenshots, then **append the four new services** from §8.

---

## 7. Page: Tarifs (NEW)

Intro copy:
> Devis gratuit avant intervention à partir de 1€. Devis signé par le client avant début des travaux. Transparence totale sur les tarifs, vous ne payez que ce que vous acceptez.

Price list:

| Prestation | Prix |
|---|---|
| Ouverture de porte claquée | à partir de **90 €** * |
| Ouverture de porte verrouillée | à partir de **170 €** * |
| Ouverture de serrure blindée | à partir de **190 €** * |
| Changement de serrure | à partir de **95 €** * |

Footnote:
> \* Devis réalisé sur place, confirmation et signature du devis final avant intervention.

**Promo banner — must be visually prominent:**
> **Offre promotionnelle pour les mois de juillet et août : −25 % sur toutes les ouvertures (hors matériel).**

> ⏰ **This promo is live right now.** July and August are half the window. Ship the Tarifs page early — this is the highest-commercial-value page on the site and it decays.

Keep the reference site's CTA buttons on this page: **Appelez-nous**, **WhatsApp**, **Joignez-nous sur WhatsApp**.

---

## 8. The four new services (reused on Accueil + Services)

Each is a card with four bolded bullets.

### Ouverture de boîte aux lettres
- **Réactivité maximale** : Une intervention sur site en moins d'une heure au Kremlin-Bicêtre et dans le Val-de-Marne pour récupérer l'accès à votre courrier.
- **Techniques non destructives** : Ouverture fine de votre boîte aux lettres bloquée ou dont la clé est perdue, sans abîmer la serrure existante.
- **Équipements professionnels adaptés** : Utilisation d'outils spécifiques permettant de débloquer rapidement tous les types de serrures de boîtes aux lettres, individuelles ou collectives.
- **Transparence tarifaire totale** : Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention.

### Dépannages et interventions sur volets roulants
- **Réactivité maximale** : Une intervention sur site en moins d'une heure au Kremlin-Bicêtre et dans le Val-de-Marne pour résoudre immédiatement votre volet bloqué.
- **Diagnostic précis et fiable** : Identification rapide de l'origine de la panne (moteur, sangle, cordon, tambour, coulisses) pour vous proposer la solution la plus adaptée.
- **Interventions manuelles et électriques** : Prise en charge de tous types de volets roulants, qu'ils soient à manivelle, à sangle ou motorisés (filaire ou radio).
- **Transparence tarifaire totale** : Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention.

### Dépannages et interventions sur du vitrage
- **Réactivité maximale** : Une intervention sur site en moins d'une heure au Kremlin-Bicêtre et dans le Val-de-Marne pour sécuriser rapidement votre logement.
- **Sécurisation d'urgence** : Condamnation provisoire ou bâchage immédiat après une effraction ou un bris de vitre, avant remplacement définitif.
- **Remplacement adapté à vos besoins** : Pose de vitrage simple, double, feuilleté ou anti-effraction selon la configuration de votre porte ou fenêtre.
- **Transparence tarifaire totale** : Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention.

### Dépannages et interventions pour le contrôle d'accès
- **Installation sur-mesure** : digicode, interphone, badge Vigik ou lecteur de badge adapté à votre porte et votre bâti.
- **Serrures connectées** : pose et paramétrage de serrures à code ou à badge, avec gestion des accès simplifiée.
- **Gâches électriques** : remplacement ou installation en lien avec un interphone ou une centrale existante.
- **Transparence tarifaire totale** : devis clair et détaillé validé avec vous avant le début de l'intervention.

---

## 9. Page: Contact

Keep the reference site's contact page layout and elements. Changes only:

- Email → `contact@mld-serrurerie.fr`
- Phone → `06 67 88 06 36`
- Update the contact details **at the top of the page** as well.
- Replace *"contact de serrurerie gratuit à Juziers"* → **"Contact de serrurerie gratuit au Kremlin-Bicêtre et alentours"**
- Change the button beneath it → **"Mon expertise à votre service"**

---

## 10. Open items / blockers

| # | Item | Owner |
|---|---|---|
| 1 | **FAQ content** — supplied as screenshots only, needs transcription before the section can be built | Saad (read images) |
| 2 | **Stack decision** — WordPress vs static (see §2) | Saad + Michael |
| 3 | **The "two elements to delete"** in the 4-étapes section — identify against the reference site | Saad |
| 4 | **Assets** — logo, hero cylinder photo, CTA photo. Need originals, not the compressed versions embedded in the .docx | Michael |
| 5 | **Mentions légales / SIRET** — French law requires these on a commercial site. Footer references a Politique de confidentialité that doesn't exist yet | Michael |
| 6 | **Domain** — transfer from Squarespace → LWS, or just repoint DNS. Decide, then execute at launch | Michael / Karol |

### Copy typos in the client's brief

The source copy has small errors. Fix silently, but they're worth knowing:
- *"Découvrer"* → **Découvrez**
- *"diplomé"* → **diplômé**
- *"je maitrise"* → **je maîtrise**
- *"boite aux lettres"* → **boîte aux lettres**
- *"l'Etat"* → **l'État**

A tradesman's site selling on "professionnalisme" and "honnêteté" cannot have typos in the sentence where it says so.

---

## 11. Tone & positioning

The client sells on three things, and every design decision should reinforce them:

1. **Speed** — "moins d'une heure", available day and night.
2. **Transparency** — devis before work, signed, no surprises. This is a direct shot at the locksmith-scam reputation the trade suffers from in France. It is the single strongest differentiator on the site.
3. **Credentials** — RNCP-certified, insurance-compliant invoicing.

Voice is **first-person singular** ("je", "mes prestations", "mon matériel") — this is a solo artisan, not an agency. Don't let it drift into corporate "nous" except where the client's own copy does.
