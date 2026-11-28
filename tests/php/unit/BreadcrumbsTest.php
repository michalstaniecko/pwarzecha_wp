<?php // phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API (textContent, …).
/**
 * Okruszki pw/breadcrumbs (#79): DS markup from Yoast's links.
 *
 * @package PW
 */

namespace PW\Tests\Unit;

use Brain\Monkey\Functions;

/**
 * Pure markup builder and the Yoast-less path of theme/inc/helpers/breadcrumbs.php.
 */
final class BreadcrumbsTest extends TestCase {

	protected function set_up(): void {
		parent::set_up();
		// Loaded after Brain Monkey: the file hooks into `wpseo_breadcrumb_links`.
		require_once self::theme_path( 'inc/helpers/breadcrumbs.php' );
		Functions\stubEscapeFunctions();
		Functions\stubTranslationFunctions();
		Functions\when( 'esc_url' )->alias( static fn( $url ) => htmlspecialchars( (string) $url, ENT_QUOTES ) );
	}

	/**
	 * Parsed markup.
	 *
	 * @param string $html Markup.
	 */
	private function doc( string $html ): \Dom\HTMLDocument {
		return \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR | \Dom\HTML_NO_DEFAULT_NS );
	}

	/**
	 * Visible texts of the list items.
	 *
	 * @param string $html Markup.
	 * @return list<string>
	 */
	private function items( string $html ): array {
		$texts = array();
		foreach ( $this->doc( $html )->querySelectorAll( 'nav[aria-label="Okruszki"] > ol.sp-breadcrumbs > li' ) as $li ) {
			$texts[] = trim( (string) $li->textContent );
		}
		return $texts;
	}

	public function test_page_trail_links_home_and_marks_the_page_as_current(): void {
		$html = pw_breadcrumbs_html(
			array(
				array(
					'url'  => 'https://example.test/',
					'text' => 'Strona główna',
				),
				array(
					'url'  => 'https://example.test/cennik/',
					'text' => 'Cennik',
				),
			)
		);

		$this->assertSame( array( 'Strona główna', 'Cennik' ), $this->items( $html ) );
		$doc  = $this->doc( $html );
		$home = $doc->querySelector( 'li:first-child > a' );
		$this->assertNotNull( $home );
		$this->assertSame( 'https://example.test/', $home->getAttribute( 'href' ) );
		$current = $doc->querySelector( 'li:last-child > span[aria-current="page"]' );
		$this->assertNotNull( $current );
		$this->assertSame( 'Cennik', $current->textContent );
		$this->assertNull( $doc->querySelector( 'li:last-child a' ), 'The current page is not a link' );
	}

	public function test_post_trail_has_three_levels_with_the_posts_page_linked(): void {
		$html = pw_breadcrumbs_html(
			array(
				array(
					'url'  => 'https://example.test/',
					'text' => 'Strona główna',
				),
				array(
					'url'  => 'https://example.test/aktualnosci/',
					'text' => 'Aktualności',
				),
				array(
					'url'  => 'https://example.test/wpis/',
					'text' => 'Nowa grupa',
				),
			)
		);

		$this->assertSame( array( 'Strona główna', 'Aktualności', 'Nowa grupa' ), $this->items( $html ) );
		$doc = $this->doc( $html );
		$this->assertCount( 2, $doc->querySelectorAll( 'li > a' ) );
		$this->assertCount( 1, $doc->querySelectorAll( '[aria-current]' ) );
		$this->assertStringNotContainsString( '›', $html, 'The separator comes from CSS' );
	}

	public function test_texts_and_urls_are_escaped(): void {
		$html = pw_breadcrumbs_html(
			array(
				array(
					'url'  => 'https://example.test/?a="><script>alert(1)</script>',
					'text' => '<b>Home</b>',
				),
				array(
					'url'  => '',
					'text' => '<img src=x onerror=alert(1)>',
				),
			)
		);

		$this->assertStringNotContainsString( '<script', $html );
		$this->assertStringNotContainsString( '<img', $html );
		$this->assertStringNotContainsString( '<b>', $html );
		$this->assertSame( array( '<b>Home</b>', '<img src=x onerror=alert(1)>' ), $this->items( $html ) );
	}

	public function test_crumbs_without_text_are_skipped_and_a_link_without_url_is_plain_text(): void {
		$html = pw_breadcrumbs_html(
			array(
				array(
					'url'  => 'https://example.test/',
					'text' => '  ',
				),
				array( 'text' => 'Rodzic' ),
				array( 'text' => 'Strona' ),
			)
		);

		$this->assertSame( array( 'Rodzic', 'Strona' ), $this->items( $html ) );
		$this->assertNull( $this->doc( $html )->querySelector( 'a' ) );
	}

	public function test_no_links_render_nothing(): void {
		$this->assertSame( '', pw_breadcrumbs_html( array() ) );
		$this->assertSame( '', pw_breadcrumbs_html( array( array( 'text' => '' ) ) ) );
	}

	public function test_without_yoast_there_are_no_links(): void {
		Functions\when( 'is_front_page' )->justReturn( false );
		Functions\when( 'pw_contact_in_preview' )->justReturn( false );

		$this->assertFalse( function_exists( 'yoast_breadcrumb' ) );
		$this->assertSame( array(), pw_breadcrumbs_links() );
	}
}
