/**
 * Layout of the pw/passes grid (odbiór M3): four Karnety stay in two rows of two at every
 * container width from 900 px. In one row of four (~280 px each at 1440 px) the names
 * („Dwa razy w tygodniu”) and the CTA („Zapisz dziecko”) broke onto two lines.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const GROUP = '/?pw_styleguide=1&group=passes';

test.describe( 'Karnety grid layout (pw/passes)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	for ( const width of [ 1024, 1440 ] ) {
		test( `puts four Karnety in two columns at ${ width } px`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( GROUP, { waitUntil: 'load' } );

			const grid = page.locator(
				'[data-sg-state="cztery"] .sp-pass-grid'
			);
			const tracks = await grid.evaluate(
				( el ) =>
					getComputedStyle( el ).gridTemplateColumns.split( ' ' )
						.length
			);
			expect( tracks ).toBe( 2 );

			const lefts = await grid
				.locator( '.sp-pass' )
				.evaluateAll( ( cards ) =>
					cards.map( ( card ) =>
						Math.round( card.getBoundingClientRect().left )
					)
				);
			expect( new Set( lefts ).size ).toBe( 2 );
		} );
	}
} );
