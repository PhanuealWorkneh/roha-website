<?php
/**
 * ========== RESOURCE DETAILS ==========
 * Deliberately minimal: category, title, and a link to the file — the
 * resource post itself only has those three things to edit.
 */
$roha_resource_terms    = get_the_terms( get_the_ID(), 'resource_category' );
$roha_resource_category = ( $roha_resource_terms && ! is_wp_error( $roha_resource_terms ) ) ? $roha_resource_terms[0]->name : '';

$roha_resource_file     = get_field( 'resource_file' );
$roha_resource_file_url = ! empty( $roha_resource_file['url'] ) ? $roha_resource_file['url'] : '';
?>
<div class="resource-single">
    <?php if ( $roha_resource_category ) : ?>
    <div class="resource-single-category"><?php echo esc_html( $roha_resource_category ); ?></div>
    <?php endif; ?>

    <h1><?php the_title(); ?></h1>

    <?php if ( $roha_resource_file_url ) : ?>
    <a href="<?php echo esc_url( $roha_resource_file_url ); ?>" class="resource-single-btn" target="_blank" rel="noopener noreferrer">Download ↓</a>
    <?php else : ?>
    <p class="resource-single-pending">No file uploaded yet.</p>
    <?php endif; ?>

    <br>
    <a href="<?php echo esc_url( roha_page_url( 'resources' ) ); ?>" class="resource-single-back">← Back to Resources</a>
</div>
