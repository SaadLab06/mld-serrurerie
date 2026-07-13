<?php
/** Accueil (static front page). */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
// Self-hosted photos (Unsplash, free for commercial use). Swap for the client's real cylinder + CTA photos when supplied (B4).
$img_base = get_template_directory_uri() . '/assets/img';
$hero_img = "url('$img_base/hero.jpg')";
$cta_img  = "url('$img_base/cta.jpg')";
?>

<section class="hero hero--tall reveal" style="--img: <?php echo $hero_img; ?>">
	<div class="wrap">
		<div class="hero__inner">
			<p class="eyebrow"><span class="hero__dot"></span> Le Kremlin-Bicêtre (94) · Diplômé RNCP</p>
			<h1>Serrurier d'urgence à moto au Kremlin-Bicêtre, sur place en 20 minutes</h1>
			<p class="hero__sub">Artisan serrurier diplômé RNCP, mobile sur Le Kremlin-Bicêtre et dans un rayon de 20&nbsp;km. Ouverture de porte claquée, bloquée, verrouillée, changement de serrure, de cylindre, porte de garage, contrôle d'accès, pose de ferme porte, blindage de porte, dépannage volets roulants, vitrage et boîtes aux lettres&nbsp;— un devis clair avant chaque intervention, jamais de mauvaise surprise. Nous agissons dans la déontologie professionnelle du secteur de la serrurerie, nos factures sont conformes pour une prise en charge par les compagnies d'assurance.</p>
			<div class="hero-cta">
				<a class="btn btn--primary btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
				<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit</a>
			</div>
			<div class="trust-chips">
				<span class="chip"><?php echo mld_icon( 'badge' ); ?> Diplômé RNCP</span>
				<span class="chip"><?php echo mld_icon( 'clock' ); ?> Sur place en 20 min à moto</span>
				<span class="chip"><?php echo mld_icon( 'receipt' ); ?> Devis signé avant travaux</span>
				<span class="chip"><?php echo mld_icon( 'file' ); ?> Factures conformes assurance</span>
			</div>
		</div>
	</div>
</section>

<section class="stats" aria-label="En bref">
	<div class="wrap">
		<div class="stat"><span class="stat-num"><span class="js-count" data-to="20">0</span></span><div class="stat-label">km de rayon d'intervention</div></div>
		<div class="stat"><span class="stat-num">20 min</span><div class="stat-label">sur place à moto</div></div>
		<div class="stat"><span class="stat-num">7j/7</span><div class="stat-label">de jour comme de nuit</div></div>
		<div class="stat"><span class="stat-num"><span class="js-count" data-to="100">0</span>%</span><div class="stat-label">devis signé avant travaux</div></div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head center reveal">
			<p class="eyebrow">Mes prestations</p>
			<h2>Mes prestations globales en serrurerie</h2>
			<p class="lead">Je mets mon expertise technique au service de votre sécurité. Du dépannage d'urgence à la sécurisation en passant par le vitrage et les contrôles d'accès, découvrez mes prestations sur mesure pour particuliers et professionnels.</p>
		</div>
		<?php get_template_part( 'template-parts/service-cards' ); ?>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap">
		<div class="section-head center reveal">
			<h2>Des interventions précises, du courrier au contrôle d'accès</h2>
		</div>
		<?php get_template_part( 'template-parts/service-details' ); ?>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="about">
			<div class="about__media media reveal">
				<img class="js-fade" src="<?php echo esc_url( $img_base . '/about.jpg' ); ?>" width="900" height="760" alt="Serrure et cylindre de sécurité" loading="lazy">
				<!-- ponytail: swap for a real photo of the artisan / an intervention when supplied. -->
			</div>
			<div class="about__panel reveal" style="--i:1">
				<p class="eyebrow" style="color:#ffcf9e">Pourquoi me choisir</p>
				<h2>Un artisan de confiance, jour comme nuit</h2>
				<p class="lead">Artisan diplômé RNCP (reconnu par l'État), je place la réactivité, l'honnêteté et le professionnalisme au cœur de mes interventions. Je sélectionne des équipements certifiés pour offrir à chaque client une tranquillité d'esprit totale et durable, de jour comme de nuit.</p>
				<ul class="about__list">
					<li><?php echo mld_icon( 'clock' ); ?> <span>Rapidité : à moto, sur place en 20 minutes, 7j/7.</span></li>
					<li><?php echo mld_icon( 'receipt' ); ?> <span>Transparence : un devis signé avant le début des travaux.</span></li>
					<li><?php echo mld_icon( 'badge' ); ?> <span>Crédibilité : diplômé RNCP, factures conformes pour l'assurance.</span></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap">
		<div class="section-head center reveal">
			<h2>Ma méthode d'intervention en 4 étapes</h2>
			<p class="lead">Découvrez comment je m'organise pour vous garantir une prise en charge rapide, transparente et totalement sécurisée à chaque appel.</p>
			<p class="lead">Parce qu'une situation d'urgence est toujours stressante, j'ai optimisé mon processus de travail. De votre appel initial jusqu'à la fin des travaux, chaque étape est validée pour vous assurer un dépannage sans aucune surprise.</p>
		</div>
		<div class="steps">
			<div class="step reveal" style="--i:0"><span class="step__num">1</span><h3>Votre appel</h3><p>Vous me contactez par téléphone pour m'expliquer votre urgence.</p></div>
			<div class="step reveal" style="--i:1"><span class="step__num">2</span><h3>Estimation et devis</h3><p>J'analyse la situation et je vous propose un devis transparent.</p></div>
			<div class="step reveal" style="--i:2"><span class="step__num">3</span><h3>Intervention</h3><p>J'interviens sur place avec mon matériel.</p></div>
			<div class="step reveal" style="--i:3"><span class="step__num">4</span><h3>Vérification</h3><p>Je vérifie les travaux avec vous et je nettoie la zone d'intervention.</p></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="cta-band reveal" style="--img: <?php echo $cta_img; ?>">
			<h2>Prêt à sécuriser et à moderniser vos installations&nbsp;?</h2>
			<p>Confiez-moi vos idées ou vos urgences. Je maîtrise la suite.</p>
			<div class="cta-row">
				<a class="btn btn--primary btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
				<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit</a>
			</div>
		</div>
	</div>
</section>

<section class="section section--alt faq">
	<div class="wrap">
		<div class="section-head center reveal">
			<h2>Questions fréquentes</h2>
		</div>
		<div class="reveal">
			<details>
				<summary>Quel est le délai d'intervention pour un dépannage en urgence&nbsp;?</summary>
				<p>Grâce à mon intervention en moto, je garantis une arrivée en moins de 20&nbsp;minutes sur le Kremlin-Bicêtre et ses alentours. L'agilité des deux-roues me permet d'éviter les bouchons et d'intervenir plus rapidement qu'une camionnette classique.</p>
			</details>
			<details>
				<summary>Combien coûte une ouverture de porte claquée&nbsp;?</summary>
				<p>Chez MLD Serrurerie, la transparence est totale. Mes forfaits d'ouverture de porte claquée commencent à 90&nbsp;€ et incluent systématiquement le déplacement et la première heure de main-d'œuvre. Un devis gratuit est annoncé avant chaque intervention et signé obligatoirement par le client avant le commencement des travaux.</p>
			</details>
			<details>
				<summary>Est-il possible d'ouvrir une porte sans casser la serrure&nbsp;?</summary>
				<p>Oui, je privilégie toujours les méthodes non-destructives comme la technique de la radio ou le crochetage de précision. Mon objectif est de préserver votre serrure existante pour limiter vos frais.</p>
			</details>
			<details>
				<summary>Proposez-vous le remplacement de serrure après un vol de clés&nbsp;?</summary>
				<p>Absolument. Je dispose d'un stock de cylindres haute sécurité certifiés A2P pour sécuriser immédiatement votre domicile après une perte ou un vol de clés.</p>
			</details>
			<details>
				<summary>Quels sont vos horaires d'intervention&nbsp;?</summary>
				<p>Je suis disponible 24h/24 et 7j/7, y compris les jours fériés et les week-ends, pour toute urgence en serrurerie sur le secteur du 94, 92, 93, 75, 91, 95.</p>
			</details>
		</div>
	</div>
</section>

<?php get_footer();
