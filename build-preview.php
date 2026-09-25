<?php
/**
 * Rend la page d'accueil du theme en un seul fichier HTML statique et portable :
 * CSS et JS inline, images en data URI. Pour revue client hors ligne.
 *
 *   php build-preview.php   ->  preview/mld-serrurerie.html
 *
 * Hors du dossier du theme : ne part pas dans le zip WordPress.
 * Se termine en code 1 si un controle echoue, pour ne jamais livrer un apercu casse.
 */
define( 'ABSPATH', __DIR__ );
$THEME = __DIR__ . '/mld-serrurerie';
$OUT   = __DIR__ . '/preview/mld-serrurerie.html';
$OUT_SERVICES = __DIR__ . '/preview/mld-serrurerie-services.html';
$OUT_TARIFS   = __DIR__ . '/preview/mld-serrurerie-tarifs.html';
$OUT_CONTACT  = __DIR__ . '/preview/mld-serrurerie-contact.html';
$OUT_LEGAL    = __DIR__ . '/preview/mld-serrurerie-mentions-legales.html';
if ( ! is_dir( dirname( $OUT ) ) ) mkdir( dirname( $OUT ), 0777, true );

/* Les filtres et actions sont ENREGISTRES, pas ignores : les controles plus bas rejouent les
   vrais callbacks du theme (titres Open Graph / X, schema LocalBusiness) sans WordPress. */
function add_filter( $tag, $cb, $prio = 10, $n = 1 ) { $GLOBALS['MLD_HOOKS'][ $tag ][] = $cb; return true; }
function add_action( $tag, $cb, $prio = 10, $n = 1 ) { return add_filter( $tag, $cb, $prio, $n ); }
function remove_action() {}
function mld_hook( $tag, $valeur = '' ) { foreach ( $GLOBALS['MLD_HOOKS'][ $tag ] ?? array() as $cb ) { $valeur = $cb( $valeur ); } return $valeur; }
// Contexte de page pour ces callbacks : $MLD_SLUG / $MLD_FRONT (poses par mld_render) et $MLD_META (champs Yoast remplis a la main).
function is_home() { return false; }
function is_singular() { return true; }
function get_queried_object_id() { return 1; }
function get_post_field( $f, $id ) { global $MLD_SLUG; return 'post_name' === $f ? $MLD_SLUG : ''; }
function get_post_meta( $id, $k, $single = false ) { global $MLD_META; return $MLD_META[ $k ] ?? ''; }
function wp_json_encode( $v, $o = 0 ) { return json_encode( $v, $o ); }
function wp_parse_args( $a, $d ) { return array_merge( $d, (array) $a ); }
function checked( $v ) { if ( $v ) echo ' checked="checked"'; }
function wp_create_nonce( $a = '' ) { return 'statique'; }
function register_setting() {} function add_options_page() {}
function get_option( $k, $d = '' ) { return $d; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_textarea( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function language_attributes() { echo 'lang="fr-FR"'; }
function bloginfo( $k ) { echo 'UTF-8'; }
function body_class() { global $MLD_FRONT; echo $MLD_FRONT ? 'class="home page-template-front-page"' : 'class="page page-template-default"'; }
function wp_body_open() {}
function has_nav_menu( $l ) { return false; }
function is_front_page() { global $MLD_FRONT; return (bool) $MLD_FRONT; }
// $MLD_SLUG = slug WordPress de la page rendue (services, tarifs, contact), pose par mld_render().
function is_page( $p = '' ) { global $MLD_SLUG, $MLD_FRONT; return '' === $p ? ! $MLD_FRONT : in_array( $MLD_SLUG, (array) $p, true ); }
// Formulaire de contact : rendu a vide, aucune soumission dans l'apercu.
function wp_unslash( $v ) { return $v; }
function sanitize_text_field( $s ) { return trim( (string) $s ); }
function sanitize_textarea_field( $s ) { return (string) $s; }
function selected( $a, $b ) { if ( (string) $a === (string) $b ) echo ' selected="selected"'; }
function wp_nav_menu() {}
function wp_nonce_field( $a = '', $n = '' ) { echo '<input type="hidden" name="' . esc_attr( $n ) . '" value="statique">'; }
function home_url( $p = '/' ) { return 'https://mld-serrurerie.fr' . $p; }
function get_template_directory_uri() { return '__THEME__'; }
function get_stylesheet_uri() { return '__THEME__/style.css'; }
function get_header() { global $THEME; include $THEME . '/header.php'; }
function get_footer() { global $THEME; include $THEME . '/footer.php'; }
function get_template_part( $slug, $name = null, $args = array() ) { global $THEME; include $THEME . '/' . $slug . '.php'; }
function wp_head() {
	global $THEME;
	$css = file_get_contents( $THEME . '/style.css' );
	$ico = 'data:image/svg+xml;base64,' . base64_encode( file_get_contents( $THEME . '/assets/img/favicon.svg' ) );
	// Le vrai titre de la page, lu dans le filtre wpseo_title : l'apercu montre ce que Google verra.
	echo '<title>' . esc_html( mld_hook( 'wpseo_title', 'MLD Serrurerie' ) ) . '</title>' . "\n";
	echo '<meta name="description" content="Aperçu statique du site MLD Serrurerie.">' . "\n";
	echo '<meta name="robots" content="noindex">' . "\n";
	echo '<link rel="icon" href="' . $ico . '">' . "\n";
	echo "<style>\n" . $css . "\n</style>\n";
}
function wp_footer() {
	global $THEME;
	echo "<script>\n" . file_get_contents( $THEME . '/assets/mld.js' ) . "\n</script>\n";
}

require $THEME . '/functions.php';

/* Rend un modele en un fichier autonome. DEUX pages sont livrees : l'accueil, sur
   laquelle portent les controles ci-dessous, et la page Services. Cette derniere n'avait
   aucun apercu jusqu'ici : une modification de `service-details.php` etait donc invisible
   a la revue client, qui se fait par capture d'ecran. Ajouter un modele = un appel de plus. */
function mld_render( $modele, $out, $est_accueil ) {
	global $THEME, $MLD_FRONT, $MLD_SLUG;
	$MLD_FRONT = $est_accueil;
	$MLD_SLUG  = $est_accueil ? 'accueil' : preg_replace( '/^page-|\.php$/', '', $modele );   // page-tarifs.php -> tarifs
	ob_start();
	include $THEME . '/' . $modele;
	$html = ob_get_clean();

	// Images -> data URI (portable, un seul fichier).
	$assets = array(
		'/assets/img/hero.jpg'  => 'image/jpeg',
		'/assets/img/about.jpg' => 'image/jpeg',
		'/assets/img/tarifs-visual.jpg' => 'image/jpeg',
		'/assets/img/hero-phone.jpg' => 'image/jpeg', // portrait : cadrage telephone du hero
		'/assets/img/faq.jpg'   => 'image/jpeg',   // portrait : bloc FAQ
		'/assets/img/faq-wide.jpg' => 'image/jpeg', // paysage 2:1 : cadrage bureau
		'/assets/img/cta.jpg'   => 'image/jpeg',
		'/assets/img/logo.webp' => 'image/webp',
		'/assets/img/logo-white.png' => 'image/png',
		// 8.1 : versions WebP (les <picture> embarquent les deux, le fond Services seulement la WebP).
		'/assets/img/about.webp'         => 'image/webp',
		'/assets/img/tarifs-visual.webp' => 'image/webp',
		'/assets/img/logo-white.webp'    => 'image/webp',
		'/assets/img/cta.webp'           => 'image/webp',
	);
	/* Les assets portent une cle de cache `?ver=` en production (indispensable : sans elle
	   le navigateur garde l'ancien logo indefiniment). Ici elle n'a pas de sens et casserait
	   le data: URI en s'y collant a la fin, donc on la retire avant l'inlining. */
	$html = preg_replace( '/(__THEME__\/assets\/[^"\']*?)\?ver=[^"\']*/', '$1', $html );
	
	foreach ( $assets as $rel => $mime ) {
		if ( strpos( $html, '__THEME__' . $rel ) === false ) continue;
		$uri  = 'data:' . $mime . ';base64,' . base64_encode( file_get_contents( $THEME . $rel ) );
		$html = str_replace( '__THEME__' . $rel, $uri, $html );
	}
	
	file_put_contents( $out, $html );
	echo $out . "
" . round( strlen( $html ) / 1024, 1 ) . " Ko
";
	return $html;
}

$html          = mld_render( 'front-page.php', $OUT, true );
$html_services = mld_render( 'page-services.php', $OUT_SERVICES, false );
$html_tarifs   = mld_render( 'page-tarifs.php', $OUT_TARIFS, false );
$html_contact  = mld_render( 'page-contact.php', $OUT_CONTACT, false );
$html_legal    = mld_render( 'page-mentions-legales.php', $OUT_LEGAL, false );

// Les controles de position doivent porter sur le markup seul : le CSS est inline
// en tete de document et contient les memes noms de classes.
$body = substr( $html, strpos( $html, '</style>' ) );
$css  = file_get_contents( $THEME . '/style.css' );
$js   = file_get_contents( $THEME . '/assets/mld.js' );
// La source du header : le HTML livre est celui de l'accueil, il ne peut donc rien
// dire de ce que voient les autres pages (l'etagere d'avis, notamment).
$header_php = file_get_contents( $THEME . '/header.php' );
$functions_php = file_get_contents( $THEME . '/functions.php' );

// Auto-verification du fichier livre.
$checks = array(
	'aucun PHP restant'          => strpos( $html, '<?php' ) === false,
	// Les 3 versions doivent rester alignees : style.css est ce que lit WordPress,
	// MLD_VER est ce que voient les navigateurs (CSS, JS et logo).
	'version unique : style.css == MLD_VER' => ( function ( $css, $php ) {
		preg_match( '/^Version: (\S+)/m', $css, $a );
		preg_match( "/define\( 'MLD_VER', '(\S+?)' \)/", $php, $b );
		return isset( $a[1], $b[1] ) && $a[1] === $b[1];
	} )( $css, $functions_php ),
	'assets CSS + JS versionnes par MLD_VER' =>
		2 === preg_match_all( '/wp_enqueue_(?:style|script)\([^;]*MLD_VER/', $functions_php ),
	// Sans cle de cache sur l'URL de l'image, un purge serveur ne suffit pas : le
	// navigateur garde l'ancien logo. Panne reelle du 07/09/2026.
	'logo servi avec une cle de cache' =>
		strpos( $functions_php, "logo.webp?ver=' . MLD_VER" ) !== false,
	'aucun __THEME__ restant'    => strpos( $html, '__THEME__' ) === false,
	'bandeau tel/email supprime' => strpos( $html, 'site-topbar' ) === false,
	'reseaux dans le pied de page' => strpos( $html, 'class="social-follow"' ) !== false
		&& strpos( $html, '<footer class="site-footer">' ) < strpos( $html, 'class="social-follow"' ),
	'badge Google present'       => strpos( $html, 'class="rating-badge' ) !== false,
	'bloc Avis Google present'   => strpos( $body, "L'avis de mes clients au Kremlin-Bicêtre et alentours" ) !== false,
	'accueil : la prestation rideaux metalliques figure dans la grille' =>
		strpos( $body, 'Dépannage et rideaux métalliques' ) !== false
		&& strpos( $body, 'rideaux métalliques, vitrage' ) !== false,
	'bloc Avis entre les prestations et « Un artisan serrurier diplômé RNCP »' =>
		strpos( $body, 'Mes prestations de serrurerie' ) < strpos( $body, "L'avis de mes clients" )
		&& strpos( $body, "L'avis de mes clients" ) < strpos( $body, 'Un artisan serrurier diplômé RNCP' ),
	// 1.6 du cahier client : les H2 de l'accueil portent la commune.
	'H2 de l\'accueil renommes (1.6), « Ma méthode » inchange' =>
		strpos( $body, '<h2 class="eyebrow">Mes prestations de serrurerie au Kremlin-Bicêtre</h2>' ) !== false
		&& strpos( $body, '<h2 id="avis-titre">L\'avis de mes clients au Kremlin-Bicêtre et alentours</h2>' ) !== false
		&& strpos( $body, '<h2>Un artisan serrurier diplômé RNCP au Kremlin-Bicêtre</h2>' ) !== false
		&& strpos( $body, '<h2>Ma méthode d\'intervention en 4 étapes</h2>' ) !== false
		&& strpos( $body, '<h2 class="eyebrow">Questions fréquentes sur le dépannage en serrurerie</h2>' ) !== false
		&& ! preg_match( '/Ce que disent mes clients|Un artisan de confiance, jour comme nuit|Clarté et transparence\.|prestations globales/', $body ),
	// 1.8 : balisage FAQ. H2 = petit titre (design eyebrow), « Clarté et transparence » en <p>
	// sans point, les 5 questions en H3 dans leur <summary>, sans changer leur style.
	'FAQ : H2 en petit titre, « Clarté et transparence » en <p> sans point, 5 questions en H3' =>
		strpos( $body, '<p class="faq-split__title">Clarté et transparence</p>' ) !== false
		&& 5 === substr_count( $body, '<summary><h3>' )
		&& 0 === substr_count( $body, '<summary>Q' ) + substr_count( $body, '<summary>C' ) + substr_count( $body, '<summary>E' ) + substr_count( $body, '<summary>P' )
		&& preg_match( '/\.faq summary h3 \{ font: inherit; color: inherit;[^}]*margin: 0; \}/', $css ) === 1
		&& preg_match( '/\.faq-split__intro h2 \{/', $css ) === 0
		// 18/09 : le titre et le texte sont AU-DESSUS des questions, plus dans l'<aside>.
		&& strpos( $body, '</aside>' ) < strpos( $body, 'class="faq-split__intro' )
		&& strpos( $body, 'class="faq-split__intro' ) < strpos( $body, 'class="faq faq-split__list"' ),
	// 1.4 : chiffres cles tout en blanc, « 20 km », « 0 € d'ecart ».
	'chiffres cles : tout en blanc, 20 km, 0 € d\'ecart devis/facture' =>
		strpos( $css, '.stat-num span' ) === false
		&& strpos( $body, 'data-to="20">0</span>&nbsp;km</span><div class="stat-label">de rayon d\'intervention</div>' ) !== false
		&& strpos( $body, '<span class="stat-num">0&nbsp;€</span><div class="stat-label">d\'écart entre le devis et la facture</div>' ) !== false
		&& strpos( $body, 'data-to="100"' ) === false,
	// 1.5 : seule la 1re phrase en grosse police bleue, le reste en texte courant avec 2 gras.
	'prestations : phrase bleue seule dans .lead, texte courant + 2 passages en gras' =>
		strpos( $body, '<p class="lead">Je mets mon expertise technique au service de votre sécurité.</p>' ) !== false
		&& strpos( $body, '<p><strong>Du dépannage d\'urgence à la sécurisation</strong> en passant' ) !== false
		&& strpos( $body, 'J\'agis dans la déontologie professionnelle du secteur de la serrurerie&nbsp;: <strong>mes factures sont conformes pour une prise en charge par les compagnies d\'assurance</strong>.</p>' ) !== false,
	// 1.10 : l'accueil parle au « je ». Aucun nous/nos/notre dans <main> (le pied de page,
	// commun a tout le site, n'etait pas dans le perimetre).
	'wording 1.10 : plus de « nous / nos / notre » dans le contenu de l\'accueil' =>
		0 === preg_match_all( '/\b(?:nous|nos|notre)\b/i',
			strip_tags( substr( $body, strpos( $body, '<main' ), strpos( $body, '</main>' ) - strpos( $body, '<main' ) ) ) ),
	'wording 1.10 : cartes (porte claquee, je resous, mes solutions)' =>
		strpos( $body, '>Ouverture de porte claquée</a></h3>' ) !== false
		&& strpos( $body, "J&#039;ouvre votre porte rapidement" ) !== false
		&& strpos( $body, 'Je résous efficacement' ) !== false
		&& strpos( $body, 'grâce à mes solutions de blindage' ) !== false,
	// 1.7 : la photo a sa rangee sous le texte, calee en bas a droite, visage entier.
	'carte FAQ : photo sous le texte, en bas a droite, faq.jpg 1122x2100 (calage 170% / 49%, rangee 190px)' =>
		strpos( $body, 'class="faq-cta__head"' ) < strpos( $body, 'class="faq-cta__photo"' )
		&& preg_match( '/\.faq-cta \{[^}]*grid-template-rows: auto 1fr/', $css ) === 1
		&& preg_match( '/\.faq-cta__photo \{[^}]*min-height: 190px;[^}]*background-position: right 49%; background-size: auto 170%/', $css ) === 1
		&& preg_match( '/min-height: 700px\) \{\s*\.faq-split__aside \{ position: sticky; top: 110px; \}/', $css ) === 1
		&& array_slice( getimagesize( __DIR__ . '/mld-serrurerie/assets/img/faq.jpg' ), 0, 2 ) === array( 1122, 2100 ),
	'fonds alternes : jamais deux sections identiques de suite' => ( function ( $b ) {
		preg_match_all( '/<section class="section( section--alt)?[" ]/', $b, $m );
		$suite = array_map( fn( $v ) => '' === $v ? 'blanc' : 'gris', $m[1] );
		for ( $i = 1; $i < count( $suite ); $i++ ) if ( $suite[ $i ] === $suite[ $i - 1 ] ) return false;
		return count( $suite ) >= 5;
	} )( $body ),
	'logo Google dans le badge'  => strpos( $html, 'class="g-logo"' ) !== false,
	// Carte de note remise dans le bloc avis a la demande du client (07/09).
	// Elle s'ajoute au « 5/5 » de chaque avis, elle ne le remplace pas.
	'carte de note presente dans le bloc avis' =>
		1 === substr_count( $body, 'class="reviews-score"' ),
	// Verifie DANS la carte, pas sur toute la page : le compteur du bloc « Pret a
	// securiser » dit lui aussi « avis Google », un comptage global serait trompeur.
	'la carte de note affiche la note et le nombre d\'avis' =>
		preg_match( '/<a class="reviews-score".*?<\/a>/s', $body, $m_sc ) === 1
		&& strpos( $m_sc[0], 'reviews-score__num' ) !== false
		&& preg_match( '/<b>\d,\d<\/b><span>\/5<\/span>/', $m_sc[0] ) === 1
		&& preg_match( '/<b>\d+<\/b> avis Google/', $m_sc[0] ) === 1,
	// La demande client porte AUSSI sur la visibilite des avis eux-memes.
	'chaque avis affiche sa note en clair (5/5)' =>
		3 === substr_count( $body, 'class="review__note"' ),
	'etoiles des avis agrandies (22px, contre 16px dans le badge)' =>
		preg_match( '/\.review__stars \.star \{[^}]*width: 22px/', $css ) === 1,
	'3 temoignages dans le bloc avis'    => 3 === substr_count( $body, '<article class="review' ),
	// Accueil : le chrome collant se reduit a la navigation, l'etagere ayant disparu.
	'accueil : etagere retiree sous la banniere' =>
		strpos( $body, 'class="rating-bar"' ) === false,
	'chrome collant : en-tete dans .site-chrome, au-dessus de <main>' =>
		strpos( $body, '<div class="site-chrome">' ) < strpos( $body, '<header class="site-header">' )
		&& strpos( $body, '/.site-chrome' ) < strpos( $body, '<main id="main">' ),
	// Etagere retiree la ou le hero porte la note (accueil, Services, Tarifs, Contact),
	// conservee ailleurs (mentions legales, confidentialite).
	'etagere conservee hors accueil / Services / Tarifs / Contact' =>
		strpos( $header_php, "if ( ! is_front_page() && ! is_page( array( 'services', 'tarifs', 'contact' ) ) && mld_google_url() ) :" ) !== false
		&& strpos( $header_php, 'class="rating-bar"' ) !== false,
	'.site-chrome est bien le sticky' =>
		preg_match( '/\.site-chrome \{[^}]*position: sticky;[^}]*top: 0/', $css ) === 1,
	'.site-header ne colle plus tout seul' =>
		preg_match( '/(?:^|\n)\.site-header \{[^}]*position: sticky/', $css ) === 0,
	'badge Google dans le hero'  => strpos( $body, 'rating-badge--hero' ) !== false,
	// Maquette client du 16/09 : titre, note Google, galerie d'avis, accroche.
	'hero : H1, note Google, galerie d\'avis, accroche (maquette 16/09)' =>
		strpos( $body, '</h1>' ) < strpos( $body, 'rating-badge--hero' )
		&& strpos( $body, 'rating-badge--hero' ) < strpos( $body, 'class="hero-reviews"' )
		&& strpos( $body, 'class="hero-reviews"' ) < strpos( $body, 'class="hero__sub"' ),
	'titre de l\'accueil (1.1 du cahier client)' =>
		strpos( $html, '<title>Serrurier Le Kremlin-Bicêtre 94270 – Urgence 24h/24 dès 90 €</title>' ) !== false,
	// La copie epinglee et son observateur n'ont plus lieu d'etre : l'accueil n'a plus
	// d'etagere ou la poser. Tout le code mort doit avoir disparu avec elle.
	'copie epinglee entierement retiree (PHP + CSS + JS)' =>
		strpos( $body, 'rating-badge--pinned' ) === false
		&& strpos( $css, 'rating-badge--pinned' ) === false
		&& strpos( $js, 'is-rating-pinned' ) === false,
	// Le badge doit respirer autant en dessous qu'au-dessus : au-dessus c'est la marge
	// basse du H1 (.5em de clamp(2rem, 6.5vw, 3.35rem)), en dessous c'est la sienne.
	// Un seul reglage pour tout l'air du hero : le `gap` de .hero__lead. Les marges des
	// enfants doivent rester a zero, sinon elles s'ajoutent au gap et l'ecart redevient
	// inegal d'un bloc a l'autre.
	'air du hero pilote par un gap unique' =>
		preg_match( '/\.hero__lead \{[^}]*gap: clamp\(22px, 4\.5vw, 32px\)/', $css ) === 1
		&& preg_match( '/\.hero__lead > h1,\s*\.hero__lead > \.hero__sub \{ margin-bottom: 0; \}/', $css ) === 1
		&& preg_match( '/\.rating-badge--hero \{ margin: 0; align-self: flex-start; \}/', $css ) === 1,
	'chapeau retire au-dessus du titre' =>
		strpos( $body, 'class="eyebrow">Le Kremlin-Bicêtre (94)' ) === false,
	'nouveau H1, « Dépannage 24h/24 et 7j/7 » sur sa propre ligne' =>
		strpos( $body, "<h1>Serrurier d'urgence au Kremlin-Bicêtre<br>Dépannage 24h/24 et 7j/7</h1>" ) !== false,
	// « Placer le compteur d'avis » : il etait masque sous 400px, donc sur la plupart des iPhone.
	'compteur « 25 avis Google » visible sur telephone' =>
		preg_match( '/\.rating-badge__count \{[^}]*display: none/', $css ) === 0
		&& strpos( $body, ' avis Google</span>' ) !== false,
	'galerie : chaque avis 2 fois (boucle), la copie masquee aux lecteurs d\'ecran' =>
		( $n_avis = substr_count( $body, '<article class="hero-review"' ) ) > 0
		&& 0 === $n_avis % 2
		&& $n_avis / 2 === substr_count( $body, '<article class="hero-review" aria-hidden="true">' )
		&& strpos( $body, '--n:' . ( $n_avis / 2 ) . '"' ) !== false,
	'galerie : decalage de 50% + un demi-gap (boucle sans a-coup)' =>
		preg_match( '/\.hero-reviews__track \{[^}]*gap: 12px/', $css ) === 1
		&& strpos( $css, 'translateX(calc(-50% - 6px))' ) !== false,
	'galerie : a l\'arret si reduced-motion, copie de boucle cachee' =>
		preg_match( '/prefers-reduced-motion: reduce\) \{.*?\.hero-reviews__track \{ animation: none; \}.*?\.hero-review\[aria-hidden\] \{ display: none; \}/s', $css ) === 1,
	'nouvelle accroche (24h/24 et 7J/7)' =>
		strpos( $body, 'Artisan serrurier déclaré et assuré. Disponible <strong>24h/24 et 7J/7</strong>. Un devis annoncé avant intervention, aucun surcoût caché.' ) !== false,
	'badge du hero non centre (aligne a gauche comme le reste du bloc)' =>
		preg_match( '/\.rating-badge--hero \{[^}]*auto/', $css ) === 0,
	'etagere escamotee apres le premier bloc (JS + CSS)' =>
		strpos( $js, 'is-past-first' ) !== false
		&& strpos( $js, "querySelector('main > *:first-child')" ) !== false
		&& preg_match( '/\.is-past-first \.rating-bar \{[^}]*grid-template-rows: 0fr/', $css ) === 1
		&& preg_match( '/\.is-past-first \.rating-bar \{[^}]*visibility: hidden/', $css ) === 1,
	'reseaux lisibles sur le pied de page fonce (pas de navy sur navy)' =>
		preg_match( '/\.site-footer \.social-follow a \{[^}]*background: var\(--accent-aa\)/', $css ) === 1
		&& strpos( $css, '.site-footer a {' ) < strpos( $css, '.site-footer .social-follow a {' ),
	'escamotage respecte prefers-reduced-motion' =>
		preg_match( '/prefers-reduced-motion[^}]*\{ \.rating-bar, \.rating-bar \.wrap \{ transition: none/', $css ) === 1,
	'nouveau texte du hero'      => strpos( $html, 'aucun surcoût caché' ) !== false,
	'ancien texte du hero retire' => strpos( $html, 'jamais de mauvaise surprise' ) === false,
	// Maquette 16/09 : plus de bouton d'appel dans le hero, le numero passe dans l'en-tete.
	'plus de bouton d\'appel dans le hero (ni son CSS mort)' =>
		strpos( $body, 'class="hero-cta"' ) === false
		&& strpos( $css, '.btn--tel' ) === false,
	'numero en toutes lettres dans l\'en-tete telephone (masque seulement sous 360px)' =>
		strpos( $body, '<span class="header-call__label">06 67 88 06 36</span>' ) !== false
		&& preg_match( '/@media \(max-width: 359\.98px\) \{[^@]*\.header-call__label \{[^}]*clip-path/', $css ) === 1
		&& preg_match_all( '/\.header-call__label \{/', $css ) === 1,
	'puce « Devis gratuit » presente' => strpos( $body, '> Devis gratuit</span>' ) !== false,
	'bulles : 2 lignes dans l\'ordre de la cible (RNCP, devis signe / devis gratuit, facture au singulier)' =>
		strpos( $body, '> Facture conforme assurance</span>' ) !== false
		&& strpos( $body, 'Factures conformes' ) === false
		&& strpos( $body, '> Diplômé RNCP</span>' ) < strpos( $body, '> Devis signé avant travaux</span>' )
		&& strpos( $body, '> Devis signé avant travaux</span>' ) < strpos( $body, '> Devis gratuit</span>' )
		&& strpos( $body, '> Devis gratuit</span>' ) < strpos( $body, '> Facture conforme assurance</span>' )
		&& preg_match( '/\.trust-chips \{[^}]*grid-template-columns: repeat\(2, minmax\(0, max-content\)\)/', $css ) === 1,
	'puce sur le delai retiree (deja annonce dans le H1)' =>
		false === strpos( $body, 'Sur place en moins de 20 minutes</span>' ),
	'toujours 4 puces'             => 4 === substr_count( $body, '<span class="chip">' ),
	// La disponibilite a quitte le chapeau (supprime) pour l'accroche.
	'disponibilite 24h/24 7J/7 annoncee dans l\'accroche' =>
		strpos( $body, 'Disponible <strong>24h/24 et 7J/7</strong>' ) !== false,
	// 1 seule fois depuis la maquette 16/09 : la pilule de l'en-tete (le bouton du hero est parti).
	'numero affiche 1 fois avant le pied de page' =>
		substr_count( explode( '<footer class="site-footer">', $html )[0], '06 67 88 06 36' ) === 1,
	'email absent avant le pied de page' =>
		strpos( explode( '<footer class="site-footer">', $html )[0], 'mailto:' ) === false,
	'document complet'           => substr( rtrim( $html ), -7 ) === '</html>',
);
// Hauteur de l'en-tete mobile : padding + plus grand enfant, sans passer sous 44px tactiles.
$i = strpos( $css, '@media (max-width: 999.98px) {' );
$mob = substr( $css, $i, 1400 );
preg_match( '/\.site-header \.wrap \{[^}]*padding-top: (\d+)px/', $mob, $mp );
$pad = isset( $mp[1] ) ? (int) $mp[1] : -1;
// Uniquement les deux vraies cibles tactiles, pas les barres decoratives du burger.
$tap = array();
foreach ( array( '.header-call', '.js .nav-toggle' ) as $sel ) {
	if ( preg_match( '/' . preg_quote( $sel, '/' ) . ' \{([^}]*)\}/', $mob, $m )
		&& preg_match_all( '/(?:width|height|min-height): (\d+)px/', $m[1], $d ) ) {
		$tap = array_merge( $tap, array_map( 'intval', $d[1] ) );
	}
}
// « Appeler » doit etre du meme bleu partout : en-tete et barre fixe du bas.
$bleu = array();
foreach ( array( '.btn--call', '.mobile-callbar .cb-call' ) as $sel ) {
	if ( preg_match( '/(?:^|\n)' . preg_quote( $sel, '/' ) . ' \{([^}]*)\}/', $css, $m ) ) {
		$bleu[ $sel ] = preg_match( '/background: var\(--accent-aa\)/', $m[1] ) ? 'accent-aa' : trim( $m[1] );
	}
}
$checks['bleu d\'appel unifie (--accent-aa) sur en-tete + barre du bas'] =
	2 === count( $bleu ) && array( 'accent-aa' ) === array_values( array_unique( $bleu ) );

/* Barre d'appel : « Devis gratuit » doit tenir sans grandir le bloc.
   Largeur estimee = libelles (avance moyenne ~0,55em en gras) + icones + gaps + paddings. */
preg_match( '/\.mobile-callbar a \{([^}]*)\}/', $css, $cb );
preg_match( '/\.mobile-callbar \.ic \{([^}]*)\}/', $css, $ci );
$decl = $cb[1] ?? '';
$fs   = preg_match( '/font-size: ([\d.]+)rem/', $decl, $m ) ? (float) $m[1] * 16 : 0;
$gap  = preg_match( '/gap: (\d+)px/', $decl, $m ) ? (int) $m[1] : 0;
$padx = preg_match( '/padding: \d+px (\d+)px/', $decl, $m ) ? (int) $m[1] : 0;
$icw  = preg_match( '/width: (\d+)px/', $ci[1] ?? '', $m ) ? (int) $m[1] : 0;
$chars = strlen( 'Appeler' ) + strlen( 'WhatsApp' ) + strlen( 'Devis gratuit' );
$larg  = $chars * $fs * 0.55 + 3 * ( $icw + $gap + 2 * $padx );

$checks['libelle « Devis gratuit » dans la barre d\'appel'] =
	strpos( $body, 'Devis gratuit</a>' ) !== false;
$checks['barre d\'appel : hauteur inchangee (56px, padding vertical 15px)'] =
	preg_match( '/min-height: 56px/', $decl ) && preg_match( '/padding: 15px /', $decl );
$checks['barre d\'appel : nowrap (aucun retour a la ligne possible)'] =
	preg_match( '/white-space: nowrap/', $decl ) === 1;
$checks[ sprintf( 'barre d\'appel : ~%dpx de large, tient sur un ecran de 360px', round( $larg ) ) ] =
	$larg > 0 && $larg < 360;

$checks['bouton du pied de page : bleu classique a plat (pas de halo)'] =
	preg_match( '/\.site-footer \.btn--primary \{[^}]*box-shadow: none/', $css ) === 1;

$checks['cibles tactiles mobiles >= 44px'] = count( $tap ) >= 3 && min( $tap ) >= 44;

/* Bulles du hero : les deux lignes doivent tenir sur un telephone sans passer a la ligne.
   On refait le calcul de la CSS avec de vraies chasses de caracteres. Open Sans n'existe
   qu'en woff2 dans le theme (illisible sans brotli), on mesure donc en Arial Gras, marge
   x1,05 comprise. Chaque colonne vaut sa plus longue bulle. */
$arial = 'C:/Windows/Fonts/arialbd.ttf';
$chips_css = substr( $css, strpos( $css, '.trust-chips { gap: 8px 6px; }' ) ?: 0, 400 );
if ( is_file( $arial ) && preg_match( '/calc\(\(100vw - (\d+)px\) \/ ([\d.]+)\)/', $chips_css, $fz ) ) {
	$em = function ( $t ) use ( $arial ) {
		$b = imagettfbbox( 100, 0, $arial, $t );
		$z = imagettfbbox( 100, 0, $arial, '0000000000' );   // 10 chiffres Arial = 5,56em : etalonnage
		return ( $b[2] - $b[0] ) / ( ( $z[2] - $z[0] ) / 5.56 );
	};
	preg_match( '/\.chip \{[^}]*gap: ([\d.]+)em; padding: [\d.]+em ([\d.]+)em/', $chips_css, $cp );
	preg_match( '/\.chip \.ic \{ width: ([\d.]+)em/', $chips_css, $ci );
	$texte  = 1.05 * ( max( $em( 'Diplômé RNCP' ), $em( 'Devis gratuit' ) ) + max( $em( 'Devis signé avant travaux' ), $em( 'Facture conforme assurance' ) ) );
	$besoin = $texte + 2 * ( 2 * (float) $cp[2] + (float) $ci[1] + (float) $cp[1] );
	$px     = function ( $w ) use ( $fz ) { return min( 14.4, ( $w - (int) $fz[1] ) / (float) $fz[2] ); };
	$checks[ sprintf( 'bulles : 2 lignes sans retour sur telephone (%.1fem requis <= %sem dans la CSS ; texte %.1fpx a 360, %.1fpx a 375, %.1fpx a 390)',
		$besoin, $fz[2], $px( 360 ), $px( 375 ), $px( 390 ) ) ] = $besoin <= (float) $fz[2] && $px( 360 ) >= 11;
} else {
	$checks['bulles : formule de taille telephone presente (mesure impossible ici)'] = isset( $fz[2] );
}

/* Hauteur totale du chrome collant sur telephone. C'est CE chiffre qui compte pour le
   client, pas la seule rangee de navigation : les deux barres collent ensemble en haut
   de l'ecran. Reference : 106px a l'origine (bandeau 36px + en-tete 70px). */
$tel  = strpos( $css, '@media (max-width: 560px) {' );
$ph   = substr( $css, $tel, 1200 );
$rpad = preg_match( '/\.rating-bar \.wrap \{[^}]*padding-top: (\d+)px/', $ph, $m ) ? (int) $m[1] : -1;
$bpad = preg_match( '/\.rating-badge \{[^}]*padding: (\d+)px/', $ph, $m ) ? (int) $m[1] : -1;
$blog = preg_match( '/\.rating-badge \.g-logo \{[^}]*height: (\d+)px/', $ph, $m ) ? (int) $m[1] : -1;
$badge   = $bpad * 2 + $blog + 2;   // + bordure 1px haut/bas
$etagere = $rpad * 2 + $badge + 1;  // le badge est seul sur l'etagere ; + bordure basse

/* .header-panel fait flex-basis:100% : il forme toujours une 2e ligne de flex, haute de
   0 quand le menu est ferme, mais le row-gap, lui, compte quand meme. La formule
   l'ignorait et sous-estimait l'en-tete d'autant. On le lit, on l'ajoute. */
$hrow = preg_match( '/\.site-header \.wrap \{[^}]*row-gap: (\d+)px/', $mob, $m ) ? (int) $m[1]
      : ( preg_match( '/\.site-header \.wrap \{[^}]*[^-]gap: (\d+)px/', $mob, $m ) ? (int) $m[1] : 0 );
$entete  = 2 * $pad + 44 + $hrow;   // padding + plus grand controle + gouttiere de ligne

$checks['en-tete equilibre : pas de row-gap sous la ligne du logo'] = 0 === $hrow;

/* Deux chiffres, parce que le client voit deux choses differentes : l'accueil n'a plus
   que la navigation, les autres pages gardent la navigation + l'etagere. */
$chrome_accueil = $entete;
$chrome_pages   = $entete + $etagere;

$soc_footer = preg_match( '/\.site-footer \.social-follow a \{[^}]*height: (\d+)px/', $css, $m ) ? (int) $m[1] : -1;
$checks['reseaux du pied de page : cible tactile 44px pleine'] = $soc_footer >= 44;
$checks[ sprintf( 'chrome collant telephone, accueil : %dpx (nav seule, etagere retiree)',
	$chrome_accueil ) ] = $chrome_accueil > 0 && $chrome_accueil < 106;
$checks[ sprintf( 'chrome collant telephone, autres pages : %dpx (nav %d + etagere %d), sous les 106px d\'origine',
	$chrome_pages, $entete, $etagere ) ] = $chrome_pages > 0 && $chrome_pages < 106;

/* ------------------------------------------------------------------------------
   Ligne de flottaison sur telephone. Maquette client du 16/09 : titre, note, galerie
   d'avis ET accroche visibles a l'arrivee, sans defiler. On mesure sur le cas le plus dur, un
   iPhone SE (375x667) sous Safari : ~553px reellement visibles, barre d'adresse affichee.
   Le hero centre son contenu, donc ce qui compte c'est que le CONTENU tienne dans la
   bande laissee libre par l'en-tete collant et la barre d'appel fixe.
   Les hauteurs de texte sont estimees (largeur de glyphe ~0,52em en titre, ~0,50em en
   courant) : l'ordre de grandeur suffit a attraper une regression, pas le pixel exact. */
$ecran_h  = 553;                       // hauteur visible iPhone SE / Safari
$ecran_w  = 375;
$colonne  = $ecran_w - 2 * 20;         // .wrap : 20px de padding de chaque cote
$wrap_pad = 28;                        // .hero .wrap : clamp(28px, 4vw, 48px) au plancher
$gap      = 22;                        // .hero__lead : clamp(22px, 4.5vw, 32px) au plancher

$lignes = function ( $texte, $px, $em ) use ( $colonne ) {
	return max( 1, (int) ceil( mb_strlen( $texte ) * $px * $em / $colonne ) );
};
// H1 : 1.5rem = 24px de plancher (6.4vw vaut aussi 24px pile a 375px).
// Le <br> coupe le titre en deux blocs qui s'habillent chacun de leur cote.
$h1_px  = 24;
$h1_h   = ( $lignes( "Serrurier d'urgence au Kremlin-Bicêtre", $h1_px, .52 )
          + $lignes( 'Dépannage 24h/24 et 7j/7', $h1_px, .52 ) ) * $h1_px * 1.15;
$bdg_h  = $badge;                      // padding 4px x2 + logo 22px + bordures, sans marge
// Accroche : 1.04rem = 17.7px, interligne 1.55. Plus aucune marge : c'est le gap qui espace.
$sub_txt = 'Artisan serrurier déclaré et assuré. Disponible 24h/24 et 7J/7. Un devis annoncé avant intervention, aucun surcoût caché.';
/* 1.38.1 : « 24h/24 et 7J/7 » passe en gras a 1.12em. Le modele compte des
   caracteres a taille unique : ces 14 caracteres 12% plus larges valent donc
   ~2 caracteres de plus, ajoutes ici pour ne pas sous-estimer la hauteur. */
$sub_txt .= '..';
$sub_px  = 17.7;
$sub_h   = $lignes( $sub_txt, $sub_px, .50 ) * $sub_px * 1.55;
/* Galerie d'avis (maquette 16/09), lue dans la CSS : padding 11px x2 + avatar 32px
   + etoiles 14px et leurs marges 7+5 + 3 lignes de texte a .84rem x 1.38. */
$gal_h   = ( preg_match( '/\.hero-review__text \{[^}]*-webkit-line-clamp: (\d+)/', $css, $m ) ? (int) $m[1] : 99 )
         * 16 * .84 * 1.38 + 2 * 11 + 32 + 14 + 7 + 5;
/* $blocs = les 4 elements seuls (titre, note, galerie, accroche). Sur telephone c'est
   `space-evenly` qui les espace (gap: 0), donc les ecarts ne sont plus une constante
   mais le reste de la division : ils se deduisent de la bande, ecran par ecran, dans la
   boucle plus bas. */
$blocs   = (int) round( $h1_h + $bdg_h + $sub_h + $gal_h );
/* space-evenly : 5 parts d'air. On en exige au moins 8px chacune sur le plus petit
   ecran ; en dessous le bloc serait colle et deborderait sur la vraie page. */
$air_min = 8;
$contenu = $blocs + 5 * $air_min;
/* Budget reel : la bande visible MOINS le padding haut du hero, puisque le contenu
   commence sous ce padding. L'oublier surestimait la place disponible de 28px. */
$bande   = $ecran_h - $entete - 64 - $wrap_pad;

/* La bande ne doit PAS etre plafonnee : voir le commentaire du meme nom dans style.css.
   On lit quand meme un eventuel plafond pour le rejouer dans le modele plus bas. */
preg_match( '/--hero-band: ([^;]+);/', $css, $m_band );
$expr_band = isset( $m_band[1] ) ? trim( $m_band[1] ) : '';
$plafond   = preg_match( '/min\(.*?, *(\d+)px *\)/', $expr_band, $m_cap ) ? (int) $m_cap[1] : PHP_INT_MAX;

$checks['hero telephone : hauteur calee sur la bande visible (svh, pas vh)'] =
	$expr_band === 'calc(100svh - 52px - 64px - env(safe-area-inset-bottom, 0px))'
	&& preg_match( '/\.hero--tall \{[^}]*min-height: var\(--hero-band\)/s', $css ) === 1;
$checks[ sprintf(
	'titre + note + galerie + accroche visibles sans defiler sur iPhone SE : %dpx (+5x%dpx d\'air) dans %dpx utiles (ecran %d - nav %d - barre 64 - marge %d)',
	$blocs, $air_min, $bande, $ecran_h, $entete, $wrap_pad
) ] = $contenu > 0 && $contenu <= $bande;

/* Les puces, elles, doivent rester SOUS la ligne de flottaison. C'est .hero__lead qui
   le garantit : il occupe a lui seul toute la bande visible, donc ce qui le suit
   commence au ras de la barre d'appel. On verifie la structure ET le calcul. */
$checks['le haut du hero est groupe dans .hero__lead, les puces apres'] =
	strpos( $body, 'class="hero__lead"' ) !== false
	&& strpos( $body, 'class="hero__lead"' ) < strpos( $body, '<h1>' )
	&& strpos( $body, 'class="hero__sub"' ) < strpos( $body, 'class="trust-chips"' );
$checks['.hero__lead occupe toute la bande visible'] =
	preg_match( '/\.hero__lead \{ justify-content: space-evenly; gap: 0;\s*min-height: calc\(var\(--hero-band\) - 28px\); \}/', $css ) === 1;

/* Deux cadrages de la photo, choisis par media query. Ce qu'il faut verifier n'est pas
   la presence des regles mais le RESULTAT : dans chaque boite, `cover` doit REDUIRE
   l'image (echelle <= 1) et non l'agrandir. C'est tout le probleme signale le 07/09 :
   une source de 455px de haut dans une boite de 900px etait forcement grossie x1,9.
   La bascule CSS est verifiee en meme temps, sinon les deux fichiers seraient corrects
   mais toujours servis au mauvais endroit. */
$cadrages = array(
	// fichier, orientation attendue, puis les boites reelles (largeur x hauteur du hero)
	array( 'hero-phone.jpg', 'portrait', array( 'iPhone 14' => array( 390, 850 ), 'Pro Max' => array( 430, 950 ) ) ),
	array( 'faq-wide.jpg', 'paysage',  array( '1440' => array( 1440, 760 ), '1920' => array( 1920, 940 ), '2560' => array( 2560, 1300 ) ) ),
);
$photo_ko = array();
$photo_ok = array();
/* Plafond a 1,5 et non a 1. Le fichier bureau livre fait 1774px de large : il reduit
   jusqu'a 1920 mais grossit x1,47 sur un ecran 2560. C'est assume et documente plutot
   que masque -- un export en 2560 de large l'annulerait. Sur telephone on est a x0,6. */
$plafond_zoom = 1.5;
foreach ( $cadrages as $c ) {
	list( $fichier, $sens, $boites ) = $c;
	$dim = @getimagesize( __DIR__ . '/mld-serrurerie/assets/img/' . $fichier );
	if ( ! $dim ) { $photo_ko[] = "$fichier introuvable"; continue; }
	$ratio = $dim[0] / $dim[1];
	if ( ( 'portrait' === $sens ) !== ( $ratio < 1 ) ) {
		$photo_ko[] = sprintf( '%s devrait etre en %s (ratio %.2f)', $fichier, $sens, $ratio );
	}
	$zooms = array();
	foreach ( $boites as $nom => $b ) {
		$ech = max( $b[0] / $dim[0], $b[1] / $dim[1] );   // facteur applique par `cover`
		$zooms[] = sprintf( '%s x%.2f', $nom, $ech );
		if ( $ech > $plafond_zoom ) {
			$photo_ko[] = sprintf( '%s sur %s : x%.2f', $fichier, $nom, $ech );
		}
	}
	$photo_ok[] = sprintf( '%s %dx%d [%s]', $fichier, $dim[0], $dim[1], implode( ' ', $zooms ) );
}
$bascule = preg_match( '~\.hero--person \{ --img: var\(--img-tall\); \}~', $css ) === 1
	&& preg_match( '~@media \(min-width: 1000px\) \{ \.hero--person \{ --img: var\(--img-wide\); \} \}~', $css ) === 1;
if ( ! $bascule ) $photo_ko[] = 'bascule CSS portrait/paysage absente';
$checks[ sprintf( 'photo du hero : echelle sous le plafond de x%.1f -- %s',
	$plafond_zoom, implode( ', ', $photo_ok ) ) ] = ! $photo_ko;

/* Le prechargement LCP doit suivre la meme bascule que la CSS : sans `media`, le
   navigateur telecharge les deux fichiers, dont un inutile, sur la page la plus vue.
   Le preview ne rend pas wp_head, donc on lit la SOURCE : c'est la seule chose
   observable ici, et l'affirmer sur le preview donnerait un test toujours faux. */
$fn = file_get_contents( $THEME . '/functions.php' );
$checks['prechargement LCP : une image par largeur (media sur chaque lien)'] =
	preg_match( "~'hero-phone\.jpg'\s*=>\s*'\(max-width: 999\.98px\)'~", $fn ) === 1
	&& preg_match( "~'faq-wide\.jpg'\s*=>\s*'\(min-width: 1000px\)'~", $fn ) === 1
	&& strpos( $fn, 'media="\' . esc_attr( $media ) . \'"' ) !== false;

/* Point 4 du cahier des charges client : a l'arrivee on voit le bloc d'appel ET RIEN DE
   PLUS, les puces passent sous la ligne de flottaison. La garantie est structurelle, elle
   doit donc tenir sur TOUS les telephones. Ne la mesurer que sur l'iPhone SE ne suffit
   pas : c'est ce trou qui a laisse passer le plafond de 1.35.0, sans effet a 553px de
   haut mais qui faisait remonter les puces dans le premier ecran des 588px. */
$ecrans = array( 'iPhone SE' => 553, 'iPhone 13 mini' => 629, 'iPhone 15' => 705, '15 Pro Max' => 782 );
$ko     = array();
$airs   = array();
foreach ( $ecrans as $nom => $h ) {
	$b     = $h - $entete - 64 - $wrap_pad;                        // bande libre
	$lead  = min( $b, $plafond - $wrap_pad );                      // un plafond raccourcit le lead
	$lead  = max( $lead, $blocs );                                 // le texte ne se comprime pas
	/* space-evenly : 4 elements, donc 5 parts egales -- au-dessus du titre, entre chacun,
	   sous l'accroche. C'est la meme valeur partout, c'est tout l'interet. */
	$part  = (int) round( ( $lead - $blocs ) / 5 );
	$airs[ $nom ] = $part;
	$bas    = $entete + $wrap_pad + 4 * $part + $blocs;            // bas de l'accroche
	$puces  = $entete + $wrap_pad + $lead + 20;                    // + margin-top des puces
	if ( $bas > $h - 64 ) {
		$ko[] = sprintf( '%s : accroche %dpx sous la ligne', $nom, $bas - ( $h - 64 ) );
	}
	if ( $puces < $h - 64 ) {
		$ko[] = sprintf( '%s : puces %dpx trop haut', $nom, $h - 64 - $puces );
	}
}
$checks[ sprintf( 'accroche au-dessus / puces en dessous sur %d formats (%s)%s',
	count( $ecrans ), implode( ', ', array_keys( $ecrans ) ),
	$ko ? ' -> ' . implode( ' | ', $ko ) : '' ) ] = ! $ko;

/* Avec space-evenly ce pas unique vaut a la fois le vide au-dessus du titre, chaque
   ecart interne et le vide sous le bouton : plus rien n'est disproportionne. Avant, le
   vide des extremites valait ~200px contre 30px entre les elements. */
$pire = max( $airs );
$checks[ sprintf( 'ecart unique (au-dessus du titre = entre chaque bloc = sous l\'accroche) : %s',
	implode( ', ', array_map(
		function ( $n, $a ) { return "$n $a" . 'px'; },
		array_keys( $airs ), $airs ) ) ) ] = $pire <= 90;

/* --- Page Services -------------------------------------------------------------
   Elle a son propre apercu depuis 1.37.1 ; sans controle, une erreur y passerait
   inapercue puisque tous les tests ci-dessus lisent l'accueil. On verifie le minimum :
   que la page est complete, et que la liste des prestations detaillees est bien celle
   attendue -- c'est elle que le client fait evoluer d'une revue a l'autre. */
$prestations = array(
	'Ouverture de porte', 'Ouverture de porte blindée', 'Ouverture de serrure blindée',
	'Blindage de porte', 'Dépannage serrurerie', 'Changement de serrure',
	'Ouverture de boîte aux lettres', 'Dépannages et interventions sur volets roulants',
	'Dépannages et interventions sur du vitrage',
	"Dépannages et interventions pour le contrôle d'accès",
	'Entretien et pose de ferme-porte', 'Dépannage et rideaux métalliques',
);
$manque = array();
foreach ( $prestations as $t ) {
	if ( strpos( $html_services, '<h3>' . esc_html( $t ) . '</h3>' ) === false ) $manque[] = $t;
}
$checks['page Services : document complet, sans PHP restant ni asset non inline'] =
	strpos( $html_services, '<?php' ) === false
	&& strpos( $html_services, '__THEME__' ) === false
	&& substr( rtrim( $html_services ), -7 ) === '</html>';
/* 1.9 : chaque carte de l'accueil pointe vers un bloc de /services/. Les deux listes sont
   deux tableaux PHP independants (c'est ainsi que les rideaux avaient manque en 1.38.4) :
   on verifie que chaque ancre de l'accueil a son id, et l'inverse. */
preg_match_all( '~<a class="card__link" href="https://mld-serrurerie\.fr/services/#([a-z-]+)">~', $html, $m_anc );
preg_match_all( '~<article class="service-detail reveal" id="([a-z-]+)"~', $html_services, $m_ids );
$orphelines = array_merge( array_diff( $m_anc[1], $m_ids[1] ), array_diff( $m_ids[1], $m_anc[1] ) );
$checks[ sprintf( 'cartes de l\'accueil -> /services/#ancre : %d liens, %d id, tous apparies%s',
	count( $m_anc[1] ), count( $m_ids[1] ), $orphelines ? ' -> orphelins ' . implode( ', ', $orphelines ) : '' ) ] =
	12 === count( $m_anc[1] ) && 12 === count( array_unique( $m_ids[1] ) ) && ! $orphelines
	&& preg_match( '/\.card__link::before \{[^}]*position: absolute; inset: 0/', $css ) === 1
	&& preg_match( '/\.service-detail, #formulaire \{ scroll-margin-top: \d+px; \}/', $css ) === 1;

/* 1.8 : l'espace titre FAQ -> questions doit valoir celui de l'exemple client, bouton
   « Demander un devis » -> « Prise de contact » : gap de .steps + padding haut de .step.
   Depuis le 18/09 le titre n'est plus sous la carte photo mais au-dessus des questions :
   l'ecart vit donc sur la rangee de .faq-split__grid, plus sur le gap de l'<aside>. */
$px_de = function ( $re ) use ( $css ) { return preg_match( $re, $css, $m ) ? (int) $m[1] : -1; };
$ecart_steps = $px_de( '/\.steps \{[^}]*gap: (\d+)px/' ) + $px_de( '/\.step \{[^}]*padding: (\d+)px/' );
$ecart_faq   = $px_de( '/\.faq-split__grid \{[^}]*gap: (\d+)px/' ) + $px_de( '/\.faq-split__intro \{ padding: (\d+)(?:px)?[ ;]/' );   // `0` s'ecrit sans unite
$checks[ sprintf( 'FAQ : espace titre -> questions = espace entre blocs de la methode (%dpx = %dpx)', $ecart_faq, $ecart_steps ) ] =
	$ecart_steps > 0 && $ecart_faq === $ecart_steps;

/* 1.10 : le balisage FAQPage (functions.php) doit dire mot pour mot ce que la page affiche,
   sinon Google le considere comme trompeur. On compare chaque reponse a son <p> visible. */
preg_match_all( '~<summary><h3>.*?</h3></summary>\s*<p>(.*?)</p>~s', $body, $m_rep );
preg_match_all( "~'@type' => 'Answer', 'text' => \"(.*?)\" \)~", $fn_src_faq = file_get_contents( $THEME . '/functions.php' ), $m_sch );
$visibles = array_map( function ( $t ) { return str_replace( "\u{a0}", ' ', html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) ); }, $m_rep[1] );
$checks[ sprintf( 'FAQPage (schema) = reponses visibles, mot pour mot (%d/%d)', count( array_intersect( $visibles, $m_sch[1] ) ), count( $visibles ) ) ] =
	5 === count( $visibles ) && $visibles === $m_sch[1];

$checks[ sprintf( 'page Services : les %d prestations detaillees sont rendues, dans le bon ordre%s',
	count( $prestations ), $manque ? ' -> manque ' . implode( ', ', $manque ) : '' ) ] =
	! $manque
	&& strpos( $html_services, 'Entretien et pose de ferme-porte' )
	   < strpos( $html_services, 'Dépannage et rideaux métalliques' );
/* L'icone doit exister : `mld_icon()` rend une chaine VIDE pour un nom inconnu, donc une
   faute de frappe sur la cle ne casse rien et laisse juste un bloc sans pictogramme. */
$checks['page Services : chaque prestation a bien son icone (aucune cle inconnue)'] =
	substr_count( $html_services, 'class="sd-icon"><svg' ) === count( $prestations );

/* --- Page Tarifs ---------------------------------------------------------------
   La grille tarifaire est le contenu a plus forte valeur commerciale du site et celui
   que le client revise le plus souvent. On controle donc que TOUS ses prix arrivent
   dans la page : une faute de cle dans le tableau de donnees ferait disparaitre une
   ligne en silence, sans casser ni le PHP ni la mise en page. */
$prix = array(
	'45,00 €', '75,00 €', '110,00 €', '90,00 €', '100,00 €', '170,00 €', '190,00 €',
	'260,00 €', '49,99 €', '69,99 €', '379,00 €', '284,00 €', '1 076,00 €', '1 066,00 €',
	'1 440,50 €',
);
$prix_absents = array();
foreach ( $prix as $v ) {
	if ( strpos( $html_tarifs, '<td>' . esc_html( $v ) . '</td>' ) === false ) $prix_absents[] = $v;
}
$checks['page Tarifs : document complet, sans PHP restant ni asset non inline'] =
	strpos( $html_tarifs, '<?php' ) === false
	&& strpos( $html_tarifs, '__THEME__' ) === false
	&& substr( rtrim( $html_tarifs ), -7 ) === '</html>';
$checks[ sprintf( 'page Tarifs : les %d prix de la maquette sont rendus%s', count( $prix ),
	$prix_absents ? ' -> manque ' . implode( ', ', $prix_absents ) : '' ) ] = ! $prix_absents;
/* 4 tableaux, 22 lignes de prix, 3 mentions « Sur devis ». Un compte fige plutot qu'un
   « au moins un » : c'est la seule facon de voir qu'une ligne a saute. */
$checks[ sprintf( 'page Tarifs : 4 tableaux / 22 lignes / 4 « Sur devis » (rendu : %d / %d / %d)',
	substr_count( $html_tarifs, 'class="price-table"' ),
	substr_count( $html_tarifs, 'class="price-table__ic"' ),
	substr_count( $html_tarifs, '<td>Sur devis</td>' ) ) ] =
	substr_count( $html_tarifs, 'class="price-table"' ) === 4
	&& substr_count( $html_tarifs, 'class="price-table__ic"' ) === 22
	&& substr_count( $html_tarifs, '<td>Sur devis</td>' ) === 4;
/* Les deux encarts d'en-tete et le rappel de contact : ce sont des elements que le
   client a explicitement demandes, pas de la decoration. */
$checks['page Tarifs : encarts Ile-de-France + majorations, et rappel telephone/WhatsApp'] =
	strpos( $html_tarifs, 'Disponible sur toute' ) !== false
	&& strpos( $html_tarifs, '75 &middot; 77' ) !== false
	&& strpos( $html_tarifs, '+50' ) !== false && strpos( $html_tarifs, '+100' ) !== false
	&& strpos( $html_tarifs, 'tarifs__outro' ) !== false
	&& strpos( $html_tarifs, 'wa.me/33667880636' ) !== false;

/* --- Cahier client, sections 2 a 4 : heros de Tarifs, Contact, Services -----------
   Les trois heros suivent le meme gabarit. On verifie pour chacun le texte exact, l'ordre
   chapeau -> H1 -> accroche -> bouton -> note, la cible du bouton, et qu'aucune etagere
   d'avis ne double la note juste au-dessus. */
$hero_ok = function ( $page, $chapeau, $h1, $sub, $href, $bouton ) {
	$h   = substr( $page, strpos( $page, '</style>' ) );
	$sec = substr( $h, strpos( $h, '<section class="hero' ), strpos( $h, '</section>', strpos( $h, '<section class="hero' ) ) - strpos( $h, '<section class="hero' ) );
	$pos = array(
		strpos( $sec, '<span class="hero__dot"></span> ' . $chapeau . '</p>' ),
		strpos( $sec, '<h1>' . $h1 . '</h1>' ),
		strpos( $sec, '<p class="hero__sub">' . $sub . '</p>' ),
		strpos( $sec, '<a class="btn btn--primary btn--lg" href="' . $href . '">' ),
		strpos( $sec, 'class="rating-badge"' ),
	);
	return ! in_array( false, $pos, true ) && $pos === array_values( array_unique( $pos ) ) && $pos == ( function ( $p ) { sort( $p ); return $p; } )( $pos )
		&& strpos( $sec, $bouton ) !== false
		&& 1 === substr_count( $h, '<a class="rating-badge' )       // la note une seule fois sur la page (pas ses __body/__num)
		&& strpos( $h, 'class="rating-bar"' ) === false;           // pas d'etagere au-dessus
};
$checks['2.1 titre de la page Tarifs'] =
	strpos( $html_tarifs, '<title>Tarifs serrurier Kremlin-Bicêtre - ouverture de porte dès 90 € | MLD</title>' ) !== false;
$checks['2.2 hero Tarifs : chapeau, H1, accroche, « Demander un devis gratuit » -> /contact/#formulaire, note'] =
	$hero_ok( $html_tarifs, 'Tarifs', "Tarifs d'un serrurier au Kremlin-Bicêtre",
		'Ouverture de porte dès 90&nbsp;€. Le prix est annoncé et le devis signé avant intervention&nbsp;: vous ne payez que ce que vous avez accepté.',
		'https://mld-serrurerie.fr/contact/#formulaire', 'Demander un devis gratuit' )
	// ... et la cible existe bien sur la page Contact.
	&& strpos( $html_contact, '<form id="formulaire" class="contact-form' ) !== false;
$checks['2.3 plus de « devis gratuit a partir de 1 € » sur la page Tarifs'] =
	! preg_match( '/partir de 1(&nbsp;| )€/', $html_tarifs );
$checks['2.4 wording Tarifs au « je » (J\'applique, Mes tarifs, Appelez-moi), plus de nous/nos dans <main>'] =
	strpos( $html_tarifs, "<p class=\"lead\">J'applique une politique tarifaire claire, honnête et sans surprise, conforme aux bonnes pratiques du secteur. Chaque intervention fait l'objet d'un diagnostic préalable afin de vous communiquer <strong>un prix précis avant tout déplacement</strong>.</p>" ) !== false
	&& strpos( $html_tarifs, "<p>Mes tarifs peuvent varier selon le type de porte, le niveau de sécurité, la complexité de l'intervention ainsi que le créneau horaire choisi (jour, soir, nuit, week-end).</p>" ) !== false
	&& strpos( $html_tarifs, 'Appelez-moi</a>' ) !== false
	&& 0 === preg_match_all( '/\b(?:nous|nos|notre)\b/i', strip_tags( substr( $html_tarifs, strpos( $html_tarifs, '<main' ), strpos( $html_tarifs, '</main>' ) - strpos( $html_tarifs, '<main' ) ) ) );
$checks['2.5 « Tarifs d\'intervention » tout en noir'] =
	strpos( $html_tarifs, "<h2>Tarifs d'intervention</h2>" ) !== false
	&& preg_match( '/\.tarifs__main h2 \{[^}]*color: var\(--ink\)/', $css ) === 1;
// 2.6 : la regle de marge doit etre au moins aussi specifique que `.tarifs__main > p`.
$checks['2.6 espace entre les tableaux et l\'encart « Pour toute autre demande » (24px, plus ecrase)'] =
	preg_match( '/\.tarifs__main > \.tarifs__outro \{ margin: 24px 0 0;/', $css ) === 1
	&& preg_match( '/(?:^|\n)\.tarifs__outro \{/', $css ) === 0;
$checks['3.1 hero Contact : chapeau, H1, accroche, « Appeler le 06 67 88 06 36 » -> tel:, note'] =
	$hero_ok( $html_contact, 'Contact', 'Contacter votre serrurier au Kremlin-Bicêtre',
		'Disponible 24h/24 et 7j/7, y compris la nuit et les jours fériés. Devis gratuit avant toute intervention.',
		'tel:+33667880636', 'Appeler le 06 67 88 06 36' )
	&& strpos( $html_contact, 'class="contact-lines"' ) === strrpos( $html_contact, 'class="contact-lines"' );   // plus que celle du pied de page
preg_match_all( '~<h([1-3])[^>]*>(.*?)</h\1>~s', substr( $html_contact, strpos( $html_contact, '<main' ), strpos( $html_contact, '</main>' ) - strpos( $html_contact, '<main' ) ), $m_hn );
$checks[ '3.2 Contact : H1 -> H2 -> H3 Téléphone, E-mail, Horaires, Zone d\'intervention (' . implode( ' / ', array_map( function ( $n, $t ) { return "H$n " . html_entity_decode( strip_tags( $t ), ENT_QUOTES ); }, $m_hn[1], $m_hn[2] ) ) . ')' ] =
	$m_hn[1] === array( '1', '2', '3', '3', '3', '3' )
	&& array_map( function ( $t ) { return html_entity_decode( $t, ENT_QUOTES ); }, $m_hn[2] ) === array(
		'Contacter votre serrurier au Kremlin-Bicêtre', 'Contacter votre serrurier au Kremlin-Bicêtre',
		'Téléphone', 'E-mail', 'Horaires', "Zone d'intervention" );
$checks['4.1 hero Services : chapeau, H1, accroche, « Voir mes tarifs » -> /tarifs/, note'] =
	$hero_ok( $html_services, 'Mes services', 'Mes services de serrurerie au Kremlin-Bicêtre',
		"Du dépannage en urgence à l'installation&nbsp;: ouverture de porte, serrure, blindage, volets roulants.",
		'https://mld-serrurerie.fr/tarifs/', 'Voir mes tarifs' )
	&& strpos( $css, 'hero-split' ) === false && strpos( $css, 'hero--split' ) === false;   // l'ancien gabarit est parti avec son CSS
// Les photos de fond de ces heros sont des background CSS : leur prechargement LCP doit
// couvrir Services, dont la photo etait avant une <img fetchpriority="high">.
$checks['prechargement LCP des heros : Services (cta.webp), Tarifs et Contact (hero.jpg)'] =
	strpos( $functions_php, "is_page( array( 'services', 'tarifs', 'contact' ) )" ) !== false
	&& strpos( $functions_php, "( is_page( 'services' ) ? 'cta.webp' : 'hero.jpg' )" ) !== false;

/* --- Cahier client, sections 4.2 a 9.4 ----------------------------------------- */
$main_de = function ( $page ) { $a = strpos( $page, '<main' ); return substr( $page, $a, strpos( $page, '</main>' ) - $a ); };

// 4.2 / 4.4 / 4.5 : page Services.
$checks['4.2 Services : H2 « Mes prestations... », la ligne « Transparence tarifaire totale » retiree des 12 blocs'] =
	strpos( $html_services, '<h2>Mes prestations de serrurerie principales</h2>' ) !== false
	&& 0 === substr_count( $html_services, '<li><strong>Transparence tarifaire totale' )
	&& 1 === substr_count( $main_de( $html_services ), 'Transparence tarifaire totale' );   // ne reste que dans le bloc 4.3
$checks['4.4 / 4.5 Services : « dès mon premier passage », ferme-porte sans « intervention par un artisan diplômé RNCP »'] =
	strpos( $html_services, 'dès mon premier passage.' ) !== false
	&& strpos( $html_services, 'conforme et durable.</p>' ) !== false
	&& strpos( $html_services, 'intervention par un artisan diplômé RNCP' ) === false
	&& 0 === preg_match_all( '/\b(?:nous|nos|notre)\b/i', strip_tags( $main_de( $html_services ) ) );

// 4.3 : bloc de reassurance, 4 elements dans l'ordre, chacun avec une icone reelle.
$rass = array(
	array( 'Transparence tarifaire totale', 'Devis clair et détaillé, validé avec vous avant le début de mes interventions.' ),
	array( 'Votre serrure préservée', "J'ouvre et je débloque en préservant votre serrure et votre bloc-porte existants." ),
	array( 'Intervention en moins de 20 minutes', 'Sur le Kremlin-Bicêtre et le Val-de-Marne, de jour comme de nuit, jours fériés inclus.' ),
	array( 'Artisan diplômé RNCP', 'Un professionnel déclaré et assuré, avec des équipements certifiés A2P.' ),
);
$pos_r = array();
foreach ( $rass as $r ) $pos_r[] = strpos( $html_services, '<h3>' . esc_html( $r[0] ) . '</h3>' . "\n\t\t\t\t\t\t<p>" . esc_html( $r[1] ) . '</p>' );
$checks['4.3 Services : bloc de reassurance 2x2 (facture, cadenas, chronometre, diplome), avant l\'appel a l\'action'] =
	! in_array( false, $pos_r, true ) && $pos_r === ( function ( $p ) { sort( $p ); return $p; } )( $pos_r )
	&& 4 === substr_count( $html_services, '<span class="reassurance__ic"><svg class="ic"' )
	&& '' !== mld_icon( 'timer' ) && '' !== mld_icon( 'diploma' )
	&& strpos( $html_services, 'class="reassurance"' ) < strpos( $html_services, 'class="cta-band' )
	&& preg_match( '/@media \(min-width: 640px\) \{ \.reassurance \{ grid-template-columns: 1fr 1fr;/', $css ) === 1;

/* 5.1 a 5.4 : on rejoue les vrais filtres Yoast du theme, page par page, avec les valeurs
   que Yoast leur passe aujourd'hui (le gabarit « Accueil - MLD Serrurerie », pas de
   description, type « article »). og:title et twitter:title doivent valoir le <title>. */
$seo_ko = array();
foreach ( array( 'accueil' => true, 'services' => false, 'tarifs' => false, 'contact' => false ) as $slug => $front ) {
	$MLD_SLUG = $slug; $MLD_FRONT = $front; $MLD_META = array();
	$titre = mld_hook( 'wpseo_title', 'Gabarit Yoast' );
	$desc  = mld_hook( 'wpseo_metadesc', '' );
	$vu = array(
		'og:title'            => mld_hook( 'wpseo_opengraph_title', ucfirst( $slug ) . ' - MLD Serrurerie' ),
		'twitter:title'       => mld_hook( 'wpseo_twitter_title', '' ),
		'og:description'      => mld_hook( 'wpseo_opengraph_desc', '' ),
		'twitter:description' => mld_hook( 'wpseo_twitter_description', '' ),
	);
	if ( 'Gabarit Yoast' === $titre || '' === $desc ) $seo_ko[] = "$slug : pas de valeur par defaut";
	foreach ( $vu as $balise => $v ) {
		$attendu = strpos( $balise, 'title' ) ? $titre : $desc;
		if ( $v !== $attendu ) $seo_ko[] = "$slug $balise = « $v »";
	}
	if ( ! $front && 'website' !== mld_hook( 'wpseo_opengraph_type', 'article' ) ) $seo_ko[] = "$slug og:type";
	if ( ! preg_match( '~/assets/img/hero\.jpg$~', mld_hook( 'wpseo_twitter_image', '' ) ) ) $seo_ko[] = "$slug twitter:image";
	// Une valeur saisie a la main dans Yoast doit gagner.
	$MLD_META = array( '_yoast_wpseo_opengraph-title' => 'Manuel' );
	if ( 'Manuel' !== mld_hook( 'wpseo_opengraph_title', 'Manuel' ) ) $seo_ko[] = "$slug : saisie manuelle ecrasee";
}
$MLD_META = array();
$checks[ '5.1-5.4 og:/twitter: title + description = <title> + meta description, og:type website, twitter:image (4 pages)' . ( $seo_ko ? ' -> ' . implode( ' | ', $seo_ko ) : '' ) ] = ! $seo_ko;

// 6.1 / 6.2 : pied de page.
preg_match_all( '~<footer class="site-footer">.*?</footer>~s', $html, $m_foot );
preg_match_all( '~href="https://mld-serrurerie\.fr/services/#([a-z-]+)"~', $m_foot[0][0] ?? '', $m_fanc );
$f_orph = array_diff( $m_fanc[1], $m_ids[1] );
$checks[ sprintf( '6.1 pied de page : %d liens Services avec ancre, toutes presentes sur /services/%s', count( $m_fanc[1] ), $f_orph ? ' -> orphelines ' . implode( ', ', $f_orph ) : '' ) ] =
	12 === count( $m_fanc[1] ) && ! $f_orph
	&& 1 === substr_count( $m_foot[0][0] ?? '', 'href="https://mld-serrurerie.fr/services/"' );   // le seul lien nu : « Services » de la colonne Navigation
$checks['6.2 « Suivez mes interventions »'] =
	strpos( $html, '>Suivez mes interventions</span>' ) !== false && strpos( $html, 'Suivez nos interventions' ) === false;

// 7.1 : on execute les actions wp_head de l'accueil et on lit le JSON-LD reellement emis.
$MLD_SLUG = 'accueil'; $MLD_FRONT = true;
ob_start();
foreach ( $GLOBALS['MLD_HOOKS']['wp_head'] ?? array() as $cb ) { try { $cb(); } catch ( Throwable $e ) {} }
$tete = ob_get_clean();
$biz = null;
foreach ( ( preg_match_all( '~<script type="application/ld\+json">(.*?)</script>~s', $tete, $m_ld ) ? $m_ld[1] : array() ) as $j ) {
	$d = json_decode( $j, true );
	if ( ( $d['@type'] ?? '' ) === 'Locksmith' ) $biz = $d;
}
$checks['7.1 LocalBusiness : geo fiche Google, 8 villes (City), sameAs TikTok/Snapchat/AlloVoisins, horaires 24/7, adresse inchangee'] =
	$biz
	&& 'MLD Serrurerie' === $biz['name'] && '+33667880636' === $biz['telephone'] && '€€' === $biz['priceRange']
	&& preg_match( '~/assets/img/hero\.jpg$~', $biz['image'] )
	&& 48.8105694 === $biz['geo']['latitude'] && 2.3948491 === $biz['geo']['longitude']
	&& array( 'Le Kremlin-Bicêtre', 'Villejuif', 'Gentilly', 'Arcueil', 'Ivry-sur-Seine', 'Cachan', 'Fresnes', 'Paris' ) === array_column( $biz['areaServed'], 'name' )
	&& array( 'City' ) === array_values( array_unique( array_column( $biz['areaServed'], '@type' ) ) )
	&& array( 'https://www.tiktok.com/@mld_serrurerie', 'https://snapchat.com/t/lAzpm0sJ', 'https://www.allovoisins.com/p/mldserrurerie' ) === $biz['sameAs']
	&& array( '00:00', '23:59', 7 ) === array( $biz['openingHoursSpecification'][0]['opens'], $biz['openingHoursSpecification'][0]['closes'], count( $biz['openingHoursSpecification'][0]['dayOfWeek'] ) )
	&& 'Fresnes' === $biz['address']['addressLocality'];

// 8.1 : WebP plus legeres que les originaux, et reellement servies.
$img_dir = $THEME . '/assets/img/';
$poids = array();
foreach ( array( 'tarifs-visual.jpg', 'cta.jpg', 'about.jpg', 'logo-white.png' ) as $orig ) {
	$webp = preg_replace( '/\.(jpg|png)$/', '.webp', $orig );
	$poids[] = is_file( $img_dir . $webp ) && filesize( $img_dir . $webp ) < filesize( $img_dir . $orig )
		? sprintf( '%s %d->%d Ko', $webp, filesize( $img_dir . $orig ) / 1024, filesize( $img_dir . $webp ) / 1024 ) : false;
}
$checks[ '8.1 WebP : ' . implode( ', ', array_filter( $poids ) ) . ' ; <picture> accueil + tarifs, fond Services en WebP' ] =
	! in_array( false, $poids, true )
	&& preg_match( '~<picture><source srcset="data:image/webp;base64,[^"]+" type="image/webp"><img class="js-fade" src="data:image/jpeg~', $body ) === 1
	&& 2 === preg_match_all( '~<picture><source srcset="data:image/webp;base64,[^"]+" type="image/webp"><img~', $html_tarifs )
	&& strpos( $html_services, "--img: url('data:image/webp;base64," ) !== false
	&& preg_match( '/(?:^|\n)picture \{ display: contents; \}/', $css ) === 1
	&& strpos( $css, '.tarifs__visual > picture > img {' ) !== false;

// 9.3 : consentement RGPD sur les deux formulaires, non coche, obligatoire, et verifie cote serveur.
$contact_src = file_get_contents( $THEME . '/page-contact.php' );
$consent_ok = true;
foreach ( array( 'f', 'dm' ) as $px ) {
	$consent_ok = $consent_ok
		&& preg_match( '~<input id="' . $px . '-consent" type="checkbox" name="consent" value="1" required>~', $html_contact ) === 1;   // aucun « checked »
}
$checks['9.3 RGPD : case non cochee + obligatoire sur la page Contact ET la fenetre Devis, lien politique, refus cote serveur'] =
	$consent_ok
	&& 2 === substr_count( $html_contact, 'href="https://mld-serrurerie.fr/politique-confidentialite/" target="_blank" rel="noopener">politique de confidentialité</a>' )
	&& strpos( $contact_src, "} elseif ( ! \$consent ) {" ) !== false
	&& strpos( $contact_src, "'message', 'consent' )" ) !== false;

// 9.4 : la fenetre et la page utilisent le meme formulaire (memes champs), sans id en double.
$noms_de = function ( $page, $debut ) {
	$a = strpos( $page, $debut ); $f = substr( $page, $a, strpos( $page, '</form>', $a ) - $a );
	preg_match_all( '~name="([a-z_]+)"~', $f, $m ); $n = array_unique( $m[1] ); sort( $n ); return $n;
};
$champs_page  = $noms_de( $html_contact, '<form id="formulaire"' );
$champs_modal = $noms_de( $html, 'id="devis-modal"' );
preg_match_all( '~\sid="([^"]+)"~', substr( $html_contact, strpos( $html_contact, '</style>' ) ), $m_allid );
$doublons = array_keys( array_filter( array_count_values( $m_allid[1] ), function ( $c ) { return $c > 1; } ) );
$checks[ sprintf( '9.4 fenetre Devis = formulaire Contact (%d champs identiques), aucun id en double sur /contact/%s', count( $champs_page ), $doublons ? ' -> ' . implode( ', ', $doublons ) : '' ) ] =
	count( $champs_page ) >= 12 && $champs_page === $champs_modal && ! $doublons
	&& strpos( $js, "querySelector('input:not([type=\"hidden\"]):not(.hp-field), select, textarea')" ) !== false;

// 9.1 / 9.2 : mentions legales. Le SIRET « en cours d'immatriculation » contredisait
// l'accueil (« declare et assure ») ; les numeros sont confirmes par le client le 16/09/2026.
$luhn = function ( $n ) { $s = 0; foreach ( array_reverse( str_split( $n ) ) as $i => $d ) { $d = (int) $d * ( $i % 2 ? 2 : 1 ); $s += $d > 9 ? $d - 9 : $d; } return 0 === $s % 10; };
$checks['9.1 mentions legales : SIREN 943 292 318 + SIRET 943 292 318 00020 (cle de Luhn valide), adresse, plus « en cours d\'immatriculation »'] =
	strpos( $html_legal, '<strong>SIREN :</strong> 943 292 318<br>' ) !== false
	&& strpos( $html_legal, '<strong>SIRET :</strong> 943 292 318 00020<br>' ) !== false
	&& $luhn( '943292318' ) && $luhn( '94329231800020' )
	&& strpos( $html_legal, '28 avenue des Pépinières, 94260 Fresnes' ) !== false
	&& strpos( $html_legal, 'immatriculation' ) === false
	&& strpos( $html_legal, 'TODO' ) === false;
$checks['9.2 mentions legales : assurance, contrat n° 26076846899, effet 24/07/2026, validite jusqu\'au 31/12/2026'] =
	strpos( $html_legal, '<h2>Assurance professionnelle</h2>' ) !== false
	&& strpos( $html_legal, "<strong>Contrat d'assurance n° :</strong> 26076846899<br>" ) !== false
	&& strpos( $html_legal, "<strong>Date d'effet :</strong> 24/07/2026<br>" ) !== false
	&& strpos( $html_legal, "<strong>Période de validité de l'attestation :</strong> du 24/07/2026 au 31/12/2026</p>" ) !== false;
// Page legale : c'est la seule famille de pages ou l'etagere d'avis doit encore s'afficher.
$checks['page legale : etagere d\'avis toujours presente sous le menu, document complet'] =
	strpos( $html_legal, '<div class="rating-bar">' ) !== false
	&& substr( rtrim( $html_legal ), -7 ) === '</html>' && strpos( $html_legal, '<?php' ) === false;

$fail = 0;
foreach ( $checks as $label => $ok ) {
	echo ( $ok ? 'OK    ' : 'ECHEC ' ) . $label . "\n";
	if ( ! $ok ) $fail = 1;
}
exit( $fail );
