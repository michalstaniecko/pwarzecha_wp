import { describe, expect, it } from 'vitest';
import { cennikOptions } from './cennik-options.js';

const page = ( id, rendered ) => ( { id, title: { rendered } } );

describe( 'cennikOptions', () => {
	it( 'starts with the /cennik/ default, then the pages by title', () => {
		expect(
			cennikOptions( [ page( 7, 'Cennik' ), page( 3, 'Kontakt' ) ] )
		).toEqual( [
			{ value: '', label: 'Domyślnie: strona /cennik/' },
			{ value: '7', label: 'Cennik' },
			{ value: '3', label: 'Kontakt' },
		] );
	} );

	it( 'decodes title entities, strips tags and names untitled pages by id', () => {
		expect(
			cennikOptions( [
				page( 5, 'Ceny &amp; <em>karnety</em>' ),
				page( 9, '' ),
			] ).slice( 1 )
		).toEqual( [
			{ value: '5', label: 'Ceny & karnety' },
			{ value: '9', label: '(bez tytułu) #9' },
		] );
	} );

	it( 'keeps the chosen page listed while pages load or when it is gone', () => {
		expect( cennikOptions( null, 12 ) ).toEqual( [
			{ value: '', label: 'Domyślnie: strona /cennik/' },
			{ value: '12', label: 'Strona #12' },
		] );
		expect( cennikOptions( [ page( 12, 'Cennik' ) ], 12 ) ).toHaveLength(
			2
		);
	} );
} );
