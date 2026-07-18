<?php
/**
 * MLD Serrurerie, theme functions.
 * ponytail: one file. Constants for contact info (reused everywhere → one place to change).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MLD_PHONE_DISPLAY', '06 67 88 06 36' );
define( 'MLD_PHONE_TEL', '+33667880636' );
define( 'MLD_EMAIL', 'contact@mld-serrurerie.fr' );
define( 'MLD_WHATSAPP', 'https://wa.me/33667880636' );

/** Theme setup */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'navigation-widgets' ) );
	register_nav_menus( array( 'primary' => 'Navigation principale' ) );
} );

/** Assets */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mld-style', get_stylesheet_uri(), array(), '1.24.0' );
	// Tiny vanilla JS: scroll-reveal + image fade-in + stat count-up + header/progress/parallax + mobile menu. Loads in footer (deferred).
	wp_enqueue_script( 'mld-js', get_template_directory_uri() . '/assets/mld.js', array(), '1.24.0', true );
} );

/**
 * jQuery is enqueued by core/plugins but nothing in the theme uses it (mld.js is vanilla).
 * Dropping it for visitors removes ~36 KiB of render-blocking JS (~2.1 s on slow 4G).
 * Kept for logged-in users so wp-admin bar and plugin screens stay safe.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_user_logged_in() ) return;
	wp_dequeue_script( 'jquery' );
	wp_deregister_script( 'jquery' );
}, 100 );

/** Self-hosted fonts: kills the Fontshare/Google CDN dependency chain (was 2.1 s critical path). */
add_action( 'wp_head', function () {
	$f = get_template_directory_uri() . '/assets/fonts';
	// Preload the two fonts the first paint needs (hero h1 = Switzer 700, body/LCP = Open Sans).
	// Fonts always fetch in anonymous CORS mode, so crossorigin is required even same-origin.
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $f . '/switzer-700.woff2' ) . '" crossorigin>' . "\n";
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $f . '/opensans-variable.woff2' ) . '" crossorigin>' . "\n";
	// Inline @font-face with absolute URLs so LWS Optimize's CSS combining can't break the paths.
	$faces = '';
	foreach ( array( 500, 600, 700, 800 ) as $w ) {
		$faces .= "@font-face{font-family:'Switzer';src:url({$f}/switzer-{$w}.woff2) format('woff2');font-weight:{$w};font-style:normal;font-display:swap}";
	}
	$faces .= "@font-face{font-family:'Open Sans';src:url({$f}/opensans-variable.woff2) format('woff2');font-weight:300 800;font-style:normal;font-display:swap}";
	echo '<style>' . $faces . '</style>' . "\n";
	echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.png' ) . '" sizes="180x180" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.png' ) . '">' . "\n";
	// LCP: the hero is a CSS background on Accueil/Tarifs/Contact — preload it so it doesn't wait for the stylesheet.
	if ( is_front_page() || is_page( array( 'tarifs', 'contact' ) ) ) {
		echo '<link rel="preload" as="image" href="' . esc_url( get_template_directory_uri() . '/assets/img/hero.jpg' ) . '" fetchpriority="high">' . "\n";
	}
}, 1 );

/**
 * Inline SVG icons (Lucide-style, 24x24, currentColor). One family, stroke 2.
 * ponytail: inlined glyphs, no icon-font/webfont request, colorable via CSS.
 */
function mld_icon( $name, $size = 24 ) {
	$p = array(
		'key'        => '<path d="M2.6 17.4A2 2 0 0 0 2 18.8V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.2a2 2 0 0 0 1.4-.6l.8-.8a6.5 6.5 0 1 0-4-4z"/><circle cx="16.5" cy="7.5" r=".5" fill="currentColor"/>',
		'lock'       => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'shield'     => '<path d="M20 13c0 5-3.5 7.5-7.7 9a1 1 0 0 1-.7 0C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.2-2.7a1.2 1.2 0 0 1 1.5 0C14.5 3.8 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'clock'      => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'door'       => '<path d="M18 20V6a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v14"/><path d="M2 20h20"/><path d="M14 12v.01"/>',
		'mailbox'    => '<path d="M22 17a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9.5C2 7 4 5 6.5 5H18c2.2 0 4 1.8 4 4z"/><polyline points="15 9 18 9 18 11"/><path d="M6.5 5C9 5 11 7 11 9.5V17a2 2 0 0 1-2 2"/><line x1="6" x2="7" y1="10" y2="10"/>',
		'blinds'     => '<path d="M3 3h18"/><path d="M20 7H8"/><path d="M20 11H8"/><path d="M10 19h10"/><path d="M8 15h12"/><path d="M4 3v14"/><circle cx="4" cy="19" r="2"/>',
		'window'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M10 4v16"/><path d="M2 12h20"/>',
		'access'     => '<path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10"/>',
		'wrench'     => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9l-3.8 3.8z"/>',
		'receipt'    => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/>',
		'badge'      => '<path d="M3.9 8.6a4 4 0 0 1 4.7-4.8 4 4 0 0 1 6.8 0 4 4 0 0 1 4.7 4.8 4 4 0 0 1 0 6.7 4 4 0 0 1-4.7 4.8 4 4 0 0 1-6.8 0 4 4 0 0 1-4.7-4.8 4 4 0 0 1 0-6.7Z"/><path d="m9 12 2 2 4-4"/>',
		'file'       => '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/>',
		'phone'      => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7 12.8 12.8 0 0 0 .7 2.8 2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4 12.8 12.8 0 0 0 2.8.7 2 2 0 0 1 1.7 2z"/>',
		'mail'       => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'chat'       => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
		'arrow'      => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'check'      => '<path d="M20 6 9 17l-5-5"/>',
	);
	if ( empty( $p[ $name ] ) ) return '';
	return sprintf(
		'<svg class="ic" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		(int) $size, $p[ $name ]
	);
}

/**
 * Brand logo: the client's real MLD Serrurerie logo (from mld-serrurerie.fr).
 */
function mld_logo() {
	// ponytail: 342px WebP (5 KiB) instead of the 632px source PNG (106 KiB); displayed at ≤54px tall.
	$src = get_template_directory_uri() . '/assets/img/logo.webp';
	return '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '" aria-label="MLD Serrurerie, accueil">'
		. '<img class="logo-img" src="' . esc_url( $src ) . '" alt="MLD Serrurerie" width="342" height="140" decoding="async"></a>';
}

/** Helper: primary nav, with a hard-coded fallback so the site is never blank. */
function mld_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => '', 'fallback_cb' => 'mld_nav_fallback' ) );
	} else {
		mld_nav_fallback();
	}
}
function mld_nav_fallback() {
	$items = array(
		''          => 'Accueil',
		'services'  => 'Services',
		'tarifs'    => 'Tarifs',
		'contact'   => 'Contact',
	);
	echo '<ul>';
	foreach ( $items as $slug => $label ) {
		echo '<li><a href="' . esc_url( home_url( '/' . $slug ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Zip-and-go provisioning: on activation, create the 4 pages + legal stubs,
 * set Accueil as the static front page, and build the primary menu.
 * ponytail: page content lives in the templates (front-page.php / page-{slug}.php);
 * these WP pages are just routing anchors so the menu + permalinks resolve.
 */
add_action( 'after_switch_theme', function () {

	$pages = array(
		'accueil'                     => 'Accueil',
		'services'                    => 'Services',
		'tarifs'                      => 'Tarifs',
		'contact'                     => 'Contact',
		'mentions-legales'            => 'Mentions légales',
		'politique-confidentialite'   => 'Politique de confidentialité',
	);
	$ids = array();
	foreach ( $pages as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) { $ids[ $slug ] = $existing->ID; continue; }
		$ids[ $slug ] = wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		) );
	}

	// Static front page = Accueil.
	if ( ! empty( $ids['accueil'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['accueil'] );
	}

	// Primary menu with the 4 nav pages, in order.
	$menu_name = 'Menu principal';
	$menu = wp_get_nav_menu_object( $menu_name );
	$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
	if ( ! is_wp_error( $menu_id ) ) {
		// Only populate once (avoid duplicate items on re-activation).
		// ponytail: wp_get_nav_menu_items() returns false when empty, count(false) is fatal in PHP 8.
		$existing_items = wp_get_nav_menu_items( $menu_id );
		if ( empty( $existing_items ) ) {
			foreach ( array( 'accueil', 'services', 'tarifs', 'contact' ) as $slug ) {
				if ( empty( $ids[ $slug ] ) ) continue;
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
		}
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	// Pretty permalinks so /services, /tarifs resolve.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules();
	}
} );

/* ═══════════════ SEO & performance (audit 2026-07) ═══════════════ */

/**
 * Force the French locale on the front end. The WP install is set to en_US,
 * which leaked lang="en-US" + og:locale=en_US on native WP pages.
 * ponytail: also switch Réglages > Général > Langue to Français for translated core strings.
 */
add_filter( 'locale', function ( $locale ) {
	return is_admin() ? $locale : 'fr_FR';
} );

/** Default SEO titles for the 4 commercial pages. A manual Yoast title set in wp-admin wins. */
add_filter( 'wpseo_title', function ( $title ) {
	$map = array(
		'accueil'  => 'Serrurier Le Kremlin-Bicêtre (94) – Urgence 24h/24 | MLD',
		'services' => 'Services de serrurerie au Kremlin-Bicêtre | MLD Serrurerie',
		'tarifs'   => 'Tarifs serrurier : ouverture de porte dès 90 € | MLD',
		'contact'  => 'Contacter un serrurier au Kremlin-Bicêtre – 06 67 88 06 36',
	);
	if ( is_front_page() && ! is_home() ) {
		$slug = 'accueil';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
	} else {
		return $title;
	}
	if ( empty( $map[ $slug ] ) ) return $title;
	if ( get_post_meta( get_queried_object_id(), '_yoast_wpseo_title', true ) ) return $title;
	return $map[ $slug ];
} );

/** Default meta descriptions (only when Yoast has none — a manual value always wins). */
add_filter( 'wpseo_metadesc', function ( $desc ) {
	if ( $desc ) return $desc;
	$map = array(
		'accueil'  => "Serrurier diplômé RNCP au Kremlin-Bicêtre : ouverture de porte, changement de serrure, blindage. Sur place en moins d'1 h, devis gratuit signé avant travaux.",
		'services' => "Ouverture de porte, serrure blindée, blindage, volets roulants, vitrage et contrôle d'accès. Interventions 7j/7 au Kremlin-Bicêtre et dans un rayon de 20 km.",
		'tarifs'   => "Prix transparents : ouverture de porte claquée dès 90 €, serrure blindée dès 190 €, changement de serrure dès 95 €. Devis gratuit signé avant toute intervention.",
		'contact'  => "Besoin d'un serrurier en urgence au Kremlin-Bicêtre ? Appelez le 06 67 88 06 36 (24h/24, 7j/7) ou envoyez votre demande de devis gratuit via notre formulaire.",
	);
	if ( is_front_page() && ! is_home() ) {
		$slug = 'accueil';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
	} else {
		return $desc;
	}
	return isset( $map[ $slug ] ) ? $map[ $slug ] : $desc;
} );

/** Noindex the WP sample content and thin archives (Yoast drops noindexed URLs from the sitemap too). */
add_filter( 'wpseo_robots', function ( $robots ) {
	$junk_slugs = array( 'bonjour-tout-le-monde', 'page-d-exemple' );
	if (
		is_author() || is_date() || is_category( 'non-classe' )
		|| ( is_singular() && in_array( get_post_field( 'post_name', get_queried_object_id() ), $junk_slugs, true ) )
	) {
		return 'noindex, follow';
	}
	return $robots;
} );

/** Drop the author + category sitemaps (single-author brochure site, no real blog yet). */
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );
add_filter( 'wpseo_sitemap_exclude_taxonomy', function ( $excluded, $tax ) {
	return 'category' === $tax ? true : $excluded;
}, 10, 2 );

/** Breadcrumb schema says "Home" — rename to Accueil. */
add_filter( 'wpseo_breadcrumb_links', function ( $links ) {
	if ( ! empty( $links[0]['text'] ) && 'Home' === $links[0]['text'] ) {
		$links[0]['text'] = 'Accueil';
	}
	return $links;
} );

/** Default Open Graph image (no page had any og:image). */
add_filter( 'wpseo_add_opengraph_images', function ( $images ) {
	$images->add_image_by_url( get_template_directory_uri() . '/assets/img/hero.jpg' );
	return $images;
} );

/** LocalBusiness (Locksmith) + FAQPage structured data on the front page. */
add_action( 'wp_head', function () {
	if ( ! is_front_page() ) return;

	$biz = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'Locksmith',
		'@id'       => home_url( '/#business' ),
		'name'      => 'MLD Serrurerie',
		'url'       => home_url( '/' ),
		'image'     => get_template_directory_uri() . '/assets/img/hero.jpg',
		'logo'      => get_template_directory_uri() . '/assets/img/logo.png',
		'telephone' => MLD_PHONE_TEL,
		'email'     => MLD_EMAIL,
		'priceRange' => '€€',
		'address'   => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Le Kremlin-Bicêtre',
			'postalCode'      => '94270',
			'addressRegion'   => 'Val-de-Marne',
			'addressCountry'  => 'FR',
		),
		'geo'       => array( '@type' => 'GeoCoordinates', 'latitude' => 48.8100, 'longitude' => 2.3628 ),
		'areaServed' => array( 'Le Kremlin-Bicêtre', 'Val-de-Marne (94)', 'Hauts-de-Seine (92)', 'Seine-Saint-Denis (93)', 'Paris (75)', 'Essonne (91)', "Val-d'Oise (95)" ),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => '00:00',
				'closes'    => '23:59',
			),
		),
		'sameAs'    => array( MLD_WHATSAPP ),
	);

	// Mirrors the visible FAQ accordion on the front page — keep both in sync.
	$faq = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(
			array( '@type' => 'Question', 'name' => "Quel est le délai d'intervention pour un dépannage en urgence ?", 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Grâce à notre intervention en moto, nous garantissons une arrivée en moins de 20 minutes sur le Kremlin-Bicêtre et ses alentours. L'agilité des deux-roues nous permet d'éviter les bouchons et d'intervenir plus rapidement qu'une camionnette classique." ) ),
			array( '@type' => 'Question', 'name' => 'Combien coûte une ouverture de porte claquée ?', 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Chez MLD Serrurerie, la transparence est totale. Nos forfaits d'ouverture de porte claquée commencent à 90 € et incluent systématiquement le déplacement et la première heure de main-d'œuvre. Un devis gratuit est annoncé avant chaque intervention et signé obligatoirement par le client avant commencement des travaux." ) ),
			array( '@type' => 'Question', 'name' => "Est-il possible d'ouvrir une porte sans casser la serrure ?", 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Oui, nous privilégions toujours les méthodes non-destructives comme la technique de la radio ou le crochetage de précision. Notre objectif est de préserver votre serrure existante pour limiter vos frais." ) ),
			array( '@type' => 'Question', 'name' => 'Proposez-vous le remplacement de serrure après un vol de clés ?', 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Absolument. Nous disposons d'un stock de cylindres haute sécurité certifiés A2P pour sécuriser immédiatement votre domicile après une perte ou un vol de clés." ) ),
			array( '@type' => 'Question', 'name' => "Quels sont vos horaires d'intervention ?", 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Nous sommes disponibles 24h/24 et 7j/7, y compris les jours fériés et les week-ends, pour toute urgence en serrurerie sur le secteur du 94, 92, 93, 75, 91, 95." ) ),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $biz, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );

/** Security headers (none were sent). */
add_action( 'send_headers', function () {
	header( 'Strict-Transport-Security: max-age=15552000' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

/** Hide the WordPress version (meta generator leaked "WordPress 7.0.1"). */
remove_action( 'wp_head', 'wp_generator' );
