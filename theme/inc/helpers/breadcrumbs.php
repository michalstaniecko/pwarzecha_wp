<?php
/**
 * Okruszki pw/breadcrumbs (#79): the trail comes from Yoast SEO (the same links as its
 * `BreadcrumbList` schema), the markup is the DS one.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * DS markup of a trail: `nav[aria-label] > ol.sp-breadcrumbs > li`, every crumb but the last a
 * link, the last one `span[aria-current=page]`. The separator is CSS-generated, not in the text.
 * Crumbs without text are skipped; no crumbs → ''.
 *
 * @param array<int, array<string, mixed>> $links Crumbs `{ url?, text }` (Yoast's shape).
 */
function pw_breadcrumbs_html( array $links ): string {
	$crumbs = array();
	foreach ( $links as $link ) {
		$text = trim( (string) ( $link['text'] ?? '' ) );
		if ( '' !== $text ) {
			$crumbs[] = array(
				'url'  => trim( (string) ( $link['url'] ?? '' ) ),
				'text' => $text,
			);
		}
	}
	if ( array() === $crumbs ) {
		return '';
	}

	$last  = count( $crumbs ) - 1;
	$items = '';
	foreach ( $crumbs as $index => $crumb ) {
		if ( $index === $last ) {
			$item = '<span aria-current="page">' . esc_html( $crumb['text'] ) . '</span>';
		} elseif ( '' !== $crumb['url'] ) {
			$item = '<a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['text'] ) . '</a>';
		} else {
			$item = '<span>' . esc_html( $crumb['text'] ) . '</span>';
		}
		$items .= '<li>' . $item . '</li>';
	}

	return '<nav aria-label="' . esc_attr__( 'Okruszki', 'pw-theme' ) . '"><ol class="sp-breadcrumbs">' . $items . '</ol></nav>';
}

/**
 * Crumbs of the current request: Yoast's links of the current page; none on the front page or
 * without Yoast. The editor's server-side preview (Site Editor, no real page) gets a sample trail.
 * Filter `pw/data/breadcrumbs` (ADR 0007).
 *
 * @return array<int, array<string, mixed>>
 */
function pw_breadcrumbs_links(): array {
	if ( pw_contact_in_preview() ) {
		$links = array(
			array(
				'url'  => home_url( '/' ),
				'text' => __( 'Strona główna', 'pw-theme' ),
			),
			array(
				'url'  => '',
				'text' => __( 'Tytuł strony', 'pw-theme' ),
			),
		);
	} elseif ( ! function_exists( 'yoast_breadcrumb' ) || is_front_page() ) {
		$links = array();
	} else {
		$links = array_values( YoastSEO()->meta->for_current_page()->breadcrumbs );
	}

	/**
	 * Breadcrumb links `{ url?, text }` of the current request.
	 *
	 * @param array<int, array<string, mixed>> $links Links.
	 */
	return apply_filters( 'pw/data/breadcrumbs', $links );
}

/**
 * `wpseo_breadcrumb_links`: no „Strona 2” crumb on paginated archives (Aktualności page 2 has the
 * same trail as page 1). Yoast's page-number crumb is the only one with neither URL nor ID; the
 * trail and the `BreadcrumbList` schema both read this filter, so they stay the same.
 *
 * @param mixed $crumbs Yoast's crumbs.
 * @return mixed
 */
function pw_breadcrumbs_without_page_number( $crumbs ) {
	if ( ! is_array( $crumbs ) || ! is_paged() || array() === $crumbs ) {
		return $crumbs;
	}
	$last = end( $crumbs );
	if ( is_array( $last ) && empty( $last['url'] ) && empty( $last['id'] ) ) {
		array_pop( $crumbs );
	}
	return $crumbs;
}
add_filter( 'wpseo_breadcrumb_links', 'pw_breadcrumbs_without_page_number' );
