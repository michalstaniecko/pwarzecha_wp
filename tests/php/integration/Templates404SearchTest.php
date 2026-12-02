<?php
/**
 * Templates `404.html` and `search.html` (#88, decyzje-ds-i-layoutow §3 „404 i wyniki
 * wyszukiwania”): Hero without a photo, short text and the way to the Strony oferty.
 * Parsing and the skeleton are covered by the generic TemplatesTest.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use PW\Tests\BlockTestCase;

/**
 * Content and rendering of the 404 and search templates.
 */
class Templates404SearchTest extends BlockTestCase {

	/**
	 * Markup of a theme template file.
	 *
	 * @param string $name Template name without `.html`.
	 */
	private static function markup( string $name ): string {
		return (string) file_get_contents( get_theme_file_path( 'templates/' . $name . '.html' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	}

	/**
	 * Every block of a template, depth first.
	 *
	 * @param string $name Template name.
	 * @return array<int, array<string, mixed>>
	 */
	private static function blocks( string $name ): array {
		$flatten = static function ( array $blocks ) use ( &$flatten ): array {
			$all = array();
			foreach ( $blocks as $block ) {
				if ( null !== $block['blockName'] ) {
					$all[] = $block;
				}
				$all = array_merge( $all, $flatten( $block['innerBlocks'] ) );
			}
			return $all;
		};
		return $flatten( parse_blocks( self::markup( $name ) ) );
	}

	/**
	 * First block of a type in a template.
	 *
	 * @param string $name       Template name.
	 * @param string $block_name Block name.
	 * @return array<string, mixed>
	 */
	private static function first( string $name, string $block_name ): array {
		foreach ( self::blocks( $name ) as $block ) {
			if ( $block_name === $block['blockName'] ) {
				return $block;
			}
		}
		self::fail( $block_name . ' not in ' . $name );
	}

	public function test_wordpress_resolves_both_theme_templates(): void {
		foreach ( array( '404', 'search' ) as $slug ) {
			$template = get_block_template( get_stylesheet() . '//' . $slug );
			$this->assertNotNull( $template, $slug );
			$this->assertSame( 'theme', $template->source );
		}
	}

	public function test_404_hero_has_no_photo_no_buttons_and_no_free_training_line(): void {
		$hero = self::first( '404', 'pw/hero' )['attrs'];

		$this->assertSame( 'brak', $hero['media'] );
		$this->assertSame( 'Nie znaleziono strony', $hero['tytul'] );
		$this->assertSame( '[...]', $hero['lead'] );
		$this->assertFalse( $hero['ctaPokaz'] );
		$this->assertFalse( $hero['telefonPokaz'] );
		$this->assertFalse( $hero['linijkaPokaz'] );
	}

	public function test_404_points_to_the_offer_cards_pattern_inside_a_section_without_page_ids(): void {
		$section = self::first( '404', 'pw/section' );
		$names   = array_column( $section['innerBlocks'], 'blockName' );

		$this->assertSame( array( 'core/paragraph', 'core/pattern' ), $names );
		$this->assertStringContainsString( 'Sprawdź nasze zajęcia:', $section['innerBlocks'][0]['innerHTML'] );
		$this->assertSame( 'pw/offer-cards-6', $section['innerBlocks'][1]['attrs']['slug'] );
		$this->assertDoesNotMatchRegularExpression( '/"(stronaId|ref|id)"\s*:\s*\d/', self::markup( '404' ) );
	}

	public function test_search_hero_shows_the_query(): void {
		$hero = self::first( 'search', 'pw/hero' )['attrs'];

		$this->assertSame( 'brak', $hero['media'] );
		$this->assertSame( 'wyszukiwanie', $hero['zrodlo'] );
		$this->assertFalse( $hero['ctaPokaz'] );
		$this->assertFalse( $hero['telefonPokaz'] );
		$this->assertFalse( $hero['linijkaPokaz'] );
	}

	public function test_search_lists_the_main_query_with_pagination_and_an_empty_state_with_offer_links(): void {
		$query = self::first( 'search', 'core/query' );
		$this->assertTrue( $query['attrs']['query']['inherit'] );

		$template = self::first( 'search', 'core/post-template' );
		$this->assertSame( 'is-style-sp-results', $template['attrs']['className'] );
		$this->assertSame( array( 'core/post-title', 'core/post-excerpt' ), array_column( $template['innerBlocks'], 'blockName' ) );

		self::first( 'search', 'core/query-pagination' );

		$empty = array_column( self::first( 'search', 'core/query-no-results' )['innerBlocks'], 'attrs', 'blockName' );
		$this->assertSame( 'pw/offer-links', $empty['core/pattern']['slug'] ?? '' );
	}

	public function test_search_page_escapes_the_query_and_lists_matching_posts(): void {
		self::factory()->post->create(
			array(
				'post_title'   => 'Samoobrona w Chorzowie',
				'post_content' => 'samoobrona',
			)
		);
		$this->go_to( home_url( '/?s=samoobrona' ) );
		$html = do_blocks( self::markup( 'search' ) );

		$this->assertHtmlHasSelector( $html, 'main#tresc h1' );
		$this->assertStringContainsString( 'Wyniki dla: samoobrona', $html );
		$this->assertHtmlHasSelector( $html, 'ul.wp-block-post-template.is-style-sp-results > li h2.wp-block-post-title > a' );
		$this->assertStringContainsString( 'Samoobrona w Chorzowie', $html );

		$this->go_to( home_url( '/?s=' . rawurlencode( self::XSS ) ) );
		$html = do_blocks( self::markup( 'search' ) );

		$this->assertNoUnescaped( $html );
		$this->assertHtmlHasSelector( $html, '.wp-block-query-no-results' );
	}
}
