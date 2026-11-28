<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Block pw/reviews: Opinie as images, first `widoczne` visible, the rest in a native `<details>` (#66).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class ReviewsTest extends BlockTestCase {

	/**
	 * Image attachment of an Opinia (a screenshot), alt = the Opinia's text.
	 *
	 * @param string $alt     Alt text ('' = none).
	 * @param string $caption Attachment caption (source, e.g. "Google, Anna K.").
	 */
	private function opinia( string $alt, string $caption = '' ): int {
		$file = '2026/11/opinia-' . wp_generate_password( 6, false ) . '.png';
		$id   = self::factory()->attachment->create_object(
			array(
				'file'           => $file,
				'post_mime_type' => 'image/png',
				'post_excerpt'   => $caption,
			)
		);
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => 720,
				'height' => 1100,
				'file'   => $file,
				'sizes'  => array(),
			)
		);
		if ( '' !== $alt ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		}
		return $id;
	}

	/**
	 * Alt texts of the rendered images, in document order.
	 *
	 * @param string $html Block HTML.
	 * @return list<string>
	 */
	private static function alts( string $html ): array {
		preg_match_all( '/<img [^>]*alt="([^"]*)"/', $html, $matches );
		return $matches[1];
	}

	public function test_renders_the_opinie_in_the_order_of_the_attribute(): void {
		$a = $this->opinia( 'Opinia A' );
		$b = $this->opinia( 'Opinia B' );
		$c = $this->opinia( 'Opinia C' );

		$html = $this->render_block_markup( 'pw/reviews', array( 'obrazy' => array( $c, $a, $b ) ) );

		$this->assertHtmlHasSelector( $html, 'div.sp-reviews > figure.sp-review > img' );
		$this->assertSame( array( 'Opinia C', 'Opinia A', 'Opinia B' ), self::alts( $html ) );
	}

	/**
	 * Attachments with alt texts `Opinia 1` … `Opinia n`.
	 *
	 * @param int $n How many.
	 * @return list<int>
	 */
	private function opinie( int $n ): array {
		$ids = array();
		for ( $i = 1; $i <= $n; $i++ ) {
			$ids[] = $this->opinia( 'Opinia ' . $i );
		}
		return $ids;
	}

	public function test_shows_six_and_hides_the_rest_in_a_native_details(): void {
		$html = $this->render_block_markup( 'pw/reviews', array( 'obrazy' => $this->opinie( 9 ) ) );

		$visible = explode( '<details', $html )[0];
		$this->assertSame( array( 'Opinia 1', 'Opinia 2', 'Opinia 3', 'Opinia 4', 'Opinia 5', 'Opinia 6' ), self::alts( $visible ) );
		$this->assertHtmlHasSelector( $html, 'details.sp-reviews-more > summary.sp-btn.sp-btn--secondary' );
		$this->assertHtmlHasSelector( $html, 'details.sp-reviews-more > summary + div.sp-reviews > figure.sp-review > img[alt="Opinia 9"]' );
		$this->assertStringContainsString( '>Pokaż więcej opinii</summary>', $html );
		$this->assertSame( 9, count( self::alts( $html ) ) );
	}

	public function test_without_more_than_visible_renders_no_details(): void {
		$html = $this->render_block_markup( 'pw/reviews', array( 'obrazy' => $this->opinie( 6 ) ) );

		$this->assertSame( 6, count( self::alts( $html ) ) );
		$this->assertStringNotContainsString( '<details', $html );
	}

	public function test_visible_count_and_button_text_come_from_the_attributes(): void {
		$html = $this->render_block_markup(
			'pw/reviews',
			array(
				'obrazy'      => $this->opinie( 4 ),
				'widoczne'    => 2,
				'wiecejTekst' => 'Więcej referencji',
			)
		);

		$this->assertSame( array( 'Opinia 1', 'Opinia 2' ), self::alts( explode( '<details', $html )[0] ) );
		$this->assertStringContainsString( '>Więcej referencji</summary>', $html );
	}

	/**
	 * Out-of-range `widoczne` is clamped to 1–12.
	 *
	 * @dataProvider out_of_range_visible
	 *
	 * @param int $widoczne Attribute value.
	 * @param int $expected Visible Opinie.
	 */
	public function test_visible_count_is_clamped( int $widoczne, int $expected ): void {
		$html = $this->render_block_markup(
			'pw/reviews',
			array(
				'obrazy'   => $this->opinie( 14 ),
				'widoczne' => $widoczne,
			)
		);

		$this->assertCount( $expected, self::alts( explode( '<details', $html )[0] ) );
	}

	/**
	 * Values outside 1–12.
	 *
	 * @return array<string, array{int, int}>
	 */
	public function out_of_range_visible(): array {
		return array(
			'zero'     => array( 0, 1 ),
			'negative' => array( -3, 1 ),
			'too many' => array( 20, 12 ),
		);
	}

	public function test_skips_an_opinia_without_alt(): void {
		$html = $this->render_block_markup(
			'pw/reviews',
			array( 'obrazy' => array( $this->opinia( 'Opinia A' ), $this->opinia( '' ), $this->opinia( '   ' ) ) )
		);

		$this->assertSame( array( 'Opinia A' ), self::alts( $html ) );
	}

	public function test_skips_ids_that_are_not_image_attachments(): void {
		$post = self::factory()->post->create();
		$a    = $this->opinia( 'Opinia A' );
		$b    = $this->opinia( 'Opinia B' );
		wp_delete_attachment( $b, true );

		$html = $this->render_block_markup( 'pw/reviews', array( 'obrazy' => array( 999999, $a, $post, $b ) ) );

		$this->assertSame( array( 'Opinia A' ), self::alts( $html ) );
	}

	/**
	 * Nothing usable → nothing on the front end.
	 *
	 * @dataProvider empty_lists
	 *
	 * @param array<mixed> $obrazy Attribute value.
	 */
	public function test_renders_nothing_without_opinie( array $obrazy ): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/reviews', array( 'obrazy' => $obrazy ) ) ) );
	}

	/**
	 * Empty or unusable lists.
	 *
	 * @return array<string, array{array<mixed>}>
	 */
	public function empty_lists(): array {
		return array(
			'empty'   => array( array() ),
			'missing' => array( array( 999999, 0, -1 ) ),
		);
	}

	public function test_caption_gets_the_source_icon(): void {
		$html = $this->render_block_markup(
			'pw/reviews',
			array(
				'obrazy' => array(
					$this->opinia( 'Opinia A', 'Opinia z Google' ),
					$this->opinia( 'Opinia B', 'Facebook, Anna K.' ),
					$this->opinia( 'Opinia C', 'Przedszkole nr 5' ),
					$this->opinia( 'Opinia D' ),
				),
			)
		);

		$this->assertHtmlHasSelector( $html, 'figure.sp-review:nth-child(1) > figcaption > svg.sp-icon + span' );
		$this->assertStringContainsString( 'Opinia z Google', $html );
		$this->assertHtmlHasSelector( $html, 'figure.sp-review:nth-child(2) > figcaption > svg.sp-icon' );
		$this->assertHtmlHasSelector( $html, 'figure.sp-review:nth-child(3) > figcaption > span' );
		$this->assertStringContainsString( 'Przedszkole nr 5', $html );
		$this->assertNotSame( pw_icon( 'brand-google' ), pw_icon( 'brand-facebook' ) );
		$this->assertStringContainsString( pw_icon( 'brand-google' ), $html );
		$this->assertStringContainsString( pw_icon( 'brand-facebook' ), $html );
		$this->assertSame( 2, substr_count( $html, '<svg' ) );
		$this->assertSame( 3, substr_count( $html, '<figcaption' ) );
	}

	public function test_images_are_lazy_with_dimensions(): void {
		$html = $this->render_block_markup( 'pw/reviews', array( 'obrazy' => array( $this->opinia( 'Opinia A' ) ) ) );

		$this->assertHtmlHasSelector( $html, 'figure.sp-review > img[loading="lazy"][width][height]' );
	}

	public function test_has_no_review_schema(): void {
		$html = $this->render_block_markup(
			'pw/reviews',
			array( 'obrazy' => array( $this->opinia( 'Świetne zajęcia', 'Google' ) ) )
		);

		$this->assertDoesNotMatchRegularExpression( '/itemtype|itemprop|application\/ld\+json|schema\.org/i', $html );
	}

	public function test_escapes_texts(): void {
		$html = $this->render_block_markup(
			'pw/reviews',
			array(
				'obrazy'      => array( $this->opinia( self::XSS, self::XSS ), $this->opinia( 'Opinia B' ) ),
				'widoczne'    => 1,
				'wiecejTekst' => self::XSS,
			)
		);

		$this->assertNoUnescaped( $html );
	}
}
