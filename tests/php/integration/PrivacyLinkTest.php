<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * „Polityka prywatności” in the footer legal bar (#85): a `core/paragraph` bound to the
 * `pw/strona` source, key `politykaPrywatnosci` – the part is a file and cannot hold the page ID.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use PW\Tests\BlockTestCase;

/**
 * Block Binding `pw/strona` → link to the privacy policy page.
 */
class PrivacyLinkTest extends BlockTestCase {

	private const PARAGRAPH = '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"pw/strona","args":{"key":"politykaPrywatnosci"}}}}} --><p>Polityka prywatności</p><!-- /wp:paragraph -->';

	/**
	 * Privacy policy page set in Settings → Privacy.
	 *
	 * @param string $status Post status.
	 */
	private function policy( string $status = 'publish' ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Polityka prywatności i cookies',
				'post_status' => $status,
			)
		);
		update_option( 'wp_page_for_privacy_policy', $id );
		return $id;
	}

	public function test_links_to_the_published_privacy_policy_page(): void {
		$id = $this->policy();

		$html = do_blocks( self::PARAGRAPH );

		$this->assertHtmlHasSelector( $html, 'p > a[href="' . get_permalink( $id ) . '"]' );
		$this->assertMatchesRegularExpression( '#<a [^>]*>Polityka prywatności</a>#', $html );
	}

	public function test_no_link_without_a_published_policy_page(): void {
		$this->policy( 'draft' );
		$this->assertStringNotContainsString( '<a', do_blocks( self::PARAGRAPH ) );

		delete_option( 'wp_page_for_privacy_policy' );
		$this->assertStringNotContainsString( '<a', do_blocks( self::PARAGRAPH ) );
	}

	public function test_unknown_key_keeps_the_paragraph_text(): void {
		$html = do_blocks( str_replace( 'politykaPrywatnosci', 'nieznany', self::PARAGRAPH ) );

		$this->assertMatchesRegularExpression( '#<p[^>]*>Polityka prywatności</p>#', $html );
	}
}
