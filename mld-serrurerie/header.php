<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.className += ' js';</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Aller au contenu</a>

<div class="site-topbar">
	<div class="wrap">
		<a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
		<a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo mld_icon( 'mail' ); ?> <?php echo esc_html( MLD_EMAIL ); ?></a>
	</div>
</div>

<header class="site-header">
	<div class="wrap">
		<?php echo mld_logo(); ?>
		<!-- ponytail: inline SVG logo (mld_logo()). Replace with the client's real logo <img> when supplied. -->

		<nav class="main-nav" aria-label="Navigation principale">
			<?php mld_nav(); ?>
		</nav>

		<div class="header-cta">
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Demande rapide</a>
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit</a>
			<a class="btn btn--call" href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
		</div>
	</div>
</header>

<main id="main">
