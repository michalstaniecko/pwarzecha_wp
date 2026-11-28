/**
 * „Edytuj menu” link of the menu blocks (pw/site-nav #78, pw/menu-list #80). Pure (Vitest).
 */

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
