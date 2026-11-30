<?php
/**
 * Preview gate decision on stage (#82, ADR 0006): pw_preview_decide() over a table of requests.
 *
 * @package PW
 */

namespace PW\Tests\Unit\Stage;

use Brain\Monkey\Functions;
use PW\Tests\Unit\TestCase;

/**
 * Pure decision of docker/coolify/mu-plugins/pw-preview-mode.php: pass, grant (set cookie) or deny.
 */
final class PreviewDecideTest extends TestCase {

	private const TOKEN = 'stage-token-123';

	protected function set_up(): void {
		parent::set_up();
		// Loaded after Brain Monkey: the file hooks into `plugins_loaded`.
		require_once dirname( __DIR__, 4 ) . '/docker/coolify/mu-plugins/pw-preview-mode.php';
		Functions\when( 'wp_salt' )->justReturn( 'salt' );
	}

	/**
	 * An anonymous front-end request without token or cookie, with overrides.
	 *
	 * @param array<string, mixed> $overrides Request fields.
	 * @return array<string, mixed>
	 */
	private static function request( array $overrides = array() ): array {
		return array_merge(
			array(
				'cli'          => false,
				'cron'         => false,
				'logged_in'    => false,
				'script'       => '/index.php',
				'preview_mode' => null,
				'cookie'       => null,
			),
			$overrides
		);
	}

	/**
	 * Cookie value for TOKEN with the stubbed salt, computed independently of the plugin.
	 */
	private static function good_cookie(): string {
		return hash( 'sha256', self::TOKEN . 'salt' );
	}

	/**
	 * Requests and the expected decision.
	 *
	 * @return array<string, array{0: array<string, mixed>, 1: string, 2?: string}>
	 */
	public static function cases(): array {
		return array(
			'empty token disables the gate'     => array( array(), 'pass', '' ),
			'anonymous without token or cookie' => array( array(), 'deny' ),
			'logged-in user'                    => array( array( 'logged_in' => true ), 'pass' ),
			'WP-CLI'                            => array( array( 'cli' => true ), 'pass' ),
			'cron'                              => array( array( 'cron' => true ), 'pass' ),
			'login page (healthcheck)'          => array( array( 'script' => '/wp-login.php' ), 'pass' ),
			'admin'                             => array( array( 'script' => '/wp-admin/index.php' ), 'pass' ),
			'admin-ajax'                        => array( array( 'script' => '/wp-admin/admin-ajax.php' ), 'pass' ),
			'admin in a subdirectory install'   => array( array( 'script' => '/wp/wp-admin/edit.php' ), 'pass' ),
			'REST for anonymous'                => array( array( 'script' => '/index.php' ), 'deny' ),
			'look-alike script name'            => array( array( 'script' => '/my-wp-login.php' ), 'deny' ),
			'correct token'                     => array( array( 'preview_mode' => self::TOKEN ), 'grant' ),
			'wrong token'                       => array( array( 'preview_mode' => 'nope' ), 'deny' ),
			'token prefix'                      => array( array( 'preview_mode' => 'stage-token' ), 'deny' ),
			'empty token parameter'             => array( array( 'preview_mode' => '' ), 'deny' ),
			'array token parameter'             => array( array( 'preview_mode' => array( self::TOKEN ) ), 'deny' ),
			'valid cookie'                      => array( array( 'cookie' => hash( 'sha256', self::TOKEN . 'salt' ) ), 'pass' ),
			'cookie with the raw token'         => array( array( 'cookie' => self::TOKEN ), 'deny' ),
			'cookie of another token'           => array( array( 'cookie' => hash( 'sha256', 'othersalt' ) ), 'deny' ),
			'valid cookie and wrong token'      => array(
				array(
					'cookie'       => hash( 'sha256', self::TOKEN . 'salt' ),
					'preview_mode' => 'nope',
				),
				'pass',
			),
		);
	}

	/**
	 * Decision for each request of the table.
	 *
	 * @dataProvider cases
	 *
	 * @param array<string, mixed> $overrides Request fields.
	 * @param string               $expected  Decision.
	 * @param string               $token     Configured token.
	 */
	public function test_decision( array $overrides, string $expected, string $token = self::TOKEN ): void {
		$this->assertSame( $expected, pw_preview_decide( self::request( $overrides ), $token ) );
	}

	public function test_cookie_value_is_sha256_of_token_and_auth_salt(): void {
		Functions\expect( 'wp_salt' )->with( 'auth' )->andReturn( 'salt' );
		$this->assertSame( self::good_cookie(), pw_preview_cookie_value( self::TOKEN ) );
	}

	public function test_comparisons_are_constant_time(): void {
		$file   = dirname( __DIR__, 4 ) . '/docker/coolify/mu-plugins/pw-preview-mode.php';
		$source = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		$this->assertSame( 2, preg_match_all( '/hash_equals\( \S/', $source ), 'token and cookie compared with hash_equals()' );
		// No variable-to-variable == / === on the secrets (a literal check like '' === $token is fine).
		$this->assertDoesNotMatchRegularExpression( '/\$\w+\s*[!=]==?\s*\$(token|cookie|param)\b|\$(token|cookie|param)\s*[!=]==?\s*\$/', $source );
	}
}
