<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Footer column „Zapisy i kontakt” pw/footer-contact (#80): phone, e-mail and Messenger from Dane strony.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/footer-contact.
 */
class FooterContactTest extends BlockTestCase {

	private const FULL = array(
		'telefon'   => '+48 600 100 200',
		'email'     => 'zapisy@example.com',
		'messenger' => 'https://m.me/przemek',
	);

	public function test_renders_phone_and_email_enlarged_and_messenger(): void {
		$this->with_data( 'kontakt', self::FULL );

		$html = $this->render_block_markup( 'pw/footer-contact' );

		$this->assertHtmlHasSelector( $html, 'div.sp-footer__contact > h2.sp-footer__title' );
		$this->assertStringContainsString( 'Zapisy i kontakt</h2>', $html );
		$this->assertHtmlHasSelector( $html, '.sp-footer__contact li.sp-footer__row.sp-footer__row--big > a[href="tel:+48600100200"]' );
		$this->assertHtmlHasSelector( $html, '.sp-footer__row--big > a[href="mailto:zapisy@example.com"]' );
		$this->assertHtmlHasSelector( $html, 'li.sp-footer__row:not(.sp-footer__row--big) > a[href="https://m.me/przemek"]' );
		$this->assertStringContainsString( '>+48 600 100 200</a>', $html );
		$this->assertStringContainsString( '>Messenger</a>', $html );
		$this->assertSame( 3, substr_count( $html, 'class="sp-icon' ) );
		$this->assertHtmlHasSelector( $html, '.sp-footer__row > svg.sp-icon[aria-hidden="true"]' );
	}

	public function test_empty_fields_are_hidden(): void {
		$this->with_data( 'kontakt', array( 'email' => 'zapisy@example.com' ) );

		$html = $this->render_block_markup( 'pw/footer-contact' );

		$this->assertSame( 1, substr_count( $html, '<li' ) );
		$this->assertHtmlHasSelector( $html, '.sp-footer__row--big > a[href="mailto:zapisy@example.com"]' );
		$this->assertStringNotContainsString( 'tel:', $html );
		$this->assertStringNotContainsString( 'Messenger', $html );
	}

	public function test_renders_nothing_without_any_contact_data(): void {
		$this->with_data( 'kontakt', array( 'nazwaFirmy' => 'Samoobrona Przemek' ) );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/footer-contact' ) ) );
	}

	public function test_escapes_contact_data(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon'   => '600 100 200' . self::XSS,
				'email'     => 'zapisy@example.com',
				'messenger' => 'https://m.me/x' . self::XSS,
			)
		);

		$html = $this->render_block_markup( 'pw/footer-contact' );

		$this->assertNoUnescaped( $html );
		$this->assertStringContainsString( '600 100 200&quot;&#039;&gt;&lt;script&gt;', $html );
	}
}
