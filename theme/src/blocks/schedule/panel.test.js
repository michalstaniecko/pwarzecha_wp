import { describe, expect, it } from 'vitest';
import { grafikEditUrl, lokalizacjaOptions } from './panel.js';

const lok = ( id, rendered ) => ( { id, title: { rendered } } );

describe( 'lokalizacjaOptions', () => {
	it( 'starts with the page default, then the Lokalizacje in REST order', () => {
		expect(
			lokalizacjaOptions( [ lok( 4, 'Chorzów' ), lok( 9, 'Katowice' ) ] )
		).toEqual( [
			{ value: '', label: 'Domyślnie: Lokalizacja strony' },
			{ value: '4', label: 'Chorzów' },
			{ value: '9', label: 'Katowice' },
		] );
	} );

	it( 'decodes entities, names untitled ones by id and keeps an unknown chosen id', () => {
		expect(
			lokalizacjaOptions(
				[ lok( 4, 'A &amp; <b>B</b>' ), lok( 5, '' ) ],
				12
			)
		).toEqual( [
			{ value: '', label: 'Domyślnie: Lokalizacja strony' },
			{ value: '4', label: 'A & B' },
			{ value: '5', label: '(bez tytułu) #5' },
			{ value: '12', label: 'Lokalizacja #12' },
		] );
	} );

	it( 'has only the default while loading', () => {
		expect( lokalizacjaOptions( null ) ).toEqual( [
			{ value: '', label: 'Domyślnie: Lokalizacja strony' },
		] );
	} );
} );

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
