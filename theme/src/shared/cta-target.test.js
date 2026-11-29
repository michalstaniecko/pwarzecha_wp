import { describe, expect, it } from 'vitest';
import { ctaTarget, ctaCelFromUrl } from './cta-target.js';

describe( 'ctaTarget', () => {
	it( 'reads `auto`, empty and missing values as the automatic contact target', () => {
		expect( ctaTarget( 'auto' ) ).toEqual( { auto: true, url: '' } );
		expect( ctaTarget( '  ' ) ).toEqual( { auto: true, url: '' } );
		expect( ctaTarget( undefined ) ).toEqual( { auto: true, url: '' } );
	} );

	it( 'reads anything else as an own URL', () => {
		expect( ctaTarget( ' https://example.org/zapisy/ ' ) ).toEqual( {
			auto: false,
			url: 'https://example.org/zapisy/',
		} );
	} );
} );

describe( 'ctaCelFromUrl', () => {
	it( 'stores the trimmed URL, or `auto` when it is cleared', () => {
		expect( ctaCelFromUrl( ' /zapisy/ ' ) ).toBe( '/zapisy/' );
		expect( ctaCelFromUrl( '' ) ).toBe( 'auto' );
	} );
} );
