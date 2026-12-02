/**
 * Biblioteka Sekcji in the editor (#89): every `pw/sekcja-*` pattern inserted into the editor
 * passes block validation, logs no console error and stays fully editable (no contentOnly); an
 * inserted Sekcja can be duplicated and moved. Block validation only runs in the editor, so this
 * spec is the real check of the markup in theme/inc/patterns/.
 *
 * One editor load for the whole library (#115): each pattern is inserted the way the inserter
 * does it (parsed blocks of the allowed pattern, cloned) in its own step with soft assertions,
 * so a failure still names the pattern. The real inserter UI (Patterns → „Sekcje”, paginated)
 * is exercised by the duplicate/move test. Registration details (exact library, no core
 * patterns) are covered by PHPUnit: PatternsTest, EditorSettingsTest.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';
import type {
	Admin,
	Editor,
	PageUtils,
} from '@wordpress/e2e-test-utils-playwright';

/** The library (pattern titles as in the inserter), mirrors PatternsTest::LIBRARY. */
const SEKCJE: Record< string, string > = {
	'pw/sekcja-hero-zdjecie': 'Hero ze zdjęciem',
	'pw/sekcja-hero-bez-zdjecia': 'Hero bez zdjęcia',
	'pw/sekcja-hero-duzy': 'Hero duży',
	'pw/sekcja-tekst-zdjecie-prawo': 'Tekst ze zdjęciem po prawej',
	'pw/sekcja-tekst-zdjecie-lewo': 'Tekst ze zdjęciem po lewej',
	'pw/sekcja-tekst-bez-zdjecia': 'Tekst bez zdjęcia',
	'pw/sekcja-program': 'Program z plakietką wieku',
	'pw/sekcja-wartosci': 'Wartości: czego unikamy, co robimy',
	'pw/sekcja-kafelki-zalet': 'Kafelki zalet',
	'pw/sekcja-najwazniejsze-informacje': 'Najważniejsze informacje',
	'pw/sekcja-jak-zaczac': 'Jak zacząć?',
	'pw/sekcja-pierwszy-trening': 'Jak wygląda pierwszy trening',
	'pw/sekcja-kontakt': 'Kontakt',
	'pw/sekcja-cta-bar': 'Pasek CTA',
	'pw/sekcja-film': 'Film',
	'pw/sekcja-galeria': 'Galeria',
	'pw/sekcja-opinie': 'Opinie',
	'pw/sekcja-faq': 'FAQ',
	'pw/sekcja-karty-ofert': 'Karty ofert (6)',
	'pw/sekcja-zobacz-tez': 'Zobacz też (3 karty ofert)',
	'pw/sekcja-karnety': 'Karnety',
	'pw/sekcja-teaser-ceny': 'Teaser ceny',
	'pw/sekcja-grafik': 'Grafik pełny',
	'pw/sekcja-grafik-lokalizacji': 'Grafik jednej Lokalizacji',
	'pw/sekcja-lokalizacje': 'Lokalizacje (wszystkie)',
	'pw/sekcja-lokalizacja': 'Lokalizacja (jedna)',
	'pw/sekcja-aktualnosci': 'Aktualności',
	'pw/sekcja-dane-firmy': 'Dane firmy i Social',
};

/** A Strona oferty in both Karty ofert grids (PW_OFFER_PAGE_SLUGS[0]). */
const OFFER_SLUG = 'samoobrona-dla-dzieci-i-mlodziezy-chorzow';

type BlockState = {
	name: string;
	valid: boolean;
	mode: string;
};

/**
 * Inserts a pattern through the inserter: Patterns tab → „Sekcje” → the pattern.
 *
 * @param editor    Editor fixture.
 * @param pageUtils PageUtils fixture.
 * @param title     Pattern title.
 */
async function insertSekcja(
	editor: Editor,
	pageUtils: PageUtils,
	title: string
) {
	const { page } = editor;
	await page
		.getByRole( 'region', { name: 'Editor top bar' } )
		.getByRole( 'button', { name: 'Block Inserter', exact: true } )
		.click();
	const panel = page.getByRole( 'region', { name: 'Block Library' } );
	await panel.getByRole( 'tab', { name: 'Patterns', exact: true } ).click();
	await panel.getByRole( 'tab', { name: 'Sekcje' } ).click();
	// The category list is paginated (20 per page) and renders its options asynchronously:
	// wait for the full page before looking for the pattern on it.
	const list = panel.getByRole( 'listbox', { name: 'Sekcje' } );
	const option = list.getByRole( 'option', { name: title, exact: true } );
	const count = panel.getByText( /^\d+ items$/ );
	await expect( count ).toBeVisible();
	const total = Number(
		( await count.textContent() )?.match( /\d+/ )?.[ 0 ]
	);
	for ( let shown = 0; ; shown += 20 ) {
		await expect( list.getByRole( 'option' ) ).toHaveCount(
			Math.min( 20, total - shown )
		);
		if ( ( await option.count() ) > 0 || shown + 20 >= total ) {
			break;
		}
		await panel.getByRole( 'button', { name: 'Next page' } ).click();
	}
	await option.click();
	await pageUtils.pressKeys( 'Escape' );
}

/** A pattern as `__experimentalGetAllowedPatterns()` returns it (the fields the spec reads). */
type AllowedPattern = {
	name: string;
	title: string;
	categories?: string[];
	blocks: unknown[];
};

/**
 * Patterns the inserter offers at the root of the page (name, title, categories).
 *
 * @param editor Editor fixture.
 */
function allowedPatterns( editor: Editor ) {
	return editor.page.evaluate( () =>
		(
			window.wp.data
				.select( 'core/block-editor' )
				.__experimentalGetAllowedPatterns() as AllowedPattern[]
		 ).map( ( { name, title, categories } ) => ( {
			name,
			title,
			categories: categories ?? [],
		} ) )
	);
}

/**
 * The „Sekcje” category as the inserter sees it: pattern name → title.
 *
 * @param editor Editor fixture.
 */
async function sekcjeInEditor( editor: Editor ) {
	return Object.fromEntries(
		( await allowedPatterns( editor ) )
			.filter(
				( pattern ) =>
					pattern.categories.includes( 'pw-sekcje' ) &&
					pattern.name !== 'pw/sekcja-trener'
			)
			.map( ( pattern ) => [ pattern.name, pattern.title ] )
	);
}

/**
 * Empties the canvas and inserts a pattern as the inserter does: its parsed blocks (with
 * `metadata.patternName`), cloned.
 *
 * @param editor Editor fixture.
 * @param name   Pattern name.
 */
async function insertPattern( editor: Editor, name: string ) {
	await editor.page.evaluate( ( patternName ) => {
		const { select, dispatch } = window.wp.data;
		const pattern = (
			select(
				'core/block-editor'
			).__experimentalGetAllowedPatterns() as AllowedPattern[]
		 ).find( ( candidate ) => candidate.name === patternName );
		if ( ! pattern ) {
			throw new Error(
				`Pattern ${ patternName } is not in the inserter`
			);
		}
		dispatch( 'core/block-editor' ).resetBlocks( [] );
		dispatch( 'core/block-editor' ).insertBlocks(
			pattern.blocks.map( ( block ) =>
				window.wp.blocks.cloneBlock( block )
			)
		);
	}, name );
}

/**
 * Every block in the editor, depth first, with its validity and editing mode.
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

test.describe( 'Biblioteka Sekcji (pw/sekcja-*) in the editor', () => {
	/** One page for the whole file; other pages (seed) stay. */
	let pageId: number;
	/** Strona oferty created here when the seed has none, so Karty ofert get a card. */
	let offerPageId: number | undefined;

	test.beforeAll( async ( { requestUtils } ) => {
		const created = await requestUtils.createPage( {
			title: 'Biblioteka Sekcji e2e',
			status: 'draft',
		} );
		pageId = created.id;

		const existing = ( await requestUtils.rest( {
			path: '/wp/v2/pages',
			params: { slug: OFFER_SLUG, status: 'publish' },
		} ) ) as Array< { id: number } >;
		if ( existing.length === 0 ) {
			offerPageId = (
				await requestUtils.createPage( {
					title: 'Chorzów e2e',
					status: 'publish',
					slug: OFFER_SLUG,
				} as Parameters< typeof requestUtils.createPage >[ 0 ] )
			).id;
		}
	} );

	test.afterAll( async ( { requestUtils } ) => {
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/pages/${ pageId }`,
			params: { force: true },
		} );
		if ( offerPageId ) {
			await requestUtils.rest( {
				method: 'DELETE',
				path: `/wp/v2/pages/${ offerPageId }`,
				params: { force: true },
			} );
		}
	} );

	/**
	 * Opens the page of this file in the editor.
	 *
	 * @param admin Admin fixture.
	 */
	const openPage = ( admin: Admin ) =>
		admin.visitAdminPage( 'post.php', `post=${ pageId }&action=edit` );

	test( 'every Sekcja of the library inserts without validation errors', async ( {
		admin,
		editor,
	} ) => {
		await openPage( admin );
		const errors: string[] = [];
		editor.page.on( 'console', ( message ) => {
			if ( message.type() === 'error' ) {
				errors.push( message.text() );
			}
		} );

		// The inserter offers exactly the library in „Sekcje” (patterns load asynchronously).
		await expect.poll( () => sekcjeInEditor( editor ) ).toEqual( SEKCJE );

		for ( const name of Object.keys( SEKCJE ) ) {
			await test.step( name, async () => {
				errors.length = 0;
				await insertPattern( editor, name );

				const blocks = await blockStates( editor );
				expect.soft( blocks.length, name ).toBeGreaterThan( 0 );
				expect
					.soft(
						blocks.filter( ( block ) => ! block.valid ),
						name
					)
					.toEqual( [] );
				// Unsynced patterns stay fully editable (disableContentOnlyForUnsyncedPatterns, #43):
				// the Sekcja carries patternName as from the inserter, yet nothing is contentOnly.
				expect
					.soft(
						await editor.page.evaluate(
							() =>
								window.wp.data
									.select( 'core/block-editor' )
									.getBlocks()[ 0 ]?.attributes.metadata
									?.patternName
						),
						name
					)
					.toBe( name );
				expect
					.soft(
						blocks.filter( ( block ) => block.mode !== 'default' ),
						name
					)
					.toEqual( [] );
				await expect
					.soft(
						editor.canvas.locator( '.block-editor-warning' ),
						name
					)
					.toHaveCount( 0 );
				if (
					name.includes( 'karty-ofert' ) ||
					name.includes( 'zobacz-tez' )
				) {
					// The card of the Chorzów Strona oferty is in both grids.
					expect
						.soft(
							blocks.map( ( block ) => block.name ),
							name
						)
						.toContain( 'pw/offer-card' );
				}
				expect.soft( errors, name ).toEqual( [] );
			} );
		}
	} );

	test( 'an inserted Sekcja can be duplicated and moved down', async ( {
		admin,
		editor,
		pageUtils,
	} ) => {
		await openPage( admin );
		await insertSekcja( editor, pageUtils, 'FAQ' );
		await insertSekcja( editor, pageUtils, 'Film' );
		// The floating toolbar of the top block can sit under the wp-admin menu (see section.spec.ts).
		await editor.setIsFixedToolbar( true );

		const sections = editor.canvas.getByRole( 'document', {
			name: 'Block: Sekcja',
		} );
		await expect( sections ).toHaveCount( 2 );
		const order = () =>
			editor.page.evaluate( () =>
				window.wp.data
					.select( 'core/block-editor' )
					.getBlocks()
					.map(
						( block: { innerBlocks: Array< { name: string } > } ) =>
							block.innerBlocks[ 1 ]?.name
					)
			);
		expect( await order() ).toEqual( [ 'pw/faq', 'pw/video' ] );

		// FAQ, FAQ (copy, selected), Film → FAQ, Film, FAQ.
		await editor.selectBlocks( sections.first() );
		await editor.clickBlockOptionsMenuItem( 'Duplicate' );
		await expect( sections ).toHaveCount( 3 );
		await editor.clickBlockToolbarButton( 'Move down' );
		await editor.setIsFixedToolbar( false );

		expect( await order() ).toEqual( [ 'pw/faq', 'pw/video', 'pw/faq' ] );
	} );
} );
