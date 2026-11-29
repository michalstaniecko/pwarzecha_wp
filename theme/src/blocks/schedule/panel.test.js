import { describe, expect, it } from 'vitest';
import { emptyMessage, grafikEditUrl } from './panel.js';

describe( 'grafikEditUrl', () => {
	it( 'opens the chosen Lokalizacja in the one-Lokalizacja mode', () => {
		expect( grafikEditUrl( 'jedna', 7 ) ).toBe(
			'post.php?post=7&action=edit'
		);
	} );

	it( 'opens the Lokalizacje list otherwise', () => {
		expect( grafikEditUrl( 'pelny', 7 ) ).toBe(
			'edit.php?post_type=lokalizacja'
		);
		expect( grafikEditUrl( 'jedna' ) ).toBe(
			'edit.php?post_type=lokalizacja'
		);
	} );
} );

describe( 'emptyMessage', () => {
	const NO_LOKALIZACJA =
		'Wybierz Lokalizację w ustawieniach bloku albo zaznacz Lokalizacje strony w panelu „Lokalizacje i schema” – bez tego blok się nie pokaże.';
	const NO_ROWS =
		'Brak wierszy Grafiku – blok nie pokaże się na stronie. Uzupełnij Grafik w „Lokalizacje”.';

	it( 'asks for a Lokalizacja when mode jedna has neither a chosen one nor page Lokalizacje', () => {
		expect( emptyMessage( 'jedna', undefined, [] ) ).toBe( NO_LOKALIZACJA );
		expect( emptyMessage( 'jedna', undefined, undefined ) ).toBe(
			NO_LOKALIZACJA
		);
		expect( emptyMessage( 'jedna', 0, null ) ).toBe( NO_LOKALIZACJA );
	} );

	it( 'reports missing Grafik rows when mode jedna has a Lokalizacja', () => {
		expect( emptyMessage( 'jedna', 7, [] ) ).toBe( NO_ROWS );
		expect( emptyMessage( 'jedna', undefined, [ 3 ] ) ).toBe( NO_ROWS );
	} );

	it( 'reports missing Grafik rows in mode pelny, whatever the page has', () => {
		expect( emptyMessage( 'pelny', undefined, [] ) ).toBe( NO_ROWS );
		expect( emptyMessage( 'pelny', 7, [ 3 ] ) ).toBe( NO_ROWS );
	} );
} );
