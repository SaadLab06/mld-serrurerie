<?php
/**
 * The 4 new detailed service blocks (client-supplied copy), reused on Accueil + Services.
 * ponytail: one data array renders identical blocks in both places.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$blocks = array(
	array(
		'title' => 'Ouverture de boîte aux lettres',
		'id'    => 'ouverture-boite-aux-lettres',
		'icon'  => 'mailbox',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention sur site en moins de 20 minutes au Kremlin-Bicêtre et dans le Val-de-Marne pour récupérer l'accès à votre courrier." ),
			array( 'Techniques non destructives', "Ouverture fine de votre boîte aux lettres bloquée ou dont la clé est perdue, sans abîmer la serrure existante." ),
			array( 'Équipements professionnels adaptés', "Utilisation d'outils spécifiques permettant de débloquer rapidement tous les types de serrures de boîtes aux lettres, individuelles ou collectives." ),
		),
	),
	array(
		'title' => 'Dépannages et interventions sur volets roulants',
		'id'    => 'volets-roulants',
		'icon'  => 'blinds',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention sur site en moins de 20 minutes au Kremlin-Bicêtre et dans le Val-de-Marne pour résoudre immédiatement votre volet bloqué." ),
			array( 'Diagnostic précis et fiable', "Identification rapide de l'origine de la panne (moteur, sangle, cordon, tambour, coulisses) pour vous proposer la solution la plus adaptée." ),
			array( 'Interventions manuelles et électriques', "Prise en charge de tous types de volets roulants, qu'ils soient à manivelle, à sangle ou motorisés (filaire ou radio)." ),
		),
	),
	array(
		'title' => 'Dépannages et interventions sur du vitrage',
		'id'    => 'vitrage',
		'icon'  => 'window',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention sur site en moins de 20 minutes au Kremlin-Bicêtre et dans le Val-de-Marne pour sécuriser rapidement votre logement." ),
			// ponytail: copie vitrage verbatim depuis le cahier des charges (PRD.docx §8).
			array( 'Sécurisation d\'urgence', "Condamnation provisoire ou bâchage immédiat après une effraction ou un bris de vitre, avant remplacement définitif." ),
			array( 'Remplacement adapté à vos besoins', "Pose de vitrage simple, double, feuilleté ou anti-effraction selon la configuration de votre porte ou fenêtre." ),
		),
	),
	array(
		'title' => "Dépannages et interventions pour le contrôle d'accès",
		'id'    => 'controle-acces',
		'icon'  => 'access',
		'items' => array(
			array( 'Installation sur-mesure', "Digicode, interphone, badge Vigik ou lecteur de badge adapté à votre porte et votre bâti." ),
			array( 'Serrures connectées', "Pose et paramétrage de serrures à code ou à badge, avec gestion des accès simplifiée." ),
			array( 'Gâches électriques', "Remplacement ou installation en lien avec un interphone ou une centrale existante." ),
		),
	),
	array(
		'title' => 'Entretien et pose de ferme-porte',
		'id'    => 'ferme-porte',
		'icon'  => 'closer',
		// ponytail: copie client au mot près (seul « dérégler » → « déréglé » corrigé) → variante paragraphe.
		'text'  => "Ferme-porte déréglé, fuite d'huile, fermeture trop brusque ou porte qui ne se referme plus seule ? J'interviens sur portes coupe-feu, portes d'immeuble, parties communes et caves, pour une remise à niveau conforme et durable.",
	),
	array(
		'title' => 'Dépannage et rideaux métalliques',
		'id'    => 'rideaux-metalliques',
		'icon'  => 'shutter',
		// ponytail: copie client au mot près → variante paragraphe, comme le ferme-porte.
		'text'  => "Rideau métallique bloqué, moteur en panne, tablier déformé ou serrure défectueuse ? J'interviens en urgence pour le dépannage, la réparation et la sécurisation de tous types de rideaux métalliques (boutiques, commerces, entrepôts). Intervention rapide, pièces de qualité et travail soigné.",
	),
);
?>
<div class="details-grid">
	<?php foreach ( $blocks as $n => $b ) : ?>
		<article class="service-detail reveal" id="<?php echo esc_attr( $b['id'] ); ?>" style="--i:<?php echo (int) ( $n % 2 ); ?>">
			<div class="service-detail__head">
				<span class="sd-icon"><?php echo mld_icon( $b['icon'], 56 ); ?></span>
				<h3><?php echo esc_html( $b['title'] ); ?></h3>
			</div>
			<div class="service-detail__body">
				<?php if ( ! empty( $b['text'] ) ) : ?>
					<p class="service-detail__text"><?php echo esc_html( $b['text'] ); ?></p>
				<?php else : ?>
					<ul>
						<?php foreach ( $b['items'] as $it ) : ?>
							<li><strong><?php echo esc_html( $it[0] ); ?> :</strong> <?php echo esc_html( $it[1] ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="service-detail__cta">
					<a class="btn btn--ghost btn--caps" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">En savoir plus <?php echo mld_icon( 'arrow' ); ?></a>
				</div>
			</div>
		</article>
	<?php endforeach; ?>
</div>
