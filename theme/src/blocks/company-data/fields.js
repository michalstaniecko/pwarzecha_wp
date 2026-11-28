/**
 * `pola` of pw/company-data (#75): which Dane strony fields the block shows and in what order.
 * Pure functions behind the inspector list (checkbox + up/down arrows per field).
 */
import { __ } from '@wordpress/i18n';

/**
 * Every field the block can show, in the default order (= PHP pw_company_data_value()).
 */
export const FIELDS = [
	[ 'nazwa', __( 'Nazwa firmy', 'pw-theme' ) ],
	[ 'nip', __( 'NIP', 'pw-theme' ) ],
	[ 'adres', __( 'Adres rejestrowy', 'pw-theme' ) ],
	[ 'email', __( 'E-mail', 'pw-theme' ) ],
	[ 'telefon', __( 'Telefon', 'pw-theme' ) ],
];

const KEYS = FIELDS.map( ( [ key ] ) => key );

/**
 * Known keys of `pola`, without repeats, in their order.
 *
 * @param {unknown} pola Attribute value.
 * @return {string[]} Chosen fields.
 */
const chosen = ( pola ) =>
	Array.isArray( pola )
		? pola.filter(
				( key, i ) => KEYS.includes( key ) && pola.indexOf( key ) === i
			)
		: [];

/**
 * Inspector rows: chosen fields in their order, then the rest switched off.
 *
 * @param {unknown} pola Attribute value.
 * @return {{pole: string, etykieta: string, wlaczone: boolean, wGore: boolean, wDol: boolean}[]} Rows.
 */
export function fieldRows( pola ) {
	const on = chosen( pola );
	const order = [ ...on, ...KEYS.filter( ( key ) => ! on.includes( key ) ) ];
	return order.map( ( pole, i ) => ( {
		pole,
		etykieta: FIELDS.find( ( [ key ] ) => key === pole )[ 1 ],
		wlaczone: i < on.length,
		wGore: i > 0 && i < on.length,
		wDol: i < on.length - 1,
	} ) );
}

/**
 * Switches a field off, or on at the end of the list.
 *
 * @param {unknown} pola Attribute value.
 * @param {string}  pole Field key.
 * @return {string[]} New `pola`.
 */
export function toggleField( pola, pole ) {
	const on = chosen( pola );
	if ( on.includes( pole ) ) {
		return on.filter( ( key ) => key !== pole );
	}
	return KEYS.includes( pole ) ? [ ...on, pole ] : on;
}

/**
 * Moves a chosen field one place up (-1) or down (1); no change at the edges.
 *
 * @param {unknown} pola      Attribute value.
 * @param {string}  pole      Field key.
 * @param {-1|1}    direction Direction.
 * @return {string[]} New `pola`.
 */
export function moveField( pola, pole, direction ) {
	const on = chosen( pola );
	const from = on.indexOf( pole );
	const to = from + direction;
	if ( from < 0 || to < 0 || to >= on.length ) {
		return on;
	}
	[ on[ from ], on[ to ] ] = [ on[ to ], on[ from ] ];
	return on;
}
