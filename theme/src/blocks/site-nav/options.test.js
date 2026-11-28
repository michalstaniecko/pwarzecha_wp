import { describe, expect, it } from 'vitest';
import { menuEditUrl, postOptions } from './options.js';

describe( 'postOptions', () => {
	it( 'starts with an empty choice and lists posts by their raw title', () => {
		const records = [
			{ id: 7, title: { raw: 'Menu główne', rendered: 'Menu główne' } },
			{
				id: 9,
				title: {
					raw: 'Stopka – Oferta',
					rendered: 'Stopka &#8211; Oferta',
				},
			},
		];

		expect( postOptions( records, '— Wybierz —' ) ).toEqual( [
			{ label: '— Wybierz —', value: 0 },
			{ label: 'Menu główne', value: 7 },
			{ label: 'Stopka – Oferta', value: 9 },
		] );
	} );

	it( 'names untitled posts by ID', () => {
		expect(
			postOptions( [ { id: 3, title: { rendered: '' } } ], '—' )[ 1 ]
		).toEqual( {
			label: '#3',
			value: 3,
		} );
	} );

	it( 'gives only the empty choice while records load', () => {
		expect( postOptions( null, '—' ) ).toEqual( [
			{ label: '—', value: 0 },
		] );
	} );
} );

describe( 'menuEditUrl', () => {
	it( 'opens the menu in the Site Editor', () => {
		expect( menuEditUrl( 12 ) ).toBe(
			'site-editor.php?p=%2Fwp_navigation%2F12&canvas=edit'
		);
	} );

	it( 'is empty without a menu', () => {
		expect( menuEditUrl( 0 ) ).toBe( '' );
		expect( menuEditUrl( undefined ) ).toBe( '' );
	} );
} );
