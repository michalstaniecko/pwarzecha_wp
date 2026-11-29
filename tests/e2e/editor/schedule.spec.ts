/**
 * pw/schedule in the editor (#71, odbiór M3): in mode `jedna` with the default Lokalizacja the
 * server preview uses the edited page (`post_id`), and a page without Lokalizacje gets the
 * Notice that names the cause instead of „Brak wierszy Grafiku”.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

const BLOCK = '<!-- wp:pw/schedule {"tryb":"jedna"} /-->';

test.describe( 'Grafik block editor', () => {
	test( 'asks for a Lokalizacja when the page has none', async ( {
		admin,
		editor,
		requestUtils,
	} ) => {
		const page = await requestUtils.createPage( {
			title: 'Grafik bez Lokalizacji',
			content: BLOCK,
			status: 'draft',
		} );
		await admin.editPost( page.id );

		await expect(
			editor.canvas.getByText(
				/Wybierz Lokalizację w ustawieniach bloku/
			)
		).toBeVisible( { timeout: 20_000 } ); // First server render on Playground is slow.
	} );

	test( 'previews the Grafik of the page Lokalizacja', async ( {
		admin,
		editor,
		requestUtils,
	} ) => {
		// Seeded Lokalizacje (blueprint): the first one is Chorzów.
		const lokalizacje = await requestUtils.rest( {
			path: '/wp/v2/lokalizacja',
			params: { per_page: 1, orderby: 'menu_order', order: 'asc' },
		} );
		const page = await requestUtils.createPage( {
			title: 'Grafik z Lokalizacją',
			content: BLOCK,
			status: 'draft',
			meta: { pw_lokalizacja: [ lokalizacje[ 0 ].id ] },
		} as Parameters< typeof requestUtils.createPage >[ 0 ] );
		await admin.editPost( page.id );

		await expect( editor.canvas.locator( '.sp-schedule h3' ) ).toHaveText(
			[ 'Chorzów' ],
			{ timeout: 20_000 }
		);
	} );
} );
