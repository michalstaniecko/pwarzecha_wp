/**
 * Map facade of pw/locations on the styleguide (#72, ADR 0008): nothing from Google before the
 * click, the shared `pw/facade` module shows the hidden „Pokaż mapę” button and swaps in the
 * Google Maps iframe (with a title, focused) on click, Enter or Space.
 */
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const GROUP = '/?pw_styleguide=1&group=locations';
const GOOGLE = /(^|\.)(google|googleapis|gstatic)\.[a-z.]+$/;
const NAME = 'Pokaż mapę: Hala MOSiR Katowice';

/**
 * Records requests to Google; the iframe itself is answered locally so the test does not depend
 * on the network (the request is still recorded).
 *
 * @param page Playwright page.
 */
async function watchGoogle( page: Page ) {
	const requests: string[] = [];
	page.on( 'request', ( request ) => {
		if ( GOOGLE.test( new URL( request.url() ).hostname ) ) {
			requests.push( request.url() );
		}
	} );
	await page.route( /^https:\/\/www\.google\.com\/maps/, ( route ) =>
		route.fulfill( {
			contentType: 'text/html',
			body: '<title>map</title>',
		} )
	);
	return requests;
}

/**
 * The row with one Lokalizacja, the map and the film.
 *
 * @param page Playwright page.
 */
const filmRow = ( page: Page ) => page.locator( '[data-sg-state="film"]' );

test.describe( 'Map facade (pw/locations)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'requests nothing from Google before the click', async ( {
		page,
	} ) => {
		const requests = await watchGoogle( page );

		await page.goto( GROUP, { waitUntil: 'load' } );

		await expect(
			filmRow( page ).getByRole( 'button', { name: NAME } )
		).toBeVisible();
		await expect( page.locator( '.sp-map iframe' ) ).toHaveCount( 0 );
		await expect(
			filmRow( page ).getByRole( 'link', { name: /Wyznacz trasę/ } )
		).toHaveAttribute( 'target', '_blank' );
		expect( requests ).toEqual( [] );
	} );

	test( 'the button stays hidden without JavaScript', async ( {
		browser,
	} ) => {
		const context = await browser.newContext( {
			javaScriptEnabled: false,
		} );
		const page = await context.newPage();
		await page.goto( GROUP, { waitUntil: 'load' } );

		await expect( page.locator( '.sp-map__show' ).first() ).toBeHidden();
		await expect(
			page.getByRole( 'link', { name: /Wyznacz trasę/ } ).first()
		).toBeVisible();
		await context.close();
	} );

	test( 'click swaps in the map iframe with a title and focuses it', async ( {
		page,
	} ) => {
		const requests = await watchGoogle( page );
		await page.goto( GROUP, { waitUntil: 'load' } );

		await filmRow( page ).getByRole( 'button', { name: NAME } ).click();

		const iframe = filmRow( page ).locator( '.sp-map__visual > iframe' );
		await expect( iframe ).toHaveAttribute(
			'src',
			'https://www.google.com/maps/embed?pb=!1m18!1m12'
		);
		await expect( iframe ).toHaveAttribute(
			'title',
			'Mapa: Hala MOSiR Katowice'
		);
		await expect( iframe ).toBeFocused();
		await expect(
			filmRow( page ).getByRole( 'link', { name: /Wyznacz trasę/ } )
		).toBeVisible();
		expect(
			requests.every( ( url ) =>
				url.startsWith( 'https://www.google.com/maps/' )
			)
		).toBe( true );
	} );

	for ( const key of [ 'Enter', 'Space' ] ) {
		test( `${ key } on the button swaps in the map iframe`, async ( {
			page,
		} ) => {
			await watchGoogle( page );
			await page.goto( GROUP, { waitUntil: 'load' } );

			const button = page
				.locator( '[data-sg-state="mapa"]' )
				.getByRole( 'button', { name: /^Pokaż mapę: Szkoła/ } );
			await button.focus();
			await page.keyboard.press( key );

			const iframe = page.locator(
				'[data-sg-state="mapa"] .sp-map__visual > iframe'
			);
			await expect( iframe ).toHaveCount( 1 );
			await expect( iframe ).toHaveAttribute(
				'src',
				/^https:\/\/www\.google\.com\/maps\?q=ul\.%20Wolno%C5%9Bci%201.*&output=embed$/
			);
			await expect( iframe ).toHaveAttribute(
				'title',
				'Mapa: Szkoła Podstawowa nr 5 w Chorzowie'
			);
			await expect( iframe ).toBeFocused();
		} );
	}
} );
