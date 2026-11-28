<?php
/**
 * Opinie `pw/reviews` (#66, #8): which attachments render and the figure of one Opinia.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Visible Opinie before „Pokaż więcej”: default and range of the `widoczne` attribute.
 */
const PW_REVIEWS_VISIBLE = array(
	'default' => 6,
	'min'     => 1,
	'max'     => 12,
);

/**
 * Opinie that can render, in the order of the block attribute: existing image attachments with
 * an alt (the alt carries the Opinia's text – without it the screenshot is skipped, #8).
 *
 * @param array<mixed> $ids Attachment IDs (attribute `obrazy`).
 * @return list<int>
 */
function pw_reviews_ids( array $ids ): array {
	$out = array();
	foreach ( $ids as $id ) {
		$id = (int) $id;
		if ( $id <= 0 || ! wp_attachment_is_image( $id ) ) {
			continue;
		}
		if ( '' === trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
			continue;
		}
		$out[] = $id;
	}
	return $out;
}

/**
 * `widoczne` clamped to 1–12 (default 6).
 *
 * @param mixed $value Attribute value.
 */
function pw_reviews_visible( $value ): int {
	$value = is_numeric( $value ) ? (int) $value : PW_REVIEWS_VISIBLE['default'];
	return max( PW_REVIEWS_VISIBLE['min'], min( PW_REVIEWS_VISIBLE['max'], $value ) );
}

/**
 * Source icon from the attachment caption: „Google” → `brand-google`, „Facebook” → `brand-facebook`.
 *
 * @param string $caption Attachment caption.
 * @return string Icon name, '' for any other source.
 */
function pw_review_source_icon( string $caption ): string {
	if ( false !== stripos( $caption, 'google' ) ) {
		return 'brand-google';
	}
	if ( false !== stripos( $caption, 'facebook' ) ) {
		return 'brand-facebook';
	}
	return '';
}

/**
 * Figure of one Opinia: the screenshot in its own proportions (lazy, with dimensions, alt from
 * the attachment) and the caption with the source icon.
 *
 * @param int $id Attachment ID (from pw_reviews_ids()).
 * @return string Markup.
 */
function pw_review_figure( int $id ): string {
	$img = wp_get_attachment_image(
		$id,
		'medium_large',
		false,
		array(
			'loading'  => 'lazy',
			'decoding' => 'async',
			'sizes'    => '(min-width: 1240px) 380px, (min-width: 640px) 50vw, 100vw',
		)
	);

	$caption = trim( wp_strip_all_tags( (string) wp_get_attachment_caption( $id ) ) );
	$figcap  = '';
	if ( '' !== $caption ) {
		$icon   = pw_review_source_icon( $caption );
		$figcap = '<figcaption>' . ( '' !== $icon ? pw_icon( $icon ) : '' ) . '<span>' . esc_html( $caption ) . '</span></figcaption>';
	}
	return '<figure class="sp-review">' . $img . $figcap . '</figure>';
}
