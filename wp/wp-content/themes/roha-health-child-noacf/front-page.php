<?php get_header( 'home' ); ?>

<style>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php
// Order & visibility editable on this page's edit screen, Sections tab.
// "mission", "principles", "commitment", and "milestones" used to be
// bundled into one about-home.php require — split out here so each can be
// reordered on its own, same as every other section.
roha_render_ordered_sections(
	'home_sections_order',
	array(
		'hero'        => '/components/home/hero.php',
		'stats'       => '/components/home/stats.php',
		'mission'     => '/components/home/the-mission.php',
		'principles'  => '/components/home/the-hospital-home.php',
		'commitment'  => '/components/home/the-commitment.php',
		'milestones'  => '/components/home/the-milestones.php',
		'news'        => '/components/home/blogs-home.php',
		'preview'     => '/components/home/preview.php',
		'cta'         => '/components/home/cta-home.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'stats', 'enabled' => true ),
		array( 'section' => 'mission', 'enabled' => true ),
		array( 'section' => 'principles', 'enabled' => true ),
		array( 'section' => 'commitment', 'enabled' => true ),
		array( 'section' => 'milestones', 'enabled' => true ),
		array( 'section' => 'news', 'enabled' => true ),
		array( 'section' => 'preview', 'enabled' => true ),
		array( 'section' => 'cta', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
