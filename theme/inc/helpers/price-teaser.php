<?php
/**
 * Teaser ceny (#70): URL of the Cennik page the block links to.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cennik URL: the chosen page (`linkStronaId`, saved by ID so a slug change keeps the link),
 * else the page at `/cennik/`, else `home_url( '/cennik/' )`.
 *
 * @param int $page_id `linkStronaId` attribute; 0 = not chosen.
 */
function pw_price_teaser_cennik_url( int $page_id ): string {
	$url = pw_page_url( $page_id );
	if ( '' === $url ) {
		$cennik = get_page_by_path( 'cennik' );
		$url    = $cennik instanceof WP_Post ? pw_page_url( $cennik->ID ) : '';
	}
	return '' !== $url ? $url : home_url( '/cennik/' );
}
