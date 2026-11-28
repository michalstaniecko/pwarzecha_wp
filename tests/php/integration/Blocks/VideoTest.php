<?php
/**
 * Film `pw/video`: YouTube facade, no third-party request before the click (#64, ADR 0008).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Front render of the block.
 */
class VideoTest extends BlockTestCase {

	private const ID = 'dQw4w9WgXcQ';

	public function test_renders_the_facade_button_with_the_title_in_its_label(): void {
		$html = $this->render_block_markup(
			'pw/video',
			array(
				'youtubeId' => self::ID,
				'tytul'     => 'Trening w parach',
				'meta'      => '2:30',
			)
		);

		$this->assertHtmlHasSelector( $html, 'figure.sp-video[data-pw-facade="youtube"] > button.sp-video__play[type="button"][aria-label="Odtwórz film: Trening w parach"]' );
		$this->assertHtmlHasSelector( $html, 'figure.sp-video > figcaption.sp-video__caption > .sp-video__title' );
		$this->assertStringContainsString( '2:30', $html );
		$this->assertHtmlHasSelector( $html, '.sp-video__play svg.sp-icon' );
		$this->assertHtmlHasSelector( $html, 'p.sp-video-note' );
	}

	public function test_points_the_facade_at_youtube_nocookie_and_renders_no_iframe(): void {
		$html = $this->render_block_markup( 'pw/video', array( 'youtubeId' => self::ID ) );

		$this->assertHtmlHasSelector( $html, '.sp-video[data-pw-src="https://www.youtube-nocookie.com/embed/' . self::ID . '?autoplay=1"]' );
		$this->assertStringNotContainsString( '<iframe', $html );
		$this->assertHtmlHasSelector( $html, 'button.sp-video__play[aria-label="Odtwórz film"]' );
		$this->assertHtmlHasSelector( $html, '.sp-video[data-pw-title="Film YouTube"]' );
		$this->assertHtmlHasSelector( $html, '.sp-video[data-pw-allow~="autoplay;"]' );
	}

	/**
	 * Empty, malformed or URL values (the editor extracts the ID; render.php only validates).
	 *
	 * @dataProvider invalid_ids
	 *
	 * @param string $youtube_id Invalid value.
	 */
	public function test_renders_nothing_without_a_valid_film_id( string $youtube_id ): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/video', array( 'youtubeId' => $youtube_id ) ) ) );
	}

	/**
	 * Values that are not a YouTube film ID.
	 *
	 * @return array<string, array{string}>
	 */
	public function invalid_ids(): array {
		return array(
			'empty'     => array( '' ),
			'too short' => array( 'abc' ),
			'url'       => array( 'https://youtu.be/' . self::ID ),
			'bad chars' => array( 'dQw4w9WgX"Q' ),
		);
	}

	public function test_without_a_thumbnail_renders_the_plain_variant_and_never_ytimg(): void {
		$html = $this->render_block_markup(
			'pw/video',
			array(
				'youtubeId'   => self::ID,
				'miniaturaId' => 0,
			)
		);

		$this->assertStringNotContainsString( '<img', $html );
		$this->assertStringNotContainsString( 'ytimg', $html );
		$this->assertHtmlHasSelector( $html, '.sp-video__play .sp-video__icon svg' );
	}

	public function test_renders_the_media_library_thumbnail_lazily(): void {
		$attachment = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );

		$html = $this->render_block_markup(
			'pw/video',
			array(
				'youtubeId'   => self::ID,
				'miniaturaId' => $attachment,
			)
		);

		$this->assertHtmlHasSelector( $html, 'button.sp-video__play .sp-photo img[loading="lazy"]' );
		$this->assertStringNotContainsString( 'ytimg', $html );
	}

	public function test_escapes_the_title_and_meta(): void {
		$html = $this->render_block_markup(
			'pw/video',
			array(
				'youtubeId' => self::ID,
				'tytul'     => self::XSS,
				'meta'      => self::XSS,
			)
		);

		$this->assertNoUnescaped( $html );
	}

	public function test_loads_the_shared_facade_module_only_where_a_film_renders(): void {
		$module = wp_script_modules()->get_registered( 'pw/facade' );
		$this->assertNotNull( $module, 'pw/facade script module is registered.' );
		$this->assertStringEndsWith( '/build/facade/index.js', $module['src'] );
		$this->assertSame( array(), $module['dependencies'] );

		$this->render_block_markup( 'pw/video', array( 'youtubeId' => 'abc' ) );
		$this->assertNotContains( 'pw/facade', wp_script_modules()->get_queue() );

		$this->render_block_markup( 'pw/video', array( 'youtubeId' => self::ID ) );
		$this->assertContains( 'pw/facade', wp_script_modules()->get_queue() );
	}

	public function tear_down(): void {
		wp_dequeue_script_module( 'pw/facade' );
		parent::tear_down();
	}
}
