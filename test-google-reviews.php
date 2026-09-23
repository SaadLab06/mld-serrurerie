<?php
/**
 * Self-check de la section « Avis Google ».
 * Hors du dossier du thème : ne part pas dans le zip WordPress.
 *
 *   php -d zend.assertions=1 test-google-reviews.php defaults   (aucune option enregistrée -> vraies valeurs Google)
 *   php -d zend.assertions=1 test-google-reviews.php override   (options enregistrées -> elles priment sur les valeurs par défaut)
 */
define( 'ABSPATH', __DIR__ );
$theme = __DIR__ . '/mld-serrurerie';
$mode  = $argv[1] ?? 'defaults';

$OPTS = array();
function add_action() {} function add_filter() {} function remove_action() {}
function register_setting() {} function add_options_page() {}
function get_option( $k, $d = '' ) { global $OPTS; return ( $OPTS[ $k ] ?? '' ) !== '' ? $OPTS[ $k ] : $d; }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s )  { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }

// Stubs supplémentaires : header.php touche plus d'API WordPress que le template-part.
function language_attributes() { echo 'lang="fr-FR"'; }
function bloginfo( $k ) { echo 'UTF-8'; }
function body_class() { echo 'class="home"'; }
function wp_head() {} function wp_body_open() {} function wp_nav_menu() {}
function has_nav_menu( $l ) { return false; }
function is_front_page() { return defined( 'MLD_IS_FRONT' ); }
// header.php masque aussi l'etagere sur Services/Tarifs/Contact. Ici on simule une AUTRE page
// (mentions legales...) : aucune de celles-la, l'etagere doit donc s'afficher.
function is_page( $p = '' ) { return false; }
function home_url( $p = '/' ) { return 'https://mld-serrurerie.fr' . $p; }
function get_template_directory_uri() { return 'https://mld-serrurerie.fr/wp-content/themes/mld-serrurerie'; }

require $theme . '/functions.php';

/* ---- Le parseur : c'est là qu'est la logique, donc c'est là qu'on tape ---- */
assert( mld_parse_reviews( '' ) === array(),                 'entrée vide => aucun avis' );
assert( mld_parse_reviews( "Jean | hier | 5" ) === array(),  'ligne à 3 champs ignorée' );
assert( mld_parse_reviews( "  |  | 5 | texte" ) === array(), 'nom vide ignoré' );
assert( mld_parse_reviews( "Jean | hier | 5 |   " ) === array(), 'texte vide ignoré' );
assert( count( mld_parse_reviews( "Jean | hier | 5 | ok\n\n\nLuc | mardi | 4 | ok" ) ) === 2, 'lignes vides sautées' );

$r = mld_parse_reviews( "Jean | hier | 9 | a | b | c" );
assert( $r[0]['rating'] === 5,        'note plafonnée à 5, obtenu ' . $r[0]['rating'] );
assert( $r[0]['text'] === 'a | b | c', 'le texte garde ses | internes, obtenu ' . $r[0]['text'] );
assert( mld_parse_reviews( "Jean | hier | 0 | ok" )[0]['rating'] === 1, 'note plancher à 1' );
echo "OK parseur   : champs manquants, notes hors bornes et | dans le texte gérés\n";

/* ---- Le rendu ---- */
if ( $mode === 'override' ) {
	$OPTS = array(
		'mld_google_url'     => 'https://g.page/r/EXEMPLE/review',
		'mld_google_rating'  => '4,9',
		'mld_google_count'   => '128',
		'mld_google_reviews' =>
			"Émilie D. | il y a 2 semaines | 5 | Porte ouverte en 15 min, <script>alert(1)</script> \"nickel\".\n"
			. "Karim B. | il y a 1 mois | 4 | Devis annoncé, devis respecté.\n"
			. "Sophie L. | il y a 2 mois | 5 | Cylindre A2P posé le soir même.\n"
			. "Ignoré | il y a 1 an | 5 | Le 4e ne doit pas sortir.",
	);
}

ob_start(); include $theme . '/template-parts/google-reviews.php'; $out = ob_get_clean();

/* ---- Le badge de note en haut de page (header.php), demande client : preuve sociale visible tout de suite ---- */
ob_start(); include $theme . '/header.php'; $head = ob_get_clean();
$exp_rating = 'override' === $mode ? '4,9' : '5,0';
$exp_count  = 'override' === $mode ? '128' : '25';
assert( strpos( $head, 'class="rating-bar"' ) !== false,        'bandeau de note absent du header' );
assert( strpos( $head, 'class="rating-badge"' ) !== false,      'badge de note absent du header' );
assert( strpos( $head, 'class="g-logo"' ) !== false,            'logo Google absent du badge (design de reference client)' );
// La note est repartie sur deux elements (<b>5,0</b><span>/5</span>) : on teste le texte rendu.
$head_txt = strip_tags( $head );
assert( strpos( $head_txt, $exp_rating . '/5' ) !== false,      "note $exp_rating/5 absente du badge" );
assert( strpos( $head_txt, $exp_count . ' avis Google' ) !== false, "nombre d'avis ($exp_count) absent du badge" );
assert( substr_count( $head, 'class="star"' ) === 5,            '5 etoiles pleines attendues, obtenu ' . substr_count( $head, 'class="star"' ) );
assert( strpos( $head, 'star--off' ) === false,                 'aucune etoile grise attendue dans le badge' );
assert( strpos( $head, 'rel="noopener"' ) !== false,            'lien Google externe sans rel=noopener' );
assert( strpos( $head, 'AggregateRating' ) === false,           'pas de balisage self-serving reviews dans le header' );
assert( strpos( $head, 'rating-bar' ) < strpos( $head, '<main id="main">' ), 'le badge doit se placer au-dessus de <main>' );

/* ---- Deduplication contact + mise en avant des reseaux (demande client) ---- */
assert( strpos( $head, 'site-topbar' ) === false,               'le bandeau telephone/email doit avoir disparu' );
assert( strpos( $head, 'mailto:' ) === false,                   'plus d\'email dans l\'en-tete (pied de page seulement)' );
assert( substr_count( $head, 'tel:' ) === 1,                    'le numero ne doit apparaitre qu\'une fois dans header.php (le hero fournit la 2e), obtenu ' . substr_count( $head, 'tel:' ) );
assert( strpos( $head, 'class="social-follow"' ) === false,     'les reseaux ont quitte l\'en-tete pour le pied de page' );

/* Les reseaux sociaux vivent desormais dans le pied de page (demande client). */
function wp_nonce_field() {} function wp_footer() {}
// Le pied de page inclut le formulaire de devis (template-parts/contact-form.php) : il est
// controle par build-preview.php, ce test-ci ne regarde que les reseaux sociaux.
function get_template_part() {}
ob_start(); include $theme . '/footer.php'; $foot = ob_get_clean();
assert( strpos( $foot, 'class="social-follow"' ) !== false,     'pastilles reseaux sociaux absentes du pied de page' );
assert( strpos( $foot, 'tiktok.com/@mld_serrurerie' ) !== false, 'lien TikTok absent' );
assert( strpos( $foot, 'snapchat.com' ) !== false,              'lien Snapchat absent' );
assert( strpos( $foot, '<footer class="site-footer">' ) < strpos( $foot, 'class="social-follow"' ), 'les reseaux doivent etre dans le pied de page' );

/* L'etagere ne s'affiche plus sur l'accueil : le hero y porte deja le badge. */
define( 'MLD_IS_FRONT', 1 );
ob_start(); include $theme . '/header.php'; $head_home = ob_get_clean();
assert( strpos( $head_home, 'class="rating-bar"' ) === false,   'l\'accueil ne doit plus afficher l\'etagere sous la banniere' );
assert( strpos( $head_home, 'rating-badge' ) === false,         'aucun badge dans l\'en-tete de l\'accueil (celui du hero suffit)' );

/* ---- Le logo : vrai WebP transparent (le .webp livre etait un PNG deguise) ---- */
$logo = $theme . '/assets/img/logo.webp';
assert( strpos( $head, 'logo.webp' ) !== false,                  'logo.webp absent du header' );
assert( substr( file_get_contents( $logo, false, null, 0, 12 ), 8, 4 ) === 'WEBP', 'logo.webp n\'est pas un vrai fichier WebP' );
$sz = getimagesize( $logo );
assert( strpos( $head, "width=\"{$sz[0]}\" height=\"{$sz[1]}\"" ) !== false,
	"dimensions du markup desynchronisees du fichier ({$sz[0]}x{$sz[1]})" );
$li = imagecreatefromwebp( $logo );
foreach ( array( array( 0, 0 ), array( $sz[0] - 1, 0 ), array( 0, $sz[1] - 1 ), array( $sz[0] - 1, $sz[1] - 1 ) ) as $p ) {
	assert( ( ( imagecolorat( $li, $p[0], $p[1] ) >> 24 ) & 0x7F ) === 127, 'coin du logo opaque : le fond blanc est revenu' );
}
// Le detourage livre par le client avait mange l'alpha des lettres fines ; on verifie
// que le corps du mot « SERRURERIE » reste bien dense, sinon le logo parait delave.
$y0 = (int) ( $sz[1] * 0.72 ); $sum = 0; $n = 0;
for ( $y = $y0; $y < $sz[1]; $y++ ) for ( $x = 0; $x < $sz[0]; $x++ ) {
	$a = ( imagecolorat( $li, $x, $y ) >> 24 ) & 0x7F;
	if ( 127 === $a ) continue;
	$sum += 127 - $a; $n++;
}
$op = $n ? $sum / $n / 127 * 100 : 0;
assert( $op >= 85, sprintf( 'lettrage delave : opacite moyenne %.1f%% (< 85%%)', $op ) );
printf( "OK en-tete   : badge Google ($exp_rating/5, $exp_count avis) + logo WebP transparent %dx%d, lettrage %.1f%% opaque\n", $sz[0], $sz[1], $op );

if ( $mode === 'defaults' ) {
	// Aucune option enregistrée : doit afficher les vraies valeurs relevées sur la fiche Google.
	// Pas de compteur ici (il vit dans le badge du hero) : ce sont les avis qui doivent
	// ressortir, chacun portant sa note en clair.
	assert( substr_count( $out, 'class="reviews-score"' ) === 1,      'la carte de note doit etre presente dans le bloc avis' );
	assert( substr_count( $out, 'avis Google' ) === 1,                'la carte doit annoncer le nombre d\'avis Google' );
	assert( strpos( $out, ">{$exp_rating}</b><span>/5</span>" ) !== false, "la carte doit afficher la note {$exp_rating}" );
	assert( strpos( $out, ">{$exp_count}</b> avis Google" ) !== false,     "la carte doit afficher {$exp_count} avis" );
	assert( substr_count( $out, 'class="review__note"' ) === 3,       'chaque avis doit afficher sa note en clair' );
	assert( substr_count( $out, '>5/5<' ) === 3,                      'les 3 avis par defaut sont a 5/5' );
	assert( substr_count( $out, '<article class="review' ) === 3,     'doit afficher 3 avis par défaut' );
	assert( strpos( $out, 'Normand E.' ) !== false,                   'avis réel manquant : Normand E.' );
	assert( strpos( $out, 'Mathieu B.' ) !== false,                   'avis réel manquant : Mathieu B.' );
	assert( strpos( $out, 'Alisson' ) !== false,                      'avis réel manquant : Alisson' );
	assert( strpos( $out, 'MLD+Serrurerie' ) !== false,               'lien vers la vraie fiche Google absent' );
	assert( substr_count( $out, 'star--off' ) === 0,                  'les 3 avis par défaut sont à 5 étoiles, aucune étoile grise attendue' );
	assert( strpos( $out, 'AggregateRating' ) === false,              'pas de balisage self-serving reviews' );
	echo "OK defaults  : section visible sans réglage, avec les vraies données Google (5,0 / 25 avis / 3 avis réels)\n";
	exit;
}

/* Le vrai enjeu de ce mode : la carte affiche les valeurs REGLEES dans wp-admin, pas
   les valeurs par defaut ecrites en dur dans le theme. */
assert( substr_count( $out, 'class="reviews-score"' ) === 1,            'la carte de note doit etre presente dans le bloc avis' );
assert( strpos( $out, ">{$exp_rating}</b><span>/5</span>" ) !== false,  "la carte doit suivre le reglage wp-admin ({$exp_rating})" );
assert( strpos( $out, ">{$exp_count}</b> avis Google" ) !== false,      "la carte doit suivre le reglage wp-admin ({$exp_count} avis)" );
// Ici les notes reglees dans wp-admin valent 5, 4 et 5 : la note de chaque avis suit.
assert( substr_count( $out, 'class="review__note"' ) === 3,             'chaque avis doit afficher sa note en clair' );
assert( strpos( $out, '>4/5<' ) !== false,                              'un avis a 4 etoiles doit afficher 4/5, pas 5/5' );
assert( substr_count( $out, '<article class="review' ) === 3,           'doit plafonner à 3 avis, obtenu ' . substr_count( $out, '<article class="review' ) );
assert( strpos( $out, 'Le 4e ne doit pas sortir' ) === false,           'le 4e avis ne doit pas être rendu' );
assert( strpos( $out, '<script>alert(1)</script>' ) === false,          'le texte des avis doit être échappé' );
assert( strpos( $out, '&lt;script&gt;' ) !== false,                     'texte échappé introuvable' );
assert( strpos( $out, '>É<' ) !== false,                                'initiale accentuée (mb_substr)' );
assert( substr_count( $out, 'star--off' ) === 1,                        'un avis 4 étoiles => exactement 1 étoile grise, obtenu ' . substr_count( $out, 'star--off' ) );
assert( strpos( $out, 'rel="noopener"' ) !== false,                     'lien externe sans rel=noopener' );
assert( strpos( $out, 'AggregateRating' ) === false,                    'pas de balisage self-serving reviews' );
echo "OK override  : les réglages wp-admin remplacent bien les valeurs par défaut, échappement et plafond à 3 corrects\n";
