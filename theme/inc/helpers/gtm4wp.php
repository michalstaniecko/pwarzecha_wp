<?php
/**
 * GTM4WP (`duracelltomi-google-tag-manager`) only on production (#83, ADR 0006).
 *
 * The container ID is set only on production, as `GTM4WP_HARDCODED_GTM_ID` in wp-config.php (a
 * database option would travel from stage with the migration). Outside production the theme
 * suppresses the plugin's front-end output even when the ID is set: zero requests to
 * googletagmanager.com, no dataLayer.
 *
 * Verified against GTM4WP 2.1.1: the plugin boots its front end on `plugins_loaded` (before the
 * theme), `\GTM4WP\Plugin::instance()->frontend()` exposes the ContainerCode (wp_head loader,
 * body/footer noscript iframe) and DataLayer (pushes) services whose hooks we remove; the
 * documented kill switch `gtm4wp_output_container` additionally covers a manual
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
 * Outside production removes every front-end hook of GTM4WP's container and data layer
 * services. Runs on `wp`: after the plugin booted, before any output.
 */
function pw_gtm4wp_unhook(): void {
	if ( pw_is_production() || ! class_exists( '\GTM4WP\Plugin' ) ) {
		return;
	}
	$frontend = \GTM4WP\Plugin::instance()->frontend();
	if ( null === $frontend ) {
		return; // wp-admin, REST: no front end booted.
	}

	$services = array( $frontend->container(), $frontend->datalayer() );
	foreach ( array( 'wp_head', 'wp_body_open', 'body_open', 'wp_footer', 'wp_enqueue_scripts', 'wp_print_footer_scripts' ) as $hook ) {
		foreach ( $services as $service ) {
			foreach ( get_class_methods( $service ) as $method ) {
				$callback = array( $service, $method );
				$priority = has_action( $hook, $callback );
				if ( false !== $priority ) {
					remove_action( $hook, $callback, $priority );
				}
			}
		}
	}
}
add_action( 'wp', 'pw_gtm4wp_unhook' );
