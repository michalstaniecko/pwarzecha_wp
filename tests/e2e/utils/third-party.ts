/**
 * Third-party requests of the e2e specs (ADR 0008: Google/YouTube only behind facades, after a
 * click). One watcher for the styleguide and the facade specs.
 */
import type { Page } from '@playwright/test';

/**
 * Hosts that must not be contacted before the visitor asks for the content.
 */
export const THIRD_PARTY =
	/(^|\.)(google|googleapis|gstatic|googletagmanager|doubleclick|youtube|youtube-nocookie|ytimg)\.[a-z.]+$/;

/**
 * Records every request to a THIRD_PARTY host. Requests matching `stub` (the facade's iframe)
 * are answered locally, so the test does not depend on the network – they are still recorded.
 *
 * @param page   Playwright page.
 * @param [stub] URLs answered with an empty local page.
 * @return The live list of recorded URLs.
 */
export async function watchThirdParty(
	page: Page,
	stub?: RegExp
): Promise< string[] > {
	const requests: string[] = [];
	page.on( 'request', ( request ) => {
		if ( THIRD_PARTY.test( new URL( request.url() ).hostname ) ) {
			requests.push( request.url() );
		}
	} );
	if ( stub ) {
		await page.route( stub, ( route ) =>
			route.fulfill( {
				contentType: 'text/html',
				body: '<title>stub</title>',
			} )
		);
	}
	return requests;
}
