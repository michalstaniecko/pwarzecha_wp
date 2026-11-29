<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Contact bar above the header pw/topbar (#77): phone, e-mail and the „free first training”
 * line from Dane strony.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/topbar.
 */
class TopbarTest extends BlockTestCase {

	private const FULL = array(
		'telefon'     => '+48 600 100 200',
		'email'       => 'zapisy@example.com',
		'topbarTekst' => 'Pierwszy trening bezpłatny',
	);

	public function test_renders_phone_email_and_free_line(): void {
		$this->with_data( 'kontakt', self::FULL );

		$html = $this->render_block_markup( 'pw/topbar' );

		$this->assertHtmlHasSelector( $html, 'div.sp-topbar > div.sp-topbar__inner.sp-container.sp-container--gutter > div.sp-topbar__contacts' );
		$this->assertHtmlHasSelector( $html, '.sp-topbar__contacts > a.sp-topbar__phone[href="tel:+48600100200"] > svg.sp-icon[aria-hidden="true"]' );
		$this->assertHtmlHasSelector( $html, '.sp-topbar__phone > span' );
		$this->assertStringContainsString( '>+48 600 100 200</span>', $html );
		$this->assertHtmlHasSelector( $html, '.sp-topbar__contacts > a.sp-topbar__email[href="mailto:zapisy@example.com"][aria-label="zapisy@example.com"] > svg.sp-icon[aria-hidden="true"]' );
		$this->assertStringContainsString( '<span class="sp-topbar__email-full">zapisy@example.com</span>', $html );
		$this->assertStringContainsString( '<span class="sp-topbar__email-short">zapisy@…</span>', $html );
		$this->assertHtmlHasSelector( $html, '.sp-topbar__inner > p.sp-topbar__free > svg.sp-icon[aria-hidden="true"]' );
		$this->assertStringContainsString( 'Pierwszy trening bezpłatny</span>', $html );
	}

	public function test_without_email_shows_only_the_phone(): void {
		$this->with_data( 'kontakt', array_diff_key( self::FULL, array( 'email' => '' ) ) );

		$html = $this->render_block_markup( 'pw/topbar' );

		$this->assertHtmlHasSelector( $html, 'a.sp-topbar__phone' );
		$this->assertStringNotContainsString( 'mailto:', $html );
		$this->assertStringNotContainsString( 'sp-topbar__email', $html );
	}

	public function test_without_phone_shows_only_the_email(): void {
		$this->with_data( 'kontakt', array_diff_key( self::FULL, array( 'telefon' => '' ) ) );

		$html = $this->render_block_markup( 'pw/topbar' );

		$this->assertHtmlHasSelector( $html, 'a.sp-topbar__email' );
		$this->assertStringNotContainsString( 'tel:', $html );
		$this->assertStringNotContainsString( 'sp-topbar__phone', $html );
	}

	public function test_empty_free_line_is_left_out(): void {
		$this->with_data( 'kontakt', array_merge( self::FULL, array( 'topbarTekst' => '' ) ) );

		$html = $this->render_block_markup( 'pw/topbar' );

		$this->assertHtmlHasSelector( $html, 'a.sp-topbar__phone' );
		$this->assertStringNotContainsString( 'sp-topbar__free', $html );
	}

	public function test_only_the_free_line_marks_the_bar_as_hidden_on_narrow_screens(): void {
		$this->with_data( 'kontakt', array( 'topbarTekst' => 'Pierwszy trening gratis' ) );

		$this->assertHtmlHasSelector( $this->render_block_markup( 'pw/topbar' ), 'div.sp-topbar.sp-topbar--free-only' );
	}

	public function test_a_bar_with_contacts_is_not_marked_free_only(): void {
		$this->with_data( 'kontakt', self::FULL );

		$this->assertStringNotContainsString( 'sp-topbar--free-only', $this->render_block_markup( 'pw/topbar' ) );
	}

	public function test_renders_nothing_without_any_data(): void {
		$this->with_data( 'kontakt', array( 'nazwaFirmy' => 'Samoobrona Przemek' ) );

		$this->assertSame( '', trim( $this->render_block_markup( 'pw/topbar' ) ) );
	}

	public function test_escapes_site_data(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon'     => '600 100 200' . self::XSS,
				'email'       => 'zapisy@example.com' . self::XSS,
				'topbarTekst' => 'Gratis' . self::XSS,
			)
		);

		$html = $this->render_block_markup( 'pw/topbar' );

		$this->assertNoUnescaped( $html );
		$this->assertStringContainsString( 'Gratis&quot;&#039;&gt;&lt;script&gt;', $html );
	}
}
