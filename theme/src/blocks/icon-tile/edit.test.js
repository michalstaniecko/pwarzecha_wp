import { describe, expect, it } from 'vitest';
import {
	MAX_AKCJE,
	addAkcja,
	akcjaPreview,
	canAddAkcja,
	removeAkcja,
	updateAkcja,
} from './akcje.js';

const telefon = { typ: 'telefon' };
const email = { typ: 'email' };

describe( 'action repeater', () => {
	it( 'allows at most 2 actions', () => {
		expect( MAX_AKCJE ).toBe( 2 );
		expect( canAddAkcja( [] ) ).toBe( true );
		expect( canAddAkcja( [ telefon ] ) ).toBe( true );
		expect( canAddAkcja( [ telefon, email ] ) ).toBe( false );
	} );

	it( 'adds an action of the given type', () => {
		expect( addAkcja( [ telefon ], 'email' ) ).toEqual( [
			telefon,
			email,
		] );
		expect( addAkcja( [], 'link' ) ).toEqual( [
			{ typ: 'link', tekst: '', url: '' },
		] );
	} );

	it( 'does not add a third action', () => {
		const akcje = [ telefon, email ];
		expect( addAkcja( akcje, 'link' ) ).toBe( akcje );
	} );

	it( 'treats a longer stored list as full and keeps it as is', () => {
		const akcje = [ telefon, email, telefon ];
		expect( canAddAkcja( akcje ) ).toBe( false );
		expect( addAkcja( akcje, 'link' ) ).toBe( akcje );
	} );

	it( 'removes an action by index', () => {
		expect( removeAkcja( [ telefon, email ], 0 ) ).toEqual( [ email ] );
	} );

	it( 'changing the type to phone or e-mail drops typed text and URL', () => {
		const link = { typ: 'link', tekst: 'Regulamin', url: 'https://x.pl' };
		expect( updateAkcja( [ link ], 0, { typ: 'telefon' } ) ).toEqual( [
			telefon,
		] );
		expect( updateAkcja( [ link ], 0, { tekst: 'Zasady' } ) ).toEqual( [
			{ ...link, tekst: 'Zasady' },
		] );
	} );
} );

describe( 'akcjaPreview', () => {
	const kontakt = { telefon: '+48 600 100 200', email: '' };

	it( 'shows the phone number from the site data', () => {
		expect( akcjaPreview( telefon, kontakt ) ).toEqual( {
			text: '+48 600 100 200',
			hidden: false,
		} );
	} );

	it( 'marks a contact action without data as hidden on the page', () => {
		expect( akcjaPreview( email, kontakt ) ).toEqual( {
			text: '',
			hidden: true,
		} );
		expect( akcjaPreview( telefon, undefined ).hidden ).toBe( true );
	} );

	it( 'a link shows its own text; without text or URL it is hidden', () => {
		expect(
			akcjaPreview( { typ: 'link', tekst: 'Regulamin', url: '/r' } )
		).toEqual( { text: 'Regulamin', hidden: false } );
		expect(
			akcjaPreview( { typ: 'link', tekst: 'Regulamin' } ).hidden
		).toBe( true );
	} );
} );
