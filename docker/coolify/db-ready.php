<?php
/**
 * Exit 0 when the database from WORDPRESS_DB_* accepts connections, 1 otherwise.
 * Used by docker/coolify/entrypoint.sh (pw_wait_for_db) before any WP-CLI call (#81).
 *
 * @package PW
 */

// phpcs:disable WordPress.DB.RestrictedFunctions -- runs before WordPress exists, no $wpdb yet.

$pw_host = (string) getenv( 'WORDPRESS_DB_HOST' );
if ( '' === $pw_host ) {
	$pw_host = 'mysql';
}
$pw_port = 3306;
if ( preg_match( '/^(.+):(\d+)$/', $pw_host, $pw_m ) ) {
	$pw_host = $pw_m[1];
	$pw_port = (int) $pw_m[2];
}

mysqli_report( MYSQLI_REPORT_OFF );
$pw_db = @mysqli_connect( // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- the exit code is the result.
	$pw_host,
	(string) getenv( 'WORDPRESS_DB_USER' ),
	(string) getenv( 'WORDPRESS_DB_PASSWORD' ),
	(string) getenv( 'WORDPRESS_DB_NAME' ),
	$pw_port
);

exit( $pw_db ? 0 : 1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- integer exit code.
