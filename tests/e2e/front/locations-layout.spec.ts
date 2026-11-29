/**
 * Layout of the pw/locations card (odbiór M3): from a 760 px page container the card puts the
 * preview next to the text (1.4fr / 1fr). With `aspect-ratio` on the preview the tracks must not
 * grow past the card, otherwise `overflow: hidden` clips the right column (name, address).
 */
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const GROUP = '/?pw_styleguide=1&group=locations';

/**
 * Horizontal edges of the card, its text column and the frame around the card.
 *
 * @param page Playwright page.
 */
const edges = ( page: Page ) =>
	page.locator( '[data-sg-state="jedna"] .sp-map' ).evaluate( ( card ) => {
		const right = ( el: Element ) =>
			Math.round( el.getBoundingClientRect().right );
		return {
			card: right( card ),
			body: right( card.querySelector( '.sp-map__body' )! ),
			frame: right( card.closest( '.sg-demo' )! ),
		};
	} );

test.describe( 'Lokalizacja card layout (pw/locations)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	for ( const width of [ 768, 800, 1024 ] ) {
		test( `keeps the text column inside the card at ${ width } px`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( GROUP, { waitUntil: 'load' } );

			const { card, body, frame } = await edges( page );
			expect( body ).toBeLessThanOrEqual( card );
			expect( card ).toBeLessThanOrEqual( frame );
		} );
	}
} );
