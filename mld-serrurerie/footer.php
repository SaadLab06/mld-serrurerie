<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">

			<div class="footer-col footer-col--brand reveal" style="--i:0">
				<p class="footer-tagline">L'exigence de votre sécurité.</p>
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit <?php echo mld_icon( 'receipt' ); ?></a>
			</div>

			<div class="footer-col reveal" style="--i:1">
				<h3>Navigation</h3>
				<nav aria-label="Navigation pied de page">
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Services</a></li>
						<li><a href="<?php echo esc_url( home_url( '/tarifs' ) ); ?>">Tarifs</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
					</ul>
				</nav>
			</div>

			<div class="footer-col reveal" style="--i:2">
				<h3>Services</h3>
				<ul>
					<?php
					$mld_footer_services = array(
						'Ouverture de porte',
						'Ouverture de porte blindée',
						'Ouverture de serrure blindée',
						'Blindage de porte',
						'Dépannage serrurerie',
						'Changement de serrure',
						'Ouverture de boîte aux lettres',
						'Dépannages et interventions sur volets roulants',
						'Dépannages et interventions sur du vitrage',
						"Dépannages et interventions pour le contrôle d'accès",
					);
					$mld_services_url = home_url( '/services' );
					foreach ( $mld_footer_services as $mld_service_label ) :
					?>
						<li><a href="<?php echo esc_url( $mld_services_url ); ?>"><?php echo esc_html( $mld_service_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="footer-col reveal" style="--i:3">
				<h3>Contact</h3>
				<ul class="contact-lines" style="font-size:1rem">
					<li><?php echo mld_icon( 'mail' ); ?> <a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a></li>
					<li><?php echo mld_icon( 'phone' ); ?> <a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a></li>
				</ul>
			</div>

		</div>

		<div class="footer-bottom">
			<p class="footer-copy">© <?php echo esc_html( date( 'Y' ) ); ?> MLD Serrurerie – Tous droits réservés.</p>
			<nav class="footer-legal" aria-label="Mentions légales">
				<a href="<?php echo esc_url( home_url( '/politique-confidentialite' ) ); ?>">Politique de confidentialité</a>
				<a href="<?php echo esc_url( home_url( '/mentions-legales' ) ); ?>">Mentions légales</a>
			</nav>
		</div>
	</div>
</footer>

<button type="button" class="back-to-top" aria-label="Retour en haut de page">
	<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<!-- G1: one-tap call, always reachable on mobile -->
<nav class="mobile-callbar" aria-label="Contact rapide">
	<a class="cb-call" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appeler</a>
	<a class="cb-wa" href="<?php echo esc_url( MLD_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo mld_icon( 'chat' ); ?> WhatsApp</a>
	<a class="cb-devis" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php echo mld_icon( 'receipt' ); ?> Devis</a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
