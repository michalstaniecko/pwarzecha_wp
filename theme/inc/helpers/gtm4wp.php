<?php
/**
 * GTM4WP (`duracelltomi-google-tag-manager`) only on production (#83, ADR 0006).
 *
 * The container ID is set only on production, as `GTM4WP_HARDCODED_GTM_ID` in wp-config.php (a
 * database option would travel from stage with the migration). Outside production the theme
 * suppresses the plugin's front-end output even when the ID is set: zero requests to
 * googletagmanager.com, no dataLayer.
 *
 * Verified against GTM4WP 2.1.1 (`Gtm4wpTest` asserts the 2.x major): the plugin boots its front
 * end on `plugins_loaded` (before the theme) and registers object callbacks of its `GTM4WP\`
 * classes: the container loader and noscript iframe, the data layer, and every integration
 * enabled in its settings (media and form event trackers, WooCommerce, …), which travel with a
 * database migration. Outside production the theme removes all of them on `wp`, whatever the
 * hook; the documented kill switch `gtm4wp_output_container` additionally covers a manual
 * `gtm4wp_the_gtm_tag()` call.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Kill switch of GTM4WP: container loader and noscript iframe only on production.
 *
 * @param bool $output Whether GTM4WP may output the container.
 */
function pw_gtm4wp_output_container( $output ): bool {
	return (bool) $output && pw_is_production();
}
add_filter( 'gtm4wp_output_container', 'pw_gtm4wp_output_container' );

/**
 * Whether a hook callback belongs to GTM4WP: a method of a `GTM4WP\` class (object or static) or
 * a closure defined in the plugin's files.
 *
 * @param mixed $callback Callback as stored in WP_Hook.
 */
function pw_gtm4wp_owns_callback( $callback ): bool {
	if ( is_array( $callback ) && isset( $callback[0] ) ) {
		$owner = is_object( $callback[0] ) ? get_class( $callback[0] ) : (string) $callback[0];
		return str_starts_with( ltrim( $owner, '\\' ), 'GTM4WP\\' );
	}
	if ( $callback instanceof Closure && defined( 'GTM4WP_PATH' ) ) {
		$file = ( new ReflectionFunction( $callback ) )->getFileName();
		return is_string( $file ) && str_starts_with( wp_normalize_path( $file ), wp_normalize_path( (string) GTM4WP_PATH ) );
	}
	return false;
}

/**
 * Outside production removes every GTM4WP callback from every hook, so the plugin prints nothing
 * on the front end (no loader, no data layer, no integration scripts). Runs on `wp`: after the
 * plugin booted, before any output (REST requests are served before `wp`).
 */
function pw_gtm4wp_unhook(): void {
	global $wp_filter;

	if ( pw_is_production() || ! defined( 'GTM4WP_VERSION' ) ) {
		return;
	}

	foreach ( $wp_filter as $hook => $wp_hook ) {
		foreach ( $wp_hook->callbacks as $priority => $callbacks ) {
			foreach ( $callbacks as $entry ) {
				if ( pw_gtm4wp_owns_callback( $entry['function'] ) ) {
					remove_filter( (string) $hook, $entry['function'], $priority );
				}
			}
		}
	}
}
add_action( 'wp', 'pw_gtm4wp_unhook' );
