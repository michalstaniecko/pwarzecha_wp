/**
 * Site map (#30, #93): every link of the main menu and the footer points to a seeded page by ID
 * and answers 200 – no dead links, no `#` placeholders, no hubs.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

test.use( { storageState: { cookies: [], origins: [] } } );

/** Pages of the menus (#30): 6 Strony oferty + Na skróty + the privacy link. */
const PATHS = [
	'/samoobrona-dla-dzieci-i-mlodziezy-chorzow/',
	'/samoobrona-dla-dzieci-i-mlodziezy-katowice/',
	'/treningi-indywidualne-dla-doroslych/',
	'/treningi-indywidualne-dla-dzieci/',
	'/zajecia-w-przedszkolach/',
	'/zajecia-z-samoobrony-dla-dzieci/',
	'/trener/',
	'/cennik/',
	'/grafik/',
	'/aktualnosci/',
	'/kontakt/',
	'/polityka-prywatnosci/',
];

test.describe( 'Menu and footer links', () => {
	test( 'link every page of the site map and none of them is dead', async ( {
		page,
		request,
	} ) => {
		await page.goto( '/' );
		const hrefs = await page
			.locator( 'header a[href], footer a[href]' )
			.evaluateAll( ( links ) =>
				links.map( ( link ) => ( link as HTMLAnchorElement ).href )
			);
		const origin = new URL( page.url() ).origin;
		const internal = [
			...new Set(
				hrefs
					.map( ( href ) => new URL( href ) )
					.filter( ( url ) => url.origin === origin )
					.map( ( url ) => url.pathname + url.search )
			),
		];

		expect( hrefs.filter( ( href ) => href.endsWith( '#' ) ) ).toEqual(
			[]
		);
		for ( const path of PATHS ) {
			expect( internal ).toContain( path );
		}
		for ( const path of internal ) {
			const response = await request.get( path );
			expect( response.status(), path ).toBe( 200 );
		}
	} );
} );
