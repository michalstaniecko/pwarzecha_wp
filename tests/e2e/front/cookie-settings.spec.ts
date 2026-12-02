/**
 * „Zmień ustawienia cookies” pw/cookie-settings (#76, #108). CookieYes comes from GTM, not from
 * a plugin, so the CMP is a stub that behaves like CookieYes' banner.js: it defines
 * `window.revisitCkyConsent` (the public function that reopens the preferences, here recording its
 * calls) and handles clicks on `.cky-banner-element` itself, delegated from `<body>`.
 */
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

declare global {
	interface Window {
		revisitCkyConsent?: () => void;
		pwRevisits?: number;
	}
}

let pageUrl = '';
let pageId = 0;

test.beforeAll( async ( { requestUtils } ) => {
	const created = await requestUtils.createPage( {
		title: 'Polityka prywatności e2e',
		status: 'publish',
		content:
			'<!-- wp:paragraph --><p>Zgodę możesz zmienić w każdej chwili.</p><!-- /wp:paragraph --><!-- wp:pw/cookie-settings /-->',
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

/**
 * Stub of the CookieYes CMP: counts calls of `window.revisitCkyConsent` and, like banner.js,
 * calls it on a click on `.cky-banner-element` delegated from `<body>`.
 */
const installCmp = () => {
	window.pwRevisits = 0;
	window.revisitCkyConsent = () => {
		window.pwRevisits = ( window.pwRevisits ?? 0 ) + 1;
	};
	const delegate = () =>
		document.body.addEventListener( 'click', ( event ) => {
			if (
				event.target instanceof Element &&
				event.target.matches(
					'.cky-banner-element, .cky-banner-element *'
				)
			) {
				window.revisitCkyConsent?.();
			}
		} );
	if ( document.body ) {
		delegate();
	} else {
		document.addEventListener( 'DOMContentLoaded', delegate );
	}
};

const revisits = ( page: Page ) => page.evaluate( () => window.pwRevisits );

// The footer (M5) has its own button; these tests use the one in the page content.
const settingsButton = ( page: Page ) =>
	page.locator( 'main .wp-block-pw-cookie-settings' );

test.describe( 'Cookie settings button', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'stays hidden without a CMP, so there is no dead button', async ( {
		page,
	} ) => {
		await page.goto( pageUrl, { waitUntil: 'load' } );

		await expect( settingsButton( page ) ).toHaveCount( 1 );
		await expect( settingsButton( page ) ).toBeHidden();
		await expect(
			page.locator( 'footer .wp-block-pw-cookie-settings' )
		).toBeHidden();
	} );

	test( 'opens the CookieYes preferences when the CMP is already loaded', async ( {
		page,
	} ) => {
		await page.addInitScript( installCmp );
		await page.goto( pageUrl );

		const button = page.getByRole( 'button', {
			name: 'Zmień ustawienia cookies',
		} );
		await expect( button ).toBeVisible();
		await expect( button ).toHaveAttribute( 'type', 'button' );

		await button.click();

		// Once: CookieYes handles the click, the theme only reveals the button.
		expect( await revisits( page ) ).toBe( 1 );
	} );

	test( 'appears when the CMP loads later (GTM), on its cookieyes_banner_load event', async ( {
		page,
	} ) => {
		await page.goto( pageUrl, { waitUntil: 'load' } );
		await expect( settingsButton( page ) ).toBeHidden();

		await page.evaluate( installCmp );
		await page.evaluate( () =>
			document.dispatchEvent( new CustomEvent( 'cookieyes_banner_load' ) )
		);

		const button = page.getByRole( 'button', {
			name: 'Zmień ustawienia cookies',
		} );
		await expect( button ).toBeVisible();
		await button.click();
		expect( await revisits( page ) ).toBe( 1 );
	} );
} );
