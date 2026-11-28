/**
 * Actions of pw/icon-tile (#61): repeater of at most 2 entries `{ typ, tekst?, url? }`.
 * `telefon` / `email` carry no values – the page shows Dane strony (pw_icon_tile_links()).
 */
export const MAX_AKCJE = 2;

/**
 * New action of a type: a link gets empty text and URL, contact actions only the type.
 *
 * @param {string} typ `telefon` | `email` | `link`.
 * @return {Object} Action.
 */
const create = ( typ ) =>
	typ === 'link' ? { typ, tekst: '', url: '' } : { typ };

/**
 * @param {Object[]} akcje Actions.
 * @return {boolean} Another action fits.
 */
export function canAddAkcja( akcje ) {
	return akcje.length < MAX_AKCJE;
}

/**
 * @param {Object[]} akcje Actions.
 * @param {string}   typ   Type of the new action.
 * @return {Object[]} New list; the same list when it is full.
 */
export function addAkcja( akcje, typ ) {
	return canAddAkcja( akcje ) ? [ ...akcje, create( typ ) ] : akcje;
}

/**
 * @param {Object[]} akcje Actions.
 * @param {number}   index Position to remove.
 * @return {Object[]} New list.
 */
export function removeAkcja( akcje, index ) {
	return akcje.filter( ( _, i ) => i !== index );
}

/**
 * Updates one action; a new `typ` starts from a fresh action of that type.
 *
 * @param {Object[]} akcje Actions.
 * @param {number}   index Position.
 * @param {Object}   patch Changed fields.
 * @return {Object[]} New list.
 */
export function updateAkcja( akcje, index, patch ) {
	return akcje.map( ( akcja, i ) => {
		if ( i !== index ) {
			return akcja;
		}
		return patch.typ && patch.typ !== akcja.typ
			? create( patch.typ )
			: { ...akcja, ...patch };
	} );
}

/**
 * What the page will show for an action.
 *
 * @param {Object} akcja     Action.
 * @param {Object} [kontakt] `{ telefon, email }` from Dane strony.
 * @return {{text: string, hidden: boolean}} Label; hidden = not rendered on the page.
 */
export function akcjaPreview( akcja, kontakt ) {
	let text = '';
	let ok = false;
	if ( akcja.typ === 'telefon' || akcja.typ === 'email' ) {
		text = String( kontakt?.[ akcja.typ ] ?? '' ).trim();
		ok = text !== '';
	} else if ( akcja.typ === 'link' ) {
		text = String( akcja.tekst ?? '' ).trim();
		ok = text !== '' && String( akcja.url ?? '' ).trim() !== '';
	}
	return { text: ok ? text : '', hidden: ! ok };
}
