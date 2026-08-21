<?php get_header(); ?>

<main style="max-width:1180px;margin:0 auto;padding:120px 32px 80px;">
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

<?php get_footer(); ?>
