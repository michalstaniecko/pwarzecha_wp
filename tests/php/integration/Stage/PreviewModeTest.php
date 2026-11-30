<?php
/**
 * Stage preview gate (#82, ADR 0006) on a real WordPress: request read from the globals, auth
 * cookie, salts, redirect target. The mu-plugin exists only in the stage image, so the test
 * loads it by hand; the HTTP layer (headers, exit) is covered by `npm run stage:smoke`.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Stage;

use WP_UnitTestCase;

/**
 * Decision and response of docker/coolify/mu-plugins/pw-preview-mode.php.
 */
class PreviewModeTest extends WP_UnitTestCase {

	private const TOKEN = 'stage-token-123';

	/**
	 * Superglobals restored after each test.
	 *
	 * @var array{get: array<string, mixed>, cookie: array<string, mixed>, server: array<string, mixed>}
	 */
	private array $globals;

	public static function set_up_before_class(): void {
		parent::set_up_before_class();
		require_once dirname( __DIR__, 4 ) . '/docker/coolify/mu-plugins/pw-preview-mode.php';
	}

	public function set_up(): void {
		parent::set_up();
		$this->globals          = array(
			'get'    => $_GET, // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- saved and restored.
			'cookie' => $_COOKIE,
			'server' => $_SERVER,
		);
		$_GET                   = array();
		$_COOKIE                = array();
		$_SERVER['SCRIPT_NAME'] = '/index.php';
	}

	public function tear_down(): void {
		$_GET    = $this->globals['get'];
		$_COOKIE = $this->globals['cookie'];
		$_SERVER = $this->globals['server'];
		parent::tear_down();
	}

	/**
	 * Response for the current globals.
	 *
	 * @param string $uri   REQUEST_URI.
	 * @param string $token Configured token.
	 * @return array<string, mixed>
	 */
	private function respond( string $uri = '/', string $token = self::TOKEN ): array {
		return pw_preview_response( pw_preview_request(), $token, $uri );
	}

	public function test_empty_token_passes_with_noindex(): void {
		$response = $this->respond( '/', '' );

		$this->assertSame( 'pass', $response['decision'] );
		$this->assertNull( $response['status'] );
		$this->assertSame( 'noindex, nofollow', $response['headers']['X-Robots-Tag'] );
	}

	public function test_anonymous_without_token_gets_403_page_with_noindex_and_no_store(): void {
		$response = $this->respond();

		$this->assertSame( 403, $response['status'] );
		$this->assertSame( 'noindex, nofollow', $response['headers']['X-Robots-Tag'] );
		$this->assertSame( 'no-store', $response['headers']['Cache-Control'] );
		$this->assertStringContainsString( 'Strona w przygotowaniu', (string) $response['body'] );
		$this->assertStringNotContainsString( 'pw-theme', (string) $response['body'] );
	}

	public function test_wrong_token_gets_403(): void {
		$_GET['preview_mode'] = 'wrong';

		$this->assertSame( 403, $this->respond( '/?preview_mode=wrong' )['status'] );
	}

	public function test_good_token_sets_cookie_and_redirects_without_the_parameter(): void {
		$_GET['preview_mode'] = self::TOKEN;

		$response = $this->respond( '/oferta/?a=1&preview_mode=' . self::TOKEN . '&b=2' );

		$this->assertSame( 302, $response['status'] );
		$this->assertSame( '/oferta/?a=1&b=2', $response['location'] );
		$cookie = $response['cookie'];
		$this->assertSame( 'pw_preview', $cookie['name'] );
		$this->assertSame( hash( 'sha256', self::TOKEN . wp_salt( 'auth' ) ), $cookie['value'] );
		$this->assertNotSame( self::TOKEN, $cookie['value'] );
		$this->assertTrue( $cookie['options']['secure'] );
		$this->assertTrue( $cookie['options']['httponly'] );
		$this->assertSame( 'Lax', $cookie['options']['samesite'] );
		$this->assertEqualsWithDelta( time() + 30 * DAY_IN_SECONDS, $cookie['options']['expires'], 5 );
		$this->assertSame( 'noindex, nofollow', $response['headers']['X-Robots-Tag'] );
	}

	public function test_valid_cookie_passes(): void {
		$_COOKIE['pw_preview'] = hash( 'sha256', self::TOKEN . wp_salt( 'auth' ) );

		$this->assertSame( 'pass', $this->respond()['decision'] );
	}

	public function test_cookie_of_another_token_gets_403(): void {
		$_COOKIE['pw_preview'] = hash( 'sha256', 'old-token' . wp_salt( 'auth' ) );

		$this->assertSame( 403, $this->respond()['status'] );
	}

	public function test_logged_in_user_passes(): void {
		$user = self::factory()->user->create( array( 'role' => 'subscriber' ) );

		$_COOKIE[ LOGGED_IN_COOKIE ] = wp_generate_auth_cookie( $user, time() + HOUR_IN_SECONDS, 'logged_in' );

		$this->assertSame( 'pass', $this->respond()['decision'] );
	}

	public function test_forged_login_cookie_gets_403(): void {
		$user   = self::factory()->user->create();
		$cookie = wp_generate_auth_cookie( $user, time() + HOUR_IN_SECONDS, 'logged_in' );

		$_COOKIE[ LOGGED_IN_COOKIE ] = substr( $cookie, 0, -4 ) . 'beef';

		$this->assertSame( 403, $this->respond()['status'] );
	}

	public function test_cron_passes(): void {
		add_filter( 'wp_doing_cron', '__return_true' );

		$this->assertSame( 'pass', $this->respond()['decision'] );
	}

	public function test_wp_cli_flag_passes(): void {
		$request        = pw_preview_request();
		$request['cli'] = true;

		$this->assertSame( 'pass', pw_preview_decide( $request, self::TOKEN ) );
		$this->assertFalse( pw_preview_request()['cli'], 'tests do not run under WP-CLI' );
	}

	public function test_login_page_and_admin_pass(): void {
		foreach ( array( '/wp-login.php', '/wp-admin/index.php', '/wp-admin/admin-ajax.php' ) as $script ) {
			$_SERVER['SCRIPT_NAME'] = $script;
			$this->assertSame( 'pass', $this->respond( $script )['decision'], $script );
		}
	}

	public function test_anonymous_rest_request_gets_403(): void {
		$this->assertSame( 403, $this->respond( '/wp-json/wp/v2/posts' )['status'] );
	}
}
