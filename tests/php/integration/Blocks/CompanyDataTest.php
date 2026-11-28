<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Block pw/company-data: company / data controller details from Dane strony (#75).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class CompanyDataTest extends BlockTestCase {

	private const KONTAKT = array(
		'nazwaFirmy'      => 'Szkoła Samoobrony P. Warzecha',
		'nip'             => '1234567890',
		'adresRejestrowy' => 'ul. Przykładowa 1',
		'email'           => 'kontakt@example.com',
		'telefon'         => '+48 600 100 200',
	);

	public function test_default_set_lists_all_fields_with_labels_in_order(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->render_block_markup( 'pw/company-data' );

		$this->assertHtmlHasSelector( $html, 'dl.sp-company.wp-block-pw-company-data' );
		$this->assertStringContainsString(
			'<dt>Nazwa:</dt><dd>Szkoła Samoobrony P. Warzecha</dd>'
				. '<dt>NIP:</dt><dd>123-456-78-90</dd>'
				. '<dt>Adres:</dt><dd>ul. Przykładowa 1</dd>'
				. '<dt>E-mail:</dt><dd><a href="mailto:kontakt@example.com">kontakt@example.com</a></dd>'
				. '<dt>Telefon:</dt><dd><a class="sp-nowrap" href="tel:+48600100200">+48 600 100 200</a></dd>',
			$html
		);
	}

	public function test_subset_in_the_chosen_order(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->render_block_markup( 'pw/company-data', array( 'pola' => array( 'email', 'nazwa', 'adres' ) ) );

		$this->assertStringContainsString(
			'<dt>E-mail:</dt><dd><a href="mailto:kontakt@example.com">kontakt@example.com</a></dd>'
				. '<dt>Nazwa:</dt><dd>Szkoła Samoobrony P. Warzecha</dd>'
				. '<dt>Adres:</dt><dd>ul. Przykładowa 1</dd></dl>',
			$html
		);
		$this->assertStringNotContainsString( 'NIP', $html );
		$this->assertStringNotContainsString( 'tel:', $html );
	}

	public function test_unknown_and_repeated_fields_are_ignored(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->render_block_markup( 'pw/company-data', array( 'pola' => array( 'nip', 'nip', 'messenger' ) ) );

		$this->assertSame( 1, substr_count( $html, '<dt>' ) );
		$this->assertStringContainsString( '<dt>NIP:</dt><dd>123-456-78-90</dd></dl>', $html );
	}

	public function test_empty_field_has_no_row(): void {
		$this->with_data( 'kontakt', array( 'adresRejestrowy' => '' ) + self::KONTAKT );

		$html = $this->render_block_markup( 'pw/company-data' );

		$this->assertStringNotContainsString( 'Adres', $html );
		$this->assertSame( 4, substr_count( $html, '<dt>' ) );
	}

	public function test_all_fields_empty_render_nothing(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '+48 600 100 200' ) );

		$this->assertSame( '', $this->render_block_markup( 'pw/company-data', array( 'pola' => array( 'nazwa', 'nip', 'adres', 'email' ) ) ) );
		$this->assertSame( '', $this->render_block_markup( 'pw/company-data', array( 'pola' => array() ) ) );
	}

	public function test_without_labels_renders_an_address_with_lines(): void {
		$this->with_data( 'kontakt', self::KONTAKT );

		$html = $this->render_block_markup(
			'pw/company-data',
			array(
				'pola'     => array( 'nazwa', 'adres', 'email' ),
				'etykiety' => false,
			)
		);

		$this->assertHtmlHasSelector( $html, 'address.sp-company.wp-block-pw-company-data' );
		$this->assertStringNotContainsString( '<dl', $html );
		$this->assertStringNotContainsString( 'Nazwa:', $html );
		$this->assertStringContainsString(
			'<span class="sp-company__line">Szkoła Samoobrony P. Warzecha</span>'
				. '<span class="sp-company__line">ul. Przykładowa 1</span>'
				. '<span class="sp-company__line"><a href="mailto:kontakt@example.com">kontakt@example.com</a></span></address>',
			$html
		);
	}

	public function test_multi_line_address_keeps_its_lines(): void {
		$this->with_data(
			'kontakt',
			array(
				'adresRejestrowy' => 'ul. Przykładowa 1

41-500 Chorzów ',
			)
		);

		$html = $this->render_block_markup( 'pw/company-data' );

		$this->assertStringContainsString( '<dt>Adres:</dt><dd>ul. Przykładowa 1<br>41-500 Chorzów</dd>', $html );
	}

	public function test_tel_link_is_normalised_and_mail_link_sanitised(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '600-100 200',
				'email'   => ' Biuro@Example.com ',
			)
		);

		$html = $this->render_block_markup( 'pw/company-data' );

		$this->assertStringContainsString( '<a class="sp-nowrap" href="tel:+48600100200">600-100 200</a>', $html );
		$this->assertStringContainsString( '<a href="mailto:Biuro@Example.com">Biuro@Example.com</a>', $html );
	}

	public function test_invalid_email_is_hidden(): void {
		$this->with_data( 'kontakt', array( 'email' => 'nie-adres' ) );

		$this->assertSame( '', $this->render_block_markup( 'pw/company-data' ) );
	}

	public function test_values_are_escaped(): void {
		$this->with_data(
			'kontakt',
			array(
				'nazwaFirmy'      => self::XSS,
				'adresRejestrowy' => self::XSS . '
' . self::XSS,
				'telefon'         => '600 100 200' . self::XSS,
			)
		);

		foreach ( array( true, false ) as $etykiety ) {
			$html = $this->render_block_markup( 'pw/company-data', array( 'etykiety' => $etykiety ) );

			$this->assertNotSame( '', $html );
			$this->assertNoUnescaped( $html );
			$this->assertStringContainsString( '&lt;script&gt;', $html );
		}
	}
}
