<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Footer column „Lokalizacje” pw/footer-locations (#80): city and address of every Lokalizacja.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/footer-locations.
 */
class FooterLocationsTest extends BlockTestCase {

	use \PW\Tests\RegistersThemeMeta;

	public function set_up(): void {
		parent::set_up();
		$this->register_theme_meta();
		$this->set_permalink_structure( '/%postname%/' );
	}

	/**
	 * Published Lokalizacja.
	 *
	 * @param string               $miasto City.
	 * @param array<string, mixed> $post   Post fields.
	 * @param array<string, mixed> $meta   Meta besides the city.
	 */
	private function lokalizacja( string $miasto, array $post = array(), array $meta = array() ): int {
		$id = self::factory()->post->create(
			array_merge(
				array(
					'post_type'   => 'lokalizacja',
					'post_status' => 'publish',
					'post_title'  => 'Sala ' . $miasto,
				),
				$post
			)
		);
		foreach ( array( 'pw_miasto' => $miasto ) + $meta as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		return $id;
	}

	public function test_city_links_to_the_offer_page_next_to_the_address(): void {
		$strona = self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'chorzow',
			)
		);
		$this->lokalizacja(
			'Chorzów',
			array(),
			array(
				'pw_ulica'         => 'ul. Wolności 1',
				'pw_kod'           => '41-500',
				'pw_strona_oferty' => $strona,
			)
		);

		$html = $this->render_block_markup( 'pw/footer-locations' );

		$this->assertHtmlHasSelector( $html, '.wp-block-pw-footer-locations > h2.sp-footer__title' );
		$this->assertStringContainsString( 'Lokalizacje</h2>', $html );
		$this->assertHtmlHasSelector( $html, 'ul.sp-footer__places > li.sp-footer__row > svg.sp-icon[aria-hidden="true"]' );
		$this->assertHtmlHasSelector( $html, 'li.sp-footer__row > address > a[href="' . home_url( '/chorzow/' ) . '"]' );
		$this->assertStringContainsString( '>Chorzów</a><br>ul. Wolności 1, 41-500 Chorzów</address>', $html );
	}

	public function test_city_without_offer_page_is_plain_text(): void {
		$this->lokalizacja( 'Katowice', array(), array( 'pw_ulica' => 'ul. Mickiewicza 5' ) );

		$html = $this->render_block_markup( 'pw/footer-locations' );

		$this->assertStringContainsString( '<address><span>Katowice</span><br>ul. Mickiewicza 5, Katowice</address>', $html );
		$this->assertStringNotContainsString( '<a ', $html );
	}

	public function test_lokalizacje_follow_menu_order_and_skip_drafts(): void {
		$this->lokalizacja( 'Katowice', array( 'menu_order' => 2 ) );
		$this->lokalizacja( 'Chorzów', array( 'menu_order' => 1 ) );
		$this->lokalizacja( 'Bytom', array( 'post_status' => 'draft' ) );

		$html = $this->render_block_markup( 'pw/footer-locations' );

		$this->assertSame( 2, substr_count( $html, '<li' ) );
		$this->assertLessThan( strpos( $html, 'Katowice' ), strpos( $html, 'Chorzów' ) );
		$this->assertStringNotContainsString( 'Bytom', $html );
	}

	public function test_renders_nothing_without_lokalizacje(): void {
		$this->lokalizacja( 'Bytom', array( 'post_status' => 'draft' ) );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/footer-locations' ) ) );
	}

	public function test_escapes_lokalizacja_fields(): void {
		$this->with_data(
			'lokalizacje',
			array(
				array(
					'nazwa'           => 'Sala',
					'miasto'          => 'Chorzów' . self::XSS,
					'ulica'           => 'ul. Wolności 1' . self::XSS,
					'kod'             => '',
					'stronaOfertyUrl' => 'https://example.com/x' . self::XSS,
				),
			)
		);

		$html = $this->render_block_markup( 'pw/footer-locations' );

		$this->assertNoUnescaped( $html );
		$this->assertStringContainsString( 'Chorzów&quot;&#039;&gt;&lt;script&gt;', $html );
	}
}
