<?php
/**
 * The 6 principal services as detailed 4-bullet blocks — reproduces the reference
 * Services page (PRD.docx §6, captures d'écran), copy verbatim, "Juziers" → "Kremlin-Bicêtre".
 * ponytail: one data array, same .service-detail component as the four new blocks.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$blocks = array(
	array(
		'title' => 'Ouverture de porte',
		'icon'  => 'key',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention sur site en moins d'une heure au Kremlin-Bicêtre pour résoudre immédiatement votre situation de blocage." ),
			array( 'Techniques non destructives', "Ouverture fine de vos portes claquées ou verrouillées afin de préserver l'intégrité de votre matériel actuel." ),
			array( 'Équipements professionnels adaptés', "Utilisation d'outils spécifiques permettant de débloquer rapidement tous les types de cylindres, même les plus complexes." ),
			array( 'Transparence tarifaire totale', "Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention." ),
		),
	),
	array(
		'title' => 'Ouverture de porte blindée',
		'icon'  => 'door',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention sur site en moins d'une heure au Kremlin-Bicêtre pour débloquer votre accès de haute sécurité sans attente." ),
			array( 'Maîtrise technique avancée', "Application de méthodes d'ouverture fines (crochetage, décodage) pour contourner les systèmes de protection complexes." ),
			array( 'Préservation de la structure', "Préservation totale de votre bloc-porte et de votre blindage d'origine grâce à un savoir-faire hautement qualifié." ),
			array( 'Transparence tarifaire totale', "Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention." ),
		),
	),
	array(
		'title' => 'Ouverture de serrure blindée',
		'icon'  => 'lock',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention sur site en moins d'une heure au Kremlin-Bicêtre pour débloquer vos mécanismes de verrouillage les plus sécurisés." ),
			array( 'Expertise certifiée A2P', "Maîtrise parfaite des serrures de haute sécurité et certifiées pour déjouer les systèmes anti-effraction complexes." ),
			array( 'Techniques de précision', "Utilisation de méthodes d'ouverture fines et ciblées afin de limiter au maximum le remplacement des pièces internes." ),
			array( 'Transparence tarifaire totale', "Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention." ),
		),
	),
	array(
		'title' => 'Blindage de porte',
		'icon'  => 'shield',
		'items' => array(
			array( 'Réactivité maximale', "Une étude sur site et une intervention rapide au Kremlin-Bicêtre pour sécuriser immédiatement l'accès principal de votre logement." ),
			array( 'Sécurité renforcée sur mesure', "Installation d'une plaque d'acier et d'une serrure haute sécurité adaptées directement sur votre structure de porte existante." ),
			array( 'Solution économique et efficace', "Optimisation de votre sécurité sans obligation de remplacer l'intégralité de votre bloc-porte d'origine, limitant ainsi les frais." ),
			array( 'Transparence tarifaire totale', "Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention." ),
		),
	),
	array(
		'title' => 'Dépannage serrurerie',
		'icon'  => 'wrench',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention sur site en moins d'une heure au Kremlin-Bicêtre pour résoudre rapidement vos problèmes de clés cassées ou de mécanismes bloqués." ),
			array( 'Diagnostic technique précis', "Analyse immédiate du dysfonctionnement afin de proposer la solution de réparation la plus adaptée et la moins coûteuse." ),
			array( 'Matériel professionnel disponible', "Utilisation d'équipements de pointe permettant de réparer efficacement vos systèmes de fermeture dès notre premier passage." ),
			array( 'Transparence tarifaire totale', "Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention." ),
		),
	),
	array(
		'title' => 'Changement de serrure',
		'icon'  => 'key',
		'items' => array(
			array( 'Réactivité maximale', "Une intervention rapide au Kremlin-Bicêtre pour remplacer immédiatement votre serrure suite à une perte de clés ou un cylindre défectueux." ),
			array( 'Équipements haute sécurité', "Pose de cylindres et de serrures multipoints de qualité supérieure pour augmenter significativement le niveau de protection de votre entrée." ),
			array( 'Installation soignée et conforme', "Ajustement parfait du nouveau mécanisme sur vos huisseries existantes afin de garantir un verrouillage fluide et sans effort." ),
			array( 'Transparence tarifaire totale', "Établissement d'un devis clair et détaillé validé avec vous avant le début de notre intervention." ),
		),
	),
);
?>
<div class="details-grid">
	<?php foreach ( $blocks as $n => $b ) : ?>
		<article class="service-detail reveal" style="--i:<?php echo (int) ( $n % 2 ); ?>">
			<div class="service-detail__head">
				<span class="sd-icon"><?php echo mld_icon( $b['icon'], 56 ); ?></span>
				<h3><?php echo esc_html( $b['title'] ); ?></h3>
			</div>
			<div class="service-detail__body">
				<ul>
					<?php foreach ( $b['items'] as $it ) : ?>
						<li><strong><?php echo esc_html( $it[0] ); ?> :</strong> <?php echo esc_html( $it[1] ); ?></li>
					<?php endforeach; ?>
				</ul>
				<div class="service-detail__cta">
					<a class="btn btn--ghost btn--caps" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">En savoir plus <?php echo mld_icon( 'arrow' ); ?></a>
				</div>
			</div>
		</article>
	<?php endforeach; ?>
</div>
