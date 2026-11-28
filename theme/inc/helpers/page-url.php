<?php
/**
 * Pages and menus chosen in block attributes by ID: only public posts resolve.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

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
