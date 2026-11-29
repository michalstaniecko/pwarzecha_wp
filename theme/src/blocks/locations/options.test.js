import { describe, expect, it } from 'vitest';
import { emptyMessage } from './options.js';

describe( 'emptyMessage', () => {
	it( 'explains where the Lokalizacja comes from in mode jedna', () => {
		expect( emptyMessage( 'jedna', undefined ) ).toMatch(
			/Lokalizacje strony/
		);
		expect( emptyMessage( 'jedna', 12 ) ).toMatch(
			/nie jest opublikowana/
		);
	} );

	it( 'asks for published Lokalizacje in mode wszystkie', () => {
		expect( emptyMessage( 'wszystkie', 12 ) ).toMatch(
			/Brak opublikowanych Lokalizacji/
		);
	} );
} );
