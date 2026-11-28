<?php
/**
 * Pieces of pw/offer-card (#68): nadtytuł values and the place line (Lokalizacja address or area).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Allowed nadtytuł values (grupa oferty); same list as the `nadtytul` enum in block.json.
 */
const PW_OFFER_CARD_NADTYTULY = array( 'Treningi grupowe', 'Treningi indywidualne', 'Dla firm i instytucji' );

/**
 * Text of the place line: the Lokalizacja address (`miejsce = lokalizacja`), the area text
 * (`obszar`) or '' (`brak`, a missing / unpublished Lokalizacja, empty values).
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string Unescaped text.
 */
function pw_offer_card_place( array $attributes ): string {
	$miejsce = (string) ( $attributes['miejsce'] ?? '' );
	if ( 'obszar' === $miejsce ) {
		return trim( wp_strip_all_tags( (string) ( $attributes['obszarTekst'] ?? '' ) ) );
	}
	if ( 'lokalizacja' !== $miejsce ) {
		return '';
	}
	$id          = (int) ( $attributes['lokalizacjaId'] ?? 0 );
	$lokalizacja = $id > 0 ? pw_lokalizacja( $id ) : null;
	return null === $lokalizacja ? '' : pw_lokalizacja_adres( $lokalizacja );
}

/**
 * Place line `sp-offer__place` with the `map-pin` icon (the same in both modes).
 *
 * @param string $text From pw_offer_card_place().
 * @return string Escaped markup, '' for an empty text.
 */
function pw_offer_card_place_line( string $text ): string {
	if ( '' === $text ) {
		return '';
	}
	return '<p class="sp-offer__place">' . pw_icon( 'map-pin' ) . '<span>' . esc_html( $text ) . '</span></p>';
}
