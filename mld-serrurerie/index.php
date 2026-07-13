<?php
/** Fallback template (required by WordPress). Routes everything else through header/footer. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>
<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		<?php endwhile; else : ?>
			<h1>Page introuvable</h1>
			<p>Cette page n'existe pas. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l'accueil</a>.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer();
