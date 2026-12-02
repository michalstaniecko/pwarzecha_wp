/**
 * 404 and search results (#88): Hero without a photo, one H1, the way to the Strony oferty
 * (6 Karty ofert on the 404, links in the empty search list) and Yoast's `noindex` on search.
 * The 6 Strony oferty are created here when the seed has not made them; only those are deleted.
 */
import AxeBuilder from '@axe-core/playwright';
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const WCAG_TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa' ];

// Same order as PW_OFFER_PAGE_SLUGS (theme/inc/helpers/page-url.php).
const OFFER_SLUGS = [
	'samoobrona-dla-dzieci-i-mlodziezy-chorzow',
	'samoobrona-dla-dzieci-i-mlodziezy-katowice',
	'treningi-indywidualne-dla-doroslych',
	'treningi-indywidualne-dla-dzieci',
	'zajecia-w-przedszkolach',
	'zajecia-z-samoobrony-dla-dzieci',
];

/**
 * Hides the CookieYes banner (blueprint), which is not under test here.
 *
 * @param page Playwright page.
 */
const hideCookieBanner = ( page: Page ) =>
	page.addStyleTag( {
		content:
			'.cky-consent-container, .cky-overlay, .cky-modal, .cky-btn-revisit-wrapper { display: none !important; }',
	} );

/**
 * Opens a URL as a visitor, checks the status and records console errors.
 *
 * @param page   Playwright page.
 * @param url    URL.
 * @param status Expected HTTP status.
 */
async function open( page: Page, url: string, status: number ) {
	const errors: string[] = [];
	page.on( 'console', ( message ) => {
		// The 404 document itself is logged as a failed resource load.
		if (
			message.type() === 'error' &&
			! message.text().includes( 'status of 404' )
		) {
			errors.push( message.text() );
		}
	} );
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	const response = await page.goto( url );
	expect( response?.status() ).toBe( status );
	await hideCookieBanner( page );
	return errors;
}

/**
 * One H1 in the light Hero, axe WCAG 2.2 AA clean, no console errors.
 *
 * @param page   Playwright page.
 * @param errors Console errors recorded by open().
 */
async function expectHeroAndA11y( page: Page, errors: string[] ) {
	await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
	await expect( page.locator( 'main#tresc .sp-hero--plain h1' ) ).toHaveCount(
		1
	);
	await expect( page.locator( '.sp-hero img' ) ).toHaveCount( 0 );
	await expect( page.locator( '.sp-hero .sp-btn' ) ).toHaveCount( 0 );

	const { violations } = await new AxeBuilder( { page } )
		.withTags( WCAG_TAGS )
		.analyze();
	expect(
		violations.map( ( violation ) => ( {
			id: violation.id,
			targets: violation.nodes.map( ( node ) => node.target.join( ' ' ) ),
		} ) )
	).toEqual( [] );
	expect( errors ).toEqual( [] );
}

test.describe( '404 and search', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	const created: number[] = [];
	const links: string[] = [];

	test.beforeAll( async ( { requestUtils } ) => {
		for ( const slug of OFFER_SLUGS ) {
			const found = await requestUtils.rest< { link: string }[] >( {
				path: '/wp/v2/pages',
				params: { slug, status: 'publish' },
			} );
			if ( found.length > 0 ) {
				links.push( found[ 0 ].link );
				continue;
			}
			const page = await requestUtils.rest< {
				id: number;
				link: string;
			} >( {
				method: 'POST',
				path: '/wp/v2/pages',
				data: {
					slug,
					title: `Samoobrona e2e ${ slug }`,
					status: 'publish',
				},
			} );
			created.push( page.id );
			links.push( page.link );
		}
	} );

	test.afterAll( async ( { requestUtils } ) => {
		for ( const id of created ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/pages/${ id }`,
				params: { force: true },
			} );
		}
	} );

	test( '404: status 404, one H1 and the 6 Karty ofert', async ( {
		page,
	} ) => {
		const errors = await open( page, '/nie-ma-takiej-strony/', 404 );

		await expect( page.locator( 'h1' ) ).toHaveText(
			'Nie znaleziono strony'
		);
		await expect( page.locator( 'main' ) ).toContainText(
			'Sprawdź nasze zajęcia:'
		);
		const cards = page.locator( 'main .sp-grid--3 > article.sp-offer' );
		await expect( cards ).toHaveCount( 6 );
		await expect( cards.first().locator( 'a.sp-btn' ) ).toHaveAttribute(
			'href',
			links[ 0 ]
		);
		await expectHeroAndA11y( page, errors );
	} );

	test( 'search: results for the query, noindex', async ( { page } ) => {
		const errors = await open( page, '/?s=samoobrona', 200 );

		await expect( page.locator( 'h1' ) ).toHaveText(
			'Wyniki dla: samoobrona'
		);
		await expect(
			page.locator(
				'main .wp-block-post-template.is-style-sp-results > li h2 a'
			)
		).not.toHaveCount( 0 );
		await expect(
			page.locator( '.wp-block-query-no-results' )
		).toHaveCount( 0 );
		await expect( page.locator( '.sp-breadcrumbs-bar' ) ).toHaveCount( 0 );
		await expect( page.locator( 'meta[name="robots"]' ) ).toHaveAttribute(
			'content',
			/noindex/
		);
		await expectHeroAndA11y( page, errors );
	} );

	test( 'search without results: empty list with links to the Strony oferty', async ( {
		page,
	} ) => {
		const errors = await open( page, '/?s=zzzz', 200 );

		await expect( page.locator( 'h1' ) ).toHaveText( 'Wyniki dla: zzzz' );
		const empty = page.locator( 'main .wp-block-query-no-results' );
		await expect( empty ).toBeVisible();
		await expect( empty.locator( '.sp-empty__links a' ) ).toHaveCount( 6 );
		await expect(
			empty.locator( '.sp-empty__links a' ).first()
		).toHaveAttribute( 'href', links[ 0 ] );
		await expect( page.locator( 'meta[name="robots"]' ) ).toHaveAttribute(
			'content',
			/noindex/
		);
		await expectHeroAndA11y( page, errors );
	} );

	test( 'search escapes the query in the H1', async ( { page } ) => {
		const query = '<img src=x onerror=alert(1)>';
		let dialog = false;
		page.on( 'dialog', ( d ) => {
			dialog = true;
			void d.dismiss();
		} );
		await open( page, `/?s=${ encodeURIComponent( query ) }`, 200 );

		await expect( page.locator( 'h1' ) ).toHaveText(
			`Wyniki dla: ${ query }`
		);
		await expect( page.locator( 'h1 img' ) ).toHaveCount( 0 );
		expect( dialog ).toBe( false );
	} );
} );
