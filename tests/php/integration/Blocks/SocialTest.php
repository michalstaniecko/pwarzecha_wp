<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Social links pw/social (#74): Facebook, Instagram, YouTube, TikTok from Dane strony.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/social.
 */
class SocialTest extends BlockTestCase {

	private const FULL = array(
		'facebook'  => 'https://www.facebook.com/samoobrona',
		'instagram' => 'https://www.instagram.com/samoobrona',
		'youtube'   => 'https://www.youtube.com/@samoobrona',
		'tiktok'    => 'https://www.tiktok.com/@samoobrona',
	);

	public function test_renders_every_service_as_an_icon_link(): void {
		$this->with_data( 'kontakt', self::FULL );

		$html = $this->render_block_markup( 'pw/social' );

		$this->assertHtmlHasSelector( $html, 'ul.sp-social > li > a[href="https://www.facebook.com/samoobrona"]' );
		$this->assertHtmlHasSelector( $html, 'ul.sp-social > li > a[href="https://www.instagram.com/samoobrona"]' );
		$this->assertHtmlHasSelector( $html, 'ul.sp-social > li > a[href="https://www.youtube.com/@samoobrona"]' );
		$this->assertHtmlHasSelector( $html, 'ul.sp-social > li > a[href="https://www.tiktok.com/@samoobrona"]' );
		$this->assertSame( 4, substr_count( $html, '<li' ) );
		$this->assertSame( 4, substr_count( $html, 'class="sp-icon' ) );
		$this->assertHtmlHasSelector( $html, '.sp-social a > svg.sp-icon[aria-hidden="true"]' );
	}

	public function test_empty_services_are_hidden(): void {
		$this->with_data(
			'kontakt',
			array(
				'instagram' => self::FULL['instagram'],
				'tiktok'    => self::FULL['tiktok'],
			)
		);

		$html = $this->render_block_markup( 'pw/social' );

		$this->assertSame( 2, substr_count( $html, '<li' ) );
		$this->assertStringNotContainsString( 'facebook', $html );
		$this->assertStringNotContainsString( 'youtube', $html );
	}

	public function test_renders_nothing_without_any_profile(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 100 200' ) );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/social' ) ) );
	}

	public function test_services_keep_the_fixed_order(): void {
		$this->with_data( 'kontakt', array_reverse( self::FULL, true ) );

		preg_match_all( '/aria-label="(\w+)/', $this->render_block_markup( 'pw/social' ), $labels );

		$this->assertSame( array( 'Facebook', 'Instagram', 'YouTube', 'TikTok' ), $labels[1] );
	}

	public function test_links_name_the_service_and_the_new_tab(): void {
		$this->with_data( 'kontakt', array( 'youtube' => self::FULL['youtube'] ) );

		$html = $this->render_block_markup( 'pw/social' );

		$this->assertHtmlHasSelector( $html, 'a[aria-label="YouTube (otwiera się w nowej karcie)"]' );
		$this->assertHtmlHasSelector( $html, 'a[rel="noopener"][target="_blank"]' );
	}

	public function test_drops_urls_that_are_not_https(): void {
		$this->with_data(
			'kontakt',
			array(
				'facebook'  => 'javascript:alert(1)',
				'instagram' => 'http://www.instagram.com/samoobrona',
				'youtube'   => self::FULL['youtube'],
			)
		);

		$html = $this->render_block_markup( 'pw/social' );

		$this->assertSame( 1, substr_count( $html, '<li' ) );
		$this->assertStringNotContainsString( 'javascript', $html );
		$this->assertStringNotContainsString( 'instagram', $html );
	}

	public function test_escapes_urls(): void {
		$this->with_data( 'kontakt', array( 'facebook' => 'https://www.facebook.com/x' . self::XSS ) );

		$html = $this->render_block_markup( 'pw/social' );

		$this->assertNoUnescaped( $html );
		$this->assertSame( 1, substr_count( $html, '<li' ) );
	}

	public function test_footer_context_adds_the_modifier(): void {
		$this->with_data( 'kontakt', self::FULL );

		$this->assertHtmlHasSelector( $this->render_block_markup( 'pw/social', array( 'kontekst' => 'stopka' ) ), 'ul.sp-social.sp-social--stopka' );
		$this->assertHtmlHasSelector( $this->render_block_markup( 'pw/social' ), 'ul.sp-social:not(.sp-social--stopka)' );
	}

	/**
	 * Server-side preview of the block in the editor (`supports.autoRegister`).
	 */
	private function preview(): string {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$request = new \WP_REST_Request( 'GET', '/wp/v2/block-renderer/pw/social' );
		$request->set_param( 'context', 'edit' );
		$response = rest_do_request( $request );
		$this->assertSame( 200, $response->get_status(), (string) wp_json_encode( $response->get_data() ) );
		return (string) $response->get_data()['rendered'];
	}

	public function test_editor_preview_without_profiles_asks_to_fill_in_the_site_data(): void {
		$this->with_data( 'kontakt', array() );

		$html = $this->preview();

		$this->assertHtmlHasSelector( $html, 'p.sp-social-empty' );
		$this->assertStringContainsString( 'uzupełnij Dane strony', $html );
	}

	public function test_editor_preview_with_profiles_is_the_front_end_markup(): void {
		$this->with_data( 'kontakt', self::FULL );

		$html = $this->preview();

		$this->assertSame( 4, substr_count( $html, '<li' ) );
		$this->assertStringNotContainsString( 'sp-social-empty', $html );
	}

	public function test_kontekst_has_no_generated_control_with_raw_enum_labels(): void {
		$type = \WP_Block_Type_Registry::get_instance()->get_registered( 'pw/social' );

		$this->assertArrayNotHasKey( 'autoGenerateControl', $type->attributes['kontekst'] );
	}
}
