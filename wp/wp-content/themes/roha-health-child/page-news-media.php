<?php
/**
 * Template Name: News & Media
 *
 * gallery.php's tile groups (Events, Construction Updates, Logo Files,
 * Others) are still static placeholders — the gallery_item post type is
 * registered (inc/post-types.php) but this section hasn't been wired to
 * query it yet; that's a follow-up pass, same as page-gallery.php and
 * page-resources.php.
 */
get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/news-media/news.css'; ?>
</style>

<!-- News & Media Page Components -->
<?php
require ROHA_THEME_DIR . '/components/news-media/hero.php';
require ROHA_THEME_DIR . '/components/news-media/featured.php';
require ROHA_THEME_DIR . '/components/news-media/grid.php';
require ROHA_THEME_DIR . '/components/news-media/archive.php';
require ROHA_THEME_DIR . '/components/news-media/gallery.php';
require ROHA_THEME_DIR . '/components/news-media/newsletter.php';
?>

<?php get_footer(); ?>
