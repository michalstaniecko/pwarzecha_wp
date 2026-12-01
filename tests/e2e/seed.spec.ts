/**
 * Smoke test of the starting state: the blueprint (or `test:e2e:wp-env`) runs `wp pw seed` (#54).
 */
import { test, expect } from '@wordpress/e2e-test-utils-playwright';

type Post = { title: { raw: string } };

test.describe( 'Seeded site', () => {
	test( 'has the Lokalizacje, Karnety and menus of `wp pw seed`', async ( {
		requestUtils,
	} ) => {
		const titles = async ( path: string ) =>
			(
				( await requestUtils.rest( {
					path,
					params: {
						context: 'edit',
						orderby: 'menu_order',
						order: 'asc',
					},
				} ) ) as Post[]
			 ).map( ( post ) => post.title.raw );

		expect( await titles( '/wp/v2/lokalizacja' ) ).toEqual( [
			'Chorzów',
			'Katowice',
		] );
		expect( await titles( '/wp/v2/karnet' ) ).toHaveLength( 3 );

		const menus = ( await requestUtils.rest( {
			path: '/wp/v2/navigation',
			params: { context: 'edit' },
		} ) ) as Post[];
		expect( menus.map( ( menu ) => menu.title.raw ).sort() ).toEqual( [
			'Menu główne',
			'Stopka – Na skróty',
			'Stopka – Oferta',
		] );
	} );

	test( 'pages open in the editor without block validation errors (#93)', async ( {
		admin,
		editor,
		requestUtils,
	} ) => {
		test.setTimeout( 180_000 );
		const pages = ( await requestUtils.rest( {
			path: '/wp/v2/pages',
			params: { per_page: 100, status: 'publish', context: 'edit' },
		} ) ) as Array< { id: number; slug: string } >;
		const slugs = pages.map( ( page ) => page.slug );
		expect( slugs ).toEqual(
			expect.arrayContaining( [
				'strona-glowna',
				'kontakt',
				'zajecia-w-przedszkolach',
			] )
		);

		// The posts page is empty (home.html renders the list).
		for ( const { id, slug } of pages.filter(
			( page ) => page.slug !== 'aktualnosci'
		) ) {
			await admin.visitAdminPage(
				'post.php',
				`post=${ id }&action=edit`
			);
			// Wait until the content is parsed into blocks.
			await expect
				.poll( () =>
					editor.page.evaluate(
						() =>
							window.wp.data
								.select( 'core/block-editor' )
								.getBlocks().length
					)
				)
				.toBeGreaterThan( 0 );
			const invalid = await editor.page.evaluate( () => {
				type Block = {
					name: string;
					isValid: boolean;
					innerBlocks: Block[];
				};
				const walk = ( blocks: Block[] ): string[] =>
					blocks.flatMap( ( block ) => [
						...( block.isValid ? [] : [ block.name ] ),
						...walk( block.innerBlocks ),
					] );
				return walk(
					window.wp.data.select( 'core/block-editor' ).getBlocks()
				);
			} );
			expect( invalid, slug ).toEqual( [] );
		}
	} );
} );
