/**
 * Block tree of the Szablon oferty for the Vitest of the layout rules (#92), built by hand from
 * the „Układ Szablonu oferty” table of #31 (Sekcje 1–21) until the real pattern lands (#91).
 *
 * #91: replace the body of `szablonOferty()` with the tree of `theme/patterns/szablon-oferty.php`
 * (e.g. its markup parsed with `@wordpress/blocks` `parse()`, optional Sekcje removed per page);
 * the test in rules.test.js only needs `szablonOferty( strona )` and `STRONY`.
 */

let nextId = 0;
const block = ( name, attributes = {}, innerBlocks = [] ) => ( {
	clientId: `szablon-${ ++nextId }`,
	name,
	attributes,
	innerBlocks,
} );
const sekcja = ( tlo, ...innerBlocks ) =>
	block( 'pw/section', { tlo }, [
		block( 'pw/section-heading', { tytul: 'H2 Sekcji' } ),
		...innerBlocks,
	] );
const ctaBar = ( tytul ) => block( 'pw/cta-bar', { tytul, tekst: 'Zdanie.' } );
const iconTiles = ( n, last = {} ) =>
	block( 'pw/tiles', {}, [
		...Array.from( { length: n - 1 }, () =>
			block( 'pw/icon-tile', { tytul: 'Kafelek', akcje: [] } )
		),
		block( 'pw/icon-tile', { tytul: 'Kafelek', akcje: [], ...last } ),
	] );

/**
 * The six Strony oferty of #31: number of Program Sekcje, variant of Sekcja 9 and the optional
 * Sekcje turned on (8 Teaser ceny, 16 CtaBar #3, 18 Grafik, 19 Lokalizacja, 20 Zobacz też).
 */
export const STRONY = {
	CHO: { program: 3, wariant: 'A', opcjonalne: [ 8, 16, 18, 19, 20 ] },
	KAT: { program: 3, wariant: 'A', opcjonalne: [ 8, 16, 18, 19, 20 ] },
	'1:1D': { program: 3, wariant: 'B', opcjonalne: [ 19, 20 ] },
	'1:1Dz': { program: 4, wariant: 'B', opcjonalne: [ 19, 20 ] },
	PRZ: { program: 2, wariant: 'B', opcjonalne: [ 20 ] },
	SZK: { program: 3, wariant: 'B', opcjonalne: [ 20 ] },
};

/**
 * Top-level blocks of one Strona oferty.
 *
 * @param {Object}   strona            One of STRONY.
 * @param {number}   strona.program    Number of Program Sekcje (5).
 * @param {string}   strona.wariant    Variant of Sekcja 9 (`A` text, `B` IconTile ×4).
 * @param {number[]} strona.opcjonalne Optional Sekcje turned on.
 * @return {Object[]} Blocks as `getBlocks()` returns them.
 */
export function szablonOferty( { program, wariant, opcjonalne } ) {
	const opcja = ( numer, ...blocks ) =>
		opcjonalne.includes( numer ) ? blocks : [];

	return [
		// 1 Hero: CTA → #kontakt and the phone button.
		block( 'pw/hero', { ctaPokaz: true, telefonPokaz: true } ),
		// 2 Kontakt.
		sekcja( 'light', block( 'pw/contact' ) ),
		// 3 Film, 4 Opis oferty.
		sekcja( 'base', block( 'pw/video' ) ),
		sekcja( 'base', block( 'pw/text-media' ) ),
		// 5 Program ×N, light/base alternately.
		...Array.from( { length: program }, ( _, i ) =>
			sekcja( i % 2 ? 'base' : 'light', block( 'pw/text-media' ) )
		),
		// 6 CtaBar #1.
		ctaBar( 'Pierwszy trening jest bezpłatny' ),
		// 7 Wartości, 8 Teaser ceny.
		sekcja(
			'base',
			block( 'pw/text-media', {}, [ block( 'pw/checklist-pair' ) ] )
		),
		...opcja( 8, sekcja( 'light', block( 'pw/price-teaser' ) ) ),
		// 9 Jak wyglądają zajęcia.
		wariant === 'A'
			? sekcja( 'base', block( 'pw/text-media' ) )
			: sekcja( 'base', iconTiles( 4 ) ),
		// 10 Galeria, 11 Kafelki zalet.
		sekcja( 'light', block( 'core/gallery' ) ),
		sekcja(
			'base',
			block(
				'pw/tiles',
				{},
				Array.from( { length: 6 }, () => block( 'pw/photo-tile' ) )
			)
		),
		// 12 CtaBar #2.
		ctaBar( 'Zadzwoń i zapytaj o wolne miejsca' ),
		// 13 Trener (synced pattern).
		block( 'core/block', { ref: 1 } ),
		// 14 Najważniejsze informacje (navy) with „Jak się zapisać?”.
		sekcja(
			'navy',
			iconTiles( 9, {
				tytul: 'Jak się zapisać?',
				akcje: [ { typ: 'telefon' }, { typ: 'email' } ],
			} )
		),
		// 15 FAQ, 16 CtaBar #3.
		sekcja( 'base', block( 'pw/faq', {}, [ block( 'pw/faq-item' ) ] ) ),
		...opcja( 16, ctaBar( 'Masz pytania? Porozmawiajmy' ) ),
		// 17 Opinie, 18 Grafik, 19 Lokalizacja, 20 Zobacz też.
		sekcja( 'light', block( 'pw/reviews' ) ),
		...opcja( 18, sekcja( 'base', block( 'pw/schedule' ) ) ),
		...opcja( 19, sekcja( 'light', block( 'pw/locations' ) ) ),
		...opcja( 20, sekcja( 'base', block( 'pw/offer-cards' ) ) ),
		// 21 CtaBar końcowy.
		ctaBar( 'Umów pierwszy trening' ),
	];
}
