<?php
/**
 * Templates and template parts as files (#85, ADR 0003). Generic: every `templates/*.html` and
 * `parts/*.html` is checked, so a new template (#86, #88) is covered without a new test.
 *
 * @package PW
 */

namespace PW\Tests;

/**
 * Block markup of `theme/templates` and `theme/parts`.
 */
final class TemplatesTest extends \WP_UnitTestCase {

	/**
	 * Template files, keyed by `templates/<name>.html`.
	 *
	 * @return array<string, array{string}>
	 */
	public static function templates(): array {
		return self::files( 'templates' );
	}

	/**
	 * Template and part files, keyed by `<dir>/<name>.html`.
	 *
	 * @return array<string, array{string}>
	 */
	public static function templates_and_parts(): array {
		return self::files( 'templates' ) + self::files( 'parts' );
	}

	/**
	 * Files in a theme directory.
	 *
	 * @param string $dir `templates` or `parts`.
	 * @return array<string, array{string}>
	 */
	private static function files( string $dir ): array {
		$files = array();
		foreach ( glob( dirname( __DIR__, 3 ) . '/theme/' . $dir . '/*.html' ) as $path ) {
			$files[ $dir . '/' . basename( $path ) ] = array( $path );
		}
		return $files;
	}

	/**
	 * Parsed blocks of a file.
	 *
	 * @param string $path File.
	 * @return array<int, array<string, mixed>>
	 */
	private static function blocks( string $path ): array {
		return parse_blocks( (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	}

	/**
	 * Every block of a tree, depth first.
	 *
	 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
	 * @return array<int, array<string, mixed>>
	 */
	private static function flatten( array $blocks ): array {
		$all = array();
		foreach ( $blocks as $block ) {
			$all[] = $block;
			$all   = array_merge( $all, self::flatten( $block['innerBlocks'] ) );
		}
		return $all;
	}

	/**
	 * Slugs of the template parts a template includes.
	 *
	 * @param string $path Template file.
	 * @return string[]
	 */
	private static function part_slugs( string $path ): array {
		$parts = array_filter( self::flatten( self::blocks( $path ) ), static fn( array $b ): bool => 'core/template-part' === $b['blockName'] );
		return array_values( array_map( static fn( array $b ): string => (string) ( $b['attrs']['slug'] ?? '' ), $parts ) );
	}

	public function test_there_are_templates_and_parts(): void {
		$this->assertArrayHasKey( 'templates/index.html', self::templates() );
		$this->assertArrayHasKey( 'templates/front-page.html', self::templates() );
		$this->assertArrayHasKey( 'templates/page.html', self::templates() );
		foreach ( array( 'header', 'footer', 'breadcrumbs' ) as $part ) {
			$this->assertArrayHasKey( 'parts/' . $part . '.html', self::templates_and_parts() );
		}
	}

	/**
	 * Blocks only, all registered.
	 *
	 * @dataProvider templates_and_parts
	 *
	 * @param string $path File.
	 */
	public function test_file_holds_only_registered_blocks( string $path ): void {
		$blocks = self::flatten( self::blocks( $path ) );
		$this->assertNotEmpty( $blocks, 'Empty file.' );

		$registry = \WP_Block_Type_Registry::get_instance();
		foreach ( $blocks as $block ) {
			if ( null === $block['blockName'] ) {
				$this->assertSame( '', trim( $block['innerHTML'] ), 'HTML outside a block: ' . $block['innerHTML'] );
				continue;
			}
			$this->assertTrue( $registry->is_registered( $block['blockName'] ), 'Unregistered block ' . $block['blockName'] );
		}
	}

	/**
	 * Every included part has a file.
	 *
	 * @dataProvider templates_and_parts
	 *
	 * @param string $path File.
	 */
	public function test_included_parts_exist( string $path ): void {
		$this->addToAssertionCount( 1 ); // Parts include no parts.
		foreach ( self::part_slugs( $path ) as $slug ) {
			$this->assertFileExists( dirname( $path, 2 ) . '/parts/' . $slug . '.html' );
		}
	}

	/**
	 * Skip link (WCAG 2.4.1): core's `wp-skip-link` targets the first `<main>`, so every
	 * template has exactly one, `core/group` with the anchor `tresc`.
	 *
	 * @dataProvider templates
	 *
	 * @param string $path Template file.
	 */
	public function test_template_has_header_footer_and_one_main( string $path ): void {
		$blocks = self::flatten( self::blocks( $path ) );
		$mains  = array_values( array_filter( $blocks, static fn( array $b ): bool => 'main' === ( $b['attrs']['tagName'] ?? '' ) ) );

		$this->assertCount( 1, $mains );
		$this->assertSame( 'core/group', $mains[0]['blockName'] );
		$this->assertSame( 'tresc', $mains[0]['attrs']['anchor'] ?? '' );
		$this->assertStringContainsString( 'id="tresc"', $mains[0]['innerHTML'] );

		$parts = self::part_slugs( $path );
		$this->assertSame( 'header', $parts[0] ?? '' );
		$this->assertSame( 'footer', end( $parts ) );
	}

	/**
	 * Parts in order; breadcrumbs everywhere but on the front page and the search results (#88).
	 *
	 * @dataProvider templates
	 *
	 * @param string $path Template file.
	 */
	public function test_breadcrumbs_on_every_template_but_the_front_page_and_search( string $path ): void {
		$expected = in_array( basename( $path ), array( 'front-page.html', 'search.html' ), true ) ? array( 'header', 'footer' ) : array( 'header', 'breadcrumbs', 'footer' );

		$this->assertSame( $expected, self::part_slugs( $path ) );
	}

	public function test_parts_are_declared_with_polish_titles(): void {
		$json  = wp_json_file_decode( get_theme_file_path( 'theme.json' ), array( 'associative' => true ) );
		$parts = array_column( $json['templateParts'], null, 'name' );

		$this->assertEquals(
			array(
				'breadcrumbs' => array( 'Okruszki', 'uncategorized' ),
				'footer'      => array( 'Stopka', 'footer' ),
				'header'      => array( 'Nagłówek', 'header' ),
			),
			array_map( static fn( array $p ): array => array( $p['title'], $p['area'] ), array_intersect_key( $parts, array_flip( array( 'breadcrumbs', 'footer', 'header' ) ) ) )
		);
		$this->assertEqualsCanonicalizing(
			array_map( static fn( string $key ): string => basename( $key, '.html' ), array_keys( self::files( 'parts' ) ) ),
			array_keys( $parts ),
			'Every part file is declared in theme.json and vice versa.'
		);
		$this->assertSame( array(), $json['customTemplates'] ?? null );
	}

	public function test_wordpress_resolves_the_theme_templates(): void {
		foreach ( array( 'front-page', 'page', 'index' ) as $slug ) {
			$template = get_block_template( get_stylesheet() . '//' . $slug );
			$this->assertNotNull( $template, $slug );
			$this->assertSame( 'theme', $template->source );
		}
		$this->assertSame( 'header', get_block_template( get_stylesheet() . '//header', 'wp_template_part' )->area );
		$this->assertSame( 'footer', get_block_template( get_stylesheet() . '//footer', 'wp_template_part' )->area );
	}
}
