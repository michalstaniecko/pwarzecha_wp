<?php
/**
 * Blocks pw/offer-cards + pw/offer-card (#68): grid of Karty ofert linking to Strony oferty.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Front-end markup of Karty ofert.
 */
class OfferCardsTest extends BlockTestCase {

	/**
	 * Serialized pw/offer-card block.
	 *
	 * @param array<string, mixed> $attrs Attributes.
	 */
	private static function card( array $attrs ): string {
		return serialize_block(
			array(
				'blockName'    => 'pw/offer-card',
				'attrs'        => $attrs,
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
	}

	public function test_parent_renders_the_cards_in_a_three_column_grid(): void {
		$html = $this->render_block_markup(
			'pw/offer-cards',
			array(),
			self::card( array( 'tytul' => 'Treningi grupowe' ) ) . self::card( array( 'tytul' => 'Treningi indywidualne' ) )
		);

		$this->assertHtmlHasSelector( $html, 'div.wp-block-pw-offer-cards.sp-grid.sp-grid--3 > article.sp-offer + article.sp-offer' );
	}

	public function test_card_links_to_the_offer_page_by_id_and_follows_a_slug_change(): void {
		$this->set_permalink_structure( '/%postname%/' );
		$page  = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Treningi grupowe',
				'post_name'  => 'treningi-grupowe',
			)
		);
		$attrs = array(
			'tytul'    => 'Treningi grupowe',
			'stronaId' => $page,
		);

		$html = $this->render_block_markup( 'pw/offer-card', $attrs );
		$this->assertHtmlHasSelector( $html, 'article.sp-offer .sp-btn-row > a.sp-btn.sp-btn--secondary[href="' . get_permalink( $page ) . '"]' );
		$this->assertSame( 'Zobacz zajęcia', self::text( $html, 'a.sp-btn' ) );

		wp_update_post(
			array(
				'ID'        => $page,
				'post_name' => 'samoobrona-dla-dzieci',
			)
		);
		$moved = $this->render_block_markup( 'pw/offer-card', $attrs );
		$this->assertStringContainsString( 'samoobrona-dla-dzieci', (string) get_permalink( $page ) );
		$this->assertHtmlHasSelector( $moved, 'a.sp-btn[href="' . get_permalink( $page ) . '"]' );
	}

	public function test_the_button_is_the_only_link_and_is_described_by_the_h3(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$html = $this->render_block_markup(
			'pw/offer-cards',
			array(),
			self::card(
				array(
					'tytul'         => 'Treningi grupowe',
					'przyciskTekst' => 'Zobacz grupy',
					'stronaId'      => $page,
				)
			) . self::card(
				array(
					'tytul'    => 'Treningi indywidualne',
					'stronaId' => $page,
				)
			)
		);

		$cards = self::doc( $html )->querySelectorAll( 'article.sp-offer' );
		$this->assertCount( 2, $cards );
		$ids = array();
		foreach ( $cards as $card ) {
			$this->assertCount( 1, $card->querySelectorAll( 'a' ) );
			// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
			$h3   = $card->querySelector( 'h3' );
			$link = $card->querySelector( 'a.sp-btn' );
			$this->assertNull( $h3->querySelector( 'a' ) );
			$this->assertNotSame( '', $h3->getAttribute( 'id' ) );
			$this->assertSame( $h3->getAttribute( 'id' ), $link->getAttribute( 'aria-describedby' ) );
			$ids[] = $h3->getAttribute( 'id' );
		}
		$this->assertNotSame( $ids[0], $ids[1] );
		$this->assertSame( 'Zobacz grupy', trim( $cards[0]->querySelector( 'a' )->textContent ) );
		// phpcs:enable
	}

	public function test_card_without_a_published_page_has_no_button(): void {
		$draft   = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'draft',
			)
		);
		$deleted = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_delete_post( $deleted, true );

		foreach ( array( 0, $draft, $deleted, 999999 ) as $strona_id ) {
			$html = $this->render_block_markup(
				'pw/offer-card',
				array(
					'tytul'    => 'Dla firm',
					'stronaId' => $strona_id,
				)
			);
			$this->assertHtmlHasSelector( $html, 'article.sp-offer h3' );
			$this->assertStringNotContainsString( '<a ', $html, "stronaId {$strona_id}" );
		}
	}

	public function test_place_lokalizacja_shows_its_address_with_the_map_pin(): void {
		$this->with_data(
			'lokalizacje',
			array(
				array(
					'id'     => 42,
					'nazwa'  => 'Szkoła Podstawowa nr 1',
					'ulica'  => 'ul. Wolności 1',
					'kod'    => '41-500',
					'miasto' => 'Chorzów',
				),
			)
		);

		$html = $this->render_block_markup(
			'pw/offer-card',
			array(
				'tytul'         => 'Treningi grupowe',
				'miejsce'       => 'lokalizacja',
				'lokalizacjaId' => 42,
				'obszarTekst'   => 'Nie ten tekst',
			)
		);

		$this->assertHtmlHasSelector( $html, '.sp-offer__body > h3 + p.sp-offer__place > svg.sp-icon + span' );
		$this->assertSame( 'ul. Wolności 1, 41-500 Chorzów', self::text( $html, '.sp-offer__place' ) );
		$this->assertSame( self::map_pin(), self::doc( $html )->querySelector( '.sp-offer__place svg' )->innerHTML );
	}

	public function test_place_obszar_shows_the_area_line_with_the_same_icon(): void {
		$html = $this->render_block_markup(
			'pw/offer-card',
			array(
				'tytul'         => 'Treningi indywidualne',
				'miejsce'       => 'obszar',
				'obszarTekst'   => 'Chorzów, Katowice i okolice',
				'lokalizacjaId' => 42,
			)
		);

		$this->assertSame( 'Chorzów, Katowice i okolice', self::text( $html, '.sp-offer__place' ) );
		$this->assertSame( self::map_pin(), self::doc( $html )->querySelector( '.sp-offer__place svg' )->innerHTML );
	}

	public function test_no_place_line_without_place_or_with_a_missing_lokalizacja(): void {
		$this->with_data( 'lokalizacje', array() );

		$cases = array(
			array(
				'miejsce'       => 'brak',
				'obszarTekst'   => 'Chorzów',
				'lokalizacjaId' => 42,
			),
			array(
				'miejsce'     => 'obszar',
				'obszarTekst' => '  ',
			),
			array(
				'miejsce'       => 'lokalizacja',
				'lokalizacjaId' => 42,
			),
			array( 'miejsce' => 'lokalizacja' ),
		);
		foreach ( $cases as $attrs ) {
			$html = $this->render_block_markup( 'pw/offer-card', array( 'tytul' => 'Karta' ) + $attrs );
			$this->assertHtmlHasSelector( $html, 'article.sp-offer h3' );
			$this->assertStringNotContainsString( 'sp-offer__place', $html, (string) wp_json_encode( $attrs ) );
		}
	}

	public function test_deleted_lokalizacja_hides_the_place_line(): void {
		$id    = self::factory()->post->create(
			array(
				'post_type'  => 'lokalizacja',
				'post_title' => 'Sala',
				'meta_input' => array( 'pw_miasto' => 'Katowice' ),
			)
		);
		$attrs = array(
			'tytul'         => 'Treningi grupowe',
			'miejsce'       => 'lokalizacja',
			'lokalizacjaId' => $id,
		);
		$this->assertSame( 'Katowice', self::text( $this->render_block_markup( 'pw/offer-card', $attrs ), '.sp-offer__place' ) );

		wp_delete_post( $id, true );
		$this->assertStringNotContainsString( 'sp-offer__place', $this->render_block_markup( 'pw/offer-card', $attrs ) );
	}

	public function test_full_card_has_photo_tag_badge_h3_and_text_in_ds_order(): void {
		$photo = self::factory()->attachment->create_object(
			array(
				'file'           => '2026/11/oferta.jpg',
				'post_mime_type' => 'image/jpeg',
			)
		);
		wp_update_attachment_metadata(
			$photo,
			array(
				'width'  => 1600,
				'height' => 1200,
				'file'   => '2026/11/oferta.jpg',
				'sizes'  => array(
					'pw-photo' => array(
						'file'      => 'oferta-800x600.webp',
						'width'     => 800,
						'height'    => 600,
						'mime-type' => 'image/webp',
					),
				),
			)
		);

		$html = $this->render_block_markup(
			'pw/offer-card',
			array(
				'zdjecieId' => $photo,
				'nadtytul'  => 'Treningi grupowe',
				'plakietka' => 'Pierwszy trening gratis',
				'tytul'     => 'Samoobrona dla dzieci',
				'tekst'     => 'Stałe grupy w Chorzowie i Katowicach.',
			)
		);

		$this->assertHtmlHasSelector( $html, 'article.sp-offer > div.sp-photo.sp-photo--photo:first-child > img[loading="lazy"][srcset][width][height]' );
		$this->assertHtmlHasSelector( $html, 'article.sp-offer > .sp-photo + .sp-offer__tag > span.sp-badge' );
		$this->assertSame( 'Pierwszy trening gratis', self::text( $html, '.sp-offer__tag' ) );
		$this->assertHtmlHasSelector( $html, 'article.sp-offer > .sp-offer__body > p.sp-eyebrow:first-child + h3' );
		$this->assertSame( 'Treningi grupowe', self::text( $html, '.sp-eyebrow' ) );
		$this->assertHtmlHasSelector( $html, '.sp-offer__body > h3 + p.sp-offer__text' );
		$this->assertSame( 'Stałe grupy w Chorzowie i Katowicach.', self::text( $html, '.sp-offer__text' ) );
	}

	public function test_minimal_card_has_no_photo_tag_badge_or_text(): void {
		$html = $this->render_block_markup(
			'pw/offer-card',
			array(
				'zdjecieId' => 999999,
				'nadtytul'  => 'Nie z listy',
				'plakietka' => ' ',
				'tytul'     => 'Dla firm i instytucji',
				'tekst'     => '<br>',
			)
		);

		$this->assertHtmlHasSelector( $html, 'article.sp-offer > .sp-offer__body:only-child > h3:only-child' );
		foreach ( array( 'sp-photo', 'sp-badge', 'sp-eyebrow', 'sp-offer__tag', 'sp-offer__text' ) as $class ) {
			$this->assertStringNotContainsString( $class, $html );
		}
	}

	public function test_badge_without_photo_sits_in_the_body(): void {
		$html = $this->render_block_markup(
			'pw/offer-card',
			array(
				'plakietka' => 'Pierwszy trening gratis',
				'tytul'     => 'Treningi grupowe',
			)
		);

		$this->assertHtmlHasSelector( $html, 'article.sp-offer > .sp-offer__body:only-child > span.sp-badge:first-child + h3' );
		$this->assertStringNotContainsString( 'sp-offer__tag', $html );
	}

	public function test_empty_button_text_falls_back_to_zobacz_zajecia(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$html = $this->render_block_markup(
			'pw/offer-card',
			array(
				'tytul'         => 'Karta',
				'przyciskTekst' => '',
				'stronaId'      => $page,
			)
		);

		$this->assertSame( 'Zobacz zajęcia', self::text( $html, 'a.sp-btn' ) );
	}

	public function test_texts_are_escaped(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$html = $this->render_block_markup(
			'pw/offer-cards',
			array(),
			self::card(
				array(
					'plakietka'     => self::XSS,
					'tytul'         => self::XSS,
					'miejsce'       => 'obszar',
					'obszarTekst'   => self::XSS,
					'tekst'         => self::XSS,
					'przyciskTekst' => self::XSS,
					'stronaId'      => $page,
				)
			)
		);

		$this->assertHtmlHasSelector( $html, 'article.sp-offer h3' );
		$this->assertNoUnescaped( $html );
	}

	public function test_title_is_required(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/offer-card', array( 'tytul' => '<br>' ) ) ) );
	}

	public function test_parent_without_cards_renders_nothing(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/offer-cards' ) ) );
	}

	/**
	 * Inner markup of the `map-pin` icon.
	 */
	private static function map_pin(): string {
		return self::doc( pw_icon( 'map-pin' ) )->querySelector( 'svg' )->innerHTML;
	}

	/**
	 * Parsed HTML fragment.
	 *
	 * @param string $html HTML fragment.
	 */
	private static function doc( string $html ): \Dom\HTMLDocument {
		return \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );
	}

	/**
	 * Text of the first element matching a selector, whitespace collapsed ('' when missing).
	 *
	 * @param string $html     HTML fragment.
	 * @param string $selector CSS selector.
	 */
	private static function text( string $html, string $selector ): string {
		$element = self::doc( $html )->querySelector( $selector );

		return null === $element ? '' : trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', (string) $element->textContent ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
	}
}
