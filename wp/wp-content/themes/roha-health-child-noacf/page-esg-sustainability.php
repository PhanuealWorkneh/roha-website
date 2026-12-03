<?php
/**
 * Template Name: ESG & Sustainability
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/esg/esg.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- ESG Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'esgpage_sections_order',
	array(
		'hero'        => '/components/esg/hero.php',
		'intro'       => '/components/esg/intro.php',
		'objectives'  => '/components/esg/objectives.php',
		'forest'      => '/components/esg/forest.php',
		'community'   => '/components/esg/community.php',
		'safety'      => '/components/esg/safety.php',
		'disclosure'  => '/components/esg/disclosure.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'intro', 'enabled' => true ),
		array( 'section' => 'objectives', 'enabled' => true ),
		array( 'section' => 'forest', 'enabled' => true ),
		array( 'section' => 'community', 'enabled' => true ),
		array( 'section' => 'safety', 'enabled' => true ),
		array( 'section' => 'disclosure', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
