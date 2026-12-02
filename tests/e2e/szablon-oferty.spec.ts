/**
 * Szablon oferty (#91, ADR 0013): a new page offers the starter pattern „Szablon oferty” in the
 * „Choose a pattern” modal; it inserts the 21 Sekcje of #31 without validation errors or locks,
 * a Sekcja can be duplicated and moved, and Grafik and Lokalizacja show the Lokalizacja chosen in
 * the panel „Lokalizacje i schema”.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';
import type {
	Editor,
	RequestUtils,
} from '@wordpress/e2e-test-utils-playwright';

/**
 * Top-level blocks of #31 in order: band name, or `pw/section:<tło>:<first component>`
 * (mirrors SzablonOfertyTest::SEKCJE).
 */
const SEKCJE = [
	'pw/hero',
	'pw/section:light:pw/contact',
	'pw/section:base:pw/video',
	'pw/section:base:pw/text-media',
	'pw/section:light:pw/text-media',
	'pw/cta-bar',
	'pw/section:base:pw/text-media',
	'pw/section:light:pw/price-teaser',
	'pw/section:base:pw/text-media',
	'pw/section:light:core/gallery',
	'pw/section:base:pw/tiles',
	'pw/cta-bar',
	'core/block',
	'pw/section:navy:pw/tiles',
	'pw/section:base:pw/faq',
	'pw/cta-bar',
	'pw/section:light:pw/reviews',
	'pw/section:base:pw/schedule',
	'pw/section:light:pw/locations',
	'pw/section:base:pw/offer-cards',
	'pw/cta-bar',
];

/** Lokalizacja created for this spec (unique name and city). */
const LOKALIZACJA = { nazwa: 'Sala Szablonu e2e', miasto: 'Bytom' };

type Sekcja = {
	clientId: string;
	sygnatura: string;
};

type BlockState = { name: string; valid: boolean; mode: string };

/**
 * Top-level blocks as signatures (see SEKCJE).
 *
 * @param editor Editor fixture.
 */
function sekcje( editor: Editor ): Promise< Sekcja[] > {
	return editor.page.evaluate( () => {
		type Block = {
			clientId: string;
			name: string;
			attributes: Record< string, unknown >;
			innerBlocks: Block[];
		};
		return window.wp.data
			.select( 'core/block-editor' )
			.getBlocks()
			.map( ( block: Block ) => {
				if ( block.name !== 'pw/section' ) {
					return { clientId: block.clientId, sygnatura: block.name };
				}
				const component = block.innerBlocks.find(
					( inner ) => inner.name !== 'pw/section-heading'
				);
				return {
					clientId: block.clientId,
					sygnatura: `pw/section:${ block.attributes.tlo }:${ component?.name }`,
				};
			} );
	} );
}

/**
 * Every block in the editor, depth first, with its validity and editing mode (the blocks inside
 * the synced pattern are not walked: they are not inner blocks of `core/block`).
 *
 * @param editor Editor fixture.
 */
function blockStates( editor: Editor ): Promise< BlockState[] > {
	return editor.page.evaluate( () => {
		const store = window.wp.data.select( 'core/block-editor' );
		type Block = {
			clientId: string;
			name: string;
			isValid: boolean;
			innerBlocks: Block[];
		};
		const walk = ( blocks: Block[] ): BlockState[] =>
			blocks.flatMap( ( block ) => [
				{
					name: block.name,
					valid: block.isValid,
					mode: store.getBlockEditingMode( block.clientId ),
				},
				...walk( block.innerBlocks ),
			] );
		return walk( store.getBlocks() );
	} );
}

/**
 * Stored editor preferences of the admin: the „Choose a pattern” modal on or off (global-setup
 * turns it off for the other specs).
 *
 * @param requestUtils RequestUtils fixture.
 * @param enabled      Whether the modal shows for a new page.
 */
async function chooserModal( requestUtils: RequestUtils, enabled: boolean ) {
	await requestUtils.rest( {
		path: '/wp/v2/users/me',
		method: 'PUT',
		data: {
			meta: {
				persisted_preferences: {
					'core/edit-post': { welcomeGuide: false },
					core: { enableChoosePatternModal: enabled },
					_modified: new Date().toISOString(),
				},
			},
		},
	} );
}

test.describe( 'Szablon oferty (pw/szablon-oferty)', () => {
	let lokalizacjaId: number;
	let grupaId: number | undefined;
	/** Pages this test created; other pages (seed) stay. */
	const created: number[] = [];

	test.beforeAll( async ( { requestUtils } ) => {
		const grupy = ( await requestUtils.rest( {
			path: '/wp/v2/grupa',
			params: { per_page: 1 },
		} ) ) as Array< { id: number } >;
		let grupa = grupy[ 0 ]?.id;
		if ( ! grupa ) {
			grupaId = (
				( await requestUtils.rest( {
					method: 'POST',
					path: '/wp/v2/grupa',
					data: { name: 'Grupa Szablonu e2e' },
				} ) ) as { id: number }
			 ).id;
			grupa = grupaId;
		}

		lokalizacjaId = (
			( await requestUtils.rest( {
				method: 'POST',
				path: '/wp/v2/lokalizacja',
				data: {
					title: LOKALIZACJA.nazwa,
					status: 'publish',
					meta: {
						pw_miasto: LOKALIZACJA.miasto,
						pw_ulica: 'Szablonowa 1',
						pw_grafik: [
							{ dzien: 2, od: '17:00', do: '18:00', grupa },
						],
					},
				},
			} ) ) as { id: number }
		 ).id;
		await chooserModal( requestUtils, true );
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await chooserModal( requestUtils, false );
		for ( const id of created ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/pages/${ id }`,
				params: { force: true },
			} );
		}
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/lokalizacja/${ lokalizacjaId }`,
			params: { force: true },
		} );
		if ( grupaId ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/grupa/${ grupaId }`,
				params: { force: true },
			} );
		}
	} );

	test( 'a new page starts from the 21 Sekcje, edits freely and shows its Lokalizacja', async ( {
		admin,
		editor,
		page,
	} ) => {
		const errors: string[] = [];
		page.on( 'console', ( message ) => {
			if ( message.type() === 'error' ) {
				errors.push( message.text() );
			}
		} );

		// No `post_title` in the URL: an initial edit keeps the modal closed.
		await admin.visitAdminPage( 'post-new.php', 'post_type=page' );
		const modal = page.getByRole( 'dialog', { name: 'Choose a pattern' } );
		await expect( modal ).toBeVisible();
		await modal
			.getByRole( 'option', { name: 'Szablon oferty', exact: true } )
			.click();
		await expect( modal ).toBeHidden();
		await page.evaluate( () =>
			window.wp.data
				.dispatch( 'core/editor' )
				.editPost( { title: 'Szablon oferty e2e' } )
		);

		// 21 Sekcje in the order of #31; valid, none locked (no templateLock, no contentOnly).
		await expect
			.poll( async () =>
				( await sekcje( editor ) ).map( ( s ) => s.sygnatura )
			)
			.toEqual( SEKCJE );
		const states = await blockStates( editor );
		expect( states.filter( ( block ) => ! block.valid ) ).toEqual( [] );
		expect(
			states.filter( ( block ) => block.mode !== 'default' )
		).toEqual( [] );
		expect(
			await page.evaluate( () =>
				window.wp.data.select( 'core/block-editor' ).getTemplateLock()
			)
		).toBeFalsy();

		// Duplicate Sekcja 5 (Program) and move the copy under Sekcja 4.
		await editor.setIsFixedToolbar( true );
		const program = ( await sekcje( editor ) )[ 4 ];
		await page.evaluate(
			( clientId ) =>
				window.wp.data
					.dispatch( 'core/block-editor' )
					.selectBlock( clientId ),
			program.clientId
		);
		await editor.clickBlockOptionsMenuItem( 'Duplicate' );
		await expect
			.poll( async () => ( await sekcje( editor ) ).length )
			.toBe( 22 );
		const copy = ( await sekcje( editor ) )[ 5 ];
		expect( copy.clientId ).not.toBe( program.clientId );
		await editor.clickBlockToolbarButton( 'Move up' );
		await editor.setIsFixedToolbar( false );
		const order = await sekcje( editor );
		expect( order.map( ( s ) => s.clientId ).slice( 3, 6 ) ).toEqual( [
			order[ 3 ].clientId,
			copy.clientId,
			program.clientId,
		] );
		expect( order.map( ( s ) => s.sygnatura ) ).toEqual( [
			...SEKCJE.slice( 0, 4 ),
			SEKCJE[ 4 ],
			...SEKCJE.slice( 4 ),
		] );

		// The Lokalizacja of the page: panel „Lokalizacje i schema”.
		await editor.openDocumentSettingsSidebar();
		await page
			.getByRole( 'region', { name: 'Editor settings' } )
			.getByRole( 'tab', { name: 'Page' } )
			.click();
		const toggle = page.getByRole( 'button', {
			name: 'Lokalizacje i schema',
		} );
		if ( ( await toggle.getAttribute( 'aria-expanded' ) ) !== 'true' ) {
			await toggle.click();
		}
		await page.getByRole( 'checkbox', { name: LOKALIZACJA.nazwa } ).check();
		await page
			.getByRole( 'combobox', { name: 'Typ strony w schemie' } )
			.selectOption( 'oferta' );

		const id = await editor.publishPost();
		expect( id ).toBeTruthy();
		created.push( Number( id ) );

		// Front: Grafik and Lokalizacja show the chosen Lokalizacja only.
		await page.goto( `/?page_id=${ id }` );
		await expect( page.locator( '.sp-schedule h3' ) ).toHaveText( [
			LOKALIZACJA.miasto,
		] );
		await expect( page.locator( '.sp-map__title' ) ).toHaveText( [
			LOKALIZACJA.nazwa,
		] );
		await expect( page.locator( 'h1' ) ).toHaveCount( 1 );

		// Reopened, the page has no invalid blocks.
		await admin.editPost( Number( id ) );
		await expect
			.poll( async () => ( await sekcje( editor ) ).length )
			.toBe( 22 );
		expect(
			( await blockStates( editor ) ).filter( ( block ) => ! block.valid )
		).toEqual( [] );
		await expect(
			editor.canvas.locator( '.block-editor-warning' )
		).toHaveCount( 0 );
		expect( errors ).toEqual( [] );
	} );
} );
