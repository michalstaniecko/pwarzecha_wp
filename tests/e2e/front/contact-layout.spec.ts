/**
 * pw/contact icon (odbiór M3): disc 52 px and glyph 26 px as in the DS bundle (B:413–414), not the
 * shared icon-box / icon-large tokens (56 / 28) of pw/video and pw/icon-tile.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const GROUP = '/?pw_styleguide=1&group=contact';

test.describe( 'Kontakt icon size (pw/contact)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'icon disc is 52 px and the glyph 26 px', async ( { page } ) => {
		await page.goto( GROUP, { waitUntil: 'load' } );

		const sizes = await page
			.locator( '[data-sg-state="pelne"] .sp-contact__icon' )
			.first()
			.evaluate( ( disc ) => {
				const box = ( el: Element ) => {
					const { width, height } = el.getBoundingClientRect();
					return [ Math.round( width ), Math.round( height ) ];
				};
				return {
					disc: box( disc ),
					glyph: box( disc.querySelector( '.sp-icon' )! ),
				};
			} );

		expect( sizes ).toEqual( { disc: [ 52, 52 ], glyph: [ 26, 26 ] } );
	} );

	test( 'the e-mail breaks only after the @', async ( { page } ) => {
		await page.goto( GROUP, { waitUntil: 'load' } );

		const value = page.locator(
			'[data-sg-state="pelne"] a[href="mailto:kontakt@pwarzecha.pl"] .sp-contact__value'
		);
		await expect( value ).toHaveText( 'kontakt@pwarzecha.pl' );
		await expect( value.locator( 'wbr' ) ).toHaveCount( 1 );
	} );
} );
