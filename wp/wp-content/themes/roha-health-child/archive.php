<?php
/**
 * Fallback archive template. Handles anything WordPress doesn't have a more
 * specific template for: custom post type archives (news, press_release,
 * gallery_item, resource — none currently expose has_archive, but this
 * covers them if that changes), custom taxonomy term archives (news_category,
 * gallery_category, resource_category), tags, author pages, and date
 * archives. The built-in "category" taxonomy uses category.php instead.
 */

get_header();

$roha_archive_eyebrow = 'Archive';
$roha_archive_heading = wp_strip_all_tags( get_the_archive_title() );
$roha_archive_sub     = '';

if ( is_post_type_archive() ) {
    $roha_post_type_obj = get_queried_object();
    if ( $roha_post_type_obj ) {
        $roha_archive_eyebrow = $roha_post_type_obj->labels->name;
        $roha_archive_heading = $roha_post_type_obj->labels->name;
        $roha_archive_sub     = $roha_post_type_obj->description;
    }
} elseif ( is_tax() || is_tag() ) {
    $roha_term = get_queried_object();
    if ( $roha_term instanceof WP_Term ) {
        $roha_taxonomy_obj     = get_taxonomy( $roha_term->taxonomy );
        $roha_archive_eyebrow  = $roha_taxonomy_obj ? $roha_taxonomy_obj->labels->singular_name : 'Tag';
        $roha_archive_heading  = $roha_term->name;
        $roha_archive_sub      = term_description( $roha_term );
    }
} elseif ( is_author() ) {
    $roha_archive_eyebrow = 'Author';
    $roha_archive_heading = get_the_author();
} elseif ( is_date() ) {
    $roha_archive_eyebrow = 'Date';
    $roha_archive_heading = get_the_date( 'F Y' );
}
?>

<style>
<?php require ROHA_THEME_DIR . '/components/common/archive.css'; ?>
</style>

<?php require ROHA_THEME_DIR . '/components/common/archive-hero.php'; ?>
<?php require ROHA_THEME_DIR . '/components/common/archive-loop.php'; ?>

<?php get_footer(); ?>
