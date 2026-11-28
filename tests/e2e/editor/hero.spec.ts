/**
 * pw/hero in the editor (#57): H1 typed inline, warning when the page gets a second Hero.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const WARNING = 'Na stronie jest więcej niż jeden Hero';

test.describe( 'Hero editor', () => {
	test.beforeEach( async ( { admin } ) => {
		await admin.createNewPost( { postType: 'page' } );
	} );

	test( 'edits the H1 inline', async ( { editor, page } ) => {
		await editor.insertBlock( { name: 'pw/hero' } );
		await editor.canvas.locator( '.sp-hero h1' ).click();
		await page.keyboard.type( 'Cennik' );

		await expect
			.poll(
				async () => ( await editor.getBlocks() )[ 0 ]?.attributes.tytul
			)
			.toBe( 'Cennik' );
		await expect( editor.canvas.locator( '.sp-hero h1' ) ).toHaveCount( 1 );
	} );

	test( 'warns about a second Hero on the page', async ( { editor } ) => {
		await editor.insertBlock( {
			name: 'pw/hero',
			attributes: { tytul: 'Pierwszy' },
		} );
		await expect( editor.canvas.getByText( WARNING ) ).toHaveCount( 0 );

		await editor.insertBlock( {
			name: 'pw/hero',
			attributes: { tytul: 'Drugi' },
		} );
		await expect( editor.canvas.getByText( WARNING ) ).toHaveCount( 2 );
	} );
} );
