/**
 * Sekcja in the editor (#55, ADR 0005): insert from a test pattern, duplicate, move up and
 * down, then check the order on the front end. The model for editor tests of Sekcje.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

/** Test pattern: two Sekcje as saved markup (exercises save() and block validation). */
const PATTERN =
	'<!-- wp:pw/section {"tlo":"light","kotwica":"pierwsza"} -->' +
	'<!-- wp:heading --><h2 class="wp-block-heading">Pierwsza</h2><!-- /wp:heading -->' +
	'<!-- /wp:pw/section -->' +
	'<!-- wp:pw/section {"tlo":"navy"} -->' +
	'<!-- wp:heading --><h2 class="wp-block-heading">Druga</h2><!-- /wp:heading -->' +
	'<!-- /wp:pw/section -->';

test.describe( 'Sekcja (pw/section) in the editor', () => {
	/** Page this test created; other pages (seed) stay. */
	let created: number | undefined;

	test.afterEach( async ( { requestUtils } ) => {
		if ( created ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/pages/${ created }`,
				params: { force: true },
			} );
			created = undefined;
		}
	} );

	test( 'insert, duplicate and move keep the order on the front end', async ( {
		admin,
		editor,
		page,
	} ) => {
		await admin.createNewPost( { postType: 'page', title: 'Sekcje e2e' } );
		// The floating block toolbar of the top block can sit under the wp-admin menu, which
		// then swallows the "Move up" click; the fixed top toolbar is never covered.
		await editor.setIsFixedToolbar( true );

		const valid = await page.evaluate( ( markup ) => {
			const blocks = window.wp.blocks.parse( markup );
			window.wp.data
				.dispatch( 'core/block-editor' )
				.insertBlocks( blocks );
			return blocks.every(
				( block: { isValid: boolean } ) => block.isValid
			);
		}, PATTERN );
		expect( valid ).toBe( true );

		const sections = editor.canvas.getByRole( 'document', {
			name: 'Block: Sekcja',
		} );
		await expect( sections ).toHaveCount( 2 );
		// Same classes as the front end.
		await expect( sections.first() ).toHaveClass( /sp-section--light/ );

		// Duplicate the first: Pierwsza, Pierwsza (copy, selected), Druga.
		await editor.selectBlocks( sections.first() );
		await editor.clickBlockOptionsMenuItem( 'Duplicate' );
		await expect( sections ).toHaveCount( 3 );

		// Copy down: Pierwsza, Druga, Pierwsza.
		await editor.clickBlockToolbarButton( 'Move down' );
		// Druga up: Druga, Pierwsza, Pierwsza.
		await editor.selectBlocks( sections.nth( 1 ) );
		await editor.clickBlockToolbarButton( 'Move up' );
		// The preference is per user and outlives the test: restore it while still in the editor.
		await editor.setIsFixedToolbar( false );

		await expect( sections.locator( 'h2' ) ).toHaveText( [
			'Druga',
			'Pierwsza',
			'Pierwsza',
		] );

		created = ( await editor.publishPost() ) ?? undefined;
		const url = await page.evaluate( () =>
			window.wp.data.select( 'core/editor' ).getPermalink()
		);
		await page.goto( url );

		const front = page.locator( 'section.sp-section' );
		await expect( front.locator( 'h2' ) ).toHaveText( [
			'Druga',
			'Pierwsza',
			'Pierwsza',
		] );
		await expect( front.nth( 0 ) ).toHaveClass( /sp-section--navy/ );
		await expect( front.nth( 1 ) ).toHaveClass( /sp-section--light/ );
		await expect( front.nth( 2 ) ).toHaveClass( /sp-section--light/ );
		// Two light Sekcje in a row: no top padding, a hairline on the container instead.
		await expect( front.nth( 2 ) ).toHaveCSS( 'padding-top', '0px' );
		await expect(
			front.nth( 2 ).locator( '> .sp-container' )
		).not.toHaveCSS( 'border-top-width', '0px' );
	} );
} );
