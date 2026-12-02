<?php
/**
 * Patterns `pw/offer-cards-6` and `pw/offer-links` (#88): the 6 Strony oferty found by slug
 * (PW_OFFER_PAGE_SLUGS), so the 404 and search templates store no page IDs.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Patterns;

use PW\Tests\BlockTestCase;

/**
 * Pattern content and front-end markup.
 */
class OfferCards6Test extends BlockTestCase {

	public function set_up(): void {
		parent::set_up();
		$this->set_permalink_structure( '/%postname%/' );
		// The registry includes a pattern file once per request and keeps its output; re-read it
		// after the pages of each test, like the next request would.
		$registry = \WP_Block_Patterns_Registry::get_instance();
		foreach ( self::slugs() as $slug ) {
			$pattern = $registry->get_registered( $slug[0] );
			if ( null === $pattern ) {
				continue;
			}
			unset( $pattern['content'] );
			$pattern['filePath'] = get_theme_file_path( 'patterns/' . substr( $slug[0], 3 ) . '.php' );
			$registry->unregister( $slug[0] );
			$registry->register( $slug[0], $pattern );
		}
	}

	/**
	 * Content of a registered pattern (evaluated now, like the template does on each request).
	 *
	 * @param string $slug Pattern slug.
	 */
	private static function content( string $slug ): string {
		$pattern = \WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
		return (string) ( $pattern['content'] ?? '' );
	}

	/**
	 * Attributes of the pw/offer-card blocks of the pattern, in order.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function cards(): array {
		$cards = array();
		foreach ( parse_blocks( self::content( 'pw/offer-cards-6' ) ) as $block ) {
			foreach ( $block['innerBlocks'] as $inner ) {
				if ( 'pw/offer-card' === $inner['blockName'] ) {
					$cards[] = $inner['attrs'];
				}
			}
		}
		return $cards;
	}

	/**
	 * A page at a slug.
	 *
	 * @param string $slug   Slug.
	 * @param string $status Post status.
	 */
	private static function page( string $slug, string $status = 'publish' ): int {
		return self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => $slug,
				'post_title'  => 'Strona ' . $slug,
				'post_status' => $status,
			)
		);
	}

	/**
	 * Both patterns are registered, outside the inserter (template-only).
	 *
	 * @dataProvider slugs
	 *
	 * @param string $slug Pattern slug.
	 */
	public function test_pattern_is_registered_outside_the_inserter( string $slug ): void {
		$pattern = \WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );

		$this->assertIsArray( $pattern );
		$this->assertFalse( $pattern['inserter'] );
	}

	/**
	 * Pattern slugs.
	 *
	 * @return array<string, array{string}>
	 */
	public static function slugs(): array {
		return array(
			'cards' => array( 'pw/offer-cards-6' ),
			'links' => array( 'pw/offer-links' ),
		);
	}

	public function test_without_offer_pages_there_are_no_cards_and_no_links(): void {
		$this->assertSame( array(), self::cards() );
		$this->assertSame( '', trim( do_blocks( '<!-- wp:pattern {"slug":"pw/offer-cards-6"} /-->' ) ) );
		$this->assertSame( '', trim( do_blocks( '<!-- wp:pattern {"slug":"pw/offer-links"} /-->' ) ) );
	}

	public function test_cards_point_at_the_published_offer_pages_found_by_slug_in_menu_order(): void {
		$slugs = PW_OFFER_PAGE_SLUGS;
		// Created in reverse order: the card order comes from PW_OFFER_PAGE_SLUGS, not from IDs.
		$szkoly  = self::page( $slugs[5] );
		$doros   = self::page( $slugs[2] );
		$chorzow = self::page( $slugs[0] );
		self::page( $slugs[1], 'draft' );

		$this->assertSame( array( $chorzow, $doros, $szkoly ), array_column( self::cards(), 'stronaId' ) );

		$html = do_blocks( '<!-- wp:pattern {"slug":"pw/offer-cards-6"} /-->' );
		$this->assertHtmlHasSelector( $html, '.wp-block-pw-offer-cards.sp-grid--3 > article.sp-offer a[href="' . get_permalink( $chorzow ) . '"]' );
		$this->assertSame( 3, substr_count( $html, '<article' ) );
	}

	public function test_all_six_pages_give_six_cards_with_their_offer_group(): void {
		foreach ( PW_OFFER_PAGE_SLUGS as $slug ) {
			self::page( $slug );
		}
		$cards = self::cards();

		$this->assertCount( 6, $cards );
		$this->assertSame(
			array( 'Treningi grupowe', 'Treningi grupowe', 'Treningi indywidualne', 'Treningi indywidualne', 'Dla firm i instytucji', 'Dla firm i instytucji' ),
			array_column( $cards, 'nadtytul' )
		);
		$this->assertSame( 'Pierwszy trening gratis', $cards[0]['plakietka'] );
		$this->assertArrayNotHasKey( 'plakietka', $cards[2] );
		foreach ( $cards as $card ) {
			$this->assertNotSame( '', $card['tytul'] );
			$this->assertContains( $card['nadtytul'], PW_OFFER_CARD_NADTYTULY );
		}
	}

	public function test_card_shows_the_address_of_the_lokalizacja_pointing_at_its_page_else_the_area(): void {
		$chorzow = self::page( PW_OFFER_PAGE_SLUGS[0] );
		self::page( PW_OFFER_PAGE_SLUGS[2] );
		$this->with_data(
			'lokalizacje',
			array(
				array(
					'id'              => 42,
					'stronaOfertyId'  => $chorzow,
					'stronaOfertyUrl' => 'https://example.com/inny-adres/',
				),
			)
		);
		$cards = self::cards();

		$this->assertSame( 'lokalizacja', $cards[0]['miejsce'] );
		$this->assertSame( 42, $cards[0]['lokalizacjaId'] );
		$this->assertSame( 'obszar', $cards[1]['miejsce'] );
		$this->assertSame( 'Chorzów, Katowice i okolice', $cards[1]['obszarTekst'] );
	}

	public function test_links_list_the_published_offer_pages_in_menu_order(): void {
		$katowice = self::page( PW_OFFER_PAGE_SLUGS[1] );
		$chorzow  = self::page( PW_OFFER_PAGE_SLUGS[0] );
		self::page( PW_OFFER_PAGE_SLUGS[4], 'private' );

		$html = do_blocks( '<!-- wp:pattern {"slug":"pw/offer-links"} /-->' );

		$this->assertHtmlHasSelector( $html, 'ul.wp-block-list.sp-empty__links > li:first-child > a[href="' . get_permalink( $chorzow ) . '"]' );
		$this->assertHtmlHasSelector( $html, 'ul.sp-empty__links > li:nth-child(2) > a[href="' . get_permalink( $katowice ) . '"]' );
		$this->assertSame( 2, substr_count( $html, '<li' ) );
		$this->assertStringContainsString( '>Chorzów</a>', $html );
	}

	public function test_pattern_markup_is_valid_block_markup(): void {
		foreach ( PW_OFFER_PAGE_SLUGS as $slug ) {
			self::page( $slug );
		}
		foreach ( array_keys( self::slugs() ) as $key ) {
			$content = self::content( self::slugs()[ $key ][0] );
			// Re-serializing the parsed blocks gives the same markup (no stray HTML, valid delimiters).
			$this->assertSame( $content, serialize_blocks( parse_blocks( $content ) ), $key );
		}
	}
}
