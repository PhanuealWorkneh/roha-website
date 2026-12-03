<?php
/**
 * Template Name: Contact Us
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/contact/contact.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<!-- Contact Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
roha_render_ordered_sections(
	'contact_sections_order',
	array(
		'hero'       => '/components/contact/hero.php',
		'details'    => '/components/contact/details.php',
		'form'       => '/components/contact/form.php',
		'newsletter' => '/components/contact/newsletter.php',
	),
	array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'details', 'enabled' => true ),
		array( 'section' => 'form', 'enabled' => true ),
		array( 'section' => 'newsletter', 'enabled' => true ),
	)
);
?>

<?php get_footer(); ?>
