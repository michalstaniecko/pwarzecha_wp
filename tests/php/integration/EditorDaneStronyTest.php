<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * One editor global with the Dane strony values the block previews show (pw/cta-bar #63,
 * pw/icon-tile #61): the option is not in REST, the editor never types these values.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use PW\Tests\BlockTestCase;

/**
 * `window.pwDaneStrony` (pw_editor_dane_strony_script()).
 */
class EditorDaneStronyTest extends BlockTestCase {

	/**
	 * Inline scripts printed after `wp-blocks`, the dependency of every block editor script.
	 */
	private function inline(): string {
		do_action( 'enqueue_block_editor_assets' );
		return implode( "\n", (array) wp_scripts()->get_data( 'wp-blocks', 'after' ) );
	}

	public function test_prints_phone_and_email_once_for_every_block_preview(): void {
		$this->with_data(
			'kontakt',
			array(
				'telefon' => '+48 600 100 200',
				'email'   => 'kontakt@example.com',
				'nip'     => '1234567890',
			)
		);

		$inline = $this->inline();

		$this->assertSame( 1, substr_count( $inline, 'window.pwDaneStrony = {"telefon":"+48 600 100 200","email":"kontakt@example.com"};' ) );
		$this->assertStringNotContainsString( '1234567890', $inline );
	}

	public function test_block_editor_scripts_load_after_the_global(): void {
		foreach ( array( 'pw/cta-bar', 'pw/icon-tile' ) as $name ) {
			$script = wp_scripts()->query( generate_block_asset_handle( $name, 'editorScript' ) );
			$this->assertInstanceOf( \_WP_Dependency::class, $script, $name );
			$this->assertContains( 'wp-blocks', $script->deps, $name );
		}
	}

	public function test_escapes_markup_in_the_values(): void {
		$this->with_data( 'kontakt', array( 'telefon' => '</script><script>alert(1)</script>' ) );

		$inline = $this->inline();

		$this->assertStringNotContainsString( '</script>', $inline );
		$this->assertStringContainsString( '\\u003C/script\\u003E', $inline );
	}
}
