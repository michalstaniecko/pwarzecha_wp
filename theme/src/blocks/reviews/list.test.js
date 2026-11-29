import { describe, expect, it } from 'vitest';
import { fromSelection, moveItem, removeItem, reviewItems } from './list.js';

describe( 'moveItem', () => {
	it( 'moves an Opinia one place earlier or later', () => {
		expect( moveItem( [ 1, 2, 3 ], 2, -1 ) ).toEqual( [ 2, 1, 3 ] );
		expect( moveItem( [ 1, 2, 3 ], 2, 1 ) ).toEqual( [ 1, 3, 2 ] );
	} );

	it( 'keeps the list at its ends and for an unknown ID', () => {
		expect( moveItem( [ 1, 2, 3 ], 1, -1 ) ).toEqual( [ 1, 2, 3 ] );
		expect( moveItem( [ 1, 2, 3 ], 3, 1 ) ).toEqual( [ 1, 2, 3 ] );
		expect( moveItem( [ 1, 2, 3 ], 9, 1 ) ).toEqual( [ 1, 2, 3 ] );
	} );

	it( 'does not mutate the attribute', () => {
		const ids = [ 1, 2 ];
		moveItem( ids, 1, 1 );
		expect( ids ).toEqual( [ 1, 2 ] );
	} );
} );

describe( 'removeItem', () => {
	it( 'removes one Opinia and keeps the order of the rest', () => {
		expect( removeItem( [ 4, 2, 7 ], 2 ) ).toEqual( [ 4, 7 ] );
		expect( removeItem( [ 4, 2, 7 ], 9 ) ).toEqual( [ 4, 2, 7 ] );
	} );
} );

describe( 'fromSelection', () => {
	it( 'takes the IDs in the order chosen in the media modal', () => {
		expect( fromSelection( [ { id: 5 }, { id: 3 }, { id: 8 } ] ) ).toEqual(
			[ 5, 3, 8 ]
		);
	} );

	it( 'drops entries without an ID and duplicates', () => {
		expect( fromSelection( [ { id: 5 }, {}, null, { id: 5 } ] ) ).toEqual( [
			5,
		] );
		expect( fromSelection( undefined ) ).toEqual( [] );
	} );
} );

describe( 'reviewItems', () => {
	it( 'pairs IDs with their alt and flags a missing alt', () => {
		const media = {
			1: { alt_text: 'Świetne zajęcia' },
			2: { alt_text: '  ' },
		};
		expect( reviewItems( [ 1, 2, 3 ], ( id ) => media[ id ] ) ).toEqual( [
			{ id: 1, alt: 'Świetne zajęcia', missingAlt: false, loaded: true },
			{ id: 2, alt: '', missingAlt: true, loaded: true },
			{ id: 3, alt: '', missingAlt: false, loaded: false },
		] );
	} );
} );
