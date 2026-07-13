<?php
/** Mentions légales, obligatoire en France. Contenu en attente (B5 : SIRET manquant). */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<section class="section">
	<div class="wrap" style="max-width:760px">
		<h1>Mentions légales</h1>
		<!-- B5 partiel : statut + moyens de paiement repris de mld-serrurerie.fr. Restent : n° SIRET définitif + hébergeur LWS. -->
		<p><strong>Éditeur du site :</strong> MLD Serrurerie, Michael Leteissier</p>
		<p><strong>Adresse :</strong> Le Kremlin-Bicêtre (94)</p>
		<p><strong>Téléphone :</strong> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?><br>
		   <strong>Email :</strong> <?php echo esc_html( MLD_EMAIL ); ?></p>
		<p><strong>Statut :</strong> Entreprise individuelle (EI)<br>
		   <strong>SIRET :</strong> en cours d'immatriculation</p>
		<p><strong>Moyens de paiement acceptés :</strong> carte bancaire, Apple Pay et espèces.</p>
		<p><strong>Hébergeur :</strong> [nom et adresse de l'hébergeur, LWS — à compléter]</p>
		<p><em>SIRET à mettre à jour dès l'immatriculation, avant la mise en ligne définitive.</em></p>
	</div>
</section>
<?php get_footer();
