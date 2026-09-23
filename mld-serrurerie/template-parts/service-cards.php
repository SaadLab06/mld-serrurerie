<?php
/**
 * "Mes prestations globales" cards (front page): flat bordered cards, dark icon + short copy.
 * ponytail: one data array → renders the reference card grid; reuses .card + .grid styling.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* 4e colonne : l'ancre du bloc detaille sur /services/ (1.9 du cahier client). Les id
   vivent dans service-details-principal.php et service-details.php : build-preview.php
   verifie que chaque ancre ici a bien son id la-bas. */
$cards = array(
	array( 'door',    'Ouverture de porte claquée',  "Porte claquée ou clé perdue ? J'ouvre votre porte rapidement et sans dommage pour vous restituer votre sérénité.", 'ouverture-de-porte' ),
	array( 'shield',  'Ouverture de porte blindée',  "Une intervention technique de haute précision pour débloquer vos portes blindées tout en préservant l'intégrité de votre système de sécurité.", 'ouverture-porte-blindee' ),
	array( 'lock',    'Ouverture de serrure blindée', "Déblocage minutieux de vos serrures haute sécurité et multipoints, avec des méthodes non destructives qui préservent votre mécanisme.", 'ouverture-serrure-blindee' ),
	array( 'badge',   'Blindage de porte',           "Renforcez efficacement la sécurité de votre domicile grâce à mes solutions de blindage robustes, durables et parfaitement adaptées.", 'blindage-de-porte' ),
	array( 'wrench',  'Dépannage serrurerie',        "Un problème de clé cassée ou de mécanisme défaillant ? Je résous efficacement toutes vos urgences du quotidien.", 'depannage-serrurerie' ),
	array( 'key',     'Changement de serrure',       "Remplacez vos anciennes serrures par des modèles modernes, certifiés et performants pour garantir une protection optimale de vos proches.", 'changement-de-serrure' ),
	array( 'mailbox', 'Ouverture de boîte aux lettres', "Boîte bloquée ou clé perdue ? Ouverture fine et non destructive de tous types de boîtes aux lettres, individuelles ou collectives.", 'ouverture-boite-aux-lettres' ),
	array( 'blinds',  'Volets roulants',             "Volet bloqué, moteur, sangle ou tablier en panne ? Diagnostic précis et réparation de vos volets manuels comme motorisés.", 'volets-roulants' ),
	array( 'window',  'Vitrage',                     "Bris de glace ou effraction ? Sécurisation d'urgence puis remplacement de vitrage simple, double, feuilleté ou anti-effraction.", 'vitrage' ),
	array( 'access',  "Contrôle d'accès",            "Digicode, interphone, badge Vigik ou gâche électrique : installation et paramétrage de vos accès sur-mesure.", 'controle-acces' ),
	array( 'closer',  'Entretien et pose de ferme-porte', "Ferme-porte déréglé, fuite d'huile ou porte qui ne se referme plus seule ? Remise à niveau conforme sur portes coupe-feu, portes d'immeuble et parties communes.", 'ferme-porte' ),
	// La prestation figurait sur la page Services mais pas ici : le client l'a signalé
	// le 09/09/2026. Elle ferme la grille, comme sur la page Services. Absente de la
	// liste d'ancres du client (ecrite pour 11 blocs) : ancre sur le meme modele.
	array( 'shutter', 'Dépannage et rideaux métalliques', "Rideau métallique bloqué, moteur en panne ou tablier déformé ? Dépannage, réparation et sécurisation de tous types de rideaux : boutiques, commerces et entrepôts.", 'rideaux-metalliques' ),
);
?>
<div class="grid services-grid">
	<?php foreach ( $cards as $n => $c ) : ?>
		<article class="card reveal" style="--i:<?php echo (int) ( $n % 3 ); ?>">
			<div class="card__icon"><?php echo mld_icon( $c[0] ); ?></div>
			<?php /* Lien sur le titre, etire sur toute la carte par .card__link::before :
			         toute la carte est cliquable, le nom du lien reste le titre. */ ?>
			<h3><a class="card__link" href="<?php echo esc_url( home_url( '/services/' ) . '#' . $c[3] ); ?>"><?php echo esc_html( $c[1] ); ?></a></h3>
			<p><?php echo esc_html( $c[2] ); ?></p>
		</article>
	<?php endforeach; ?>
</div>
