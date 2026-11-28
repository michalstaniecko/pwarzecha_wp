import { describe, expect, it } from 'vitest';
import { lokalizacjaAdres, placeFields, placeMode } from './fields.js';

describe( 'placeFields', () => {
	it( 'shows the Lokalizacja picker only in the lokalizacja mode', () => {
		expect( placeFields( 'lokalizacja' ) ).toEqual( {
			lokalizacja: true,
			obszar: false,
		} );
	} );

	it( 'shows the area text only in the obszar mode', () => {
		expect( placeFields( 'obszar' ) ).toEqual( {
			lokalizacja: false,
			obszar: true,
		} );
	} );

	it( 'shows neither field without a place', () => {
		expect( placeFields( 'brak' ) ).toEqual( {
			lokalizacja: false,
			obszar: false,
		} );
	} );

	it( 'treats an unknown or missing mode as no place', () => {
		expect( placeFields( 'adres' ) ).toEqual( placeFields( 'brak' ) );
		expect( placeFields( undefined ) ).toEqual( placeFields( 'brak' ) );
	} );
} );

describe( 'placeMode', () => {
	it( 'keeps a known mode and falls back to brak', () => {
		expect( placeMode( 'obszar' ) ).toBe( 'obszar' );
		expect( placeMode( 'x' ) ).toBe( 'brak' );
		expect( placeMode() ).toBe( 'brak' );
	} );
} );

describe( 'lokalizacjaAdres', () => {
	it( 'joins street, postcode and city like pw_lokalizacja_adres()', () => {
		expect(
			lokalizacjaAdres( {
				meta: {
					pw_ulica: 'ul. Wolności 1',
					pw_kod: '41-500',
					pw_miasto: 'Chorzów',
				},
			} )
		).toBe( 'ul. Wolności 1, 41-500 Chorzów' );
	} );

	it( 'skips empty parts', () => {
		expect(
			lokalizacjaAdres( {
				meta: { pw_ulica: ' ', pw_miasto: 'Katowice' },
			} )
		).toBe( 'Katowice' );
		expect( lokalizacjaAdres( { meta: {} } ) ).toBe( '' );
		expect( lokalizacjaAdres( null ) ).toBe( '' );
	} );
} );
