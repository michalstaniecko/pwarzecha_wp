/**
 * Pure helpers of pw/schedule (#71): the „Edytuj Grafik” link and the Notice shown when the
 * block renders nothing (Vitest, no DOM).
 */
import { __ } from '@wordpress/i18n';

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

/**
 * Notice shown in the editor when the server render is empty. Mode `jedna` without a chosen
 * Lokalizacja falls back to the page Lokalizacje (`pw_schedule_lokalizacje()`); when the page has
 * none, the cause is the missing Lokalizacja, not missing Grafik rows (wording as pw/locations).
 *
 * @param {string}           tryb              `pelny` | `jedna`.
 * @param {number|undefined} lokalizacjaId     Lokalizacja chosen in the block.
 * @param {unknown}          stronaLokalizacje Page meta `pw_lokalizacja` (array of IDs).
 * @return {string} Message.
 */
export function emptyMessage( tryb, lokalizacjaId, stronaLokalizacje ) {
	const bezLokalizacji =
		tryb === 'jedna' &&
		! lokalizacjaId &&
		! ( Array.isArray( stronaLokalizacje ) && stronaLokalizacje.length );
	return bezLokalizacji
		? __(
				'Wybierz Lokalizację w ustawieniach bloku albo zaznacz Lokalizacje strony w panelu „Lokalizacje i schema” – bez tego blok się nie pokaże.',
				'pw-theme'
			)
		: __(
				'Brak wierszy Grafiku – blok nie pokaże się na stronie. Uzupełnij Grafik w „Lokalizacje”.',
				'pw-theme'
			);
}
