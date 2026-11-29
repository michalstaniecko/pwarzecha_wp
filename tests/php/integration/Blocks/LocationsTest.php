<?php
/**
 * Lokalizacja `pw/locations`: one card or all of them, map behind a facade (#72, ADR 0008).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Front render of the block.
 */
class LocationsTest extends BlockTestCase {

	use \PW\Tests\RegistersThemeMeta;

	public function set_up(): void {
		parent::set_up();
		$this->register_theme_meta();
	}

	public function tear_down(): void {
		wp_dequeue_script_module( 'pw/facade' );
		unset( $GLOBALS['post'] );
		parent::tear_down();
	}

	public function test_jedna_renders_the_lokalizacja_of_the_attribute_as_a_card(): void {
		$this->with_data( 'lokalizacje', array( self::chorzow(), self::katowice() ) );

		$html = $this->render_block_markup(
			'pw/locations',
			array(
				'tryb'          => 'jedna',
				'lokalizacjaId' => 102,
			)
		);

		$this->assertHtmlHasSelector( $html, '.wp-block-pw-locations > article.sp-map h3' );
		$this->assertStringContainsString( 'Hala MOSiR Katowice', $html );
		$this->assertStringNotContainsString( 'Szkoła nr 5', $html );
		$this->assertHtmlHasSelector( $html, 'article.sp-map address' );
		$this->assertStringContainsString( 'al. Korfantego 35', $html );
		$this->assertStringContainsString( '40-005 Katowice', $html );
		$this->assertStringNotContainsString( 'sp-locations', $html );
	}

	public function test_jedna_without_the_attribute_shows_the_first_lokalizacja_of_the_page(): void {
		$chorzow  = $this->lokalizacja( 'Chorzów', 1 );
		$katowice = $this->lokalizacja( 'Katowice', 2 );
		$this->on_page( array( $katowice, $chorzow ) );

		$html = $this->render_block_markup( 'pw/locations', array( 'tryb' => 'jedna' ) );

		$this->assertStringContainsString( 'Sala Katowice', $html );
		$this->assertStringNotContainsString( 'Sala Chorzów', $html );
	}

	public function test_jedna_attribute_overrides_the_page_meta(): void {
		$chorzow  = $this->lokalizacja( 'Chorzów', 1 );
		$katowice = $this->lokalizacja( 'Katowice', 2 );
		$this->on_page( array( $katowice ) );

		$html = $this->render_block_markup(
			'pw/locations',
			array(
				'tryb'          => 'jedna',
				'lokalizacjaId' => $chorzow,
			)
		);

		$this->assertStringContainsString( 'Sala Chorzów', $html );
		$this->assertStringNotContainsString( 'Sala Katowice', $html );
	}

	public function test_jedna_renders_nothing_without_a_lokalizacja(): void {
		$this->lokalizacja( 'Chorzów', 1 );
		$this->on_page( array() );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/locations', array( 'tryb' => 'jedna' ) ) ), 'page without pw_lokalizacja' );
		$this->assertSame(
			'',
			trim(
				$this->render_block_markup(
					'pw/locations',
					array(
						'tryb'          => 'jedna',
						'lokalizacjaId' => 999999,
					)
				)
			),
			'attribute pointing at a missing Lokalizacja'
		);
	}

	public function test_wszystkie_lists_every_lokalizacja_in_menu_order(): void {
		$this->lokalizacja( 'Katowice', 2 );
		$this->lokalizacja( 'Chorzów', 1 );
		$this->on_page( array() );

		$html = $this->render_block_markup( 'pw/locations', array( 'tryb' => 'wszystkie' ) );

		$this->assertHtmlHasSelector( $html, '.wp-block-pw-locations > .sp-locations > article.sp-map + article.sp-map' );
		$this->assertLessThan( strpos( $html, 'Sala Katowice' ), strpos( $html, 'Sala Chorzów' ) );
	}

	public function test_wszystkie_renders_nothing_without_lokalizacje(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/locations', array( 'tryb' => 'wszystkie' ) ) ) );
	}

	public function test_card_shows_the_dojazd_and_no_hours_row(): void {
		$html = $this->render_one( self::chorzow() );

		$this->assertHtmlHasSelector( $html, '.sp-map__body p.sp-map__dojazd' );
		$this->assertStringContainsString( 'Wejście od podwórza, parking przy szkole.', $html );
		$this->assertStringNotContainsString( 'clock', $html );
	}

	public function test_card_without_a_preview_has_no_visual(): void {
		$html = $this->render_one( self::chorzow() );

		$this->assertStringNotContainsString( 'sp-map__visual', $html );
		$this->assertStringNotContainsString( '<img', $html );
	}

	public function test_card_shows_the_preview_photo_lazily(): void {
		$attachment = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );

		$html = $this->render_one( self::chorzow( array( 'podgladId' => $attachment ) ) );

		$this->assertHtmlHasSelector( $html, 'article.sp-map > .sp-map__visual + .sp-map__body' );
		$this->assertHtmlHasSelector( $html, '.sp-map__visual .sp-photo img[loading="lazy"]' );
	}

	public function test_trasa_link_uses_the_maps_field_and_opens_in_a_new_tab(): void {
		$html = $this->render_one( self::katowice() );

		$this->assertHtmlHasSelector( $html, 'a.sp-link[href="https://maps.app.goo.gl/abc123"][target="_blank"][rel="noopener"]' );
		$this->assertStringContainsString( 'Wyznacz trasę', $html );
		$this->assertHtmlHasSelector( $html, 'a[target="_blank"] .sp-visually-hidden' );
		$this->assertStringContainsString( '(otwiera się w nowej karcie)', $html );
	}

	public function test_trasa_link_falls_back_to_directions_to_the_address(): void {
		$html = $this->render_one( self::chorzow() );

		$this->assertHtmlHasSelector(
			$html,
			'a[target="_blank"][href="https://www.google.com/maps/dir/?api=1&destination=ul.%20Wolno%C5%9Bci%201%2C%2041-500%20Chorz%C3%B3w"]'
		);
	}

	public function test_grafik_link_points_at_the_anchor_when_the_lokalizacja_has_rows(): void {
		$this->with_data(
			'grafik',
			array(
				array(
					'dzien'      => 1,
					'od'         => '17:00',
					'do'         => '18:00',
					'grupa'      => 1,
					'dzienNazwa' => 'Poniedziałek',
					'grupaNazwa' => 'Dzieci',
				),
			)
		);

		$html = $this->render_one( self::chorzow() );

		$this->assertHtmlHasSelector( $html, 'a.sp-link[href="' . home_url( '/grafik/' ) . '#chorzow"]' );
		$this->assertStringContainsString( 'Grafik tej Lokalizacji', $html );
	}

	public function test_grafik_link_is_hidden_without_rows(): void {
		$this->with_data( 'grafik', array() );

		$html = $this->render_one( self::chorzow() );

		$this->assertStringNotContainsString( 'Grafik tej Lokalizacji', $html );
		$this->assertStringNotContainsString( '/grafik/', $html );
	}

	public function test_pokaz_mape_renders_the_facade_with_the_embed_field_only_in_data(): void {
		$html = $this->render_one( self::katowice(), array( 'pokazMape' => true ) );

		$this->assertHtmlHasSelector(
			$html,
			'.sp-map__visual[data-pw-facade="map"][data-pw-src="https://www.google.com/maps/embed?pb=!1m18"][data-pw-title="Mapa: Hala MOSiR Katowice"]'
		);
		$this->assertHtmlHasSelector( $html, '[data-pw-facade="map"] > button.sp-map__show[type="button"][hidden]' );
		$this->assertStringContainsString( 'Pokaż mapę', $html );
		$this->assertHtmlHasSelector( $html, 'button.sp-map__show[aria-label="Pokaż mapę: Hala MOSiR Katowice"]' );
		$this->assertHtmlHasSelector( $html, '.sp-map__body p.sp-map__note' );
		$this->assertStringNotContainsString( '<iframe', $html );
	}

	public function test_pokaz_mape_falls_back_to_an_embed_of_the_address(): void {
		$html = $this->render_one( self::chorzow(), array( 'pokazMape' => true ) );

		$this->assertHtmlHasSelector(
			$html,
			'[data-pw-facade="map"][data-pw-src="https://www.google.com/maps?q=ul.%20Wolno%C5%9Bci%201%2C%2041-500%20Chorz%C3%B3w&output=embed"]'
		);
	}

	public function test_pokaz_mape_without_a_preview_hides_the_visual_until_the_facade_runs(): void {
		$html = $this->render_one( self::chorzow(), array( 'pokazMape' => true ) );

		$this->assertHtmlHasSelector( $html, 'article.sp-map > .sp-map__visual[data-pw-facade="map"][hidden] > button.sp-map__show' );
	}

	public function test_pokaz_mape_with_a_preview_shows_the_visual_without_js(): void {
		$attachment = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );

		$html = $this->render_one( self::chorzow( array( 'podgladId' => $attachment ) ), array( 'pokazMape' => true ) );

		$this->assertHtmlHasSelector( $html, 'article.sp-map > .sp-map__visual[data-pw-facade="map"]:not([hidden]) > .sp-photo' );
	}

	public function test_jedna_with_a_stale_attribute_falls_back_to_the_lokalizacja_of_the_page(): void {
		$katowice = $this->lokalizacja( 'Katowice', 1 );
		$this->on_page( array( $katowice ) );

		$html = $this->render_block_markup(
			'pw/locations',
			array(
				'tryb'          => 'jedna',
				'lokalizacjaId' => 999999,
			)
		);

		$this->assertStringContainsString( 'Sala Katowice', $html );
	}

	public function test_requests_nothing_from_google_before_the_click(): void {
		$attachment = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$this->with_data( 'lokalizacje', array( self::chorzow( array( 'podgladId' => $attachment ) ), self::katowice() ) );

		$html = $this->render_block_markup(
			'pw/locations',
			array(
				'tryb'      => 'wszystkie',
				'pokazMape' => true,
			)
		);

		$this->assertDoesNotMatchRegularExpression( '#\ssrc(set)?="[^"]*google#', $html );
		$this->assertStringNotContainsString( '<iframe', $html );
		$this->assertStringNotContainsString( 'maps.googleapis', $html );
	}

	public function test_without_pokaz_mape_there_is_no_facade_and_no_note(): void {
		$html = $this->render_one( self::katowice() );

		$this->assertStringNotContainsString( 'data-pw-facade', $html );
		$this->assertStringNotContainsString( 'sp-map__note', $html );
		$this->assertStringNotContainsString( 'maps/embed', $html );
	}

	public function test_pokaz_film_renders_the_film_of_the_lokalizacja_through_the_video_facade(): void {
		$html = $this->render_one( self::katowice(), array( 'pokazFilm' => true ) );

		$this->assertHtmlHasSelector( $html, '.wp-block-pw-locations > article.sp-map + .sp-location__video .sp-video[data-pw-facade="youtube"]' );
		$this->assertStringContainsString( 'youtube-nocookie.com/embed/dQw4w9WgXcQ', $html );
	}

	public function test_pokaz_film_without_a_film_renders_only_the_card(): void {
		$html = $this->render_one( self::chorzow(), array( 'pokazFilm' => true ) );

		$this->assertStringNotContainsString( 'sp-location__video', $html );
	}

	public function test_pokaz_film_is_ignored_in_wszystkie(): void {
		$this->with_data( 'lokalizacje', array( self::chorzow(), self::katowice() ) );

		$html = $this->render_block_markup(
			'pw/locations',
			array(
				'tryb'      => 'wszystkie',
				'pokazFilm' => true,
			)
		);

		$this->assertStringNotContainsString( 'sp-video', $html );
		$this->assertStringNotContainsString( 'youtube', $html );
	}

	public function test_loads_the_shared_facade_module_only_with_the_map_or_the_film(): void {
		$this->render_one( self::katowice() );
		$this->assertNotContains( 'pw/facade', wp_script_modules()->get_queue(), 'card only' );

		$this->render_one( self::katowice(), array( 'pokazMape' => true ) );
		$this->assertContains( 'pw/facade', wp_script_modules()->get_queue(), 'map' );

		wp_dequeue_script_module( 'pw/facade' );
		$this->render_one( self::katowice(), array( 'pokazFilm' => true ) );
		$this->assertContains( 'pw/facade', wp_script_modules()->get_queue(), 'film' );
	}

	public function test_escapes_lokalizacja_fields(): void {
		$this->with_data(
			'grafik',
			array(
				array(
					'dzien'      => 1,
					'od'         => '17:00',
					'do'         => '18:00',
					'grupa'      => 1,
					'dzienNazwa' => 'Poniedziałek',
					'grupaNazwa' => 'Dzieci',
				),
			)
		);
		$xss = array(
			'nazwa'   => self::XSS,
			'ulica'   => self::XSS,
			'kod'     => self::XSS,
			'miasto'  => self::XSS,
			'kotwica' => self::XSS,
			'dojazd'  => self::XSS,
			'mapaUrl' => 'javascript:alert(1)',
		);

		$html = $this->render_one(
			self::chorzow( $xss ),
			array(
				'pokazMape' => true,
				'pokazFilm' => true,
			)
		);

		$this->assertNoUnescaped( $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
	}

	/**
	 * Renders the block in `jedna` mode for one fixture Lokalizacja.
	 *
	 * @param array<string, mixed> $lokalizacja Normalised Lokalizacja.
	 * @param array<string, mixed> $attrs       Extra attributes.
	 */
	private function render_one( array $lokalizacja, array $attrs = array() ): string {
		$this->with_data( 'lokalizacje', array( $lokalizacja ) );
		return $this->render_block_markup(
			'pw/locations',
			$attrs + array(
				'tryb'          => 'jedna',
				'lokalizacjaId' => $lokalizacja['id'],
			)
		);
	}

	/**
	 * Published Lokalizacja post with an address.
	 *
	 * @param string $miasto     City (title „Sala <city>”).
	 * @param int    $menu_order Order.
	 */
	private function lokalizacja( string $miasto, int $menu_order ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'   => 'lokalizacja',
				'post_status' => 'publish',
				'post_title'  => 'Sala ' . $miasto,
				'menu_order'  => $menu_order,
			)
		);
		update_post_meta( $id, 'pw_miasto', $miasto );
		update_post_meta( $id, 'pw_ulica', 'ul. Testowa 1' );
		return $id;
	}

	/**
	 * Makes a page with these Lokalizacje (meta `pw_lokalizacja`) the current post.
	 *
	 * @param int[] $lokalizacje Lokalizacja IDs.
	 */
	private function on_page( array $lokalizacje ): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_post_meta( $page, 'pw_lokalizacja', $lokalizacje );
		$GLOBALS['post'] = get_post( $page ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the block reads the current page.
	}

	/**
	 * Chorzów fixture (normalised shape, inc/data/lokalizacja-repository.php).
	 *
	 * @param array<string, mixed> $over Overridden fields.
	 * @return array<string, mixed>
	 */
	private static function chorzow( array $over = array() ): array {
		return $over + array(
			'id'              => 101,
			'nazwa'           => 'Szkoła nr 5 w Chorzowie',
			'ulica'           => 'ul. Wolności 1',
			'kod'             => '41-500',
			'miasto'          => 'Chorzów',
			'kotwica'         => 'chorzow',
			'geo'             => null,
			'mapaUrl'         => '',
			'mapaEmbed'       => '',
			'dojazd'          => 'Wejście od podwórza, parking przy szkole.',
			'podgladId'       => 0,
			'film'            => null,
			'stronaOfertyUrl' => '',
		);
	}

	/**
	 * Katowice fixture.
	 *
	 * @param array<string, mixed> $over Overridden fields.
	 * @return array<string, mixed>
	 */
	private static function katowice( array $over = array() ): array {
		return $over + array(
			'id'              => 102,
			'nazwa'           => 'Hala MOSiR Katowice',
			'ulica'           => 'al. Korfantego 35',
			'kod'             => '40-005',
			'miasto'          => 'Katowice',
			'kotwica'         => 'katowice',
			'geo'             => array(
				'lat' => 50.27,
				'lng' => 19.02,
			),
			'mapaUrl'         => 'https://maps.app.goo.gl/abc123',
			'mapaEmbed'       => 'https://www.google.com/maps/embed?pb=!1m18',
			'dojazd'          => 'Tramwaj 6 i 11, przystanek Rondo.',
			'podgladId'       => 0,
			'film'            => array(
				'youtubeId'   => 'dQw4w9WgXcQ',
				'miniaturaId' => 0,
			),
			'stronaOfertyUrl' => '',
		);
	}
}
