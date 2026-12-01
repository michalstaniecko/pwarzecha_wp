<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Starter pattern „Szablon oferty” (#91, ADR 0013): 21 Sekcje of #31 offered when a new page is
 * created, built from the Biblioteka Sekcji partials (#89) and the synced pattern Trener (#90).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Patterns;

use WP_Block_Patterns_Registry;
use WP_UnitTestCase;

/**
 * Registration, order of the Sekcje, the Trener reference and the render.
 */
class SzablonOfertyTest extends WP_UnitTestCase {

	private const NAME = 'pw/szablon-oferty';

	/**
	 * Top-level blocks of #31 in order: band name, or `pw/section:<tło>:<first component>`.
	 */
	private const SEKCJE = array(
		1  => 'pw/hero',
		2  => 'pw/section:light:pw/contact',
		3  => 'pw/section:base:pw/video',
		4  => 'pw/section:base:pw/text-media',
		5  => 'pw/section:light:pw/text-media',
		6  => 'pw/cta-bar',
		7  => 'pw/section:base:pw/text-media',
		8  => 'pw/section:light:pw/price-teaser',
		9  => 'pw/section:base:pw/text-media',
		10 => 'pw/section:light:core/gallery',
		11 => 'pw/section:base:pw/tiles',
		12 => 'pw/cta-bar',
		13 => 'core/block',
		14 => 'pw/section:navy:pw/tiles',
		15 => 'pw/section:base:pw/faq',
		16 => 'pw/cta-bar',
		17 => 'pw/section:light:pw/reviews',
		18 => 'pw/section:base:pw/schedule',
		19 => 'pw/section:light:pw/locations',
		20 => 'pw/section:base:pw/offer-cards',
		21 => 'pw/cta-bar',
	);

	public function test_pattern_is_offered_for_the_content_of_a_new_page_only(): void {
		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( self::NAME );

		$this->assertNotNull( $pattern );
		$this->assertSame( 'Szablon oferty', $pattern['title'] );
		$this->assertSame( array( 'core/post-content' ), $pattern['blockTypes'] );
		$this->assertSame( array( 'page' ), $pattern['postTypes'] );
		$this->assertSame( array( 'pw-szablony' ), $pattern['categories'] ?? array(), 'not under „Uncategorized” in the inserter' );
		// The „Choose a pattern” modal lists only inserter patterns (WP 7.1.5
		// __experimentalGetAllowedPatterns()), so `Inserter: no` would hide it there too.
		$this->assertNotFalse( $pattern['inserter'] ?? true );
	}

	public function test_the_21_sekcje_follow_the_order_and_backgrounds_of_31(): void {
		pw_ensure_pattern_trener();

		$this->assertSame( self::SEKCJE, $this->sekcje() );
	}

	public function test_sekcja_13_references_the_synced_pattern_trener_with_a_local_h2(): void {
		$id = pw_ensure_pattern_trener();

		$trener = $this->top_level()[12];

		$this->assertSame( $id, $trener['attrs']['ref'] );
		$this->assertNotSame( '', $trener['attrs']['content'][ PW_PATTERN_TRENER_HEADING ]['content'] ?? '' );
	}

	public function test_without_the_trener_sekcja_13_is_left_out(): void {
		foreach ( get_posts(
			array(
				'post_type'      => 'wp_block',
				'post_status'    => 'any',
				'fields'         => 'ids',
				'posts_per_page' => -1,
			)
		) as $id ) {
			wp_delete_post( $id, true );
		}
		$this->assertNull( pw_pattern_trener_id() );

		$expected = self::SEKCJE;
		unset( $expected[13] );
		$this->assertSame( array_values( $expected ), array_values( $this->sekcje() ) );
	}

	public function test_sekcje_are_keyed_by_their_number_in_31(): void {
		require_once get_theme_file_path( 'inc/patterns/szablon-oferty.php' );
		$id = pw_ensure_pattern_trener();

		$sekcje = pw_szablon_oferty_sekcje( $id );
		$bez    = pw_szablon_oferty_sekcje( null );

		$this->assertSame( array_keys( self::SEKCJE ), array_keys( $sekcje ) );
		$this->assertSame( 'core/block', parse_blocks( $sekcje[13] )[0]['blockName'] );
		$this->assertSame( 'pw/cta-bar', parse_blocks( $sekcje[21] )[0]['blockName'] );
		$this->assertSame( array_keys( self::SEKCJE ), array_keys( $bez ), 'the numbers stay without the Trener' );
		$this->assertSame( '', $bez[13] );
		$this->assertSame( pw_szablon_oferty( $id ), implode( "\n\n", $sekcje ) );
	}

	public function test_the_page_renders_one_h1_without_php_notices(): void {
		pw_ensure_pattern_trener();
		$content = serialize_blocks( $this->top_level() );

		$notices = array();
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- collect notices of the render.
		set_error_handler(
			static function ( int $errno, string $message ) use ( &$notices ): bool {
				$notices[] = $message;
				return true;
			}
		);
		try {
			$html = do_blocks( $content );
		} finally {
			restore_error_handler();
		}

		$this->assertSame( array(), $notices );
		$this->assertSame( 1, preg_match_all( '/<h1[\s>]/', $html ) );
		$this->assertMatchesRegularExpression( '#<h2[^>]*>Poznaj trenera</h2>#', $html );
	}

	public function test_only_blocks_allowed_on_pages_and_one_heading_per_section(): void {
		pw_ensure_pattern_trener();
		$page    = self::factory()->post->create_and_get( array( 'post_type' => 'page' ) );
		$allowed = apply_filters( 'allowed_block_types_all', true, new \WP_Block_Editor_Context( array( 'post' => $page ) ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
		$this->assertIsArray( $allowed );

		$flatten = static function ( array $blocks ) use ( &$flatten ): array {
			$all = array();
			foreach ( $blocks as $block ) {
				$all[] = $block;
				$all   = array_merge( $all, $flatten( $block['innerBlocks'] ) );
			}
			return $all;
		};
		foreach ( $this->top_level() as $sekcja ) {
			foreach ( $flatten( array( $sekcja ) ) as $block ) {
				$this->assertContains( $block['blockName'], $allowed );
			}
			if ( 'pw/section' === $sekcja['blockName'] ) {
				$headings = array_filter( $flatten( $sekcja['innerBlocks'] ), static fn( array $b ): bool => in_array( $b['blockName'], PW_SECTION_HEADING_BLOCKS, true ) );
				$this->assertCount( 1, $headings );
			}
		}
	}

	/**
	 * The Vitest of the layout rules (#92) checks the real Szablon oferty: its block tree is kept
	 * next to the rules as JSON (the `ref` of the Trener is 1 there). Update it from the failure
	 * diff when the Szablon changes.
	 */
	public function test_the_layout_rules_fixture_is_the_block_tree_of_the_pattern(): void {
		$id                          = pw_ensure_pattern_trener();
		$tree                        = self::tree( $this->top_level() );
		$tree[12]['attributes']->ref = 1;
		$this->assertSame( $id, $this->top_level()[12]['attrs']['ref'] );

		$file = get_theme_file_path( 'src/editor/layout-rules/szablon-oferty.fixture.json' );
		$this->assertFileExists( $file );
		$this->assertSame(
			wp_json_encode( $tree, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
			trim( (string) file_get_contents( $file ) ) // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local fixture.
		);
	}

	/**
	 * Parsed blocks as `getBlocks()` shapes them for the rules: name, attributes, inner blocks.
	 *
	 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
	 * @return array<int, array<string, mixed>>
	 */
	private static function tree( array $blocks ): array {
		return array_map(
			static fn( array $block ): array => array(
				'name'        => $block['blockName'],
				'attributes'  => (object) $block['attrs'],
				'innerBlocks' => self::tree( $block['innerBlocks'] ),
			),
			$blocks
		);
	}

	/**
	 * Top-level blocks of the pattern content, evaluated now (the registry keeps the output of a
	 * pattern file for the request, so it is re-registered from the file first).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function top_level(): array {
		$registry = WP_Block_Patterns_Registry::get_instance();
		$pattern  = $registry->get_registered( self::NAME );
		unset( $pattern['content'] );
		$pattern['filePath'] = get_theme_file_path( 'patterns/szablon-oferty.php' );
		$registry->unregister( self::NAME );
		$registry->register( self::NAME, $pattern );

		$content = (string) $registry->get_registered( self::NAME )['content'];
		return array_values( array_filter( parse_blocks( $content ), static fn( array $block ): bool => null !== $block['blockName'] ) );
	}

	/**
	 * Top-level blocks as `pw/section:<tło>:<first component>` (bands by name), numbered from 1.
	 *
	 * @return array<int, string>
	 */
	private function sekcje(): array {
		$sekcje = array();
		foreach ( $this->top_level() as $i => $block ) {
			$name = $block['blockName'];
			if ( 'pw/section' === $name ) {
				$inner = array_values(
					array_filter(
						array_column( $block['innerBlocks'], 'blockName' ),
						static fn( $inner ): bool => 'pw/section-heading' !== $inner
					)
				);
				$name .= ':' . ( $block['attrs']['tlo'] ?? 'base' ) . ':' . ( $inner[0] ?? '' );
			}
			$sekcje[ $i + 1 ] = $name;
		}
		return $sekcje;
	}
}
