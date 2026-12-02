<?php
/**
 * Karta Aktualności (#73): partial pw_news_card(), blocks pw/news-card and pw/news-grid.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Front-end markup of NewsCard and the Aktualności grid.
 */
class NewsGridTest extends BlockTestCase {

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

	/**
	 * Published post.
	 *
	 * @param array<string, mixed> $args wp_insert_post() arguments.
	 */
	private function post( array $args = array() ): \WP_Post {
		return get_post(
			self::factory()->post->create(
				$args + array(
					'post_title'   => 'Nowa grupa w Chorzowie',
					'post_content' => '<!-- wp:paragraph --><p>Od listopada startuje nowa grupa.</p><!-- /wp:paragraph -->',
					'post_excerpt' => '',
					'post_date'    => '2026-11-20 10:00:00',
				)
			)
		);
	}

	public function test_card_with_a_featured_image(): void {
		$post = $this->post();
		set_post_thumbnail( $post, $this->photo() );

		$html = pw_news_card( $post );

		$this->assertHtmlHasSelector( $html, 'article.sp-news > div.sp-photo.sp-photo--wide > img[loading="lazy"][srcset]' );
		$this->assertHtmlHasSelector( $html, 'article.sp-news > time.sp-news__date[datetime="2026-11-20"] > svg.sp-icon' );
		$this->assertHtmlHasSelector( $html, 'article.sp-news > h3 > a[href="' . get_permalink( $post ) . '"]' );
		$this->assertStringContainsString( 'Nowa grupa w Chorzowie</a></h3>', $html );
		$this->assertHtmlHasSelector( $html, 'article.sp-news > a.sp-link[href="' . get_permalink( $post ) . '"] > span.sp-visually-hidden' );
		$this->assertStringContainsString( 'Czytaj dalej<span class="sp-visually-hidden">: Nowa grupa w Chorzowie</span>', $html );
	}

	public function test_card_without_a_photo_shows_the_default_one_and_the_filter_overrides_it(): void {
		$post = $this->post();

		$this->assertHtmlHasSelector( pw_news_card( $post ), 'article.sp-news > div.sp-photo--wide > img[alt=""][src*="aktualnosc-domyslna"]' );

		add_filter( 'pw/news/thumbnail', static fn( string $html, int $id ): string => $id === $post->ID ? '<div class="sp-photo sp-photo--wide"><img src="x.jpg" alt=""></div>' : $html, 10, 2 );
		$this->assertHtmlHasSelector( pw_news_card( $post ), 'article.sp-news > div.sp-photo--wide > img[src="x.jpg"]' );
	}

	public function test_lead_is_the_manual_excerpt(): void {
		$html = pw_news_card( $this->post( array( 'post_excerpt' => 'Zapisy do nowej grupy trwają.' ) ) );

		$this->assertStringContainsString( '</h3><p class="sp-news__lead">Zapisy do nowej grupy trwają.</p>', $html );
	}

	public function test_lead_is_trimmed_from_the_content_without_an_excerpt(): void {
		$content = '<!-- wp:paragraph --><p>' . str_repeat( 'słowo ', 60 ) . '</p><!-- /wp:paragraph -->';

		$html = pw_news_card( $this->post( array( 'post_content' => $content ) ) );

		$this->assertMatchesRegularExpression( '#<p class="sp-news__lead">(słowo ){29}słowo&hellip;</p>#u', $html );
	}

	public function test_lead_separates_the_texts_of_consecutive_blocks(): void {
		$content = '<!-- wp:paragraph --><p>Pierwszy akapit dłuższy.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2 class="wp-block-heading">Śródtytuł</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>Dalsza treść.</p><!-- /wp:paragraph -->';

		$html = pw_news_card( $this->post( array( 'post_content' => $content ) ) );

		$this->assertStringContainsString( '<p class="sp-news__lead">Pierwszy akapit dłuższy. Śródtytuł Dalsza treść.</p>', $html );
	}

	public function test_card_escapes_the_title(): void {
		$html = pw_news_card( $this->post( array( 'post_title' => self::XSS ) ) );

		$this->assertNoUnescaped( $html );
	}

	public function test_news_card_block_renders_the_post_from_the_context(): void {
		$post  = $this->post( array( 'post_title' => 'Wpis z kontekstu' ) );
		$block = new \WP_Block( array( 'blockName' => 'pw/news-card' ), array( 'postId' => $post->ID ) );

		$html = $block->render();

		$this->assertSame( pw_news_card( $post ), trim( $html ) );
	}

	public function test_news_card_block_renders_nothing_without_a_post(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/news-card' ) ) );
	}
	/**
	 * Titles of the cards in order.
	 *
	 * @param string $html Grid markup.
	 * @return string[]
	 */
	private static function titles( string $html ): array {
		preg_match_all( '#<h3 class="sp-news__title"><a [^>]+>([^<]*)</a></h3>#', $html, $matches );
		return $matches[1];
	}

	/**
	 * Posts published on consecutive days, oldest first.
	 *
	 * @param int $count Number of posts.
	 * @return \WP_Post[]
	 */
	private function posts( int $count ): array {
		$posts = array();
		for ( $i = 1; $i <= $count; $i++ ) {
			$posts[] = $this->post(
				array(
					'post_title' => "Wpis {$i}",
					'post_date'  => sprintf( '2026-11-%02d 10:00:00', $i ),
				)
			);
		}
		return $posts;
	}

	public function test_grid_shows_the_newest_posts_newest_first(): void {
		$this->posts( 5 );

		$html = $this->render_block_markup( 'pw/news-grid' );

		$this->assertHtmlHasSelector( $html, 'div.sp-grid.sp-grid--3 > article.sp-news' );
		$this->assertSame( array( 'Wpis 5', 'Wpis 4', 'Wpis 3' ), self::titles( $html ) );
		$this->assertSame( array( 'Wpis 5', 'Wpis 4' ), self::titles( $this->render_block_markup( 'pw/news-grid', array( 'liczba' => 2 ) ) ) );
	}
	public function test_grid_in_inne_mode_leaves_out_the_current_post(): void {
		$posts = $this->posts( 4 );
		$block = new \WP_Block(
			array(
				'blockName' => 'pw/news-grid',
				'attrs'     => array( 'tryb' => 'inne' ),
			),
			array( 'postId' => $posts[3]->ID )
		);

		$this->assertSame( array( 'Wpis 3', 'Wpis 2', 'Wpis 1' ), self::titles( $block->render() ) );
	}

	public function test_grid_in_inne_mode_on_the_only_post_renders_nothing(): void {
		$posts = $this->posts( 1 );
		$this->go_to( get_permalink( $posts[0] ) );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/news-grid', array( 'tryb' => 'inne' ) ) ) );
	}

	public function test_grid_below_the_minimum_renders_nothing(): void {
		$this->posts( 2 );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/news-grid', array( 'minimum' => 3 ) ) ) );
		$this->assertNotSame( '', trim( $this->render_block_markup( 'pw/news-grid', array( 'minimum' => 2 ) ) ) );
	}

	public function test_grid_footer_links_to_the_posts_page(): void {
		$this->posts( 3 );
		$page = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Aktualności',
			)
		);
		update_option( 'page_for_posts', $page );
		$url = get_permalink( $page );

		$newest = $this->render_block_markup( 'pw/news-grid' );
		$others = $this->render_block_markup( 'pw/news-grid', array( 'tryb' => 'inne' ) );

		$this->assertHtmlHasSelector( $newest, '.sp-grid--3 + div.sp-section-foot > a.sp-btn.sp-btn--secondary[href="' . $url . '"]' );
		$this->assertStringContainsString( 'Wszystkie Aktualności</a>', $newest );
		$this->assertHtmlHasSelector( $others, '.sp-grid--3 + div.sp-section-foot > a.sp-link[href="' . $url . '"] > svg.sp-icon' );
		$this->assertStringNotContainsString( 'sp-section-foot', $this->render_block_markup( 'pw/news-grid', array( 'linkPokaz' => false ) ) );
	}

	public function test_grid_has_no_footer_without_a_posts_page(): void {
		$this->posts( 3 );
		update_option( 'page_for_posts', 0 );

		$this->assertStringNotContainsString( 'sp-section-foot', $this->render_block_markup( 'pw/news-grid' ) );
	}

	public function test_grid_escapes_post_titles(): void {
		$this->posts( 2 );
		$this->post( array( 'post_title' => self::XSS ) );

		$this->assertNoUnescaped( $this->render_block_markup( 'pw/news-grid' ) );
	}
	public function test_grid_loads_the_card_styles(): void {
		$this->posts( 2 );
		wp_dequeue_style( 'pw-news-card-style' );

		$this->render_block_markup( 'pw/news-grid' );

		$this->assertTrue( wp_style_is( 'pw-news-card-style', 'enqueued' ) );
	}
}
