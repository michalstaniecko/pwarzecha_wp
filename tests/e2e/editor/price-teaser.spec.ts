/**
 * pw/price-teaser in the editor (#70): `naglowekId` generated on insert, amount previewed
 * from the server (seeded Karnety → minimum 111 zł), Cennik page picker in the sidebar.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

test.describe( 'Price teaser editor', () => {
	test.beforeEach( async ( { admin } ) => {
		await admin.createNewPost( { postType: 'page' } );
	} );

	test( 'previews the amount from the Karnety and generates the H2 id', async ( {
		editor,
		page,
	} ) => {
		await editor.insertBlock( { name: 'pw/price-teaser' } );

		await expect
			.poll(
				async () =>
					( await editor.getBlocks() )[ 0 ]?.attributes.naglowekId
			)
			.toMatch( /^pw-h-[a-z0-9]{6}$/ );
		const block = editor.canvas.locator(
			'[data-type="pw/price-teaser"].sp-price-teaser'
		);
		await expect(
			block.locator( '.sp-price-teaser__text > h2.sp-h2' ).first()
		).toHaveText( 'Ile kosztują zajęcia?' );
		await expect(
			block.locator(
				'.pw-price-teaser__preview .sp-price-teaser__amount'
			)
		).toHaveText( /od\s+111\s+zł \/ mies\./, { timeout: 30_000 } ); // ServerSideRender on Playground is slow.
		await expect(
			block.locator( '.pw-price-teaser__preview h2' )
		).toBeHidden();

		await editor.openDocumentSettingsSidebar();
		await expect(
			page.getByRole( 'combobox', { name: 'Strona Cennika' } )
		).toHaveValue( '' );
	} );
} );
