import { describe, expect, it } from 'vitest';
import { emptyMessage, lokalizacjaOptions } from './options.js';

describe( 'lokalizacjaOptions', () => {
	it( 'starts with the page default and lists Lokalizacje by their raw title', () => {
		const records = [
			{ id: 12, title: { raw: 'Szkoła nr 5 – Chorzów' } },
			{ id: 14, title: { raw: 'Hala MOSiR' } },
		];

		expect( lokalizacjaOptions( records, 'Z Lokalizacji strony' ) ).toEqual(
			[
				{ label: 'Z Lokalizacji strony', value: 0 },
				{ label: 'Szkoła nr 5 – Chorzów', value: 12 },
				{ label: 'Hala MOSiR', value: 14 },
			]
		);
	} );

	it( 'names untitled Lokalizacje by ID and survives loading', () => {
		expect(
			lokalizacjaOptions( [ { id: 3, title: { raw: ' ' } } ], '—' )[ 1 ]
		).toEqual( { label: '#3', value: 3 } );
		expect( lokalizacjaOptions( null, '—' ) ).toEqual( [
			{ label: '—', value: 0 },
		] );
	} );
} );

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
