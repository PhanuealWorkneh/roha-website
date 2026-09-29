<?php
/**
 * Template Name: Gallery
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/gallery/gallery.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php
// Order & visibility editable on this page's edit screen, Sections tab.
// "grid" is the filter tabs + tabbed item grid together (see
// components/gallery/grid.php) — it stays one section since the tabs and
// their panes have to sit directly next to each other to work.
roha_render_ordered_sections(
	'gallery_sections_order',
	array(
		'hero' => '/components/gallery/hero.php',
		'grid' => '/components/gallery/grid.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'grid', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
