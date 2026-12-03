<?php
/**
 * ========== LIFE AT ROHA ==========
 * Content editable on this page's edit screen, Culture tab.
 */

$roha_career_culture_eyebrow = get_field( 'career_culture_eyebrow' ) ?: 'Our culture';
$roha_career_culture_heading = get_field( 'career_culture_heading' ) ?: 'Life at Roha';
$roha_career_culture_desc    = get_field( 'career_culture_desc' ) ?: 'A glimpse into how we work — the meetings, the site visits, the outings, and the moments in between that make this team what it is.';
$roha_career_culture_note    = get_field( 'career_culture_note' ) ?: 'Replace each slot with a real photo — candid moments from actual team activities always land better than staged shots.';

$roha_career_culture_photos = get_field( 'career_culture_photos' );
if ( ! $roha_career_culture_photos ) {
	$roha_career_culture_photos = array(
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-3x4-dark.jpg' ), 'caption' => 'Weekly planning session', 'size' => 'tall' ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-1x1-dark.jpg' ), 'caption' => 'Site walk — Bole district', 'size' => 'square' ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-1x1-light.jpg' ), 'caption' => 'Friday catch-up', 'size' => 'square' ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-16x9-dark.jpg' ), 'caption' => 'Team outing — Entoto hills', 'size' => 'wide' ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-16x9-light.jpg' ), 'caption' => 'Foundation community day', 'size' => 'wide' ),
		array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-1x1-dark.jpg' ), 'caption' => 'Skills workshop', 'size' => 'square' ),
	);
}
?>
<!-- LIFE AT ROHA -->
<section class="career-section">
    <div class="career-wrap">
        <div class="career-section-head">
            <div class="career-eyebrow"><?php echo esc_html( $roha_career_culture_eyebrow ); ?></div>
            <h2><?php echo esc_html( $roha_career_culture_heading ); ?></h2>
            <p><?php echo esc_html( $roha_career_culture_desc ); ?></p>
        </div>

        <div class="career-culture-grid">
            <?php foreach ( $roha_career_culture_photos as $roha_photo ) :
                $roha_photo_url  = ! empty( $roha_photo['image']['url'] ) ? $roha_photo['image']['url'] : ROHA_THEME_URI . '/assets/roha-images/placeholders/ph-1x1-dark.jpg';
                $roha_photo_size = ! empty( $roha_photo['size'] ) ? $roha_photo['size'] : 'square';
                ?>
            <div class="career-cp<?php echo 'square' !== $roha_photo_size ? ' ' . esc_attr( $roha_photo_size ) : ''; ?>">
                <img src="<?php echo esc_url( $roha_photo_url ); ?>" alt="<?php echo esc_attr( $roha_photo['caption'] ); ?>">
                <?php if ( ! empty( $roha_photo['caption'] ) ) : ?>
                <span class="career-cp-label"><?php echo esc_html( $roha_photo['caption'] ); ?></span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="career-culture-note"><?php echo esc_html( $roha_career_culture_note ); ?></p>
    </div>
</section>
