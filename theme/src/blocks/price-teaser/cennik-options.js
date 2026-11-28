/**
 * Options of the Cennik page picker of pw/price-teaser (#70). Pure (Vitest, no DOM).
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
 * @param {string} html Rendered page title.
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
 * @param {Array<{id: number, title: {rendered: string}}>|null} pages    Pages from the REST API, null while loading.
 * @param {number}                                              [chosen] Current `linkStronaId`.
 * @return {Array<{value: string, label: string}>} SelectControl options; '' = `/cennik/` fallback.
 */
export function cennikOptions( pages, chosen ) {
	const options = ( pages ?? [] ).map( ( page ) => ( {
		value: String( page.id ),
		label:
			plain( page.title?.rendered ) ||
			/* translators: %d: page ID. */
			sprintf( __( '(bez tytułu) #%d', 'pw-theme' ), page.id ),
	} ) );

	if ( chosen && ! options.some( ( o ) => o.value === String( chosen ) ) ) {
		options.push( {
			value: String( chosen ),
			/* translators: %d: page ID. */
			label: sprintf( __( 'Strona #%d', 'pw-theme' ), chosen ),
		} );
	}

	return [
		{ value: '', label: __( 'Domyślnie: strona /cennik/', 'pw-theme' ) },
		...options,
	];
}
