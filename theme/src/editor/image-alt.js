/**
 * Missing alternative text (#65): every photo, also in a Galeria, needs an alt. The editor
 * shows a warning (image-alt-warning.js) until the Zleceniodawca describes the photo.
 */

/**
 * @param {string} name       Block name.
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether a chosen core/image photo has no alternative text.
 */
export function needsAltWarning( name, attributes ) {
	return (
		name === 'core/image' &&
		Boolean( attributes?.url ) &&
		! ( attributes?.alt ?? '' ).trim()
	);
}
