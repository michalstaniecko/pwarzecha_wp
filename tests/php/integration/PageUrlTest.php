<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Page links chosen in block attributes by ID (`stronaId`, `linkStronaId`, `kontaktStronaId`).
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use WP_UnitTestCase;

/**
 * Helper pw_page_url() from theme/inc/helpers/page-url.php.
 */
class PageUrlTest extends WP_UnitTestCase {

	public function test_a_published_page_links_to_its_permalink(): void {
		$id = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$this->assertSame( get_permalink( $id ), pw_page_url( $id ) );
	}

	/**
	 * Drafts, private pages and other post types give no link.
	 *
	 * @dataProvider not_linked
	 *
	 * @param array<string, string> $post Post fields.
	 */
	public function test_other_posts_give_no_link( array $post ): void {
		$this->assertSame( '', pw_page_url( self::factory()->post->create( $post ) ) );
	}

	/**
	 * Posts that are not a public page.
	 *
	 * @return array<string, array{array<string, string>}>
	 */
	public static function not_linked(): array {
		return array(
			'draft page'   => array(
				array(
					'post_type'   => 'page',
					'post_status' => 'draft',
				),
			),
			'private page' => array(
				array(
					'post_type'   => 'page',
					'post_status' => 'private',
				),
			),
			'post'         => array( array( 'post_type' => 'post' ) ),
		);
	}

	public function test_no_page_gives_no_link(): void {
		$this->assertSame( '', pw_page_url( 0 ) );
		$this->assertSame( '', pw_page_url( 999999 ) );
	}
}
