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

		<table class="price-table reveal">
			<thead>
				<tr><th>Prestation</th><th>Prix</th></tr>
			</thead>
			<tbody>
				<tr><td>Ouverture de porte claquée</td><td>à partir de 90&nbsp;€ *</td></tr>
				<tr><td>Ouverture de porte verrouillée</td><td>à partir de 170&nbsp;€ *</td></tr>
				<tr><td>Ouverture de serrure blindée</td><td>à partir de 190&nbsp;€ *</td></tr>
				<tr><td>Changement de serrure</td><td>à partir de 95&nbsp;€ *</td></tr>
			</tbody>
		</table>
		<p class="footnote">* Devis réalisé sur place, confirmation et signature du devis final avant intervention.</p>

		<div class="center reveal" style="margin-top:30px">
			<a class="btn btn--call btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appelez-nous</a>
			<a class="btn btn--wa btn--lg" href="<?php echo esc_url( MLD_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo mld_icon( 'chat' ); ?> WhatsApp</a>
			<a class="btn btn--wa btn--lg" href="<?php echo esc_url( MLD_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo mld_icon( 'chat' ); ?> Joignez-nous sur WhatsApp</a>
		</div>

	</div>
</section>

<?php get_footer();
