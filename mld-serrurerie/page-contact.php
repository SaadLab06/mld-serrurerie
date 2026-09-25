<?php
/** Contact. */
if ( ! defined( 'ABSPATH' ) ) exit;

$mld_sent  = false;
$mld_error = '';
if ( isset( $_POST['mld_contact_submit'] ) ) {
	if ( ! empty( $_POST['mld_hp'] ) ) {
		$mld_sent = true; // honeypot tripped: pretend success, drop silently.
	} elseif ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mld_contact_nonce'] ?? '' ) ), 'mld_contact' ) ) {
		$mld_error = 'Une erreur est survenue, merci de réessayer.';
	} else {
		$name    = sanitize_text_field( wp_unslash( $_POST['mld_name'] ?? '' ) );
		$zip     = sanitize_text_field( wp_unslash( $_POST['zip'] ?? '' ) );
		$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$address = sanitize_text_field( wp_unslash( $_POST['address'] ?? '' ) );
		$claim   = sanitize_text_field( wp_unslash( $_POST['claim'] ?? '' ) );
		$service = sanitize_text_field( wp_unslash( $_POST['service'] ?? '' ) );
		$urgency = sanitize_text_field( wp_unslash( $_POST['urgency'] ?? '' ) );
		$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
		// RGPD (9.3) : sans la case cochee, rien n'est enregistre ni envoye.
		$consent = ! empty( $_POST['consent'] ) ? current_time( 'mysql' ) : '';

		if ( ! $name || ! $phone || ! is_email( $email ) || ! $service || ! $urgency || ! $message ) {
			$mld_error = 'Merci de remplir tous les champs obligatoires.';
		} elseif ( ! $consent ) {
			$mld_error = "Merci de cocher la case d'accord sur l'utilisation de vos données pour que je puisse traiter votre demande.";
		} else {
			// Logged to wp-admin (Demandes) first so a lead is never lost even if the mail send below fails.
			$lead_id = wp_insert_post( array(
				'post_type'   => 'mld_lead',
				'post_status' => 'publish',
				'post_title'  => $name . ' — ' . $service,
			) );
			$mld_sent = (bool) $lead_id;
			if ( $lead_id ) {
				// `consent` garde la date et l'heure de l'accord : c'est la preuve a produire en cas de demande RGPD.
				foreach ( compact( 'zip', 'phone', 'email', 'address', 'claim', 'service', 'urgency', 'message', 'consent' ) as $mld_k => $mld_v ) {
					update_post_meta( $lead_id, $mld_k, $mld_v );
				}
				$body = "Nom : $name\nCode postal : $zip\nTéléphone : $phone\nEmail : $email\nAdresse : $address\nNuméro de sinistre (assurance) : $claim\nType de prestation : $service\nDegré d'urgence : $urgency\nConsentement RGPD : accepté le $consent\n\nMessage :\n$message";
				$mld_mailed = (bool) wp_mail( MLD_EMAIL, 'Nouvelle demande de contact — ' . $name, $body, array( 'Reply-To: ' . $email ) );
				update_post_meta( $lead_id, 'mail_sent', $mld_mailed );
			} else {
				$mld_error = "L'envoi a échoué, merci de nous appeler directement.";
			}
		}
	}
}

get_header();
?>

<?php /* Hero refait (3.1 du cahier client), meme gabarit que Tarifs et Services. La liste
         telephone / e-mail / zone qu'il contenait n'est pas perdue : ces trois infos sont
         dans les blocs sous le H2 juste en dessous (3.2). */ ?>
<section class="hero reveal" style="--img: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/hero.jpg' ); ?>'); background-position: right center">
	<div class="wrap">
		<div class="hero__inner">
			<p class="eyebrow"><span class="hero__dot"></span> Contact</p>
			<h1>Contacter votre serrurier au Kremlin-Bicêtre</h1>
			<p class="hero__sub">Disponible 24h/24 et 7j/7, y compris la nuit et les jours fériés. Devis gratuit avant toute intervention.</p>
			<div class="hero-cta">
				<a class="btn btn--primary btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appeler le <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
			</div>
			<?php echo mld_rating_badge(); ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="contact-split">
			<?php /* 3.2 : les blocs etaient des H3 directement sous le H1. Un H2 les regroupe,
			         dans l'ordre demande par le client. */ ?>
			<div class="contact-info reveal">
				<h2>Contacter votre serrurier au Kremlin-Bicêtre</h2>
				<div class="contact-info__block">
					<h3>Téléphone</h3>
					<p><a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a></p>
				</div>
				<div class="contact-info__block">
					<h3>E-mail</h3>
					<p><a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a></p>
				</div>
				<div class="contact-info__block">
					<h3>Horaires</h3>
					<p>24h/24 et 7j/7 non stop</p>
				</div>
				<div class="contact-info__block">
					<h3>Zone d'intervention</h3>
					<p>Le Kremlin-Bicêtre (94) et alentours, rayon 20&nbsp;km, Val-de-Marne</p>
				</div>
			</div>

			<?php /* id="formulaire" : cible du bouton « Demander un devis gratuit » de la page
			         Tarifs. Pose aussi sur le message de succes, qui remplace le formulaire. */ ?>
			<?php if ( $mld_sent ) : ?>
				<p id="formulaire" class="form-notice form-notice--ok reveal">Merci, votre demande a bien été envoyée. Nous vous recontactons rapidement.</p>
			<?php else : ?>
			<?php get_template_part( 'template-parts/contact-form', null, array( 'prefix' => 'f', 'id' => 'formulaire', 'error' => $mld_error ) ); ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer();
