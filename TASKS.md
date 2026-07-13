# MLD SERRURERIE — Task List & Goals

> **Scope of this document:** *what* must be built and *what "done" looks like* — not *how* to build it.
> Sources: `PRD.docx` (client brief, FR) + `context.md` (annotated spec). Reference site to clone: https://www.vds-serrurerie-vitrerie.fr/
> Client: Michael LETEISSIER · Locksmith · Le Kremlin-Bicêtre (94) · ~20km radius, Val-de-Marne · **French only.**

---

## 0. Project goals (the north star)

- **G1 — Mobile is flawless.** 95% of visitors arrive on a phone, often stressed/locked-out at night on 4G. Fast, fluid, thumb-friendly. Tap-to-call is always one tap away. *This outranks every other goal.*
- **G2 — Reproduce the reference site's layout/structure**, with MLD's content swapped in. Reference design is the source of truth wherever the brief is silent.
- **G3 — Ship a 4-page site**: Accueil → Services → **Tarifs (new)** → Contact.
- **G4 — Reinforce the three selling points everywhere**: Speed ("moins d'une heure", jour comme nuit), Transparency (devis before work, signed, no surprises), Credentials (RNCP-certified, insurance-compliant invoices).
- **G5 — Voice = first-person singular** ("je", "mes prestations", "mon matériel"). Solo artisan, not an agency. No corporate "nous" unless the client's own copy uses it.
- **G6 — Ship the Tarifs page first.** ⏰ Today is 2026-07-12 — the −25% promo runs **July + August only**. This is the highest-commercial-value, time-decaying page.

---

## 1. Blockers & decisions to resolve BEFORE / DURING build

> These gate real work. None is a "how" question — each is a missing input or a decision.

- [ ] **B1 — Stack decision: WordPress vs static.** WordPress = client can self-edit; heavier for mobile. Static = crushes the mobile perf bar; no self-editing. Confirm what LWS has provisioned AND what Michael expects re: editing his own prices/promos. *Decide before any page is built.* (Owner: Saad + Michael)
- [ ] **B2 — FAQ content missing.** Brief supplies FAQ as **5 screenshots, no text**. Q&A pairs must be transcribed off the images before the Accueil FAQ section can be built. (Owner: Saad)
- [ ] **B3 — "Two elements to delete"** in the *Méthode d'intervention en 4 étapes* section — marked with a red X in the brief. Identify them against the reference site before building that section. (Owner: Saad)
- [ ] **B4 — Original assets needed** (not the compressed copies embedded in the .docx): (a) client logo, (b) hero high-security cylinder photo, (c) CTA-section photo. (Owner: Michael)
- [ ] **B5 — Legal pages / SIRET.** French law requires *mentions légales* on a commercial site; the footer links a *Politique de confidentialité* that doesn't exist yet. Need SIRET + legal text. (Owner: Michael)
- [ ] **B6 — Domain.** Transfer from Squarespace → LWS, or repoint DNS. Decide, then execute at launch. (Owner: Michael / Karol)

---

## 2. Global elements (shared across all pages)

- [ ] **Header** reproduces reference layout with MLD's:
  - [ ] Logo (client-supplied) replaces reference logo.
  - [ ] Contact swapped in: `contact@mld-serrurerie.fr` · `06 67 88 06 36`.
  - [ ] Three CTAs kept from reference: **Demande rapide**, **Devis gratuit**, **Call button** (shows the phone number).
- [ ] **Navigation** (in order): Accueil · Services · Tarifs · Contact.
- [ ] **Footer** reproduces reference layout with:
  - [ ] Tagline: *L'exigence de votre sécurité* + **Devis gratuit** button beneath it.
  - [ ] Nav: Accueil · Services · Tarifs · Contact.
  - [ ] Services column (10 items): Ouverture de porte · Ouverture de porte blindée · Ouverture de serrure blindée · Blindage de porte · Dépannage serrurerie · Changement de serrure · Ouverture de boîte aux lettres · Dépannages et interventions sur volets roulants · Dépannages et interventions sur du vitrage · Dépannages et interventions pour le contrôle d'accès.
  - [ ] Contact column: email + phone.
  - [ ] Legal line: `@MLD SERRURERIE – Tous droits réservés. Politique de confidentialité.` (links to B5 page).
- [ ] **Global copy hygiene** — fix these typos from the brief wherever they appear: *Découvrer→Découvrez*, *diplomé→diplômé*, *je maitrise→je maîtrise*, *boite aux lettres→boîte aux lettres*, *l'Etat→l'État*.

---

## 3. Page: Accueil (Home)

- [ ] **Hero**: background = client-supplied cylinder photo (B4); hero copy verbatim ("Artisan serrurier diplômé RNCP, mobile sur Le Kremlin-Bicêtre… conformes pour une prise en charge par les compagnies d'assurance.").
- [ ] **Services section**: heading *Mes prestations globales en serrurerie* + intro paragraph verbatim; keep the reference site's existing service cards **and** append the four new service cards (see §7).
- [ ] **Trust / about section**: copy verbatim ("Artisan diplômé RNCP (reconnu par l'État)… de jour comme de nuit.").
- [ ] **Méthode d'intervention en 4 étapes**: heading + sub + body verbatim; the 4 steps (contact → estimation & devis → intervention sur place → vérification & nettoyage); **delete the two flagged elements** (B3).
- [ ] **CTA section**: replace photo with client-supplied image (B4); copy verbatim ("Prêt à sécuriser et à moderniser vos installations ?… Je maîtrise la suite.").
- [ ] **FAQ section**: build from transcribed Q&A once B2 is unblocked. *(Blocked.)*

---

## 4. Page: Services

- [ ] Reproduce the reference site's Services page structure & content **exactly** as shown in the brief screenshots.
- [ ] **Append the four new service blocks** (see §7) below the reproduced content.

---

## 5. Page: Tarifs (NEW) ⏰ ship first

- [ ] New page, positioned between Services and Contact.
- [ ] **Intro copy** verbatim: "Devis gratuit avant intervention à partir de 1€. Devis signé par le client avant début des travaux. Transparence totale sur les tarifs, vous ne payez que ce que vous acceptez."
- [ ] **Price list** (this exact format):
  - Ouverture de porte claquée — à partir de **90 €** *
  - Ouverture de porte verrouillée — à partir de **170 €** *
  - Ouverture de serrure blindée — à partir de **190 €** *
  - Changement de serrure — à partir de **95 €** *
- [ ] **Footnote**: *\* Devis réalisé sur place, confirmation et signature du devis final avant intervention.*
- [ ] **Promo banner — visually prominent**: "Offre promotionnelle pour les mois de juillet et août : −25 % sur toutes les ouvertures (hors matériel)."
- [ ] **CTA buttons** kept from reference: **Appelez-nous**, **WhatsApp**, **Joignez-nous sur WhatsApp**.

---

## 6. Page: Contact

- [ ] Keep the reference site's contact page layout & elements. Change only:
  - [ ] Email → `contact@mld-serrurerie.fr`; Phone → `06 67 88 06 36` (including the details **at the top of the page**).
  - [ ] Replace "contact de serrurerie gratuit à Juziers" → **"Contact de serrurerie gratuit au Kremlin-Bicêtre et alentours"**.
  - [ ] Change the button beneath → **"Mon expertise à votre service"**.

---

## 7. The four new service blocks (reused on Accueil + Services)

> Each = one card, four bolded bullets. Same content in both pages.

- [ ] **Ouverture de boîte aux lettres** — Réactivité maximale · Techniques non destructives · Équipements professionnels adaptés · Transparence tarifaire totale.
- [ ] **Dépannages et interventions sur volets roulants** — Réactivité maximale · Diagnostic précis et fiable · Interventions manuelles et électriques · Transparence tarifaire totale.
- [ ] **Dépannages et interventions sur du vitrage** — Réactivité maximale · Sécurisation d'urgence · Remplacement adapté à vos besoins · Transparence tarifaire totale.
- [ ] **Dépannages et interventions pour le contrôle d'accès** — Installation sur-mesure · Serrures connectées · Gâches électriques · Transparence tarifaire totale.

*(Full bullet copy is in `context.md` §8 and `PRD.docx`.)*

---

## 8. Quality, performance & compliance (cross-cutting)

- [ ] **Mobile-first, Lighthouse mobile passes** (G1) — nothing ships that scores badly on mobile.
- [ ] **Tap-to-call works in one tap** and the phone number/CTA is reachable from every page without scrolling far.
- [ ] **All copy proofed** (typos fixed, first-person voice consistent).
- [ ] **Legal compliance**: mentions légales + Politique de confidentialité pages exist and are linked (depends on B5).
- [ ] **All four nav pages link correctly** and the Tarifs page appears in the right nav position.

---

## 9. Launch

- [ ] Assets finalized and in place (B4).
- [ ] Legal pages live (B5).
- [ ] Domain pointed at LWS (B6).
- [ ] Final mobile + desktop pass on the live URL.

---

## 10. Definition of Done — what "finished" looks like

- A live, French-only, 4-page MLD SERRURERIE site on LWS at the client's domain.
- Nav order **Accueil → Services → Tarifs → Contact**, Tarifs live and correct.
- On a phone: loads fast on 4G, scrolls smoothly, and "call now" is one tap from anywhere. Mobile Lighthouse is green.
- Every page carries MLD's logo, `contact@mld-serrurerie.fr`, and `06 67 88 06 36` — no reference-site leftovers (no "Juziers", no old logo/contact).
- All client-supplied copy is in place, verbatim, typo-free, in first-person singular; the four new service blocks appear on both Accueil and Services.
- Tarifs shows the price list, footnote, the prominent −25% July/August promo banner, and the three call/WhatsApp CTAs.
- Contact page shows the new headline, the "Mon expertise à votre service" button, and updated details top and bottom.
- FAQ section is populated (once B2 is unblocked); footer legal line links to a real Politique de confidentialité; mentions légales present.
- Speed / Transparency / Credentials messaging is reinforced consistently across the site.

*Anything not listed above defaults to the reference site's design/behavior (G2).*
