import { describe, expect, it } from 'vitest';

import { normalizeAnchor, sectionAllowedBlocks } from './section-settings.js';

describe( 'normalizeAnchor', () => {
	it( 'keeps a valid anchor', () => {
		expect( normalizeAnchor( 'grafik-2' ) ).toBe( 'grafik-2' );
	} );

	it( 'lowercases and turns spaces into hyphens', () => {
		expect( normalizeAnchor( 'Nasz Grafik' ) ).toBe( 'nasz-grafik' );
	} );

	it( 'transliterates Polish letters', () => {
		expect( normalizeAnchor( 'Zajęcia łódź' ) ).toBe( 'zajecia-lodz' );
	} );

	it( 'drops every other character', () => {
		expect( normalizeAnchor( '#kontakt!<b>' ) ).toBe( 'kontaktb' );
	} );
} );

describe( 'sectionAllowedBlocks', () => {
	it( 'allows every block except a Sekcja, Hero and CtaBar', () => {
		expect(
			sectionAllowedBlocks( [
				'core/paragraph',
				'pw/section',
				'pw/section-heading',
				'pw/hero',
				'pw/cta-bar',
				'pw/video',
			] )
		).toEqual( [ 'core/paragraph', 'pw/section-heading', 'pw/video' ] );
	} );
} );
