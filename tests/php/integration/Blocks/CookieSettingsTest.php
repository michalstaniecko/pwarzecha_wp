<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * „Zmień ustawienia cookies” pw/cookie-settings (#76, #108): a button that reopens the CookieYes
 * preferences. CookieYes comes from GTM, so PHP cannot know whether it loads: the button is always
 * rendered hidden and the view script reveals it once `window.revisitCkyConsent` appears.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Server render of pw/cookie-settings.
 */
class CookieSettingsTest extends BlockTestCase {

	public function test_renders_a_hidden_button_that_reopens_the_cookieyes_preferences(): void {
		$html = $this->render_block_markup( 'pw/cookie-settings' );

		$this->assertHtmlHasSelector( $html, 'button[type="button"][hidden].wp-block-pw-cookie-settings.sp-cookie-settings.cky-banner-element' );
		$this->assertStringContainsString( '>Zmień ustawienia cookies</button>', $html );
		$this->assertSame( trim( $html ), $html, 'Inline in a sentence: no whitespace around the button.' );
	}

	public function test_renders_without_the_cookieyes_plugin(): void {
		$this->assertFalse( defined( 'CLI_VERSION' ), 'The cookie-law-info plugin is not installed (#108).' );

		$this->assertHtmlHasSelector( $this->render_block_markup( 'pw/cookie-settings' ), 'button[hidden]' );
	}

	public function test_renders_the_custom_label_escaped(): void {
		$html = $this->render_block_markup( 'pw/cookie-settings', array( 'tekst' => 'Ustawienia cookies' . self::XSS ) );

		$this->assertNoUnescaped( $html );
		$this->assertStringContainsString( '>Ustawienia cookies&quot;', $html );
	}

	public function test_empty_label_falls_back_to_the_default_so_the_button_has_a_name(): void {
		$html = $this->render_block_markup( 'pw/cookie-settings', array( 'tekst' => '  ' ) );

		$this->assertStringContainsString( '>Zmień ustawienia cookies</button>', $html );
	}
}
