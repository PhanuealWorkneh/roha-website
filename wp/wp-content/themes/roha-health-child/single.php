<?php
/**
 * Single template for the "news" post type (see functions.php).
 * Renders at /news/{slug}/.
 */

$activeNav = 'news';

get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-article.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Article Components -->
<?php
require ROHA_THEME_DIR . '/components/common/article-header.php';
require ROHA_THEME_DIR . '/components/common/article-image.php';
require ROHA_THEME_DIR . '/components/common/article-body.php';
require ROHA_THEME_DIR . '/components/common/article-more.php';
?>

<?php endwhile; ?>

<?php get_footer( 'home' ); ?>
