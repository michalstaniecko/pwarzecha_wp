/**
 * Block tree of the Szablon oferty for the Vitest of the layout rules (#92): the real pattern
 * `pw/szablon-oferty` (#91). `szablon-oferty.fixture.json` is its parsed content (Sekcje 1–21 of
 * #31, the Trener `ref` = 1), kept in sync by
 * tests/php/integration/Patterns/SzablonOfertyTest.php. `szablonOferty()` shapes it per page the
 * way the editor would: optional Sekcje deleted, Program copied, variant B of Sekcja 9.
 */
import sekcje from './szablon-oferty.fixture.json';

let nextId = 0;
/**
 * A deep copy of a block with fresh `clientId`s, as `getBlocks()` returns it.
 *
 * @param {Object}   block             Block of the fixture.
 * @param {string}   block.name        Block name.
 * @param {Object}   block.attributes  Attributes.
 * @param {Object[]} block.innerBlocks Inner blocks.
 * @param {Object}   extra             Attributes over the block's own.
 * @return {Object} Block.
 */
const copy = ( { name, attributes, innerBlocks }, extra = {} ) => ( {
	clientId: `szablon-${ ++nextId }`,
	name,
	attributes: { ...structuredClone( attributes ), ...extra },
	innerBlocks: innerBlocks.map( ( inner ) => copy( inner ) ),
} );

const OPCJONALNE = [ 8, 16, 18, 19, 20 ];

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
 * Sekcja 9, variant B: H2 and IconTile ×4.
 *
 * @param {Object} heading pw/section-heading of the Sekcja.
 * @return {Object} Block.
 */
const wariantB = ( heading ) =>
	copy( {
		name: 'pw/section',
		attributes: {},
		innerBlocks: [
			heading,
			{
				name: 'pw/tiles',
				attributes: { kolumny: '4' },
				innerBlocks: Array.from( { length: 4 }, () => ( {
					name: 'pw/icon-tile',
					attributes: { tytul: '[Krok]', tekst: '[...]' },
					innerBlocks: [],
				} ) ),
			},
		],
	} );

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
	return sekcje.flatMap( ( block, index ) => {
		const numer = index + 1;
		if ( OPCJONALNE.includes( numer ) && ! opcjonalne.includes( numer ) ) {
			return [];
		}
		if ( numer === 5 ) {
			return Array.from( { length: program }, ( _, i ) =>
				copy( block, { tlo: i % 2 ? 'base' : 'light' } )
			);
		}
		if ( numer === 9 && wariant === 'B' ) {
			return [ wariantB( block.innerBlocks[ 0 ].innerBlocks[ 0 ] ) ];
		}
		return [ copy( block ) ];
	} );
}
