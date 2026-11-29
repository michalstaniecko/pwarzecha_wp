<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Styleguide fixture posts (#78): private menus and pages that styleguide rows render, e.g. pw/site-nav.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use WP_UnitTestCase;

/**
 * Helper pw_sg_fixture_post() from theme/inc/styleguide/fixtures.php.
 */
class StyleguideFixturePostTest extends WP_UnitTestCase {

	public function test_creates_a_private_post_once_and_keeps_its_content_current(): void {
		$id = pw_sg_fixture_post( 'wp_navigation', 'menu', 'Menu (styleguide)', '<!-- wp:navigation-link {"label":"A","url":"/a/"} /-->' );

		$this->assertGreaterThan( 0, $id );
		$this->assertSame( 'wp_navigation', get_post_type( $id ) );
		$this->assertSame( 'private', get_post_status( $id ), 'not public' );

		$again = pw_sg_fixture_post( 'wp_navigation', 'menu', 'Menu (styleguide)', '<!-- wp:navigation-link {"label":"B","url":"/b/"} /-->' );

		$this->assertSame( $id, $again, 'idempotent' );
		$this->assertStringContainsString( '"label":"B"', get_post( $id )->post_content );
	}

	public function test_blocks_still_resolve_fixture_posts(): void {
		$menu = pw_sg_fixture_post( 'wp_navigation', 'menu', 'Menu (styleguide)', '<!-- wp:navigation-link {"label":"A","url":"/a/"} /-->' );
		$page = pw_sg_fixture_post( 'page', 'kontakt', 'Kontakt (styleguide)', '' );

		$this->assertSame( 'A', pw_nav_menu_blocks( $menu )[0]['attrs']['label'] ?? null );
		$this->assertSame( get_permalink( $page ), pw_page_url( $page ) );
	}

	public function test_other_private_posts_stay_unresolved(): void {
		$menu = self::factory()->post->create(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'private',
				'post_content' => '<!-- wp:navigation-link {"label":"A","url":"/a/"} /-->',
			)
		);

		$this->assertSame( array(), pw_nav_menu_blocks( $menu ) );
	}

	public function test_same_slug_of_another_type_is_another_fixture(): void {
		$menu = pw_sg_fixture_post( 'wp_navigation', 'kontakt', 'Menu', '' );
		$page = pw_sg_fixture_post( 'page', 'kontakt', 'Kontakt (styleguide)', '' );

		$this->assertNotSame( $menu, $page );
		$this->assertSame( 'page', get_post_type( $page ) );
	}

	public function test_no_fixture_post_when_disabled(): void {
		add_filter( 'pw/styleguide/enabled', '__return_false' );

		$this->assertSame( 0, pw_sg_fixture_post( 'page', 'kontakt', 'Kontakt', '' ) );
	}
}
