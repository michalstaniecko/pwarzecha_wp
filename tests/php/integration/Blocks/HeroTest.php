<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Block pw/hero: the page's only H1, photo background or light, CTA, phone and „linijka” (#57).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class HeroTest extends BlockTestCase {

	/**
	 * 16:9 JPEG attachment with theme sub-sizes and an alt text (metadata only, no processing).
	 *
	 * @param string $alt Alt text from the media library.
	 */
	private function photo( string $alt = 'Trening dzieci na sali' ): int {
		$id    = self::factory()->attachment->create_object(
			array(
				'file'           => '2026/11/hero.jpg',
				'post_mime_type' => 'image/jpeg',
			)
		);
		$sizes = array();
		foreach ( array(
			'pw-hero'    => array( 1920, 1080 ),
			'pw-hero-md' => array( 1280, 720 ),
			'pw-wide'    => array( 960, 540 ),
		) as $name => $size ) {
			$sizes[ $name ] = array(
				'file'      => "hero-{$size[0]}x{$size[1]}.webp",
				'width'     => $size[0],
				'height'    => $size[1],
				'mime-type' => 'image/webp',
			);
		}
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => 2560,
				'height' => 1440,
				'file'   => '2026/11/hero.jpg',
				'sizes'  => $sizes,
			)
		);
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		return $id;
	}

	/**
	 * First element matching a selector.
	 *
	 * @param string $html     Markup.
	 * @param string $selector CSS selector.
	 */
	private function element( string $html, string $selector ): \Dom\Element {
		$doc     = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );
		$element = $doc->querySelector( $selector );
		$this->assertNotNull( $element, "No `$selector` in: $html" );
		return $element;
	}

	public function test_photo_is_the_lcp_background_image(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'zdjecieId' => $this->photo(),
				'tytul'     => 'Samoobrona dla dzieci',
			)
		);

		$this->assertHtmlHasSelector( $html, 'section.sp-hero > div.sp-hero__media:first-child > img' );
		$this->assertHtmlHasSelector( $html, 'div.sp-hero__media + div.sp-hero__inner.sp-container.sp-container--gutter > div.sp-hero__content > h1' );
		$this->assertStringNotContainsString( 'sp-hero--plain', $html );
		$img = $this->element( $html, '.sp-hero__media > img' );
		$this->assertNotSame( 'lazy', $img->getAttribute( 'loading' ), 'LCP image is never lazy' );
		$this->assertSame( 'high', $img->getAttribute( 'fetchpriority' ) );
		$this->assertSame( 'async', $img->getAttribute( 'decoding' ) );
		$this->assertSame( '1920', $img->getAttribute( 'width' ) );
		$this->assertSame( '1080', $img->getAttribute( 'height' ) );
		$this->assertStringContainsString( 'hero-1280x720.webp 1280w', $img->getAttribute( 'srcset' ) );
		$this->assertSame( '100vw', $img->getAttribute( 'sizes' ) );
		$this->assertSame( 'Trening dzieci na sali', $img->getAttribute( 'alt' ) );
	}

	public function test_without_photo_renders_the_light_hero_without_an_image(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'media' => 'brak',
				'tytul' => 'Cennik',
				'lead'  => 'Karnety i zasady płatności.',
			)
		);

		$this->assertHtmlHasSelector( $html, 'section.sp-hero.sp-hero--plain > div.sp-hero__inner > div.sp-hero__content > h1' );
		$this->assertStringContainsString( '>Cennik</h1>', $html );
		$this->assertHtmlHasSelector( $html, 'h1 + p.sp-lead' );
		$this->assertStringNotContainsString( '<img', $html );
		$this->assertStringNotContainsString( 'sp-hero__media', $html );
	}

	public function test_photo_mode_without_a_photo_renders_like_the_light_hero(): void {
		$html = $this->render_block_markup( 'pw/hero', array( 'tytul' => 'Trener' ) );

		$this->assertHtmlHasSelector( $html, 'section.sp-hero.sp-hero--plain' );
		$this->assertStringNotContainsString( '<img', $html );
		$this->assertStringNotContainsString( 'sp-hero__media', $html );
	}

	public function test_large_size_adds_the_modifier(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'zdjecieId' => $this->photo(),
				'rozmiar'   => 'duzy',
				'tytul'     => 'Samoobrona dla dzieci',
			)
		);

		$this->assertHtmlHasSelector( $html, 'section.sp-hero.sp-hero--large' );
		$this->assertStringNotContainsString(
			'sp-hero--large',
			$this->render_block_markup( 'pw/hero', array( 'tytul' => 'Cennik' ) )
		);
	}

	/**
	 * Renders the Hero as part of a page with that content (the current post).
	 *
	 * @param string               $content Page content besides the Hero.
	 * @param array<string, mixed> $attrs   Hero attributes.
	 */
	private function render_on_page( string $content, array $attrs = array() ): string {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);
		$this->go_to( get_permalink( $id ) );
		$GLOBALS['post'] = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the page being rendered.
		return $this->render_block_markup( 'pw/hero', $attrs + array( 'tytul' => 'Treningi' ) );
	}

	public function test_automatic_cta_leads_to_the_contact_block_on_the_page(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 100 200' ) );
		$html = $this->render_on_page( '<!-- wp:pw/contact /-->' );

		$this->assertHtmlHasSelector( $html, '.sp-hero__content a.sp-btn.sp-btn--primary[href="#kontakt"]' );
		$this->assertStringContainsString( '>Umów pierwszy trening</a>', $html );
	}

	public function test_automatic_cta_without_a_contact_block_leads_to_the_contact_page(): void {
		$html = $this->render_on_page( '<!-- wp:paragraph --><p>Cennik</p><!-- /wp:paragraph -->' );

		$this->assertHtmlHasSelector( $html, 'a.sp-btn--primary[href="' . home_url( '/kontakt/#kontakt' ) . '"]' );
	}

	public function test_own_cta_target_wins(): void {
		$html = $this->render_on_page(
			'<!-- wp:pw/contact /-->',
			array(
				'ctaCel'   => 'https://example.com/zapisy/',
				'ctaTekst' => 'Zapisz się',
			)
		);

		$this->assertHtmlHasSelector( $html, 'a.sp-btn--primary[href="https://example.com/zapisy/"]' );
		$this->assertStringContainsString( '>Zapisz się</a>', $html );
		$this->assertStringNotContainsString( '#kontakt', $html );
	}

	public function test_phone_button_shows_the_number_from_the_site_data(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 100 200' ) );

		$html = $this->render_block_markup( 'pw/hero', array( 'tytul' => 'Grafik' ) );

		$this->assertHtmlHasSelector( $html, 'div.sp-btn-row > a.sp-btn--primary + a.sp-btn.sp-btn--phone[href="tel:+48600100200"]' );
		$this->assertStringContainsString( '<span class="sp-btn__number sp-nowrap">+48 600 100 200</span>', $html );
	}

	public function test_without_a_phone_in_the_site_data_there_is_no_phone_button(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '' ) );

		$html = $this->render_block_markup( 'pw/hero', array( 'tytul' => 'Grafik' ) );

		$this->assertStringNotContainsString( 'sp-btn--phone', $html );
		$this->assertHtmlHasSelector( $html, 'div.sp-btn-row > a.sp-btn--primary' );
	}

	public function test_buttons_can_be_switched_off(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 100 200' ) );

		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'tytul'        => 'Kontakt',
				'ctaPokaz'     => false,
				'telefonPokaz' => false,
			)
		);

		$this->assertStringNotContainsString( 'sp-btn', $html );
	}

	public function test_free_training_line_with_its_icon_by_default(): void {
		$html = $this->render_block_markup( 'pw/hero', array( 'tytul' => 'Treningi' ) );

		$this->assertHtmlHasSelector( $html, '.sp-hero__content > p.sp-hero__free:last-child > svg.sp-icon[aria-hidden="true"]' );
		$this->assertStringContainsString( 'Pierwszy trening jest zawsze bezpłatny</p>', $html );
	}

	public function test_free_training_line_text_and_icon_are_editable(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'tytul'        => 'Zajęcia w szkołach',
				'linijkaTekst' => 'Pierwsze zajęcia pokazowe są bezpłatne',
				'linijkaIkona' => 'award',
			)
		);

		$this->assertStringContainsString( 'Pierwsze zajęcia pokazowe są bezpłatne</p>', $html );
		$this->assertStringContainsString( pw_icon( 'award' ), $html );
		$this->assertStringNotContainsString( pw_icon( 'gift' ), $html );
	}

	public function test_switched_off_free_training_line_is_not_rendered(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'tytul'        => 'Kontakt',
				'linijkaPokaz' => false,
			)
		);

		$this->assertStringNotContainsString( 'sp-hero__free', $html );
	}

	public function test_eyebrow_and_meta(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'media'    => 'brak',
				'nadtytul' => 'O mnie',
				'tytul'    => 'Polityka prywatności',
				'meta'     => 'Ostatnia aktualizacja: 28 listopada 2026',
			)
		);

		$this->assertHtmlHasSelector( $html, '.sp-hero__content > p.sp-eyebrow:first-child + h1' );
		$this->assertStringContainsString( '>O mnie</p>', $html );
		$this->assertHtmlHasSelector( $html, '.sp-hero__content > p.sp-hero__meta' );
		$this->assertStringContainsString( '>Ostatnia aktualizacja: 28 listopada 2026</p>', $html );
	}

	public function test_empty_optional_texts_render_no_empty_elements(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'tytul'        => 'Grafik',
				'ctaPokaz'     => false,
				'telefonPokaz' => false,
				'linijkaPokaz' => false,
			)
		);

		$this->assertStringNotContainsString( 'sp-eyebrow', $html );
		$this->assertStringNotContainsString( 'sp-lead', $html );
		$this->assertStringNotContainsString( 'sp-hero__meta', $html );
		$this->assertStringNotContainsString( 'sp-btn-row', $html );
	}

	public function test_renders_exactly_one_h1(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 100 200' ) );

		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'zdjecieId' => $this->photo(),
				'nadtytul'  => 'O mnie',
				'tytul'     => 'Przemysław Warzecha',
				'lead'      => 'Trener samoobrony.',
				'meta'      => 'Meta',
			)
		);

		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertStringNotContainsString( '<h2', $html );
	}

	public function test_without_a_title_renders_nothing(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/hero', array( 'lead' => 'Sam lead' ) ) ) );
	}

	public function test_escapes_texts_and_urls(): void {
		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'nadtytul'     => self::XSS,
				'tytul'        => self::XSS,
				'lead'         => self::XSS,
				'ctaTekst'     => self::XSS,
				'ctaCel'       => 'javascript:alert(1)',
				'linijkaTekst' => self::XSS,
				'linijkaIkona' => self::XSS,
				'meta'         => self::XSS,
			)
		);

		$this->assertNoUnescaped( $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
	}

	public function test_posts_page_source_takes_its_title_and_excerpt(): void {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Aktualności',
				'post_excerpt' => 'Co słychać na treningach.',
			)
		);
		update_option( 'page_for_posts', $page );

		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'media'  => 'brak',
				'zrodlo' => 'strona-wpisow',
				'tytul'  => 'Wpisany tytuł',
				'lead'   => 'Wpisany lead',
			)
		);

		$this->assertStringContainsString( '>Aktualności</h1>', $html );
		$this->assertStringContainsString( '>Co słychać na treningach.</p>', $html );
		$this->assertStringNotContainsString( 'Wpisany', $html );
	}

	public function test_posts_page_source_without_a_posts_page_keeps_the_own_texts(): void {
		update_option( 'page_for_posts', 0 );

		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'zrodlo' => 'strona-wpisow',
				'tytul'  => 'Aktualności',
			)
		);

		$this->assertStringContainsString( '>Aktualności</h1>', $html );
	}

	public function test_search_source_shows_the_escaped_query(): void {
		$this->go_to( home_url( '/?s=' . rawurlencode( 'samoobrona <script>' ) ) );

		$html = $this->render_block_markup(
			'pw/hero',
			array(
				'media'  => 'brak',
				'zrodlo' => 'wyszukiwanie',
				'tytul'  => 'Wpisany tytuł',
			)
		);

		$this->assertStringContainsString( '>Wyniki dla: samoobrona &lt;script&gt;</h1>', $html );
		$this->assertNoUnescaped( $html );
	}
}
