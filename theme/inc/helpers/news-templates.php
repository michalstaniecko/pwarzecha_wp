<?php
/**
 * Aktualności templates (#86): page size of the list (`home.html`) and the post's featured
 * image as the LCP in `single.html`. Sole owner of the „inside core/post-featured-image” state
 * (#87): the default photo and `fetchpriority="high"` apply only while that block renders.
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

/**
 * Whether core/post-featured-image is rendering right now – the only state that scopes the
 * default photo and the LCP attributes to that block. Read-only outside this file; the hooks
 * below own it:
 * - `render_block_data` turns it on – it runs only when the block really renders, so a block cut
 *   short by `pre_render_block` (cache, another plugin) never sets it;
 * - `render_block_core/post-featured-image` turns it off after the block;
 * - `pre_render_block` of any other block turns it off too (the block has no inner blocks), so
 *   no stale state survives past the block even if its render bails out.
 *
 * @param bool|null $set New state (hooks of this file only); null reads it.
 */
function pw_news_in_featured_image_block( ?bool $set = null ): bool {
	static $inside = false;
	if ( null !== $set ) {
		$inside = $set;
	}
	return $inside;
}

add_filter(
	'render_block_data',
	static function ( array $block ): array {
		pw_news_in_featured_image_block( 'core/post-featured-image' === ( $block['blockName'] ?? '' ) );
		return $block;
	},
	PHP_INT_MAX
);

add_filter(
	'pre_render_block',
	static function ( $pre ) {
		pw_news_in_featured_image_block( false );
		return $pre;
	}
);

add_filter(
	'render_block_core/post-featured-image',
	static function ( $content ) {
		pw_news_in_featured_image_block( false );
		return $content;
	}
);

/**
 * `post_thumbnail_html` (#87): a post without a featured image gets the default Aktualności
 * photo in core/post-featured-image (single.html header) – eager, `fetchpriority="high"` (LCP).
 * Other post types and other callers of get_the_post_thumbnail() are left alone.
 *
 * @param string       $html    Thumbnail markup ('' when there is none).
 * @param int          $post_id Post.
 * @param int          $thumbnail_id Attachment ID, 0 when none.
 * @param string|int[] $size    Requested size.
 * @param mixed        $attr    `<img>` attributes of the block (style, class).
 */
function pw_news_default_post_thumbnail_html( $html, $post_id, $thumbnail_id, $size, $attr ): string {
	if ( '' !== (string) $html || ! pw_news_in_featured_image_block() || 'post' !== get_post_type( (int) $post_id ) ) {
		return (string) $html;
	}
	$attr = is_array( $attr ) ? $attr : array();
	unset( $attr['loading'], $attr['decoding'] );
	return pw_news_default_image(
		$attr + array(
			'fetchpriority' => 'high',
			'loading'       => 'eager',
			'sizes'         => '(min-width: 1200px) 1200px, 100vw',
		)
	);
}
add_filter( 'post_thumbnail_html', 'pw_news_default_post_thumbnail_html', 10, 5 );
