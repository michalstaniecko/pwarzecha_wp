/**
 * Aktualności under `/aktualnosci/%postname%/` (#117, ADR 0016), the structure set by the seed:
 * the second page of the list, a post and a category archive, as a visitor.
 *
 * Shared database: the spec adds only the posts it needs for a second page and deletes them.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

type Post = { id: number; slug: string; link: string };

const POSTS_PER_PAGE = 9;

test.describe( 'Aktualności permalinks', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	const created: number[] = [];

	test.beforeAll( async ( { requestUtils } ) => {
		const published: Post[] = await requestUtils.rest( {
			path: '/wp/v2/posts',
			params: { status: 'publish', per_page: 100, _fields: 'id' },
		} );
		for ( let i = published.length; i <= POSTS_PER_PAGE; i++ ) {
			const post = await requestUtils.createPost( {
				title: `Permalink e2e ${ i }`,
				status: 'publish',
			} );
			created.push( post.id );
		}
	} );

	test.afterAll( async ( { requestUtils } ) => {
		for ( const id of created ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/posts/${ id }`,
				params: { force: true },
			} );
		}
	} );

	test( 'the second page of the list is /aktualnosci/page/2/', async ( {
		page,
	} ) => {
		const response = await page.goto( '/aktualnosci/page/2/' );

		expect( response?.status() ).toBe( 200 );
		await expect( page.locator( 'body' ) ).toHaveClass( /\bpaged-2\b/ );
		await expect( page.locator( 'body' ) ).toHaveClass( /\bblog\b/ );
	} );

	test( 'a post lives at /aktualnosci/<slug>/', async ( {
		page,
		requestUtils,
	} ) => {
		const [ post ]: Post[] = await requestUtils.rest( {
			path: '/wp/v2/posts',
			params: { per_page: 1, _fields: 'id,slug,link' },
		} );
		expect( new URL( post.link ).pathname ).toBe(
			`/aktualnosci/${ post.slug }/`
		);

		const response = await page.goto( `/aktualnosci/${ post.slug }/` );

		expect( response?.status() ).toBe( 200 );
		await expect( page.locator( 'body' ) ).toHaveClass(
			new RegExp( `\\bpostid-${ post.id }\\b` )
		);
	} );

	test( 'a category archive lives at /aktualnosci/category/<slug>/', async ( {
		page,
		requestUtils,
	} ) => {
		const [ category ]: { slug: string; link: string }[] =
			await requestUtils.rest( {
				path: '/wp/v2/categories',
				params: { hide_empty: true, per_page: 1, _fields: 'slug,link' },
			} );
		expect( new URL( category.link ).pathname ).toBe(
			`/aktualnosci/category/${ category.slug }/`
		);

		const response = await page.goto(
			`/aktualnosci/category/${ category.slug }/`
		);

		expect( response?.status() ).toBe( 200 );
		await expect( page.locator( 'body' ) ).toHaveClass( /\bcategory\b/ );
	} );
} );
