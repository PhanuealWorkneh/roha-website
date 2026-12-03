<?php
/**
 * Template Name: News & Media
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/news-media/news.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- News & Media Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'news_sections_order',
	array(
		'hero'           => '/components/news-media/hero.php',
		'featured'       => '/components/news-media/featured.php',
		'grid'           => '/components/news-media/grid.php',
		'archive'        => '/components/news-media/archive.php',
		'media_features' => '/components/news-media/media-features.php',
		'gallery'        => '/components/news-media/gallery.php',
		'newsletter'     => '/components/news-media/newsletter.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'featured', 'enabled' => true ),
		array( 'section' => 'grid', 'enabled' => true ),
		array( 'section' => 'archive', 'enabled' => true ),
		array( 'section' => 'media_features', 'enabled' => true ),
		array( 'section' => 'gallery', 'enabled' => true ),
		array( 'section' => 'newsletter', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
