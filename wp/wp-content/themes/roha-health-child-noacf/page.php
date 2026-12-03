<?php get_header(); ?>

<main class="roha-default-page" style="max-width:1180px;margin:0 auto;padding:120px clamp(20px, 5vw, 32px) 80px;">
<?php
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;
?>
</main>

<style>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php roha_render_page_builder( 'page_builder_v2' ); ?>

<?php get_footer(); ?>
