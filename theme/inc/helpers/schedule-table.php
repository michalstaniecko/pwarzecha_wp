<?php
/**
 * Grafik table of one Lokalizacja (#71): `<table class="sp-table">`, reusable outside pw/schedule.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Grafik table: hidden caption „Grafik: {miasto}”, `<th scope="col">` headers, the day as
 * `<th scope="row">`, Grupa with its dot. Every cell carries `data-label` – the card view
 * (container < 600 px) shows the labels with CSS, the table stays a table for screen readers.
 * '' without rows.
 *
 * @param array<string, mixed>             $lokalizacja Normalised Lokalizacja (`pw_lokalizacja()`).
 * @param array<int, array<string, mixed>> $wiersze     Grafik rows (`pw_grafik()`), already sorted.
 */
function pw_schedule_table( array $lokalizacja, array $wiersze ): string {
	if ( array() === $wiersze ) {
		return '';
	}
	$labels = array(
		'dzien'   => __( 'Dzień', 'pw-theme' ),
		'godzina' => __( 'Godzina', 'pw-theme' ),
		'grupa'   => __( 'Grupa', 'pw-theme' ),
	);

	$html = '<table class="sp-table"><caption class="sp-visually-hidden">'
		/* translators: %s: city of the Lokalizacja. */
		. esc_html( sprintf( __( 'Grafik: %s', 'pw-theme' ), (string) ( $lokalizacja['miasto'] ?? '' ) ) )
		. '</caption><thead><tr>';
	foreach ( $labels as $label ) {
		$html .= '<th scope="col">' . esc_html( $label ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';

	foreach ( $wiersze as $wiersz ) {
		$html .= '<tr>'
			. '<th scope="row" data-label="' . esc_attr( $labels['dzien'] ) . '">' . esc_html( (string) ( $wiersz['dzienNazwa'] ?? '' ) ) . '</th>'
			. '<td data-label="' . esc_attr( $labels['godzina'] ) . '">' . esc_html( pw_schedule_godziny( (string) ( $wiersz['od'] ?? '' ), (string) ( $wiersz['do'] ?? '' ) ) ) . '</td>'
			. '<td data-label="' . esc_attr( $labels['grupa'] ) . '"><span class="sp-table__group"><span class="sp-table__dot" aria-hidden="true"></span>'
			. esc_html( (string) ( $wiersz['grupaNazwa'] ?? '' ) ) . '</span></td>'
			. '</tr>';
	}

	return $html . '</tbody></table>';
}

/**
 * Hours of a Grafik row: „17:00–18:00” (en dash).
 *
 * @param string $od Start "HH:MM".
 * @param string $koniec End "HH:MM".
 */
function pw_schedule_godziny( string $od, string $koniec ): string {
	return '' === $koniec ? $od : $od . '–' . $koniec;
}
