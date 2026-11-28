<?php
/**
 * Server render of pw/cookie-settings (#76): `<button>` that reopens the CookieYes preferences.
 * The CookieYes front script handles the click (PW_COOKIEYES_REVISIT_CLASS, inc/helpers/
 * cookie-settings.php); no theme JS. Without CookieYes → nothing.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes
 */

if ( ! pw_cookieyes_active() ) {
	return;
}

$pw_tekst = trim( wp_strip_all_tags( (string) ( $attributes['tekst'] ?? '' ) ) );
if ( '' === $pw_tekst ) {
	$pw_tekst = __( 'Zmień ustawienia cookies', 'pw-theme' );
}

// No whitespace around the button: it sits inline in a sentence.
printf(
	'<button type="button" %s>%s</button>',
	get_block_wrapper_attributes( array( 'class' => 'sp-cookie-settings ' . PW_COOKIEYES_REVISIT_CLASS ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes.
	esc_html( $pw_tekst )
);
