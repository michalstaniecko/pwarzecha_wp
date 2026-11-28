/**
 * Editor of `pw/video` (#64): a pasted link becomes the film ID, the thumbnail is requested from
 * `pw/v1/youtube-thumbnail` (answered here, so YouTube is never contacted).
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const ID = 'dQw4w9WgXcQ';

test.describe( 'Film block in the editor', () => {
	test( 'takes a youtu.be link, stores the ID and asks for the thumbnail', async ( {
		admin,
		editor,
		page,
	} ) => {
		const thumbnailRequests: unknown[] = [];
		await page.route( /youtube-thumbnail/, async ( route ) => {
			thumbnailRequests.push( route.request().postDataJSON() );
			await route.fulfill( {
				status: 502,
				contentType: 'application/json',
				body: JSON.stringify( {
					code: 'pw_youtube_thumbnail',
					message: 'x',
					data: { status: 502 },
				} ),
			} );
		} );

		await admin.createNewPost();
		await editor.insertBlock( { name: 'pw/video' } );
		await editor.canvas
			.getByLabel( 'Link do filmu lub ID YouTube' )
			.fill( `https://youtu.be/${ ID }?t=3` );

		await expect
			.poll( async () => ( await editor.getBlocks() )[ 0 ]?.attributes )
			.toMatchObject( { youtubeId: ID, miniaturaId: 0 } );
		await expect(
			editor.canvas.getByText( 'Nie udało się pobrać miniatury' )
		).toBeVisible();
		expect( thumbnailRequests ).toEqual( [
			expect.objectContaining( { youtubeId: ID } ),
		] );

		await editor.canvas.getByLabel( 'Tytuł filmu' ).fill( 'Trening' );
		await expect
			.poll( async () => ( await editor.getBlocks() )[ 0 ]?.attributes )
			.toMatchObject( { tytul: 'Trening' } );
	} );
} );
