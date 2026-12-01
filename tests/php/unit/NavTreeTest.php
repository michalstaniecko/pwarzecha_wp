<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Menu tree of a `wp_navigation` post (#78, ADR 0014): pw_nav_tree() used by pw/site-nav and
 * pw/menu-list (#80).
 *
 * @package PW
 */

namespace PW\Tests\Unit;

use Brain\Monkey\Functions;

/**
 * Pure parser from theme/inc/helpers/nav-tree.php.
 */
final class NavTreeTest extends TestCase {

	public static function set_up_before_class(): void {
		parent::set_up_before_class();
		require_once self::theme_path( 'inc/helpers/nav-tree.php' );
	}

	protected function set_up(): void {
		parent::set_up();
		Functions\when( 'wp_parse_url' )->alias( static fn( $url ) => parse_url( (string) $url ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- stub of wp_parse_url.
		Functions\when( 'wp_strip_all_tags' )->alias( static fn( $t ) => trim( strip_tags( (string) $t ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.strip_tags_strip_tags -- stub of wp_strip_all_tags.
	}

	/**
	 * Parsed `core/navigation-link` block.
	 *
	 * @param string               $label Label.
	 * @param string               $url   URL.
	 * @param array<string, mixed> $attrs Extra attributes.
	 * @return array<string, mixed>
	 */
	private static function link( string $label, string $url, array $attrs = array() ): array {
		return array(
			'blockName'   => 'core/navigation-link',
			'attrs'       => array(
				'label' => $label,
				'url'   => $url,
			) + $attrs,
			'innerBlocks' => array(),
		);
	}

	/**
	 * Parsed `core/navigation-submenu` block.
	 *
	 * @param string                           $label Label.
	 * @param array<int, array<string, mixed>> $inner Inner blocks.
	 * @param string                           $url   URL ('' = group label).
	 * @return array<string, mixed>
	 */
	private static function submenu( string $label, array $inner, string $url = '' ): array {
		return array(
			'blockName'   => 'core/navigation-submenu',
			'attrs'       => array_filter(
				array(
					'label' => $label,
					'url'   => $url,
				)
			),
			'innerBlocks' => $inner,
		);
	}

	public function test_empty_input_gives_an_empty_tree(): void {
		$this->assertSame( array(), pw_nav_tree( array(), 'https://example.com/' ) );
	}

	public function test_link_becomes_an_item_without_children(): void {
		$tree = pw_nav_tree( array( self::link( 'Cennik', 'https://example.com/cennik/' ) ), 'https://example.com/' );

		$this->assertSame(
			array(
				array(
					'label'       => 'Cennik',
					'url'         => 'https://example.com/cennik/',
					'description' => '',
					'current'     => false,
					'children'    => array(),
				),
			),
			$tree
		);
	}

	public function test_submenu_without_url_is_a_group_of_its_links(): void {
		$tree = pw_nav_tree(
			array(
				self::submenu(
					'Treningi grupowe',
					array(
						self::link( 'Chorzów', 'https://example.com/chorzow/' ),
						self::link( 'Katowice', 'https://example.com/katowice/' ),
					)
				),
			),
			'https://example.com/'
		);

		$this->assertCount( 1, $tree );
		$this->assertSame( 'Treningi grupowe', $tree[0]['label'] );
		$this->assertSame( '', $tree[0]['url'] );
		$this->assertSame( array( 'Chorzów', 'Katowice' ), array_column( $tree[0]['children'], 'label' ) );
		$this->assertSame( array(), $tree[0]['children'][0]['children'] );
	}

	public function test_link_to_the_current_page_is_current(): void {
		$tree = pw_nav_tree(
			array(
				self::link( 'Trener', 'https://example.com/trener/' ),
				self::link( 'Cennik', 'https://example.com/cennik/' ),
			),
			'https://example.com/cennik/'
		);

		$this->assertSame( array( false, true ), array_column( $tree, 'current' ) );
	}

	public function test_current_page_matches_regardless_of_trailing_slash_host_case_and_query(): void {
		$tree = pw_nav_tree(
			array(
				self::link( 'Bez ukośnika', 'https://Example.com/cennik' ),
				self::link( 'Względny', '/cennik/' ),
			),
			'https://example.com/cennik/?utm_source=x'
		);

		$this->assertSame( array( true, true ), array_column( $tree, 'current' ) );
	}

	public function test_query_of_the_link_must_match_the_current_page(): void {
		$tree = pw_nav_tree(
			array(
				self::link( 'Strona 5', 'https://example.com/?page_id=5' ),
				self::link( 'Strona 7', 'https://example.com/?page_id=7' ),
			),
			'https://example.com/?page_id=5&utm_source=x'
		);

		$this->assertSame( array( true, false ), array_column( $tree, 'current' ) );
	}

	public function test_anchor_and_placeholder_links_are_never_current(): void {
		$tree = pw_nav_tree(
			array(
				self::link( 'Kratka', '#' ),
				self::link( 'Kotwica', 'https://example.com/#kontakt' ),
				self::link( 'Inna domena', 'https://other.example/' ),
			),
			'https://example.com/'
		);

		$this->assertSame( array( false, false, false ), array_column( $tree, 'current' ) );
	}

	public function test_group_containing_the_current_page_is_current(): void {
		$tree = pw_nav_tree(
			array(
				self::submenu( 'Treningi grupowe', array( self::link( 'Chorzów', 'https://example.com/chorzow/' ) ) ),
				self::submenu( 'Dla firm', array( self::link( 'Szkoły', 'https://example.com/szkoly/' ) ) ),
			),
			'https://example.com/chorzow/'
		);

		$this->assertSame( array( true, false ), array_column( $tree, 'current' ) );
		$this->assertTrue( $tree[0]['children'][0]['current'] );
	}

	public function test_third_level_is_ignored(): void {
		$tree = pw_nav_tree(
			array(
				self::submenu(
					'Grupa',
					array(
						self::submenu( 'Podgrupa', array( self::link( 'Poziom 3', 'https://example.com/3/' ) ), 'https://example.com/podgrupa/' ),
						self::submenu( 'Etykieta bez linku', array( self::link( 'Poziom 3b', 'https://example.com/3b/' ) ) ),
					)
				),
			),
			'https://example.com/3/'
		);

		$this->assertSame( array( 'Podgrupa' ), array_column( $tree[0]['children'], 'label' ) );
		$this->assertSame( array(), $tree[0]['children'][0]['children'] );
		$this->assertFalse( $tree[0]['current'] );
	}

	public function test_unsupported_blocks_empty_labels_links_without_url_and_empty_groups_are_skipped(): void {
		$tree = pw_nav_tree(
			array(
				array(
					'blockName'   => 'core/page-list',
					'attrs'       => array(),
					'innerBlocks' => array(),
				),
				array(
					'blockName'   => null,
					'attrs'       => array(),
					'innerBlocks' => array(),
				),
				self::link( '  ', 'https://example.com/pusty/' ),
				self::link( 'Bez adresu', '' ),
				self::submenu( 'Pusta grupa', array() ),
				self::link( 'Grafik', 'https://example.com/grafik/' ),
			),
			'https://example.com/'
		);

		$this->assertSame( array( 'Grafik' ), array_column( $tree, 'label' ) );
	}

	public function test_submenu_with_url_and_no_links_is_a_plain_link(): void {
		$tree = pw_nav_tree( array( self::submenu( 'Trener', array(), 'https://example.com/trener/' ) ), 'https://example.com/' );

		$this->assertSame( 'https://example.com/trener/', $tree[0]['url'] );
		$this->assertSame( array(), $tree[0]['children'] );
	}

	public function test_label_is_plain_text_and_description_is_kept(): void {
		$tree = pw_nav_tree(
			array( self::link( '<strong>Dla</strong> dzieci &amp; młodzieży', 'https://example.com/dzieci/', array( 'description' => 'Od 7 lat' ) ) ),
			'https://example.com/'
		);

		$this->assertSame( 'Dla dzieci & młodzieży', $tree[0]['label'] );
		$this->assertSame( 'Od 7 lat', $tree[0]['description'] );
	}

	public function test_page_link_takes_the_current_permalink_of_its_page(): void {
		Functions\when( 'get_post_status' )->justReturn( 'publish' );
		Functions\expect( 'get_permalink' )->with( 12 )->andReturn( 'https://example.com/cennik-nowy/' );

		$tree = pw_nav_tree(
			array(
				self::link(
					'Cennik',
					'https://old.example.com/cennik/',
					array(
						'kind' => 'post-type',
						'type' => 'page',
						'id'   => 12,
					)
				),
			),
			'https://example.com/cennik-nowy/'
		);

		$this->assertSame( 'https://example.com/cennik-nowy/', $tree[0]['url'] );
		$this->assertTrue( $tree[0]['current'] );
	}

	public function test_link_to_an_unpublished_page_is_skipped(): void {
		Functions\when( 'get_post_status' )->justReturn( 'draft' );

		$link = array(
			'kind' => 'post-type',
			'type' => 'page',
			'id'   => 12,
		);

		$this->assertSame( array(), pw_nav_tree( array( self::link( 'Cennik', 'https://example.com/cennik/', $link ) ), 'https://example.com/' ) );
	}
}
