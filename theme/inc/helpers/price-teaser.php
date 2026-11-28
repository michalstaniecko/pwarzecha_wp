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
	$page = $page_id > 0 ? get_post( $page_id ) : null;
	if ( ! $page instanceof WP_Post || 'page' !== $page->post_type || 'publish' !== $page->post_status ) {
		$page = get_page_by_path( 'cennik' );
	}
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/cennik/' );
}
