<?php
/**
 * Galeria (#65): native core/gallery with the theme look – no own block.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Render filter, registered metadata and theme.json of core/gallery.
 */
class GalleryStyleTest extends BlockTestCase {

	/**
	 * The rendered gallery gets the DS class; the core structure stays.
	 */
	public function test_render_adds_the_ds_class_without_changing_the_structure(): void {
		$html = do_blocks( self::gallery_markup( 3 ) );

		$this->assertHtmlHasSelector( $html, 'figure.wp-block-gallery.has-nested-images.sp-gallery > figure.wp-block-image > img' );
		$this->assertSame( 1, substr_count( $html, 'sp-gallery' ) );
	}

	/**
	 * Gallery photos load lazily, also outside post content (styleguide, patterns).
	 */
	public function test_images_load_lazily(): void {
		$html = do_blocks( self::gallery_markup( 2 ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );

		$images = $doc->querySelectorAll( '.sp-gallery img' );
		$this->assertSame( 2, $images->length );
		foreach ( $images as $image ) {
			$this->assertSame( 'lazy', $image->getAttribute( 'loading' ) );
		}
	}

	/**
	 * The theme.json turns the lightbox off for images and galleries and hides its toggle.
	 *
	 * @dataProvider lightbox_blocks
	 *
	 * @param string $block Block name.
	 */
	public function test_theme_json_disables_the_lightbox( string $block ): void {
		$settings = wp_get_global_settings( array( 'lightbox' ), array( 'block_name' => $block ) );

		$this->assertFalse( $settings['enabled'] ?? null );
		$this->assertFalse( $settings['allowEditing'] ?? null );
	}

	/**
	 * Blocks with lightbox settings.
	 *
	 * @return array<string, array{string}>
	 */
	public static function lightbox_blocks(): array {
		return array(
			'core/image'   => array( 'core/image' ),
			'core/gallery' => array( 'core/gallery' ),
		);
	}

	/**
	 * Clicking a photo opens nothing, even when the saved image asks for a lightbox.
	 */
	public function test_saved_lightbox_attribute_renders_no_lightbox(): void {
		$image = '<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->'
			. '<figure class="wp-block-image size-large"><img src="https://example.org/zdjecie.jpg" alt="Trening"/></figure>'
			. '<!-- /wp:image -->';
		$html  = do_blocks( '<!-- wp:gallery {"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $image . '</figure><!-- /wp:gallery -->' );

		$this->assertStringNotContainsString( 'data-wp-interactive', $html );
		$this->assertStringNotContainsString( 'lightbox', $html );
	}

	/**
	 * Only images of a gallery lose a saved lightbox; a standalone image keeps its attributes.
	 */
	public function test_a_standalone_image_keeps_its_saved_lightbox_attribute(): void {
		$parsed = array(
			'blockName'    => 'core/image',
			'attrs'        => array( 'lightbox' => array( 'enabled' => true ) ),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		);

		$this->assertSame( $parsed, apply_filters( 'render_block_data', $parsed, $parsed, null ) );
	}

	/**
	 * The gallery stylesheet is not part of the shared stylesheet: it loads with core/gallery.
	 */
	public function test_gallery_styles_load_only_with_a_gallery(): void {
		$this->assertStringNotContainsString( 'sp-gallery', (string) file_get_contents( get_theme_file_path( 'build/styles/index.css' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
		$this->assertStringContainsString( 'sp-gallery', (string) file_get_contents( get_theme_file_path( 'build/styles/blocks/gallery.css' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.

		wp_dequeue_style( 'pw-gallery' );
		do_blocks( '<!-- wp:paragraph --><p>Bez galerii</p><!-- /wp:paragraph -->' );
		$this->assertFalse( wp_style_is( 'pw-gallery', 'enqueued' ), 'no gallery rendered' );
		do_blocks( self::gallery_markup( 1 ) );
		$this->assertTrue( wp_style_is( 'pw-gallery', 'enqueued' ) );
	}

	/**
	 * Settings that break the DS grid (gap, spacing, border, colours) are not offered; only
	 * the wide alignment of a Sekcja; new galleries do not link their photos.
	 */
	public function test_metadata_drops_settings_that_break_the_layout(): void {
		$type = \WP_Block_Type_Registry::get_instance()->get_registered( 'core/gallery' );
		$this->assertNotNull( $type );

		$supports = (array) $type->supports;
		$this->assertArrayNotHasKey( 'spacing', $supports );
		$this->assertArrayNotHasKey( '__experimentalBorder', $supports );
		$this->assertArrayNotHasKey( 'color', $supports );
		$this->assertSame( array( 'wide' ), $supports['align'] ?? null );
		$this->assertSame( 'none', $type->attributes['linkTo']['default'] ?? null );
	}

	/**
	 * The block description reminds that photos of children need their parents' consent.
	 */
	public function test_description_mentions_parental_consent(): void {
		$type = \WP_Block_Type_Registry::get_instance()->get_registered( 'core/gallery' );

		$this->assertStringContainsString( 'zgod', (string) $type->description );
		$this->assertStringContainsString( 'rodziców', (string) $type->description );
	}

	/**
	 * Serialized core/gallery with `$count` core/image children (no attachment IDs needed).
	 *
	 * @param int    $count Number of images.
	 * @param string $attrs Gallery attributes JSON.
	 */
	private static function gallery_markup( int $count, string $attrs = '{"linkTo":"none"}' ): string {
		$images = '';
		for ( $i = 1; $i <= $count; $i++ ) {
			$images .= '<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->'
				. '<figure class="wp-block-image size-large"><img src="https://example.org/zdjecie-' . $i . '.jpg" alt="Trening ' . $i . '"/></figure>'
				. '<!-- /wp:image -->';
		}
		return '<!-- wp:gallery ' . $attrs . ' -->'
			. '<figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . $images . '</figure>'
			. '<!-- /wp:gallery -->';
	}
}
