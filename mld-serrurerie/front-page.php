<?php
/** Accueil (static front page). */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
// Self-hosted photos (Unsplash, free for commercial use). Swap for the client's real cylinder + CTA photos when supplied (B4).
$img_base = get_template_directory_uri() . '/assets/img';
$hero_img = "url('$img_base/hero.jpg')";
?>

<section class="hero hero--tall reveal" style="--img: <?php echo $hero_img; ?>">
	<div class="wrap">
		<div class="hero__inner">
			<p class="eyebrow">Le Kremlin-Bicêtre (94) · Diplômé RNCP</p>
			<h1>Serrurier d'urgence au Kremlin-Bicêtre, sur place en moins d'une heure</h1>
			<p class="hero__sub">Artisan serrurier diplômé RNCP, mobile sur Le Kremlin-Bicêtre et dans un rayon de 20&nbsp;km. Un devis clair avant chaque intervention, jamais de mauvaise surprise.</p>
			<div class="hero-cta">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit <?php echo mld_icon( 'check' ); ?></a>
				<a class="btn btn--ghost btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?> <?php echo mld_icon( 'arrow' ); ?></a>
			</div>
			<div class="trust-chips">
				<span class="chip"><?php echo mld_icon( 'badge' ); ?> Diplômé RNCP</span>
				<span class="chip"><?php echo mld_icon( 'clock' ); ?> Sur place en moins d'une heure</span>
				<span class="chip"><?php echo mld_icon( 'receipt' ); ?> Devis signé avant travaux</span>
				<span class="chip"><?php echo mld_icon( 'file' ); ?> Factures conformes assurance</span>
			</div>
		</div>
	</div>
</section>

<section class="stats" aria-label="En bref">
	<div class="wrap">
		<div class="stat reveal" style="--i:0"><span class="stat-num"><span class="js-count" data-to="20">0</span></span><div class="stat-label">km de rayon d'intervention</div></div>
		<div class="stat reveal" style="--i:1"><span class="stat-num">&lt; 1h</span><div class="stat-label">d'intervention sur place</div></div>
		<div class="stat reveal" style="--i:2"><span class="stat-num">7j/7</span><div class="stat-label">de jour comme de nuit</div></div>
		<div class="stat reveal" style="--i:3"><span class="stat-num"><span class="js-count" data-to="100">0</span>%</span><div class="stat-label">devis signé avant travaux</div></div>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap wrap--wide">
		<div class="section-head section-head--split reveal">
			<h2 class="eyebrow">Mes prestations globales en serrurerie</h2>
			<p class="lead">Je mets mon expertise technique au service de votre sécurité. Du dépannage d'urgence à la sécurisation en passant par le vitrage et les contrôles d'accès, découvrez mes prestations sur mesure pour particuliers et professionnels.</p>
		</div>
		<!-- SEO copy moved out of the hero (was a 90-word wall on mobile). -->
		<p class="services-note reveal">Ouverture de porte claquée, bloquée ou verrouillée, changement de serrure et de cylindre, porte de garage, contrôle d'accès, pose de ferme porte, blindage de porte, dépannage volets roulants, vitrage et boîtes aux lettres. Nous agissons dans la déontologie professionnelle du secteur de la serrurerie&nbsp;: nos factures sont conformes pour une prise en charge par les compagnies d'assurance.</p>
		<?php get_template_part( 'template-parts/service-cards' ); ?>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="about">
			<div class="about__content reveal">
				<h2>Un artisan de confiance, jour comme nuit</h2>
				<p class="lead">Artisan diplômé RNCP (reconnu par l'État), je place la réactivité, l'honnêteté et le professionnalisme au cœur de mes interventions. Je sélectionne des équipements certifiés pour offrir à chaque client une tranquillité d'esprit totale et durable, de jour comme de nuit.</p>
			</div>
			<div class="about__media media reveal" style="--i:1">
				<img class="js-fade" src="<?php echo esc_url( $img_base . '/about.jpg' ); ?>" width="900" height="760" alt="Serrure et cylindre de sécurité" loading="lazy">
				<!-- ponytail: swap for a real photo of the artisan / an intervention when supplied. -->
					<div class="about__badge"><b>7j/7</b><span>Jour comme nuit,<br>jours fériés inclus</span></div>
			</div>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap">
		<div class="steps">
			<div class="steps__intro reveal">
				<p class="eyebrow">Comment ça marche</p>
				<h2>Ma méthode d'intervention en 4 étapes</h2>
				<p class="lead">Découvrez comment je m'organise pour vous garantir une prise en charge rapide, transparente et totalement sécurisée à chaque appel. Parce qu'une situation d'urgence est toujours stressante, j'ai optimisé mon processus de travail : de votre appel initial jusqu'à la fin des travaux, chaque étape est validée pour vous assurer un dépannage sans aucune surprise.</p>
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Demander un devis <?php echo mld_icon( 'arrow' ); ?></a>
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

<section class="section section--alt faq-split">
	<div class="wrap wrap--wide">
		<div class="faq-split__grid">
			<aside class="faq-split__aside reveal">
				<div class="faq-cta" style="--img: url('<?php echo esc_url( $img_base . '/faq.jpg' ); ?>')">
					<div class="faq-cta__head">
						<h2>Prêt à sécuriser et moderniser vos installations&nbsp;?</h2>
						<p>Confiez-moi vos idées ou vos urgences. Je maîtrise la suite.</p>
					</div>
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Parlons-en <?php echo mld_icon( 'arrow' ); ?></a>
				</div>
				<div class="faq-split__intro">
					<p class="eyebrow">Questions fréquentes sur nos interventions</p>
					<h2>Clarté et transparence.</h2>
					<p class="lead">Vous vous posez des questions sur nos tarifs, nos délais de déplacement ou nos certifications&nbsp;? Retrouvez ici les réponses claires à vos interrogations les plus courantes pour avancer sereinement.</p>
				</div>
			</aside>
			<div class="faq faq-split__list">
				<details open class="reveal" style="--i:0">
					<summary>Quel est le délai d'intervention pour un dépannage en urgence&nbsp;?</summary>
					<p>Grâce à notre intervention en moto, nous garantissons une arrivée en moins de 20&nbsp;minutes sur le Kremlin-Bicêtre et ses alentours. L'agilité des deux-roues nous permet d'éviter les bouchons et d'intervenir plus rapidement qu'une camionnette classique.</p>
				</details>
				<details class="reveal" style="--i:1">
					<summary>Combien coûte une ouverture de porte claquée&nbsp;?</summary>
					<p>Chez MLD Serrurerie, la transparence est totale. Nos forfaits d'ouverture de porte claquée commencent à 90&nbsp;€ et incluent systématiquement le déplacement et la première heure de main-d'œuvre. Un devis gratuit est annoncé avant chaque intervention et signé obligatoirement par le client avant commencement des travaux.</p>
				</details>
				<details class="reveal" style="--i:2">
					<summary>Est-il possible d'ouvrir une porte sans casser la serrure&nbsp;?</summary>
					<p>Oui, nous privilégions toujours les méthodes non-destructives comme la technique de la radio ou le crochetage de précision. Notre objectif est de préserver votre serrure existante pour limiter vos frais.</p>
				</details>
				<details class="reveal" style="--i:3">
					<summary>Proposez-vous le remplacement de serrure après un vol de clés&nbsp;?</summary>
					<p>Absolument. Nous disposons d'un stock de cylindres haute sécurité certifiés A2P pour sécuriser immédiatement votre domicile après une perte ou un vol de clés.</p>
				</details>
				<details class="reveal" style="--i:4">
					<summary>Quels sont vos horaires d'intervention&nbsp;?</summary>
					<p>Nous sommes disponibles 24h/24 et 7j/7, y compris les jours fériés et les week-ends, pour toute urgence en serrurerie sur le secteur du 94, 92, 93, 75, 91, 95.</p>
				</details>
			</div>
		</div>
	</div>
</section>

<?php get_footer();
