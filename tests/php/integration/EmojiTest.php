<?php
/**
 * Core's emoji loader is off on the front end: modern browsers render emoji natively, the
 * loader is an extra script, an inline style and a DNS prefetch to s.w.org on every page.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use WP_UnitTestCase;

/**
 * Emoji loader removal.
 */
class EmojiTest extends WP_UnitTestCase {

	public function test_front_head_prints_no_emoji_loader(): void {
		$this->go_to( home_url( '/' ) );

		ob_start();
		wp_head();
		$head = (string) ob_get_clean();

		$this->assertStringNotContainsString( 'wp-emoji', $head );
		$this->assertStringNotContainsString( '_wpemojiSettings', $head );
		$this->assertStringNotContainsString( 's.w.org/images/core/emoji', $head );
	}

	public function test_emoji_hooks_are_removed_from_the_front_end(): void {
		$this->assertFalse( has_action( 'wp_head', 'print_emoji_detection_script' ) );
		$this->assertFalse( has_action( 'wp_print_styles', 'print_emoji_styles' ) );
		$this->assertFalse( has_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' ) );
	}
}
