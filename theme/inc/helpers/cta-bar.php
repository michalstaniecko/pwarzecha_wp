<?php
/**
 * Editor data of pw/cta-bar (#63): the phone and e-mail of Dane strony for the read-only button
 * preview (the option is not in REST). Front markup: src/blocks/cta-bar/render.php.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints `window.pwCtaBar = { telefon, email }` before the block's editor script.
 */
function pw_cta_bar_editor_data(): void {
	$kontakt = pw_kontakt();
	wp_add_inline_script(
		generate_block_asset_handle( 'pw/cta-bar', 'editorScript' ),
		'window.pwCtaBar = ' . wp_json_encode(
			array(
				'telefon' => $kontakt['telefon'],
				'email'   => $kontakt['email'],
			),
			JSON_UNESCAPED_UNICODE
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'pw_cta_bar_editor_data' );
