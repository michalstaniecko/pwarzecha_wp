<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Main and mobile menu pw/site-nav (#78, ADR 0014): a `wp_navigation` post in DS markup.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/site-nav.
 */
class SiteNavTest extends BlockTestCase {

	private const KONTAKT = array(
		'telefon' => '+48 600 100 200',
		'email'   => 'kontakt@example.com',
	);

	public function set_up(): void {
		parent::set_up();
		$this->set_permalink_structure( '/%postname%/' );
		$this->with_data( 'kontakt', self::KONTAKT );
	}

	/**
	 * Published `wp_navigation` post.
	 *
	 * @param string $content Block markup of the menu.
	 * @param string $status  Post status.
	 */
	private function menu( string $content, string $status = 'publish' ): int {
		return self::factory()->post->create(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => $status,
				'post_title'   => 'Menu główne',
				'post_content' => $content,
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
		return serialize_block(
			array(
				'blockName'    => 'core/navigation-link',
				'attrs'        => array(
					'label' => $label,
					'url'   => $url,
					'kind'  => 'custom',
				),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
	}

	/**
	 * `core/navigation-submenu` (group label) markup.
	 *
	 * @param string $label Label.
	 * @param string $links Inner link markup.
	 */
	private static function group( string $label, string $links ): string {
		return '<!-- wp:navigation-submenu ' . wp_json_encode( array( 'label' => $label ) ) . ' -->' . $links . '<!-- /wp:navigation-submenu -->';
	}

	/**
	 * Menu like the seed: a group and two links.
	 */
	private function seed_like_menu(): int {
		return $this->menu(
			self::group( 'Treningi grupowe', self::link( 'Chorzów', home_url( '/chorzow/' ) ) . self::link( 'Katowice', home_url( '/katowice/' ) ) )
			. self::link( 'Trener', home_url( '/trener/' ) )
			. self::link( 'Cennik', home_url( '/cennik/' ) )
		);
	}

	public function test_renders_the_menu_in_ds_markup_for_desktop_and_mobile(): void {
		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $this->seed_like_menu() ) );

		$this->assertHtmlHasSelector( $html, 'nav.sp-nav[aria-label="Menu główne"] > ul > li > a.sp-nav__link[href$="/trener/"]' );
		$this->assertHtmlHasSelector( $html, 'nav.sp-nav li > details.sp-nav__group > summary' );
		$this->assertHtmlHasSelector( $html, 'details.sp-nav__group > ul.sp-nav__sub a[href$="/katowice/"]' );
		$this->assertStringContainsString( 'Treningi grupowe', $html );
		$this->assertHtmlHasSelector( $html, 'details.sp-menu > summary[aria-label="Otwórz menu"]' );
		$this->assertHtmlHasSelector( $html, 'details.sp-menu .sp-menu__panel nav a.sp-menu__link[href$="/cennik/"]' );
		$this->assertHtmlHasSelector( $html, '.sp-menu__panel details.sp-menu__group > ul.sp-menu__sub a[href$="/chorzow/"]' );
		$this->assertStringNotContainsString( 'wp-block-navigation', $html );
	}

	public function test_group_label_is_not_a_link(): void {
		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $this->seed_like_menu() ) );

		$this->assertDoesNotMatchRegularExpression( '#<a[^>]*>[^<]*Treningi grupowe#', $html );
	}

	public function test_without_menu_only_the_contact_buttons_render(): void {
		$kontakt = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'kontakt',
			)
		);

		foreach ( array( array(), array( 'menuRef' => 999999 ), array( 'menuRef' => $this->menu( '' ) ) ) as $attrs ) {
			$html = $this->render_block_markup( 'pw/site-nav', $attrs + array( 'kontaktStronaId' => $kontakt ) );

			$this->assertStringNotContainsString( 'sp-nav', $html );
			$this->assertStringNotContainsString( 'sp-menu', $html );
			$this->assertHtmlHasSelector( $html, 'a.sp-header__contact' );
			$this->assertHtmlHasSelector( $html, 'a.sp-header__call' );
		}
	}

	public function test_draft_menu_and_other_post_types_are_not_rendered(): void {
		$draft = $this->menu( self::link( 'Szkic', home_url( '/szkic/' ) ), 'draft' );
		$page  = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => self::link( 'Strona', home_url( '/strona/' ) ),
			)
		);

		foreach ( array( $draft, $page ) as $ref ) {
			$this->assertStringNotContainsString( 'sp-nav', $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $ref ) ) );
		}
	}

	public function test_current_page_link_has_aria_current_and_its_group_is_current(): void {
		$menu    = $this->seed_like_menu();
		$chorzow = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'chorzow',
			)
		);
		$this->go_to( get_permalink( $chorzow ) );

		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $menu ) );

		$this->assertHtmlHasSelector( $html, 'details.sp-nav__group.is-current .sp-nav__sub a[aria-current="page"][href$="/chorzow/"]' );
		$this->assertHtmlHasSelector( $html, 'details.sp-menu__group.is-current .sp-menu__sub a[aria-current="page"][href$="/chorzow/"]' );
		$this->assertSame( 2, substr_count( $html, 'aria-current="page"' ) );
	}

	public function test_current_top_level_link_has_aria_current(): void {
		$menu   = $this->seed_like_menu();
		$trener = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'trener',
			)
		);
		$this->go_to( get_permalink( $trener ) );

		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $menu ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-nav__link[aria-current="page"][href$="/trener/"]' );
		$this->assertHtmlHasSelector( $html, 'a.sp-menu__link[aria-current="page"][href$="/trener/"]' );
		$this->assertStringNotContainsString( 'is-current', $html );
	}

	public function test_kontakt_button_links_to_the_page_saved_by_id(): void {
		$kontakt = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'zapisy',
			)
		);

		$html = $this->render_block_markup( 'pw/site-nav', array( 'kontaktStronaId' => $kontakt ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-btn.sp-btn--primary.sp-header__contact[href="' . get_permalink( $kontakt ) . '"]' );
		$this->assertStringContainsString( '>Kontakt</a>', $html );
		$this->assertStringNotContainsString( 'aria-current', $html );
	}

	public function test_kontakt_button_is_current_on_the_contact_page(): void {
		$kontakt = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'kontakt',
			)
		);
		$this->go_to( get_permalink( $kontakt ) );

		$html = $this->render_block_markup( 'pw/site-nav', array( 'kontaktStronaId' => $kontakt ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-header__contact[aria-current="page"]' );
	}

	public function test_no_kontakt_button_without_a_published_page(): void {
		$draft = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'draft',
			)
		);

		foreach ( array( array(), array( 'kontaktStronaId' => $draft ), array( 'kontaktStronaId' => 999999 ) ) as $attrs ) {
			$this->assertStringNotContainsString( 'sp-header__contact', $this->render_block_markup( 'pw/site-nav', $attrs ) );
		}
	}

	public function test_phone_and_email_come_from_site_data(): void {
		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $this->seed_like_menu() ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-btn.sp-header__call[href="tel:+48600100200"]' );
		$this->assertStringContainsString( 'Zadzwoń: +48 600 100 200', $html );
		$this->assertHtmlHasSelector( $html, '.sp-menu__contact a.sp-btn--phone[href="tel:+48600100200"]' );
		$this->assertHtmlHasSelector( $html, '.sp-menu__contact a.sp-btn--email[href="mailto:kontakt@example.com"]' );
	}

	public function test_no_phone_and_email_buttons_without_site_data(): void {
		$this->with_data( 'kontakt', array() );

		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $this->seed_like_menu() ) );

		$this->assertStringNotContainsString( 'sp-header__call', $html );
		$this->assertStringNotContainsString( 'sp-menu__contact', $html );
		$this->assertStringNotContainsString( 'tel:', $html );
	}

	public function test_labels_and_site_data_are_escaped(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => self::XSS,
				'email'   => self::XSS,
			)
		);
		$menu = $this->menu(
			self::group( self::XSS, self::link( self::XSS, 'javascript:alert(1)' ) )
			. self::link( self::XSS, home_url( '/x/' ) )
		);

		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuRef' => $menu ) );

		$this->assertNoUnescaped( $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
	}

	public function test_menu_slug_finds_the_menu_for_the_template_part(): void {
		$menu = $this->seed_like_menu();
		wp_update_post(
			array(
				'ID'        => $menu,
				'post_name' => 'menu-glowne',
			)
		);

		$html = $this->render_block_markup( 'pw/site-nav', array( 'menuSlug' => 'menu-glowne' ) );

		$this->assertHtmlHasSelector( $html, 'nav.sp-nav a.sp-nav__link[href$="/trener/"]' );
	}

	public function test_menu_ref_wins_over_menu_slug(): void {
		$by_slug = $this->menu( self::link( 'Ze sluga', home_url( '/slug/' ) ) );
		wp_update_post(
			array(
				'ID'        => $by_slug,
				'post_name' => 'menu-glowne',
			)
		);

		$html = $this->render_block_markup(
			'pw/site-nav',
			array(
				'menuRef'  => $this->seed_like_menu(),
				'menuSlug' => 'menu-glowne',
			)
		);

		$this->assertStringContainsString( '/trener/', $html );
		$this->assertStringNotContainsString( 'Ze sluga', $html );
	}

	public function test_menu_slug_of_a_draft_or_missing_menu_renders_no_menu(): void {
		$draft = $this->menu( self::link( 'Szkic', home_url( '/szkic/' ) ), 'draft' );
		wp_update_post(
			array(
				'ID'        => $draft,
				'post_name' => 'menu-glowne',
			)
		);

		foreach ( array( 'menu-glowne', 'nie-ma-takiego' ) as $slug ) {
			$this->assertStringNotContainsString( 'sp-nav', $this->render_block_markup( 'pw/site-nav', array( 'menuSlug' => $slug ) ) );
		}
	}

	public function test_kontakt_path_finds_the_contact_page_for_the_template_part(): void {
		$kontakt = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'kontakt',
			)
		);

		$html = $this->render_block_markup( 'pw/site-nav', array( 'kontaktSciezka' => 'kontakt' ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-header__contact[href="' . get_permalink( $kontakt ) . '"]' );
	}

	public function test_kontakt_page_id_wins_over_the_path_and_drafts_do_not_link(): void {
		$zapisy = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'zapisy',
			)
		);
		self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'kontakt',
				'post_status' => 'draft',
			)
		);

		$this->assertHtmlHasSelector(
			$this->render_block_markup(
				'pw/site-nav',
				array(
					'kontaktStronaId' => $zapisy,
					'kontaktSciezka'  => 'kontakt',
				)
			),
			'a.sp-header__contact[href="' . get_permalink( $zapisy ) . '"]'
		);
		$this->assertStringNotContainsString( 'sp-header__contact', $this->render_block_markup( 'pw/site-nav', array( 'kontaktSciezka' => 'kontakt' ) ) );
	}

	public function test_block_is_only_for_the_template_part(): void {
		$type = \WP_Block_Type_Registry::get_instance()->get_registered( 'pw/site-nav' );

		$this->assertNotNull( $type );
		$this->assertFalse( $type->supports['inserter'] ?? true );
		$this->assertNotEmpty( $type->view_script_module_ids );
	}
}
