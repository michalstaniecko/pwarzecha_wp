<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * GTM4WP only on production (#83, ADR 0006). The suite runs GTM4WP with the container ID
 * hard-coded as on production (`GTM4WP_HARDCODED_GTM_ID`, bootstrap.php); outside production the
 * theme suppresses all of the plugin's front-end output – zero requests to googletagmanager.com.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use WP_UnitTestCase;

/**
 * Observed through the front-end output hooks of the home page.
 */
class Gtm4wpTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		if ( ! defined( 'GTM4WP_VERSION' ) ) {
			$this->markTestSkipped( 'GTM4WP is not active.' );
		}
		// GTM4WP prints the noscript iframe once per request (process here).
		$GLOBALS['gtm4wp_container_code_written'] = false;
	}

	/**
	 * Output of wp_head + wp_body_open + wp_footer on the home page.
	 */
	private function front_page_output(): string {
		$this->go_to( home_url( '/' ) );
		ob_start();
		do_action( 'wp_head' );
		do_action( 'wp_body_open' );
		do_action( 'wp_footer' );
		return (string) ob_get_clean();
	}

	public function test_no_gtm_output_outside_production(): void {
		$html = $this->front_page_output();

		$this->assertStringNotContainsString( 'googletagmanager.com', $html );
		$this->assertStringNotContainsString( 'GTM-PWTEST1', $html );
		$this->assertStringNotContainsString( 'gtm4wp', $html );
		$this->assertStringNotContainsString( 'dataLayer', $html );
	}

	public function test_manual_template_tag_outputs_nothing_outside_production(): void {
		$this->go_to( home_url( '/' ) );

		ob_start();
		gtm4wp_the_gtm_tag();
		$html = (string) ob_get_clean();

		$this->assertStringNotContainsString( 'googletagmanager.com', $html );
	}

	public function test_container_loads_on_production(): void {
		add_filter( 'pw/is_production', '__return_true' );

		$html = $this->front_page_output();

		$this->assertStringContainsString( 'googletagmanager.com/gtm.js', $html );
		$this->assertStringContainsString( 'GTM-PWTEST1', $html );
		$this->assertStringContainsString( 'googletagmanager.com/ns.html?id=GTM-PWTEST1', $html );
	}
}
