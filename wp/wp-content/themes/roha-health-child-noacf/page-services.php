<?php
/**
 * Template Name: Services
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/services/services.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- Services Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
// "Page Builder Components (all)" / individual "1. Hero"-style rows dispatch
// into this page's own Page Builder Components field — see
// roha_render_ordered_sections() in components/builder/render.php.
roha_render_ordered_sections(
	'services_sections_order',
	array(
		'hero'        => '/components/services/hero.php',
		'centers'     => '/components/services/centers.php',
		'specialties' => '/components/services/specialties.php',
		'surgical'    => '/components/services/surgical.php',
		'cta'         => '/components/services/cta.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'centers', 'enabled' => true ),
		array( 'section' => 'specialties', 'enabled' => true ),
		array( 'section' => 'surgical', 'enabled' => true ),
		array( 'section' => 'cta', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
