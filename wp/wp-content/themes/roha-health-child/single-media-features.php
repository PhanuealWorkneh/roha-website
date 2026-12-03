<?php
/**
 * Single template for the "media-features" post type. Same layout as
 * single-press_release.php — the image and body partials are shared.
 */

get_header( 'home' );
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-press.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Media Feature Components -->
<?php
require ROHA_THEME_DIR . '/components/common/media-feature-header.php';
require ROHA_THEME_DIR . '/components/common/press-image.php';
require ROHA_THEME_DIR . '/components/common/press-body.php';

// Custom Page Components (Custom Fields > Page Components) — per-feature,
// so this appears only on the specific feature an editor adds them to.
roha_render_page_builder( 'page_builder_v2' );

require ROHA_THEME_DIR . '/components/common/media-feature-more.php';
?>

<?php endwhile; ?>

<?php get_footer(); ?>
