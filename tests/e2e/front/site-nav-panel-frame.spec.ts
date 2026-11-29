/**
 * Styleguide only (odbiór M3): the open mobile menu panel in the „Mobile – panel otwarty,
 * grupa rozwinięta” row of the site-nav group stays inside its row frame. The block sizes the
 * panel from the viewport (100dvh minus the header), so the demo gives it a fixed height.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const GROUP = '/?pw_styleguide=1&group=site-nav';

test.describe( 'Styleguide mobile menu panel frame (pw/site-nav)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	for ( const [ width, height ] of [
		[ 1440, 900 ],
		[ 375, 800 ],
	] ) {
		test( `keeps the open panel inside its row at ${ width }×${ height }`, async ( {
			page,
		} ) => {
			await page.setViewportSize( { width, height } );
			await page.goto( GROUP, { waitUntil: 'load' } );

			const panel = page.locator(
				'[data-sg-state="panel-otwarty"] .sp-menu__panel'
			);
			await expect( panel ).toBeVisible();

			const { bottom, frame } = await panel.evaluate( ( el ) => ( {
				bottom: Math.round( el.getBoundingClientRect().bottom ),
				frame: Math.round(
					el.closest( '.sg-row' )!.getBoundingClientRect().bottom
				),
			} ) );
			expect( bottom ).toBeLessThanOrEqual( frame );
		} );
	}
} );
