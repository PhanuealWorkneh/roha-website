<?php
/**
 * Template for the built-in "category" taxonomy (/category/{slug}/), which
 * WordPress registers on the core "post" post type regardless of this theme
 * using custom post types (news, press_release, ...) for everything else.
 * Falls back to archive.php's layout so it stays visually consistent.
 */

get_header();

$roha_term             = get_queried_object();
$roha_archive_eyebrow  = 'Category';
$roha_archive_heading  = single_cat_title( '', false );
$roha_archive_sub      = ( $roha_term instanceof WP_Term ) ? term_description( $roha_term ) : '';
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/archive.css'; ?>
</style>

<?php require ROHA_THEME_DIR . '/components/common/archive-hero.php'; ?>
<?php require ROHA_THEME_DIR . '/components/common/archive-loop.php'; ?>

<?php get_footer(); ?>
