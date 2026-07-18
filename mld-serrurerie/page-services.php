<?php
/** Services. Reproduces the reference Services page (PRD.docx §6): the 6 principal
 *  services as detailed blocks, then the 4 new services appended. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<section class="hero hero--split reveal">
	<div class="hero-split__text">
		<p class="eyebrow">Nos prestations en serrurerie</p>
		<h1>Du dépannage urgent à l'installation, des solutions fiables et durables.</h1>
		<div class="hero-cta">
			<a class="btn btn--primary btn--caps" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Obtenir un devis <?php echo mld_icon( 'arrow' ); ?></a>
		</div>
	</div>
	<div class="hero-split__media">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/cta.jpg' ); ?>" alt="Pose d'un cylindre de serrure par un serrurier professionnel" width="1200" height="800" fetchpriority="high">
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head center reveal"><h2>Mes prestations principales</h2></div>
		<?php get_template_part( 'template-parts/service-details-principal' ); ?>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap">
		<div class="section-head center reveal">
			<h2>Et aussi : courrier, volets, vitrage et contrôle d'accès</h2>
		</div>
		<?php get_template_part( 'template-parts/service-details' ); ?>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="cta-band reveal">
			<h2>Une urgence&nbsp;? Un projet&nbsp;?</h2>
			<p>Appelez-moi ou demandez un devis gratuit : réponse rapide, devis clair avant toute intervention.</p>
			<div class="cta-row">
				<a class="btn btn--primary btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
				<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer();
