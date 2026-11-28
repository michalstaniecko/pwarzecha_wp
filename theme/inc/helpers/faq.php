<?php
/**
 * Block pw/faq (#67): marks which pw/faq-item renders as which question, so only the first rendered
 * question of a block with `pierwszeOtwarte` gets `open` (context `pw/faqFirstOpen`).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Attribute set on rendered pw/faq-item blocks: position among the block's rendered questions.
 */
const PW_FAQ_INDEX = 'pwFaqIndex';

/**
 * `render_block_data` of pw/faq: numbers the questions that render (PW\Schema\Faq_Collector::items()).
 *
 * @param mixed $parsed Parsed block.
 * @return mixed
 */
function pw_faq_mark_first( $parsed ) {
	if ( ! is_array( $parsed ) || 'pw/faq' !== ( $parsed['blockName'] ?? '' ) || ! is_array( $parsed['innerBlocks'] ?? null ) ) {
		return $parsed;
	}
	$position = 0;
	foreach ( array_keys( PW\Schema\Faq_Collector::items( $parsed ) ) as $index ) {
		$parsed['innerBlocks'][ $index ]['attrs'][ PW_FAQ_INDEX ] = $position++;
	}
	return $parsed;
}
add_filter( 'render_block_data', 'pw_faq_mark_first' );

/**
 * Adds the `FAQPage` piece to the theme's Yoast pieces (runs only while Yoast builds the graph,
 * so the class extending Yoast's can be loaded here).
 *
 * @param mixed $pieces Theme pieces.
 * @return mixed
 */
function pw_faq_schema_piece( $pieces ) {
	if ( ! is_array( $pieces ) ) {
		return $pieces;
	}
	require_once dirname( __DIR__ ) . '/schema/pieces/class-faq-page-piece.php';
	$pieces[] = new PW\Schema\Faq_Page_Piece();
	return $pieces;
}
add_filter( 'pw/schema/pieces', 'pw_faq_schema_piece' );
