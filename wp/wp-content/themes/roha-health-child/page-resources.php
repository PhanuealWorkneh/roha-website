<?php
/**
 * Template Name: Resources
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/resources/resources.css'; ?>
</style>

<!-- Resources Components -->
<?php
require ROHA_THEME_DIR . '/components/resources/hero.php';
require ROHA_THEME_DIR . '/components/resources/policies.php';

?>

<?php get_footer(); ?>
