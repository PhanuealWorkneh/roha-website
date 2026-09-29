<?php
/**
 * Single template for the "press_release" post type.
 */

get_header( 'home' );
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-press.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Press Release Components -->
<?php
require ROHA_THEME_DIR . '/components/common/press-header.php';
require ROHA_THEME_DIR . '/components/common/press-image.php';
require ROHA_THEME_DIR . '/components/common/press-body.php';

// Custom Page Components (Custom Fields > Page Components) — per-release,
// so this appears only on the specific release an editor adds them to.
roha_render_page_builder( 'page_builder_v2' );

require ROHA_THEME_DIR . '/components/common/press-more.php';
?>

<?php endwhile; ?>

<?php get_footer(); ?>
