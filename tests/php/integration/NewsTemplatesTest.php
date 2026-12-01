<?php // phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API (textContent, …).
/**
 * Aktualności templates (#86): the list (`home.html`, 9 per page) and the post (`single.html`,
 * featured image as the LCP: eager, `fetchpriority="high"`), rendered from the template files
 * as the front end does.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use PW\Tests\BlockTestCase;

/**
 * Front-end markup of home.html and single.html and the list query.
 */
class NewsTemplatesTest extends BlockTestCase {

	/**
	 * Posts page „Aktualności” (page_for_posts) with a static front page.
	 */
	private function posts_page(): int {
		$front = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$list  = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Aktualności',
				'post_name'    => 'aktualnosci',
				'post_excerpt' => 'Co nowego na zajęciach.',
			)
		);
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front );
		update_option( 'page_for_posts', $list );
		return $list;
	}

	/**
	 * Published posts, newest last.
	 *
	 * @param int $count Number of posts.
	 * @return int[] IDs.
	 */
	private function posts( int $count ): array {
		$ids = array();
		for ( $i = 1; $i <= $count; $i++ ) {
			$ids[] = self::factory()->post->create(
				array(
					'post_title' => 'Wpis ' . $i,
					'post_date'  => sprintf( '2026-11-%02d 10:00:00', $i ),
				)
			);
		}
		return $ids;
	}

	public function test_the_list_shows_nine_posts_per_page(): void {
		update_option( 'posts_per_page', 10 );
		$this->posts( 10 );

		$this->go_to( get_permalink( $this->posts_page() ) );

		$this->assertTrue( is_home() );
		$this->assertSame( 9, (int) get_query_var( 'posts_per_page' ) );
		$this->assertCount( 9, $GLOBALS['wp_query']->posts );
		$this->assertSame( 2, (int) $GLOBALS['wp_query']->max_num_pages );
	}

	public function test_other_queries_keep_their_page_size(): void {
		update_option( 'posts_per_page', 10 );
		$this->posts( 10 );

		$this->go_to( home_url( '/?s=Wpis' ) );

		$this->assertSame( 10, (int) get_query_var( 'posts_per_page' ) );
	}

	public function test_the_list_has_the_hero_nine_cards_pagination_and_the_cta(): void {
		$list = $this->posts_page();
		$this->posts( 10 );

		$html = $this->render_template( 'home', get_permalink( $list ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html>' . $html, LIBXML_NOERROR );

		$this->assertCount( 1, $doc->querySelectorAll( 'h1' ) );
		$this->assertSame( 'Aktualności', trim( $doc->querySelector( 'main#tresc > .sp-hero.sp-hero--plain h1' )->textContent ) );
		$this->assertSame( 'Co nowego na zajęciach.', trim( $doc->querySelector( '.sp-hero .sp-lead' )->textContent ) );
		$this->assertCount( 9, $doc->querySelectorAll( 'main#tresc > .sp-section--base ul.wp-block-post-template.sp-grid.sp-grid--3 > li > article.sp-news' ) );
		$this->assertSame( 'Wpis 10', trim( $doc->querySelector( '.sp-news__title' )->textContent ) );
		$this->assertNotNull( $doc->querySelector( '.sp-section--base nav.wp-block-query-pagination a.wp-block-query-pagination-next' ) );
		$this->assertNull( $doc->querySelector( '.wp-block-query-no-results' ) );
		$this->assertNotNull( $doc->querySelector( 'main#tresc > .sp-section--base + .sp-cta-band' ) );
		$this->assertSame( 'sp-cta-band', $doc->querySelector( 'main#tresc > :last-child' )->classList->item( 0 ) );
	}

	public function test_the_second_page_of_the_list_has_the_tenth_post(): void {
		$list = $this->posts_page();
		$this->posts( 10 );

		$html = $this->render_template( 'home', add_query_arg( 'paged', 2, get_permalink( $list ) ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html>' . $html, LIBXML_NOERROR );

		$this->assertCount( 1, $doc->querySelectorAll( 'article.sp-news' ) );
		$this->assertSame( 'Wpis 1', trim( $doc->querySelector( '.sp-news__title' )->textContent ) );
		$this->assertNotNull( $doc->querySelector( 'a.wp-block-query-pagination-previous' ) );
	}

	public function test_an_empty_list_says_so_and_links_to_the_offer_pages(): void {
		$list  = $this->posts_page();
		$offer = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Samoobrona dla dzieci i młodzieży – Chorzów',
				'post_name'  => PW_OFFER_PAGE_SLUGS[0],
			)
		);

		$this->reload_pattern( 'pw/offer-links' );

		$html  = $this->render_template( 'home', get_permalink( $list ) );
		$doc   = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html>' . $html, LIBXML_NOERROR );
		$empty = $doc->querySelector( 'main#tresc > .sp-section--base .wp-block-query-no-results' );

		$this->assertNotNull( $empty, $html );
		$this->assertNull( $doc->querySelector( 'article.sp-news, .wp-block-query-pagination' ) );
		$this->assertStringContainsString( 'Nie ma jeszcze Aktualności', $empty->textContent );
		$links = $empty->querySelectorAll( 'ul.sp-empty__links a' );
		$this->assertCount( 1, $links, 'Only existing offer pages are linked.' );
		$this->assertSame( get_permalink( $offer ), $links[0]->getAttribute( 'href' ) );
		$this->assertSame( 'Chorzów', trim( $links[0]->textContent ) );
	}

	public function test_the_post_photo_is_the_lcp_eager_with_high_fetch_priority(): void {
		$post_id = self::factory()->post->create( array( 'post_title' => 'Nowa grupa' ) );
		set_post_thumbnail( $post_id, $this->photo() );

		$html = $this->render_template( 'single', get_permalink( $post_id ) );

		$this->assertHtmlHasSelector( $html, 'main#tresc figure.wp-block-post-featured-image img[src$="news-960x540.webp"][fetchpriority="high"][srcset]' );
		$this->assertDoesNotMatchRegularExpression( '/<img[^>]*news-960x540[^>]*loading="lazy"/', $html );
	}

	public function test_other_images_of_the_post_page_stay_lazy(): void {
		$other = self::factory()->post->create( array( 'post_date' => '2026-11-01 10:00:00' ) );
		self::factory()->post->create( array( 'post_date' => '2026-11-02 10:00:00' ) );
		$post_id = self::factory()->post->create( array( 'post_date' => '2026-11-03 10:00:00' ) );
		set_post_thumbnail( $other, $this->photo() );
		set_post_thumbnail( $post_id, $this->photo() );

		$html = $this->render_template( 'single', get_permalink( $post_id ) );

		$this->assertSame( 1, substr_count( $html, 'fetchpriority="high"' ), $html );
		$this->assertHtmlHasSelector( $html, '.sp-news img[src$="news-960x540.webp"][loading="lazy"]' );
	}

	public function test_a_post_without_a_photo_gets_the_default_one_as_the_lcp(): void {
		$post_id = self::factory()->post->create();

		$html = $this->render_template( 'single', get_permalink( $post_id ) );

		$this->assertHtmlHasSelector( $html, 'main#tresc figure.wp-block-post-featured-image img[src*="aktualnosc-domyslna"][fetchpriority="high"]' );
		$this->assertDoesNotMatchRegularExpression( '/<img[^>]*aktualnosc-domyslna[^>]*loading="lazy"/', $html );
	}

	public function test_the_post_page_has_the_header_content_cta_and_other_posts(): void {
		$this->posts_page();
		$others  = $this->posts( 3 );
		$post_id = self::factory()->post->create(
			array(
				'post_title'   => 'Bieżący wpis',
				'post_content' => '<!-- wp:paragraph --><p>Treść wpisu.</p><!-- /wp:paragraph -->',
				'post_date'    => '2026-11-20 10:00:00',
			)
		);

		$html = $this->render_template( 'single', get_permalink( $post_id ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html>' . $html, LIBXML_NOERROR );
		$main = $doc->querySelector( 'main#tresc' );

		$this->assertCount( 1, $doc->querySelectorAll( 'h1' ) );
		$this->assertSame( 'Bieżący wpis', trim( $main->querySelector( 'h1' )->textContent ) );
		$this->assertSame( '2026-11-20T10:00:00+00:00', $main->querySelector( '.wp-block-post-date time' )->getAttribute( 'datetime' ) );
		$this->assertStringContainsString( 'Treść wpisu.', $main->querySelector( '.wp-block-post-content.sp-prose' )->textContent );
		$this->assertNull( $main->querySelector( '.wp-block-post-author, .wp-block-post-terms' ) );

		$children = iterator_to_array( $doc->querySelectorAll( 'main#tresc > *' ) );
		$blocks   = array_map( static fn( $el ): string => (string) $el->getAttribute( 'class' ), $children );
		$this->assertCount( 3, $blocks );
		$this->assertStringContainsString( 'sp-section--base', $blocks[0] );
		$this->assertStringContainsString( 'sp-cta-band', $blocks[1] );
		$this->assertStringContainsString( 'sp-section--light', $blocks[2] );

		$inne = $children[2];
		$this->assertSame( 'Inne Aktualności', trim( $inne->querySelector( 'h2' )->textContent ) );
		$this->assertCount( 3, $inne->querySelectorAll( '.sp-news' ) );
		$this->assertStringNotContainsString( 'Bieżący wpis', $inne->textContent );
		$this->assertStringContainsString( get_the_title( $others[0] ), $inne->textContent );
	}

	/**
	 * Registers a theme pattern again so its PHP file runs on the next render: the registry
	 * includes the file once and keeps the output for the rest of the request (one front-end
	 * request in production, the whole run in PHPUnit).
	 *
	 * @param string $name Pattern name.
	 */
	private function reload_pattern( string $name ): void {
		$registry = \WP_Block_Patterns_Registry::get_instance();
		$pattern  = $registry->get_registered( $name );
		$registry->unregister( $name );
		unset( $pattern['content'] );
		$registry->register( $name, $pattern + array( 'filePath' => get_theme_file_path( 'patterns/' . substr( $name, 3 ) . '.php' ) ) );
	}

	/**
	 * Front-end markup of a theme template file for a URL (template parts included).
	 *
	 * @param string $slug Template file name without `.html`.
	 * @param string $url  URL of the request.
	 */
	private function render_template( string $slug, string $url ): string {
		global $_wp_current_template_content, $_wp_current_template_id;

		$this->go_to( $url );
		$_wp_current_template_id      = get_stylesheet() . '//' . $slug;
		$_wp_current_template_content = (string) file_get_contents( get_theme_file_path( 'templates/' . $slug . '.html' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
		return get_the_block_template_html();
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
