<?php
/**
 * Integration tests of the pw/section block (#55).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Sekcja: background, anchor, width and `aria-labelledby` from the inner heading.
 */
class SectionTest extends BlockTestCase {

	private const INNER = '<!-- wp:paragraph --><p>Treść Sekcji</p><!-- /wp:paragraph -->';

	/**
	 * Every Sekcja background.
	 *
	 * @return array<string, array{0: string}>
	 */
	public function backgrounds(): array {
		return array(
			'base'  => array( 'base' ),
			'light' => array( 'light' ),
			'navy'  => array( 'navy' ),
		);
	}

	/**
	 * Background class on the section.
	 *
	 * @dataProvider backgrounds
	 *
	 * @param string $tlo Background.
	 */
	public function test_background_class_for_each_value( string $tlo ): void {
		$html = $this->render_block_markup( 'pw/section', array( 'tlo' => $tlo ), self::INNER );

		$this->assertHtmlHasSelector( $html, "section.sp-section.sp-section--{$tlo} > div.sp-container > p" );
	}

	public function test_unknown_background_falls_back_to_base(): void {
		$html = $this->render_block_markup( 'pw/section', array( 'tlo' => 'red' ), self::INNER );

		$this->assertHtmlHasSelector( $html, 'section.sp-section.sp-section--base' );
		$this->assertStringNotContainsString( 'sp-section--red', $html );
	}

	public function test_wide_width_by_default_and_content_width_on_request(): void {
		$wide    = $this->render_block_markup( 'pw/section', array(), self::INNER );
		$content = $this->render_block_markup( 'pw/section', array( 'szerokosc' => 'content' ), self::INNER );

		$this->assertHtmlHasSelector( $wide, 'section > div.sp-container:not(.sp-container--content)' );
		$this->assertHtmlHasSelector( $content, 'section > div.sp-container.sp-container--content' );
	}

	public function test_valid_anchor_becomes_the_section_id(): void {
		$html = $this->render_block_markup( 'pw/section', array( 'kotwica' => 'grafik-2' ), self::INNER );

		$this->assertHtmlHasSelector( $html, 'section#grafik-2' );
	}

	/**
	 * Anchors outside `[a-z0-9-]`.
	 *
	 * @return array<string, array{0: string}>
	 */
	public function invalid_anchors(): array {
		return array(
			'xss'       => array( self::XSS ),
			'uppercase' => array( 'Grafik' ),
			'space'     => array( 'nasz grafik' ),
			'polish'    => array( 'zajęcia' ),
		);
	}

	/**
	 * Invalid anchor: no `id`, nothing unescaped.
	 *
	 * @dataProvider invalid_anchors
	 *
	 * @param string $kotwica Anchor.
	 */
	public function test_anchor_with_disallowed_characters_is_dropped( string $kotwica ): void {
		$html = $this->render_block_markup( 'pw/section', array( 'kotwica' => $kotwica ), self::INNER );

		$this->assertHtmlHasSelector( $html, 'section.sp-section:not([id])' );
		$this->assertNoUnescaped( $html );
	}

	public function test_empty_section_renders_nothing(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/section', array( 'tlo' => 'navy' ) ) ) );
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/section', array(), "\n\t" ) ) );
	}

	/**
	 * Serialized inner block with a Sekcja heading. #56 and #70 may not be registered yet, so the
	 * tests read the id only from `aria-labelledby` (the id comes from parsed attributes).
	 *
	 * @param string               $name  `pw/section-heading` or `pw/price-teaser`.
	 * @param array<string, mixed> $attrs Block attributes.
	 */
	private static function heading( string $name, array $attrs ): string {
		return serialize_block(
			array(
				'blockName'    => $name,
				'attrs'        => $attrs,
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
	}

	/**
	 * Blocks with a Sekcja heading.
	 *
	 * @return array<string, array{0: string}>
	 */
	public function heading_blocks(): array {
		return array(
			'section-heading' => array( 'pw/section-heading' ),
			'price-teaser'    => array( 'pw/price-teaser' ),
		);
	}

	/**
	 * `aria-labelledby` = generated id of the heading text.
	 *
	 * @dataProvider heading_blocks
	 *
	 * @param string $name Heading block.
	 */
	public function test_labelledby_points_at_the_heading_id( string $name ): void {
		$html = $this->render_block_markup(
			'pw/section',
			array(),
			self::heading( $name, array( 'tytul' => 'Grafik zajęć' ) ) . self::INNER
		);

		$this->assertHtmlHasSelector( $html, 'section.sp-section[aria-labelledby="pw-h-d01a1d"]' );
	}

	/**
	 * `aria-labelledby` = stored `naglowekId`.
	 *
	 * @dataProvider heading_blocks
	 *
	 * @param string $name Heading block.
	 */
	public function test_labelledby_uses_the_stored_heading_id( string $name ): void {
		$html = $this->render_block_markup(
			'pw/section',
			array(),
			self::heading(
				$name,
				array(
					'tytul'      => 'Grafik zajęć',
					'naglowekId' => 'pw-h-abc123',
				)
			) . self::INNER
		);

		$this->assertHtmlHasSelector( $html, 'section.sp-section[aria-labelledby="pw-h-abc123"]' );
	}

	public function test_labelledby_takes_the_first_heading_also_nested(): void {
		$inner = '<!-- wp:group --><div class="wp-block-group">'
			. self::heading(
				'pw/section-heading',
				array(
					'naglowekId' => 'pierwszy',
					'tytul'      => 'Pierwszy',
				)
			)
			. '</div><!-- /wp:group -->'
			. self::heading(
				'pw/price-teaser',
				array(
					'naglowekId' => 'drugi',
					'tytul'      => 'Drugi',
				)
			)
			. self::INNER;

		$html = $this->render_block_markup( 'pw/section', array(), $inner );

		$this->assertHtmlHasSelector( $html, 'section.sp-section[aria-labelledby="pierwszy"]' );
	}

	public function test_heading_without_title_is_skipped(): void {
		$inner = self::heading(
			'pw/section-heading',
			array(
				'naglowekId' => 'pusty',
				'tytul'      => '<strong> </strong>',
			)
		)
			. self::heading( 'pw/section-heading', array( 'tytul' => 'Grafik zajęć' ) )
			. self::INNER;

		$html = $this->render_block_markup( 'pw/section', array(), $inner );

		$this->assertHtmlHasSelector( $html, 'section.sp-section[aria-labelledby="pw-h-d01a1d"]' );
	}

	public function test_no_heading_means_no_labelledby(): void {
		$html = $this->render_block_markup( 'pw/section', array(), self::INNER );

		$this->assertHtmlHasSelector( $html, 'section.sp-section:not([aria-labelledby])' );
	}

	public function test_labelledby_is_escaped(): void {
		$html = $this->render_block_markup(
			'pw/section',
			array(),
			self::heading( 'pw/section-heading', array( 'tytul' => self::XSS ) ) . self::INNER
		);

		$this->assertNoUnescaped( $html );
		$this->assertHtmlHasSelector( $html, 'section.sp-section[aria-labelledby^="pw-h-"]' );
	}

	public function test_labelledby_uses_the_default_title_of_a_registered_heading_block(): void {
		$registry = \WP_Block_Type_Registry::get_instance();
		$stand_in = ! $registry->is_registered( 'pw/price-teaser' );
		if ( $stand_in ) {
			// Stand-in until #70 lands, with its default `tytul`.
			register_block_type(
				'pw/price-teaser',
				array(
					'attributes'      => array(
						'tytul' => array(
							'type'    => 'string',
							'default' => 'Ile kosztują zajęcia?',
						),
					),
					'render_callback' => static fn() => '',
				)
			);
		}

		try {
			$html = $this->render_block_markup( 'pw/section', array(), self::heading( 'pw/price-teaser', array() ) . self::INNER );
		} finally {
			if ( $stand_in ) {
				unregister_block_type( 'pw/price-teaser' );
			}
		}

		$this->assertHtmlHasSelector( $html, 'section.sp-section[aria-labelledby="pw-h-44ad9e"]' );
	}

	public function test_labelledby_matches_the_rendered_section_heading_h2(): void {
		$html = $this->render_block_markup(
			'pw/section',
			array(),
			self::heading( 'pw/section-heading', array( 'tytul' => 'Grafik <strong>zajęć</strong>' ) ) . self::INNER
		);

		$this->assertHtmlHasSelector( $html, 'section.sp-section[aria-labelledby="pw-h-d01a1d"] > .sp-container h2#pw-h-d01a1d' );
	}
}
