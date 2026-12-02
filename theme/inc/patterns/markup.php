<?php
/**
 * Block markup serializers for pattern partials (#89): the comment delimiters and the HTML the
 * editor's save() emits, so an inserted pattern passes block validation. `pw/*` blocks save only
 * their inner blocks (ADR 0001), so they are delimiters around serialized inner blocks.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * A block as markup: self-closing without inner markup, wrapping it otherwise.
 *
 * @param string               $name  Block name (`pw/section`, `core/paragraph`).
 * @param array<string, mixed> $attrs Attributes (only non-defaults – the editor drops defaults).
 * @param string               $inner Serialized inner blocks / inner HTML.
 */
function pw_pattern_block( string $name, array $attrs = array(), string $inner = '' ): string {
	return get_comment_delimited_block_content( $name, $attrs, $inner );
}

/**
 * Text inside a paragraph or list item: escaped, or inline HTML (links, `<strong>`) through
 * wp_kses_post() for the seed texts (#93).
 *
 * @param string $text        Text.
 * @param bool   $inline_html Whether inline HTML is kept.
 */
function pw_pattern_text( string $text, bool $inline_html ): string {
	return $inline_html ? wp_kses_post( $text ) : esc_html( $text );
}

/**
 * `core/paragraph`; `$css_class` e.g. `is-style-badge-quiet` (age badge).
 *
 * @param string $text        Plain text (escaped here), or inline HTML with `$inline_html`.
 * @param string $css_class   Optional class name.
 * @param bool   $inline_html Keep inline HTML (wp_kses_post) instead of escaping it.
 */
function pw_pattern_paragraph( string $text, string $css_class = '', bool $inline_html = false ): string {
	$attrs = '' === $css_class ? array() : array( 'className' => $css_class );
	$open  = '' === $css_class ? '<p>' : '<p class="' . esc_attr( $css_class ) . '">';
	return pw_pattern_block( 'core/paragraph', $attrs, $open . pw_pattern_text( $text, $inline_html ) . '</p>' );
}

/**
 * `core/heading` level 3.
 *
 * @param string $text Plain text (escaped here).
 */
function pw_pattern_h3( string $text ): string {
	return pw_pattern_block( 'core/heading', array( 'level' => 3 ), '<h3 class="wp-block-heading">' . esc_html( $text ) . '</h3>' );
}

/**
 * `core/list` (unordered); `$style` = `check-yes` / `check-no` for the CheckList styles.
 *
 * @param array<int, string> $items       Plain-text items (escaped here), or inline HTML with `$inline_html`.
 * @param string             $style       Optional block style name.
 * @param bool               $inline_html Keep inline HTML (wp_kses_post) instead of escaping it.
 */
function pw_pattern_list( array $items, string $style = '', bool $inline_html = false ): string {
	$css_class = '' === $style ? '' : 'is-style-' . $style;
	$li        = '';
	foreach ( $items as $item ) {
		$li .= pw_pattern_block( 'core/list-item', array(), '<li>' . pw_pattern_text( $item, $inline_html ) . '</li>' );
	}
	return pw_pattern_block(
		'core/list',
		'' === $css_class ? array() : array( 'className' => $css_class ),
		'<ul class="' . esc_attr( trim( 'wp-block-list ' . $css_class ) ) . '">' . $li . '</ul>'
	);
}

/**
 * Empty `core/gallery` (the editor shows its „add images” state; no lightbox, no links).
 */
function pw_pattern_gallery(): string {
	return pw_pattern_block( 'core/gallery', array( 'linkTo' => 'none' ), '<figure class="wp-block-gallery has-nested-images columns-default is-cropped"></figure>' );
}

/**
 * `pw/section-heading` (nadtytuł, H2, lead, wyrównanie); empty values are left out.
 *
 * @param string               $tytul H2 text.
 * @param array<string, mixed> $attrs Other attributes (`nadtytul`, `lead`, `wyrownanie`).
 */
function pw_pattern_heading( string $tytul, array $attrs = array() ): string {
	return pw_pattern_block( 'pw/section-heading', array_filter( array( 'tytul' => $tytul ) + $attrs, static fn( $value ): bool => '' !== $value ) );
}

/**
 * `pw/section` around serialized inner blocks; `tlo` `base` and empty `kotwica` are defaults
 * and stay out of the delimiter.
 *
 * @param array{tlo?: string, kotwica?: string, szerokosc?: string} $attrs Section attributes.
 * @param string                                                    $inner Serialized inner blocks.
 */
function pw_pattern_section( array $attrs, string $inner ): string {
	$attrs = array_filter(
		$attrs,
		static fn( $value, string $key ): bool => '' !== $value && ! ( 'tlo' === $key && 'base' === $value ) && ! ( 'szerokosc' === $key && 'wide' === $value ),
		ARRAY_FILTER_USE_BOTH
	);
	return pw_pattern_block( 'pw/section', $attrs, $inner );
}
