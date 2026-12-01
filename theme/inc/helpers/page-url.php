<?php
/**
 * Pages and menus chosen in block attributes by ID: only public posts resolve.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Slugs of the 6 Strony oferty in site-map order (#30): CHO, KAT, 1:1 dorośli, 1:1 dzieci,
 * przedszkola, szkoły. Slugs are working names – the Zleceniodawca may rename them (#29).
 */
const PW_OFFER_PAGE_SLUGS = array(
	'samoobrona-dla-dzieci-i-mlodziezy-chorzow',
	'samoobrona-dla-dzieci-i-mlodziezy-katowice',
	'treningi-indywidualne-dla-doroslych',
	'treningi-indywidualne-dla-dzieci',
	'zajecia-w-przedszkolach',
	'zajecia-z-samoobrony-dla-dzieci',
);

/**
 * Whether a post chosen in a block may be linked or rendered: published. Filter
 * `pw/post_is_public` ( $is_public, $post ) – the styleguide uses it for its private fixtures.
 *
 * @param WP_Post $post Post.
 */
function pw_post_is_public( WP_Post $post ): bool {
	return (bool) apply_filters( 'pw/post_is_public', 'publish' === $post->post_status, $post );
}

/**
 * Permalink of a public page (block attributes `stronaId`, `linkStronaId`, `kontaktStronaId`),
 * '' for anything else (no page, another post type, draft, private, trashed).
 *
 * @param int $page_id Page ID.
 * @return string URL (not escaped) or ''.
 */
function pw_page_url( int $page_id ): string {
	$page = $page_id > 0 ? get_post( $page_id ) : null;
	if ( ! $page instanceof WP_Post || 'page' !== $page->post_type || ! pw_post_is_public( $page ) ) {
		return '';
	}
	return (string) get_permalink( $page );
}

/**
 * ID of the public page at a path (`trener`, `/trener/`, `rodzic/dziecko`), 0 when there is
 * none or it is not public (see pw_post_is_public()).
 *
 * @param string $path Page path, slashes around are ignored.
 */
function pw_page_id_by_path( string $path ): int {
	$path = trim( $path, '/' );
	$page = '' === $path ? null : get_page_by_path( $path, OBJECT, 'page' );
	return $page instanceof WP_Post && pw_post_is_public( $page ) ? $page->ID : 0;
}
