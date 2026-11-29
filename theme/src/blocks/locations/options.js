/**
 * Pure helpers of the pw/locations settings panel (Vitest: options.test.js).
 */

/**
 * Notice shown in the editor when the block renders nothing on the front.
 *
 * @param {string}           tryb          `jedna` | `wszystkie`.
 * @param {number|undefined} lokalizacjaId Lokalizacja chosen in the block.
 * @return {string} Message.
 */
export function emptyMessage( tryb, lokalizacjaId ) {
	if ( tryb === 'wszystkie' ) {
		return 'Brak opublikowanych Lokalizacji – na stronie blok się nie pokaże.';
	}
	if ( lokalizacjaId ) {
		return 'Wybrana Lokalizacja nie jest opublikowana – na stronie blok się nie pokaże.';
	}
	return 'Wybierz Lokalizację w ustawieniach bloku albo zaznacz Lokalizacje strony w panelu „Lokalizacje i schema” – bez tego blok się nie pokaże.';
}
