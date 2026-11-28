<?php
/**
 * Questions of the pw/faq blocks of a post (#67), for the accordion and the `FAQPage` node.
 *
 * Yoast builds the graph in `wp_head`, before the content renders, so the collector reads the
 * parsed post content (recursively, also synced patterns) instead of listening to renders.
 * Answers are rebuilt from the saved static markup of the inner blocks (core/paragraph,
 * core/list), without running render filters.
 *
 * @package PW
 */

namespace PW\Schema;

defined( 'ABSPATH' ) || exit;

/**
 * Pure readers of parsed pw/faq blocks.
 */
final class Faq_Collector {

	/**
	 * HTML allowed in a schema answer.
	 */
	private const ANSWER_HTML = array(
		'p'  => array(),
		'ul' => array(),
		'ol' => array(),
		'li' => array(),
		'a'  => array( 'href' => true ),
	);

	/**
	 * Nesting limit of synced patterns (guards against a pattern including itself).
	 */
	private const MAX_DEPTH = 5;

	/**
	 * Questions of a post that go into `FAQPage`: all pw/faq blocks with `schema` on, in order.
	 *
	 * @param int $post_id Post ID.
	 * @return array<int, array{pytanie: string, odpowiedz: string}>
	 */
	public static function for_post( int $post_id ): array {
		$content = (string) get_post_field( 'post_content', $post_id, 'raw' );
		return '' === $content ? array() : self::collect( parse_blocks( $content ) );
	}

	/**
	 * Questions of parsed blocks, recursively, following synced patterns (`core/block`).
	 *
	 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
	 * @param int                              $depth  Pattern nesting level.
	 * @return array<int, array{pytanie: string, odpowiedz: string}>
	 */
	public static function collect( array $blocks, int $depth = 0 ): array {
		$items = array();
		foreach ( $blocks as $block ) {
			$name = (string) ( $block['blockName'] ?? '' );
			if ( 'pw/faq' === $name ) {
				if ( false !== ( $block['attrs']['schema'] ?? true ) ) {
					$items = array_merge( $items, self::items( $block ) );
				}
				continue;
			}
			if ( 'core/block' === $name && $depth < self::MAX_DEPTH ) {
				$ref = (int) ( $block['attrs']['ref'] ?? 0 );
				if ( $ref > 0 && 'wp_block' === get_post_type( $ref ) && 'publish' === get_post_status( $ref ) ) {
					$items = array_merge( $items, self::collect( parse_blocks( (string) get_post_field( 'post_content', $ref, 'raw' ) ), $depth + 1 ) );
				}
				continue;
			}
			$inner = $block['innerBlocks'] ?? array();
			if ( is_array( $inner ) && array() !== $inner ) {
				$items = array_merge( $items, self::collect( $inner, $depth ) );
			}
		}
		return $items;
	}

	/**
	 * Questions of one pw/faq block that render: non-empty question and answer text.
	 * Keys are the positions of the pw/faq-item among the inner blocks.
	 *
	 * @param array<string, mixed> $faq Parsed pw/faq block.
	 * @return array<int, array{pytanie: string, odpowiedz: string}>
	 */
	public static function items( array $faq ): array {
		$items = array();
		foreach ( (array) ( $faq['innerBlocks'] ?? array() ) as $index => $item ) {
			if ( ! is_array( $item ) || 'pw/faq-item' !== ( $item['blockName'] ?? '' ) ) {
				continue;
			}
			$pytanie   = trim( html_entity_decode( wp_strip_all_tags( (string) ( $item['attrs']['pytanie'] ?? '' ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			$odpowiedz = trim( wp_kses( self::inner_html( $item ), self::ANSWER_HTML ) );
			if ( '' === $pytanie || '' === trim( wp_strip_all_tags( $odpowiedz ) ) ) {
				continue;
			}
			$items[ (int) $index ] = array(
				'pytanie'   => $pytanie,
				'odpowiedz' => $odpowiedz,
			);
		}
		return $items;
	}

	/**
	 * Saved markup of a block's inner blocks (static blocks only, no render filters).
	 *
	 * @param array<string, mixed> $block Parsed block.
	 */
	private static function inner_html( array $block ): string {
		$html = '';
		foreach ( (array) ( $block['innerBlocks'] ?? array() ) as $inner ) {
			if ( is_array( $inner ) ) {
				$html .= self::static_html( $inner );
			}
		}
		return $html;
	}

	/**
	 * Saved markup of a block: its inner content with the inner blocks in place.
	 *
	 * @param array<string, mixed> $block Parsed block.
	 */
	private static function static_html( array $block ): string {
		$html     = '';
		$children = array_values( (array) ( $block['innerBlocks'] ?? array() ) );
		$next     = 0;
		foreach ( (array) ( $block['innerContent'] ?? array() ) as $chunk ) {
			if ( is_string( $chunk ) ) {
				$html .= $chunk;
			} elseif ( isset( $children[ $next ] ) && is_array( $children[ $next ] ) ) {
				$html .= self::static_html( $children[ $next++ ] );
			}
		}
		return $html;
	}
}
