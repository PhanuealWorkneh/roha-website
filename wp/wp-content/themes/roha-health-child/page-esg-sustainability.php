<?php
/**
 * Template Name: ESG & Sustainability
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/esg/esg.css'; ?>
</style>

<!-- ESG Page Components -->
<?php
require ROHA_THEME_DIR . '/components/esg/hero.php';
require ROHA_THEME_DIR . '/components/esg/intro.php';
require ROHA_THEME_DIR . '/components/esg/objectives.php';
require ROHA_THEME_DIR . '/components/esg/policy.php';
require ROHA_THEME_DIR . '/components/esg/forest.php';
require ROHA_THEME_DIR . '/components/esg/community.php';
require ROHA_THEME_DIR . '/components/esg/safety.php';
require ROHA_THEME_DIR . '/components/esg/disclosure.php';
?>

<?php get_footer(); ?>
