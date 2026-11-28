/**
 * pw/social in the editor (#74): registered by WordPress (`supports.autoRegister`), but the
 * „Kontekst” select is the theme's own, with Polish labels instead of the raw enum values.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

test.describe( 'Social block editor', () => {
	test.beforeEach( async ( { admin } ) => {
		await admin.createNewPost( { postType: 'page' } );
	} );

	test( 'offers the context with Polish labels and links to Dane strony', async ( {
		editor,
		page,
	} ) => {
		await editor.insertBlock( { name: 'pw/social' } );
		await editor.openDocumentSettingsSidebar();
		const sidebar = page.getByRole( 'region', { name: 'Editor settings' } );

		const kontekst = sidebar.getByRole( 'combobox', { name: 'Kontekst' } );
		await expect( kontekst ).toHaveCount( 1 );
		await expect( kontekst.locator( 'option' ) ).toHaveText( [
			'Sekcja strony',
			'Stopka',
		] );
		await expect(
			sidebar.getByRole( 'link', { name: /Edytuj Dane strony/ } )
		).toHaveAttribute( 'href', 'admin.php?page=pw-dane-strony' );

		await kontekst.selectOption( { label: 'Stopka' } );
		await expect
			.poll(
				async () =>
					( await editor.getBlocks() )[ 0 ]?.attributes.kontekst
			)
			.toBe( 'stopka' );
	} );
} );
