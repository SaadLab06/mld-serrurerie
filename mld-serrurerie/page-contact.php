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
		$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
		$zip     = sanitize_text_field( wp_unslash( $_POST['zip'] ?? '' ) );
		$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$address = sanitize_text_field( wp_unslash( $_POST['address'] ?? '' ) );
		$claim   = sanitize_text_field( wp_unslash( $_POST['claim'] ?? '' ) );
		$service = sanitize_text_field( wp_unslash( $_POST['service'] ?? '' ) );
		$urgency = sanitize_text_field( wp_unslash( $_POST['urgency'] ?? '' ) );
		$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

		if ( ! $name || ! $phone || ! is_email( $email ) || ! $service || ! $urgency || ! $message ) {
			$mld_error = 'Merci de remplir tous les champs obligatoires.';
		} else {
			$body = "Nom : $name\nCode postal : $zip\nTéléphone : $phone\nEmail : $email\nAdresse : $address\nNuméro de sinistre (assurance) : $claim\nType de prestation : $service\nDegré d'urgence : $urgency\n\nMessage :\n$message";
			$mld_sent = (bool) wp_mail( MLD_EMAIL, 'Nouvelle demande de contact — ' . $name, $body, array( 'Reply-To: ' . $email ) );
			if ( ! $mld_sent ) $mld_error = "L'envoi a échoué, merci de nous appeler directement.";
		}
	}
}

/* Repopulate fields after a server-side error — a failed check must not wipe a typed form. */
$mld_post = function ( $k ) {
	return sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) );
};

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
			<a class="btn btn--primary btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> Appeler le <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="contact-split">
			<div class="contact-info reveal">
				<div class="contact-info__block">
					<h3>E-mail</h3>
					<p><a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo esc_html( MLD_EMAIL ); ?></a></p>
				</div>
				<div class="contact-info__block">
					<h3>Téléphone</h3>
					<p><a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a></p>
				</div>
				<div class="contact-info__block">
					<h3>Horaires</h3>
					<p>24h/24 et 7j/7 non stop</p>
				</div>
			</div>

			<?php if ( $mld_sent ) : ?>
				<p class="form-notice form-notice--ok reveal">Merci, votre demande a bien été envoyée. Nous vous recontactons rapidement.</p>
			<?php else : ?>
			<form class="contact-form reveal" method="post">
				<?php wp_nonce_field( 'mld_contact', 'mld_contact_nonce' ); ?>
				<input type="text" name="mld_hp" value="" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

				<?php if ( $mld_error ) : ?><p class="form-notice form-notice--error"><?php echo esc_html( $mld_error ); ?></p><?php endif; ?>

				<div class="form-row">
					<div class="field reveal" style="--i:0">
						<label for="f-name">Nom et prénom *</label>
						<input id="f-name" type="text" name="name" value="<?php echo esc_attr( $mld_post( 'name' ) ); ?>" required>
					</div>
					<div class="field reveal" style="--i:1">
						<label for="f-zip">Code postal *</label>
						<input id="f-zip" type="text" name="zip" inputmode="numeric" value="<?php echo esc_attr( $mld_post( 'zip' ) ); ?>" required>
					</div>
				</div>
				<div class="form-row">
					<div class="field reveal" style="--i:2">
						<label for="f-phone">Téléphone *</label>
						<input id="f-phone" type="tel" name="phone" value="<?php echo esc_attr( $mld_post( 'phone' ) ); ?>" required>
					</div>
					<div class="field reveal" style="--i:3">
						<label for="f-email">Email *</label>
						<input id="f-email" type="email" name="email" value="<?php echo esc_attr( $mld_post( 'email' ) ); ?>" required>
					</div>
				</div>
				<div class="field reveal" style="--i:4">
					<label for="f-address">Adresse</label>
					<input id="f-address" type="text" name="address" value="<?php echo esc_attr( $mld_post( 'address' ) ); ?>">
				</div>
				<div class="field reveal" style="--i:5">
					<label for="f-claim">Numéro de sinistre (assurance)</label>
					<input id="f-claim" type="text" name="claim" value="<?php echo esc_attr( $mld_post( 'claim' ) ); ?>">
				</div>
				<div class="form-row">
					<div class="field reveal" style="--i:6">
						<label for="f-service">Type de prestation *</label>
						<select id="f-service" name="service" required>
							<option value="">- Sélectionner -</option>
							<?php foreach ( array( 'Ouverture de porte', 'Changement de serrure', 'Blindage de porte', 'Volets roulants', 'Vitrage', "Contrôle d'accès", 'Autre' ) as $mld_opt ) : ?>
								<option<?php selected( $mld_post( 'service' ), $mld_opt ); ?>><?php echo esc_html( $mld_opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field reveal" style="--i:7">
						<label for="f-urgency">Degré d'urgence *</label>
						<select id="f-urgency" name="urgency" required>
							<option value="">- Sélectionner -</option>
							<?php foreach ( array( 'Urgence immédiate', 'Sous 24h', 'Cette semaine', 'Pas urgent' ) as $mld_opt ) : ?>
								<option<?php selected( $mld_post( 'urgency' ), $mld_opt ); ?>><?php echo esc_html( $mld_opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				<div class="field reveal" style="--i:8">
					<label for="f-message">Message *</label>
					<textarea id="f-message" name="message" rows="5" required><?php echo esc_textarea( sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ) ); ?></textarea>
				</div>

				<button type="submit" name="mld_contact_submit" class="btn btn--primary btn--lg">Envoyer <?php echo mld_icon( 'arrow' ); ?></button>
			</form>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer();
