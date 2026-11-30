/**
 * Pre-publish warning for an Aktualność without a featured image (#87): shown, but publishing
 * is not blocked. Pages get no warning.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const WARNING =
	'Wpis użyje domyślnego zdjęcia. Dodaj własne, żeby Aktualność była rozpoznawalna.';

test.describe( 'Featured image pre-publish warning', () => {
	const created: number[] = [];

	test.afterEach( async ( { requestUtils } ) => {
		for ( const id of created.splice( 0 ) ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/posts/${ id }`,
				params: { force: true },
			} );
		}
	} );

	test( 'warns about a post without a photo and still publishes it', async ( {
		admin,
		page,
	} ) => {
		await admin.createNewPost( { title: 'Aktualność bez zdjęcia' } );
		await page
			.getByRole( 'region', { name: 'Editor top bar' } )
			.getByRole( 'button', { name: 'Publish', exact: true } )
			.click();

		const panel = page.getByRole( 'region', { name: 'Editor publish' } );
		await expect( panel.getByText( WARNING ) ).toBeVisible();

		await panel
			.getByRole( 'button', { name: 'Publish', exact: true } )
			.click();
		created.push(
			await page.evaluate( () =>
				window.wp.data.select( 'core/editor' ).getCurrentPostId()
			)
		);
		await expect
			.poll( () =>
				page.evaluate( () =>
					window.wp.data
						.select( 'core/editor' )
						.getEditedPostAttribute( 'status' )
				)
			)
			.toBe( 'publish' );
	} );

	test( 'does not warn about a page', async ( { admin, page } ) => {
		await admin.createNewPost( {
			postType: 'page',
			title: 'Strona bez zdjęcia',
		} );
		await page
			.getByRole( 'region', { name: 'Editor top bar' } )
			.getByRole( 'button', { name: 'Publish', exact: true } )
			.click();

		const panel = page.getByRole( 'region', { name: 'Editor publish' } );
		await expect(
			panel.getByRole( 'button', { name: 'Publish', exact: true } )
		).toBeVisible();
		await expect( panel.getByText( WARNING ) ).toHaveCount( 0 );
	} );
} );
