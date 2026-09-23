<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<script>document.documentElement.className += ' js';</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Aller au contenu</a>
<div class="scroll-progress" aria-hidden="true"></div>

<?php
/**
 * Chrome collant : la navigation ET l'etagere de preuve sociale restent en haut
 * au defilement. C'est l'englobant qui porte le position:sticky, pas chacun des
 * deux : sinon il faudrait caler un `top` sur la hauteur de l'en-tete, qui change
 * entre mobile et desktop et se retracte encore une fois defile.
 */
?>
<div class="site-chrome">
<header class="site-header">
	<div class="wrap">
		<?php echo mld_logo(); ?>

		<a class="btn btn--call header-call" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?><span class="header-call__label"><?php echo esc_html( MLD_PHONE_DISPLAY ); ?></span></a>

		<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="header-panel" aria-label="Menu">
			<span class="nav-toggle__bar"></span>
			<span class="nav-toggle__bar"></span>
			<span class="nav-toggle__bar"></span>
		</button>

		<div class="header-panel" id="header-panel">
			<div class="header-panel__inner">
				<nav class="main-nav" aria-label="Navigation principale">
					<?php mld_nav(); ?>
				</nav>
				<div class="header-cta">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-devis-open>Devis gratuit</a>
				</div>
			</div>
		</div>
	</div>
</header>

<?php
/**
 * Etagere de preuve sociale, juste sous la navigation : le badge Avis Google.
 *
 * Absente des pages dont le hero porte deja son propre badge : l'accueil (demande
 * client), puis Services, Tarifs et Contact depuis que leurs heros ont ete refaits avec
 * la note (cahier client 2.2 / 3.1 / 4.1). La note n'a pas besoin d'etre affichee deux
 * fois de suite. Presente sur les autres pages (mentions legales, confidentialite).
 *
 * Elle fait partie du chrome collant : la note reste donc visible pendant tout le
 * defilement de ces pages. Les reseaux sociaux, eux, vivent maintenant dans le
 * pied de page.
 *
 * ponytail: pas de balisage AggregateRating ici non plus, meme raison que dans
 * template-parts/google-reviews.php : Google ignore les avis auto-publies et
 * sanctionne leur balisage.
 */
if ( ! is_front_page() && ! is_page( array( 'services', 'tarifs', 'contact' ) ) && mld_google_url() ) : ?>
<div class="rating-bar">
	<div class="wrap">
		<?php echo mld_rating_badge(); ?>
	</div>
</div>
<?php endif; ?>
</div><!-- /.site-chrome -->

<main id="main">
