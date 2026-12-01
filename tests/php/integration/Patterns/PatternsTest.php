<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Biblioteka Sekcji (#89): the unsynced theme patterns `pw/sekcja-*` in theme/patterns/.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Patterns;

use WP_Block_Editor_Context;
use WP_Block_Patterns_Registry;
use WP_UnitTestCase;

/**
 * Every Sekcja of the library: registered, in „Sekcje”, built from page blocks only, one
 * heading per pw/section, rendered without PHP notices.
 */
class PatternsTest extends WP_UnitTestCase {

	/**
	 * The library from #89 (one pattern per Sekcja and variant).
	 */
	private const LIBRARY = array(
		'pw/sekcja-hero-zdjecie',
		'pw/sekcja-hero-bez-zdjecia',
		'pw/sekcja-hero-duzy',
		'pw/sekcja-tekst-zdjecie-prawo',
		'pw/sekcja-tekst-zdjecie-lewo',
		'pw/sekcja-tekst-bez-zdjecia',
		'pw/sekcja-program',
		'pw/sekcja-wartosci',
		'pw/sekcja-kafelki-zalet',
		'pw/sekcja-najwazniejsze-informacje',
		'pw/sekcja-jak-zaczac',
		'pw/sekcja-pierwszy-trening',
		'pw/sekcja-kontakt',
		'pw/sekcja-cta-bar',
		'pw/sekcja-film',
		'pw/sekcja-galeria',
		'pw/sekcja-opinie',
		'pw/sekcja-faq',
		'pw/sekcja-karty-ofert',
		'pw/sekcja-zobacz-tez',
		'pw/sekcja-karnety',
		'pw/sekcja-teaser-ceny',
		'pw/sekcja-grafik',
		'pw/sekcja-grafik-lokalizacji',
		'pw/sekcja-lokalizacje',
		'pw/sekcja-lokalizacja',
		'pw/sekcja-aktualnosci',
		'pw/sekcja-dane-firmy',
	);

	/**
	 * Top-level bands with their own background, never inside a pw/section (ADR 0013).
	 */
	private const BANDS = array( 'pw/hero', 'pw/cta-bar' );

	/**
	 * Registered `pw/sekcja-*` patterns.
	 *
	 * @return array<string, array<string, mixed>> Pattern name → pattern.
	 */
	private function sekcje(): array {
		$sekcje = array();
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( str_starts_with( $pattern['name'], 'pw/sekcja-' ) ) {
				$sekcje[ $pattern['name'] ] = $pattern;
			}
		}
		$this->assertNotEmpty( $sekcje );
		return $sekcje;
	}

	/**
	 * Names of all blocks in a parsed tree (depth first, without freeform whitespace).
	 *
	 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
	 * @return array<int, array<string, mixed>> Flattened blocks.
	 */
	private static function flatten( array $blocks ): array {
		$all = array();
		foreach ( $blocks as $block ) {
			if ( null === $block['blockName'] ) {
				continue;
			}
			$all[] = $block;
			$all   = array_merge( $all, self::flatten( $block['innerBlocks'] ) );
		}
		return $all;
	}

	public function test_every_sekcja_of_the_library_is_registered(): void {
		$this->assertSame( array(), array_values( array_diff( self::LIBRARY, array_keys( $this->sekcje() ) ) ) );
	}

	public function test_only_theme_patterns_are_registered(): void {
		$names = array_column( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), 'name' );

		$this->assertSame( array(), array_values( array_filter( $names, static fn( string $name ): bool => ! str_starts_with( $name, 'pw/' ) ) ) );
	}

	public function test_sekcje_are_unsynced_inserter_patterns_in_the_sekcje_category(): void {
		foreach ( $this->sekcje() as $name => $pattern ) {
			$this->assertSame( array( 'pw-sekcje' ), $pattern['categories'], $name );
			$this->assertNotFalse( $pattern['inserter'] ?? true, $name );
			$this->assertNotEmpty( $pattern['keywords'] ?? array(), $name );
			$this->assertNotSame( '', trim( $pattern['title'] ), $name );
			$this->assertArrayNotHasKey( 'blockTypes', $pattern, $name );
		}
	}

	public function test_sekcje_use_only_blocks_allowed_on_pages(): void {
		$page    = self::factory()->post->create_and_get( array( 'post_type' => 'page' ) );
		$allowed = apply_filters( 'allowed_block_types_all', true, new WP_Block_Editor_Context( array( 'post' => $page ) ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
		$this->assertIsArray( $allowed );

		foreach ( $this->sekcje() as $name => $pattern ) {
			$blocks = self::flatten( parse_blocks( $pattern['content'] ) );
			$this->assertNotEmpty( $blocks, $name );
			foreach ( $blocks as $block ) {
				$this->assertContains( $block['blockName'], $allowed, $name );
			}
		}
	}

	public function test_a_sekcja_is_one_top_level_block(): void {
		foreach ( $this->sekcje() as $name => $pattern ) {
			$top = array_values( array_filter( parse_blocks( $pattern['content'] ), static fn( array $block ): bool => null !== $block['blockName'] ) );

			$this->assertCount( 1, $top, $name );
			$this->assertContains( $top[0]['blockName'], array_merge( array( 'pw/section', 'core/block' ), self::BANDS ), $name );
		}
	}

	public function test_every_section_has_exactly_one_heading(): void {
		foreach ( $this->sekcje() as $name => $pattern ) {
			foreach ( self::flatten( parse_blocks( $pattern['content'] ) ) as $block ) {
				if ( 'pw/section' !== $block['blockName'] ) {
					continue;
				}
				$headings = array_filter(
					self::flatten( $block['innerBlocks'] ),
					static fn( array $inner ): bool => in_array( $inner['blockName'], PW_SECTION_HEADING_BLOCKS, true )
				);
				$this->assertCount( 1, $headings, $name );
			}
		}
	}

	public function test_images_are_left_empty(): void {
		foreach ( $this->sekcje() as $name => $pattern ) {
			foreach ( self::flatten( parse_blocks( $pattern['content'] ) ) as $block ) {
				$this->assertSame( 0, (int) ( $block['attrs']['zdjecieId'] ?? 0 ), $name );
				if ( 'core/gallery' === $block['blockName'] ) {
					$this->assertSame( array(), $block['innerBlocks'], $name );
				}
			}
		}
	}

	public function test_sekcje_render_without_php_notices(): void {
		$notices = array();
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- collect notices of the render.
		set_error_handler(
			static function ( int $errno, string $message ) use ( &$notices ): bool {
				$notices[] = $message;
				return true;
			}
		);
		try {
			foreach ( $this->sekcje() as $pattern ) {
				do_blocks( $pattern['content'] );
			}
		} finally {
			restore_error_handler();
		}

		$this->assertSame( array(), $notices );
	}
}
