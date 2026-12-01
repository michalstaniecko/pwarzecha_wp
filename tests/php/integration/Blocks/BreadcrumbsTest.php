<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Okruszki pw/breadcrumbs (#79): Yoast's trail of the current page in the DS markup.
 *
 * @package PW
 * @group yoast
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;
use WPSEO_Options;
use Yoast\WP\SEO\Memoizers\Meta_Tags_Context_Memoizer;

/**
 * Server render of pw/breadcrumbs on real requests (Yoast SEO from Composer).
 */
class BreadcrumbsTest extends BlockTestCase {

	private int $front;
	private int $aktualnosci;

	public function set_up(): void {
		parent::set_up();
		if ( ! defined( 'WPSEO_VERSION' ) ) {
			$this->markTestSkipped( 'Yoast SEO is not loaded.' );
		}
		$this->set_permalink_structure( '/%postname%/' );
		// Taxonomies add their permastructs at init only under pretty permalinks; the wp-env
		// install starts with plain ones (Playground's with /%postname%/), so re-register them.
		create_initial_taxonomies();
		WPSEO_Options::set( 'breadcrumbs-enable', true );
		WPSEO_Options::set( 'breadcrumbs-display-blog-page', true );
		WPSEO_Options::set( 'breadcrumbs-home', 'Strona główna' );
		WPSEO_Options::set( 'breadcrumbs-404crumb', 'Nie znaleziono strony' );

		$this->front       = $this->page( 'Start', 'start' );
		$this->aktualnosci = $this->page( 'Aktualności', 'aktualnosci' );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $this->front );
		update_option( 'page_for_posts', $this->aktualnosci );
	}

	public function tear_down(): void {
		// The memoised context points at posts this test's transaction rolls back.
		if ( defined( 'WPSEO_VERSION' ) ) {
			YoastSEO()->classes->get( Meta_Tags_Context_Memoizer::class )->clear();
		}
		parent::tear_down();
	}

	/**
	 * Published page.
	 *
	 * @param string $title Title.
	 * @param string $slug  Slug.
	 */
	private function page( string $title, string $slug ): int {
		return self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_title'  => $title,
				'post_name'   => $slug,
				'post_status' => 'publish',
			)
		);
	}

	/**
	 * Block markup on the URL, like in the template part.
	 *
	 * @param string $url URL to visit.
	 */
	private function render_on( string $url ): string {
		$this->go_to( $url );
		// Yoast memoises the context of the "current page" for the whole process.
		YoastSEO()->classes->get( Meta_Tags_Context_Memoizer::class )->clear();
		return $this->render_block_markup( 'pw/breadcrumbs' );
	}

	/**
	 * Crumbs as `text` / `href` (null = not a link) / `current`.
	 *
	 * @param string $html Markup.
	 * @return list<array{0: string, 1: ?string, 2: bool}>
	 */
	private function crumbs( string $html ): array {
		$doc = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR | \Dom\HTML_NO_DEFAULT_NS );
		$out = array();
		foreach ( $doc->querySelectorAll( 'nav[aria-label="Okruszki"] ol.sp-breadcrumbs > li' ) as $li ) {
			$link  = $li->querySelector( 'a' );
			$out[] = array(
				trim( (string) $li->textContent ), // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
				$link?->getAttribute( 'href' ),
				null !== $li->querySelector( '[aria-current="page"]' ),
			);
		}
		return $out;
	}

	public function test_page_shows_home_and_the_page_in_the_light_bar(): void {
		$cennik = $this->page( 'Cennik', 'cennik' );

		$html = $this->render_on( (string) get_permalink( $cennik ) );

		$this->assertHtmlHasSelector( $html, 'div.sp-breadcrumbs-bar > div.sp-breadcrumbs-bar__inner.sp-container.sp-container--gutter > nav[aria-label="Okruszki"] > ol.sp-breadcrumbs' );
		$this->assertSame(
			array(
				array( 'Strona główna', home_url( '/' ), false ),
				array( 'Cennik', null, true ),
			),
			$this->crumbs( $html )
		);
	}

	public function test_post_has_the_posts_page_in_between(): void {
		$post = self::factory()->post->create(
			array(
				'post_title'  => 'Nowa grupa w Chorzowie',
				'post_status' => 'publish',
			)
		);

		$html = $this->render_on( (string) get_permalink( $post ) );

		$this->assertSame(
			array(
				array( 'Strona główna', home_url( '/' ), false ),
				array( 'Aktualności', get_permalink( $this->aktualnosci ), false ),
				array( 'Nowa grupa w Chorzowie', null, true ),
			),
			$this->crumbs( $html )
		);
	}

	public function test_trail_matches_yoasts_breadcrumb_list_schema(): void {
		$post = self::factory()->post->create(
			array(
				'post_title'  => 'Wpis',
				'post_status' => 'publish',
			)
		);
		$html = $this->render_on( (string) get_permalink( $post ) );

		ob_start();
		do_action( 'wp_head' );
		$head = (string) ob_get_clean();
		$this->assertSame( 1, preg_match( '#<script type="application/ld\+json" class="yoast-schema-graph">(.*?)</script>#s', $head, $match ) );
		$graph = json_decode( $match[1], true, 512, JSON_THROW_ON_ERROR )['@graph'];
		$list  = array_values( array_filter( $graph, static fn( array $node ): bool => 'BreadcrumbList' === $node['@type'] ) );
		$this->assertCount( 1, $list );
		$names = array_map( static fn( array $item ): string => $item['name'], $list[0]['itemListElement'] );

		$this->assertSame( $names, array_column( $this->crumbs( $html ), 0 ) );
	}

	public function test_front_page_has_no_breadcrumbs(): void {
		$this->assertSame( '', $this->render_on( home_url( '/' ) ) );
	}

	public function test_second_page_of_the_posts_page_has_the_same_trail_as_the_first(): void {
		// The posts page lists PW_NEWS_PER_PAGE posts per page (#86), whatever posts_per_page says.
		self::factory()->post->create_many( PW_NEWS_PER_PAGE + 1, array( 'post_status' => 'publish' ) );

		$first  = $this->crumbs( $this->render_on( (string) get_permalink( $this->aktualnosci ) ) );
		$second = $this->crumbs( $this->render_on( trailingslashit( (string) get_permalink( $this->aktualnosci ) ) . 'page/2/' ) );

		$this->assertTrue( is_paged() );
		$this->assertSame(
			array(
				array( 'Strona główna', home_url( '/' ), false ),
				array( 'Aktualności', null, true ),
			),
			$first
		);
		$this->assertSame( $first, $second );
	}

	public function test_paginated_archive_has_no_page_number_crumb(): void {
		update_option( 'posts_per_page', 1 );
		$category = self::factory()->category->create( array( 'name' => 'Ogłoszenia' ) );
		self::factory()->post->create_many(
			3,
			array(
				'post_status'   => 'publish',
				'post_category' => array( $category ),
			)
		);
		$url = (string) get_category_link( $category );

		$first  = $this->crumbs( $this->render_on( $url ) );
		$second = $this->crumbs( $this->render_on( trailingslashit( $url ) . 'page/2/' ) );

		$this->assertTrue( is_paged() );
		$this->assertSame( 'Ogłoszenia', end( $first )[0] );
		$this->assertSame( $first, $second );
	}

	public function test_not_found_page_says_so(): void {
		$html = $this->render_on( home_url( '/nie-ma-takiej-strony/' ) );

		$this->assertTrue( is_404() );
		$this->assertSame(
			array(
				array( 'Strona główna', home_url( '/' ), false ),
				array( 'Nie znaleziono strony', null, true ),
			),
			$this->crumbs( $html )
		);
	}

	public function test_crumb_texts_are_escaped(): void {
		$cennik = $this->page( 'Cennik', 'cennik' );
		add_filter(
			'wpseo_breadcrumb_links',
			static function ( array $crumbs ): array {
				$crumbs[ count( $crumbs ) - 1 ]['text'] = self::XSS;
				return $crumbs;
			}
		);

		$html = $this->render_on( (string) get_permalink( $cennik ) );

		$this->assertNoUnescaped( $html );
		$this->assertSame( self::XSS, $this->crumbs( $html )[1][0] );
	}

	public function test_template_part_holds_the_block_and_it_is_not_insertable(): void {
		$part = get_block_template( get_stylesheet() . '//breadcrumbs', 'wp_template_part' );

		$this->assertNotNull( $part );
		$this->assertSame( 'Okruszki', $part->title );
		$this->assertSame( array( 'pw/breadcrumbs' ), array_column( parse_blocks( trim( $part->content ) ), 'blockName' ) );
		$this->assertFalse( \WP_Block_Type_Registry::get_instance()->get_registered( 'pw/breadcrumbs' )->supports['inserter'] );
	}

	public function test_editor_preview_shows_a_sample_trail(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$request = new \WP_REST_Request( 'GET', '/wp/v2/block-renderer/pw/breadcrumbs' );
		$request->set_param( 'context', 'edit' );
		$response = rest_do_request( $request );
		$this->assertSame( 200, $response->get_status(), (string) wp_json_encode( $response->get_data() ) );
		$html = (string) $response->get_data()['rendered'];

		$this->assertHtmlHasSelector( $html, '.sp-breadcrumbs-bar nav[aria-label="Okruszki"]' );
		$this->assertSame(
			array(
				array( 'Strona główna', home_url( '/' ), false ),
				array( 'Tytuł strony', null, true ),
			),
			$this->crumbs( $html )
		);
	}
}
