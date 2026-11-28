import { describe, expect, it } from 'vitest';
import { hasSectionH2, photoRatio, splitClassName } from './layout.js';

describe( 'splitClassName', () => {
	it( 'is the plain split with the photo on the right', () => {
		expect( splitClassName( 'prawo' ) ).toBe( 'sp-split' );
	} );

	it( 'moves the photo left with the DS modifier', () => {
		expect( splitClassName( 'lewo' ) ).toBe(
			'sp-split sp-split--media-left'
		);
	} );

	it( 'is the reading-width text split without media', () => {
		expect( splitClassName( 'brak' ) ).toBe( 'sp-split sp-split--text' );
	} );

	it( 'treats an unknown value as the default', () => {
		expect( splitClassName( undefined ) ).toBe( 'sp-split' );
	} );
} );

describe( 'photoRatio', () => {
	it( 'maps 1:1 to the square frame and anything else to 4:3', () => {
		expect( photoRatio( '1:1' ) ).toBe( 'square' );
		expect( photoRatio( '4:3' ) ).toBe( 'photo' );
		expect( photoRatio( '' ) ).toBe( 'photo' );
	} );
} );

describe( 'hasSectionH2', () => {
	it( 'finds a core/heading H2 (default level) among the inner blocks', () => {
		expect(
			hasSectionH2( [
				{ name: 'pw/section-heading', attributes: {} },
				{ name: 'core/heading', attributes: {} },
			] )
		).toBe( true );
		expect(
			hasSectionH2( [
				{ name: 'core/heading', attributes: { level: 2 } },
			] )
		).toBe( true );
	} );

	it( 'accepts H3 headings and the Sekcja heading block', () => {
		expect(
			hasSectionH2( [
				{ name: 'pw/section-heading', attributes: {} },
				{ name: 'core/heading', attributes: { level: 3 } },
			] )
		).toBe( false );
	} );
} );
