/**
 * Pure helpers of the pw/site-nav settings panel (Vitest: options.test.js).
 */

/**
 * SelectControl options for posts from core-data (`context: 'edit'` → raw titles).
 *
 * @param {Array<{id: number, title: {raw?: string, rendered?: string}}>|null} records     Posts, null while loading.
 * @param {string}                                                             placeholder Label of the empty choice (value 0).
 * @return {Array<{label: string, value: number}>} Options.
 */
export function postOptions( records, placeholder ) {
	return [
		{ label: placeholder, value: 0 },
		...( records ?? [] ).map( ( { id, title } ) => ( {
			label: ( title?.raw ?? '' ).trim() || `#${ id }`,
			value: id,
		} ) ),
	];
}

/**
 * Site Editor URL of a `wp_navigation` post, relative to wp-admin; '' without a menu.
 *
 * @param {number|undefined} menuRef Post ID.
 * @return {string} URL.
 */
export function menuEditUrl( menuRef ) {
	return menuRef
		? `site-editor.php?p=${ encodeURIComponent( `/wp_navigation/${ menuRef }` ) }&canvas=edit`
		: '';
}
