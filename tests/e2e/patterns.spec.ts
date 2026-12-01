/**
 * Biblioteka Sekcji in the editor (#89): every `pw/sekcja-*` pattern inserted through the
 * inserter (Patterns → „Sekcje”) passes block validation, logs no console error and stays fully
 * editable (no contentOnly); an inserted Sekcja can be duplicated and moved. Block validation
 * only runs in the editor, so this spec is the real check of the markup in theme/inc/patterns/.
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';
import type { Editor, PageUtils } from '@wordpress/e2e-test-utils-playwright';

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

	test.beforeEach( async ( { admin } ) => {
		await admin.visitAdminPage(
			'post.php',
			`post=${ pageId }&action=edit`
		);
	} );

	test( 'the „Sekcje” category holds exactly the library', async ( {
		requestUtils,
	} ) => {
		const patterns = ( await requestUtils.rest( {
			path: '/wp/v2/block-patterns/patterns',
		} ) ) as Array< {
			name: string;
			title: string;
			categories: string[];
		} >;
		const sekcje = patterns.filter(
			( pattern ) =>
				pattern.categories?.includes( 'pw-sekcje' ) &&
				pattern.name !== 'pw/sekcja-trener'
		);

		expect(
			Object.fromEntries(
				sekcje.map( ( pattern ) => [ pattern.name, pattern.title ] )
			)
		).toEqual( SEKCJE );
		// No core or wp.org patterns next to them.
		expect(
			patterns.filter( ( pattern ) => ! pattern.name.startsWith( 'pw/' ) )
		).toEqual( [] );
	} );

	for ( const [ name, title ] of Object.entries( SEKCJE ) ) {
		test( `${ name } inserts without validation errors`, async ( {
			editor,
			pageUtils,
		} ) => {
			const errors: string[] = [];
			editor.page.on( 'console', ( message ) => {
				if ( message.type() === 'error' ) {
					errors.push( message.text() );
				}
			} );

			await insertSekcja( editor, pageUtils, title );

			const blocks = await blockStates( editor );
			expect( blocks.length ).toBeGreaterThan( 0 );
			expect( blocks.filter( ( block ) => ! block.valid ) ).toEqual( [] );
			// Unsynced patterns stay fully editable (disableContentOnlyForUnsyncedPatterns, #43).
			expect(
				blocks.filter( ( block ) => block.mode !== 'default' )
			).toEqual( [] );
			await expect(
				editor.canvas.locator( '.block-editor-warning' )
			).toHaveCount( 0 );
			expect( errors ).toEqual( [] );
			if (
				name.includes( 'karty-ofert' ) ||
				name.includes( 'zobacz-tez' )
			) {
				// The card of the Chorzów Strona oferty is in both grids.
				expect( blocks.map( ( block ) => block.name ) ).toContain(
					'pw/offer-card'
				);
			}
		} );
	}

	test( 'an inserted Sekcja can be duplicated and moved down', async ( {
		editor,
		pageUtils,
	} ) => {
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
