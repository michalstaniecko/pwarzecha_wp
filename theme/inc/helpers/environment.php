<?php
/**
 * Environment: production vs everything else (#83, ADR 0006).
 *
 * Production is decided by the `WP_ENVIRONMENT_TYPE` constant in wp-config.php (Playground and
 * wp-env `local`, stage `staging`, Zenbox `production`), never by the `blog_public` option: options
 * travel from stage to production with the migration plugin.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether this is the production site. Filter `pw/is_production` (tests).
 */
function pw_is_production(): bool {
	return (bool) apply_filters( 'pw/is_production', 'production' === wp_get_environment_type() );
}

/**
 * Meta robots outside production: only `noindex, nofollow`. Runs last, after Yoast
 * (`PHP_INT_MAX - 10`), so no plugin can turn indexing back on. Production: untouched.
 *
 * @param array<string, bool|string> $robots Directives from core and plugins.
 * @return array<string, bool|string>
 */
function pw_robots_directives( array $robots ): array {
	if ( pw_is_production() ) {
		return $robots;
	}
	return array(
		'noindex'  => true,
		'nofollow' => true,
	);
}
add_filter( 'wp_robots', 'pw_robots_directives', PHP_INT_MAX );

/**
 * Header `X-Robots-Tag: noindex, nofollow` on every front-end response outside production (also files
 * and feeds that have no meta robots).
 *
 * @param array<string, string> $headers Response headers.
 * @return array<string, string>
 */
function pw_robots_header( array $headers ): array {
	if ( ! pw_is_production() ) {
		$headers['X-Robots-Tag'] = 'noindex, nofollow';
	}
	return $headers;
}
add_filter( 'wp_headers', 'pw_robots_header', PHP_INT_MAX );

/**
 * File robots.txt outside production: disallow everything. Replaces the whole file, after Yoast
 * (priority 99999) adds its block. Production: untouched.
 *
 * @param string $output robots.txt from core and plugins.
 */
function pw_robots_txt( $output ): string {
	return pw_is_production() ? (string) $output : "User-agent: *\nDisallow: /\n";
}
add_filter( 'robots_txt', 'pw_robots_txt', PHP_INT_MAX );

/**
 * On production `blog_public` is always 1: "discourage search engines" switched on on stage
 * must not make production invisible after the migration (ADR 0006).
 *
 * @param mixed $value Short-circuit value (false = read the database).
 * @return mixed
 */
function pw_blog_public( $value ) {
	return pw_is_production() ? '1' : $value;
}
add_filter( 'pre_option_blog_public', 'pw_blog_public' );
