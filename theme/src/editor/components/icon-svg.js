/**
 * SVG of one manifest icon for editor previews (pw/faq-item, pw/hero, pw/icon-tile). Pure
 * (Vitest, no manifest): `iconSvg()` in IconPicker.js binds it to theme/build/icons.json.
 */

/**
 * @param {Array<{name: string, svg: string}>} icons Icons from theme/build/icons.json.
 * @param {string|undefined}                   name  Manifest name (`pw_icon()`).
 * @return {string} Normalized SVG markup, '' for an unknown name.
 */
export function findIconSvg( icons, name ) {
	return ( name && icons.find( ( icon ) => icon.name === name )?.svg ) || '';
}
