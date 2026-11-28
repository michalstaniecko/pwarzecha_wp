<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Block pw/icon-tile: tile with an icon, H3, short text and 0–2 actions (#61).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class IconTileTest extends BlockTestCase {

	public function test_icon_title_and_text(): void {
		$html = $this->render_block_markup(
			'pw/icon-tile',
			array(
				'ikona' => 'gift',
				'tytul' => 'Pierwszy trening',
				'tekst' => 'Bezpłatny, bez zobowiązań.',
			)
		);

		$this->assertHtmlHasSelector( $html, 'article.sp-icon-tile > span.sp-icon-tile__icon:first-child > svg.sp-icon[aria-hidden="true"]' );
		$this->assertHtmlHasSelector( $html, 'article.sp-icon-tile > span.sp-icon-tile__icon + h3 + p' );
		$this->assertStringContainsString( '>Pierwszy trening</h3>', $html );
		$this->assertStringContainsString( '>Bezpłatny, bez zobowiązań.</p>', $html );
	}

	/**
	 * Attributes of a „Jak się zapisać?” tile with the given actions.
	 *
	 * @param array<int, array<string, string>> $akcje Actions.
	 * @return array<string, mixed>
	 */
	private static function tile( array $akcje ): array {
		return array(
			'ikona' => 'phone',
			'tytul' => 'Jak się zapisać?',
			'tekst' => 'Zadzwoń albo napisz.',
			'akcje' => $akcje,
		);
	}

	public function test_phone_and_email_actions_come_from_the_site_data(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '+48 600 100 200',
				'email'   => 'kontakt@example.com',
			)
		);

		$html = $this->render_block_markup(
			'pw/icon-tile',
			self::tile(
				array(
					array(
						'typ'   => 'telefon',
						'tekst' => 'wpisany numer',
						'url'   => 'tel:000',
					),
					array( 'typ' => 'email' ),
				)
			)
		);

		$this->assertHtmlHasSelector( $html, 'article.sp-icon-tile > p + p.sp-icon-tile__action:last-child > a.sp-link:first-child[href="tel:+48600100200"]' );
		$this->assertHtmlHasSelector( $html, 'p.sp-icon-tile__action > a.sp-link[href="tel:+48600100200"] + a.sp-link:last-child[href="mailto:kontakt@example.com"]' );
		$this->assertStringContainsString( '<span>+48 600 100 200</span>', $html, 'The number is the readable label' );
		$this->assertStringContainsString( '<span>kontakt@example.com</span>', $html, 'The address is the readable label' );
		$this->assertStringNotContainsString( 'wpisany numer', $html );
		$this->assertStringNotContainsString( 'tel:000', $html );
	}

	public function test_without_actions_there_is_no_action_paragraph(): void {
		$html = $this->render_block_markup( 'pw/icon-tile', self::tile( array() ) );

		$this->assertStringNotContainsString( 'sp-icon-tile__action', $html );
		$this->assertStringNotContainsString( '<a ', $html );
	}

	public function test_a_third_action_is_ignored(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '600 100 200',
				'email'   => 'kontakt@example.com',
			)
		);

		$html = $this->render_block_markup(
			'pw/icon-tile',
			self::tile(
				array(
					array( 'typ' => 'telefon' ),
					array( 'typ' => 'email' ),
					array(
						'typ'   => 'link',
						'tekst' => 'Trzecia akcja',
						'url'   => 'https://example.com/trzecia',
					),
				)
			)
		);

		$this->assertSame( 2, substr_count( $html, 'class="sp-link"' ) );
		$this->assertStringNotContainsString( 'Trzecia akcja', $html );
	}

	public function test_contact_actions_are_skipped_when_the_site_data_is_empty(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '',
				'email'   => '',
			)
		);

		$html = $this->render_block_markup(
			'pw/icon-tile',
			self::tile( array( array( 'typ' => 'telefon' ), array( 'typ' => 'email' ) ) )
		);

		$this->assertStringNotContainsString( 'sp-icon-tile__action', $html );
		$this->assertHtmlHasSelector( $html, 'article.sp-icon-tile > h3' );
	}

	public function test_link_action_uses_its_own_text_and_url(): void {
		$html = $this->render_block_markup(
			'pw/icon-tile',
			self::tile(
				array(
					array(
						'typ'   => 'link',
						'tekst' => 'Regulamin zajęć',
						'url'   => 'https://example.com/regulamin/',
					),
				)
			)
		);

		$this->assertHtmlHasSelector( $html, 'p.sp-icon-tile__action > a.sp-link[href="https://example.com/regulamin/"] > span + svg[aria-hidden="true"]' );
		$this->assertStringContainsString( '<span>Regulamin zajęć</span>', $html );
	}

	public function test_link_action_without_text_or_url_is_skipped(): void {
		$html = $this->render_block_markup(
			'pw/icon-tile',
			self::tile(
				array(
					array(
						'typ' => 'link',
						'url' => 'https://example.com/',
					),
					array(
						'typ'   => 'link',
						'tekst' => 'Bez adresu',
					),
				)
			)
		);

		$this->assertStringNotContainsString( 'sp-icon-tile__action', $html );
	}

	public function test_link_action_and_data_are_escaped(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '600 100 200',
				'email'   => 'kontakt@example.com' . self::XSS,
			)
		);

		$html = $this->render_block_markup(
			'pw/icon-tile',
			array(
				'tytul' => 'Tytuł ' . self::XSS,
				'tekst' => 'Tekst <strong>ważny</strong> ' . self::XSS,
				'akcje' => array(
					array(
						'typ'   => 'link',
						'tekst' => 'Link ' . self::XSS,
						'url'   => 'javascript:alert(1)',
					),
					array( 'typ' => 'email' ),
				),
			)
		);

		$this->assertNoUnescaped( $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
		$this->assertHtmlHasSelector( $html, 'p > strong', 'Inline formatting of the text survives' );
	}

	public function test_unknown_icon_renders_the_tile_without_the_icon_box(): void {
		$this->setExpectedIncorrectUsage( 'pw_icon' );

		$html = $this->render_block_markup(
			'pw/icon-tile',
			array(
				'ikona' => 'nie-ma-takiej',
				'tytul' => 'Bez ikony',
			)
		);

		$this->assertStringNotContainsString( 'sp-icon-tile__icon', $html );
		$this->assertHtmlHasSelector( $html, 'article.sp-icon-tile > h3:first-child' );
	}

	public function test_empty_title_renders_nothing(): void {
		$html = $this->render_block_markup(
			'pw/icon-tile',
			array(
				'tytul' => ' ',
				'tekst' => 'Tekst bez tytułu.',
			)
		);

		$this->assertSame( '', trim( $html ) );
	}

	public function test_editor_script_gets_phone_and_email_for_the_preview(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '+48 600 100 200',
				'email'   => 'kontakt@example.com',
				'nip'     => '1234567890',
			)
		);

		do_action( 'enqueue_block_editor_assets' );

		$handle = generate_block_asset_handle( 'pw/icon-tile', 'editorScript' );
		$inline = implode( "\n", (array) wp_scripts()->get_data( $handle, 'before' ) );
		$this->assertStringContainsString( 'window.pwIconTile = {"kontakt":{"telefon":"+48 600 100 200","email":"kontakt@example.com"}};', $inline );
	}
}
