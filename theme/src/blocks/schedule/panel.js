/**
 * Sidebar helpers of pw/schedule (#71): Lokalizacja picker options and the „Edytuj Grafik”
 * link. Pure (Vitest, no DOM).
 */
import { __, sprintf } from '@wordpress/i18n';

const ENTITIES = {
	amp: '&',
	lt: '<',
	gt: '>',
	quot: '"',
	apos: "'",
	nbsp: ' ',
};

/**
 * @param {string} html Rendered title.
 * @return {string} Plain text: tags dropped, common and numeric entities decoded.
 */
function plain( html ) {
	return String( html ?? '' )
		.replace( /<[^>]*>/g, '' )
		.replace( /&(#x[0-9a-f]+|#\d+|[a-z]+);/gi, ( entity, code ) => {
			if ( code[ 0 ] === '#' ) {
				const hex = code[ 1 ] === 'x' || code[ 1 ] === 'X';
				return String.fromCodePoint(
					parseInt( code.slice( hex ? 2 : 1 ), hex ? 16 : 10 )
				);
			}
			return ENTITIES[ code.toLowerCase() ] ?? entity;
		} )
		.trim();
}

/**
 * @param {Array<{id: number, title: {rendered: string}}>|null} records  Lokalizacje from the REST API, null while loading.
 * @param {number}                                              [chosen] Current `lokalizacjaId`.
 * @return {Array<{value: string, label: string}>} SelectControl options; '' = first Lokalizacja of the page.
 */
export function lokalizacjaOptions( records, chosen ) {
	const options = ( records ?? [] ).map( ( record ) => ( {
		value: String( record.id ),
		label:
			plain( record.title?.rendered ) ||
			/* translators: %d: Lokalizacja ID. */
			sprintf( __( '(bez tytułu) #%d', 'pw-theme' ), record.id ),
	} ) );

	if ( chosen && ! options.some( ( o ) => o.value === String( chosen ) ) ) {
		options.push( {
			value: String( chosen ),
			/* translators: %d: Lokalizacja ID. */
			label: sprintf( __( 'Lokalizacja #%d', 'pw-theme' ), chosen ),
		} );
	}

	return [
		{ value: '', label: __( 'Domyślnie: Lokalizacja strony', 'pw-theme' ) },
		...options,
	];
}

/**
 * @param {string} tryb            `pelny` | `jedna`.
 * @param {number} [lokalizacjaId] Chosen Lokalizacja.
 * @return {string} wp-admin URL (relative to /wp-admin/) where the Grafik rows are edited.
 */
export function grafikEditUrl( tryb, lokalizacjaId ) {
	return tryb === 'jedna' && lokalizacjaId
		? `post.php?post=${ Number( lokalizacjaId ) }&action=edit`
		: 'edit.php?post_type=lokalizacja';
}
