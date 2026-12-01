<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * GTM4WP only on production (#83, ADR 0006). The suite runs GTM4WP with the container ID
 * hard-coded as on production (`GTM4WP_HARDCODED_GTM_ID`, bootstrap.php); outside production the
 * theme suppresses all of the plugin's front-end output – zero requests to googletagmanager.com.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use GTM4WP\Module\Registry;
use GTM4WP\Modules\MediaEvents\MediaEventsModule;
use GTM4WP\Options\Options;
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
		// Fresh script queue: an enqueued GTM4WP tracker must not leak between tests.
		unset( $GLOBALS['wp_scripts'] );
	}

	/**
	 * The theme and the tests below are verified against GTM4WP 2.x (namespaced `src/`, the
	 * `gtm4wp_container_code_written` global, module classes). A new major needs a recheck of
	 * theme/inc/helpers/gtm4wp.php before this assertion is moved.
	 */
	public function test_runs_against_gtm4wp_2(): void {
		$this->assertTrue(
			version_compare( GTM4WP_VERSION, '2.0', '>=' ) && version_compare( GTM4WP_VERSION, '3.0', '<' ),
			'GTM4WP ' . GTM4WP_VERSION . ': recheck theme/inc/helpers/gtm4wp.php against the new major.'
		);
	}

	/**
	 * Boots a GTM4WP integration that prints front-end JS (media event trackers) as the plugin
	 * does when it is enabled in its settings, which travel with a database migration.
	 */
	private function enable_media_event_tracking(): void {
		update_option( GTM4WP_OPTIONS, array( GTM4WP_OPTION_EVENTS_HTML5MEDIA => true ) );
		( new MediaEventsModule() )->frontend( new Options( Registry::with_default_modules()->defaults() ) );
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

	public function test_no_output_of_enabled_gtm4wp_integrations_outside_production(): void {
		$this->enable_media_event_tracking();

		$html = $this->front_page_output();

		$this->assertStringNotContainsString( 'duracelltomi-google-tag-manager', $html );
		$this->assertStringNotContainsString( 'gtm4wp', $html );
	}

	public function test_enabled_gtm4wp_integrations_run_on_production(): void {
		add_filter( 'pw/is_production', '__return_true' );
		$this->enable_media_event_tracking();

		$html = $this->front_page_output();

		$this->assertStringContainsString( 'duracelltomi-google-tag-manager/build/gtm4wp-html5media.js', $html );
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
