<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Block pw/text-media (#58): text (InnerBlocks) beside a photo, or text alone.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class TextMediaTest extends BlockTestCase {

	private const INNER = '<!-- wp:paragraph --><p>Treść Sekcji.</p><!-- /wp:paragraph -->';

	/**
	 * JPEG attachment with the pw-photo and pw-square sizes and an alt text.
	 */
	private function attachment(): int {
		$id = self::factory()->attachment->create_object(
			array(
				'file'           => '2026/11/sala.jpg',
				'post_mime_type' => 'image/jpeg',
			)
		);
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => 1600,
				'height' => 1200,
				'file'   => '2026/11/sala.jpg',
				'sizes'  => array(
					'pw-photo'  => array(
						'file'      => 'sala-800x600.webp',
						'width'     => 800,
						'height'    => 600,
						'mime-type' => 'image/webp',
					),
					'pw-square' => array(
						'file'      => 'sala-600x600.webp',
						'width'     => 600,
						'height'    => 600,
						'mime-type' => 'image/webp',
					),
				),
			)
		);
		update_post_meta( $id, '_wp_attachment_image_alt', 'Trening w sali w Chorzowie' );
		return $id;
	}

	/**
	 * Renders pw/text-media with a paragraph inside.
	 *
	 * @param array<string, mixed> $attrs Block attributes.
	 */
	private function render( array $attrs ): string {
		return $this->render_block_markup( 'pw/text-media', $attrs, self::INNER );
	}

	public function test_default_puts_the_text_first_and_a_lazy_4_3_photo_after_it(): void {
		$html = $this->render( array( 'zdjecieId' => $this->attachment() ) );

		$this->assertHtmlHasSelector( $html, 'div.wp-block-pw-text-media.sp-split > div.sp-split__text.sp-prose:first-child > p' );
		$this->assertHtmlHasSelector( $html, 'div.sp-split > div.sp-split__text + div.sp-split__media:last-child > div.sp-photo.sp-photo--photo > img' );
		$this->assertHtmlHasSelector( $html, 'img[loading="lazy"][width="800"][height="600"][alt="Trening w sali w Chorzowie"]' );
		$this->assertStringContainsString( '>Treść Sekcji.</p>', $html );
		$this->assertStringNotContainsString( 'sp-split--', $html );
	}

	public function test_media_left_adds_the_modifier_and_keeps_the_text_first_in_the_dom(): void {
		$html = $this->render(
			array(
				'media'     => 'lewo',
				'zdjecieId' => $this->attachment(),
			)
		);

		$this->assertHtmlHasSelector( $html, 'div.sp-split.sp-split--media-left > div.sp-split__text:first-child + div.sp-split__media:last-child img' );
		$this->assertStringNotContainsString( 'sp-split--text', $html );
	}

	public function test_media_none_renders_the_text_alone_at_reading_width(): void {
		$html = $this->render(
			array(
				'media'     => 'brak',
				'zdjecieId' => $this->attachment(),
			)
		);

		$this->assertHtmlHasSelector( $html, 'div.sp-split.sp-split--text > div.sp-split__text:only-child' );
		$this->assertStringNotContainsString( 'sp-split__media', $html );
		$this->assertStringNotContainsString( '<img', $html );
	}

	public function test_without_a_photo_it_renders_like_media_none(): void {
		foreach ( array( 'prawo', 'lewo' ) as $media ) {
			$html = $this->render( array( 'media' => $media ) );

			$this->assertHtmlHasSelector( $html, 'div.sp-split.sp-split--text > div.sp-split__text:only-child', $media );
			$this->assertStringNotContainsString( 'sp-split--media-left', $html, $media );
		}

		$html = $this->render( array( 'zdjecieId' => 999999 ) );
		$this->assertHtmlHasSelector( $html, 'div.sp-split.sp-split--text', 'Missing attachment' );
	}

	public function test_square_ratio_uses_the_square_photo(): void {
		$html = $this->render(
			array(
				'zdjecieId' => $this->attachment(),
				'proporcja' => '1:1',
			)
		);

		$this->assertHtmlHasSelector( $html, 'div.sp-split__media > div.sp-photo.sp-photo--square > img[width="600"][height="600"]' );
		$this->assertStringNotContainsString( 'sp-photo--photo', $html );
	}

	public function test_link_points_to_the_current_url_of_the_page_after_its_slug_changes(): void {
		$this->set_permalink_structure( '/%postname%/' );
		$page  = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'trener',
			)
		);
		$attrs = array(
			'linkTekst'    => 'Więcej o trenerze',
			'linkStronaId' => $page,
		);

		$html = $this->render( $attrs );
		$this->assertHtmlHasSelector( $html, 'div.sp-split__text > p.sp-split__action:last-child > a.sp-link[href$="/trener/"]' );
		$this->assertStringContainsString( 'Więcej o trenerze', $html );

		wp_update_post(
			array(
				'ID'        => $page,
				'post_name' => 'o-trenerze',
			)
		);
		$html = $this->render( $attrs );
		$this->assertHtmlHasSelector( $html, 'p.sp-split__action > a.sp-link[href$="/o-trenerze/"]' );
	}

	public function test_link_is_after_the_inner_blocks(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$html = $this->render(
			array(
				'linkTekst'    => 'Więcej o trenerze',
				'linkStronaId' => $page,
			)
		);

		$this->assertHtmlHasSelector( $html, 'div.sp-split__text > p + p.sp-split__action:last-child' );
	}

	public function test_without_a_published_page_or_text_there_is_no_link(): void {
		$draft = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'draft',
			)
		);
		$page  = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$cases = array(
			'no page'      => array(
				'linkTekst'    => 'Więcej o trenerze',
				'linkStronaId' => 0,
			),
			'missing page' => array(
				'linkTekst'    => 'Więcej o trenerze',
				'linkStronaId' => 999999,
			),
			'draft page'   => array(
				'linkTekst'    => 'Więcej o trenerze',
				'linkStronaId' => $draft,
			),
			'empty text'   => array(
				'linkTekst'    => ' ',
				'linkStronaId' => $page,
			),
		);

		foreach ( $cases as $label => $attrs ) {
			$html = $this->render( $attrs );
			$this->assertStringNotContainsString( 'sp-split__action', $html, $label );
			$this->assertStringNotContainsString( 'sp-link', $html, $label );
		}
	}

	public function test_link_text_is_escaped(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$html = $this->render(
			array(
				'linkTekst'    => 'Więcej ' . self::XSS,
				'linkStronaId' => $page,
			)
		);

		$this->assertNoUnescaped( $html );
	}

	public function test_accepts_headings_text_lists_checklist_social_and_company_data_as_inner_blocks(): void {
		$type = \WP_Block_Type_Registry::get_instance()->get_registered( 'pw/text-media' );

		$this->assertNotNull( $type );
		$this->assertEqualsCanonicalizing(
			array(
				'pw/section-heading',
				'core/heading',
				'core/paragraph',
				'core/list',
				'pw/checklist-pair',
				'pw/social',
				'pw/company-data',
			),
			$type->allowed_blocks
		);
	}

	public function test_age_badge_paragraph_renders_inside_the_text(): void {
		$html = $this->render_block_markup(
			'pw/text-media',
			array(),
			'<!-- wp:paragraph {"className":"is-style-badge-quiet"} --><p class="is-style-badge-quiet">7–12 lat</p><!-- /wp:paragraph -->' . self::INNER
		);

		$this->assertHtmlHasSelector( $html, 'div.sp-split__text > p.is-style-badge-quiet:first-child + p' );
	}

	public function test_without_inner_content_renders_nothing(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/text-media', array( 'zdjecieId' => $this->attachment() ) ) ) );
	}
}
