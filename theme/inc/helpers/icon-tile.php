<?php
/**
 * Actions of pw/icon-tile (#61): at most 2, phone and e-mail from Dane strony (pw_kontakt()).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Maximum number of actions of a tile (the editor repeater has the same limit).
 */
const PW_ICON_TILE_MAX_ACTIONS = 2;

/**
 * Links of the tile actions: only the first PW_ICON_TILE_MAX_ACTIONS entries count.
 *
 * `telefon` / `email` take the text and the href from pw_kontakt() (typed `tekst`/`url` are
 * ignored) and are skipped when the field is empty; `link` needs both `tekst` and `url`.
 *
 * @param array<mixed> $akcje `akcje` attribute: `{typ, tekst?, url?}`.
 * @return array<int, array{text: string, href: string}> Unescaped text and href.
 */
function pw_icon_tile_links( array $akcje ): array {
	$links   = array();
	$kontakt = pw_kontakt();
	foreach ( array_slice( array_values( $akcje ), 0, PW_ICON_TILE_MAX_ACTIONS ) as $akcja ) {
		if ( ! is_array( $akcja ) ) {
			continue;
		}
		$typ = (string) ( $akcja['typ'] ?? '' );
		if ( 'telefon' === $typ ) {
			$text = trim( $kontakt['telefon'] );
			$href = pw_tel_href( $text );
		} elseif ( 'email' === $typ ) {
			$text = trim( $kontakt['email'] );
			$href = pw_mailto_href( $text );
		} elseif ( 'link' === $typ ) {
			$text = trim( (string) ( $akcja['tekst'] ?? '' ) );
			$href = trim( (string) ( $akcja['url'] ?? '' ) );
		} else {
			continue;
		}
		if ( '' !== $text && '' !== $href ) {
			$links[] = array(
				'text' => $text,
				'href' => $href,
			);
		}
	}
	return $links;
}

/**
 * Actions paragraph (DS `sp-icon-tile__action`, links one under the other): each `sp-link` has
 * its text in a span, so a long e-mail can wrap.
 *
 * @param array<int, array{text: string, href: string}> $links From pw_icon_tile_links().
 * @return string Escaped markup, '' without links.
 */
function pw_icon_tile_actions( array $links ): string {
	if ( array() === $links ) {
		return '';
	}
	$html = '<p class="sp-icon-tile__action">';
	foreach ( $links as $link ) {
		$html .= pw_anchor( array( 'sp-link' ), $link['href'] )
			. '<span>' . esc_html( $link['text'] ) . '</span>'
			. pw_icon( 'arrow-right' )
			. '</a>';
	}
	return $html . '</p>';
}

/**
 * Phone and e-mail from Dane strony for the editor preview of the actions (`window.pwIconTile`):
 * the editor never types these values, it only shows what the page will.
 */
function pw_icon_tile_editor_data(): void {
	$kontakt = pw_kontakt();
	wp_add_inline_script(
		generate_block_asset_handle( 'pw/icon-tile', 'editorScript' ),
		'window.pwIconTile = ' . wp_json_encode(
			array(
				'kontakt' => array(
					'telefon' => $kontakt['telefon'],
					'email'   => $kontakt['email'],
				),
			),
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'pw_icon_tile_editor_data' );
