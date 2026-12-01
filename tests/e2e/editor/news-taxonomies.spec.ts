/**
 * Aktualności without Kategorie and Tagi in the admin UI (#86): no editor panels, no admin
 * menu entries, no list-table columns. The taxonomies stay registered (PHP test).
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

test.describe( 'Aktualności without categories and tags', () => {
	test( 'the post editor has no Categories or Tags panel', async ( {
		admin,
		editor,
		page,
	} ) => {
		await admin.createNewPost( { title: 'Aktualność bez taksonomii' } );
		await editor.openDocumentSettingsSidebar();

		const sidebar = page.getByRole( 'region', { name: 'Editor settings' } );
		await expect(
			sidebar
				.getByRole( 'button', { name: 'Excerpt' } )
				.or( sidebar.getByRole( 'button', { name: 'Featured image' } ) )
				.first()
		).toBeVisible();
		await expect(
			sidebar.getByRole( 'button', { name: 'Categories', exact: true } )
		).toHaveCount( 0 );
		await expect(
			sidebar.getByRole( 'button', { name: 'Tags', exact: true } )
		).toHaveCount( 0 );
	} );

	test( 'the posts list and the admin menu have no Categories or Tags', async ( {
		admin,
		page,
	} ) => {
		await admin.visitAdminPage( 'edit.php' );

		const table = page.locator( 'table.wp-list-table' );
		await expect( table ).toBeVisible();
		await expect( table.locator( 'th#categories, th#tags' ) ).toHaveCount(
			0
		);
		await expect(
			page.locator(
				'#adminmenu a[href*="taxonomy=category"], #adminmenu a[href*="taxonomy=post_tag"]'
			)
		).toHaveCount( 0 );
	} );
} );
