/**
 * Film facade on the front (#64, ADR 0008): nothing from Google/YouTube before the click, the
 * `pw/facade` module swaps in the youtube-nocookie.com iframe on Enter, and it is the only
 * script the theme adds to the page.
 */
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const ID = 'dQw4w9WgXcQ';
const THIRD_PARTY =
	/(^|\.)(google|googleapis|gstatic|googletagmanager|doubleclick|youtube|youtube-nocookie|ytimg)\.[a-z.]+$/;

// ADR 0005/0008: the facade and the site navigation (#78) are the only front-end JS of the theme.
const NAVIGATION_OR_FACADE =
	/^\/wp-content\/themes\/pw-theme\/build\/(facade\/index\.js|blocks\/site-nav\/)/;

let postUrl = '';
let postId = 0;
let pageUrl = '';
let pageId = 0;

/**
 * Records requests to Google/YouTube; the iframe request itself is answered locally so the test
 * does not depend on the network.
 *
 * @param page Playwright page.
 */
async function watchThirdParty( page: Page ) {
	const requests: string[] = [];
	page.on( 'request', ( request ) => {
		if ( THIRD_PARTY.test( new URL( request.url() ).hostname ) ) {
			requests.push( request.url() );
		}
	} );
	await page.route( /youtube-nocookie\.com/, ( route ) =>
		route.fulfill( {
			contentType: 'text/html',
			body: '<title>player</title>',
		} )
	);
	return requests;
}

test.describe( 'Film facade (pw/video)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test.beforeAll( async ( { requestUtils } ) => {
		const post = await requestUtils.createPost( {
			title: 'Film e2e',
			status: 'publish',
			content: `<!-- wp:pw/video {"youtubeId":"${ ID }","tytul":"Trening w parach","meta":"2:30"} /-->`,
		} );
		postId = post.id;
		postUrl = post.link;
		const plain = await requestUtils.createPage( {
			title: 'Bez filmu e2e',
			status: 'publish',
			content:
				'<!-- wp:paragraph --><p>Bez filmu.</p><!-- /wp:paragraph -->',
		} );
		pageId = plain.id;
		pageUrl = plain.link;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/posts/${ postId }`,
			params: { force: true },
		} );
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/pages/${ pageId }`,
			params: { force: true },
		} );
	} );

	test( 'requests nothing from Google or YouTube before the click', async ( {
		page,
	} ) => {
		const requests = await watchThirdParty( page );

		await page.goto( postUrl, { waitUntil: 'load' } );

		await expect(
			page.getByRole( 'button', {
				name: 'Odtwórz film: Trening w parach',
			} )
		).toBeVisible();
		await expect( page.locator( 'iframe' ) ).toHaveCount( 0 );
		expect( requests ).toEqual( [] );
	} );

	test( 'Enter on the play button swaps in the nocookie iframe and focuses it', async ( {
		page,
	} ) => {
		const requests = await watchThirdParty( page );
		await page.goto( postUrl, { waitUntil: 'load' } );

		const button = page.getByRole( 'button', {
			name: 'Odtwórz film: Trening w parach',
		} );
		await button.focus();
		await page.keyboard.press( 'Enter' );

		const iframe = page.locator( '.sp-video > iframe' );
		await expect( iframe ).toHaveAttribute(
			'src',
			`https://www.youtube-nocookie.com/embed/${ ID }?autoplay=1`
		);
		await expect( iframe ).toHaveAttribute( 'title', 'Trening w parach' );
		await expect( iframe ).toBeFocused();
		await expect( button ).toHaveCount( 0 );
		expect(
			requests.every( ( url ) =>
				url.startsWith( 'https://www.youtube-nocookie.com/' )
			)
		).toBe( true );
	} );

	test( 'loads only pw/facade and the navigation, and pw/facade only where a film is', async ( {
		page,
	} ) => {
		const ownScripts = async ( url: string ) => {
			await page.goto( url, { waitUntil: 'load' } );
			const scripts = await page
				.locator( 'script[src]' )
				.evaluateAll( ( nodes ) =>
					nodes.map( ( node ) => ( {
						src: new URL(
							node.getAttribute( 'src' ) ?? '',
							location.href
						).pathname,
						type: node.getAttribute( 'type' ) ?? '',
					} ) )
				);
			// Theme JS only: plugins (CookieYes) and core (the emoji loader) are not the theme's.
			return scripts.filter( ( { src } ) =>
				src.startsWith( '/wp-content/themes/' )
			);
		};

		const withFilm = await ownScripts( postUrl );
		expect( withFilm ).toContainEqual( {
			src: '/wp-content/themes/pw-theme/build/facade/index.js',
			type: 'module',
		} );
		for ( const { src } of withFilm ) {
			expect( src ).toMatch( NAVIGATION_OR_FACADE );
		}

		const withoutFilm = await ownScripts( pageUrl );
		for ( const { src } of withoutFilm ) {
			expect( src ).toMatch( NAVIGATION_OR_FACADE );
			expect( src ).not.toContain( '/build/facade/' );
		}
	} );
} );
