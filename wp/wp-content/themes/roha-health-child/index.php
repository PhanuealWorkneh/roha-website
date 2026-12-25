<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // opened directly (bots), not through WordPress
}
get_header();
?>

<main style="max-width:1180px;margin:0 auto;padding:120px clamp(20px, 5vw, 32px) 80px;">
<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
<?php else : ?>
	<p><?php esc_html_e( 'Nothing found.', 'roha-health' ); ?></p>
<?php endif; ?>
</main>

<?php get_footer(); ?>
