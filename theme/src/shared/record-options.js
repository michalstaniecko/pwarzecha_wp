/**
 * SelectControl / ComboboxControl options from core-data REST records (pages, Lokalizacje,
 * `wp_navigation` menus) for block panels. Pure (Vitest, no DOM).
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
 * @param {{id: number, title?: {raw?: string, rendered?: string}}} record REST record.
 * @return {string} Raw title (`context: 'edit'`), else the decoded rendered one, else the ID.
 */
function recordLabel( { id, title } ) {
	return (
		( title?.raw ?? '' ).trim() ||
		plain( title?.rendered ) ||
		/* translators: %d: post ID. */
		sprintf( __( '(bez tytułu) #%d', 'pw-theme' ), id )
	);
}

/**
 * @param {Array<{id: number, title?: Object}>|null|undefined} records        Records, null while loading.
 * @param {Object}                                             [args]         Options.
 * @param {string}                                             [args.empty]   Label of the empty choice (value '') put first.
 * @param {number}                                             [args.chosen]  Current ID; listed even when not among the records.
 * @param {string}                                             [args.missing] Label of a chosen ID that is not listed, with `%d` for the ID.
 * @return {Array<{value: string, label: string}>} Options; values are IDs as strings.
 */
export function recordOptions( records, { empty, chosen, missing } = {} ) {
	const options = ( records ?? [] ).map( ( record ) => ( {
		value: String( record.id ),
		label: recordLabel( record ),
	} ) );

	if ( chosen && ! options.some( ( o ) => o.value === String( chosen ) ) ) {
		options.push( {
			value: String( chosen ),
			label: missing ? sprintf( missing, chosen ) : `#${ chosen }`,
		} );
	}

	return empty === undefined
		? options
		: [ { value: '', label: empty }, ...options ];
}
