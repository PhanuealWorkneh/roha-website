<?php
/**
 * Template Name: Resources
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/resources/resources.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- Resources Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'resources_sections_order',
	array(
		'hero'     => '/components/resources/hero.php',
		'policies' => '/components/resources/policies.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'policies', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
