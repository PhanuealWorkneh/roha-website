<?php
/**
 * Template Name: Press Release
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/press-release/press-release.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- Press Release Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'press_release_sections_order',
	array(
		'hero' => '/components/press-release/hero.php',
		'list' => '/components/press-release/list.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'list', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
