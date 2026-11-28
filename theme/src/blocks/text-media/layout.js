/**
 * Pure editor logic of pw/text-media (#58). The front-end classes come from render.php; the
 * editor mirrors them, but keeps the media column (with a placeholder) until `media` = `brak`.
 */
const MEDIA = [ 'prawo', 'lewo', 'brak' ];

/**
 * DS classes of the split for the `media` attribute.
 *
 * @param {string} media `prawo` | `lewo` | `brak`.
 * @return {string} Class names.
 */
export function splitClassName( media ) {
	const value = MEDIA.includes( media ) ? media : 'prawo';
	if ( value === 'lewo' ) {
		return 'sp-split sp-split--media-left';
	}
	return value === 'brak' ? 'sp-split sp-split--text' : 'sp-split';
}

/**
 * pw_photo() ratio of the `proporcja` attribute.
 *
 * @param {string} proporcja `4:3` | `1:1`.
 * @return {'photo'|'square'} Ratio.
 */
export function photoRatio( proporcja ) {
	return proporcja === '1:1' ? 'square' : 'photo';
}

/**
 * Whether the inner blocks have a core/heading H2 (the Sekcja H2 belongs in pw/section-heading;
 * core/heading H2 only in the Trener synced pattern, #90). core/heading defaults to level 2.
 *
 * @param {{name: string, attributes?: {level?: number}}[]} blocks Inner blocks.
 * @return {boolean} An H2 core/heading is present.
 */
export function hasSectionH2( blocks ) {
	return blocks.some(
		( block ) =>
			block.name === 'core/heading' &&
			( block.attributes?.level ?? 2 ) === 2
	);
}
