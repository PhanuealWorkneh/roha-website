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
</style>

<!-- About Roha Health Page Components -->
<div class="arh-page">
<?php
require ROHA_THEME_DIR . '/components/about-roha-health/hero.php';
require ROHA_THEME_DIR . '/components/about-roha-health/about-health.php';
require ROHA_THEME_DIR . '/components/about-roha-health/about-group.php';
// require ROHA_THEME_DIR . '/components/about-roha-health/leadership.php';
require ROHA_THEME_DIR . '/components/about-roha-health/foundation.php';
require ROHA_THEME_DIR . '/components/about-roha-health/gallery.php';
?>
</div>

<?php get_footer(); ?>
