<?php
/**
 * Template Name: About Roha Health
 *
 * The page's slug ("about-roha") doesn't match this filename, so WordPress
 * won't pick it up automatically via the template hierarchy — assign it
 * explicitly on the page via Page Attributes > Template.
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/about-roha-health/about-roha-health.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- About Roha Health Page Components -->
<div class="arh-page">
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'about_sections_order',
	array(
		'hero'         => '/components/about-roha-health/hero.php',
		'about_health' => '/components/about-roha-health/about-health.php',
		'about_group'  => '/components/about-roha-health/about-group.php',
		'foundation'   => '/components/about-roha-health/foundation.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'about_health', 'enabled' => true ),
		array( 'section' => 'about_group', 'enabled' => true ),
		array( 'section' => 'foundation', 'enabled' => true ),
	)
);
?>
</div>

<?php get_footer(); ?>
