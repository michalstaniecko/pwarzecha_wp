/**
 * Pure editor logic of pw/section (#55), tested with Vitest (no DOM).
 */

/** Blocks that never go inside a Sekcja: a Sekcja itself and the full-width page bands. */
export const SECTION_EXCLUDED_BLOCKS = [
	'pw/section',
	'pw/hero',
	'pw/cta-bar',
];

/** Backgrounds: attribute value → palette slug (same tokens as style.css). */
export const SECTION_BACKGROUNDS = [
	{ value: 'base', color: 'base' },
	{ value: 'light', color: 'neutral-100' },
	{ value: 'navy', color: 'primary' },
];

const POLISH = { ł: 'l', Ł: 'l' };

/**
 * HTML anchor as render.php accepts it (`[a-z0-9-]`): lowercase, Polish letters without
 * diacritics, whitespace → `-`, anything else dropped.
 *
 * @param {string} value Typed anchor.
 * @return {string} Normalised anchor.
 */
export function normalizeAnchor( value ) {
	return String( value ?? '' )
		.replace( /[łŁ]/g, ( letter ) => POLISH[ letter ] )
		.normalize( 'NFD' )
		.replace( /[̀-ͯ]/g, '' )
		.toLowerCase()
		.replace( /\s+/g, '-' )
		.replace( /[^a-z0-9-]/g, '' );
}

/**
 * `allowedBlocks` of the Sekcja: every registered block minus SECTION_EXCLUDED_BLOCKS.
 *
 * @param {string[]} blockNames Registered block names.
 * @return {string[]} Allowed block names.
 */
export function sectionAllowedBlocks( blockNames ) {
	return blockNames.filter(
		( name ) => ! SECTION_EXCLUDED_BLOCKS.includes( name )
	);
}
