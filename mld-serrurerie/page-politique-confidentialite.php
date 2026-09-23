<?php
/** Politique de confidentialité, lien présent dans le footer (B5). Contenu en attente. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<section class="section">
	<div class="wrap" style="max-width:760px">
		<h1>Politique de confidentialité</h1>
		<p>MLD Serrurerie s'engage à protéger la confidentialité des données de ses visiteurs. Cette page décrit les données collectées sur ce site, leur finalité et vos droits.</p>

		<h2>Responsable du traitement</h2>
		<p>MLD Serrurerie (Michael Leteissier), 28 avenue des Pépinières, 94260 Fresnes.<br>
		   Contact : <a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a> — <a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a></p>

		<h2>Données collectées</h2>
		<p>Ce site ne collecte des données que lorsque vous remplissez volontairement le formulaire de contact ou de devis. Les champs concernés sont : nom, adresse email, numéro de téléphone, code postal, adresse d'intervention, numéro de sinistre (facultatif, assurance), type de prestation, degré d'urgence et le contenu de votre message.</p>
		<p>Aucune donnée n'est collectée par simple navigation à des fins publicitaires, et le site n'utilise ni traceur publicitaire ni revente de données.</p>

		<h2>Finalité et base légale</h2>
		<p>Ces données servent uniquement à traiter votre demande d'intervention ou de devis et à vous recontacter. La base légale est votre consentement (envoi du formulaire), puis l'exécution de mesures précontractuelles ou du contrat en cas d'intervention.</p>

		<h2>Destinataires et hébergement</h2>
		<p>Les données sont transmises par email à MLD Serrurerie et enregistrées dans l'espace d'administration du site, hébergé en France par LWS — Ligne Web Services (10 rue de Penthièvre, 75008 Paris). Elles ne sont ni cédées ni vendues à des tiers, et ne font l'objet d'aucun transfert hors Union européenne.</p>

		<h2>Durée de conservation</h2>
		<p>Les demandes non suivies d'intervention sont conservées 12 mois maximum. En cas d'intervention, les données de facturation sont conservées le temps prévu par les obligations comptables et fiscales (10 ans).</p>

		<h2>Cookies</h2>
		<p>Ce site ne dépose aucun cookie publicitaire ni de mesure d'audience tierce. Seuls des cookies techniques strictement nécessaires au fonctionnement du site peuvent être utilisés ; ils ne requièrent pas de consentement préalable.</p>

		<h2>Vos droits</h2>
		<p>Conformément au RGPD et à la loi Informatique et Libertés, vous disposez d'un droit d'accès, de rectification, d'effacement, de limitation, d'opposition et de portabilité de vos données. Pour l'exercer, écrivez à <a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a> ; une réponse vous sera apportée sous un mois.</p>
		<p>Si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL : <a href="https://www.cnil.fr" rel="noopener nofollow" target="_blank">www.cnil.fr</a>.</p>
	</div>
</section>
<?php get_footer();
