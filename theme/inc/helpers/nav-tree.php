<?php
/**
 * Menu tree of a `wp_navigation` post (ADR 0014): one parser for pw/site-nav (#78) and
 * pw/menu-list (#80).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Menu item types read from the menu; everything else (page list, home link…) is skipped.
 */
const PW_NAV_LINK    = 'core/navigation-link';
const PW_NAV_SUBMENU = 'core/navigation-submenu';

/**
 * Menu items from the parsed blocks of a `wp_navigation` post, two levels deep.
 *
 * An item is a link (`children` empty) or a group (`core/navigation-submenu` with links; its
 * label is not a link when the submenu has no URL – ADR 0014). Deeper levels are ignored,
 * nameless items and empty label-only groups are dropped. `current` marks the link to the
 * current page and a group holding it.
 *
 * @param array<int, array<string, mixed>> $blocks      parse_blocks() of the menu.
 * @param string                           $current_url Absolute URL of the current page.
 * @return list<array{label: string, url: string, description: string, current: bool, children: list<array{label: string, url: string, description: string, current: bool, children: array{}}>}>
 */
function pw_nav_tree( array $blocks, string $current_url ): array {
	$items = array();
	foreach ( $blocks as $block ) {
		$item = pw_nav_item( $block, $current_url, true );
		if ( null !== $item ) {
			$items[] = $item;
		}
	}
	return $items;
}

/**
 * One menu item, null when it is not shown.
 *
 * @param array<string, mixed> $block       Parsed block.
 * @param string               $current_url Absolute URL of the current page.
 * @param bool                 $top         Whether children are read (first level only).
 * @return array{label: string, url: string, description: string, current: bool, children: list<array<string, mixed>>}|null
 */
function pw_nav_item( array $block, string $current_url, bool $top ): ?array {
	$name = $block['blockName'] ?? null;
	if ( PW_NAV_LINK !== $name && PW_NAV_SUBMENU !== $name ) {
		return null;
	}
	$attrs = (array) ( $block['attrs'] ?? array() );
	$label = trim( html_entity_decode( wp_strip_all_tags( (string) ( $attrs['label'] ?? '' ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	$url   = pw_nav_link_url( $attrs );
	if ( '' === $label ) {
		return null;
	}

	$children = array();
	if ( $top && PW_NAV_SUBMENU === $name ) {
		foreach ( (array) ( $block['innerBlocks'] ?? array() ) as $inner ) {
			$child = is_array( $inner ) ? pw_nav_item( $inner, $current_url, false ) : null;
			if ( null !== $child ) {
				$children[] = $child;
			}
		}
	}
	if ( array() === $children && '' === $url ) {
		return null;
	}

	return array(
		'label'       => $label,
		'url'         => $url,
		'description' => trim( (string) ( $attrs['description'] ?? '' ) ),
		'current'     => pw_nav_is_current( $url, $current_url ) || in_array( true, array_column( $children, 'current' ), true ),
		'children'    => $children,
	);
}

/**
 * URL of a menu item. A link to a post chosen from the list (`kind: post-type` with `id`, e.g.
 * the seeded menus, #93) follows its post: the current permalink (a changed slug or host does not
 * break it), '' when the post is no longer published – the link is then skipped, as in core.
 * Other links use the stored `url`.
 *
 * @param array<string, mixed> $attrs Block attributes.
 */
function pw_nav_link_url( array $attrs ): string {
	$id = (int) ( $attrs['id'] ?? 0 );
	if ( 'post-type' === ( $attrs['kind'] ?? '' ) && $id > 0 ) {
		return 'publish' === get_post_status( $id ) ? (string) get_permalink( $id ) : '';
	}
	return trim( (string) ( $attrs['url'] ?? '' ) );
}

/**
 * Whether a menu URL points to the current page: same path (trailing slash and host case
 * ignored; a relative URL matches by path) and the link's query args present on the page (extra
 * args such as `utm_*` ignored). Links with a fragment (`#`, `/#kontakt`) point to a
 * place, not a page, and are never current.
 *
 * @param string $url         Menu URL.
 * @param string $current_url Absolute URL of the current page.
 */
function pw_nav_is_current( string $url, string $current_url ): bool {
	if ( '' === $url || str_contains( $url, '#' ) ) {
		return false;
	}
	$link = wp_parse_url( $url );
	$page = wp_parse_url( $current_url );
	if ( ! is_array( $link ) || ! is_array( $page ) ) {
		return false;
	}
	if ( isset( $link['host'] ) && strtolower( $link['host'] ) !== strtolower( $page['host'] ?? '' ) ) {
		return false;
	}
	if ( rtrim( $link['path'] ?? '', '/' ) !== rtrim( $page['path'] ?? '', '/' ) ) {
		return false;
	}
	parse_str( $link['query'] ?? '', $link_query );
	parse_str( $page['query'] ?? '', $page_query );
	return array_intersect_assoc( $link_query, $page_query ) === $link_query;
}

/**
 * Parsed blocks of a public (pw_post_is_public()) `wp_navigation` post; [] for any other post or ID.
 *
 * @param int $menu_ref Post ID (block attribute `menuRef`).
 * @return array<int, array<string, mixed>>
 */
function pw_nav_menu_blocks( int $menu_ref ): array {
	$post = $menu_ref > 0 ? get_post( $menu_ref ) : null;
	if ( ! $post instanceof WP_Post || 'wp_navigation' !== $post->post_type || ! pw_post_is_public( $post ) ) {
		return array();
	}
	return parse_blocks( $post->post_content );
}

/**
 * ID of the menu a block shows: `menuRef` (chosen in the editor) wins; otherwise the
 * `wp_navigation` post with the slug `menuSlug` – template parts are files and cannot hold post
 * IDs, so they name the seeded menus by slug (#85). 0 when neither resolves.
 *
 * @param int    $menu_ref  Block attribute `menuRef`.
 * @param string $menu_slug Block attribute `menuSlug` (`post_name`).
 */
function pw_nav_menu_id( int $menu_ref, string $menu_slug ): int {
	if ( $menu_ref > 0 || '' === $menu_slug ) {
		return max( 0, $menu_ref );
	}
	$ids = get_posts(
		array(
			'post_type'              => 'wp_navigation',
			'post_status'            => 'publish',
			'name'                   => $menu_slug,
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
	return (int) ( $ids[0] ?? 0 );
}

/**
 * Absolute URL of the requested page (the `$current_url` of pw_nav_tree()).
 */
function pw_nav_current_url(): string {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return set_url_scheme( 'http://' . wp_parse_url( home_url(), PHP_URL_HOST ) . $uri );
}
