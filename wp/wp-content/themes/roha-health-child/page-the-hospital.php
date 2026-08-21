<?php
/**
 * Template Name: The Hospital
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/the-hospital/the-hospital.css'; ?>
</style>

<?php
require ROHA_THEME_DIR . '/components/the-hospital/hero.php';
require ROHA_THEME_DIR . '/components/the-hospital/intro.php';
require ROHA_THEME_DIR . '/components/the-hospital/pillars.php';
require ROHA_THEME_DIR . '/components/the-hospital/standards.php';
require ROHA_THEME_DIR . '/components/the-hospital/medtech.php';
require ROHA_THEME_DIR . '/components/the-hospital/accred.php';
// require ROHA_THEME_DIR . '/components/the-hospital/progress.php';
require ROHA_THEME_DIR . '/components/the-hospital/partners.php';
?>

<?php get_footer(); ?>
