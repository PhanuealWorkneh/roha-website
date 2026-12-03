<?php
/**
 * Template Name: The Hospital
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/the-hospital/the-hospital.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'hospital_sections_order',
	array(
		'hero'      => '/components/the-hospital/hero.php',
		'intro'     => '/components/the-hospital/intro.php',
		'pillars'   => '/components/the-hospital/pillars.php',
		'standards' => '/components/the-hospital/standards.php',
		'medtech'   => '/components/the-hospital/medtech.php',
		'accred'    => '/components/the-hospital/accred.php',
		'partners'  => '/components/the-hospital/partners.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'intro', 'enabled' => true ),
		array( 'section' => 'pillars', 'enabled' => true ),
		array( 'section' => 'standards', 'enabled' => true ),
		array( 'section' => 'medtech', 'enabled' => true ),
		array( 'section' => 'accred', 'enabled' => true ),
		array( 'section' => 'partners', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
