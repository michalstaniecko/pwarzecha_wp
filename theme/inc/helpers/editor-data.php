<?php
/**
 * Dane strony for the editor previews (`window.pwDaneStrony`): pw/cta-bar (#63) and pw/icon-tile
 * (#61) show the phone and e-mail buttons/links read-only, the option is not in REST.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints `window.pwDaneStrony = { telefon, email }` once, after `wp-blocks` – a dependency of
 * every block editor script, so the value exists before any block's edit runs.
 */
function pw_editor_dane_strony_script(): void {
	$kontakt = pw_kontakt();
	wp_add_inline_script(
		'wp-blocks',
		'window.pwDaneStrony = ' . wp_json_encode(
			array(
				'telefon' => $kontakt['telefon'],
				'email'   => $kontakt['email'],
			),
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
		) . ';'
	);
}
add_action( 'enqueue_block_editor_assets', 'pw_editor_dane_strony_script' );
