<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Footer menu column pw/menu-list (#80, ADR 0014): a `wp_navigation` post as a flat link list.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/menu-list.
 */
class MenuListTest extends BlockTestCase {

	public function set_up(): void {
		parent::set_up();
		$this->set_permalink_structure( '/%postname%/' );
	}

	/**
	 * Published `wp_navigation` post.
	 *
	 * @param string $content Block markup of the menu.
	 */
	private function menu( string $content ): int {
		return self::factory()->post->create(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_title'   => 'Stopka – Oferta',
				'post_content' => wp_slash( $content ),
			)
		);
	}

	/**
	 * `core/navigation-link` markup.
	 *
	 * @param string $label Label.
	 * @param string $url   URL.
	 */
	private static function link( string $label, string $url ): string {
		return '<!-- wp:navigation-link ' . wp_json_encode(
			array(
				'label' => $label,
				'url'   => $url,
				'kind'  => 'custom',
			)
		) . ' /-->';
	}

	/**
	 * `core/navigation-submenu` markup without a URL (group label).
	 *
	 * @param string $label Label.
	 * @param string $links Inner link markup.
	 */
	private static function group( string $label, string $links ): string {
		return '<!-- wp:navigation-submenu ' . wp_json_encode( array( 'label' => $label ) ) . ' -->' . $links . '<!-- /wp:navigation-submenu -->';
	}

	public function test_flat_menu_is_a_titled_link_list_in_a_labelled_nav(): void {
		$menu = $this->menu( self::link( 'Grafik', home_url( '/grafik/' ) ) . self::link( 'Cennik', home_url( '/cennik/' ) ) );

		$html = $this->render_block_markup(
			'pw/menu-list',
			array(
				'menuRef' => $menu,
				'tytul'   => 'Na skróty',
			)
		);

		$this->assertHtmlHasSelector( $html, 'nav.wp-block-pw-menu-list[aria-label="Na skróty"] > h2.sp-footer__title' );
		$this->assertStringContainsString( '>Na skróty</h2>', $html );
		$this->assertHtmlHasSelector( $html, 'nav > ul.sp-footer__links > li > a[href="' . home_url( '/grafik/' ) . '"]' );
		$this->assertSame( 1, substr_count( $html, '<ul' ) );
		$this->assertSame( 2, substr_count( $html, '<li' ) );
		$this->assertStringNotContainsString( 'sp-footer__subtitle', $html );
		$this->assertStringNotContainsString( '<script', $html );
	}

	public function test_groups_become_subtitles_with_their_links(): void {
		$menu = $this->menu(
			self::group( 'Treningi grupowe', self::link( 'Chorzów', home_url( '/chorzow/' ) ) . self::link( 'Katowice', home_url( '/katowice/' ) ) )
			. self::group( 'Treningi indywidualne', self::link( 'Dla dorosłych', home_url( '/dla-doroslych/' ) ) )
			. self::link( 'Cennik', home_url( '/cennik/' ) )
		);

		$html = $this->render_block_markup(
			'pw/menu-list',
			array(
				'menuRef' => $menu,
				'tytul'   => 'Oferta',
			)
		);

		$this->assertHtmlHasSelector( $html, 'nav > h2.sp-footer__title + h3.sp-footer__subtitle + ul.sp-footer__links a[href="' . home_url( '/katowice/' ) . '"]' );
		$this->assertStringContainsString( '<h3 class="sp-footer__subtitle">Treningi grupowe</h3>', $html );
		$this->assertStringContainsString( '<h3 class="sp-footer__subtitle">Treningi indywidualne</h3>', $html );
		$this->assertHtmlHasSelector( $html, 'h3.sp-footer__subtitle + ul.sp-footer__links + ul.sp-footer__links a[href="' . home_url( '/cennik/' ) . '"]' );
		$this->assertSame( 3, substr_count( $html, '<ul' ) );
		$this->assertDoesNotMatchRegularExpression( '#<a[^>]*>Treningi#', $html );
	}

	public function test_renders_nothing_without_a_usable_menu(): void {
		$draft = self::factory()->post->create(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'draft',
				'post_content' => self::link( 'Szkic', home_url( '/szkic/' ) ),
			)
		);

		foreach ( array( array(), array( 'menuRef' => 999999 ), array( 'menuRef' => $draft ), array( 'menuRef' => $this->menu( '' ) ) ) as $attrs ) {
			$this->assertSame( '', trim( $this->render_block_markup( 'pw/menu-list', $attrs + array( 'tytul' => 'Oferta' ) ) ) );
		}
	}

	public function test_menu_slug_finds_the_menu_and_menu_ref_wins(): void {
		$oferta = $this->menu( self::link( 'Chorzów', home_url( '/chorzow/' ) ) );
		wp_update_post(
			array(
				'ID'        => $oferta,
				'post_name' => 'stopka-oferta',
			)
		);
		$inne = $this->menu( self::link( 'Grafik', home_url( '/grafik/' ) ) );

		$by_slug = $this->render_block_markup( 'pw/menu-list', array( 'menuSlug' => 'stopka-oferta' ) );
		$by_ref  = $this->render_block_markup(
			'pw/menu-list',
			array(
				'menuRef'  => $inne,
				'menuSlug' => 'stopka-oferta',
			)
		);

		$this->assertHtmlHasSelector( $by_slug, 'nav[aria-label="Stopka – Oferta"] a[href="' . home_url( '/chorzow/' ) . '"]' );
		$this->assertStringContainsString( '/grafik/', $by_ref );
		$this->assertStringNotContainsString( '/chorzow/', $by_ref );
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/menu-list', array( 'menuSlug' => 'nie-ma-takiego' ) ) ) );
	}

	public function test_without_title_the_nav_is_named_after_the_menu(): void {
		$html = $this->render_block_markup( 'pw/menu-list', array( 'menuRef' => $this->menu( self::link( 'Grafik', home_url( '/grafik/' ) ) ) ) );

		$this->assertHtmlHasSelector( $html, 'nav[aria-label="Stopka – Oferta"] > ul.sp-footer__links' );
		$this->assertStringNotContainsString( '<h2', $html );
	}

	public function test_link_to_the_current_page_has_aria_current(): void {
		$menu    = $this->menu( self::group( 'Treningi grupowe', self::link( 'Chorzów', home_url( '/chorzow/' ) ) ) . self::link( 'Grafik', home_url( '/grafik/' ) ) );
		$chorzow = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'chorzow',
			)
		);
		$this->go_to( get_permalink( $chorzow ) );

		$html = $this->render_block_markup( 'pw/menu-list', array( 'menuRef' => $menu ) );

		$this->assertHtmlHasSelector( $html, 'a[aria-current="page"][href="' . home_url( '/chorzow/' ) . '"]' );
		$this->assertSame( 1, substr_count( $html, 'aria-current' ) );
	}

	public function test_escapes_title_and_menu_items(): void {
		$menu = $this->menu( self::group( 'Grupa' . self::XSS, self::link( 'Link' . self::XSS, 'https://example.com/' . self::XSS ) ) );

		$html = $this->render_block_markup(
			'pw/menu-list',
			array(
				'menuRef' => $menu,
				'tytul'   => 'Tytuł' . self::XSS,
			)
		);

		$this->assertNoUnescaped( $html );
		$this->assertHtmlHasSelector( $html, 'nav[aria-label^="Tytuł"] > h2' );
	}
}
