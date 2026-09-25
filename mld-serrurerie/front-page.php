<?php
/** Accueil (static front page). */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
// Self-hosted photos (Unsplash, free for commercial use). Swap for the client's real cylinder + CTA photos when supplied (B4).
$img_base = get_template_directory_uri() . '/assets/img';
/* Photo du serrurier en fond de hero (demande client), en DEUX cadrages. `cover` recadre
   depuis le centre sans savoir ou est le sujet : un seul fichier ne peut donc pas bien
   tomber a la fois dans la boite telephone (portrait, ratio 0,48) et dans la boite bureau
   (paysage, ratio ~2). D'ou deux fichiers, et c'est la CSS qui choisit selon la largeur.
   On n'expose pas `--img` directement ici : une valeur en style inline battrait la regle
   de la feuille de style et le choix par media query ne servirait a rien. On passe donc
   les deux sources, et la CSS derive `--img` de l'une ou de l'autre. */
$img_wide = "url('$img_base/faq-wide.jpg')";  // paysage 2:1, sujet a droite : bureau
/* Le hero telephone a desormais SA PROPRE source : meme photo, sujet reduit a 74% et
   cale en HAUT a droite sur un fond repris des coins du cliche (demande client :
   d'abord parce que le visage etait trop gros, puis pour le remonter en haut de
   l'image le 08/09/2026). Le rapport 1122x2100 est conserve, sinon `cover` recadre
   et le zoom revient. La carte FAQ utilise faq.jpg, sans bascule (voir .faq-cta__photo). */
$hero_img = "--img-tall: url('$img_base/hero-phone.jpg'); --img-wide: $img_wide";
?>

<section class="hero hero--tall hero--person reveal" style="<?php echo $hero_img; ?>">
	<div class="wrap">
		<div class="hero__inner">
			<?php
			/* Plus de chapeau au-dessus du titre : le lieu et la disponibilite sont deja
			   dans le H1 et dans le sous-titre. Chaque ligne gagnee ici est une ligne de
			   plus au-dessus de la ligne de flottaison sur telephone. */
			?>
			<?php
			/* .hero__lead regroupe tout ce qui doit tenir sur le premier ecran du telephone.
			   C'est ce bloc, et non le hero entier, qui porte la hauteur d'un ecran visible :
			   les puces qui le suivent commencent donc toujours SOUS la ligne de flottaison,
			   quelle que soit la taille de l'ecran ou le nombre de lignes du titre. */
			?>
			<div class="hero__lead">
				<?php /* Le <br> est voulu : « Dépannage 24h/24 et 7j/7 » demarre sur sa propre
				         ligne (maquette client du 16/09). */ ?>
				<h1>Serrurier d'urgence au Kremlin-Bicêtre<br>Dépannage 24h/24 et 7j/7</h1>
				<?php
				/* Ordre de la maquette client (16/09) : titre, note Google, galerie d'avis,
				   accroche. Plus de bouton d'appel ici : le numero est affiche en toutes
				   lettres dans l'en-tete collant, et la barre du bas garde « Appeler ».
				   L'ordre du DOM fait foi -- pas de `order` en CSS, sinon la lecture au
				   clavier et au lecteur d'ecran ne suivrait pas ce qui est affiche. */
				echo mld_rating_badge( 'rating-badge--hero' );

				/* Galerie qui defile : TOUS les avis des reglages, pas seulement les 3 du
				   bloc Avis. La liste est ecrite deux fois : l'animation decale la piste
				   d'exactement une copie puis repart de zero, la boucle ne se voit pas.
				   La seconde copie est masquee aux lecteurs d'ecran. */
				$avis = mld_google_reviews();
				if ( $avis ) : ?>
				<div class="hero-reviews">
					<div class="hero-reviews__track" style="--n:<?php echo count( $avis ); ?>">
						<?php foreach ( array( false, true ) as $copie ) : foreach ( $avis as $r ) : ?>
						<article class="hero-review"<?php echo $copie ? ' aria-hidden="true"' : ''; ?>>
							<header class="hero-review__head">
								<span class="review__avatar" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $r['name'], 0, 1 ) ) ); ?></span>
								<div>
									<p class="review__name"><?php echo esc_html( $r['name'] ); ?></p>
									<p class="review__date"><?php echo esc_html( $r['date'] ); ?></p>
								</div>
								<?php echo mld_google_logo( 18 ); ?>
							</header>
							<p class="hero-review__stars"><?php echo mld_stars( $r['rating'] ); ?><span class="sr-only"><?php echo (int) $r['rating']; ?> étoiles sur 5</span></p>
							<p class="hero-review__text"><?php echo esc_html( $r['text'] ); ?></p>
						</article>
						<?php endforeach; endforeach; ?>
					</div>
				</div>
				<?php endif; ?>
				<p class="hero__sub">Artisan serrurier déclaré et assuré. Disponible <strong>24h/24 et 7J/7</strong>. Un devis annoncé avant intervention, aucun surcoût caché.</p>
			</div>
			<?php
			/* Puces de reassurance (non cliquables), sur DEUX lignes (cible client) :
			   RNCP + devis signe, puis devis gratuit + facture. « Facture » au singulier
			   pour que la 2e ligne tienne en largeur sur telephone.
			   Elles passent volontairement sous la ligne de flottaison sur telephone. */
			?>
			<div class="trust-chips">
				<span class="chip"><?php echo mld_icon( 'badge' ); ?> Diplômé RNCP</span>
				<span class="chip"><?php echo mld_icon( 'check' ); ?> Devis signé avant travaux</span>
				<span class="chip"><?php echo mld_icon( 'receipt' ); ?> Devis gratuit</span>
				<span class="chip"><?php echo mld_icon( 'file' ); ?> Facture conforme assurance</span>
			</div>
		</div>
	</div>
</section>

<section class="stats" aria-label="En bref">
	<div class="wrap">
		<div class="stat reveal" style="--i:0"><span class="stat-num"><span class="js-count" data-to="20">0</span>&nbsp;km</span><div class="stat-label">de rayon d'intervention</div></div>
		<div class="stat reveal" style="--i:1"><span class="stat-num">&lt; 20 min</span><div class="stat-label">pour intervenir sur place</div></div>
		<div class="stat reveal" style="--i:2"><span class="stat-num">7j/7</span><div class="stat-label">de jour comme de nuit</div></div>
		<div class="stat reveal" style="--i:3"><span class="stat-num">0&nbsp;€</span><div class="stat-label">d'écart entre le devis et la facture</div></div>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap wrap--wide">
		<div class="section-head section-head--split reveal">
			<h2 class="eyebrow">Mes prestations de serrurerie au Kremlin-Bicêtre</h2>
			<?php /* Maquette client : seule cette phrase en grosse police bleue, le reste en
			         police de texte courante, avec deux passages en gras. */ ?>
			<p class="lead">Je mets mon expertise technique au service de votre sécurité.</p>
		</div>
		<!-- SEO copy moved out of the hero (was a 90-word wall on mobile). -->
		<div class="services-note reveal">
			<p><strong>Du dépannage d'urgence à la sécurisation</strong> en passant par le vitrage et les contrôles d'accès, découvrez mes prestations sur mesure pour particuliers et professionnels.</p>
			<p>Ouverture de porte claquée, bloquée ou verrouillée, changement de serrure et de cylindre, porte de garage, contrôle d'accès, pose de ferme porte, blindage de porte, dépannage volets roulants, rideaux métalliques, vitrage et boîtes aux lettres. J'agis dans la déontologie professionnelle du secteur de la serrurerie&nbsp;: <strong>mes factures sont conformes pour une prise en charge par les compagnies d'assurance</strong>.</p>
		</div>
		<?php get_template_part( 'template-parts/service-cards' ); ?>
	</div>
</section>

<?php
/* Bloc « Avis Google » : juste apres les prestations, avant « Un artisan serrurier diplômé RNCP ».
   Les fonds alternent gris/blanc de section en section ; ce bloc etant blanc, les deux
   sections suivantes basculent pour garder le rythme (voir le commentaire ci-dessous). */
get_template_part( 'template-parts/google-reviews' );
?>

<section class="section section--alt">
	<div class="wrap">
		<div class="about">
			<div class="about__content reveal">
				<h2>Un artisan serrurier diplômé RNCP au Kremlin-Bicêtre</h2>
				<p class="lead">Artisan diplômé RNCP (reconnu par l'État), je place la réactivité, l'honnêteté et le professionnalisme au cœur de mes interventions. Je sélectionne des équipements certifiés pour offrir à chaque client une tranquillité d'esprit totale et durable, de jour comme de nuit.</p>
			</div>
			<div class="about__media media reveal" style="--i:1">
				<picture><source srcset="<?php echo esc_url( $img_base . '/about.webp' ); ?>" type="image/webp"><img class="js-fade" src="<?php echo esc_url( $img_base . '/about.jpg' ); ?>" width="900" height="760" alt="Serrure et cylindre de sécurité" loading="lazy"></picture>
				<!-- ponytail: swap for a real photo of the artisan / an intervention when supplied. -->
					<div class="about__badge"><b>7j/7</b><span>Jour comme nuit,<br>jours fériés inclus</span></div>
			</div>
		</div>
	</div>
</section>

<?php
/* Rythme des fonds sur l'accueil : gris / blanc / gris / blanc / gris.
   prestations(gris) -> avis(blanc) -> artisan(gris) -> methode(blanc) -> FAQ(gris).
   Deux sections de meme fond qui se suivent fusionnent en un seul pave, d'ou l'alternance. */
?>
<section class="section">
	<div class="wrap">
		<div class="steps">
			<div class="steps__intro reveal">
				<p class="eyebrow">Comment ça marche</p>
				<h2>Ma méthode d'intervention en 4 étapes</h2>
				<p class="lead">Découvrez comment je m'organise pour vous garantir une prise en charge rapide, transparente et totalement sécurisée à chaque appel. Parce qu'une situation d'urgence est toujours stressante, j'ai optimisé mon processus de travail : de votre appel initial jusqu'à la fin des travaux, chaque étape est validée pour vous assurer un dépannage sans aucune surprise.</p>
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Demander un devis <?php echo mld_icon( 'arrow' ); ?></a>
			</div>
			<div class="steps__list">
				<div class="step reveal" style="--i:0">
					<span class="step__num">01</span>
					<h3>Prise de contact</h3>
					<p>Vous me contactez par téléphone pour m'expliquer votre urgence.</p>
				</div>
				<div class="step reveal" style="--i:1">
					<span class="step__num">02</span>
					<h3>Estimation et devis</h3>
					<p>J'analyse la situation et je vous propose un devis transparent.</p>
				</div>
				<div class="step reveal" style="--i:2">
					<span class="step__num">03</span>
					<h3>Intervention rapide</h3>
					<p>J'interviens sur place avec mon matériel.</p>
				</div>
				<div class="step reveal" style="--i:3">
					<span class="step__num">04</span>
					<h3>Contrôle &amp; Clôture</h3>
					<p>Je vérifie les travaux avec vous et je nettoie la zone d'intervention.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
/* Section « Ce que disent mes clients » retiree a la demande du client : la preuve
   sociale Google vit desormais uniquement dans le badge en haut de page (header.php).
   template-parts/google-reviews.php est conserve, pret a etre reactive ici. */
?>

<section class="section section--alt faq-split">
	<div class="wrap wrap--wide">
		<div class="faq-split__grid">
			<aside class="faq-split__aside reveal">
				<?php /* Demande client : le serrurier en bas a droite, visage entier, jamais
				         coupe par le cadre ni par le texte. La photo n'est donc plus le fond
				         de toute la carte : elle a sa propre rangee SOUS le texte. */ ?>
				<div class="faq-cta">
					<div class="faq-cta__head">
						<h2>Prêt à sécuriser et moderniser vos installations&nbsp;?</h2>
						<p>Confiez-moi vos idées ou vos urgences.<br>Je maîtrise la suite.</p>
					</div>
					<div class="faq-cta__photo" style="background-image: url('<?php echo esc_url( $img_base . '/faq.jpg' ); ?>')" aria-hidden="true"></div>
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Parlons-en <?php echo mld_icon( 'arrow' ); ?></a>
				</div>
			</aside>
			<?php /* 18/09 (Gautheier) : le titre et le texte remontent AU-DESSUS des questions,
			         ils ne sont plus sous la photo. Ils quittent donc l'<aside> pour devenir un
			         enfant direct de la grille ; leur place exacte est fixee dans la CSS. */ ?>
			<?php /* Balisage demande par le client (1.8) : le petit titre en capitales est le
			         vrai H2 (design inchange) ; « Clarté et transparence » garde le style de
			         grand titre mais n'est qu'un <p>, sans point final. */ ?>
			<div class="faq-split__intro reveal">
				<h2 class="eyebrow">Questions fréquentes sur le dépannage en serrurerie</h2>
				<p class="faq-split__title">Clarté et transparence</p>
				<p class="lead">Vous vous posez des questions sur mes tarifs, mes délais de déplacement ou mes certifications&nbsp;? Retrouvez ici les réponses claires à vos interrogations les plus courantes pour avancer sereinement.</p>
			</div>
			<div class="faq faq-split__list">
				<?php /* Les questions sont des H3 (1.8). Un titre est autorise dans <summary> ;
				         .faq summary h3 lui retire tout style propre, l'affichage ne change pas.
				         Textes au « je » (1.10) : garder functions.php (FAQPage) identique. */ ?>
				<details open class="reveal" style="--i:0">
					<summary><h3>Quel est le délai d'intervention pour un dépannage en urgence&nbsp;?</h3></summary>
					<p>Grâce à mon intervention en moto, je garantis une arrivée en moins de 20&nbsp;minutes sur le Kremlin-Bicêtre et ses alentours. L'agilité du deux-roues me permet d'éviter les bouchons et d'intervenir plus rapidement qu'une camionnette classique.</p>
				</details>
				<details class="reveal" style="--i:1">
					<summary><h3>Combien coûte une ouverture de porte claquée&nbsp;?</h3></summary>
					<p>Chez MLD Serrurerie, la transparence est totale. Mes forfaits d'ouverture de porte claquée commencent à 90&nbsp;€ et incluent systématiquement le déplacement et la première heure de main-d'œuvre. Un devis gratuit est annoncé avant chaque intervention et signé obligatoirement par le client avant commencement des travaux.</p>
				</details>
				<details class="reveal" style="--i:2">
					<summary><h3>Est-il possible d'ouvrir une porte sans casser la serrure&nbsp;?</h3></summary>
					<p>Oui, je privilégie toujours les méthodes non-destructives comme la technique de la radio ou le crochetage de précision. Mon objectif est de préserver votre serrure existante pour limiter vos frais.</p>
				</details>
				<details class="reveal" style="--i:3">
					<summary><h3>Proposez-vous le remplacement de serrure après un vol de clés&nbsp;?</h3></summary>
					<p>Absolument. Je dispose d'un stock de cylindres haute sécurité certifiés A2P pour sécuriser immédiatement votre domicile après une perte ou un vol de clés.</p>
				</details>
				<details class="reveal" style="--i:4">
					<summary><h3>Quels sont vos horaires d'intervention&nbsp;?</h3></summary>
					<p>Je suis disponible 24h/24 et 7j/7, y compris les jours fériés et les week-ends, pour toute urgence en serrurerie sur le secteur du 94, 92, 93, 75, 91, 95.</p>
				</details>
			</div>
		</div>
	</div>
</section>

<?php get_footer();
