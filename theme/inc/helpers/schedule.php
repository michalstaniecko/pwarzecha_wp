<?php
/**
 * Grafik block pw/schedule (#71): which Lokalizacje it shows and the „Więcej o zajęciach” link.
 * Table markup: schedule-table.php.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lokalizacje of the block. `pelny`: every published one (`pw_lokalizacje()`, `menu_order`);
 * `jedna`: the one from `lokalizacjaId`, otherwise (no attribute, or a deleted / unpublished
 * Lokalizacja) the first Lokalizacja of the page (`pw_strona_lokalizacje()`), `[]` when neither exists.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @param int                  $post_id    Current page ID (0 outside a page).
 * @return array<int, array<string, mixed>> Normalised Lokalizacje.
 */
function pw_schedule_lokalizacje( array $attributes, int $post_id ): array {
	if ( 'jedna' !== ( $attributes['tryb'] ?? 'pelny' ) ) {
		return pw_lokalizacje();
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
 * Text of the link to the Strona oferty: „Więcej o zajęciach w Chorzowie” from the Lokalizacja's
 * `miastoMiejscownik`; without it „Więcej o zajęciach: Gliwice”.
 *
 * @param array<string, mixed> $lokalizacja Normalised Lokalizacja (`pw_lokalizacje()`).
 */
function pw_schedule_link_tekst( array $lokalizacja ): string {
	$miasto      = (string) ( $lokalizacja['miasto'] ?? '' );
	$miejscownik = trim( (string) ( $lokalizacja['miastoMiejscownik'] ?? '' ) );
	return '' !== $miejscownik
		/* translators: %s: city in the locative case („Chorzowie”). */
		? sprintf( __( 'Więcej o zajęciach w %s', 'pw-theme' ), $miejscownik )
		/* translators: %s: city. */
		: sprintf( __( 'Więcej o zajęciach: %s', 'pw-theme' ), $miasto );
}
