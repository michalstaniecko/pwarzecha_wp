/**
 * pw/logo in the editor (#77): registered by WordPress (`supports.autoRegister`), but the
 * „Rozmiar” select is the theme's own, with Polish labels instead of the raw enum values.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

test.describe( 'Logo block editor', () => {
	test.beforeEach( async ( { admin } ) => {
		await admin.createNewPost( { postType: 'page' } );
	} );

	test( 'offers the size with Polish labels', async ( { editor, page } ) => {
		await editor.insertBlock( { name: 'pw/logo' } );
		await editor.openDocumentSettingsSidebar();
		const sidebar = page.getByRole( 'region', { name: 'Editor settings' } );

		const rozmiar = sidebar.getByRole( 'combobox', { name: 'Rozmiar' } );
		await expect( rozmiar ).toHaveCount( 1 );
		await expect( rozmiar.locator( 'option' ) ).toHaveText( [
			'Nagłówek',
			'Stopka',
		] );

		await rozmiar.selectOption( { label: 'Stopka' } );
		await expect
			.poll(
				async () =>
					( await editor.getBlocks() )[ 0 ]?.attributes.rozmiar
			)
			.toBe( 'stopka' );
	} );
} );
