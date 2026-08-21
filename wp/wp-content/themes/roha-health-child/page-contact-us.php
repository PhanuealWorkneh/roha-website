<?php
/**
 * Template Name: Contact Us
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/contact/contact.css'; ?>
</style>

<!-- Contact Page Components -->
<?php
require ROHA_THEME_DIR . '/components/contact/hero.php';
require ROHA_THEME_DIR . '/components/contact/details.php';
require ROHA_THEME_DIR . '/components/contact/form.php';
require ROHA_THEME_DIR . '/components/contact/newsletter.php';
?>

<?php get_footer(); ?>
