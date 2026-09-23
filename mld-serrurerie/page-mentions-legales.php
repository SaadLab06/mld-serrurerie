<?php
/** Mentions légales, obligatoire en France. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<section class="section">
	<div class="wrap" style="max-width:760px">
		<h1>Mentions légales</h1>
		<?php /* 9.1 / 9.2 du cahier client, numeros confirmes par le client le 16/09/2026.
		         SIRET = SIREN + NIC 00020, cle de Luhn verifiee sur les deux. */ ?>

		<h2>Éditeur du site</h2>
		<p><strong>Raison sociale :</strong> MLD Serrurerie<br>
		   <strong>Responsable de la publication :</strong> Michael Leteissier<br>
		   <strong>Statut juridique :</strong> Entreprise individuelle (EI)<br>
		   <strong>SIREN :</strong> 943 292 318<br>
		   <strong>SIRET :</strong> 943 292 318 00020<br>
		   <strong>Adresse :</strong> 28 avenue des Pépinières, 94260 Fresnes<br>
		   <strong>Téléphone :</strong> <a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a><br>
		   <strong>Email :</strong> <a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a></p>

		<h2>Activité et zone d'intervention</h2>
		<p>Serrurerie, dépannage et sécurisation : ouverture de porte, changement de serrure, blindage, volets roulants, vitrage, contrôle d'accès et ferme-porte. Interventions au Kremlin-Bicêtre et dans un rayon d'environ 20 km.</p>
		<p><strong>Moyens de paiement acceptés :</strong> carte bancaire, Apple Pay et espèces.</p>

		<?php /* 9.2 : l'accueil affirme « déclaré et assuré », la preuve est ici. Le cahier demande aussi
		         le NOM de l'assureur et la couverture geographique : pas encore fournis par le client.
		         L'attestation expire le 31/12/2026 : a remplacer par la suivante a son renouvellement. */ ?>
		<h2>Assurance professionnelle</h2>
		<p><strong>Contrat d'assurance n° :</strong> 26076846899<br>
		   <strong>Date d'effet :</strong> 24/07/2026<br>
		   <strong>Période de validité de l'attestation :</strong> du 24/07/2026 au 31/12/2026</p>

		<h2>Hébergement</h2>
		<p>Le site est hébergé par <strong>LWS — Ligne Web Services</strong>, 10 rue de Penthièvre, 75008 Paris, France — <a href="https://www.lws.fr" rel="noopener nofollow" target="_blank">www.lws.fr</a>.</p>

		<h2>Propriété intellectuelle</h2>
		<p>L'ensemble des contenus de ce site (textes, images, logo, mise en page) est la propriété de MLD Serrurerie, sauf mention contraire. Toute reproduction ou réutilisation sans autorisation écrite préalable est interdite.</p>

		<h2>Données personnelles</h2>
		<p>Le traitement des données transmises via le formulaire de contact est décrit dans notre <a href="<?php echo esc_url( home_url( '/politique-confidentialite/' ) ); ?>">politique de confidentialité</a>.</p>

		<h2>Litiges et médiation</h2>
		<p>En cas de litige, vous pouvez saisir gratuitement un médiateur de la consommation, ou la plateforme européenne de règlement en ligne des litiges : <a href="https://ec.europa.eu/consumers/odr" rel="noopener nofollow" target="_blank">ec.europa.eu/consumers/odr</a>. Le présent site est soumis au droit français.</p>
	</div>
</section>
<?php get_footer();
