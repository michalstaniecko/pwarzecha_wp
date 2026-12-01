<?php
/**
 * Server render of pw/cookie-settings (#76, #108): `<button hidden>` that reopens the CookieYes
 * preferences. CookieYes comes from GTM, so PHP cannot tell whether it loads: view.js reveals the
 * button once `window.revisitCkyConsent` exists. Without CookieYes the button stays hidden.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes
 */

$pw_tekst = trim( wp_strip_all_tags( (string) ( $attributes['tekst'] ?? '' ) ) );
if ( '' === $pw_tekst ) {
	$pw_tekst = __( 'Zmień ustawienia cookies', 'pw-theme' );
}

// No whitespace around the button: it sits inline in a sentence.
printf(
	'<button type="button" hidden %s>%s</button>',
	get_block_wrapper_attributes( array( 'class' => 'sp-cookie-settings ' . PW_COOKIEYES_REVISIT_CLASS ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes.
	esc_html( $pw_tekst )
);
