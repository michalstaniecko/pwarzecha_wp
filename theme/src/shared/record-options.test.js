import { describe, expect, it } from 'vitest';
import { recordOptions } from './record-options.js';

const raw = ( id, title ) => ( { id, title: { raw: title } } );
const rendered = ( id, title ) => ( { id, title: { rendered: title } } );

describe( 'recordOptions', () => {
	it( 'lists REST records by title with the ID as a string value, in REST order', () => {
		expect(
			recordOptions( [ raw( 7, 'Menu główne' ), raw( 3, 'Kontakt' ) ] )
		).toEqual( [
			{ value: '7', label: 'Menu główne' },
			{ value: '3', label: 'Kontakt' },
		] );
	} );

	it( 'prefers the raw title (`context: edit`) and decodes a rendered one', () => {
		expect(
			recordOptions( [
				{
					id: 9,
					title: {
						raw: 'Stopka – Oferta',
						rendered: 'Stopka &#8211; Oferta',
					},
				},
				rendered( 5, 'Ceny &amp; <em>karnety</em>&nbsp;' ),
				rendered( 6, 'A &#x26; B' ),
			] )
		).toEqual( [
			{ value: '9', label: 'Stopka – Oferta' },
			{ value: '5', label: 'Ceny & karnety' },
			{ value: '6', label: 'A & B' },
		] );
	} );

	it( 'names untitled records by ID', () => {
		expect( recordOptions( [ raw( 3, ' ' ), rendered( 4, '' ) ] ) ).toEqual(
			[
				{ value: '3', label: '(bez tytułu) #3' },
				{ value: '4', label: '(bez tytułu) #4' },
			]
		);
	} );

	it( 'puts the empty choice (value "") first', () => {
		expect(
			recordOptions( [ raw( 4, 'Chorzów' ) ], {
				empty: 'Domyślnie: Lokalizacja strony',
			} )
		).toEqual( [
			{ value: '', label: 'Domyślnie: Lokalizacja strony' },
			{ value: '4', label: 'Chorzów' },
		] );
	} );

	it( 'keeps the chosen record listed while records load or when it is gone', () => {
		const missing = 'Strona #%d';
		expect(
			recordOptions( null, { empty: '—', chosen: 12, missing } )
		).toEqual( [
			{ value: '', label: '—' },
			{ value: '12', label: 'Strona #12' },
		] );
		expect(
			recordOptions( [ raw( 12, 'Cennik' ) ], { chosen: 12, missing } )
		).toEqual( [ { value: '12', label: 'Cennik' } ] );
		expect( recordOptions( undefined ) ).toEqual( [] );
	} );
} );
