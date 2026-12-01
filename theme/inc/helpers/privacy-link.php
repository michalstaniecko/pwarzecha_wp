<?php
/**
 * Block Bindings source `pw/strona` (#85): links to pages that template parts must reach
 * without an ID (parts are files). Key `politykaPrywatnosci` → „Polityka prywatności” linking
 * the page from Settings → Privacy, '' while that page is not published (the paragraph is empty
 * and hidden by CSS). Bound to `core/paragraph` content, which core passes through wp_kses_post().
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the `pw/strona` source.
 */
function pw_strona_register_bindings(): void {
	register_block_bindings_source(
		'pw/strona',
		array(
			'label'              => __( 'Strony serwisu', 'pw-theme' ),
			'get_value_callback' => 'pw_strona_binding_value',
			'uses_context'       => array(),
		)
	);
}
add_action( 'init', 'pw_strona_register_bindings' );

/**
 * Value of a `pw/strona` binding.
 *
 * @param array<string, mixed> $source_args Binding args: `key`.
 * @return string|null Escaped link markup, '' without a published page; null for an unknown key.
 */
function pw_strona_binding_value( array $source_args ): ?string {
	if ( 'politykaPrywatnosci' !== ( $source_args['key'] ?? '' ) ) {
		return null;
	}
	$url = get_privacy_policy_url();
	return '' === $url ? '' : sprintf( '<a href="%s" rel="privacy-policy">%s</a>', esc_url( $url ), esc_html__( 'Polityka prywatności', 'pw-theme' ) );
}
