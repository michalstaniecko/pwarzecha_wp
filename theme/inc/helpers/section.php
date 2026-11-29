<?php
/**
 * Pure helpers of the pw/section block (#55), kept out of render.php (included on every render).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Section backgrounds; the first one is the default.
 */
const PW_SECTION_TLA = array( 'base', 'light', 'navy' );

/**
 * Normalised attributes of a Sekcja: unknown `tlo` → `base`, unknown `szerokosc` → `wide`,
 * `kotwica` kept only when it is `[a-z0-9-]+` (otherwise '' = no `id`).
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return array{tlo: string, szerokosc: string, kotwica: string}
 */
function pw_section_attributes( array $attributes ): array {
	$tlo     = (string) ( $attributes['tlo'] ?? '' );
	$kotwica = (string) ( $attributes['kotwica'] ?? '' );
	return array(
		'tlo'       => in_array( $tlo, PW_SECTION_TLA, true ) ? $tlo : PW_SECTION_TLA[0],
		'szerokosc' => 'content' === ( $attributes['szerokosc'] ?? '' ) ? 'content' : 'wide',
		'kotwica'   => 1 === preg_match( '/^[a-z0-9-]+$/', $kotwica ) ? $kotwica : '',
	);
}

/**
 * Blocks whose H2 names the Sekcja (`aria-labelledby`): #56 section-heading, #70 price-teaser.
 */
const PW_SECTION_HEADING_BLOCKS = array( 'pw/section-heading', 'pw/price-teaser' );

/**
 * Id of the H2 that names the Sekcja: the first heading block (depth first, also nested)
 * with a non-empty `tytul`, id = pw_heading_id( tytul, naglowekId ) like the heading block.
 * Attribute defaults of a registered heading block apply (parsed blocks hold only non-defaults).
 *
 * @param array<int, array<string, mixed>> $inner_blocks `parsed_block['innerBlocks']`.
 * @return string Heading id, '' when the Sekcja has no heading.
 */
function pw_section_heading_id( array $inner_blocks ): string {
	foreach ( $inner_blocks as $inner ) {
		$name = (string) ( $inner['blockName'] ?? '' );
		if ( in_array( $name, PW_SECTION_HEADING_BLOCKS, true ) ) {
			$attrs = (array) ( $inner['attrs'] ?? array() );
			$type  = WP_Block_Type_Registry::get_instance()->get_registered( $name );
			foreach ( (array) ( $type->attributes ?? array() ) as $key => $schema ) {
				if ( ! array_key_exists( $key, $attrs ) && isset( $schema['default'] ) ) {
					$attrs[ $key ] = $schema['default'];
				}
			}
			$tytul = (string) ( $attrs['tytul'] ?? '' );
			if ( '' !== trim( wp_strip_all_tags( $tytul ) ) ) {
				return pw_heading_id( $tytul, (string) ( $attrs['naglowekId'] ?? '' ) );
			}
			continue;
		}
		$id = pw_section_heading_id( (array) ( $inner['innerBlocks'] ?? array() ) );
		if ( '' !== $id ) {
			return $id;
		}
	}
	return '';
}

/**
 * `render_block_data`: a Sekcja anchored `kontakt` claims the `#kontakt` anchor before its inner
 * blocks render, so a pw/contact inside it doesn't add a second `id="kontakt"` (#62). When the
 * anchor is already taken (an earlier pw/contact or Sekcja), the Sekcja drops its duplicate id.
 *
 * @param array<string, mixed> $parsed_block Parsed block.
 * @return array<string, mixed>
 */
function pw_section_claim_contact_anchor( array $parsed_block ): array {
	if ( 'pw/section' === ( $parsed_block['blockName'] ?? '' )
		&& 'kontakt' === ( $parsed_block['attrs']['kotwica'] ?? '' )
		&& ! pw_contact_anchor_claim() ) {
		$parsed_block['attrs']['kotwica'] = '';
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'pw_section_claim_contact_anchor' );
