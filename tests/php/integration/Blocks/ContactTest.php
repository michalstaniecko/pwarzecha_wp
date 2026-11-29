<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Block pw/contact: the main contact point, data only from Dane strony, target of `#kontakt` (#62).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class ContactTest extends BlockTestCase {

	private const KONTAKT = array(
		'telefon'         => '+48 600 100 200',
		'email'           => 'kontakt@example.com',
		'messenger'       => 'https://m.me/pwarzecha',
		'godzinyTelefonu' => 'pon.–pt. 9:00–17:00',
	);

	public function set_up(): void {
		parent::set_up();
		pw_contact_anchor_reset();
	}

	public function tear_down(): void {
		pw_contact_anchor_reset();
		parent::tear_down();
	}

	public function test_phone_email_and_messenger_in_this_order(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertHtmlHasSelector( $html, 'div.sp-contact > a.sp-contact__item.sp-contact__item--phone:first-child[href="tel:+48600100200"]' );
		$this->assertHtmlHasSelector( $html, 'a.sp-contact__item--phone + a.sp-contact__item[href="mailto:kontakt@example.com"]' );
		$this->assertHtmlHasSelector( $html, 'a[href^="mailto:"] + a.sp-contact__item:last-child[href="https://m.me/pwarzecha"]' );
		$this->assertHtmlHasSelector( $html, 'a.sp-contact__item > span.sp-contact__icon[aria-hidden="true"]:first-child > svg.sp-icon' );
		$this->assertHtmlHasSelector( $html, 'span.sp-contact__icon + span.sp-contact__text > span.sp-contact__label:first-child + span.sp-contact__value' );
		$this->assertStringContainsString( '<span class="sp-contact__label">Telefon</span><span class="sp-contact__value">+48 600 100 200</span>', $html );
		$this->assertStringContainsString( '<span class="sp-contact__label">E-mail</span><span class="sp-contact__value">kontakt@<wbr>example.com</span>', $html );
		$this->assertStringContainsString( '<span class="sp-contact__label">Messenger</span><span class="sp-contact__value">m.me/pwarzecha</span>', $html );
	}

	public function test_email_breaks_after_the_at_sign_and_keeps_its_href(): void {
		$this->with_data( 'kontakt', array( 'email' => 'zapisy.na.treningi@pwarzecha-sztuki-walki.pl' ) );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertHtmlHasSelector( $html, 'a.sp-contact__item[href="mailto:zapisy.na.treningi@pwarzecha-sztuki-walki.pl"] span.sp-contact__value > wbr' );
		$this->assertStringContainsString( '<span class="sp-contact__value">zapisy.na.treningi@<wbr>pwarzecha-sztuki-walki.pl</span>', $html );
		$this->assertSame( 1, substr_count( $html, '<wbr>' ) );
	}

	public function test_tel_link_is_normalised_from_the_displayed_number(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '600-100 200' ) );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertHtmlHasSelector( $html, 'a.sp-contact__item--phone[href="tel:+48600100200"]' );
		$this->assertStringContainsString( '<span class="sp-contact__value">600-100 200</span>', $html );
	}

	public function test_phone_hours_are_the_hint_of_the_phone_item(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertHtmlHasSelector( $html, 'a.sp-contact__item--phone span.sp-contact__value + span.sp-contact__hint:last-child' );
		$this->assertStringContainsString( '<span class="sp-contact__hint">pon.–pt. 9:00–17:00</span>', $html );
		$this->assertSame( 1, substr_count( $html, 'sp-contact__hint' ), 'Only the phone has a hint' );
	}

	public function test_empty_phone_hours_hide_the_hint(): void {
		$this->with_data( 'kontakt', array( 'godzinyTelefonu' => '' ) + self::KONTAKT );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertHtmlHasSelector( $html, 'a.sp-contact__item--phone' );
		$this->assertStringNotContainsString( 'sp-contact__hint', $html );
	}

	public function test_items_missing_in_the_site_data_are_hidden(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 100 200' ) );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertSame( 1, substr_count( $html, 'class="sp-contact__item' ) );
		$this->assertStringNotContainsString( 'mailto:', $html );
		$this->assertStringNotContainsString( 'm.me', $html );
	}

	public function test_without_a_phone_the_email_comes_first(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '' ) + self::KONTAKT );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertHtmlHasSelector( $html, 'div.sp-contact > a.sp-contact__item:first-child[href="mailto:kontakt@example.com"]' );
		$this->assertStringNotContainsString( 'sp-contact__item--phone', $html );
	}

	public function test_pokaz_messenger_false_hides_the_messenger_item(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->render_block_markup( 'pw/contact', array( 'pokazMessenger' => false ) );

		$this->assertSame( 2, substr_count( $html, 'class="sp-contact__item' ) );
		$this->assertStringNotContainsString( 'Messenger', $html );
	}

	public function test_a_messenger_url_outside_messenger_is_hidden(): void {
		$this->with_data( 'kontakt', array( 'messenger' => 'javascript:alert(1)//m.me/x' ) + self::KONTAKT );

		$html = $this->render_block_markup( 'pw/contact' );

		$this->assertSame( 2, substr_count( $html, 'class="sp-contact__item' ) );
		$this->assertStringNotContainsString( 'javascript', $html );
	}

	public function test_no_data_renders_nothing_on_the_front_end(): void {
		$this->with_data( 'kontakt', array() );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/contact' ) ) );
	}

	public function test_only_the_first_block_on_a_page_gets_the_kontakt_anchor(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = do_blocks( '<!-- wp:pw/contact /--><!-- wp:pw/contact {"pokazMessenger":false} /-->' );

		$this->assertSame( 2, substr_count( $html, 'sp-contact__item--phone' ), 'Both blocks render' );
		$this->assertSame( 1, substr_count( $html, 'id="kontakt"' ) );
		$this->assertHtmlHasSelector( $html, 'div#kontakt.sp-contact:first-child' );
	}

	public function test_a_section_anchored_kontakt_around_the_block_keeps_one_kontakt_id(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = do_blocks( '<!-- wp:pw/section {"kotwica":"kontakt"} --><!-- wp:pw/contact /--><!-- /wp:pw/section -->' );

		$this->assertSame( 1, substr_count( $html, 'id="kontakt"' ) );
		$this->assertHtmlHasSelector( $html, 'section#kontakt.sp-section div.sp-contact:not([id])' );
	}

	public function test_a_section_anchored_kontakt_after_the_block_drops_its_duplicate_id(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = do_blocks( '<!-- wp:pw/contact /--><!-- wp:pw/section {"kotwica":"kontakt"} --><!-- wp:paragraph --><p>Hej</p><!-- /wp:paragraph --><!-- /wp:pw/section -->' );

		$this->assertSame( 1, substr_count( $html, 'id="kontakt"' ) );
		$this->assertHtmlHasSelector( $html, 'div#kontakt.sp-contact' );
	}

	public function test_an_empty_block_does_not_claim_the_anchor(): void {
		$this->with_data( 'kontakt', array() );
		$this->render_block_markup( 'pw/contact' );
		$this->with_data( 'kontakt', self::KONTAKT );

		$this->assertHtmlHasSelector( $this->render_block_markup( 'pw/contact' ), 'div#kontakt.sp-contact' );
	}

	public function test_the_anchor_is_free_again_on_the_next_request(): void {
		$this->with_data( 'kontakt', self::KONTAKT );
		$this->render_block_markup( 'pw/contact' );

		do_action( 'wp', $GLOBALS['wp'] );

		$this->assertHtmlHasSelector( $this->render_block_markup( 'pw/contact' ), 'div#kontakt.sp-contact' );
	}

	public function test_contact_target_is_the_contact_page_when_the_block_renders_nothing(): void {
		$this->with_data( 'kontakt', array() );
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:pw/contact /-->',
			)
		);

		$this->assertSame( home_url( '/kontakt/#kontakt' ), pw_contact_target( $post_id ) );
	}

	public function test_contact_target_is_the_anchor_when_the_page_has_the_block(): void {
		$this->with_data( 'kontakt', self::KONTAKT );
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:pw/contact /-->',
			)
		);

		$this->assertSame( '#kontakt', pw_contact_target( $post_id ) );
	}

	public function test_site_data_is_escaped(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon'         => '600 100 200' . self::XSS,
				'godzinyTelefonu' => self::XSS,
				'email'           => 'kontakt@example.com',
				'messenger'       => 'https://m.me/x' . self::XSS,
			)
		);

		$this->assertNoUnescaped( $this->render_block_markup( 'pw/contact' ) );
	}

	/**
	 * Server-side preview of the block in the editor (`supports.autoRegister`).
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 */
	private function preview( array $attributes = array() ): string {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$request = new \WP_REST_Request( 'GET', '/wp/v2/block-renderer/pw/contact' );
		$request->set_param( 'context', 'edit' );
		$request->set_param( 'attributes', $attributes );
		$response = rest_do_request( $request );
		$this->assertSame( 200, $response->get_status(), (string) wp_json_encode( $response->get_data() ) );
		return (string) $response->get_data()['rendered'];
	}

	public function test_editor_preview_without_data_asks_to_fill_in_the_site_data(): void {
		$this->with_data( 'kontakt', array() );

		$html = $this->preview();

		$this->assertHtmlHasSelector( $html, 'p.sp-contact-empty' );
		$this->assertStringContainsString( 'uzupełnij Dane strony', $html );
	}

	public function test_editor_preview_with_data_is_the_front_end_markup(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->preview( array( 'pokazMessenger' => false ) );

		$this->assertSame( 2, substr_count( $html, 'class="sp-contact__item' ) );
		$this->assertStringNotContainsString( 'sp-contact-empty', $html );
	}

	public function test_other_rest_responses_do_not_get_the_editor_hint(): void {
		$this->with_data( 'kontakt', array() );
		$post_id = self::factory()->post->create( array( 'post_content' => '<!-- wp:pw/contact /-->' ) );

		$response = rest_do_request( new \WP_REST_Request( 'GET', '/wp/v2/posts/' . $post_id ) );

		$this->assertStringNotContainsString( 'Uzupełnij', (string) $response->get_data()['content']['rendered'] );
	}
}
