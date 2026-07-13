<?php
/**
 * Concise service grid, reused on Accueil + Services.
 * ponytail: one array drives the grid (label, description, icon). Edit here once.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$services = array(
	array( 'Ouverture de porte',           "Porte claquée, bloquée ou verrouillée : intervention rapide, sans dégât quand c'est possible.", 'key' ),
	array( 'Ouverture de porte blindée',   "Ouverture technique de porte blindée, dans le respect de votre installation.", 'door' ),
	array( 'Ouverture de serrure blindée', "Déblocage de serrure haute sécurité par un artisan certifié.", 'lock' ),
	array( 'Blindage de porte',            "Renforcez la sécurité de votre logement avec un blindage adapté.", 'shield' ),
	array( 'Dépannage serrurerie',         "Intervention d'urgence 7j/7, de jour comme de nuit.", 'wrench' ),
	array( 'Changement de serrure',        "Remplacement de serrure ou de cylindre avec du matériel certifié.", 'key' ),
);
?>
<div class="grid">
	<?php foreach ( $services as $n => $s ) : ?>
		<article class="card reveal" style="--i:<?php echo (int) ( $n % 3 ); ?>">
			<div class="card__icon"><?php echo mld_icon( $s[2] ); ?></div>
			<h3><?php echo esc_html( $s[0] ); ?></h3>
			<p><?php echo esc_html( $s[1] ); ?></p>
		</article>
	<?php endforeach; ?>
</div>
