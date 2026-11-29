import { describe, expect, it } from 'vitest';

import { fieldRows, moveField, toggleField } from './fields.js';

describe( 'fieldRows', () => {
	it( 'lists the chosen fields first in their order, then the others off', () => {
		expect(
			fieldRows( [ 'email', 'nazwa' ] ).map( ( r ) => [
				r.pole,
				r.wlaczone,
			] )
		).toEqual( [
			[ 'email', true ],
			[ 'nazwa', true ],
			[ 'nip', false ],
			[ 'adres', false ],
			[ 'telefon', false ],
		] );
	} );

	it( 'gives every field a label', () => {
		expect( fieldRows( [] ).map( ( r ) => r.etykieta ) ).toEqual( [
			'Nazwa firmy',
			'NIP',
			'Adres rejestrowy',
			'E-mail',
			'Telefon',
		] );
	} );

	it( 'ignores unknown and repeated keys', () => {
		expect(
			fieldRows( [ 'nip', 'x', 'nip' ] )
				.filter( ( r ) => r.wlaczone )
				.map( ( r ) => r.pole )
		).toEqual( [ 'nip' ] );
	} );

	it( 'allows moving only within the chosen fields', () => {
		const rows = fieldRows( [ 'nazwa', 'nip' ] );
		expect( rows.map( ( r ) => [ r.wGore, r.wDol ] ) ).toEqual( [
			[ false, true ],
			[ true, false ],
			[ false, false ],
			[ false, false ],
			[ false, false ],
		] );
	} );
} );

describe( 'toggleField', () => {
	it( 'turns a field off, keeping the others in order', () => {
		expect( toggleField( [ 'nazwa', 'nip', 'email' ], 'nip' ) ).toEqual( [
			'nazwa',
			'email',
		] );
	} );

	it( 'turns a field on at the end', () => {
		expect( toggleField( [ 'email', 'nazwa' ], 'nip' ) ).toEqual( [
			'email',
			'nazwa',
			'nip',
		] );
	} );

	it( 'refuses unknown keys', () => {
		expect( toggleField( [ 'nazwa' ], 'messenger' ) ).toEqual( [
			'nazwa',
		] );
	} );
} );

describe( 'moveField', () => {
	it( 'moves a field up and down', () => {
		expect( moveField( [ 'nazwa', 'nip', 'email' ], 'email', -1 ) ).toEqual(
			[ 'nazwa', 'email', 'nip' ]
		);
		expect( moveField( [ 'nazwa', 'nip', 'email' ], 'nazwa', 1 ) ).toEqual(
			[ 'nip', 'nazwa', 'email' ]
		);
	} );

	it( 'leaves the order at the edges and for fields not chosen', () => {
		const pola = [ 'nazwa', 'nip' ];
		expect( moveField( pola, 'nazwa', -1 ) ).toEqual( pola );
		expect( moveField( pola, 'nip', 1 ) ).toEqual( pola );
		expect( moveField( pola, 'email', -1 ) ).toEqual( pola );
	} );
} );
