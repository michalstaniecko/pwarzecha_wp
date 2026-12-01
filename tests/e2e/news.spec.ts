/**
 * Aktualności templates (#86): the list (`home.html` on the posts page) – 9 NewsCards per page,
 * pagination, empty list – and the post (`single.html`) – one H1, the date in `<time>`,
 * „Inne Aktualności” without the current post. Visitor, axe WCAG 2.2 AA.
 *
 * Shared database: posts that existed before (e.g. the seeded ones) are made private for the
 * spec and published again afterwards; the spec deletes only what it created and restores the
 * reading settings.
 */
import AxeBuilder from '@axe-core/playwright';
import type { Page } from '@playwright/test';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const WCAG_TAGS = [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa' ];

type Settings = {
	show_on_front: string;
	page_on_front: number;
	page_for_posts: number;
};

type Created = { id: number; link: string };

// CookieYes (blueprint) shows a fixed banner over the page; it is not under test here.
const hideCookieBanner = ( page: Page ) =>
	page.addStyleTag( {
		content:
			'.cky-consent-container, .cky-overlay, .cky-modal, .cky-btn-revisit-wrapper { display: none !important; }',
	} );

/**
 * Opens a URL as a visitor; returns the console errors recorded from then on.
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
 * Axe WCAG 2.2 AA violations of the page, as `{ id, targets }`.
 *
 * @param page Playwright page.
 */
async function violations( page: Page ) {
	const results = await new AxeBuilder( { page } )
		.withTags( WCAG_TAGS )
		.analyze();
	return results.violations.map( ( violation ) => ( {
		id: violation.id,
		targets: violation.nodes.map( ( node ) => node.target.join( ' ' ) ),
	} ) );
}

test.describe( 'Aktualności templates', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	let settings: Settings;
	let hidden: number[] = [];
	const pages: Created[] = [];
	const posts: Created[] = [];
	let listUrl = '';

	test.beforeAll( async ( { requestUtils } ) => {
		const all: Settings = await requestUtils.rest( {
			path: '/wp/v2/settings',
		} );
		settings = {
			show_on_front: all.show_on_front,
			page_on_front: all.page_on_front,
			page_for_posts: all.page_for_posts,
		};
		const published: { id: number }[] = await requestUtils.rest( {
			path: '/wp/v2/posts',
			params: { status: 'publish', per_page: 100, _fields: 'id' },
		} );
		hidden = published.map( ( post ) => post.id );
		for ( const id of hidden ) {
			await requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/posts/${ id }`,
				data: { status: 'private' },
			} );
		}

		const front = await requestUtils.createPage( {
			title: 'Start e2e',
			status: 'publish',
		} );
		const list = await requestUtils.createPage( {
			title: 'Aktualności e2e',
			status: 'publish',
			excerpt: 'Zajawka listy e2e.',
		} );
		pages.push( front, list );
		listUrl = list.link;
		await requestUtils.rest( {
			method: 'POST',
			path: '/wp/v2/settings',
			data: {
				show_on_front: 'page',
				page_on_front: front.id,
				page_for_posts: list.id,
			},
		} );
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			method: 'POST',
			path: '/wp/v2/settings',
			data: settings,
		} );
		for ( const post of posts ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/posts/${ post.id }`,
				params: { force: true },
			} );
		}
		for ( const item of pages ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/pages/${ item.id }`,
				params: { force: true },
			} );
		}
		for ( const id of hidden ) {
			await requestUtils.rest( {
				method: 'POST',
				path: `/wp/v2/posts/${ id }`,
				data: { status: 'publish' },
			} );
		}
	} );

	test( 'empty list: the DS empty state, no cards, no pagination', async ( {
		page,
	} ) => {
		const errors = await open( page, listUrl );

		await expect( page.locator( 'h1' ) ).toHaveText( 'Aktualności e2e' );
		const empty = page.locator( 'main .wp-block-query-no-results' );
		await expect( empty ).toBeVisible();
		await expect( empty ).toContainText( 'Nie ma jeszcze Aktualności' );
		await expect( page.locator( '.sp-news' ) ).toHaveCount( 0 );
		await expect(
			page.locator( '.wp-block-query-pagination' )
		).toHaveCount( 0 );
		expect( await violations( page ) ).toEqual( [] );
		expect( errors ).toEqual( [] );
	} );

	test.describe( 'with 10 posts', () => {
		test.beforeAll( async ( { requestUtils } ) => {
			for ( let i = 1; i <= 10; i++ ) {
				posts.push(
					await requestUtils.createPost( {
						title: `Aktualność e2e ${ i }`,
						status: 'publish',
						date: `2026-11-${ String( i ).padStart( 2, '0' ) }T10:00:00`,
						content: `<!-- wp:paragraph --><p>Treść wpisu e2e ${ i }.</p><!-- /wp:paragraph -->`,
					} )
				);
			}
		} );

		test( 'list: 9 cards and pagination, page 2 has the 10th', async ( {
			page,
		} ) => {
			const errors = await open( page, listUrl );

			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			await expect( page.locator( '.sp-hero .sp-lead' ) ).toHaveText(
				'Zajawka listy e2e.'
			);
			const cards = page.locator(
				'main .wp-block-post-template.sp-grid--3 .sp-news'
			);
			await expect( cards ).toHaveCount( 9 );
			await expect( cards.first().locator( 'h3' ) ).toHaveText(
				'Aktualność e2e 10'
			);
			const pagination = page.locator(
				'main .wp-block-query-pagination'
			);
			await expect( pagination ).toBeVisible();
			await expect(
				page.locator( '.wp-block-query-no-results' )
			).toHaveCount( 0 );
			// Three columns on a desktop.
			const tops = await cards.evaluateAll( ( els ) =>
				els
					.slice( 0, 3 )
					.map( ( el ) => el.getBoundingClientRect().top )
			);
			expect( new Set( tops ).size ).toBe( 1 );
			expect( await violations( page ) ).toEqual( [] );
			expect( errors ).toEqual( [] );

			await pagination.getByRole( 'link', { name: 'Następna' } ).click();
			await expect( cards ).toHaveCount( 1 );
			await expect( cards.locator( 'h3' ) ).toHaveText(
				'Aktualność e2e 1'
			);
			await expect(
				pagination.getByRole( 'link', { name: 'Poprzednia' } )
			).toBeVisible();
		} );

		test( 'post: one H1, the date in <time>, other posts without it', async ( {
			page,
		} ) => {
			const current = posts[ 4 ];
			const errors = await open( page, current.link );

			const main = page.locator( 'main#tresc' );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			await expect( main.locator( 'h1' ) ).toHaveText(
				'Aktualność e2e 5'
			);
			await expect(
				main.locator( '.wp-block-post-date time' )
			).toHaveAttribute( 'datetime', /^2026-11-05T10:00:00/ );
			await expect( main.locator( '.sp-prose' ) ).toContainText(
				'Treść wpisu e2e 5.'
			);
			await expect(
				main.locator( '.wp-block-post-featured-image img' )
			).toHaveAttribute( 'fetchpriority', 'high' );

			const others = main.locator( 'section', {
				has: page.getByRole( 'heading', {
					level: 2,
					name: 'Inne Aktualności',
				} ),
			} );
			await expect( others.locator( '.sp-news' ) ).toHaveCount( 3 );
			await expect( others ).not.toContainText( 'Aktualność e2e 5' );
			await expect(
				main.locator( '.sp-cta-band + section' )
			).toHaveClass( /sp-section--light/ );
			expect( await violations( page ) ).toEqual( [] );
			expect( errors ).toEqual( [] );
		} );
	} );
} );
