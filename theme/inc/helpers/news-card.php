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
 * Photo of the card: the featured image (`sp-photo--wide`, lazy, `srcset`), else the default
 * Aktualności photo – none until #87 delivers it, so the card goes without a photo.
 *
 * @param int $post_id Aktualność.
 * @return string Markup, filtered by `pw/news/thumbnail` ( $html, $post_id ); '' = no photo.
 */
function pw_news_thumbnail( int $post_id ): string {
	$html = pw_photo(
		(int) get_post_thumbnail_id( $post_id ),
		array(
			'ratio' => 'wide',
			'sizes' => '(min-width: 960px) 400px, (min-width: 640px) 50vw, 100vw',
		)
	);
	return (string) apply_filters( 'pw/news/thumbnail', $html, $post_id );
}
