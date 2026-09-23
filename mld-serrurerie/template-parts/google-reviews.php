<?php
/**
 * Avis Google. Section de preuve sociale, données dans functions.php.
 *
 * ponytail: pas de balisage AggregateRating volontairement. Google classe les avis
 * d'un commerce publiés sur son propre site en "self-serving reviews" : ils ne donnent
 * jamais d'étoiles dans les résultats de recherche, et les baliser expose à une action
 * manuelle pour spam de données structurées. La section est donc purement visuelle.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$reviews = mld_google_reviews();
$g_url   = mld_google_url();
if ( ! $g_url || ! $reviews ) return;
?>

<section class="section" aria-labelledby="avis-titre">
	<div class="wrap">

		<?php
		/* Carte de note remise en avant a la demande du client : la note globale et le
		   nombre d'avis doivent sauter aux yeux ici, pas seulement dans la pastille du
		   hero. D'ou le chiffre en grand. Elle s'ajoute au « 5/5 » que porte deja chaque
		   carte d'avis plus bas : les deux repondent a la meme demande, se voir noter 5/5.
		   Les valeurs viennent des reglages wp-admin (mld_google_rating / _count), pas
		   d'un texte en dur : test-google-reviews.php le verifie en mode « override ». */
		?>
		<div class="reviews-head reveal">
			<div class="reviews-intro">
				<h2 id="avis-titre">L'avis de mes clients au Kremlin-Bicêtre et alentours</h2>
				<p class="lead">Des avis vérifiés, publiés directement sur ma fiche Google par des clients dépannés au Kremlin-Bicêtre et alentours.</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( $g_url ); ?>" target="_blank" rel="noopener">Voir tous les avis <?php echo mld_icon( 'arrow', 18 ); ?></a>
			</div>

			<a class="reviews-score" href="<?php echo esc_url( $g_url ); ?>" target="_blank" rel="noopener">
				<span class="reviews-score__num"><b><?php echo esc_html( mld_google_rating() ); ?></b><span>/5</span></span>
				<span class="reviews-score__stars"><?php echo mld_stars( 5 ); ?></span>
				<span class="reviews-score__count">
					<?php echo mld_google_logo( 22 ); ?>
					<b><?php echo esc_html( mld_google_count() ); ?></b> avis Google
				</span>
			</a>
		</div>

		<div class="reviews">
			<?php foreach ( array_slice( $reviews, 0, 3 ) as $i => $r ) : ?>
				<article class="review reveal" style="--i:<?php echo (int) $i; ?>">
					<header class="review__head">
						<span class="review__avatar" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $r['name'], 0, 1 ) ) ); ?></span>
						<div>
							<p class="review__name"><?php echo esc_html( $r['name'] ); ?></p>
							<p class="review__date"><?php echo esc_html( $r['date'] ); ?></p>
						</div>
					</header>
					<p class="review__stars">
						<?php echo mld_stars( $r['rating'] ); ?>
						<b class="review__note" aria-hidden="true"><?php echo (int) $r['rating']; ?>/5</b>
						<span class="sr-only"><?php echo (int) $r['rating']; ?> étoiles sur 5</span>
					</p>
					<blockquote class="review__text"><?php echo esc_html( $r['text'] ); ?></blockquote>
				</article>
			<?php endforeach; ?>
		</div>

	</div>
</section>
