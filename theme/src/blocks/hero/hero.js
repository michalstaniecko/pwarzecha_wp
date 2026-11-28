/**
 * Pure editor logic of pw/hero (#57).
 */

/**
 * Number of pw/hero blocks in a block tree (the page may have only one H1).
 *
 * @param {Object[]} [blocks] Blocks with `name` and `innerBlocks`.
 * @return {number} Count, nested blocks included.
 */
export function countHeroes( blocks ) {
	return ( blocks ?? [] ).reduce(
		( count, { name, innerBlocks } ) =>
			count + ( name === 'pw/hero' ? 1 : 0 ) + countHeroes( innerBlocks ),
		0
	);
}

/**
 * Whether the CTA uses the automatic contact target (pw_contact_target() on the page).
 *
 * @param {string} [cel] `ctaCel` attribute.
 * @return {boolean} `auto` or empty.
 */
export function isAutoTarget( cel ) {
	const value = String( cel ?? '' ).trim();
	return value === '' || value === 'auto';
}
