import { describe, expect, it } from 'vitest';
import { previewButtons, umowTarget } from './preview.js';

const KONTAKT = { telefon: '+48 600 000 000', email: 'kontakt@example.com' };

describe( 'previewButtons', () => {
	it( 'shows phone and e-mail from Dane strony by default', () => {
		expect( previewButtons( KONTAKT, { umowPokaz: false } ) ).toEqual( [
			{ variant: 'phone', text: '+48 600 000 000' },
			{ variant: 'email', text: 'kontakt@example.com' },
		] );
	} );

	it( 'puts „Umów…” first when it is on', () => {
		expect(
			previewButtons( KONTAKT, {
				umowPokaz: true,
				umowTekst: 'Umów zajęcia',
			} )[ 0 ]
		).toEqual( { variant: 'primary', text: 'Umów zajęcia' } );
	} );

	it( 'leaves out what Dane strony do not have', () => {
		expect(
			previewButtons( { telefon: '', email: 'a@b.pl' }, {} )
		).toEqual( [ { variant: 'email', text: 'a@b.pl' } ] );
		expect( previewButtons( undefined, {} ) ).toEqual( [] );
	} );
} );

describe( 'umowTarget', () => {
	it( 'is automatic for auto and empty, else the URL', () => {
		expect( umowTarget( 'auto' ) ).toEqual( { auto: true, url: '' } );
		expect( umowTarget( '' ) ).toEqual( { auto: true, url: '' } );
		expect( umowTarget( undefined ) ).toEqual( { auto: true, url: '' } );
		expect( umowTarget( '/zapisy/' ) ).toEqual( {
			auto: false,
			url: '/zapisy/',
		} );
	} );
} );
