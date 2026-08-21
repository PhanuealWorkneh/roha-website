<?php
/**
 * Template Name: Services
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/services/services.css'; ?>
</style>

<!-- Services Page Components -->
<?php
// Order & visibility editable on this page's edit screen, Sections tab.
$roha_services_sections = get_field( 'services_sections_order' );
if ( ! $roha_services_sections ) {
	$roha_services_sections = array(
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'centers', 'enabled' => true ),
		array( 'section' => 'specialties', 'enabled' => true ),
		array( 'section' => 'surgical', 'enabled' => true ),
		array( 'section' => 'cta', 'enabled' => true ),
	);
}

$roha_services_partials = array(
	'hero'        => '/components/services/hero.php',
	'centers'     => '/components/services/centers.php',
	'specialties' => '/components/services/specialties.php',
	'surgical'    => '/components/services/surgical.php',
	'cta'         => '/components/services/cta.php',
);

foreach ( $roha_services_sections as $roha_section ) {
	if ( empty( $roha_section['enabled'] ) || empty( $roha_section['section'] ) ) {
		continue;
	}
	if ( ! empty( $roha_services_partials[ $roha_section['section'] ] ) ) {
		require ROHA_THEME_DIR . $roha_services_partials[ $roha_section['section'] ];
	}
}
?>

<?php get_footer(); ?>
