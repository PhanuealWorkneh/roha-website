<?php
/**
 * WordPress core drop-in: custom template for an unhandled PHP fatal error.
 *
 * Core loads this file automatically (see WP_Fatal_Error_Handler::display_error_template())
 * whenever a fatal error occurs anywhere on the site — in a theme OR a plugin —
 * instead of a blank white screen. It replaces core's generic "technical
 * difficulties" message with Roha Health branding.
 *
 * Deliberately static: no theme, plugin, or database calls, since this can run
 * before WordPress has finished bootstrapping. Lives in wp-content/ (the only
 * location core will look for it), so it never touches any theme, including
 * roha-health-child.
 *
 * Core's own Recovery Mode (pausing the broken plugin/theme and emailing the
 * site admin a recovery link) still happens exactly as before; this file only
 * changes what visitors see.
 */

if ( ! headers_sent() ) {
	http_response_code( 500 );
	header( 'Retry-After: 3600' );
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Roha Health &mdash; Temporarily Unavailable</title>
<style>
	html {
		min-height: 100%;
		background: radial-gradient(120% 140% at 18% -10%, rgba(72, 191, 183, 0.92) 0%, rgba(0, 126, 118, 0.98) 38%, rgba(0, 56, 84, 1) 100%),
			linear-gradient(90deg, #48BFB7 0%, #007E76 52%, #003854 100%);
	}
	body {
		margin: 0;
		min-height: 100vh;
		display: flex;
		align-items: center;
		justify-content: center;
		font-family: Georgia, 'Times New Roman', serif;
		font-weight: 300;
		color: #ffffff;
		text-align: center;
		padding: 24px;
		box-sizing: border-box;
	}
	.wrap { max-width: 520px; }
	.brand {
		font-family: Arial, Helvetica, sans-serif;
		font-size: 1.2rem;
		font-weight: 700;
		letter-spacing: 0.02em;
		margin: 0 0 32px;
	}
	h1 {
		font-family: Arial, Helvetica, sans-serif;
		font-size: clamp(1.5rem, 4vw, 2rem);
		font-weight: 700;
		margin: 0 0 16px;
	}
	p {
		font-size: 1.05rem;
		line-height: 1.6;
		color: rgba(255, 255, 255, 0.75);
		margin: 0 0 8px;
	}
	.contact { margin-top: 24px; font-size: 0.95rem; }
	a { color: #ffffff; }
</style>
</head>
<body>
	<div class="wrap">
		<p class="brand">Roha Health</p>
		<h1>We&rsquo;ll be back shortly</h1>
		<p>We&rsquo;re experiencing a temporary technical issue.</p>
		<p>Our team has been notified and is already working on it.</p>
		<p class="contact">
			Need immediate assistance? Contact us at
			<a href="mailto:info@rohamedicalcampus.com">info@rohamedicalcampus.com</a>
		</p>
	</div>
</body>
</html>
<?php
exit;
