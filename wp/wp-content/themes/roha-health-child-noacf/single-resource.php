<?php
/**
 * Single template for the "resource" post type.
 */

get_header( 'home' );
?>

<style>
.resource-single { max-width: 640px; margin: 0 auto; padding: 140px 32px 100px; text-align: center; font-family: 'Roboto Serif', Georgia, serif; }
.resource-single-category { font-family: 'Poppins', Arial, sans-serif; font-size: 12px; letter-spacing: .18em; text-transform: uppercase; font-weight: 700; color: #007E76; margin-bottom: 16px; }
.resource-single h1 { font-family: 'Poppins', Arial, sans-serif; font-weight: 600; font-size: clamp(26px,3.4vw,36px); color: #003854; margin: 0 0 32px; }
.resource-single-btn { display: inline-flex; align-items: center; gap: 10px; background: #003854; color: #fff; border-radius: 2px; font-family: 'Poppins', Arial, sans-serif; font-weight: 700; font-size: 14px; padding: 14px 28px; text-decoration: none; }
.resource-single-btn:hover { background: #002A40; }
.resource-single-pending { font-style: italic; color: #566B75; }
.resource-single-back { display: inline-flex; margin-top: 40px; color: #566B75; font-family: 'Poppins', Arial, sans-serif; font-size: 12.5px; text-decoration: none; }
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<?php
// Order & visibility editable on this resource's edit screen, Sections tab.
roha_render_ordered_sections(
	'resource_sections_order',
	array(
		'details' => '/components/common/resource-details.php',
	),
	array(
		array( 'section' => 'details', 'enabled' => true ),
	)
);
?>

<?php endwhile; ?>

<?php get_footer(); ?>
