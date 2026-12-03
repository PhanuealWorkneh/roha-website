<?php
/**
 * Template Name: Careers
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/career/career.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- Careers Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'career_sections_order',
	array(
		'hero'      => '/components/career/hero.php',
		'why_roha'  => '/components/career/why-roha.php',
		'culture'   => '/components/career/culture.php',
		'positions' => '/components/career/positions.php',
		'form'      => '/components/career/form.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'why_roha', 'enabled' => true ),
		array( 'section' => 'culture', 'enabled' => true ),
		array( 'section' => 'positions', 'enabled' => true ),
		array( 'section' => 'form', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
