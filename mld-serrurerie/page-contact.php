<?php
/** Contact. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<section class="hero reveal" style="--img: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/hero.jpg' ); ?>')">
	<div class="wrap">
		<div class="hero__inner">
			<p class="eyebrow"><span class="hero__dot"></span> Contact</p>
			<h1>Contact de serrurerie gratuit au Kremlin-Bicêtre et alentours</h1>
			<ul class="contact-lines" style="color:#e2eaf3">
				<li><?php echo mld_icon( 'phone' ); ?> <a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>" style="color:#fff"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a></li>
				<li><?php echo mld_icon( 'mail' ); ?> <a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>" style="color:#fff"><?php echo esc_html( MLD_EMAIL ); ?></a></li>
				<li><?php echo mld_icon( 'pin' ); ?> Le Kremlin-Bicêtre (94) et alentours, rayon 20&nbsp;km, Val-de-Marne</li>
			</ul>
			<a class="btn btn--primary btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Mon expertise à votre service</a>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="grid">
			<article class="card reveal" style="--i:0">
				<div class="card__icon"><?php echo mld_icon( 'phone' ); ?></div>
				<h3>Téléphone</h3>
				<p><a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a><br>Disponible 7j/7, jour comme nuit.</p>
			</article>
			<article class="card reveal" style="--i:1">
				<div class="card__icon"><?php echo mld_icon( 'mail' ); ?></div>
				<h3>Email</h3>
				<p><a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a></p>
			</article>
			<article class="card reveal" style="--i:2">
				<div class="card__icon"><?php echo mld_icon( 'pin' ); ?></div>
				<h3>Zone d'intervention</h3>
				<p>Le Kremlin-Bicêtre et un rayon de 20&nbsp;km dans le Val-de-Marne.</p>
			</article>
		</div>

		<div class="center reveal" style="margin-top:30px">
			<a class="btn btn--call btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appelez-nous</a>
			<a class="btn btn--wa btn--lg" href="<?php echo esc_url( MLD_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo mld_icon( 'chat' ); ?> WhatsApp</a>
		</div>

		<!-- ponytail: no form yet, tel/mailto/WhatsApp cover the "locked out, on a phone" case with zero JS and zero spam surface. -->
	</div>
</section>

<?php get_footer();
