/**
 * Templates and parts (#85): front page (`front-page.html`, no breadcrumbs) and a page
 * (`page.html`, breadcrumbs above the content) have the header, the footer and one `<main>`,
 * pass axe and the skip link works. Smoke only – the blocks' look is covered by the styleguide
 * (group „Części szablonu”).
 */
import AxeBuilder from '@axe-core/playwright';
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const WCAG_TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa' ];

// CookieYes (blueprint) shows a fixed banner over the page; it is not under test here.
const hideCookieBanner = ( page: Page ) =>
	page.addStyleTag( {
		content:
			'.cky-consent-container, .cky-overlay, .cky-modal, .cky-btn-revisit-wrapper { display: none !important; }',
	} );

/**
 * Opens a URL as a visitor and records console errors.
 *
 * @param page Playwright page.
 * @param url  URL.
 */
async function open( page: Page, url: string ) {
	const errors: string[] = [];
	page.on( 'console', ( message ) => {
		if ( message.type() === 'error' ) {
			errors.push( message.text() );
		}
	} );
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	const response = await page.goto( url );
	expect( response?.status() ).toBe( 200 );
	await hideCookieBanner( page );
	return errors;
}

/**
 * Header, footer, one main; no console errors; axe WCAG 2.2 AA clean.
 *
 * @param page   Playwright page.
 * @param errors Console errors recorded by open().
 */
async function expectSkeleton( page: Page, errors: string[] ) {
	await expect( page.locator( 'main' ) ).toHaveCount( 1 );
	await expect( page.locator( 'main#tresc' ) ).toHaveCount( 1 );
	await expect( page.getByRole( 'banner' ) ).toHaveCount( 1 );
	await expect( page.getByRole( 'contentinfo' ) ).toHaveCount( 1 );
	await expect( page.locator( 'header.sp-header .sp-logo' ) ).toBeVisible();
	await expect(
		page.locator( 'footer.sp-footer .sp-footer__grid' )
	).toBeVisible();
	await expect(
		page.locator( '.sp-footer__legal' ).getByText( /^© \d{4} / )
	).toBeVisible();
	await expect( page.getByText( 'Regulamin zajęć' ) ).toHaveCount( 0 );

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

test.describe( 'Templates', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	let pageId = 0;
	let pageUrl = '';

	test.beforeAll( async ( { requestUtils } ) => {
		const created = await requestUtils.createPage( {
			title: 'Szablon strony e2e',
			status: 'publish',
			content:
				'<!-- wp:paragraph --><p>Treść strony e2e. <a href="#e2e">Link w treści</a></p><!-- /wp:paragraph -->',
		} );
		pageId = created.id;
		pageUrl = created.link;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/pages/${ pageId }`,
			params: { force: true },
		} );
	} );

	test( 'front page: header, footer, one main, no breadcrumbs', async ( {
		page,
	} ) => {
		const errors = await open( page, '/' );

		await expectSkeleton( page, errors );
		await expect( page.locator( '.sp-breadcrumbs-bar' ) ).toHaveCount( 0 );
	} );

	test( 'page: breadcrumbs between the header and the content', async ( {
		page,
	} ) => {
		const errors = await open( page, pageUrl );

		await expectSkeleton( page, errors );
		const crumbs = page.locator(
			'.sp-site-header ~ .wp-block-template-part > .sp-breadcrumbs-bar'
		);
		await expect( crumbs ).toBeVisible();
		await expect( crumbs.locator( '[aria-current]' ) ).toHaveText(
			'Szablon strony e2e'
		);
		await expect(
			page.locator(
				'.wp-block-template-part:has(.sp-breadcrumbs-bar) + main'
			)
		).toContainText( 'Treść strony e2e.' );
	} );

	test( 'skip link is the first stop and jumps to the main content', async ( {
		page,
	} ) => {
		await open( page, pageUrl );

		await page.keyboard.press( 'Tab' );
		const skip = page.locator( 'a#wp-skip-link' );
		await expect( skip ).toBeFocused();
		await expect( skip ).toHaveAttribute( 'href', '#tresc' );
		await page.keyboard.press( 'Enter' );

		await expect( page ).toHaveURL( /#tresc$/ );
		// The next Tab continues from <main>: the first link of the content, not the menu.
		await page.keyboard.press( 'Tab' );
		await expect(
			page
				.locator( 'main' )
				.getByRole( 'link', { name: 'Link w treści' } )
		).toBeFocused();
	} );

	test( 'menu bar sticks to the top, the topbar scrolls away', async ( {
		page,
	} ) => {
		await page.setViewportSize( { width: 1280, height: 600 } );
		await open( page, pageUrl );
		await page.evaluate( () => {
			document.querySelector( 'main' )!.style.minHeight = '4000px';
			window.scrollTo( 0, 1500 );
		} );

		await expect
			.poll( async () =>
				page
					.locator( 'header.sp-header' )
					.evaluate( ( el ) => el.getBoundingClientRect().top )
			)
			.toBe( 0 );
		expect(
			await page
				.locator( '.sp-topbar' )
				.evaluate( ( el ) => el.getBoundingClientRect().bottom )
		).toBeLessThan( 0 );
	} );

	test( 'header and footer stay inside their columns from 320 px, also with a long site name', async ( {
		page,
	} ) => {
		// Playground's site name „My WordPress Website” is longer than the client's.
		for ( const width of [ 320, 375, 1280 ] ) {
			await page.setViewportSize( { width, height: 800 } );
			await open( page, pageUrl );

			const layout = await page.evaluate( () => {
				const box = ( selector: string ) =>
					document.querySelector( selector )!.getBoundingClientRect();
				const bar = document.querySelector( '.sp-header__bar' )!;
				const padding = parseFloat(
					getComputedStyle( bar ).paddingRight
				);
				return {
					page: document.documentElement.scrollWidth,
					barEnd: bar.getBoundingClientRect().right - padding,
					headerEnd: Math.max(
						...[ ...bar.querySelectorAll( 'a, summary, button' ) ]
							.filter( ( el ) => el.getClientRects().length )
							.filter(
								( el ) =>
									! el.closest(
										'.sp-menu__panel, .sp-nav__sub'
									)
							)
							.map( ( el ) => el.getBoundingClientRect().right )
					),
					brandEnd: box( '.sp-footer__brand' ).right,
					logoEnd: box( '.sp-footer__brand .sp-logo' ).right,
				};
			} );

			expect( layout.page, `${ width }: no horizontal scroll` ).toBe(
				width
			);
			expect(
				layout.headerEnd,
				`${ width }: header buttons inside the bar`
			).toBeLessThanOrEqual( layout.barEnd + 0.5 );
			expect(
				layout.logoEnd,
				`${ width }: footer logo inside the brand column`
			).toBeLessThanOrEqual( layout.brandEnd + 0.5 );
		}
	} );
} );
