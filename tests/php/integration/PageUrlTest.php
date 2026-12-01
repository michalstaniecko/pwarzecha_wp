<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Page links chosen in block attributes by ID (`stronaId`, `linkStronaId`, `kontaktStronaId`).
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use WP_UnitTestCase;

/**
 * Helpers pw_page_url() and pw_page_id_by_path() from theme/inc/helpers/page-url.php.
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

	public function test_a_published_page_is_found_by_its_path(): void {
		$parent = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'trener',
			)
		);
		$child  = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'bio',
				'post_parent' => $parent,
			)
		);

		$this->assertSame( $parent, pw_page_id_by_path( 'trener' ) );
		$this->assertSame( $parent, pw_page_id_by_path( '/trener/' ) );
		$this->assertSame( $child, pw_page_id_by_path( 'trener/bio' ) );
	}

	/**
	 * Drafts, private pages and other post types are not found.
	 *
	 * @dataProvider not_linked
	 *
	 * @param array<string, string> $post Post fields.
	 */
	public function test_other_posts_are_not_found_by_path( array $post ): void {
		self::factory()->post->create( array_merge( $post, array( 'post_name' => 'ukryta' ) ) );

		$this->assertSame( 0, pw_page_id_by_path( 'ukryta' ) );
	}

	public function test_a_missing_path_gives_zero(): void {
		$this->assertSame( 0, pw_page_id_by_path( 'nie-ma-takiej-strony' ) );
		$this->assertSame( 0, pw_page_id_by_path( '' ) );
	}

	public function test_the_six_offer_pages_follow_the_site_map_order(): void {
		$this->assertSame(
			array(
				'samoobrona-dla-dzieci-i-mlodziezy-chorzow',
				'samoobrona-dla-dzieci-i-mlodziezy-katowice',
				'treningi-indywidualne-dla-doroslych',
				'treningi-indywidualne-dla-dzieci',
				'zajecia-w-przedszkolach',
				'zajecia-z-samoobrony-dla-dzieci',
			),
			PW_OFFER_PAGE_SLUGS
		);
	}
}
