<?php
/**
 * ========== NEWSLETTER ==========
 * Content editable on the front page's edit screen, Newsletter CTA tab.
 */

$roha_cta_heading     = get_field( 'cta_heading' ) ?: 'Stay part of <em>the story</em>';
$roha_cta_text        = get_field( 'cta_text' ) ?: 'Join our community and receive construction milestones, news, and updates as this facility comes to life.';
$roha_cta_placeholder = get_field( 'cta_form_placeholder' ) ?: 'Your email address';
$roha_cta_button      = get_field( 'cta_button_label' ) ?: 'Subscribe';
?>
<div class="newsletter" id="contact">
  <div class="newsletter-inner fade-up">
    <h2><?php echo wp_kses_post( $roha_cta_heading ); ?></h2>
    <p><?php echo esc_html( $roha_cta_text ); ?></p>
    <div class="newsletter-form">
      <input type="email" placeholder="<?php echo esc_attr( $roha_cta_placeholder ); ?>">
      <button><?php echo esc_html( $roha_cta_button ); ?></button>
    </div>
  </div>
</div>
