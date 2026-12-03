<?php
/**
 * Template Name: Media Features
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/press-release/press-release.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- Media Features Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'media_features_sections_order',
	array(
		'hero' => '/components/media-features/hero.php',
		'list' => '/components/media-features/list.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'list', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
