import { describe, expect, it } from 'vitest';
import { shouldWarn } from './should-warn.js';

describe( 'shouldWarn', () => {
	it( 'warns about a post without a featured image', () => {
		expect( shouldWarn( { postType: 'post', featuredMedia: 0 } ) ).toBe(
			true
		);
		expect(
			shouldWarn( { postType: 'post', featuredMedia: undefined } )
		).toBe( true );
	} );

	it( 'does not warn about a post with a featured image', () => {
		expect( shouldWarn( { postType: 'post', featuredMedia: 42 } ) ).toBe(
			false
		);
	} );

	it( 'does not warn about a page', () => {
		expect( shouldWarn( { postType: 'page', featuredMedia: 0 } ) ).toBe(
			false
		);
	} );
} );
