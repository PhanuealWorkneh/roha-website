<?php
/**
 * Single catch-all template: this theme has no other template files,
 * so every request (front page, posts, 404s) renders this holding page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<main class="rhm-main">
		<div class="rhm-card">
			<img class="rhm-logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/roha-logo-white.png' ); ?>" alt="Roha Health">

			<svg class="rhm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
			</svg>

			<h1 class="rhm-title">We&rsquo;ll be back shortly</h1>
			<p class="rhm-message">We&rsquo;re currently performing scheduled maintenance on our website.</p>
			<p class="rhm-message">Thanks for your patience &mdash; please check back soon.</p>

			<p class="rhm-contact">
				Need immediate assistance? Contact us at
				<a href="mailto:info@rohamedicalcampus.com">info@rohamedicalcampus.com</a>
			</p>
		</div>
	</main>

	<footer class="rhm-footer">
		<div class="footer-brand">
			<img class="footer-logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/roha-logo-white.png' ); ?>" alt="Roha Health" height="40">
			<h3>Roha Advanced Multispecialty Hospital</h3>
			<p>A world-class 300-bed hospital under development in Addis Ababa, Ethiopia.</p>
			<address>
				379 Cape Verde Street, A4 Building, 1st Floor, Addis Ababa<br>
				<a href="tel:+251116393910">+251 11 639 3910</a><br>
				<a href="mailto:info@rohamedicalcampus.com">info@rohamedicalcampus.com</a>
			</address>
			<div class="footer-social">
				<a href="https://www.linkedin.com/company/roha-medical-campus/posts/?feedView=all" class="footer-social-link" aria-label="LinkedIn" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.03-1.85-3.03-1.85 0-2.14 1.45-2.14 2.94v5.66H9.36V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45z"/></svg>
				</a>
				<a href="https://x.com/RohaMedCampus" class="footer-social-link" aria-label="X" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.6 10.6 20.3 3h-1.6l-5.8 6.6L8.3 3H3l7 10.1L3 21h1.6l6.1-7 4.9 7H21l-7.4-10.4zM11.4 13.2l-.7-1L5.1 4.2h2.5l4.5 6.5.7 1 5.9 8.4h-2.5l-4.8-6.9z"/></svg>
				</a>
				<a href="https://web.facebook.com/RohaMedicalCampus" class="footer-social-link" aria-label="Facebook" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06C2 17.08 5.66 21.23 10.44 22v-7.03H7.9v-2.91h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.91h-2.34V22C18.34 21.23 22 17.08 22 12.06z"/></svg>
				</a>
				<a href="https://www.instagram.com/rohamedicalcampus" class="footer-social-link" aria-label="Instagram" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2c-2.72 0-3.06.01-4.12.06-1.06.05-1.79.22-2.43.47-.66.26-1.22.6-1.77 1.16-.56.55-.9 1.11-1.16 1.77-.25.64-.42 1.37-.47 2.43C2 8.94 2 9.28 2 12s.01 3.06.06 4.12c.05 1.06.22 1.79.47 2.43.26.66.6 1.22 1.16 1.77.55.56 1.11.9 1.77 1.16.64.25 1.37.42 2.43.47C8.94 22 9.28 22 12 22s3.06-.01 4.12-.06c1.06-.05 1.79-.22 2.43-.47.66-.26 1.22-.6 1.77-1.16.56-.55.9-1.11 1.16-1.77.25-.64.42-1.37.47-2.43.05-1.06.06-1.4.06-4.12s-.01-3.06-.06-4.12c-.05-1.06-.22-1.79-.47-2.43-.26-.66-.6-1.22-1.16-1.77-.55-.56-1.11-.9-1.77-1.16-.64-.25-1.37-.42-2.43-.47C15.06 2.01 14.72 2 12 2zm0 1.8c2.67 0 2.99.01 4.04.06.98.04 1.5.21 1.86.34.47.18.8.4 1.15.75.35.35.57.68.75 1.15.13.36.29.88.34 1.86.05 1.05.06 1.37.06 4.04s-.01 2.99-.06 4.04c-.04.98-.21 1.5-.34 1.86-.18.47-.4.8-.75 1.15-.35.35-.68.57-1.15.75-.36.13-.88.29-1.86.34-1.05.05-1.37.06-4.04.06s-2.99-.01-4.04-.06c-.98-.04-1.5-.21-1.86-.34-.47-.18-.8-.4-1.15-.75-.35-.35-.57-.68-.75-1.15-.13-.36-.29-.88-.34-1.86C3.81 14.99 3.8 14.67 3.8 12s.01-2.99.06-4.04c.04-.98.21-1.5.34-1.86.18-.47.4-.8.75-1.15.35-.35.68-.57 1.15-.75.36-.13.88-.29 1.86-.34C9.01 3.81 9.33 3.8 12 3.8zm0 3.06a5.14 5.14 0 1 0 0 10.28 5.14 5.14 0 0 0 0-10.28zm0 8.48a3.34 3.34 0 1 1 0-6.68 3.34 3.34 0 0 1 0 6.68zm5.34-8.68a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 0 1 2.4 0z"/></svg>
				</a>
			</div>
		</div>
		<p class="footer-bottom">&copy; <?php echo esc_html( date( 'Y' ) ); ?> Roha Health. All rights reserved.</p>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
