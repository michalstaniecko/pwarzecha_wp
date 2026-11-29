/**
 * Gap of pw/social (odbiór M3): as in the DS (`.sp-social { gap: fluid-spacing-20 }`), the same
 * in every context – a section and the footer („stopka”).
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

test.describe( 'Social gap (pw/social)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'uses spacing 20 in the section and the footer contexts', async ( {
		page,
	} ) => {
		await page.goto( '/?pw_styleguide=1&group=social', {
			waitUntil: 'load',
		} );
		const gaps = await page
			.locator( '[data-sg-state] .sp-social' )
			.evaluateAll( ( els ) =>
				els.map( ( el ) => [
					el
						.closest( '[data-sg-state]' )!
						.getAttribute( 'data-sg-state' ),
					getComputedStyle( el ).columnGap,
				] )
			);
		const states = gaps.map( ( [ state ] ) => state );
		expect( states ).toEqual(
			expect.arrayContaining( [
				'pelne',
				'sekcja-light',
				'navy',
				'stopka',
			] )
		);
		for ( const [ , gap ] of gaps ) {
			expect( gap ).toBe( '8px' );
		}
	} );
} );
