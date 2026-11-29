/**
 * FAQ on the front (#67): native <details>/<summary>, keyboard only, no JS of the block.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const item = ( pytanie: string, odpowiedz: string ) =>
	`<!-- wp:pw/faq-item {"pytanie":"${ pytanie }"} --><!-- wp:paragraph --><p>${ odpowiedz }</p><!-- /wp:paragraph --><!-- /wp:pw/faq-item -->`;

let pageId = 0;
let pageUrl = '';

test.describe( 'FAQ (pw/faq)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	test.beforeAll( async ( { requestUtils } ) => {
		const page = await requestUtils.createPage( {
			title: 'FAQ e2e',
			status: 'publish',
			content:
				'<!-- wp:pw/faq {"pierwszeOtwarte":false} -->' +
				item( 'Co zabrać na trening?', 'Wygodny strój i wodę.' ) +
				item( 'Od ilu lat?', 'Od 4 lat.' ) +
				'<!-- /wp:pw/faq -->',
		} );
		pageId = page.id;
		pageUrl = page.link;
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/pages/${ pageId }`,
			params: { force: true },
		} );
	} );

	test( 'opens and closes with the keyboard, with a visible focus ring', async ( {
		page,
	} ) => {
		await page.goto( pageUrl );
		const first = page.locator( '.sp-faq__item' ).first();
		const summary = first.locator( 'summary' );
		const answer = first.getByText( 'Wygodny strój i wodę.' );

		await expect( first ).not.toHaveAttribute( 'open' );
		await expect( answer ).toBeHidden();

		await summary.focus();
		// Move focus away and back with Tab so :focus-visible applies as for a keyboard user.
		await page.keyboard.press( 'Shift+Tab' );
		await page.keyboard.press( 'Tab' );
		await expect( summary ).toBeFocused();
		const outline = await summary.evaluate( ( el ) => {
			const style = getComputedStyle( el );
			return { style: style.outlineStyle, width: style.outlineWidth };
		} );
		expect( outline.style ).not.toBe( 'none' );
		expect( outline.width ).not.toBe( '0px' );

		await page.keyboard.press( 'Enter' );
		await expect( first ).toHaveAttribute( 'open' );
		await expect( answer ).toBeVisible();

		await page.keyboard.press( 'Space' );
		await expect( first ).not.toHaveAttribute( 'open' );
		await expect( answer ).toBeHidden();

		await expect( first.locator( 'summary > h3.sp-faq__q' ) ).toHaveText(
			'Co zabrać na trening?'
		);
		await expect( first.locator( '.sp-faq__chev' ) ).toHaveAttribute(
			'aria-hidden',
			'true'
		);
	} );

	test( 'adds no script of its own', async ( { page } ) => {
		await page.goto( pageUrl );
		const scripts = await page
			.locator( 'script[src]' )
			.evaluateAll( ( els ) =>
				els.map( ( el ) => el.getAttribute( 'src' ) ?? '' )
			);
		expect(
			scripts.filter( ( src ) => src.includes( '/blocks/faq' ) )
		).toEqual( [] );
	} );
} );

test.describe( 'FAQ chevron on Sekcja light and navy (odbiór M3)', () => {
	test.use( { storageState: { cookies: [], origins: [] } } );

	for ( const state of [ 'light', 'navy' ] ) {
		test( `the closed chevron circle stands out from the ${ state } background`, async ( {
			page,
		} ) => {
			await page.goto( '/?pw_styleguide=1&group=faq', {
				waitUntil: 'load',
			} );
			const chev = page
				.locator(
					`[data-sg-state="${ state }"] .sp-faq__item:not([open]) .sp-faq__chev`
				)
				.first();
			const { circle, behind } = await chev.evaluate( ( el ) => {
				let node = el.parentElement;
				let bg = 'rgba(0, 0, 0, 0)';
				while ( node ) {
					bg = getComputedStyle( node ).backgroundColor;
					if ( bg !== 'rgba(0, 0, 0, 0)' && bg !== 'transparent' ) {
						break;
					}
					node = node.parentElement;
				}
				return {
					circle: getComputedStyle( el ).backgroundColor,
					behind: bg,
				};
			} );
			expect( behind ).not.toBe( 'rgba(0, 0, 0, 0)' );
			expect( circle ).not.toBe( behind );
		} );
	}
} );
