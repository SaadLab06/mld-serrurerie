<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">

			<div>
				<?php echo mld_logo(); ?>
				<p class="footer-tagline">L'exigence de votre sécurité</p>
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit</a>
				<nav aria-label="Navigation pied de page" style="margin-top:18px">
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Services</a></li>
						<li><a href="<?php echo esc_url( home_url( '/tarifs' ) ); ?>">Tarifs</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
					</ul>
				</nav>
			</div>

			<div>
				<h4>Services</h4>
				<ul>
					<li>Ouverture de porte</li>
					<li>Ouverture de porte blindée</li>
					<li>Ouverture de serrure blindée</li>
					<li>Blindage de porte</li>
					<li>Dépannage serrurerie</li>
					<li>Changement de serrure</li>
					<li>Ouverture de boîte aux lettres</li>
					<li>Dépannages et interventions sur volets roulants</li>
					<li>Dépannages et interventions sur du vitrage</li>
					<li>Dépannages et interventions pour le contrôle d'accès</li>
				</ul>
			</div>

			<div>
				<h4>Contact</h4>
				<ul class="contact-lines" style="font-size:1rem">
					<li><?php echo mld_icon( 'mail' ); ?> <a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a></li>
					<li><?php echo mld_icon( 'phone' ); ?> <a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a></li>
					<li><?php echo mld_icon( 'pin' ); ?> Le Kremlin-Bicêtre (94) et alentours, rayon 20 km</li>
				</ul>
			</div>

		</div>

		<div class="footer-legal">
			@MLD SERRURERIE – Tous droits réservés.
			<a href="<?php echo esc_url( home_url( '/politique-confidentialite' ) ); ?>">Politique de confidentialité</a> ·
			<a href="<?php echo esc_url( home_url( '/mentions-legales' ) ); ?>">Mentions légales</a>
		</div>
	</div>
</footer>

<!-- G1: one-tap call, always reachable on mobile -->
<nav class="mobile-callbar" aria-label="Contact rapide">
	<a class="cb-call" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appeler</a>
	<a class="cb-wa" href="<?php echo esc_url( MLD_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo mld_icon( 'chat' ); ?> WhatsApp</a>
	<a class="cb-devis" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php echo mld_icon( 'receipt' ); ?> Devis</a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
