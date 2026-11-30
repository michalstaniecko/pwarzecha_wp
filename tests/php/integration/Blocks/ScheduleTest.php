<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Block pw/schedule: Grafik of every Lokalizacja or of one, from the Lokalizacja CPT (#71).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class ScheduleTest extends BlockTestCase {

	use \PW\Tests\RegistersThemeMeta;

	public function set_up(): void {
		parent::set_up();
		$this->register_theme_meta();
	}

	/**
	 * Grupa term.
	 *
	 * @param string $name Name.
	 */
	private function grupa( string $name ): int {
		return self::factory()->term->create(
			array(
				'taxonomy' => 'grupa',
				'name'     => $name,
			)
		);
	}

	/**
	 * Published Lokalizacja with Grafik rows.
	 *
	 * @param string                                            $miasto     City (also the title).
	 * @param list<array{0: int, 1: string, 2: string, 3: int}> $wiersze    Rows [dzien, od, do, grupa].
	 * @param int                                               $menu_order Order.
	 * @param array<string, mixed>                              $meta       Extra meta.
	 */
	private function lokalizacja( string $miasto, array $wiersze, int $menu_order = 0, array $meta = array() ): int {
		$rows = array();
		foreach ( $wiersze as list( $dzien, $od, $do, $grupa ) ) {
			$rows[] = array(
				'dzien' => $dzien,
				'od'    => $od,
				'do'    => $do,
				'grupa' => $grupa,
			);
		}
		return self::factory()->post->create(
			array(
				'post_type'   => 'lokalizacja',
				'post_status' => 'publish',
				'post_title'  => $miasto,
				'menu_order'  => $menu_order,
				'meta_input'  => array(
					'pw_miasto' => $miasto,
					'pw_ulica'  => 'ul. Testowa 1',
					'pw_kod'    => '41-500',
					'pw_grafik' => $rows,
				) + $meta,
			)
		);
	}

	/**
	 * Texts of the elements matching a selector, in document order.
	 *
	 * @param string $html     HTML.
	 * @param string $selector CSS selector.
	 * @return list<string>
	 */
	private static function texts( string $html, string $selector ): array {
		$document = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );
		$texts    = array();
		foreach ( $document->querySelectorAll( $selector ) as $node ) {
			$texts[] = trim( preg_replace( '/\s+/u', ' ', (string) $node->textContent ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
		}
		return $texts;
	}

	/**
	 * Values of an attribute on the elements matching a selector.
	 *
	 * @param string $html      HTML.
	 * @param string $selector  CSS selector.
	 * @param string $attribute Attribute.
	 * @return list<string>
	 */
	private static function attrs( string $html, string $selector, string $attribute ): array {
		$document = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );
		$values   = array();
		foreach ( $document->querySelectorAll( $selector ) as $node ) {
			$values[] = (string) $node->getAttribute( $attribute );
		}
		return $values;
	}

	public function test_full_grafik_shows_every_lokalizacja_in_menu_order_with_its_anchor(): void {
		$grupa = $this->grupa( 'Dzieci 6–9 lat' );
		$this->lokalizacja( 'Katowice', array( array( 2, '17:00', '18:00', $grupa ) ), 2 );
		$this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $grupa ) ), 1, array( 'pw_kotwica' => 'chorzow' ) );

		$html = $this->render_block_markup( 'pw/schedule' );

		$this->assertHtmlHasSelector( $html, 'div.wp-block-pw-schedule.sp-schedule > div.sp-schedule__place > div.sp-schedule__head > h3' );
		$this->assertSame( array( 'Chorzów', 'Katowice' ), self::texts( $html, '.sp-schedule__head h3' ) );
		$this->assertSame( array( 'chorzow', 'katowice' ), self::attrs( $html, '.sp-schedule__place', 'id' ) );
		$this->assertSame(
			array( 'ul. Testowa 1, 41-500 Chorzów', 'ul. Testowa 1, 41-500 Katowice' ),
			self::texts( $html, '.sp-schedule__head .sp-schedule__addr' )
		);
		$this->assertHtmlHasSelector( $html, '.sp-schedule__addr > svg.sp-icon' );
	}

	public function test_rows_are_sorted_by_day_then_by_start_time(): void {
		$a = $this->grupa( 'A' );
		$b = $this->grupa( 'B' );
		$c = $this->grupa( 'C' );
		$d = $this->grupa( 'D' );
		$this->lokalizacja(
			'Chorzów',
			array(
				array( 7, '10:00', '11:00', $d ),
				array( 3, '18:00', '19:00', $c ),
				array( 3, '09:30', '10:30', $b ),
				array( 1, '17:00', '18:00', $a ),
			)
		);

		$html = $this->render_block_markup( 'pw/schedule' );

		$this->assertSame( array( 'Poniedziałek', 'Środa', 'Środa', 'Niedziela' ), self::texts( $html, 'tbody th' ) );
		$this->assertSame( array( '17:00–18:00', '09:30–10:30', '18:00–19:00', '10:00–11:00' ), self::texts( $html, 'tbody td[data-label="Godzina"]' ) );
		$this->assertSame( array( 'A', 'B', 'C', 'D' ), self::texts( $html, 'tbody td .sp-table__group' ) );
	}

	public function test_table_has_a_hidden_caption_and_scoped_headers(): void {
		$this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $this->grupa( 'A' ) ) ) );

		$html = $this->render_block_markup( 'pw/schedule' );

		$this->assertSame( array( 'Grafik: Chorzów' ), self::texts( $html, 'table.sp-table > caption.sp-visually-hidden' ) );
		$this->assertSame( array( 'Dzień', 'Godzina', 'Grupa' ), self::texts( $html, 'thead th[scope="col"]' ) );
		$this->assertSame( array( 'Poniedziałek' ), self::texts( $html, 'tbody tr > th[scope="row"]:first-child' ) );
		$this->assertSame( array( 'Dzień', 'Godzina', 'Grupa' ), self::attrs( $html, 'tbody tr > *', 'data-label' ) );
		$this->assertHtmlHasSelector( $html, 'td .sp-table__group > span.sp-table__dot[aria-hidden="true"]' );
	}

	public function test_lokalizacja_without_rows_is_skipped(): void {
		$this->lokalizacja( 'Chorzów', array(), 1 );
		$this->lokalizacja( 'Katowice', array( array( 2, '17:00', '18:00', $this->grupa( 'A' ) ) ), 2 );

		$html = $this->render_block_markup( 'pw/schedule' );

		$this->assertSame( array( 'Katowice' ), self::texts( $html, '.sp-schedule__head h3' ) );
	}

	public function test_empty_grafik_renders_nothing(): void {
		$this->lokalizacja( 'Chorzów', array() );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/schedule' ) ) );
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/schedule', array( 'tryb' => 'jedna' ) ) ) );
	}

	public function test_full_grafik_links_to_the_strona_oferty_of_each_lokalizacja(): void {
		$grupa  = $this->grupa( 'A' );
		$oferta = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_name'   => 'treningi-chorzow',
			)
		);
		$this->lokalizacja(
			'Chorzów',
			array( array( 1, '17:00', '18:00', $grupa ) ),
			1,
			array(
				'pw_strona_oferty'      => $oferta,
				'pw_miasto_miejscownik' => 'Chorzowie',
			)
		);
		$this->lokalizacja(
			'Katowice',
			array( array( 2, '17:00', '18:00', $grupa ) ),
			2,
			array(
				'pw_strona_oferty'      => $oferta,
				'pw_miasto_miejscownik' => 'Katowicach',
			)
		);
		$this->lokalizacja( 'Gliwice', array( array( 3, '17:00', '18:00', $grupa ) ), 3, array( 'pw_strona_oferty' => $oferta ) );
		$this->lokalizacja( 'Bytom', array( array( 4, '17:00', '18:00', $grupa ) ), 4 );

		$html = $this->render_block_markup( 'pw/schedule' );

		$this->assertSame(
			array( 'Więcej o zajęciach w Chorzowie', 'Więcej o zajęciach w Katowicach', 'Więcej o zajęciach: Gliwice' ),
			self::texts( $html, 'p.sp-schedule__more > a.sp-link' )
		);
		$this->assertSame( array_fill( 0, 3, get_permalink( $oferta ) ), self::attrs( $html, '.sp-schedule__more a', 'href' ) );
		$this->assertHtmlHasSelector( $html, '.sp-schedule__more a > svg.sp-icon' );
	}

	public function test_link_text_comes_from_the_locative_field_only(): void {
		$oferta = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $this->grupa( 'A' ) ) ), 1, array( 'pw_strona_oferty' => $oferta ) );
		$this->lokalizacja(
			'Bytom',
			array( array( 2, '17:00', '18:00', $this->grupa( 'B' ) ) ),
			2,
			array(
				'pw_strona_oferty'      => $oferta,
				'pw_miasto_miejscownik' => 'Bytomiu',
			)
		);

		$html = $this->render_block_markup( 'pw/schedule' );

		$this->assertSame(
			array( 'Więcej o zajęciach: Chorzów', 'Więcej o zajęciach w Bytomiu' ),
			self::texts( $html, 'p.sp-schedule__more > a.sp-link' )
		);
	}

	public function test_link_to_the_strona_oferty_can_be_switched_off(): void {
		$oferta = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $this->grupa( 'A' ) ) ), 1, array( 'pw_strona_oferty' => $oferta ) );

		$html = $this->render_block_markup( 'pw/schedule', array( 'pokazLinkOferty' => false ) );

		$this->assertSame( array(), self::texts( $html, '.sp-schedule__more' ) );
	}

	public function test_one_lokalizacja_from_the_attribute_without_the_offer_link(): void {
		$grupa    = $this->grupa( 'A' );
		$oferta   = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$katowice = $this->lokalizacja( 'Katowice', array( array( 2, '17:00', '18:00', $grupa ) ), 2, array( 'pw_strona_oferty' => $oferta ) );
		$this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $grupa ) ), 1 );

		$html = $this->render_block_markup(
			'pw/schedule',
			array(
				'tryb'          => 'jedna',
				'lokalizacjaId' => $katowice,
			)
		);

		$this->assertSame( array( 'Katowice' ), self::texts( $html, '.sp-schedule__head h3' ) );
		$this->assertSame( array( 'katowice' ), self::attrs( $html, '.sp-schedule__place', 'id' ) );
		$this->assertSame( array(), self::texts( $html, '.sp-schedule__more' ) );
	}

	/**
	 * Page with Lokalizacje in meta `pw_lokalizacja`, set as the current post.
	 *
	 * @param int[] $ids Lokalizacja IDs.
	 */
	private function current_page( array $ids ): int {
		$page = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'meta_input' => array( 'pw_lokalizacja' => $ids ),
			)
		);
		$this->go_to( get_permalink( $page ) );
		$GLOBALS['post'] = get_post( $page ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the block reads the current page.
		return $page;
	}

	public function test_one_lokalizacja_falls_back_to_the_first_one_of_the_page(): void {
		$grupa    = $this->grupa( 'A' );
		$chorzow  = $this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $grupa ) ), 1 );
		$katowice = $this->lokalizacja( 'Katowice', array( array( 2, '17:00', '18:00', $grupa ) ), 2 );
		$this->current_page( array( $katowice, $chorzow ) );

		$html = $this->render_block_markup( 'pw/schedule', array( 'tryb' => 'jedna' ) );

		$this->assertSame( array( 'Katowice' ), self::texts( $html, '.sp-schedule__head h3' ) );
	}

	public function test_attribute_overrides_the_lokalizacja_of_the_page(): void {
		$grupa    = $this->grupa( 'A' );
		$chorzow  = $this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $grupa ) ), 1 );
		$katowice = $this->lokalizacja( 'Katowice', array( array( 2, '17:00', '18:00', $grupa ) ), 2 );
		$this->current_page( array( $katowice ) );

		$html = $this->render_block_markup(
			'pw/schedule',
			array(
				'tryb'          => 'jedna',
				'lokalizacjaId' => $chorzow,
			)
		);

		$this->assertSame( array( 'Chorzów' ), self::texts( $html, '.sp-schedule__head h3' ) );
	}

	public function test_a_stale_attribute_falls_back_to_the_lokalizacja_of_the_page(): void {
		$grupa    = $this->grupa( 'A' );
		$katowice = $this->lokalizacja( 'Katowice', array( array( 2, '17:00', '18:00', $grupa ) ), 2 );
		$usunieta = $this->lokalizacja( 'Gliwice', array( array( 3, '17:00', '18:00', $grupa ) ), 3 );
		wp_update_post(
			array(
				'ID'          => $usunieta,
				'post_status' => 'draft',
			)
		);
		$this->current_page( array( $katowice ) );

		$html = $this->render_block_markup(
			'pw/schedule',
			array(
				'tryb'          => 'jedna',
				'lokalizacjaId' => $usunieta,
			)
		);

		$this->assertSame( array( 'Katowice' ), self::texts( $html, '.sp-schedule__head h3' ) );
	}

	public function test_one_lokalizacja_without_attribute_and_page_lokalizacje_renders_nothing(): void {
		$this->lokalizacja( 'Chorzów', array( array( 1, '17:00', '18:00', $this->grupa( 'A' ) ) ) );
		$this->current_page( array() );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/schedule', array( 'tryb' => 'jedna' ) ) ) );
	}

	public function test_names_from_the_data_are_escaped(): void {
		$this->with_data(
			'lokalizacje',
			array(
				array(
					'id'              => 7,
					'miasto'          => self::XSS,
					'ulica'           => self::XSS,
					'kod'             => '',
					'kotwica'         => '"><script>x</script>',
					'stronaOfertyUrl' => 'javascript:alert(1)',
				),
			)
		);
		add_filter(
			'pw/data/grafik',
			static fn(): array => array(
				array(
					'dzien'      => 1,
					'od'         => '17:00',
					'do'         => '18:00',
					'grupa'      => 3,
					'dzienNazwa' => 'Poniedziałek',
					'grupaNazwa' => self::XSS,
				),
			)
		);

		$html = $this->render_block_markup( 'pw/schedule' );

		$this->assertHtmlHasSelector( $html, '.sp-table__group' );
		$this->assertNoUnescaped( $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
	}
}
