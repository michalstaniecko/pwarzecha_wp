<?php
/**
 * Aktualności templates (#86): page size of the list (`home.html`) and the post's featured
 * image as the LCP in `single.html`.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Posts on one page of the Aktualności list (3×3 NewsCards).
 */
const PW_NEWS_PER_PAGE = 9;

/**
 * `pre_get_posts`: the main query of the Aktualności list (`is_home()`) takes 9 posts per page;
 * other queries keep `posts_per_page`.
 *
 * @param WP_Query $query Query.
 */
function pw_news_list_per_page( WP_Query $query ): void {
	if ( ! is_admin() && $query->is_main_query() && $query->is_home() ) {
		$query->set( 'posts_per_page', PW_NEWS_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'pw_news_list_per_page' );

/**
 * `wp_get_attachment_image_attributes`: the featured image of the post in single.html
 * (core/post-featured-image) is the LCP – no lazy loading, `fetchpriority="high"`. Other images
 * (NewsCards of „Inne Aktualności”, content) keep their loading. A post without a photo gets
 * the default one from pw_news_default_post_thumbnail_html() (#87), already eager.
 *
 * @param array<string, mixed> $attr       `<img>` attributes.
 * @param WP_Post              $attachment Attachment.
 * @return array<string, mixed>
 */
function pw_news_featured_image_lcp( array $attr, WP_Post $attachment ): array {
	if ( ! pw_news_in_featured_image_block() || ! is_singular( 'post' )
		|| (int) get_post_thumbnail_id( get_queried_object_id() ) !== $attachment->ID ) {
		return $attr;
	}
	unset( $attr['loading'] );
	$attr['fetchpriority'] = 'high';
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'pw_news_featured_image_lcp', 10, 2 );
