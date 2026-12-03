<?php
/**
 * ========== EXPLORE ROHA HEALTH (PREVIEW CARDS) ==========
 * Content editable on the front page's edit screen, Explore Roha Health tab.
 */

$roha_preview_heading   = get_field( 'preview_heading' ) ?: 'Explore Roha Health';
$roha_preview_eyebrow   = get_field( 'preview_eyebrow' ) ?: 'Discover <em class="text-white">Every Part</em> of the Facility';
$roha_preview_lead_text = get_field( 'preview_lead_text' ) ?: 'A preview of everything that makes Roha Health a transformative healthcare destination.';

$roha_preview_cards = get_field( 'preview_cards' );

if ( ! $roha_preview_cards ) {
	$roha_preview_cards = array(
		array(
			'icon_class'   => 'fas fa-building',
			'title'        => 'About Roha Health',
			'description'  => 'Learn about our mission, vision, executive leadership, and the Roha Health Foundation.',
			'link'         => roha_page_url( 'about-roha-health' ),
			'is_large'     => false,
			'button_label' => '',
		),
		array(
			'icon_class'   => 'fas fa-hospital',
			'title'        => 'The Hospital',
			'description'  => 'Learn more about the centers of excellence, planned services, and world-class partners.',
			'link'         => roha_page_url( 'the-hospital' ),
			'is_large'     => false,
			'button_label' => '',
		),
		array(
			'icon_class'   => 'fas fa-seedling',
			'title'        => 'ESG &amp; Sustainability',
			'description'  => 'Our commitment to environmental stewardship, social impact, and governance.',
			'link'         => roha_page_url( 'esg-sustainability' ),
			'is_large'     => false,
			'button_label' => '',
		),
		array(
			'icon_class'   => 'fas fa-chart-line',
			'title'        => 'Milestones &amp; Timeline',
			'description'  => 'Follow the journey from groundbreaking to mock-up rooms, to commissioning.',
			'link'         => roha_page_url( 'progress-milestones' ),
			'is_large'     => false,
			'button_label' => '',
		),
		array(
			'icon_class'   => 'fas fa-newspaper',
			'title'        => 'News &amp; Media',
			'description'  => 'Stay informed with project updates, announcements, insights and press releases.',
			'link'         => roha_page_url( 'news-media' ),
			'is_large'     => false,
			'button_label' => '',
		),
		array(
			'icon_class'   => '',
			'title'        => 'Contact Us',
			'description'  => "Questions about the project, partnerships, or media inquiries? We'd love to hear from you.",
			'link'         => roha_page_url( 'contact-us' ),
			'is_large'     => true,
			'button_label' => 'Get In Touch',
		),
	);
}
?>
<section class="preview-section py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="mb-3"><?php echo esc_html( $roha_preview_heading ); ?></h2>
            <span class="section-eyebrow"><?php echo wp_kses_post( $roha_preview_eyebrow ); ?></span>
            <p class="lead mx-auto text-white"><?php echo esc_html( $roha_preview_lead_text ); ?></p>
        </div>

        <div class="row g-4">
            <?php foreach ( $roha_preview_cards as $roha_card ) :
                $roha_card_url = is_array( $roha_card['link'] ) ? ( $roha_card['link']['url'] ?? '#' ) : ( $roha_card['link'] ?: '#' );
                ?>

            <?php if ( ! empty( $roha_card['is_large'] ) ) : ?>
            <!-- Large card -->
            <div class="col-lg-12">
                <a href="<?php echo esc_url( $roha_card_url ); ?>" class="preview-card preview-card-large">
                    <div>
                        <h3><?php echo wp_kses_post( $roha_card['title'] ); ?></h3>
                        <p><?php echo esc_html( $roha_card['description'] ); ?></p>
                    </div>
                    <div class="preview-contact-btn"><?php echo esc_html( $roha_card['button_label'] ); ?></div>
                </a>
            </div>
            <?php else : ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?php echo esc_url( $roha_card_url ); ?>" class="preview-card">
                    <?php if ( ! empty( $roha_card['icon_class'] ) ) : ?>
                    <div class="preview-icon">
                        <i class="<?php echo esc_attr( $roha_card['icon_class'] ); ?>"></i>
                    </div>
                    <?php endif; ?>
                    <h3><?php echo wp_kses_post( $roha_card['title'] ); ?></h3>
                    <p><?php echo esc_html( $roha_card['description'] ); ?></p>
                    <span>Explore →</span>
                </a>
            </div>
            <?php endif; ?>

            <?php endforeach; ?>
        </div>

    </div>
</section>
