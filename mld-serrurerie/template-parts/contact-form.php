<?php
/**
 * Formulaire de demande, UN SEUL pour tout le site (9.4 du cahier client) : la page Contact
 * et la fenetre « Devis en ligne » du pied de page l'incluent toutes les deux. Avant, la
 * fenetre avait sa propre version a 4 champs ; les deux ne peuvent plus diverger.
 *
 * Le traitement vit en tete de page-contact.php : la fenetre poste vers /contact/.
 *
 * $args :
 *   prefix  prefixe des id de champs, unique par formulaire sur une meme page (f / dm)
 *   id      id du <form> (la page Contact expose « formulaire », cible d'ancre)
 *   action  URL de soumission ; vide = la page courante
 *   reveal  animation d'apparition des champs (pas dans la fenetre, masquee au chargement)
 *   error   message d'erreur serveur a afficher en tete
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$mld_f = wp_parse_args( $args ?? array(), array( 'prefix' => 'f', 'id' => '', 'action' => '', 'reveal' => true, 'error' => '' ) );
$mld_p = $mld_f['prefix'];

/* Apres une erreur serveur, les champs gardent ce que le visiteur a tape. */
$mld_val = function ( $k ) {
	return sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) );
};
/* Champ avec ou sans animation, et son rang dans la cascade. */
$mld_field = function ( $i ) use ( $mld_f ) {
	return $mld_f['reveal'] ? ' class="field reveal" style="--i:' . (int) $i . '"' : ' class="field"';
};
?>
<form<?php if ( $mld_f['id'] ) : ?> id="<?php echo esc_attr( $mld_f['id'] ); ?>"<?php endif; ?> class="contact-form<?php echo $mld_f['reveal'] ? ' reveal' : ''; ?>" method="post"<?php if ( $mld_f['action'] ) : ?> action="<?php echo esc_url( $mld_f['action'] ); ?>"<?php endif; ?>>
	<?php /* Nonce ecrit a la main : wp_nonce_field() lui donne id="mld_contact_nonce", en double sur
	         /contact/ ou la page et la fenetre coexistent. Le traitement le lit par son name. */ ?>
	<input type="hidden" name="mld_contact_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mld_contact' ) ); ?>">
	<input type="text" name="mld_hp" value="" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

	<?php if ( $mld_f['error'] ) : ?><p class="form-notice form-notice--error"><?php echo esc_html( $mld_f['error'] ); ?></p><?php endif; ?>

	<div class="form-row">
		<div<?php echo $mld_field( 0 ); ?>>
			<label for="<?php echo esc_attr( $mld_p ); ?>-name">Nom et prénom *</label>
			<input id="<?php echo esc_attr( $mld_p ); ?>-name" type="text" name="mld_name" value="<?php echo esc_attr( $mld_val( 'mld_name' ) ); ?>" autocomplete="name" required>
		</div>
		<div<?php echo $mld_field( 1 ); ?>>
			<label for="<?php echo esc_attr( $mld_p ); ?>-zip">Code postal *</label>
			<input id="<?php echo esc_attr( $mld_p ); ?>-zip" type="text" name="zip" inputmode="numeric" value="<?php echo esc_attr( $mld_val( 'zip' ) ); ?>" autocomplete="postal-code" required>
		</div>
	</div>
	<div class="form-row">
		<div<?php echo $mld_field( 2 ); ?>>
			<label for="<?php echo esc_attr( $mld_p ); ?>-phone">Téléphone *</label>
			<input id="<?php echo esc_attr( $mld_p ); ?>-phone" type="tel" name="phone" value="<?php echo esc_attr( $mld_val( 'phone' ) ); ?>" autocomplete="tel" required>
		</div>
		<div<?php echo $mld_field( 3 ); ?>>
			<label for="<?php echo esc_attr( $mld_p ); ?>-email">Email *</label>
			<input id="<?php echo esc_attr( $mld_p ); ?>-email" type="email" name="email" value="<?php echo esc_attr( $mld_val( 'email' ) ); ?>" autocomplete="email" required>
		</div>
	</div>
	<div<?php echo $mld_field( 4 ); ?>>
		<label for="<?php echo esc_attr( $mld_p ); ?>-address">Adresse</label>
		<input id="<?php echo esc_attr( $mld_p ); ?>-address" type="text" name="address" value="<?php echo esc_attr( $mld_val( 'address' ) ); ?>" autocomplete="street-address">
	</div>
	<div<?php echo $mld_field( 5 ); ?>>
		<label for="<?php echo esc_attr( $mld_p ); ?>-claim">Numéro de sinistre (assurance)</label>
		<input id="<?php echo esc_attr( $mld_p ); ?>-claim" type="text" name="claim" value="<?php echo esc_attr( $mld_val( 'claim' ) ); ?>">
	</div>
	<div class="form-row">
		<div<?php echo $mld_field( 6 ); ?>>
			<label for="<?php echo esc_attr( $mld_p ); ?>-service">Type de prestation *</label>
			<select id="<?php echo esc_attr( $mld_p ); ?>-service" name="service" required>
				<option value="">- Sélectionner -</option>
				<?php foreach ( array( 'Ouverture de porte', 'Changement de serrure', 'Blindage de porte', 'Volets roulants', 'Vitrage', "Contrôle d'accès", 'Ferme-porte', 'Autre' ) as $mld_opt ) : ?>
					<option<?php selected( $mld_val( 'service' ), $mld_opt ); ?>><?php echo esc_html( $mld_opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div<?php echo $mld_field( 7 ); ?>>
			<label for="<?php echo esc_attr( $mld_p ); ?>-urgency">Degré d'urgence *</label>
			<select id="<?php echo esc_attr( $mld_p ); ?>-urgency" name="urgency" required>
				<option value="">- Sélectionner -</option>
				<?php foreach ( array( 'Urgence immédiate', 'Sous 24h', 'Cette semaine', 'Pas urgent' ) as $mld_opt ) : ?>
					<option<?php selected( $mld_val( 'urgency' ), $mld_opt ); ?>><?php echo esc_html( $mld_opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
	<div<?php echo $mld_field( 8 ); ?>>
		<label for="<?php echo esc_attr( $mld_p ); ?>-message">Message *</label>
		<textarea id="<?php echo esc_attr( $mld_p ); ?>-message" name="message" rows="5" required><?php echo esc_textarea( sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ) ); ?></textarea>
	</div>

	<?php
	/* Consentement RGPD (9.3) : case NON pre-cochee, obligatoire, et mention qui renvoie a
	   la politique de confidentialite. Le serveur la reverifie (page-contact.php) : l'attribut
	   `required` seul se contourne. Elle ne reste cochee qu'apres une erreur, si le visiteur
	   l'avait cochee lui-meme. */
	?>
	<div<?php echo $mld_field( 9 ); ?>>
		<label class="consent" for="<?php echo esc_attr( $mld_p ); ?>-consent">
			<input id="<?php echo esc_attr( $mld_p ); ?>-consent" type="checkbox" name="consent" value="1"<?php checked( ! empty( $_POST['consent'] ) ); ?> required>
			<span>J'accepte que les informations saisies soient utilisées pour traiter ma demande et me recontacter. *<br>
			Pour en savoir plus sur la gestion de vos données et vos droits&nbsp;: <a href="<?php echo esc_url( home_url( '/politique-confidentialite/' ) ); ?>" target="_blank" rel="noopener">politique de confidentialité</a>.</span>
		</label>
	</div>

	<button type="submit" name="mld_contact_submit" class="btn btn--primary btn--lg">Envoyer <?php echo mld_icon( 'arrow' ); ?></button>
</form>
