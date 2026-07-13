<?php
/** Politique de confidentialité, lien présent dans le footer (B5). Contenu en attente. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<section class="section">
	<div class="wrap" style="max-width:760px">
		<h1>Politique de confidentialité</h1>
		<!-- TODO(B5): remplacer par la politique réelle (données collectées, finalité, durée, droits RGPD, contact DPO). -->
		<p>MLD Serrurerie s'engage à protéger la confidentialité des données de ses visiteurs.</p>
		<p>Ce site ne collecte des données personnelles (nom, téléphone, email) que lorsque vous nous contactez volontairement, dans le seul but de traiter votre demande d'intervention ou de devis.</p>
		<p>Conformément au RGPD, vous disposez d'un droit d'accès, de rectification et de suppression de vos données. Pour l'exercer : <?php echo esc_html( MLD_EMAIL ); ?>.</p>
		<p><em>Document à finaliser avant la mise en ligne.</em></p>
	</div>
</section>
<?php get_footer();
