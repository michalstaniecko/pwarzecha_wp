<?php
/**
 * Check lists (#59): core/list styles `check-yes` / `check-no` become DS `.sp-checklist`
 * (DS bundle B:268–282) – the list stays a <ul>, every item gets a decorative mark
 * (Lucide `check` / `x`, aria-hidden). Used alone in post content and by pw/checklist-pair.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check list variant of a core/list from its class names.
 *
 * @param string $class_name Block `className` attribute.
 * @return string `yes` | `no` | '' (not a check list).
 */
function pw_checklist_variant( string $class_name ): string {
	if ( 1 === preg_match( '/(?:^|\s)is-style-check-(yes|no)(?:\s|$)/', $class_name, $match ) ) {
		return $match[1];
	}
	return '';
}

/**
 * Adds the DS classes and the item marks to a rendered core/list.
 *
 * @param string $html    Rendered list.
 * @param string $variant `yes` | `no`.
 */
function pw_checklist_markup( string $html, string $variant ): string {
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) { // The list element (ul or ol).
		$tags->add_class( 'sp-checklist' );
		$tags->add_class( 'sp-checklist--' . $variant );
	}
	$html = $tags->get_updated_html();

	$mark   = '<span class="sp-checklist__mark" aria-hidden="true">' . pw_icon( 'yes' === $variant ? 'check' : 'x' ) . '</span>';
	$tokens = preg_split( '/(<\/?(?:ul|ol|li)\b[^>]*>)/i', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $tokens ) {
		return $html;
	}

	$depth = 0;
	$out   = '';
	foreach ( $tokens as $token ) {
		$out .= $token;
		if ( 1 !== preg_match( '/^<(\/?)(ul|ol|li)\b/i', $token, $tag ) ) {
			continue;
		}
		if ( 'li' !== strtolower( $tag[2] ) ) {
			$depth += '/' === $tag[1] ? -1 : 1;
		} elseif ( '' === $tag[1] && 1 === $depth ) {
			$out .= $mark; // Only items of the styled list, not of nested lists.
		}
	}
	return $out;
}

/**
 * Columns of pw/checklist-pair: each check list with the heading in front of it, keyed by
 * variant, `no` first (independent of the inner block order). Empty lists are skipped.
 *
 * @param WP_Block_List|array<int, WP_Block> $inner_blocks Inner blocks of the pair.
 * @return array<string, string> Variant (`no`|`yes`) => rendered heading + list.
 */
function pw_checklist_pair_columns( iterable $inner_blocks ): array {
	$columns = array();
	$heading = '';
	foreach ( $inner_blocks as $inner ) {
		if ( 'core/heading' === $inner->name ) {
			$heading = $inner->render();
			continue;
		}
		if ( 'core/list' !== $inner->name ) {
			continue;
		}
		$variant = pw_checklist_variant( (string) ( $inner->attributes['className'] ?? '' ) );
		$list    = $inner->render();
		if ( '' !== $variant && ! isset( $columns[ $variant ] ) && '' !== trim( wp_strip_all_tags( $list ) ) ) {
			$columns[ $variant ] = $heading . $list;
		}
		$heading = '';
	}
	$ordered = array();
	foreach ( array( 'no', 'yes' ) as $variant ) {
		if ( isset( $columns[ $variant ] ) ) {
			$ordered[ $variant ] = $columns[ $variant ];
		}
	}
	return $ordered;
}

/**
 * `render_block_core/list`: DS checklist markup for the `check-yes` / `check-no` block styles.
 *
 * @param string               $html  Rendered list.
 * @param array<string, mixed> $block Parsed block.
 */
function pw_checklist_render_list( string $html, array $block ): string {
	$variant = pw_checklist_variant( (string) ( $block['attrs']['className'] ?? '' ) );
	return '' === $variant ? $html : pw_checklist_markup( $html, $variant );
}
add_filter( 'render_block_core/list', 'pw_checklist_render_list', 10, 2 );
