<?php
/**
 * Single template for the "gallery_item" post type (see inc/post-types.php).
 * Renders at /gallery/{slug}/.
 */

get_header( 'home' );
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-gallery.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Gallery Item Components -->
<?php
require ROHA_THEME_DIR . '/components/common/gallery-item-header.php';
require ROHA_THEME_DIR . '/components/common/gallery-item-body.php';
require ROHA_THEME_DIR . '/components/common/gallery-item-media.php';

// Custom Page Components (Custom Fields > Page Components) — per-item, so
// this appears only on the specific gallery item an editor adds them to.
roha_render_page_builder( 'page_builder_v2' );

require ROHA_THEME_DIR . '/components/common/gallery-item-more.php';
?>

<?php endwhile; ?>

<?php get_footer(); ?>
