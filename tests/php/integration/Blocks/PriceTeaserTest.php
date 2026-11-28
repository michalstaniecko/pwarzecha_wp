<?php
/**
 * Block pw/price-teaser (#70): „od X zł / mies.” computed from Karnety, with a link to the Cennik.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Front-end markup of Teaser ceny.
 */
class PriceTeaserTest extends BlockTestCase {

	/**
	 * Karnet in the pw_karnety() shape.
	 *
	 * @param int $cena           Price in złoty.
	 * @param int $okres_miesiace Payment period in months.
	 * @return array<string, mixed>
	 */
	private static function karnet( int $cena, int $okres_miesiace ): array {
		return array(
			'id'            => 1,
			'nazwa'         => 'Karnet',
			'cena'          => $cena,
			'okresMiesiace' => $okres_miesiace,
			'okresEtykieta' => '',
			'obejmuje'      => array(),
			'polecany'      => false,
		);
	}

	public function test_shows_the_lowest_monthly_price_of_the_karnety(): void {
		// 160 / 1 = 160, 1111 / 10 = 111.1 → 111, 400 / 3 = 133.
		$this->with_data( 'karnety', array( self::karnet( 160, 1 ), self::karnet( 1111, 10 ), self::karnet( 400, 3 ) ) );

		$html = $this->render_block_markup( 'pw/price-teaser', array( 'naglowekId' => 'pw-h-abc123' ) );

		$this->assertHtmlHasSelector( $html, 'div.sp-price-teaser > div.sp-price-teaser__text > h2.sp-h2#pw-h-abc123' );
		$this->assertHtmlHasSelector( $html, 'div.sp-price-teaser > div.sp-price-teaser__offer > p.sp-price-teaser__amount' );
		$this->assertStringContainsString( 'Ile kosztują zajęcia?</h2>', $html );
		$this->assertSame( 'od 111 zł / mies.', self::text( $html, '.sp-price-teaser__amount' ) );
		$this->assertHtmlHasSelector( $html, '.sp-price-teaser__amount > span.sp-price-teaser__from + span.sp-price + span.sp-price-teaser__unit' );
	}

	public function test_renders_nothing_without_karnety(): void {
		$this->with_data( 'karnety', array() );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/price-teaser' ) ) );
	}

	public function test_renders_nothing_when_no_karnet_has_a_price(): void {
		$this->with_data( 'karnety', array( self::karnet( 0, 1 ), self::karnet( 0, 10 ) ) );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/price-teaser' ) ) );
	}

	public function test_single_monthly_karnet_shows_its_price(): void {
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );

		$html = $this->render_block_markup( 'pw/price-teaser' );

		$this->assertSame( 'od 150 zł / mies.', self::text( $html, '.sp-price-teaser__amount' ) );
	}

	public function test_text_is_a_lead_under_the_h2_and_left_out_when_empty(): void {
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );

		$with = $this->render_block_markup( 'pw/price-teaser', array( 'tekst' => 'Płatność <strong>miesięczna</strong> lub za semestr.' ) );
		$this->assertHtmlHasSelector( $with, '.sp-price-teaser__text > h2.sp-h2 + p.sp-lead:last-child > strong' );

		$without = $this->render_block_markup( 'pw/price-teaser', array( 'tekst' => '<br>' ) );
		$this->assertHtmlHasSelector( $without, '.sp-price-teaser__text > h2.sp-h2:only-child' );
	}

	public function test_without_naglowek_id_the_id_is_derived_from_the_title(): void {
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );

		$html = $this->render_block_markup( 'pw/price-teaser', array( 'tytul' => 'Grafik zajęć' ) );

		// md5( 'Grafik zajęć' ) starts with d01a1d (RenderHelpersTest).
		$this->assertHtmlHasSelector( $html, 'h2#pw-h-d01a1d' );
	}

	public function test_links_to_the_chosen_cennik_page_by_id(): void {
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );
		$page = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Ceny',
				'post_name'  => 'ceny-zajec',
			)
		);

		$html = $this->render_block_markup( 'pw/price-teaser', array( 'linkStronaId' => $page ) );

		$this->assertHtmlHasSelector( $html, '.sp-price-teaser__offer > p + a.sp-link[href="' . get_permalink( $page ) . '"]' );
		$this->assertSame( 'Zobacz cennik', self::text( $html, 'a.sp-link' ) );
		$this->assertHtmlHasSelector( $html, 'a.sp-link > svg.sp-icon' );
	}

	public function test_without_a_chosen_page_links_to_the_cennik_page_by_path(): void {
		// Plain permalinks: the page URL (?page_id=) differs from the home_url( '/cennik/' ) fallback.
		$this->set_permalink_structure( '' );
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );
		$cennik = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'cennik',
			)
		);

		$html = $this->render_block_markup( 'pw/price-teaser', array( 'linkTekst' => 'Pełny cennik' ) );
		$this->assertHtmlHasSelector( $html, 'a.sp-link[href="' . get_permalink( $cennik ) . '"]' );
		$this->assertSame( 'Pełny cennik', self::text( $html, 'a.sp-link' ) );

		$draft = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'draft',
			)
		);
		$html  = $this->render_block_markup( 'pw/price-teaser', array( 'linkStronaId' => $draft ) );
		$this->assertHtmlHasSelector( $html, 'a.sp-link[href="' . get_permalink( $cennik ) . '"]' );
	}

	public function test_without_any_cennik_page_links_to_the_cennik_path(): void {
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );

		$html = $this->render_block_markup( 'pw/price-teaser', array( 'linkStronaId' => 999999 ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-link[href="' . home_url( '/cennik/' ) . '"]' );
	}

	public function test_empty_link_text_leaves_the_link_out(): void {
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );

		$html = $this->render_block_markup( 'pw/price-teaser', array( 'linkTekst' => ' ' ) );

		$this->assertStringNotContainsString( '<a', $html );
	}

	public function test_attributes_are_escaped(): void {
		$this->with_data( 'karnety', array( self::karnet( 150, 1 ) ) );

		$html = $this->render_block_markup(
			'pw/price-teaser',
			array(
				'tytul'      => 'Cena ' . self::XSS,
				'tekst'      => self::XSS,
				'linkTekst'  => self::XSS,
				'naglowekId' => self::XSS,
			)
		);

		$this->assertNoUnescaped( $html );
		$this->assertSame( 1, substr_count( $html, '<h2' ) );
	}

	/**
	 * Normalised text content of the first element matching a selector.
	 *
	 * @param string $html     HTML fragment.
	 * @param string $selector CSS selector.
	 */
	private static function text( string $html, string $selector ): string {
		$document = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );
		$element  = $document->querySelector( $selector );

		return null === $element ? '' : trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', (string) $element->textContent ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
	}
}
