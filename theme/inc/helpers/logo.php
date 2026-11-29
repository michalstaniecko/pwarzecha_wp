<?php
/**
 * Registration tweak of pw/logo (#77). Markup: src/blocks/logo/render.php.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turns off the inspector control WordPress generates for `rozmiar` (`supports.autoRegister`
 * marks every scalar attribute): its select shows the raw enum values. The editor script adds a
 * select with Polish labels instead (src/blocks/logo/rozmiar.js).
 *
 * @param array<string, mixed> $args       Block type arguments.
 * @param string               $block_type Block name.
 * @return array<string, mixed>
 */
function pw_logo_without_generated_control( array $args, string $block_type ): array {
	if ( 'pw/logo' === $block_type && isset( $args['attributes']['rozmiar'] ) ) {
		unset( $args['attributes']['rozmiar']['autoGenerateControl'] );
	}
	return $args;
}
add_filter( 'register_block_type_args', 'pw_logo_without_generated_control', 6, 2 );
