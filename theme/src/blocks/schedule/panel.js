/**
 * Sidebar helper of pw/schedule (#71): the „Edytuj Grafik” link. Pure (Vitest, no DOM).
 */
/**
 * @param {string} tryb            `pelny` | `jedna`.
 * @param {number} [lokalizacjaId] Chosen Lokalizacja.
 * @return {string} wp-admin URL (relative to /wp-admin/) where the Grafik rows are edited.
 */
export function grafikEditUrl( tryb, lokalizacjaId ) {
	return tryb === 'jedna' && lokalizacjaId
		? `post.php?post=${ Number( lokalizacjaId ) }&action=edit`
		: 'edit.php?post_type=lokalizacja';
}
