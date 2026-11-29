<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Site logo pw/logo (#77): mascot from the theme files, site name and description.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/logo.
 */
class LogoTest extends BlockTestCase {

	public function set_up(): void {
		parent::set_up();
		update_option( 'blogname', 'Przemek' );
		update_option( 'blogdescription', 'Samoobrona · Chorzów · Katowice' );
	}

	public function test_links_home_with_the_mascot_name_and_tag(): void {
		$html = $this->render_block_markup( 'pw/logo' );

		$this->assertHtmlHasSelector( $html, 'a.sp-logo[href="' . home_url( '/' ) . '"][rel="home"]' );
		$this->assertStringNotContainsString( 'aria-current', $html );
		$this->assertHtmlHasSelector( $html, '.sp-logo > picture > source[type="image/webp"]' );
		$this->assertStringContainsString( 'assets/images/logo.webp 1x, ', $html );
		$this->assertStringContainsString( 'assets/images/logo@2x.webp 2x', $html );
		$this->assertHtmlHasSelector( $html, '.sp-logo > picture > img.sp-logo__mark[alt=""][width="52"][height="48"]' );
		$this->assertStringContainsString( 'assets/images/logo.png"', $html );
		$this->assertStringNotContainsString( 'loading="lazy"', $html );
		$this->assertHtmlHasSelector( $html, '.sp-logo > .sp-logo__text > .sp-logo__name' );
		$this->assertStringContainsString( '<span class="sp-logo__name">Przemek</span>', $html );
		$this->assertStringContainsString( '<span class="sp-logo__tag">Samoobrona<span class="sp-logo__cities"> · Chorzów · Katowice</span></span>', $html );
		$this->assertStringNotContainsString( 'sp-logo--stopka', $html );
	}

	public function test_footer_size_has_a_bigger_mark(): void {
		$html = $this->render_block_markup( 'pw/logo', array( 'rozmiar' => 'stopka' ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-logo.sp-logo--stopka[rel="home"]' );
		$this->assertHtmlHasSelector( $html, 'img.sp-logo__mark[alt=""][width="69"][height="64"]' );
	}

	public function test_unknown_size_falls_back_to_the_header(): void {
		$html = $this->render_block_markup( 'pw/logo', array( 'rozmiar' => 'ogromny' ) );

		$this->assertHtmlHasSelector( $html, 'img.sp-logo__mark[width="52"][height="48"]' );
		$this->assertStringNotContainsString( 'sp-logo--', $html );
	}

	public function test_description_without_cities_has_no_cities_span(): void {
		update_option( 'blogdescription', 'Samoobrona' );

		$html = $this->render_block_markup( 'pw/logo' );

		$this->assertStringContainsString( '<span class="sp-logo__tag">Samoobrona</span>', $html );
		$this->assertStringNotContainsString( 'sp-logo__cities', $html );
	}

	public function test_empty_description_has_no_tag(): void {
		update_option( 'blogdescription', '' );

		$html = $this->render_block_markup( 'pw/logo' );

		$this->assertStringContainsString( '<span class="sp-logo__name">Przemek</span>', $html );
		$this->assertStringNotContainsString( 'sp-logo__tag', $html );
	}

	public function test_escapes_the_site_name_and_description(): void {
		update_option( 'blogname', 'Przemek' . self::XSS );
		update_option( 'blogdescription', 'Samoobrona' . self::XSS . ' · Chorzów' );

		$html = $this->render_block_markup( 'pw/logo' );

		$this->assertNoUnescaped( $html );
		$this->assertStringContainsString( 'Przemek&quot;&#039;&gt;&lt;script&gt;', $html );
	}

	public function test_rozmiar_has_no_generated_control_with_raw_enum_labels(): void {
		$type = \WP_Block_Type_Registry::get_instance()->get_registered( 'pw/logo' );

		$this->assertArrayNotHasKey( 'autoGenerateControl', $type->attributes['rozmiar'] );
	}
}
