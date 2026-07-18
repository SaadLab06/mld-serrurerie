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

<div class="site-topbar">
	<div class="wrap">
		<a href="tel:<?php echo esc_attr( MLD_PHONE_TEL ); ?>"><?php echo mld_icon( 'phone' ); ?> <?php echo esc_html( MLD_PHONE_DISPLAY ); ?></a>
		<a href="mailto:<?php echo esc_attr( MLD_EMAIL ); ?>"><?php echo mld_icon( 'mail' ); ?> <?php echo esc_html( MLD_EMAIL ); ?></a>
	</div>
</div>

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
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Devis gratuit</a>
				</div>
			</div>
		</div>
	</div>
</header>

<main id="main">
