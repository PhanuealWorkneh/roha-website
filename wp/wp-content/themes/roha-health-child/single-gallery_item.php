<?php
/**
 * Single template for the "gallery_item" post type (see inc/post-types.php).
 * Renders at /gallery/{slug}/.
 */

get_header( 'home' );
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-gallery.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Gallery Item Components -->
<?php
require ROHA_THEME_DIR . '/components/common/gallery-item-header.php';
require ROHA_THEME_DIR . '/components/common/gallery-item-media.php';
require ROHA_THEME_DIR . '/components/common/gallery-item-body.php';
?>

<?php endwhile; ?>

<?php get_footer( 'home' ); ?>
