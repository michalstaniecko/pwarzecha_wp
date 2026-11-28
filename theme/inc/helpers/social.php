<?php
/**
 * Data of pw/social (#74): the social profiles of Dane strony in the block's fixed order.
 * Markup: src/blocks/social/render.php.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Services of pw/social in display order: Dane strony key => [ service name, icon ].
 */
const PW_SOCIAL_SERVICES = array(
	'facebook'  => array( 'Facebook', 'brand-facebook' ),
	'instagram' => array( 'Instagram', 'brand-instagram' ),
	'youtube'   => array( 'YouTube', 'brand-youtube' ),
	'tiktok'    => array( 'TikTok', 'brand-tiktok' ),
);

/**
 * Social links to render: services with an `https://` URL, in PW_SOCIAL_SERVICES order.
 *
 * Dane strony already rejects other URLs (#48); the check repeats it for filtered data.
 *
 * @param array<string, string> $kontakt pw_kontakt().
 * @return list<array{url: string, etykieta: string, ikona: string}>
 */
function pw_social_items( array $kontakt ): array {
	$items = array();
	foreach ( PW_SOCIAL_SERVICES as $key => list( $name, $icon ) ) {
		$url = (string) ( $kontakt[ $key ] ?? '' );
		if ( '' === esc_url_raw( $url, array( 'https' ) ) ) {
			continue;
		}
		$items[] = array(
			'url'      => $url,
			/* translators: %s: social network name, e.g. Facebook. */
			'etykieta' => sprintf( __( '%s (otwiera się w nowej karcie)', 'pw-theme' ), $name ),
			'ikona'    => $icon,
		);
	}
	return $items;
}

/**
 * Turns off the inspector control WordPress generates for `kontekst` (`supports.autoRegister`
 * marks every scalar attribute): its select shows the raw enum values. The editor script adds a
 * select with Polish labels instead (src/blocks/social/kontekst.js).
 *
 * @param array<string, mixed> $args       Block type arguments.
 * @param string               $block_type Block name.
 * @return array<string, mixed>
 */
function pw_social_without_generated_control( array $args, string $block_type ): array {
	if ( 'pw/social' === $block_type && isset( $args['attributes']['kontekst'] ) ) {
		unset( $args['attributes']['kontekst']['autoGenerateControl'] );
	}
	return $args;
}
add_filter( 'register_block_type_args', 'pw_social_without_generated_control', 6, 2 );
