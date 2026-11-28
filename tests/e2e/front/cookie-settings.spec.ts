/**
 * „Zmień ustawienia cookies” pw/cookie-settings (#76): the button reopens the CookieYes
 * preferences (CookieYes from the blueprint). `@plugins` – runs in `test:e2e:all` only.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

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

test.describe( 'Cookie settings button', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test( 'reopens the CookieYes preferences after consent was given @plugins', async ( {
		page,
	} ) => {
		await page.goto( pageUrl );

		// Give consent first, so the banner is gone and only the button can reopen it.
		const banner = page.locator( '.cky-consent-container' );
		await banner
			.getByRole( 'button', { name: /accept|akceptuj/i } )
			.click();
		await expect( banner ).toBeHidden();

		const preferences = page.locator( '#ckyPreferenceCenter' );
		await expect( preferences ).toBeHidden();

		const button = page.getByRole( 'button', {
			name: 'Zmień ustawienia cookies',
		} );
		await expect( button ).toHaveAttribute( 'type', 'button' );
		await button.click();

		await expect( preferences ).toBeVisible();
		await expect( preferences ).toHaveAttribute( 'role', 'dialog' );
	} );
} );
