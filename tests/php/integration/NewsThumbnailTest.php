<?php
/**
 * Default Aktualności photo (#87): pw_news_thumbnail() and `post_thumbnail_html` for posts
 * without a featured image.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use PW\Tests\BlockTestCase;

/**
 * Featured image or the theme's default photo, in the card and in core/post-featured-image.
 */
class NewsThumbnailTest extends BlockTestCase {

	public function test_post_without_a_featured_image_gets_the_default_photo(): void {
		$post_id = self::factory()->post->create();

		$html = pw_news_thumbnail( $post_id );

		$this->assertHtmlHasSelector( $html, 'div.sp-photo.sp-photo--wide > img[alt=""][width="800"][height="450"][loading="lazy"]' );
		$this->assertHtmlHasSelector( $html, 'img[src$="assets/images/aktualnosc-domyslna-800x450.jpg"]' );
		$this->assertHtmlHasSelector( $html, 'img[srcset*="aktualnosc-domyslna-800x450.webp 800w"][srcset*="aktualnosc-domyslna-1600x900.webp 1600w"][sizes]' );
	}

	public function test_default_photo_files_are_16_by_9_in_both_formats(): void {
		foreach ( array( array( 800, 450 ), array( 1600, 900 ) ) as $dims ) {
			foreach ( array( 'jpg', 'webp' ) as $ext ) {
				$file = get_theme_file_path( sprintf( 'assets/images/aktualnosc-domyslna-%dx%d.%s', $dims[0], $dims[1], $ext ) );

				$this->assertFileExists( $file );
				$this->assertSame( $dims, array_slice( (array) getimagesize( $file ), 0, 2 ), $file );
			}
		}
	}

	public function test_post_with_a_featured_image_keeps_it(): void {
		$post_id = self::factory()->post->create();
		set_post_thumbnail( $post_id, $this->photo() );

		$html = pw_news_thumbnail( $post_id );

		$this->assertHtmlHasSelector( $html, 'div.sp-photo.sp-photo--wide > img[src$="news-960x540.webp"][width="960"][height="540"][loading="lazy"][srcset]' );
		$this->assertStringNotContainsString( 'aktualnosc-domyslna', $html );
	}

	public function test_high_fetch_priority_drops_lazy_loading(): void {
		$with    = self::factory()->post->create();
		$without = self::factory()->post->create();
		set_post_thumbnail( $with, $this->photo() );

		foreach ( array( $with, $without ) as $post_id ) {
			$html = pw_news_thumbnail( $post_id, 'pw-wide', array( 'fetchpriority' => 'high' ) );

			$this->assertHtmlHasSelector( $html, 'img[fetchpriority="high"]' );
			$this->assertStringNotContainsString( 'loading="lazy"', $html );
		}
	}

	public function test_featured_image_block_of_a_post_without_a_photo_renders_the_default_one_for_lcp(): void {
		$html = $this->featured_image_block( self::factory()->post->create() );

		$this->assertHtmlHasSelector( $html, 'figure.wp-block-post-featured-image > img[src*="aktualnosc-domyslna"][alt=""][fetchpriority="high"][width][height][srcset]' );
		$this->assertStringNotContainsString( 'loading="lazy"', $html );
	}

	public function test_default_photo_is_only_for_posts(): void {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$this->assertSame( '', $this->featured_image_block( $page_id ) );
	}

	public function test_default_photo_is_only_inside_the_featured_image_block(): void {
		$post_id = self::factory()->post->create();

		$this->assertSame( '', get_the_post_thumbnail( $post_id ) );
		$this->featured_image_block( $post_id );
		$this->assertSame( '', get_the_post_thumbnail( $post_id ) );
	}

	public function test_featured_image_block_cut_short_by_another_filter_leaves_no_lcp_state_behind(): void {
		$post_id = self::factory()->post->create();
		set_post_thumbnail( $post_id, $this->photo() );
		$bez_zdjecia = self::factory()->post->create();
		$skip        = static fn( $pre, array $block ) => 'core/post-featured-image' === $block['blockName'] ? '<!-- cache -->' : $pre;
		add_filter( 'pre_render_block', $skip, 20, 2 );

		try {
			$this->featured_image_block( $post_id );
		} finally {
			remove_filter( 'pre_render_block', $skip, 20 );
		}

		$this->assertSame( '', get_the_post_thumbnail( $bez_zdjecia ), 'no default photo outside the block' );
		$karty = pw_news_card( get_post( $post_id ) ) . pw_news_card( get_post( $bez_zdjecia ) );
		$this->assertStringNotContainsString( 'fetchpriority', $karty, 'later NewsCards stay lazy' );
	}

	/**
	 * Front-end markup of core/post-featured-image on the post's own page, as in single.html
	 * (the block takes `postId` from the queried post).
	 *
	 * @param int $post_id Post.
	 */
	private function featured_image_block( int $post_id ): string {
		$this->go_to( get_permalink( $post_id ) );
		the_post();
		return trim( do_blocks( '<!-- wp:post-featured-image /-->' ) );
	}

	/**
	 * 16:9 JPEG attachment with the `pw-wide` sub-size (metadata only, no processing).
	 */
	private function photo(): int {
		$id = self::factory()->attachment->create_object(
			array(
				'file'           => '2026/11/news.jpg',
				'post_mime_type' => 'image/jpeg',
			)
		);
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => 1920,
				'height' => 1080,
				'file'   => '2026/11/news.jpg',
				'sizes'  => array(
					'pw-wide' => array(
						'file'      => 'news-960x540.webp',
						'width'     => 960,
						'height'    => 540,
						'mime-type' => 'image/webp',
					),
				),
			)
		);
		return $id;
	}
}
