<?php
/**
 * Plugin Name: Roha Lockdown
 * Description: Turns off all automatic updates and stops plugin/theme files from being written from wp-admin (no file editor, no install/update/delete). To update plugins temporarily, add define( 'ROHA_ALLOW_FILE_MODS', true ); to wp-config.php, do the updates, then remove it.
 *
 * Lives in mu-plugins (not wp-config.php) so it travels with All-in-One WP Migration exports.
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * 1. Automatic updates: core, plugins, themes, translations — all off.
 * ------------------------------------------------------------------------- */
add_filter( 'automatic_updater_disabled', '__return_true' );
add_filter( 'auto_update_core', '__return_false' );
add_filter( 'allow_major_auto_core_updates', '__return_false' );
add_filter( 'allow_minor_auto_core_updates', '__return_false' );
add_filter( 'allow_dev_auto_core_updates', '__return_false' );
add_filter( 'auto_update_plugin', '__return_false' );
add_filter( 'auto_update_theme', '__return_false' );
add_filter( 'auto_update_translation', '__return_false' );
add_filter( 'auto_core_update_send_email', '__return_false' );

// Hide the "Enable auto-updates" links on the Plugins / Themes screens.
add_filter( 'plugins_auto_update_enabled', '__return_false' );
add_filter( 'themes_auto_update_enabled', '__return_false' );

/* ---------------------------------------------------------------------------
 * 2. Write restriction.
 *    - Always: no Theme/Plugin File Editor in wp-admin.
 *    - Unless ROHA_ALLOW_FILE_MODS is true: no installing, updating, uploading
 *      or deleting plugins/themes, and no core updates from the dashboard.
 *      Activating/deactivating already-installed plugins still works.
 * ------------------------------------------------------------------------- */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

add_filter(
	'file_mod_allowed',
	function ( $allowed, $context ) {
		if ( defined( 'ROHA_ALLOW_FILE_MODS' ) && ROHA_ALLOW_FILE_MODS ) {
			return $allowed;
		}
		return false;
	},
	10,
	2
);
