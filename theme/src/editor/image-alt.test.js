import { describe, expect, it } from 'vitest';
import { needsAltWarning } from './image-alt.js';

describe( 'needsAltWarning', () => {
	it( 'warns about a chosen photo without alternative text (#65)', () => {
		expect( needsAltWarning( 'core/image', { url: 'a.jpg' } ) ).toBe(
			true
		);
		expect(
			needsAltWarning( 'core/image', { url: 'a.jpg', alt: '   ' } )
		).toBe( true );
	} );

	it( 'is quiet once the photo has alternative text', () => {
		expect(
			needsAltWarning( 'core/image', { url: 'a.jpg', alt: 'Trening' } )
		).toBe( false );
	} );

	it( 'is quiet before a photo is chosen and for other blocks', () => {
		expect( needsAltWarning( 'core/image', {} ) ).toBe( false );
		expect( needsAltWarning( 'core/cover', { url: 'a.jpg' } ) ).toBe(
			false
		);
	} );
} );
