<?php
/**
 * Production check pw_is_production() (#83, ADR 0006): production follows WP_ENVIRONMENT_TYPE only.
 *
 * @package PW
 */

namespace PW\Tests\Unit;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;

/**
 * Function from theme/inc/helpers/environment.php.
 */
final class EnvironmentTest extends TestCase {

	protected function set_up(): void {
		parent::set_up();
		// The file also registers hooks: load it once Brain Monkey provides add_filter().
		require_once self::theme_path( 'inc/helpers/environment.php' );
	}

	/**
	 * Environment type => production.
	 *
	 * @return array<string, array{string, bool}>
	 */
	public static function environments(): array {
		return array(
			'local'       => array( 'local', false ),
			'development' => array( 'development', false ),
			'staging'     => array( 'staging', false ),
			'production'  => array( 'production', true ),
		);
	}

	/**
	 * Only `production` counts.
	 *
	 * @dataProvider environments
	 *
	 * @param string $environment wp_get_environment_type().
	 * @param bool   $expected    Production.
	 */
	public function test_only_the_production_environment_type_is_production( string $environment, bool $expected ): void {
		Functions\when( 'wp_get_environment_type' )->justReturn( $environment );

		$this->assertSame( $expected, pw_is_production() );
	}

	public function test_filter_overrides_the_environment_type(): void {
		Functions\when( 'wp_get_environment_type' )->justReturn( 'local' );
		Filters\expectApplied( 'pw/is_production' )->once()->with( false )->andReturn( true );

		$this->assertTrue( pw_is_production() );
	}

	public function test_blog_public_is_never_read(): void {
		Functions\when( 'wp_get_environment_type' )->justReturn( 'production' );
		Functions\expect( 'get_option' )->never();

		$this->assertTrue( pw_is_production() );
	}
}
