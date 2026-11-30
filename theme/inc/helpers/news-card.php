<?php
/**
 * Karta Aktualności (NewsCard, #73): the one card markup used by pw/news-card (in
 * `core/post-template`) and pw/news-grid („3 najnowsze”, „Inne Aktualności”).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Words of the automatic lead (more than 3 lines fit; CSS clamps the rest).
 */
const PW_NEWS_LEAD_WORDS = 30;

/**
 * Card markup: 16:9 photo, date, H3 with the title link, lead, „Czytaj dalej” with the
 * title hidden for screen readers (two links with different names).
 *
 * @param WP_Post $post Aktualność.
 * @return string Escaped markup.
 */
function pw_news_card( WP_Post $post ): string {
	$url   = (string) get_permalink( $post );
	$title = get_the_title( $post );

	return '<article class="sp-news">'
		. pw_news_thumbnail( $post->ID )
		. '<time class="sp-news__date" datetime="' . esc_attr( (string) get_the_date( 'Y-m-d', $post ) ) . '">'
		. pw_icon( 'calendar' ) . '<span>' . esc_html( (string) get_the_date( '', $post ) ) . '</span></time>'
		. '<h3 class="sp-news__title"><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></h3>'
		. pw_news_lead( $post )
		. pw_anchor( array( 'sp-link' ), $url )
		. esc_html__( 'Czytaj dalej', 'pw-theme' )
		. '<span class="sp-visually-hidden">: ' . esc_html( $title ) . '</span>'
		. pw_icon( 'arrow-right' ) . '</a>'
		. '</article>';
}

/**
 * Lead of the card: the manual excerpt, else the first words of the content (CSS clamps it
 * to 3 lines).
 *
 * @param WP_Post $post Aktualność.
 * @return string `<p class="sp-news__lead">`, '' when there is no text.
 */
function pw_news_lead( WP_Post $post ): string {
	$text = trim( $post->post_excerpt );
	if ( '' === $text ) {
		$text = wp_trim_words( excerpt_remove_blocks( strip_shortcodes( $post->post_content ) ), PW_NEWS_LEAD_WORDS );
	}
	return '' === $text ? '' : '<p class="sp-news__lead">' . esc_html( $text ) . '</p>';
}

/**
 * Default Aktualności photo (#87): file name stem in `assets/images/`, one file per width
 * (`<stem>-<w>x<h>.{jpg,webp}`), all 16:9. Temporary placeholder until the client delivers
 * the photo [ZL] – see assets/images/README.md.
 */
const PW_NEWS_DEFAULT_IMAGE = 'aktualnosc-domyslna';

/**
 * Widths of the default photo files, smallest first (the smallest JPEG is `src`).
 */
const PW_NEWS_DEFAULT_IMAGE_WIDTHS = array( 800, 1600 );

/**
 * `sizes` of the card photo (grid of 3 → 2 → 1 columns).
 */
const PW_NEWS_CARD_SIZES = '(min-width: 960px) 400px, (min-width: 640px) 50vw, 100vw';

/**
 * Photo of the card: the featured image, else the default Aktualności photo, both 16:9 in
 * `sp-photo sp-photo--wide` with `srcset`, `width`/`height` and lazy loading.
 *
 * @param int                  $post_id Aktualność.
 * @param string               $size    Attachment size of the featured image.
 * @param array<string, mixed> $attr    `<img>` attributes; `fetchpriority => high` drops lazy loading.
 * @return string Markup, filtered by `pw/news/thumbnail` ( $html, $post_id ).
 */
function pw_news_thumbnail( int $post_id, string $size = 'pw-wide', array $attr = array() ): string {
	$attr = pw_news_image_attr( $attr );
	$id   = (int) get_post_thumbnail_id( $post_id );
	$img  = $id > 0 ? wp_get_attachment_image( $id, $size, false, $attr ) : '';
	if ( '' === $img ) {
		$img = pw_news_default_image( $attr );
	}
	$html = '<div class="sp-photo sp-photo--wide">' . $img . '</div>';
	return (string) apply_filters( 'pw/news/thumbnail', $html, $post_id );
}

/**
 * Loading attributes of a news photo: lazy by default, eager with `fetchpriority => high` (LCP).
 *
 * @param array<string, mixed> $attr `<img>` attributes of the caller.
 * @return array<string, mixed>
 */
function pw_news_image_attr( array $attr ): array {
	$loading = 'high' === ( $attr['fetchpriority'] ?? '' )
		? array( 'loading' => 'eager' )
		: array(
			'loading'  => 'lazy',
			'decoding' => 'async',
		);
	return $attr + $loading + array( 'sizes' => PW_NEWS_CARD_SIZES );
}

/**
 * `<img>` of the default Aktualności photo: JPEG `src`, WebP `srcset`, empty `alt`
 * (decorative) unless the caller passes one.
 *
 * @param array<string, mixed> $attr Extra `<img>` attributes (`loading`, `sizes`, `class`, `style`…).
 * @return string Escaped markup.
 */
function pw_news_default_image( array $attr = array() ): string {
	$url    = static fn( int $w, string $ext ): string => get_theme_file_uri( sprintf( 'assets/images/%s-%dx%d.%s', PW_NEWS_DEFAULT_IMAGE, $w, intdiv( $w * 9, 16 ), $ext ) );
	$small  = PW_NEWS_DEFAULT_IMAGE_WIDTHS[0];
	$srcset = array();
	foreach ( PW_NEWS_DEFAULT_IMAGE_WIDTHS as $w ) {
		$srcset[] = $url( $w, 'webp' ) . ' ' . $w . 'w';
	}
	$attr = array(
		'src'    => $url( $small, 'jpg' ),
		'srcset' => implode( ', ', $srcset ),
		'width'  => $small,
		'height' => intdiv( $small * 9, 16 ),
	) + $attr + array( 'alt' => '' );

	$html = '<img';
	foreach ( $attr as $name => $value ) {
		$html .= ' ' . sanitize_key( (string) $name ) . '="' . ( 'src' === $name ? esc_url( (string) $value ) : esc_attr( (string) $value ) ) . '"';
	}
	return $html . '>';
}

/**
 * Whether core/post-featured-image is rendering right now (set and cleared around it), so the
 * default photo replaces only that block's empty thumbnail.
 *
 * @param bool|null $set New state; null reads it.
 */
function pw_news_in_featured_image_block( ?bool $set = null ): bool {
	static $inside = false;
	if ( null !== $set ) {
		$inside = $set;
	}
	return $inside;
}

add_filter(
	'pre_render_block',
	static function ( $pre, array $block ) {
		if ( 'core/post-featured-image' === ( $block['blockName'] ?? '' ) ) {
			pw_news_in_featured_image_block( true );
		}
		return $pre;
	},
	10,
	2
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
