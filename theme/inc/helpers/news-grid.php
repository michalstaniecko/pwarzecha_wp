<?php
/**
 * Siatka Aktualności (#73): which posts pw/news-grid shows and where its footer links.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Modes of pw/news-grid: `najnowsze` (newest), `inne` (newest without the current post).
 */
const PW_NEWS_GRID_TRYBY = array( 'najnowsze', 'inne' );

/**
 * Newest published Aktualności.
 *
 * @param int $liczba     Number of posts (at least 1).
 * @param int $exclude_id Post left out (`inne` mode), 0 = none.
 * @return WP_Post[] Filtered by `pw/data/aktualnosci` ( $posts, $liczba, $exclude_id ).
 */
function pw_news_posts( int $liczba, int $exclude_id = 0 ): array {
	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => max( 1, $liczba ),
			'ignore_sticky_posts' => true,
			'post__not_in'        => $exclude_id > 0 ? array( $exclude_id ) : array(),
			'no_found_rows'       => true,
		)
	);
	$posts = (array) apply_filters( 'pw/data/aktualnosci', $query->posts, $liczba, $exclude_id );
	return array_values( array_filter( $posts, static fn( $post ): bool => $post instanceof WP_Post ) );
}

/**
 * URL of the Aktualności list (the posts page), '' when none is set.
 *
 * @return string Filtered by `pw/news/list_url`.
 */
function pw_news_list_url(): string {
	$page_id = (int) get_option( 'page_for_posts' );
	$url     = $page_id > 0 ? (string) get_permalink( $page_id ) : '';
	return (string) apply_filters( 'pw/news/list_url', $url );
}
