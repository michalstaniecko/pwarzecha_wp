/**
 * Pure list operations of the pw/reviews editor (#66): the `obrazy` attribute is a list of
 * attachment IDs in manual order. Never mutates its input.
 */

/**
 * Moves an Opinia one place earlier (-1) or later (+1); ends and unknown IDs keep the list.
 *
 * @param {number[]} ids       Attribute `obrazy`.
 * @param {number}   id        Attachment ID to move.
 * @param {-1|1}     direction Direction.
 * @return {number[]} New list.
 */
export function moveItem( ids, id, direction ) {
	const from = ids.indexOf( id );
	const to = from + direction;
	if ( from < 0 || to < 0 || to >= ids.length ) {
		return [ ...ids ];
	}
	const next = [ ...ids ];
	[ next[ from ], next[ to ] ] = [ next[ to ], next[ from ] ];
	return next;
}

/**
 * Removes an Opinia from the list.
 *
 * @param {number[]} ids Attribute `obrazy`.
 * @param {number}   id  Attachment ID.
 * @return {number[]} New list.
 */
export function removeItem( ids, id ) {
	return ids.filter( ( item ) => item !== id );
}

/**
 * IDs from a MediaUpload selection, in the order sorted in the media modal (gallery mode).
 *
 * @param {Array<{id?: number}|null>|undefined} selection Selected media.
 * @return {number[]} Attribute `obrazy`.
 */
export function fromSelection( selection ) {
	const ids = [];
	for ( const item of selection ?? [] ) {
		const id = Number( item?.id );
		if ( id > 0 && ! ids.includes( id ) ) {
			ids.push( id );
		}
	}
	return ids;
}

/**
 * Editor items: ID, alt (the Opinia's text) and whether the alt is missing – such an Opinia
 * is skipped on the front end. `loaded: false` while the media record is not fetched yet.
 *
 * @param {number[]}                                      ids       Attribute `obrazy`.
 * @param {(id: number) => {alt_text?: string}|undefined} getRecord Media record by ID.
 * @return {Array<{id: number, alt: string, missingAlt: boolean, loaded: boolean}>} Items.
 */
export function reviewItems( ids, getRecord ) {
	return ids.map( ( id ) => {
		const media = getRecord( id );
		const alt = ( media?.alt_text ?? '' ).trim();
		return {
			id,
			alt,
			missingAlt: Boolean( media ) && '' === alt,
			loaded: Boolean( media ),
		};
	} );
}
