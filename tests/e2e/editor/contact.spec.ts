/**
 * pw/contact in the editor (#62): registered by WordPress (`supports.autoRegister`), so the
 * preview is server-rendered from Dane strony; the inspector has the Messenger toggle generated
 * from block.json and a link to the Dane strony screen.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

test.describe( 'Contact block editor', () => {
	test.beforeEach( async ( { admin } ) => {
		await admin.createNewPost( { postType: 'page' } );
	} );

	test( 'previews the site data, toggles Messenger and links to Dane strony', async ( {
		editor,
		page,
	} ) => {
		await editor.insertBlock( { name: 'pw/contact' } );

		// Seeded Dane strony (blueprint): phone and e-mail, no Messenger.
		await expect(
			editor.canvas.locator(
				'.sp-contact__item--phone + .sp-contact__item[href="mailto:kontakt@example.com"]'
			)
		).toBeVisible( { timeout: 20_000 } ); // First server render on Playground is slow.

		await editor.openDocumentSettingsSidebar();
		const sidebar = page.getByRole( 'region', { name: 'Editor settings' } );
		await expect(
			sidebar.getByRole( 'link', { name: /Edytuj Dane strony/ } )
		).toHaveAttribute( 'href', 'admin.php?page=pw-dane-strony' );

		await sidebar.getByLabel( 'Pokaż Messenger' ).click();
		await expect
			.poll(
				async () =>
					( await editor.getBlocks() )[ 0 ]?.attributes.pokazMessenger
			)
			.toBe( false );
		await expect(
			editor.canvas.locator( '.sp-contact__item--phone' )
		).toBeVisible( { timeout: 20_000 } );
	} );
} );
