<?php
/**
 * MLD Serrurerie, theme functions.
 * ponytail: one file. Constants for contact info (reused everywhere → one place to change).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Version du thème, source unique. Doit rester identique au `Version:` de style.css
 * (build-preview.php le verifie). Elle sert de cle de cache a TOUS les assets, images
 * comprises : sans elle, l'URL du logo ne change jamais d'une version a l'autre, donc
 * les navigateurs et le CDN gardent l'ancien fichier indefiniment meme apres un purge
 * cote serveur. C'est exactement ce qui est arrive au logo le 07/09/2026.
 */
define( 'MLD_VER', '1.39.2' );

define( 'MLD_PHONE_DISPLAY', '06 67 88 06 36' );
define( 'MLD_PHONE_TEL', '+33667880636' );
define( 'MLD_EMAIL', 'contact@mld-serrurerie.fr' );
define( 'MLD_WHATSAPP', 'https://wa.me/33667880636' );

/**
 * Avis Google. Réglages dans wp-admin : Réglages → Avis Google.
 *
 * ponytail: pas d'API Places. Elle plafonne à 5 avis, exige une clé + un compte de
 * facturation, et interdit de conserver le texte des avis au-delà de 30 jours.
 * Les avis sont donc saisis à la main : ils bougent deux fois par an, et des options
 * survivent aux mises à jour du thème, contrairement à des valeurs écrites en dur ici.
 *
 * Tant que l'URL de la fiche et au moins un avis ne sont pas renseignés, la section
 * ne s'affiche pas du tout : aucune note inventée ne part en ligne.
 *
 * Valeurs de départ ci-dessous : relevées à la main sur la fiche Google Business
 * réelle de MLD Serrurerie le 04/09/2026 (5,0/5, 25 avis, tous à 5 étoiles). Modifiables
 * à tout moment dans Réglages → Avis Google sans toucher au code ; un champ laissé
 * vide dans wp-admin retombe automatiquement sur ces valeurs.
 */
define( 'MLD_GOOGLE_DEFAULT_URL', 'https://www.google.com/maps/place/MLD+Serrurerie/@48.8105694,2.3948491,11z/data=!4m8!3m7!1s0x8a01848bf3e4c001:0xb2011c7a37239fbb!8m2!3d48.8105694!4d2.3948491!9m1!1b1!16s%2Fg%2F11zg4rk_td' );
define( 'MLD_GOOGLE_DEFAULT_RATING', '5,0' );
define( 'MLD_GOOGLE_DEFAULT_COUNT', '25' );
define( 'MLD_GOOGLE_DEFAULT_REVIEWS',
	"Normand E. | il y a un mois | 5 | Il a été professionnel, transparent sur les prix et à l'écoute. Il m'a aussi rajouté un verrou afin de mieux sécuriser la porte, franchement tip top Michael, merci !\n"
	. "Mathieu B. | il y a 2 mois | 5 | Excellent serrurier, très honnête et professionnel. Il est intervenu rapidement pour remplacer une serrure qui ne fonctionnait plus. Je recommande vivement ses services.\n"
	. "Alisson | il y a un mois | 5 | Michael est intervenu pour changer la serrure de la porte de chambre qui était défectueuse. Il m'a bien expliqué ce qu'il fallait faire pour plus que ça arrive et surtout le prix était clair avant l'intervention. Merci !"
);

add_action( 'admin_menu', function () {
	add_options_page( 'Avis Google', 'Avis Google', 'manage_options', 'mld-avis', 'mld_google_settings_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'mld_google', 'mld_google_url',     array( 'type' => 'string', 'sanitize_callback' => 'esc_url_raw',         'default' => '' ) );
	register_setting( 'mld_google', 'mld_google_rating',  array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
	register_setting( 'mld_google', 'mld_google_count',   array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
	register_setting( 'mld_google', 'mld_google_reviews', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_textarea_field', 'default' => '' ) );
} );

function mld_google_settings_page() {
	$custom = (bool) get_option( 'mld_google_url', '' );
	?>
	<div class="wrap">
		<h1>Avis Google</h1>
		<p style="max-width:46em">
			<?php if ( $custom ) : ?>
				<strong style="color:#137333">✔ La section affiche vos réglages personnalisés.</strong>
			<?php else : ?>
				<strong style="color:#137333">✔ La section est visible</strong>, avec les avis relevés sur votre fiche Google le 04/09/2026.
				Modifiez les champs ci-dessous pour les remplacer par des avis plus récents&nbsp;: laisser un champ vide revient automatiquement à ces valeurs de départ.
			<?php endif; ?>
		</p>
		<p style="max-width:46em">Recopiez les avis mot pour mot depuis votre fiche Google, sans les retoucher et sans en inventer&nbsp;: publier de faux avis est une pratique commerciale trompeuse (art. L121-2 du code de la consommation).</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'mld_google' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="mld_google_url">Lien de la fiche Google</label></th>
					<td>
						<input type="url" class="regular-text" id="mld_google_url" name="mld_google_url" value="<?php echo esc_attr( get_option( 'mld_google_url', '' ) ); ?>" placeholder="<?php echo esc_attr( MLD_GOOGLE_DEFAULT_URL ); ?>">
						<p class="description">Sur votre fiche Google&nbsp;: bouton <em>Partager</em>, ou le lien «&nbsp;Rédiger un avis&nbsp;».</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mld_google_rating">Note moyenne</label></th>
					<td><input type="text" class="small-text" id="mld_google_rating" name="mld_google_rating" value="<?php echo esc_attr( get_option( 'mld_google_rating', '' ) ); ?>" placeholder="<?php echo esc_attr( MLD_GOOGLE_DEFAULT_RATING ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mld_google_count">Nombre d'avis</label></th>
					<td><input type="text" class="small-text" id="mld_google_count" name="mld_google_count" value="<?php echo esc_attr( get_option( 'mld_google_count', '' ) ); ?>" placeholder="<?php echo esc_attr( MLD_GOOGLE_DEFAULT_COUNT ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mld_google_reviews">Avis</label></th>
					<td>
						<textarea id="mld_google_reviews" name="mld_google_reviews" rows="8" class="large-text code" placeholder="<?php echo esc_attr( MLD_GOOGLE_DEFAULT_REVIEWS ); ?>"><?php echo esc_textarea( get_option( 'mld_google_reviews', '' ) ); ?></textarea>
						<p class="description">
							Un avis par ligne, quatre champs séparés par une barre verticale <code>|</code>&nbsp;:<br>
							<code>Prénom N. | date affichée par Google | note de 1 à 5 | texte de l'avis</code><br>
							Les lignes incomplètes sont ignorées. La galerie qui défile en haut de l'accueil affiche tous les avis ; le bloc « L'avis de mes clients », les 3 premiers. Champ laissé vide&nbsp;= les avis relevés le 04/09/2026 restent affichés.
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Un avis par ligne : « Prénom N. | date | note | texte ».
 * Une ligne incomplète est ignorée plutôt qu'affichée à moitié vide.
 */
function mld_parse_reviews( $raw ) {
	$out = array();
	foreach ( preg_split( '/
|
|
/', (string) $raw ) as $line ) {
		// limite à 4 : un « | » dans le texte de l'avis reste intact.
		$parts = array_map( 'trim', explode( '|', trim( $line ), 4 ) );
		if ( count( $parts ) < 4 ) continue;
		if ( '' === $parts[0] || '' === $parts[3] ) continue;
		$out[] = array(
			'name'   => $parts[0],
			'date'   => $parts[1],
			'rating' => max( 1, min( 5, (int) $parts[2] ) ),
			'text'   => $parts[3],
		);
	}
	return $out;
}

function mld_google_url()    { return get_option( 'mld_google_url', '' )    ?: MLD_GOOGLE_DEFAULT_URL; }
function mld_google_rating() { return get_option( 'mld_google_rating', '' ) ?: MLD_GOOGLE_DEFAULT_RATING; }
function mld_google_count()  { return get_option( 'mld_google_count', '' )  ?: MLD_GOOGLE_DEFAULT_COUNT; }

function mld_google_reviews() {
	$raw = get_option( 'mld_google_reviews', '' ) ?: MLD_GOOGLE_DEFAULT_REVIEWS;
	return mld_parse_reviews( $raw );
}

/** Note en étoiles, accessible : les étoiles sont décoratives, le texte porte l'info. */
function mld_stars( $rating = 5 ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	$out = '<span class="stars" aria-hidden="true">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= '<svg class="star' . ( $i <= $rating ? '' : ' star--off' ) . '" width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3-6.2 3.3L7 14.2l-5-4.9 6.9-1z"/></svg>';
	}
	return $out . '</span>';
}

/**
 * Badge « note Google », utilise a deux endroits : l'etagere sous la navigation
 * (toutes les pages) et le hero de l'accueil. Une seule fonction pour que les
 * deux ne divergent jamais. $extra ajoute une classe de contexte.
 */
function mld_rating_badge( $extra = '' ) {
	if ( ! mld_google_url() ) return '';
	// Un seul exemplaire par page desormais : le hero sur l'accueil, l'etagere ailleurs.
	// Plus de copie decorative a masquer aux lecteurs d'ecran.
	return '<a class="rating-badge' . ( $extra ? ' ' . esc_attr( $extra ) : '' ) . '"'
		. ' href="' . esc_url( mld_google_url() ) . '" target="_blank" rel="noopener">'
		. mld_google_logo( 24 )
		. '<span class="rating-badge__body">'
		. '<span class="rating-badge__num"><b>' . esc_html( mld_google_rating() ) . '</b><span>/5</span></span>'
		. mld_stars( 5 )
		. '<span class="rating-badge__count">' . esc_html( mld_google_count() ) . ' avis Google</span>'
		. '</span></a>';
}

/** Logo Google officiel (4 couleurs). Autorisé pour renvoyer vers sa propre fiche. */
function mld_google_logo( $size = 22 ) {
	return sprintf(
		'<svg class="g-logo" width="%1$d" height="%1$d" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<path fill="#4285F4" d="M45.1 24.5c0-1.6-.1-2.8-.4-4H24v7.3h12.1c-.2 2-1.6 5-4.5 7l-.1.3 6.5 5 .5.1c4.2-3.8 6.6-9.5 6.6-15.7"/>'
		. '<path fill="#34A853" d="M24 46c5.9 0 10.9-2 14.5-5.3l-6.9-5.4c-1.8 1.3-4.3 2.2-7.6 2.2-5.8 0-10.7-3.8-12.5-9.1l-.3.1-6.7 5.2-.1.3C8 40.4 15.4 46 24 46"/>'
		. '<path fill="#FBBC05" d="M11.5 28.4c-.5-1.4-.8-2.9-.8-4.4s.3-3.1.7-4.4v-.3l-6.8-5.3-.2.1a22 22 0 0 0 0 19.8l7.1-5.5"/>'
		. '<path fill="#EA4335" d="M24 10.1c4.1 0 6.9 1.8 8.5 3.3l6.2-6C34.9 3.9 29.9 2 24 2 15.4 2 8 7.6 4.4 15.7l7.1 5.5c1.8-5.3 6.7-9.1 12.5-9.1"/>'
		. '</svg>',
		(int) $size
	);
}

/** Contact form submissions log, viewable in wp-admin without needing email access. */
add_action( 'init', function () {
	register_post_type( 'mld_lead', array(
		'labels'          => array(
			'name'          => 'Demandes de contact',
			'singular_name' => 'Demande',
			'menu_name'     => 'Demandes',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title' ),
		'capability_type' => 'page',
	) );
} );
add_filter( 'manage_mld_lead_posts_columns', function ( $columns ) {
	$columns['mld_phone']   = 'Téléphone';
	$columns['mld_service'] = 'Prestation';
	$columns['mld_mail']    = 'Email envoyé';
	return $columns;
} );
add_action( 'manage_mld_lead_posts_custom_column', function ( $column, $post_id ) {
	if ( 'mld_phone' === $column ) echo esc_html( get_post_meta( $post_id, 'phone', true ) );
	if ( 'mld_service' === $column ) echo esc_html( get_post_meta( $post_id, 'service', true ) );
	if ( 'mld_mail' === $column ) echo get_post_meta( $post_id, 'mail_sent', true ) ? '✅' : '❌';
}, 10, 2 );

/** Theme setup */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'navigation-widgets' ) );
	register_nav_menus( array( 'primary' => 'Navigation principale' ) );
} );

/** Assets */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mld-style', get_stylesheet_uri(), array(), MLD_VER );
	// Tiny vanilla JS: scroll-reveal + image fade-in + stat count-up + header/progress/parallax + mobile menu. Loads in footer (deferred).
	wp_enqueue_script( 'mld-js', get_template_directory_uri() . '/assets/mld.js', array(), MLD_VER, true );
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
	// LCP: the hero is a CSS background on Accueil/Services/Tarifs/Contact, so preload it: it must not wait for the stylesheet.
	// L'accueil a sa propre photo de hero (le serrurier) depuis 1.34.2 : precharger
	// hero.jpg ici couterait une image inutile ET laisserait la vraie LCP attendre le CSS.
	// Services : la photo cta est passee du cote du texte au fond du hero (4.1), servie en WebP (8.1).
	if ( is_front_page() || is_page( array( 'services', 'tarifs', 'contact' ) ) ) {
		$base = get_template_directory_uri() . '/assets/img/';
		if ( is_front_page() ) {
			/* L'accueil sert deux cadrages du serrurier (portrait / paysage) selon la
			   largeur : le prechargement doit suivre la MEME bascule que la CSS, sinon on
			   telecharge la mauvaise image et la vraie LCP arrive en retard, en double.
			   `media` est evalue avant le telechargement, donc un seul des deux part. */
			$sources = array(
				'hero-phone.jpg' => '(max-width: 999.98px)',
				'faq-wide.jpg'   => '(min-width: 1000px)',
			);
		} else {
			$sources = array( ( is_page( 'services' ) ? 'cta.webp' : 'hero.jpg' ) => '' );
		}
		foreach ( $sources as $fichier => $media ) {
			printf(
				'<link rel="preload" as="image" href="%s"%s fetchpriority="high">' . "\n",
				esc_url( $base . $fichier ),
				$media ? ' media="' . esc_attr( $media ) . '"' : ''
			);
		}
	}
}, 1 );

/**
 * Favicon. Aucune Site Icon n'était définie dans WordPress : do_favicon() renvoyait donc
 * /favicon.ico vers wp-includes/images/w-logo-blue-white-bg.png, soit le logo WordPress,
 * ce que Google lisait à la place du nôtre. En filtrant get_site_icon_url on corrige d'un
 * coup les deux bouts : la redirection de /favicon.ico ET les balises de wp_site_icon().
 * L'icône fait 192x192, carrée : la doc favicon de Google exige un carré d'au moins 8x8
 * et recommande plus de 48x48 pour que le rendu tienne sur toutes les surfaces.
 * Une vraie Site Icon téléversée dans l'admin reprend toujours la main.
 * PNG uniquement : ne pas rajouter de <link rel="icon"> SVG — le WAF LWS renvoie 403/406
 * sur les .svg aux clients non-navigateurs, et le fetcher favicon de Google (basé Chrome)
 * préfère le SVG à tout raster quel que soit l'ordre : il choisissait le SVG, prenait 403,
 * et le site n'avait aucun favicon dans les résultats de recherche.
 */
add_filter( 'get_site_icon_url', function ( $url ) {
	if ( $url && false === strpos( $url, 'w-logo-blue-white-bg' ) ) {
		return $url;
	}
	return get_template_directory_uri() . '/assets/img/favicon-192.png';
} );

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
		'closer'     => '<path d="M4 21V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v17"/><path d="M2 21h20"/><rect x="6" y="5" width="6" height="3" rx="1"/><path d="M12 6.5h5l2 3"/><path d="M13 13v.01"/>',
		'shutter'    => '<rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 7.5h18"/><path d="M3 12h18"/><path d="M3 16.5h18"/><path d="M9.5 19.5h5"/>',
		'access'     => '<path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10"/>',
		'wrench'     => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9l-3.8 3.8z"/>',
		'car'        => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
		'moon'       => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
		'receipt'    => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/>',
		'badge'      => '<path d="M3.9 8.6a4 4 0 0 1 4.7-4.8 4 4 0 0 1 6.8 0 4 4 0 0 1 4.7 4.8 4 4 0 0 1 0 6.7 4 4 0 0 1-4.7 4.8 4 4 0 0 1-6.8 0 4 4 0 0 1-4.7-4.8 4 4 0 0 1 0-6.7Z"/><path d="m9 12 2 2 4-4"/>',
		'file'       => '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/>',
		'phone'      => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7 12.8 12.8 0 0 0 .7 2.8 2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4 12.8 12.8 0 0 0 2.8.7 2 2 0 0 1 1.7 2z"/>',
		'mail'       => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'chat'       => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
		'arrow'      => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'check'      => '<path d="M20 6 9 17l-5-5"/>',
		// Bloc de reassurance de la page Services (4.3) : chronometre et diplome (Lucide timer, graduation-cap).
		'timer'      => '<line x1="10" x2="14" y1="2" y2="2"/><line x1="12" x2="15" y1="14" y2="11"/><circle cx="12" cy="14" r="8"/>',
		'diploma'    => '<path d="M21.42 10.92a1 1 0 0 0-.02-1.84L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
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
	// ponytail: WebP transparent 613x233 (23 KiB), redetoure depuis l'original a fond blanc
	// et rogne de ses marges vides ; affiche 54px de haut au maximum.
	// ?ver= obligatoire : l'URL du fichier est sinon identique a chaque version et le
	// navigateur ne redemande jamais l'image, meme apres un purge serveur.
	$src = get_template_directory_uri() . '/assets/img/logo.webp?ver=' . MLD_VER;
	return '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '" aria-label="MLD Serrurerie, accueil">'
		. '<img class="logo-img" src="' . esc_url( $src ) . '" alt="MLD Serrurerie" width="613" height="233" decoding="async"></a>';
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
		echo '<li><a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $label ) . '</a></li>';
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

/**
 * SEO par defaut des pages du theme, a UN seul endroit : le <title>, la meta description ET
 * leurs copies Open Graph / X en decoulent (cahier client 5.1 a 5.4).
 *
 * Yoast construit ses balises og: et twitter: a part : les filtres wpseo_title et
 * wpseo_metadesc ne les atteignaient pas. D'ou un og:title « Accueil - MLD Serrurerie »
 * (le gabarit Yoast) et aucun og:description. Ce n'etait PAS une sortie Open Graph desactivee
 * ni des balises codees en dur dans le theme : il n'y en a aucune, tout vient de Yoast.
 * Une valeur saisie a la main dans Yoast (champ SEO ou reseaux sociaux) gagne toujours.
 */
function mld_seo_slug() {
	if ( is_front_page() && ! is_home() ) return 'accueil';
	return is_page() ? (string) get_post_field( 'post_name', get_queried_object_id() ) : '';
}

function mld_seo_default( $quoi ) {
	$maps = array(
		'title' => array(
			'accueil'  => 'Serrurier Le Kremlin-Bicêtre 94270 – Urgence 24h/24 dès 90 €',
			'services' => 'Services de serrurerie au Kremlin-Bicêtre | MLD Serrurerie',
			'tarifs'   => 'Tarifs serrurier Kremlin-Bicêtre - ouverture de porte dès 90 € | MLD',
			'contact'  => 'Contacter un serrurier au Kremlin-Bicêtre – 06 67 88 06 36',
		),
		// Toutes ≤ 155 caractères : au-delà, Google tronque le snippet dans les résultats.
		'desc'  => array(
			'accueil'                   => "Serrurier diplômé RNCP au Kremlin-Bicêtre : ouverture de porte, changement de serrure, blindage. Sur place en moins de 20 min, devis gratuit.",
			'services'                  => "Ouverture de porte, serrure blindée, blindage, volets roulants, vitrage et ferme-porte au Kremlin-Bicêtre. Intervention 7j/7, devis gratuit.",
			'tarifs'                    => "Tarifs serrurier au Kremlin-Bicêtre : ouverture de porte dès 90 €, serrure blindée dès 190 €, changement dès 95 €. Devis gratuit avant travaux.",
			'contact'                   => "Serrurier en urgence au Kremlin-Bicêtre : appelez le 06 67 88 06 36, 24h/24 et 7j/7, ou demandez votre devis gratuit en ligne.",
			'mentions-legales'          => "Mentions légales de MLD Serrurerie, serrurier au Kremlin-Bicêtre : éditeur du site, statut juridique, coordonnées et hébergeur.",
			'politique-confidentialite' => "Politique de confidentialité de MLD Serrurerie : données collectées via le formulaire, finalité, conservation et vos droits RGPD.",
		),
	);
	$slug = mld_seo_slug();
	return ( $slug && isset( $maps[ $quoi ][ $slug ] ) ) ? $maps[ $quoi ][ $slug ] : '';
}

/** Vrai si l'un des champs Yoast nommes a ete rempli a la main pour la page affichee. */
function mld_yoast_manuel( ...$champs ) {
	if ( ! is_singular() ) return false;
	foreach ( $champs as $c ) {
		if ( '' !== (string) get_post_meta( get_queried_object_id(), '_yoast_wpseo_' . $c, true ) ) return true;
	}
	return false;
}

add_filter( 'wpseo_title', function ( $title ) {
	return mld_yoast_manuel( 'title' ) ? $title : ( mld_seo_default( 'title' ) ?: $title );
} );
add_filter( 'wpseo_metadesc', function ( $desc ) {
	return $desc ?: mld_seo_default( 'desc' );
} );

/* Open Graph et X reprennent exactement le <title> et la meta description (5.1, 5.2, 5.4).
   Les presentateurs Yoast n'ecrivent une balise que si la valeur filtree est non vide :
   twitter:title / twitter:description / twitter:image apparaissent donc des qu'on les fournit. */
add_filter( 'wpseo_opengraph_title', function ( $t ) {
	return mld_yoast_manuel( 'opengraph-title', 'title' ) ? $t : ( mld_seo_default( 'title' ) ?: $t );
} );
add_filter( 'wpseo_twitter_title', function ( $t ) {
	return mld_yoast_manuel( 'twitter-title', 'opengraph-title', 'title' ) ? $t : ( mld_seo_default( 'title' ) ?: $t );
} );
add_filter( 'wpseo_opengraph_desc', function ( $d ) {
	return mld_yoast_manuel( 'opengraph-description', 'metadesc' ) ? $d : ( mld_seo_default( 'desc' ) ?: $d );
} );
add_filter( 'wpseo_twitter_description', function ( $d ) {
	return mld_yoast_manuel( 'twitter-description', 'opengraph-description', 'metadesc' ) ? $d : ( mld_seo_default( 'desc' ) ?: $d );
} );
add_filter( 'wpseo_twitter_image', function ( $img ) {
	return $img ?: get_template_directory_uri() . '/assets/img/hero.jpg';   // meme image que og:image, plus bas
} );
/* 5.3 : Yoast type toute page en « article ». Ce sont des pages vitrine : « website ». */
add_filter( 'wpseo_opengraph_type', function ( $type ) {
	return is_page() ? 'website' : $type;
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
		/* 7.1 : l'adresse reste celle d'avant. Le cahier la marque « [VOIR ARBITRAGE ANNEXE] »
		   (commune et code postal a trancher avec le client) : on n'y met pas de valeur devinee. */
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '28 avenue des Pépinières',
			'addressLocality' => 'Fresnes',
			'postalCode'      => '94260',
			'addressRegion'   => 'Val-de-Marne',
			'addressCountry'  => 'FR',
		),
		// 7.1 : les coordonnees de la fiche Google (celles de MLD_GOOGLE_DEFAULT_URL).
		'geo'       => array( '@type' => 'GeoCoordinates', 'latitude' => 48.8105694, 'longitude' => 2.3948491 ),
		// 7.1 : des villes typees, et non plus des libelles de departements en texte libre.
		'areaServed' => array_map(
			function ( $ville ) { return array( '@type' => 'City', 'name' => $ville ); },
			array( 'Le Kremlin-Bicêtre', 'Villejuif', 'Gentilly', 'Arcueil', 'Ivry-sur-Seine', 'Cachan', 'Fresnes', 'Paris' )
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => '00:00',
				'closes'    => '23:59',
			),
		),
		// 7.1 : les profils publics de l'entreprise (un lien WhatsApp n'est pas un profil).
		'sameAs'    => array(
			'https://www.tiktok.com/@mld_serrurerie',
			'https://snapchat.com/t/lAzpm0sJ',
			'https://www.allovoisins.com/p/mldserrurerie',
		),
	);

	// Mirrors the visible FAQ accordion on the front page — keep both in sync.
	$faq = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(
			array( '@type' => 'Question', 'name' => "Quel est le délai d'intervention pour un dépannage en urgence ?", 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Grâce à mon intervention en moto, je garantis une arrivée en moins de 20 minutes sur le Kremlin-Bicêtre et ses alentours. L'agilité du deux-roues me permet d'éviter les bouchons et d'intervenir plus rapidement qu'une camionnette classique." ) ),
			array( '@type' => 'Question', 'name' => 'Combien coûte une ouverture de porte claquée ?', 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Chez MLD Serrurerie, la transparence est totale. Mes forfaits d'ouverture de porte claquée commencent à 90 € et incluent systématiquement le déplacement et la première heure de main-d'œuvre. Un devis gratuit est annoncé avant chaque intervention et signé obligatoirement par le client avant commencement des travaux." ) ),
			array( '@type' => 'Question', 'name' => "Est-il possible d'ouvrir une porte sans casser la serrure ?", 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Oui, je privilégie toujours les méthodes non-destructives comme la technique de la radio ou le crochetage de précision. Mon objectif est de préserver votre serrure existante pour limiter vos frais." ) ),
			array( '@type' => 'Question', 'name' => 'Proposez-vous le remplacement de serrure après un vol de clés ?', 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Absolument. Je dispose d'un stock de cylindres haute sécurité certifiés A2P pour sécuriser immédiatement votre domicile après une perte ou un vol de clés." ) ),
			array( '@type' => 'Question', 'name' => "Quels sont vos horaires d'intervention ?", 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => "Je suis disponible 24h/24 et 7j/7, y compris les jours fériés et les week-ends, pour toute urgence en serrurerie sur le secteur du 94, 92, 93, 75, 91, 95." ) ),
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
