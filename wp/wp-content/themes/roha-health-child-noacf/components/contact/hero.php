<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */

$roha_contact_hero_tag = get_field( 'contact_hero_tag' ) ?: 'Contact Us';
$roha_contact_hero_heading = get_field( 'contact_hero_heading' ) ?: 'Let\'s start <em>a conversation</em>';
$roha_contact_hero_sub = get_field( 'contact_hero_sub' ) ?: 'Questions about the Roha Health, partnerships, or press — our team in Addis Ababa is ready to help.';
?>
<!-- HERO -->
<header class="contact-hero">
    <div class="contact-hero-grid">
        <div>
            <div class="contact-hero-tag"><?php echo esc_html( $roha_contact_hero_tag ); ?></div>
            <h1><?php echo wp_kses_post( $roha_contact_hero_heading ); ?></h1>
            <p class="contact-hero-sub"><?php echo esc_html( $roha_contact_hero_sub ); ?></p>
        </div>
    </div>
</header>
