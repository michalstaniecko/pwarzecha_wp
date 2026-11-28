<?php
/**
 * Block pw/passes (#69): PassCard grid of the published Karnety (CPT `karnet`, ADR 0007).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Front-end markup of Karnety.
 */
class PassesTest extends BlockTestCase {

	use \PW\Tests\RegistersThemeMeta;

	public function test_renders_nothing_without_karnety(): void {
		$this->with_data( 'karnety', array() );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/passes' ) ) );
	}

	public function test_card_shows_name_price_as_entered_list_and_button(): void {
		$this->with_data(
			'karnety',
			array(
				self::karnet(
					array(
						'nazwa'         => 'Semestr',
						'cena'          => 1200,
						'okresMiesiace' => 5,
						'okresEtykieta' => '/ 5 mies.',
						'obejmuje'      => array( '2 treningi w tygodniu', 'Opieka trenera' ),
					)
				),
			)
		);

		$html = $this->render_block_markup( 'pw/passes', array( 'ctaCel' => 'https://example.org/zapisy/' ) );

		$this->assertHtmlHasSelector( $html, 'div.sp-pass-grid > article.sp-pass:only-child > h3.sp-pass__name' );
		$this->assertSame( 'Semestr', self::text( $html, 'h3' ) );
		// Price as entered (no division by okresMiesiace), one readable line.
		$this->assertSame( '1 200 zł / 5 mies.', self::text( $html, 'p.sp-pass__price' ) );
		$this->assertHtmlHasSelector( $html, 'p.sp-pass__price > span.sp-price + span.sp-pass__unit' );
		$this->assertStringContainsString( "1\u{00A0}200\u{00A0}zł", $html );
		$this->assertSame( 2, self::count_of( $html, 'ul.sp-pass__list > li' ) );
		$this->assertHtmlHasSelector( $html, 'ul.sp-pass__list > li:first-child > svg.sp-icon[aria-hidden="true"]' );
		$this->assertSame( '2 treningi w tygodniu', self::text( $html, 'ul.sp-pass__list > li' ) );
		$this->assertHtmlHasSelector( $html, 'article > a.sp-btn.sp-btn--secondary:last-child[href="https://example.org/zapisy/"]' );
		$this->assertSame( 'Zapisz dziecko', self::text( $html, 'a.sp-btn' ) );
		$this->assertStringNotContainsString( 'sp-pass--featured', $html );
		$this->assertStringNotContainsString( 'Polecany', $html );
	}

	public function test_polecany_is_first_in_the_html_with_badge_and_primary_button(): void {
		$this->with_data(
			'karnety',
			array(
				self::karnet( array( 'nazwa' => 'Miesiąc' ) ),
				self::karnet(
					array(
						'nazwa'    => 'Semestr',
						'polecany' => true,
					)
				),
				self::karnet( array( 'nazwa' => 'Rok' ) ),
			)
		);

		$html = $this->render_block_markup( 'pw/passes' );

		$this->assertSame( array( 'Semestr', 'Miesiąc', 'Rok' ), self::texts( $html, 'h3.sp-pass__name' ) );
		$this->assertHtmlHasSelector( $html, '.sp-pass-grid > article.sp-pass.sp-pass--featured:first-child > h3 + p.sp-pass__badge > span.sp-badge' );
		$this->assertSame( 'Polecany', self::text( $html, '.sp-pass__badge' ) );
		$this->assertSame( 1, self::count_of( $html, '.sp-pass--featured' ) );
		$this->assertHtmlHasSelector( $html, '.sp-pass--featured > a.sp-btn--primary' );
		$this->assertSame( 2, self::count_of( $html, 'article:not(.sp-pass--featured) > a.sp-btn--secondary' ) );
	}

	public function test_shows_only_published_karnety_from_the_cpt_in_menu_order(): void {
		$this->register_theme_meta();
		$karnet = static fn( string $nazwa, int $order, string $status = 'publish' ): int => self::factory()->post->create(
			array(
				'post_type'   => 'karnet',
				'post_title'  => $nazwa,
				'post_status' => $status,
				'menu_order'  => $order,
				'meta_input'  => array(
					'pw_cena'           => 100 * ( $order + 1 ),
					'pw_okres_etykieta' => '/ mies.',
				),
			)
		);
		$karnet( 'Rok', 3 );
		$karnet( 'Szkic', 0, 'draft' );
		$karnet( 'Miesiąc', 1 );
		$karnet( 'Prywatny', 0, 'private' );
		$karnet( 'Semestr', 2 );

		$html = $this->render_block_markup( 'pw/passes' );

		$this->assertSame( array( 'Miesiąc', 'Semestr', 'Rok' ), self::texts( $html, 'h3' ) );
		$this->assertSame( '200 zł / mies.', self::text( $html, '.sp-pass__price' ) );
	}

	public function test_card_without_obejmuje_has_no_list(): void {
		$this->with_data( 'karnety', array( self::karnet() ) );

		$html = $this->render_block_markup( 'pw/passes' );

		$this->assertStringNotContainsString( '<ul', $html );
		$this->assertHtmlHasSelector( $html, 'article > p.sp-pass__price + a.sp-btn' );
	}

	public function test_auto_target_leads_to_the_kontakt_anchor(): void {
		$this->with_data( 'karnety', array( self::karnet() ) );

		$html = $this->render_block_markup( 'pw/passes', array( 'ctaTekst' => 'Zapisz się' ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-btn[href="' . home_url( '/kontakt/#kontakt' ) . '"]' );
		$this->assertSame( 'Zapisz się', self::text( $html, 'a.sp-btn' ) );
	}

	public function test_empty_cta_text_leaves_the_button_out(): void {
		$this->with_data( 'karnety', array( self::karnet() ) );

		$html = $this->render_block_markup( 'pw/passes', array( 'ctaTekst' => ' ' ) );

		$this->assertSame( 0, self::count_of( $html, 'a' ) );
	}

	public function test_karnet_without_a_price_shows_no_zero_price(): void {
		$this->with_data( 'karnety', array( self::karnet( array( 'cena' => 0 ) ) ) );

		$html = $this->render_block_markup( 'pw/passes' );

		$this->assertHtmlHasSelector( $html, 'article.sp-pass > h3' );
		$this->assertStringNotContainsString( 'sp-price', $html );
	}

	public function test_data_and_attributes_are_escaped(): void {
		$this->with_data(
			'karnety',
			array(
				self::karnet(
					array(
						'nazwa'         => self::XSS,
						'okresEtykieta' => self::XSS,
						'obejmuje'      => array( self::XSS ),
						'polecany'      => true,
					)
				),
			)
		);

		$html = $this->render_block_markup(
			'pw/passes',
			array(
				'ctaTekst' => self::XSS,
				'ctaCel'   => 'javascript:alert(1)',
			)
		);

		$this->assertNoUnescaped( $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
		$this->assertSame( 1, self::count_of( $html, 'h3' ) );
	}

	/**
	 * Karnet in the pw_karnety() shape.
	 *
	 * @param array<string, mixed> $fields Fields to override.
	 * @return array<string, mixed>
	 */
	private static function karnet( array $fields = array() ): array {
		return array_merge(
			array(
				'id'            => 1,
				'nazwa'         => 'Karnet',
				'cena'          => 150,
				'okresMiesiace' => 1,
				'okresEtykieta' => '/ mies.',
				'obejmuje'      => array(),
				'polecany'      => false,
			),
			$fields
		);
	}

	/**
	 * Normalised text content of the first element matching a selector.
	 *
	 * @param string $html     HTML fragment.
	 * @param string $selector CSS selector.
	 */
	private static function text( string $html, string $selector ): string {
		$element = self::document( $html )->querySelector( $selector );

		return null === $element ? '' : trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', (string) $element->textContent ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
	}

	/**
	 * Normalised text content of every element matching a selector.
	 *
	 * @param string $html     HTML fragment.
	 * @param string $selector CSS selector.
	 * @return list<string>
	 */
	private static function texts( string $html, string $selector ): array {
		$texts = array();
		foreach ( self::document( $html )->querySelectorAll( $selector ) as $element ) {
			$texts[] = trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', (string) $element->textContent ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
		}
		return $texts;
	}

	/**
	 * Number of elements matching a selector.
	 *
	 * @param string $html     HTML fragment.
	 * @param string $selector CSS selector.
	 */
	private static function count_of( string $html, string $selector ): int {
		return self::document( $html )->querySelectorAll( $selector )->length;
	}

	/**
	 * Parsed HTML fragment.
	 *
	 * @param string $html HTML fragment.
	 */
	private static function document( string $html ): \Dom\HTMLDocument {
		return \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );
	}
}
