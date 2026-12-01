<?php
/**
 * Plugin Name: PW Preview Mode
 * Description: Stage preview gate (#82, ADR 0006). Only in the Coolify stage image, never in the theme ZIP or wp-env.
 *
 * Token from the PW_PREVIEW_TOKEN environment variable; empty = gate off. `?preview_mode=<token>`
 * sets the `pw_preview` cookie (30 days) and redirects to the same URL without the parameter.
 * Logged-in users, WP-CLI, cron, wp-login.php (healthcheck) and wp-admin/* (incl. admin-ajax.php)
 * pass without a token; REST has no exception for anonymous visitors. Everybody else gets a 403
 * "Strona w przygotowaniu" page without the theme. Every response carries `X-Robots-Tag: noindex, nofollow`.
 *
 * Response shape: PHPStan type alias `PwPreviewResponse` (phpstan.neon.dist, `typeAliases`: a
 * `@phpstan-type` needs a class, this file has only functions).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

const PW_PREVIEW_PARAM  = 'preview_mode';
const PW_PREVIEW_COOKIE = 'pw_preview';
const PW_PREVIEW_TTL    = 30 * 86400; // 30 days.

// Gate decisions (pw_preview_decide()).
const PW_PREVIEW_PASS  = 'pass';  // Serve normally.
const PW_PREVIEW_GRANT = 'grant'; // Set the cookie and redirect.
const PW_PREVIEW_DENY  = 'deny';  // 403 page.

/**
 * Configured token; empty string = gate off.
 */
function pw_preview_token(): string {
	return trim( (string) getenv( 'PW_PREVIEW_TOKEN' ) );
}

/**
 * Value of the preview cookie for a token: never the token itself.
 *
 * @param string $token Configured token.
 */
function pw_preview_cookie_value( string $token ): string {
	return hash( 'sha256', $token . wp_salt( 'auth' ) );
}

/**
 * Gate decision for a request.
 *
 * @param array{cli?: bool, cron?: bool, logged_in?: bool, script?: string, preview_mode?: mixed, cookie?: mixed} $request Request facts (pw_preview_request()).
 * @param string                                                                                                  $token   Configured token.
 * @return string PW_PREVIEW_PASS, PW_PREVIEW_GRANT or PW_PREVIEW_DENY.
 */
function pw_preview_decide( array $request, string $token ): string {
	if ( '' === $token
		|| ! empty( $request['cli'] )
		|| ! empty( $request['cron'] )
		|| ! empty( $request['logged_in'] )
		|| pw_preview_is_open_script( (string) ( $request['script'] ?? '' ) )
	) {
		return PW_PREVIEW_PASS;
	}

	$cookie = $request['cookie'] ?? null;
	$valid  = is_string( $cookie ) && hash_equals( pw_preview_cookie_value( $token ), $cookie );

	$param = $request['preview_mode'] ?? null;
	if ( is_string( $param ) && hash_equals( $token, $param ) ) {
		return PW_PREVIEW_GRANT;
	}

	return $valid ? PW_PREVIEW_PASS : PW_PREVIEW_DENY;
}

/**
 * Whether the executed PHP file is open without a token: the login page (also the healthcheck,
 * #81) and wp-admin, which requires a login on its own. SCRIPT_NAME is the real file, so a
 * pretty permalink can never look like one of them.
 *
 * @param string $script SCRIPT_NAME.
 */
function pw_preview_is_open_script( string $script ): bool {
	return 1 === preg_match( '#(^|/)wp-login\.php$#', $script )
		|| 1 === preg_match( '#(^|/)wp-admin/#', $script );
}

/**
 * Facts about the current request.
 *
 * @return array{cli: bool, cron: bool, logged_in: bool, script: string, preview_mode: mixed, cookie: mixed}
 */
function pw_preview_request(): array {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput -- compared with hash_equals() only, never output.
	return array(
		'cli'          => defined( 'WP_CLI' ) && WP_CLI,
		'cron'         => wp_doing_cron(),
		'logged_in'    => false !== wp_validate_auth_cookie( '', 'logged_in' ),
		'script'       => isset( $_SERVER['SCRIPT_NAME'] ) ? (string) $_SERVER['SCRIPT_NAME'] : '',
		'preview_mode' => isset( $_GET[ PW_PREVIEW_PARAM ] ) ? wp_unslash( $_GET[ PW_PREVIEW_PARAM ] ) : null,
		'cookie'       => isset( $_COOKIE[ PW_PREVIEW_COOKIE ] ) ? wp_unslash( $_COOKIE[ PW_PREVIEW_COOKIE ] ) : null,
	);
	// phpcs:enable
}

/**
 * Response for a request: what pw_preview_send() emits.
 *
 * @param array<string, mixed> $request Request facts (pw_preview_request()).
 * @param string               $token   Configured token.
 * @param string               $uri     Current REQUEST_URI (redirect target after removing the parameter).
 * @return PwPreviewResponse
 */
function pw_preview_response( array $request, string $token, string $uri ): array {
	$decision = pw_preview_decide( $request, $token );
	$response = array(
		'decision' => $decision,
		'status'   => null,
		// Also sent by theme/inc/helpers/environment.php; duplicated on purpose: the gate answers before the theme loads.
		'headers'  => array( 'X-Robots-Tag' => 'noindex, nofollow' ),
		'cookie'   => null,
		'location' => null,
		'body'     => null,
	);

	if ( PW_PREVIEW_GRANT === $decision ) {
		$response['status']                   = 302;
		$response['headers']['Cache-Control'] = 'no-store';
		$response['location']                 = remove_query_arg( PW_PREVIEW_PARAM, $uri );
		$response['cookie']                   = array(
			'name'    => PW_PREVIEW_COOKIE,
			'value'   => pw_preview_cookie_value( $token ),
			'options' => array(
				'expires'  => time() + PW_PREVIEW_TTL,
				'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
				'domain'   => COOKIE_DOMAIN ? COOKIE_DOMAIN : '',
				'secure'   => true,
				'httponly' => true,
				'samesite' => 'Lax',
			),
		);
	} elseif ( PW_PREVIEW_DENY === $decision ) {
		$response['status']                   = 403;
		$response['headers']['Cache-Control'] = 'no-store';
		$response['headers']['Content-Type']  = 'text/html; charset=utf-8';
		$response['body']                     = pw_preview_page();
	}

	return $response;
}

/**
 * The 403 page: plain HTML, no theme, no assets.
 */
function pw_preview_page(): string {
	return '<!DOCTYPE html><html lang="pl"><head><meta charset="utf-8">'
		. '<meta name="viewport" content="width=device-width, initial-scale=1">'
		. '<meta name="robots" content="noindex, nofollow">'
		. '<title>Strona w przygotowaniu</title>'
		. '<style>body{margin:0;min-height:100vh;display:grid;place-items:center;font:1.125rem/1.5 system-ui,sans-serif;color:#1a1a1a;background:#f5f5f5}</style>'
		. '</head><body><main><h1>Strona w przygotowaniu</h1></main></body></html>';
}

/**
 * Emits a response; exits unless the request passes.
 *
 * @param array<string, mixed> $response pw_preview_response().
 * @phpstan-param PwPreviewResponse $response
 */
function pw_preview_send( array $response ): void {
	if ( headers_sent() ) {
		return;
	}
	foreach ( $response['headers'] as $name => $value ) {
		header( $name . ': ' . $value );
	}
	if ( PW_PREVIEW_PASS === $response['decision'] ) {
		return;
	}
	if ( null !== $response['cookie'] ) {
		setcookie( $response['cookie']['name'], $response['cookie']['value'], $response['cookie']['options'] ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.cookies_setcookie -- stage only.
	}
	if ( null !== $response['location'] ) {
		wp_safe_redirect( $response['location'], 302, 'pw-preview' );
		exit;
	}
	status_header( (int) $response['status'] );
	echo $response['body']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
	exit;
}

/**
 * The gate: runs on `plugins_loaded` (priority 0), before the theme and the styleguide route.
 * Pluggable functions (wp_validate_auth_cookie) are already loaded at that point.
 */
function pw_preview_gate(): void {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- only passed to remove_query_arg() and wp_safe_redirect().
	pw_preview_send( pw_preview_response( pw_preview_request(), pw_preview_token(), $uri ) );
}

add_action( 'plugins_loaded', 'pw_preview_gate', 0 );
