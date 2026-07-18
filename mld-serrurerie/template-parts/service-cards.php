<?php
/**
 * "Mes prestations globales" cards (front page): flat bordered cards, dark icon + short copy.
 * ponytail: one data array → renders the reference card grid; reuses .card + .grid styling.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$cards = array(
	array( 'door',    'Ouverture de porte',          "Porte claquée ou clé perdue ? Nous ouvrons votre porte rapidement et sans dommage pour vous restituer votre sérénité." ),
	array( 'shield',  'Ouverture de porte blindée',  "Une intervention technique de haute précision pour débloquer vos portes blindées tout en préservant l'intégrité de votre système de sécurité." ),
	array( 'lock',    'Ouverture de serrure blindée', "Déblocage minutieux de vos serrures haute sécurité et multipoints, avec des méthodes non destructives qui préservent votre mécanisme." ),
	array( 'badge',   'Blindage de porte',           "Renforcez efficacement la sécurité de votre domicile grâce à nos solutions de blindage robustes, durables et parfaitement adaptées." ),
	array( 'wrench',  'Dépannage serrurerie',        "Un problème de clé cassée ou de mécanisme défaillant ? Notre équipe résout efficacement toutes vos urgences du quotidien." ),
	array( 'key',     'Changement de serrure',       "Remplacez vos anciennes serrures par des modèles modernes, certifiés et performants pour garantir une protection optimale de vos proches." ),
	array( 'mailbox', 'Ouverture de boîte aux lettres', "Boîte bloquée ou clé perdue ? Ouverture fine et non destructive de tous types de boîtes aux lettres, individuelles ou collectives." ),
	array( 'blinds',  'Volets roulants',             "Volet bloqué, moteur, sangle ou tablier en panne ? Diagnostic précis et réparation de vos volets manuels comme motorisés." ),
	array( 'window',  'Vitrage',                     "Bris de glace ou effraction ? Sécurisation d'urgence puis remplacement de vitrage simple, double, feuilleté ou anti-effraction." ),
	array( 'access',  "Contrôle d'accès",            "Digicode, interphone, badge Vigik ou gâche électrique : installation et paramétrage de vos accès sur-mesure." ),
);
?>
<div class="grid services-grid">
	<?php foreach ( $cards as $n => $c ) : ?>
		<article class="card reveal" style="--i:<?php echo (int) ( $n % 3 ); ?>">
			<div class="card__icon"><?php echo mld_icon( $c[0] ); ?></div>
			<h3><?php echo esc_html( $c[1] ); ?></h3>
			<p><?php echo esc_html( $c[2] ); ?></p>
		</article>
	<?php endforeach; ?>
</div>
