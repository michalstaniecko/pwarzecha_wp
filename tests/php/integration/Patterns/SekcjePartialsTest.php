<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Slug-less pattern partials (#89) in theme/inc/patterns/: pw_sekcja() and the Karty ofert,
 * reused by #88 (`pw/offer-cards-6`) and #91 (Szablon oferty).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Patterns;

use InvalidArgumentException;
use PW\Tests\BlockTestCase;

/**
 * Karty ofert resolve Strony oferty by slug; Sekcje take their arguments.
 */
class SekcjePartialsTest extends BlockTestCase {

	public static function set_up_before_class(): void {
		parent::set_up_before_class();
		require_once get_theme_file_path( 'inc/patterns/sekcje.php' );
	}

	/**
	 * Publishes a page at a slug.
	 *
	 * @param string $slug   Slug.
	 * @param string $status Post status.
	 */
	private function page( string $slug, string $status = 'publish' ): int {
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
	 * Attributes of the pw/offer-card blocks in markup.
	 *
	 * @param string $markup Serialized blocks.
	 * @return array<int, array<string, mixed>>
	 */
	private static function cards( string $markup ): array {
		$grid = parse_blocks( $markup )[0];
		self::assertSame( 'pw/offer-cards', $grid['blockName'] );
		return array_column( $grid['innerBlocks'], 'attrs' );
	}

	public function test_offer_cards_link_the_six_offer_pages_in_menu_order(): void {
		$ids = array();
		foreach ( array_reverse( PW_OFFER_PAGE_SLUGS ) as $slug ) {
			$ids[ $slug ] = $this->page( $slug );
		}

		$cards = self::cards( pw_pattern_offer_cards() );

		$this->assertSame( array_values( array_map( static fn( string $slug ): int => $ids[ $slug ], PW_OFFER_PAGE_SLUGS ) ), array_column( $cards, 'stronaId' ) );
		$this->assertSame( array( 'Chorzów', 'Katowice', 'Treningi 1:1 dla dorosłych', 'Treningi 1:1 dla dzieci', 'Przedszkola', 'Szkoły i instytucje' ), array_column( $cards, 'tytul' ) );
		$this->assertSame(
			array( 'Treningi grupowe', 'Treningi grupowe', 'Treningi indywidualne', 'Treningi indywidualne', 'Dla firm i instytucji', 'Dla firm i instytucji' ),
			array_column( $cards, 'nadtytul' )
		);
		$this->assertSame( array( 'Pierwszy trening gratis', 'Pierwszy trening gratis' ), array_column( $cards, 'plakietka' ) );
	}

	public function test_a_missing_or_unpublished_page_gives_no_card(): void {
		$katowice = $this->page( 'samoobrona-dla-dzieci-i-mlodziezy-katowice' );
		$this->page( 'treningi-indywidualne-dla-dzieci', 'draft' );

		$cards = self::cards( pw_pattern_offer_cards() );

		$this->assertSame( array( $katowice ), array_column( $cards, 'stronaId' ) );
	}

	public function test_no_offer_page_gives_an_empty_grid(): void {
		$this->assertSame( array(), self::cards( pw_pattern_offer_cards() ) );
	}

	public function test_a_card_shows_the_lokalizacja_of_its_page_otherwise_the_area(): void {
		$chorzow = $this->page( 'samoobrona-dla-dzieci-i-mlodziezy-chorzow' );
		$this->page( 'zajecia-w-przedszkolach' );
		$this->with_data(
			'lokalizacje',
			array(
				array(
					'id'              => 77,
					'stronaOfertyId'  => $chorzow,
					'stronaOfertyUrl' => 'https://example.com/inny-adres/',
				),
			)
		);

		$cards = self::cards( pw_pattern_offer_cards( array( 'samoobrona-dla-dzieci-i-mlodziezy-chorzow', 'zajecia-w-przedszkolach' ) ) );

		$this->assertSame( 'lokalizacja', $cards[0]['miejsce'] );
		$this->assertSame( 77, $cards[0]['lokalizacjaId'] );
		$this->assertSame( 'obszar', $cards[1]['miejsce'] );
		$this->assertSame( 'Chorzów, Katowice i okolice', $cards[1]['obszarTekst'] );
	}

	public function test_offer_cards_take_any_page_slugs(): void {
		$id = $this->page( 'trener' );

		$cards = self::cards( pw_pattern_offer_cards( array( '/trener/' ) ) );

		$this->assertSame( $id, $cards[0]['stronaId'] );
		$this->assertSame( 'Strona trener', $cards[0]['tytul'] );
	}

	public function test_offer_cards_render_with_the_page_link(): void {
		$id = $this->page( 'zajecia-w-przedszkolach' );

		$html = do_blocks( pw_pattern_offer_cards() );

		$this->assertHtmlHasSelector( $html, 'article.sp-offer a[href="' . get_permalink( $id ) . '"]' );
	}

	public function test_a_sekcja_takes_its_background_anchor_and_heading(): void {
		$section = parse_blocks(
			pw_sekcja(
				'faq',
				array(
					'tlo'     => 'light',
					'kotwica' => 'pytania',
					'tytul'   => 'Pytania o płatności',
					'pytania' => 2,
				)
			)
		)[0];

		$this->assertSame( 'pw/section', $section['blockName'] );
		$this->assertSame(
			array(
				'tlo'     => 'light',
				'kotwica' => 'pytania',
			),
			$section['attrs']
		);
		$this->assertSame( 'Pytania o płatności', $section['innerBlocks'][0]['attrs']['tytul'] );
		$this->assertCount( 2, $section['innerBlocks'][1]['innerBlocks'] );
	}

	public function test_the_default_background_is_not_stored(): void {
		$this->assertSame( array(), parse_blocks( pw_sekcja( 'film' ) )[0]['attrs'] );
	}

	public function test_a_hero_takes_its_attributes(): void {
		$hero = parse_blocks(
			pw_sekcja(
				'hero',
				array(
					'tytul'    => 'Cennik',
					'atrybuty' => array( 'media' => 'brak' ),
				)
			)
		)[0];

		$this->assertSame( 'pw/hero', $hero['blockName'] );
		$this->assertSame( 'Cennik', $hero['attrs']['tytul'] );
		$this->assertSame( 'brak', $hero['attrs']['media'] );
	}

	public function test_paragraphs_and_lists_escape_text_unless_inline_html_is_allowed(): void {
		$tekst = 'Zobacz <a href="/grafik/">Grafik</a> <script>x</script>';

		$this->assertStringContainsString( '&lt;a href', pw_pattern_paragraph( $tekst ) );
		$this->assertStringContainsString( '<p>Zobacz <a href="/grafik/">Grafik</a> x</p>', pw_pattern_paragraph( $tekst, '', true ) );
		$this->assertStringContainsString( '&lt;a href', pw_pattern_list( array( $tekst ) ) );
		$this->assertStringContainsString( '<li>Zobacz <a href="/grafik/">Grafik</a> x</li>', pw_pattern_list( array( $tekst ), 'check-yes', true ) );
	}

	public function test_an_unknown_kind_is_rejected(): void {
		$this->expectException( InvalidArgumentException::class );

		pw_sekcja( 'nieznana' );
	}
}
