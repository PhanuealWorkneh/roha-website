<?php get_header(); ?>

<style>
<?php require ROHA_THEME_DIR . '/components/gallery/gallery.css'; ?>
</style>

<!-- Gallery Components -->
<?php
require ROHA_THEME_DIR . '/components/gallery/hero.php';
require ROHA_THEME_DIR . '/components/gallery/filters.php';
require ROHA_THEME_DIR . '/components/gallery/photos.php';
require ROHA_THEME_DIR . '/components/gallery/videos.php';
require ROHA_THEME_DIR . '/components/gallery/events.php';
require ROHA_THEME_DIR . '/components/gallery/construction.php';
?>

<?php get_footer(); ?>
