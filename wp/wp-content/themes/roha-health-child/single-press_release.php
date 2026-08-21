<?php
/**
 * Single template for the "press_release" post type.
 */

get_header( 'home' );
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/single-press.css'; ?>
</style>

<?php while ( have_posts() ) : the_post(); ?>

<!-- Single Press Release Components -->
<?php
require ROHA_THEME_DIR . '/components/common/press-header.php';
require ROHA_THEME_DIR . '/components/common/press-body.php';
require ROHA_THEME_DIR . '/components/common/press-more.php';
?>

<?php endwhile; ?>

<?php get_footer( 'home' ); ?>
