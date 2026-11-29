<?php
/**
 * Lokalizacja `pw/locations` (#72, ADR 0008): which Lokalizacje the block shows and the markup of
 * one card. Map behind the shared `pw/facade` module: the iframe URL only in `data-pw-src`.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Note under „Pokaż mapę”: the click is the consent (ADR 0008).
 */
const PW_LOCATIONS_MAP_NOTE = 'Po kliknięciu „Pokaż mapę” mapa załaduje się z Map Google: Google otrzyma Twój adres IP i może zapisać pliki cookie.';

/**
 * Lokalizacje of the block: `wszystkie` = all in `menu_order`; `jedna` = the Lokalizacja of the
 * `lokalizacjaId` attribute, else (no attribute, or a deleted / unpublished Lokalizacja) the first
 * one of the page meta `pw_lokalizacja`; `[]` = none.
 *
 * @param array<string, mixed> $attributes Block attributes (`tryb`, `lokalizacjaId`).
 * @param int                  $post_id    Page the block is on (0 = none).
 * @return array<int, array<string, mixed>> Normalised Lokalizacje.
 */
function pw_locations_lista( array $attributes, int $post_id ): array {
	if ( 'wszystkie' === ( $attributes['tryb'] ?? '' ) ) {
		return array_values( pw_lokalizacje() );
	}
	$id          = absint( $attributes['lokalizacjaId'] ?? 0 );
	$lokalizacja = $id > 0 ? pw_lokalizacja( $id ) : null;
	if ( null !== $lokalizacja ) {
		return array( $lokalizacja );
	}
	$strony = $post_id > 0 ? pw_strona_lokalizacje( $post_id ) : array();
	return array_slice( array_values( $strony ), 0, 1 );
}

/**
 * „Wyznacz trasę” URL: the Maps link of the Lokalizacja, else Google Maps directions to its address.
 *
 * @param array<string, mixed> $l Normalised Lokalizacja.
 */
function pw_location_trasa_url( array $l ): string {
	$url = trim( (string) ( $l['mapaUrl'] ?? '' ) );
	return '' !== $url ? $url : 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( pw_lokalizacja_adres( $l ) );
}

/**
 * Address of the „Pokaż mapę” iframe: the embed field (only `https://www.google.com/maps/embed?…`),
 * else a Google Maps embed of the address. Goes into `data-pw-src` only, never `src`.
 *
 * @param array<string, mixed> $l Normalised Lokalizacja.
 */
function pw_location_mapa_src( array $l ): string {
	$embed = pw_lokalizacja_mapa_embed( (string) ( $l['mapaEmbed'] ?? '' ) );
	return '' !== $embed ? $embed : 'https://www.google.com/maps?q=' . rawurlencode( pw_lokalizacja_adres( $l ) ) . '&output=embed';
}

/**
 * Markup of one Lokalizacja card `sp-map` (escaped): preview, name (H3), address, dojazd,
 * „Wyznacz trasę” (always) and „Grafik tej Lokalizacji” (only when it has Grafik rows).
 * With `$mapa` the visual is a `pw/facade` container: preview + „Pokaż mapę” button (`hidden`
 * until the module runs), the note goes outside it, in the body. Without a preview the whole
 * container is `hidden` until the module runs (no empty grey box without JS).
 *
 * @param array<string, mixed> $l    Normalised Lokalizacja.
 * @param bool                 $mapa „Pokaż mapę” facade.
 */
function pw_location_card( array $l, bool $mapa = false ): string {
	$nazwa   = (string) ( $l['nazwa'] ?? '' );
	$city    = trim( (string) ( $l['kod'] ?? '' ) . ' ' . (string) ( $l['miasto'] ?? '' ) );
	$lines   = array_filter( array( esc_html( trim( (string) ( $l['ulica'] ?? '' ) ) ), esc_html( $city ) ) );
	$dojazd  = trim( (string) ( $l['dojazd'] ?? '' ) );
	$podglad = pw_photo( absint( $l['podgladId'] ?? 0 ), array( 'ratio' => 'photo' ) );

	$links = pw_link(
		array(
			'text'          => 'Wyznacz trasę',
			'href'          => pw_location_trasa_url( $l ),
			'hidden_suffix' => '– ' . $nazwa . ' (otwiera się w nowej karcie)',
			'attrs'         => array(
				'target' => '_blank',
				'rel'    => 'noopener',
			),
		)
	);
	if ( array() !== pw_grafik( absint( $l['id'] ?? 0 ) ) ) {
		$links .= pw_link(
			array(
				'text'          => 'Grafik tej Lokalizacji',
				'href'          => pw_lokalizacja_grafik_url( $l ),
				'hidden_suffix' => '– ' . $nazwa,
			)
		);
	}

	$visual = '' !== $podglad ? '<div class="sp-map__visual">' . $podglad . '</div>' : '';
	if ( $mapa ) {
		$visual = '<div class="sp-map__visual" data-pw-facade="map" data-pw-src="' . esc_url( pw_location_mapa_src( $l ) )
			. '" data-pw-title="' . esc_attr( 'Mapa: ' . $nazwa ) . '"' . ( '' === $podglad ? ' hidden' : '' ) . '>' . $podglad
			. '<button type="button" class="sp-btn sp-btn--secondary sp-map__show" aria-label="' . esc_attr( 'Pokaż mapę: ' . $nazwa ) . '" hidden>'
			. pw_icon( 'map-pin' ) . 'Pokaż mapę</button></div>';
	}

	return '<article class="sp-map">' . $visual
		. '<div class="sp-map__body">'
		. '<h3 class="sp-map__title">' . esc_html( $nazwa ) . '</h3>'
		. '<div class="sp-map__row">' . pw_icon( 'map-pin' ) . '<address>' . implode( '<br>', $lines ) . '</address></div>'
		. ( '' !== $dojazd ? '<p class="sp-map__dojazd">' . esc_html( $dojazd ) . '</p>' : '' )
		. ( $mapa ? '<p class="sp-map__note">' . esc_html( PW_LOCATIONS_MAP_NOTE ) . '</p>' : '' )
		. '<p class="sp-map__links">' . $links . '</p>'
		. '</div></article>';
}

/**
 * Film of a Lokalizacja through `pw/video` (the same facade), '' without a film.
 *
 * @param array<string, mixed> $l Normalised Lokalizacja.
 */
function pw_location_film( array $l ): string {
	$film = $l['film'] ?? null;
	if ( ! is_array( $film ) || '' === (string) ( $film['youtubeId'] ?? '' ) ) {
		return '';
	}
	$html = render_block(
		array(
			'blockName'    => 'pw/video',
			'attrs'        => array(
				'youtubeId'   => (string) $film['youtubeId'],
				'miniaturaId' => absint( $film['miniaturaId'] ?? 0 ),
				'tytul'       => (string) ( $l['nazwa'] ?? '' ),
			),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
	return '' !== trim( $html ) ? '<div class="sp-location__video">' . $html . '</div>' : '';
}
