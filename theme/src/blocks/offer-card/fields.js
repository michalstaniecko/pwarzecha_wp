/**
 * Pure logic of the pw/offer-card sidebar (#68): which place fields are shown and the
 * Lokalizacja address preview (same format as pw_lokalizacja_adres() in PHP).
 */
export const PLACE_MODES = [ 'lokalizacja', 'obszar', 'brak' ];

/**
 * Known place mode, else `brak` (the block.json default).
 *
 * @param {string} [miejsce] `miejsce` attribute.
 * @return {string} Place mode.
 */
export function placeMode( miejsce ) {
	return PLACE_MODES.includes( miejsce ) ? miejsce : 'brak';
}

/**
 * Conditional fields of the place panel.
 *
 * @param {string} [miejsce] `miejsce` attribute.
 * @return {{lokalizacja: boolean, obszar: boolean}} Visible fields.
 */
export function placeFields( miejsce ) {
	const mode = placeMode( miejsce );
	return { lokalizacja: mode === 'lokalizacja', obszar: mode === 'obszar' };
}

/**
 * One-line address of a Lokalizacja REST record: „ul. Wolności 1, 41-500 Chorzów”.
 *
 * @param {?Object} record `/wp/v2/lokalizacja` record with `meta`.
 * @return {string} Address, '' without data.
 */
export function lokalizacjaAdres( record ) {
	const meta = record?.meta ?? {};
	const part = ( key ) => String( meta[ key ] ?? '' ).trim();
	const city = [ part( 'pw_kod' ), part( 'pw_miasto' ) ]
		.filter( Boolean )
		.join( ' ' );
	return [ part( 'pw_ulica' ), city ].filter( Boolean ).join( ', ' );
}
