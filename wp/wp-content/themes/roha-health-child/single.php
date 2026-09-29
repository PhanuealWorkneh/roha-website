<?php
/**
 * Generic single-post template — the final fallback in WordPress's
 * template hierarchy for any post without a more specific
 * single-{post_type}.php (news, resource, gallery_item, press_release,
 * and milestone each have their own — see single-news.php etc.). Only
 * fires for standard blog posts ('post'), if any exist.
 */

get_header();
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-article.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Post Components -->
<?php
require ROHA_THEME_DIR . '/components/common/generic-header.php';
require ROHA_THEME_DIR . '/components/common/article-image.php';
require ROHA_THEME_DIR . '/components/common/article-body.php';
require ROHA_THEME_DIR . '/components/common/generic-more.php';
?>

<?php endwhile; ?>

<?php get_footer(); ?>
