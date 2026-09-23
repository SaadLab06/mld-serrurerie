<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">

			<div class="footer-col footer-col--brand reveal" style="--i:0">
				<p class="footer-tagline">L'exigence de votre sécurité.</p>
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-devis-open>Devis gratuit <?php echo mld_icon( 'receipt' ); ?></a>

				<?php /* Reseaux sociaux : remontes de l'etagere collante vers le pied de page (demande client). */ ?>
				<div class="social-follow">
					<span class="social-follow__label">Suivez mes interventions</span>
					<a href="https://www.tiktok.com/@mld_serrurerie" target="_blank" rel="noopener" aria-label="TikTok MLD Serrurerie"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.53.02C13.84 0 15.14.01 16.44 0c.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg></a>
					<a href="https://snapchat.com/t/lAzpm0sJ" target="_blank" rel="noopener" aria-label="Snapchat MLD Serrurerie"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.206.793c.99 0 4.347.276 5.93 3.821.529 1.193.403 3.219.299 4.847l-.003.06c-.012.18-.022.345-.03.51.075.045.203.09.401.09.3-.016.659-.12 1.033-.301.165-.088.344-.104.464-.104.182 0 .359.029.509.09.45.149.734.479.734.838.015.449-.39.839-1.213 1.168-.089.029-.209.075-.344.119-.45.135-1.139.36-1.333.81-.09.224-.061.524.12.868l.015.015c.06.136 1.526 3.475 4.791 4.014.255.044.435.27.42.509 0 .075-.015.149-.045.225-.24.569-1.273.988-3.146 1.271-.059.091-.12.375-.164.57-.029.179-.074.36-.134.553-.076.271-.27.405-.555.405h-.03c-.135 0-.313-.031-.538-.074-.36-.075-.765-.135-1.273-.135-.3 0-.599.015-.913.074-.6.104-1.123.464-1.723.884-.853.599-1.826 1.288-3.294 1.288-.06 0-.119-.015-.18-.015h-.149c-1.468 0-2.427-.675-3.279-1.288-.599-.42-1.107-.779-1.707-.884-.314-.045-.629-.074-.928-.074-.54 0-.958.089-1.272.149-.211.043-.391.074-.54.074-.374 0-.523-.224-.583-.42-.061-.192-.09-.389-.135-.567-.046-.181-.105-.494-.166-.57-1.918-.222-2.95-.642-3.189-1.226-.031-.06-.052-.135-.055-.211-.015-.24.165-.465.42-.509 3.264-.54 4.73-3.879 4.791-4.02l.016-.029c.18-.345.224-.645.119-.869-.195-.434-.884-.658-1.332-.809-.121-.029-.24-.074-.346-.119-1.107-.435-1.257-.93-1.197-1.273.09-.479.674-.793 1.168-.793.146 0 .27.029.383.074.42.194.789.3 1.104.3.234 0 .384-.06.465-.105l-.03-.539c-.105-1.628-.24-3.657.297-4.859C7.9 1.069 11.252.793 12.206.793z"/></svg></a>
				</div>
			</div>

			<div class="footer-col reveal" style="--i:1">
				<h3>Navigation</h3>
				<nav aria-label="Navigation pied de page">
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
						<li><a href="<?php echo esc_url( home_url( '/tarifs/' ) ); ?>">Tarifs</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
					</ul>
				</nav>
			</div>

			<div class="footer-col reveal" style="--i:2">
				<h3>Services</h3>
				<ul>
					<?php
					/* Libelle => ancre du bloc sur /services/ (6.1 du cahier client), les memes
					   que les cartes de l'accueil. build-preview.php verifie que chaque ancre a
					   son id sur la page Services. Rideaux metalliques ajoute : la liste du
					   pied de page avait oublie ce service, comme l'accueil avant la 1.38.4. */
					$mld_footer_services = array(
						'Ouverture de porte'                                   => 'ouverture-de-porte',
						'Ouverture de porte blindée'                           => 'ouverture-porte-blindee',
						'Ouverture de serrure blindée'                         => 'ouverture-serrure-blindee',
						'Blindage de porte'                                    => 'blindage-de-porte',
						'Dépannage serrurerie'                                 => 'depannage-serrurerie',
						'Changement de serrure'                                => 'changement-de-serrure',
						'Ouverture de boîte aux lettres'                       => 'ouverture-boite-aux-lettres',
						'Dépannages et interventions sur volets roulants'      => 'volets-roulants',
						'Dépannages et interventions sur du vitrage'           => 'vitrage',
						"Dépannages et interventions pour le contrôle d'accès" => 'controle-acces',
						'Entretien et pose de ferme-porte'                     => 'ferme-porte',
						'Dépannage et rideaux métalliques'                     => 'rideaux-metalliques',
					);
					$mld_services_url = home_url( '/services/' );
					foreach ( $mld_footer_services as $mld_service_label => $mld_service_ancre ) :
					?>
						<li><a href="<?php echo esc_url( $mld_services_url . '#' . $mld_service_ancre ); ?>"><?php echo esc_html( $mld_service_label ); ?></a></li>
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
				<a href="<?php echo esc_url( home_url( '/politique-confidentialite/' ) ); ?>">Politique de confidentialité</a>
				<a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>">Mentions légales</a>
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
	<a class="cb-devis" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-devis-open><?php echo mld_icon( 'receipt' ); ?> Devis gratuit</a>
</nav>

<!-- Devis en ligne popup. No-JS fallback: the buttons keep their href to /contact. -->
<!-- ponytail: inline hide-rule so a stale/cached combined CSS can never flash the modal open on load -->
<style>.mld-modal[hidden]{display:none!important}</style>
<div class="mld-modal" id="devis-modal" hidden>
	<div class="mld-modal__backdrop" data-devis-close></div>
	<div class="mld-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="devis-modal-title">
		<button type="button" class="mld-modal__close" data-devis-close aria-label="Fermer">&times;</button>
		<h2 class="mld-modal__title" id="devis-modal-title">Devis en ligne</h2>
		<?php /* Meme formulaire que la page Contact (9.4), prefixe « dm » pour que les id restent
		         uniques sur la page Contact, ou les deux coexistent. Il poste vers /contact/. */ ?>
		<?php get_template_part( 'template-parts/contact-form', null, array( 'prefix' => 'dm', 'action' => home_url( '/contact/' ), 'reveal' => false ) ); ?>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
