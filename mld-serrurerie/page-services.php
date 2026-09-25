<?php
/** Services. Reproduces the reference Services page (PRD.docx §6): the 6 principal
 *  services as detailed blocks, then the 4 new services appended. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<?php /* Hero refait (4.1 du cahier client), meme gabarit que Tarifs et Contact : la photo
         cta, qui etait a cote du texte, passe en fond. En WebP directement (8.1) : un fond CSS
         n'a pas de <picture>, et tous les navigateurs actuels lisent le WebP (Safari 14+). */ ?>
<section class="hero reveal" style="--img: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/cta.webp' ); ?>'); background-position: left center">
	<div class="wrap">
		<div class="hero__inner">
			<p class="eyebrow"><span class="hero__dot"></span> Mes services</p>
			<h1>Mes services de serrurerie au Kremlin-Bicêtre</h1>
			<p class="hero__sub">Du dépannage en urgence à l'installation&nbsp;: ouverture de porte, serrure, blindage, volets roulants.</p>
			<div class="hero-cta">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/tarifs/' ) ); ?>">Voir mes tarifs <?php echo mld_icon( 'arrow' ); ?></a>
			</div>
			<?php echo mld_rating_badge(); ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head center reveal"><h2>Mes prestations de serrurerie principales</h2></div>
		<?php get_template_part( 'template-parts/service-details-principal' ); ?>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap">
		<div class="section-head center reveal">
			<h2>Et aussi : courrier, volets, vitrage, contrôle d'accès et ferme-porte</h2>
		</div>
		<?php get_template_part( 'template-parts/service-details' ); ?>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<?php
		/* Bloc de reassurance (4.3 du cahier client). Il remplace la ligne « Transparence
		   tarifaire totale » que chaque bloc de service repetait (4.2). Place apres toutes
		   les prestations, juste avant l'appel a l'action : on liste les services, puis on
		   dit pourquoi me les confier, puis on propose d'appeler. */
		$mld_rassurance = array(
			array( 'receipt', 'Transparence tarifaire totale', "Devis clair et détaillé, validé avec vous avant le début de mes interventions." ),
			array( 'lock',    'Votre serrure préservée', "J'ouvre et je débloque en préservant votre serrure et votre bloc-porte existants." ),
			array( 'timer',   'Intervention en moins de 20 minutes', "Sur le Kremlin-Bicêtre et le Val-de-Marne, de jour comme de nuit, jours fériés inclus." ),
			array( 'diploma', 'Artisan diplômé RNCP', "Un professionnel déclaré et assuré, avec des équipements certifiés A2P." ),
		);
		?>
		<div class="reassurance">
			<?php foreach ( $mld_rassurance as $n => $r ) : ?>
				<div class="reassurance__item reveal" style="--i:<?php echo (int) $n; ?>">
					<span class="reassurance__ic"><?php echo mld_icon( $r[0], 28 ); ?></span>
					<div>
						<h3><?php echo esc_html( $r[1] ); ?></h3>
						<p><?php echo esc_html( $r[2] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="cta-band reveal">
			<h2>Une urgence&nbsp;? Un projet&nbsp;?</h2>
			<p>Appelez-moi ou demandez un devis gratuit : réponse rapide, devis clair avant toute intervention.</p>
			<div class="cta-row">
				<a class="btn btn--primary btn--lg" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
				<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-devis-open>Devis gratuit</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer();
