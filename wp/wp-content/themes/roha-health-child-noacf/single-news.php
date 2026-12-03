<?php
/**
 * Single template for the "news" post type.
 */

get_header( 'home' );
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-article.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single News Article Components -->
<?php
require ROHA_THEME_DIR . '/components/common/article-header.php';
require ROHA_THEME_DIR . '/components/common/article-image.php';
require ROHA_THEME_DIR . '/components/common/article-body.php';

// Custom Page Components (Custom Fields > Page Components) — per-article,
// so this appears only on the specific article an editor adds them to,
// not on every news article.
roha_render_page_builder( 'page_builder_v2' );

require ROHA_THEME_DIR . '/components/common/article-more.php';
?>

<?php endwhile; ?>

<?php get_footer(); ?>
