<?php
/** Tarifs (NEW). Highest commercial value, promo juillet/août live. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<section class="hero reveal" style="--img: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/hero.jpg' ); ?>')">
	<div class="wrap">
		<div class="hero__inner">
			<p class="eyebrow"><span class="hero__dot"></span> Tarifs transparents</p>
			<h1>Tarifs</h1>
			<p class="hero__sub">Devis gratuit avant intervention à partir de 1&nbsp;€. Devis signé par le client avant début des travaux. Transparence totale sur les tarifs, vous ne payez que ce que vous acceptez.</p>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">

		<div class="promo reveal"><?php echo mld_icon( 'clock' ); ?> Offre promotionnelle pour les mois de juillet et août : &minus;25&nbsp;% sur toutes les ouvertures (hors matériel).</div>

		<div class="about reveal" style="margin-top:36px">
			<div class="about__media media reveal" style="--i:1">
				<img class="js-fade" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/about.jpg' ); ?>" width="900" height="760" alt="Ouverture de serrure et changement de cylindre par un serrurier" loading="lazy">
			</div>
			<div class="about__content reveal" style="--i:2">
				<h2><span style="color:var(--accent-aa)">Tarifs</span> d'intervention</h2>
				<p class="lead">Chez <strong>MLD Serrurerie</strong>, nous appliquons une politique tarifaire claire, honnête et sans surprise, conforme aux bonnes pratiques du secteur. Chaque intervention fait l'objet d'un diagnostic préalable afin de vous communiquer <strong>un prix précis avant déplacement</strong>, que ce soit pour une ouverture de porte, un changement de serrure ou une mise en sécurité après effraction.</p>
				<p>Nos tarifs peuvent varier selon plusieurs critères&nbsp;: le type de porte, le niveau de sécurité de votre serrure, la complexité de l'intervention ainsi que le créneau horaire choisi (jour, soir, nuit, week-end).</p>

				<ul class="check-list">
					<li class="reveal" style="--i:0"><?php echo mld_icon( 'check' ); ?> Ouverture de porte claquée&nbsp;: <strong>à partir de 90&nbsp;€*</strong></li>
					<li class="reveal" style="--i:1"><?php echo mld_icon( 'check' ); ?> Ouverture de porte verrouillée&nbsp;: <strong>à partir de 170&nbsp;€*</strong></li>
					<li class="reveal" style="--i:2"><?php echo mld_icon( 'check' ); ?> Ouverture de serrure blindée&nbsp;: <strong>à partir de 190&nbsp;€*</strong></li>
					<li class="reveal" style="--i:3"><?php echo mld_icon( 'check' ); ?> Changement de serrure&nbsp;: <strong>à partir de 95&nbsp;€*</strong></li>
				</ul>
				<p class="footnote">* Devis réalisé sur place, confirmation et signature du devis final avant intervention.</p>

				<div class="cta-row">
					<a class="btn btn--call" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appelez-nous</a>
					<a class="btn btn--wa" href="<?php echo esc_url( MLD_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo mld_icon( 'chat' ); ?> WhatsApp</a>
				</div>
			</div>
		</div>

	</div>
</section>

<?php get_footer();
