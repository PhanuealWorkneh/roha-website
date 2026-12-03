<?php
/**
 * ========== MILESTONE HEADER ==========
 * Pulled from the current milestone post in the Loop. Date and short
 * caption come from the "Milestone Details" ACF group (see
 * inc/post-types.php and components/progress/scrollytelling.php).
 */
$roha_milestone_terms = get_the_terms( get_the_ID(), 'milestone_category' );
$roha_milestone_tag   = ( $roha_milestone_terms && ! is_wp_error( $roha_milestone_terms ) ) ? $roha_milestone_terms[0]->name : '';
$roha_milestone_date  = get_field( 'milestone_date' );
$roha_milestone_short = get_field( 'milestone_short_title' );
?>
<!-- MILESTONE HEADER -->
<header class="milestone-header">
    <div class="milestone-header-inner">
        <a href="<?php echo esc_url( roha_page_url( 'progress-milestones' ) ); ?>" class="milestone-back-link">← Back to Progress &amp; Milestones</a>
        <div class="milestone-meta">
            <?php if ( $roha_milestone_tag ) : ?>
            <span class="milestone-tag"><?php echo esc_html( $roha_milestone_tag ); ?></span>
            <?php endif; ?>
            <?php if ( $roha_milestone_date ) : ?>
            <span class="milestone-date"><?php echo esc_html( $roha_milestone_date ); ?></span>
            <?php endif; ?>
        </div>
        <h1 class="milestone-title"><?php the_title(); ?></h1>
        <?php if ( $roha_milestone_short ) : ?>
        <p class="milestone-subtitle"><?php echo esc_html( $roha_milestone_short ); ?></p>
        <?php endif; ?>
    </div>
</header>
