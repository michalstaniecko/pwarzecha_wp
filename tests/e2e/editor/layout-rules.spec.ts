/**
 * Reguły układu in the editor (#92): turning the second Sekcja navy shows a warning in the
 * document panel and before publishing; the warning selects its block and publishing still works.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

/** Hero with CTA, two Sekcje, the navy Sekcja and a CtaBar: no warnings yet. */
const LAYOUT =
	'<!-- wp:pw/hero {"tytul":"Reguły e2e"} /-->' +
	'<!-- wp:pw/section {"tlo":"light"} -->' +
	'<!-- wp:heading --><h2 class="wp-block-heading">Druga</h2><!-- /wp:heading -->' +
	'<!-- /wp:pw/section -->' +
	'<!-- wp:pw/section {"tlo":"navy"} -->' +
	'<!-- wp:heading --><h2 class="wp-block-heading">Informacje</h2><!-- /wp:heading -->' +
	'<!-- /wp:pw/section -->' +
	'<!-- wp:pw/cta-bar {"tytul":"Zadzwoń"} /-->';

test.describe( 'Reguły układu (layout rules) in the editor', () => {
	let pageId: number | null = null;

	test.afterEach( async ( { requestUtils } ) => {
		if ( pageId ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/pages/${ pageId }`,
				params: { force: true },
			} );
			pageId = null;
		}
	} );

	test( 'a second navy Sekcja warns in the panel and before publishing, without blocking', async ( {
		admin,
		editor,
		page,
	} ) => {
		await admin.createNewPost( { postType: 'page', title: 'Reguły e2e' } );
		await page.evaluate( ( markup ) => {
			window.wp.data
				.dispatch( 'core/block-editor' )
				.insertBlocks( window.wp.blocks.parse( markup ) );
		}, LAYOUT );

		await editor.openDocumentSettingsSidebar();
		const sidebar = page.getByRole( 'region', { name: 'Editor settings' } );
		await sidebar.getByRole( 'tab', { name: 'Page' } ).click();
		const panel = sidebar.getByRole( 'button', { name: 'Reguły układu' } );
		if ( ( await panel.getAttribute( 'aria-expanded' ) ) === 'false' ) {
			await panel.click();
		}
		await expect(
			sidebar.getByText( 'Układ strony spełnia reguły.' )
		).toBeVisible();

		// Second Sekcja (block 2) → navy.
		const druga = editor.canvas
			.getByRole( 'document', { name: 'Block: Sekcja' } )
			.first();
		await editor.selectBlocks( druga );
		await sidebar.getByRole( 'tab', { name: 'Block' } ).click();
		await sidebar
			.getByRole( 'combobox', { name: 'Tło' } )
			.selectOption( 'navy' );

		await sidebar.getByRole( 'tab', { name: 'Page' } ).click();
		const warning = sidebar.getByText( /Tło navy jest już użyte/ );
		await expect( warning ).toBeVisible();

		// The warning selects the later navy Sekcja.
		await sidebar.getByRole( 'button', { name: 'Pokaż blok' } ).click();
		await expect
			.poll( () =>
				page.evaluate( () => {
					const store = window.wp.data.select( 'core/block-editor' );
					return store
						.getBlock( store.getSelectedBlockClientId() )
						?.innerBlocks[ 0 ]?.attributes.content?.toString();
				} )
			)
			.toBe( 'Informacje' );

		// Pre-publish check lists it and publishing goes on.
		await page
			.getByRole( 'region', { name: 'Editor top bar' } )
			.getByRole( 'button', { name: 'Publish', exact: true } )
			.click();
		const prePublish = page.getByRole( 'region', {
			name: 'Editor publish',
		} );
		await expect(
			prePublish.getByText( /Tło navy jest już użyte/ )
		).toBeVisible();
		await prePublish
			.getByRole( 'button', { name: 'Publish', exact: true } )
			.click();
		await expect
			.poll(
				() =>
					page.evaluate( () => {
						const store = window.wp.data.select( 'core/editor' );
						return (
							! store.isSavingPost() &&
							store.getCurrentPostAttribute( 'status' )
						);
					} ),
				// Publishing on Playground is slow.
				{ timeout: 30_000 }
			)
			.toBe( 'publish' );
		pageId = await page.evaluate( () =>
			window.wp.data.select( 'core/editor' ).getCurrentPostId()
		);
		expect( pageId ).toBeGreaterThan( 0 );
	} );
} );
