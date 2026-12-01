/**
 * Main and mobile menu pw/site-nav (#78, ADR 0014): keyboard, click outside, one open group,
 * the mobile panel and the no-JS fallback. Runs in the header part of a page (`parts/header.html`
 * shows the seeded „Menu główne”, `menu-glowne`, by slug – #85) and on the styleguide group.
 */
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

// CookieYes (blueprint) shows a fixed banner over the page; it is not under test here.
const hideCookieBanner = ( page: Page ) =>
	page.addStyleTag( {
		content:
			'.cky-consent-container, .cky-overlay, .cky-modal, .cky-btn-revisit-wrapper { display: none !important; }',
	} );

let pageUrl = '';
let pageId = 0;

test.beforeAll( async ( { requestUtils } ) => {
	const menus = ( await requestUtils.rest( {
		path: '/wp/v2/navigation',
		params: { slug: 'menu-glowne', status: 'publish' },
	} ) ) as Array< { id: number } >;
	expect( menus ).toHaveLength( 1 );

	const created = await requestUtils.createPage( {
		title: 'Menu e2e',
		status: 'publish',
		content: '<!-- wp:paragraph --><p>Menu e2e</p><!-- /wp:paragraph -->',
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

test.describe( 'Menu główne on desktop', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test.beforeEach( async ( { page } ) => {
		await page.setViewportSize( { width: 1280, height: 800 } );
		await page.goto( pageUrl );
		await hideCookieBanner( page );
	} );

	test( 'shows the DS menu without core/navigation or Interactivity API', async ( {
		page,
	} ) => {
		const nav = page.getByRole( 'navigation', { name: 'Menu główne' } );

		await expect( nav ).toBeVisible();
		await expect( nav.locator( 'summary' ) ).toHaveText( [
			'Treningi grupowe',
			'Treningi indywidualne',
			'Dla firm i instytucji',
		] );
		await expect(
			nav.getByRole( 'link', { name: 'Trener' } )
		).toBeVisible();
		await expect( page.locator( '.wp-block-navigation' ) ).toHaveCount( 0 );
		await expect(
			page.locator( 'script[src*="interactivity"]' )
		).toHaveCount( 0 );
	} );

	test( 'Enter opens a group, Escape closes it and returns focus', async ( {
		page,
	} ) => {
		const group = page.locator( '.sp-nav__group' ).first();
		const summary = group.locator( 'summary' );

		await summary.focus();
		await page.keyboard.press( 'Enter' );
		await expect( group ).toHaveAttribute( 'open', '' );

		await page.keyboard.press( 'Tab' );
		await expect(
			group.getByRole( 'link', { name: 'Chorzów' } )
		).toBeFocused();

		await page.keyboard.press( 'Escape' );
		await expect( group ).not.toHaveAttribute( 'open' );
		await expect( summary ).toBeFocused();
	} );

	test( 'a click outside closes the open group', async ( { page } ) => {
		const group = page.locator( '.sp-nav__group' ).first();

		await group.locator( 'summary' ).click();
		await expect( group ).toHaveAttribute( 'open', '' );

		await page.mouse.click( 5, 700 );
		await expect( group ).not.toHaveAttribute( 'open' );
	} );

	test( 'opening a second group closes the first', async ( { page } ) => {
		const groups = page.locator( '.sp-nav__group' );

		await groups.nth( 0 ).locator( 'summary' ).click();
		await groups.nth( 1 ).locator( 'summary' ).click();

		await expect( groups.nth( 0 ) ).not.toHaveAttribute( 'open' );
		await expect( groups.nth( 1 ) ).toHaveAttribute( 'open', '' );
	} );

	test( 'moving focus out of an open group closes it', async ( { page } ) => {
		const group = page.locator( '.sp-nav__group' ).first();

		await group.locator( 'summary' ).focus();
		await page.keyboard.press( 'Enter' );
		await page.keyboard.press( 'Tab' ); // Chorzów
		await page.keyboard.press( 'Tab' ); // Katowice
		await page.keyboard.press( 'Tab' ); // next group

		await expect( group ).not.toHaveAttribute( 'open' );
		await expect(
			page.locator( '.sp-nav__group' ).nth( 1 ).locator( 'summary' )
		).toBeFocused();
	} );
} );

test.describe( 'Menu główne on a phone (375 px)', () => {
	test.use( {
		storageState: { cookies: [], origins: [] },
		viewport: { width: 375, height: 740 },
	} );

	test( 'hamburger opens the panel, groups expand, Escape closes', async ( {
		page,
	} ) => {
		await page.goto( pageUrl );
		await hideCookieBanner( page );
		const menu = page.locator( '.sp-menu' );
		const hamburger = page.locator(
			'.sp-menu > summary[aria-label="Otwórz menu"]'
		);

		await expect(
			page.getByRole( 'navigation', { name: 'Menu główne' } )
		).toBeHidden();
		await hamburger.click();
		await expect( menu ).toHaveAttribute( 'open', '' );
		await expect( page.locator( '.sp-menu__panel' ) ).toBeVisible();
		await expect( page.locator( 'body' ) ).toHaveCSS(
			'overflow',
			'hidden'
		);

		const group = menu.locator( '.sp-menu__group' ).first();
		await group.locator( 'summary' ).click();
		await expect( group ).toHaveAttribute( 'open', '' );
		await expect( menu ).toHaveAttribute( 'open', '' );
		await expect(
			group.getByRole( 'link', { name: 'Katowice' } )
		).toBeVisible();

		await group.getByRole( 'link', { name: 'Katowice' } ).focus();
		await page.keyboard.press( 'Escape' );
		await expect( group ).not.toHaveAttribute( 'open' );
		await page.keyboard.press( 'Escape' );
		await expect( menu ).not.toHaveAttribute( 'open' );
		await expect( hamburger ).toBeFocused();
		await expect( page.locator( 'body' ) ).not.toHaveCSS(
			'overflow',
			'hidden'
		);
	} );
} );

test.describe( 'Menu główne panel height on a phone (375×800)', () => {
	test.use( {
		storageState: { cookies: [], origins: [] },
		viewport: { width: 375, height: 800 },
	} );

	test( 'the open panel fits the space under the header (padding and border included)', async ( {
		page,
	} ) => {
		await page.goto( pageUrl );
		await hideCookieBanner( page );
		await page
			.locator( '.sp-menu > summary[aria-label="Otwórz menu"]' )
			.click();
		const panel = page.locator( '.sp-menu__panel' );
		await expect( panel ).toBeVisible();

		const { height, room } = await panel.evaluate( ( el ) => {
			const header = parseFloat(
				getComputedStyle( el ).getPropertyValue(
					'--wp--custom--size--header'
				)
			);
			return {
				height: el.getBoundingClientRect().height,
				room: window.innerHeight - header,
			};
		} );
		expect( room ).toBe( 800 - 64 );
		expect( height ).toBeLessThanOrEqual( room );
	} );
} );

test.describe( 'Menu główne without JavaScript', () => {
	test.use( {
		storageState: { cookies: [], origins: [] },
		javaScriptEnabled: false,
	} );

	test( 'groups and the mobile panel still open (native <details>)', async ( {
		page,
	} ) => {
		await page.setViewportSize( { width: 1280, height: 800 } );
		await page.goto( pageUrl );
		// CookieYes renders its banner with JS: nothing to hide here.

		const group = page.locator( '.sp-nav__group' ).first();

		await group.locator( 'summary' ).click();
		await expect( group ).toHaveAttribute( 'open', '' );
		await expect(
			group.getByRole( 'link', { name: 'Chorzów' } )
		).toBeVisible();

		await page.setViewportSize( { width: 375, height: 740 } );
		await page
			.locator( '.sp-menu > summary[aria-label="Otwórz menu"]' )
			.click();
		await expect( page.locator( '.sp-menu__panel' ) ).toBeVisible();
	} );
} );

test.describe( 'Menu główne on the styleguide', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'fixture states are kept and the menu reacts to the keyboard', async ( {
		page,
	} ) => {
		await page.goto( '/?pw_styleguide=1&group=site-nav' );
		await hideCookieBanner( page );
		const row = ( state: string ) =>
			page.locator(
				`[data-sg-section="site-nav"] [data-sg-state="${ state }"]`
			);

		await expect(
			row( 'grupa-otwarta' ).locator( '.sp-nav__group' ).first()
		).toHaveAttribute( 'open', '' );
		await expect(
			row( 'panel-otwarty' ).locator( '.sp-menu' )
		).toHaveAttribute( 'open', '' );
		await expect(
			row( 'pozycja-biezaca' ).locator( '.sp-nav a[aria-current="page"]' )
		).toHaveText( 'Cennik' );
		await expect(
			row( 'grupa-biezaca' ).locator(
				'.sp-nav__group.is-current summary'
			)
		).toHaveText( 'Treningi grupowe' );

		const group = row( 'desktop' ).locator( '.sp-nav__group' ).nth( 2 );
		await group.locator( 'summary' ).focus();
		await page.keyboard.press( 'Enter' );
		await expect( group ).toHaveAttribute( 'open', '' );
		await page.keyboard.press( 'Escape' );
		await expect( group ).not.toHaveAttribute( 'open' );
		await expect( group.locator( 'summary' ) ).toBeFocused();
	} );
} );
