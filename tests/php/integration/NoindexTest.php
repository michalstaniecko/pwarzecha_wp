<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Noindex outside production (#83, ADR 0006): meta robots, X-Robots-Tag and robots.txt follow
 * WP_ENVIRONMENT_TYPE (here `local`, production via `pw/is_production`), never `blog_public`.
 * Runs with Yoast SEO active, which filters the same hooks.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use WP_UnitTestCase;
use Yoast\WP\SEO\Memoizers\Meta_Tags_Context_Memoizer;

/**
 * Observed through core's output functions and filters, as on the front end.
 */
class NoindexTest extends WP_UnitTestCase {

	/**
	 * Meta robots tag of the home page, as printed in wp_head.
	 */
	private function robots_meta(): string {
		$this->go_to( home_url( '/' ) );
		if ( function_exists( 'YoastSEO' ) ) {
			// Yoast memoises the context of the "current page" for the whole process.
			YoastSEO()->classes->get( Meta_Tags_Context_Memoizer::class )->clear();
		}
		ob_start();
		wp_robots();
		return trim( (string) ob_get_clean() );
	}

	private function production(): void {
		add_filter( 'pw/is_production', '__return_true' );
	}

	public function test_meta_robots_is_noindex_nofollow_outside_production(): void {
		$this->assertSame( "<meta name='robots' content='noindex, nofollow' />", $this->robots_meta() );
	}

	public function test_meta_robots_is_noindex_outside_production_even_when_blog_public(): void {
		update_option( 'blog_public', '1' );

		$this->assertStringContainsString( 'noindex, nofollow', $this->robots_meta() );
	}

	public function test_meta_robots_follows_yoast_on_production(): void {
		$this->production();

		$meta = $this->robots_meta();

		$this->assertStringNotContainsString( 'noindex', $meta );
		$this->assertStringContainsString( 'max-image-preview:large', $meta );
	}

	public function test_x_robots_tag_header_outside_production(): void {
		$headers = apply_filters( 'wp_headers', array( 'Content-Type' => 'text/html' ), null );

		$this->assertSame( 'noindex, nofollow', $headers['X-Robots-Tag'] ?? null );
		$this->assertSame( 'text/html', $headers['Content-Type'] );
	}

	public function test_no_x_robots_tag_header_on_production(): void {
		$this->production();

		$headers = apply_filters( 'wp_headers', array(), null );

		$this->assertArrayNotHasKey( 'X-Robots-Tag', $headers );
	}

	public function test_robots_txt_disallows_everything_outside_production(): void {
		$txt = apply_filters( 'robots_txt', "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n", '1' );

		$this->assertSame( "User-agent: *\nDisallow: /\n", $txt );
	}

	public function test_robots_txt_follows_yoast_on_production(): void {
		$this->production();

		$txt = apply_filters( 'robots_txt', "User-agent: *\nDisallow: /wp-admin/\n", '1' );

		$this->assertDoesNotMatchRegularExpression( '#^Disallow: /$#m', $txt );
		$this->assertStringContainsString( 'User-agent: *', $txt );
	}

	public function test_blog_public_off_does_not_noindex_production(): void {
		$this->production();
		update_option( 'blog_public', '0' );

		$this->assertStringNotContainsString( 'noindex', $this->robots_meta() );
	}
}
