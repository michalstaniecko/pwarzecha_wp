/**
 * CTA target attributes in the panel – `ctaCel` of pw/hero (#57) and pw/passes (#69), `umowCel`
 * of pw/cta-bar (#63) – mirroring render.php: `auto` (or empty) = pw_contact_target(), anything
 * else = own URL. Pure (Vitest, no DOM).
 */

/**
 * @param {string|undefined} ctaCel Attribute value (`ctaCel`, `umowCel`).
 * @return {{auto: boolean, url: string}} Panel state.
 */
export function ctaTarget( ctaCel ) {
	const value = ( ctaCel ?? '' ).trim();
	return value === '' || value === 'auto'
		? { auto: true, url: '' }
		: { auto: false, url: value };
}

/**
 * @param {string} url URL typed in the panel.
 * @return {string} Attribute value; a cleared field falls back to `auto`.
 */
export function ctaCelFromUrl( url ) {
	return url.trim() || 'auto';
}
