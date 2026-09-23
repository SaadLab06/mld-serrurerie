<?php
// Rejoue le vrai traitement de page-contact.php (hors WordPress) sur 4 soumissions : consentement
// RGPD obligatoire (9.3), pot de miel, champs requis. Usage : php test-contact-form.php (exit 0 = OK).
// A la racine du depot : ne part pas dans le zip du theme.
define( 'ABSPATH', __DIR__ );
define( 'MLD_EMAIL', 'contact@example.test' );
class StopRender extends Exception {}
function wp_verify_nonce( $n, $a ) { return 'statique' === $n; }
function sanitize_text_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_email( $s ) { return trim( (string) $s ); }
function wp_unslash( $v ) { return $v; }
function is_email( $e ) { return (bool) filter_var( $e, FILTER_VALIDATE_EMAIL ); }
function current_time( $t ) { return '2026-09-16 15:30:00'; }
function wp_insert_post( $a ) { $GLOBALS['T']['posts'][] = $a; return 42; }
function update_post_meta( $id, $k, $v ) { $GLOBALS['T']['meta'][ $k ] = $v; }
function wp_mail( $to, $subj, $body, $h ) { $GLOBALS['T']['mail'] = $body; return true; }
function get_header() { throw new StopRender(); }   // on s'arrete juste apres le traitement

$base = array( 'mld_contact_submit' => '1', 'mld_contact_nonce' => 'statique', 'mld_name' => 'Jean Test', 'zip' => '94270',
	'phone' => '0600000000', 'email' => 'jean@example.test', 'service' => 'Vitrage', 'urgency' => 'Sous 24h', 'message' => 'Bonjour' );
$cas = array(
	'sans consentement'        => array( $base, false, "Merci de cocher la case", 0 ),
	'avec consentement'        => array( $base + array( 'consent' => '1' ), true, '', 1 ),
	'pot de miel rempli'       => array( $base + array( 'consent' => '1', 'mld_hp' => 'bot' ), true, '', 0 ),
	'message vide + consent.'  => array( array_merge( $base, array( 'message' => '' ) ) + array( 'consent' => '1' ), false, 'Merci de remplir tous les champs', 0 ),
);
$ko = 0;
foreach ( $cas as $nom => list( $post, $envoye, $erreur, $insertions ) ) {
	$_POST = $post; $GLOBALS['T'] = array( 'posts' => array(), 'meta' => array(), 'mail' => '' );
	$mld_sent = null; $mld_error = null;
	try { include __DIR__ . '/mld-serrurerie/page-contact.php'; } catch ( StopRender $e ) {}
	$ok = $mld_sent === $envoye && ( '' === $erreur ? '' === $mld_error : 0 === strpos( $mld_error, $erreur ) )
		&& count( $GLOBALS['T']['posts'] ) === $insertions;
	if ( $insertions ) {
		$ok = $ok && '2026-09-16 15:30:00' === ( $GLOBALS['T']['meta']['consent'] ?? '' )
			&& false !== strpos( $GLOBALS['T']['mail'], 'Consentement RGPD : accepté le 2026-09-16 15:30:00' );
	}
	printf( "%s %-24s sent=%s error=%s posts=%d\n", $ok ? 'OK   ' : 'ECHEC', $nom, var_export( $mld_sent, true ), $mld_error === '' ? '-' : $mld_error, count( $GLOBALS['T']['posts'] ) );
	$ko += $ok ? 0 : 1;
}
exit( $ko ? 1 : 0 );
