<?php
/**
 * Block pw/cta-bar (#63): punkt kontaktu with H2, a sentence, phone and e-mail from Dane strony
 * and an optional „Umów…” button.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Front-end markup of the CtaBar.
 */
class CtaBarTest extends BlockTestCase {

	private const ATTRS = array(
		'tytul'      => 'Zapisz dziecko na zajęcia',
		'tekst'      => 'Pierwszy trening jest bezpłatny.',
		'naglowekId' => 'pw-h-cta001',
	);

	private const KONTAKT = array(
		'telefon' => '+48 600 000 000',
		'email'   => 'kontakt@example.com',
	);

	public function set_up(): void {
		parent::set_up();
		$this->with_data( 'kontakt', self::KONTAKT );
	}

	public function test_renders_heading_sentence_and_phone_and_email_buttons_by_default(): void {
		$html = $this->render_block_markup( 'pw/cta-bar', self::ATTRS );

		$this->assertHtmlHasSelector( $html, 'section.sp-cta-band > div.sp-cta-band__inner.sp-container > div.sp-cta-band__text > h2.sp-h2#pw-h-cta001 + p' );
		$this->assertHtmlHasSelector( $html, '.sp-cta-band__inner > .sp-cta-band__text + div.sp-btn-row.sp-cta-band__actions' );
		$this->assertHtmlHasSelector( $html, '.sp-cta-band__actions > a.sp-btn--phone[href="tel:+48600000000"]:first-child + a.sp-btn--email[href="mailto:kontakt@example.com"]:last-child' );
		$this->assertStringContainsString( 'Zapisz dziecko na zajęcia</h2>', $html );
		$this->assertStringContainsString( 'Pierwszy trening jest bezpłatny.</p>', $html );
		$this->assertStringContainsString( '+48 600 000 000</span>', $html );
		$this->assertStringContainsString( 'kontakt@example.com</span>', $html );
		$this->assertStringNotContainsString( 'sp-btn--primary', $html );
	}

	public function test_umow_pokaz_adds_the_primary_button_first(): void {
		$html = $this->render_block_markup( 'pw/cta-bar', self::ATTRS + array( 'umowPokaz' => true ) );

		$this->assertHtmlHasSelector( $html, '.sp-cta-band__actions > a.sp-btn--primary:first-child + a.sp-btn--phone + a.sp-btn--email' );
		$this->assertStringContainsString( 'Umów pierwszy trening</a>', $html );
	}

	public function test_auto_target_is_the_contact_anchor_on_a_page_with_the_contact_block(): void {
		$this->go_to(
			get_permalink(
				self::factory()->post->create(
					array(
						'post_type'    => 'page',
						'post_content' => '<!-- wp:pw/contact /-->',
					)
				)
			)
		);

		$html = $this->render_block_markup( 'pw/cta-bar', self::ATTRS + array( 'umowPokaz' => true ) );

		$this->assertHtmlHasSelector( $html, 'a.sp-btn--primary[href="#kontakt"]' );
	}

	public function test_auto_target_is_the_kontakt_page_elsewhere(): void {
		$this->go_to( get_permalink( self::factory()->post->create( array( 'post_type' => 'page' ) ) ) );

		$html = $this->render_block_markup( 'pw/cta-bar', self::ATTRS + array( 'umowPokaz' => true ) );

		$this->assertHtmlHasSelector( $html, sprintf( 'a.sp-btn--primary[href="%s"]', home_url( '/kontakt/#kontakt' ) ) );
	}

	public function test_custom_target_and_text(): void {
		$html = $this->render_block_markup(
			'pw/cta-bar',
			self::ATTRS + array(
				'umowPokaz' => true,
				'umowTekst' => 'Umów zajęcia w przedszkolu',
				'umowCel'   => 'https://example.com/zapisy/',
			)
		);

		$this->assertHtmlHasSelector( $html, 'a.sp-btn--primary[href="https://example.com/zapisy/"]' );
		$this->assertStringContainsString( 'Umów zajęcia w przedszkolu</a>', $html );
	}

	public function test_without_a_phone_the_phone_button_is_left_out(): void {
		$this->with_data( 'kontakt', array( 'email' => 'kontakt@example.com' ) );

		$html = $this->render_block_markup( 'pw/cta-bar', self::ATTRS );

		$this->assertHtmlHasSelector( $html, '.sp-cta-band__actions > a.sp-btn--email:only-child' );
		$this->assertStringNotContainsString( 'tel:', $html );
	}

	public function test_without_an_email_the_email_button_is_left_out(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 000 000' ) );

		$html = $this->render_block_markup( 'pw/cta-bar', self::ATTRS );

		$this->assertHtmlHasSelector( $html, '.sp-cta-band__actions > a.sp-btn--phone:only-child' );
		$this->assertStringNotContainsString( 'mailto:', $html );
	}

	public function test_without_phone_email_and_umow_renders_nothing(): void {
		$this->with_data( 'kontakt', array() );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/cta-bar', self::ATTRS ) ) );
	}

	public function test_without_phone_and_email_umow_alone_still_renders(): void {
		$this->with_data( 'kontakt', array() );

		$html = $this->render_block_markup( 'pw/cta-bar', self::ATTRS + array( 'umowPokaz' => true ) );

		$this->assertHtmlHasSelector( $html, '.sp-cta-band__actions > a.sp-btn--primary:only-child' );
	}

	/**
	 * The section points `aria-labelledby` at its H2, with the editor id and with the fallback id.
	 *
	 * @dataProvider heading_ids
	 *
	 * @param array<string, string> $attrs Block attributes.
	 * @param string                $id    Expected H2 id.
	 */
	public function test_section_is_labelled_by_its_h2( array $attrs, string $id ): void {
		$html = $this->render_block_markup( 'pw/cta-bar', $attrs );

		$this->assertHtmlHasSelector( $html, sprintf( 'section.sp-cta-band[aria-labelledby="%1$s"] h2#%1$s', $id ) );
		$this->assertSame( 1, substr_count( $html, '<h2' ) );
	}

	/**
	 * Attributes and the H2 id they produce.
	 *
	 * @return array<string, array{0: array<string, string>, 1: string}>
	 */
	public static function heading_ids(): array {
		return array(
			'editor id'   => array( self::ATTRS, 'pw-h-cta001' ),
			// md5( 'Grafik zajęć' ) starts with d01a1d (RenderHelpersTest).
			'fallback id' => array( array( 'tytul' => 'Grafik zajęć' ), 'pw-h-d01a1d' ),
		);
	}

	public function test_without_a_title_there_is_no_h2_and_no_label(): void {
		$html = $this->render_block_markup(
			'pw/cta-bar',
			array(
				'tytul' => '<strong> </strong>',
				'tekst' => '',
			)
		);

		$this->assertHtmlHasSelector( $html, 'section.sp-cta-band:not([aria-labelledby])' );
		$this->assertStringNotContainsString( '<h2', $html );
		$this->assertStringNotContainsString( 'sp-cta-band__text', $html );
	}

	public function test_attributes_and_data_are_escaped(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '600 000 000' . self::XSS,
				'email'   => 'kontakt@example.com',
			)
		);

		$html = $this->render_block_markup(
			'pw/cta-bar',
			array(
				'tytul'      => 'Tytuł ' . self::XSS,
				'tekst'      => self::XSS,
				'naglowekId' => self::XSS,
				'umowPokaz'  => true,
				'umowTekst'  => self::XSS,
				'umowCel'    => 'javascript:alert(1)',
			)
		);

		$this->assertNoUnescaped( $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
		$this->assertHtmlHasSelector( $html, 'section[aria-labelledby="script-alert-1-script-b-onclick-alert-1-x-b"] h2#script-alert-1-script-b-onclick-alert-1-x-b' );
	}

	public function test_editor_script_gets_phone_and_email_for_the_read_only_preview(): void {
		$this->with_data( 'kontakt', self::KONTAKT + array( 'nip' => '1234567890' ) );
		$handle = generate_block_asset_handle( 'pw/cta-bar', 'editorScript' );

		do_action( 'enqueue_block_editor_assets' );

		$inline = implode( '', (array) wp_scripts()->get_data( $handle, 'before' ) );
		$this->assertStringContainsString( 'window.pwCtaBar = {"telefon":"+48 600 000 000","email":"kontakt@example.com"};', $inline );
		$this->assertStringNotContainsString( '1234567890', $inline );
	}
}
