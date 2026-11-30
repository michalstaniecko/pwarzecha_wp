/**
 * pw/text-media in the editor (#58): inserted with the Sekcja heading + paragraph template, a
 * photo placeholder on the canvas until `media` = `brak`, warning for a core/heading H2, and the
 * saved page renders the text-only split on the front. The chosen photo is previewed from the
 * `postType` / `attachment` entity, without the deprecated `getMedia` selector (#110).
 */
import { fileURLToPath } from 'node:url';
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const PHOTO = fileURLToPath(
	new URL(
		'../../../theme/inc/styleguide/assets/styleguide-photo.jpg',
		import.meta.url
	)
);

test.describe( 'Text with photo editor', () => {
	test.beforeEach( async ( { admin } ) => {
		await admin.createNewPost( { postType: 'page' } );
	} );

	test( 'inserts the template and shows the photo placeholder', async ( {
		editor,
	} ) => {
		await editor.insertBlock( { name: 'pw/text-media' } );

		await expect
			.poll( async () =>
				( await editor.getBlocks() )[ 0 ]?.innerBlocks.map(
					( block ) => block.name
				)
			)
			.toEqual( [ 'pw/section-heading', 'core/paragraph' ] );
		await expect(
			editor.canvas.locator( '.sp-split__media .components-placeholder' )
		).toBeVisible();

		await editor.openDocumentSettingsSidebar();
		await editor.selectBlocks(
			editor.canvas.locator( '.wp-block-pw-text-media' )
		);
		await editor.page
			.getByRole( 'combobox', { name: 'Położenie zdjęcia' } )
			.selectOption( 'brak' );
		await expect(
			editor.canvas.locator( '.sp-split.sp-split--text' )
		).toBeVisible();
		await expect( editor.canvas.locator( '.sp-split__media' ) ).toHaveCount(
			0
		);
	} );

	test( 'previews the chosen photo without the getMedia deprecation', async ( {
		editor,
		requestUtils,
	} ) => {
		const messages: string[] = [];
		editor.page.on( 'console', ( message ) =>
			messages.push( message.text() )
		);
		const media = await requestUtils.uploadMedia( PHOTO );

		try {
			await editor.insertBlock( {
				name: 'pw/text-media',
				attributes: { zdjecieId: media.id },
			} );

			const img = editor.canvas.locator(
				'.sp-split__media .sp-photo img'
			);
			await expect( img ).toBeVisible();
			await expect( img ).toHaveAttribute( 'src', /styleguide-photo/ );
			expect(
				messages.filter( ( text ) => text.includes( 'getMedia' ) )
			).toEqual( [] );
		} finally {
			await requestUtils.deleteMedia( media.id );
		}
	} );

	test( 'warns about a core/heading H2 inside', async ( { editor } ) => {
		await editor.insertBlock( {
			name: 'pw/text-media',
			innerBlocks: [
				{ name: 'core/heading', attributes: { content: 'Tytuł' } },
			],
		} );

		await expect(
			editor.canvas.getByText( 'Tytuł Sekcji (H2) dodaj blokiem' )
		).toBeVisible();
	} );

	test( 'renders the saved block on the front', async ( {
		editor,
		page,
		requestUtils,
	} ) => {
		await editor.insertBlock( {
			name: 'pw/text-media',
			innerBlocks: [
				{
					name: 'core/paragraph',
					attributes: { content: 'Treść Sekcji.' },
				},
			],
		} );
		const id = await editor.publishPost();

		await page.goto( `/?page_id=${ id }` );
		await expect(
			page.locator( '.sp-split.sp-split--text > .sp-split__text' )
		).toContainText( 'Treść Sekcji.' );

		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/pages/${ id }`,
			params: { force: true },
		} );
	} );
} );
