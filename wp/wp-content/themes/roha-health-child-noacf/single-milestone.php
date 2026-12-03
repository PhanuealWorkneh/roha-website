<?php
/**
 * Single template for the "milestone" post type (see inc/post-types.php).
 * Renders at /milestone/{slug}/.
 */

get_header( 'home' );
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-milestone.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Milestone Components -->
<?php
// Order & visibility editable on this milestone's edit screen, Sections tab.
roha_render_ordered_sections(
	'milestone_sections_order',
	array(
		'header' => '/components/common/milestone-header.php',
		'body'   => '/components/common/milestone-body.php',
		'more'   => '/components/common/milestone-more.php',
	),
	array(
		array( 'section' => 'header', 'enabled' => true ),
		array( 'section' => 'body', 'enabled' => true ),
		array( 'section' => 'more', 'enabled' => true ),
	)
);
?>

<?php endwhile; ?>

<?php get_footer(); ?>
