/**
 * Layout rules of a page (#92, docs/design/decyzje-ds-i-layoutow.md §1, #31): pure functions over
 * the block tree from `getBlocks()`. They only warn (ADR 0013: checks, no locks) – the editor
 * never blocks saving or publishing.
 *
 * Every warning is `{ regula, clientId, komunikat }`; `clientId` is the block to select.
 */
import { __, sprintf } from '@wordpress/i18n';

/**
 * Every block of the tree, depth first, in document order.
 *
 * @param {Object[]} blocks Blocks with `innerBlocks`.
 * @return {Object[]} Flat list.
 */
const flatten = ( blocks ) =>
	blocks.flatMap( ( block ) => [
		block,
		...flatten( block.innerBlocks ?? [] ),
	] );

const warning = ( regula, block, komunikat ) => ( {
	regula,
	clientId: block.clientId,
	komunikat,
} );

/**
 * 1. More than one navy Sekcja: every navy Sekcja after the first.
 *
 * @param {Object[]} blocks Block tree.
 * @return {Object[]} Warnings.
 */
export function navyNajwyzejRaz( blocks ) {
	return flatten( blocks )
		.filter(
			( block ) =>
				block.name === 'pw/section' && block.attributes?.tlo === 'navy'
		)
		.slice( 1 )
		.map( ( block ) =>
			warning(
				'navyNajwyzejRaz',
				block,
				__(
					'Tło navy jest już użyte w innej Sekcji. Navy stosuj najwyżej raz na stronie.',
					'pw-theme'
				)
			)
		);
}

/**
 * Plain text of a RichText value: no tags, entities of spaces as spaces, one space between words.
 *
 * @param {string} html RichText HTML.
 * @return {string} Text.
 */
const plainText = ( html ) =>
	String( html ?? '' )
		.replace( /<[^>]*>/g, '' )
		.replace( /&nbsp;|&#160;/gi, ' ' )
		.replace( /\s+/g, ' ' )
		.trim();

/**
 * 2. Two CtaBars with the same H2 (`tytul`, compared without markup, case and extra spaces):
 * every CtaBar repeating an earlier one. CtaBars without an H2 are skipped.
 *
 * @param {Object[]} blocks Block tree.
 * @return {Object[]} Warnings.
 */
export function unikalneH2CtaBar( blocks ) {
	const seen = new Map();
	return flatten( blocks )
		.filter( ( block ) => block.name === 'pw/cta-bar' )
		.flatMap( ( block ) => {
			const text = plainText( block.attributes?.tytul );
			const key = text.toLocaleLowerCase( 'pl' );
			if ( key === '' ) {
				return [];
			}
			if ( ! seen.has( key ) ) {
				seen.set( key, text );
				return [];
			}
			return [
				warning(
					'unikalneH2CtaBar',
					block,
					sprintf(
						/* translators: %s: H2 of the earlier CtaBar. */
						__(
							'Pasek CTA ma ten sam nagłówek co wcześniejszy: „%s”. Każdy pasek CTA na stronie potrzebuje innego H2.',
							'pw-theme'
						),
						seen.get( key )
					)
				),
			];
		} );
}

/**
 * Top-level blocks that are Sekcje of the page: the Hero, Sekcje, CtaBars and synced patterns
 * (the Trener Sekcja). Other top-level blocks are not counted.
 */
const MAKS_SEKCJI = 6;

const SEKCJE = [ 'pw/hero', 'pw/section', 'pw/cta-bar', 'core/block' ];

/**
 * Dane strony assumed when the caller passes none: every contact action shows.
 */
const KONTAKT_PELNY = { telefon: '-', email: '-' };

const filled = ( value ) => String( value ?? '' ).trim() !== '';

/**
 * Whether the block (with its inner blocks) shows a contact action on the front end – a punkt
 * kontaktu: a CtaBar, a Sekcja with the Contact block, a Hero with the CTA or the phone button,
 * a tile with a phone or e-mail action. Phone and e-mail come from Dane strony; an empty value
 * hides its button (docs/agents/model-danych.md §2.1), so it does not count.
 *
 * @param {Object} block   Top-level block.
 * @param {Object} kontakt `{ telefon, email }` from Dane strony.
 * @return {boolean} Whether it is a punkt kontaktu.
 */
export function jestPunktemKontaktu( block, kontakt = KONTAKT_PELNY ) {
	const telefon = filled( kontakt.telefon );
	const email = filled( kontakt.email );
	const attributes = block.attributes ?? {};

	switch ( block.name ) {
		case 'pw/cta-bar':
			return Boolean( attributes.umowPokaz ) || telefon || email;
		case 'pw/hero':
			return (
				( attributes.ctaPokaz !== false &&
					filled( attributes.ctaTekst ?? '-' ) ) ||
				( attributes.telefonPokaz !== false && telefon )
			);
		case 'pw/section':
			return flatten( block.innerBlocks ?? [] ).some(
				( inner ) =>
					( inner.name === 'pw/contact' && ( telefon || email ) ) ||
					( inner.name === 'pw/icon-tile' &&
						( inner.attributes?.akcje ?? [] ).some(
							( akcja ) =>
								( akcja?.typ === 'telefon' && telefon ) ||
								( akcja?.typ === 'email' && email )
						) )
			);
		default:
			return false;
	}
}

/**
 * 3. More than 6 Sekcje between punkty kontaktu (also before the first and after the last):
 * one warning per run, on its 7th Sekcja.
 *
 * @param {Object[]} blocks  Top-level blocks.
 * @param {Object}   kontakt `{ telefon, email }` from Dane strony.
 * @return {Object[]} Warnings.
 */
export function rytmPunktowKontaktu( blocks, kontakt = KONTAKT_PELNY ) {
	const warnings = [];
	let run = 0;
	for ( const block of blocks.filter( ( b ) => SEKCJE.includes( b.name ) ) ) {
		if ( jestPunktemKontaktu( block, kontakt ) ) {
			run = 0;
			continue;
		}
		run++;
		if ( run === MAKS_SEKCJI + 1 ) {
			warnings.push(
				warning(
					'rytmPunktowKontaktu',
					block,
					sprintf(
						/* translators: %d: maximum number of Sekcje. */
						__(
							'Za dużo Sekcji bez punktu kontaktu: między punktami kontaktu (pasek CTA, Kontakt, CTA w Hero, kafelek z telefonem lub e-mailem) ma być najwyżej %d Sekcji. Dodaj pasek CTA przed tą Sekcją.',
							'pw-theme'
						),
						MAKS_SEKCJI
					)
				)
			);
		}
	}
	return warnings;
}

/**
 * 4. The last Sekcja of the page is not a punkt kontaktu (the page ends with a CtaBar or Kontakt).
 *
 * @param {Object[]} blocks  Top-level blocks.
 * @param {Object}   kontakt `{ telefon, email }` from Dane strony.
 * @return {Object[]} Warnings.
 */
export function koniecPunktemKontaktu( blocks, kontakt = KONTAKT_PELNY ) {
	const last = blocks.filter( ( b ) => SEKCJE.includes( b.name ) ).at( -1 );
	if ( ! last || jestPunktemKontaktu( last, kontakt ) ) {
		return [];
	}
	return [
		warning(
			'koniecPunktemKontaktu',
			last,
			__(
				'Strona nie kończy się punktem kontaktu. Dodaj na końcu pasek CTA albo Sekcję z blokiem Kontakt.',
				'pw-theme'
			)
		),
	];
}

const maKontakt = ( block ) =>
	block.name === 'pw/section' &&
	flatten( block.innerBlocks ?? [] ).some(
		( inner ) => inner.name === 'pw/contact'
	);

/**
 * 5. A CtaBar right below a Sekcja with the Contact block (the next top-level block).
 *
 * @param {Object[]} blocks Top-level blocks.
 * @return {Object[]} Warnings.
 */
export function ctaBarPodKontaktem( blocks ) {
	return blocks
		.filter(
			( block, index ) =>
				block.name === 'pw/cta-bar' &&
				index > 0 &&
				maKontakt( blocks[ index - 1 ] )
		)
		.map( ( block ) =>
			warning(
				'ctaBarPodKontaktem',
				block,
				__(
					'Pasek CTA stoi bezpośrednio pod Sekcją z blokiem Kontakt i powtarza te same dane. Przesuń go niżej albo usuń.',
					'pw-theme'
				)
			)
		);
}

/**
 * Page meta key of the checkbox „Wyłącz reguły rytmu” (inc/data/page-meta.php) and its value.
 */
export const REGULY_KEY = 'pw_reguly_uklad';
export const REGULY_WYLACZONE = 'wylaczone';

/**
 * Whether the rhythm rules (3, 4) are off: the Kontakt page (schema type `kontakt`, the whole page
 * is contact) or a page that turns them off in the panel (Polityka prywatności has no CtaBar).
 *
 * @param {Object} meta Page meta.
 * @return {boolean} Whether rules 3 and 4 are skipped.
 */
export const rytmWylaczony = ( meta = {} ) =>
	meta.pw_schema_typ === 'kontakt' || meta[ REGULY_KEY ] === REGULY_WYLACZONE;

/**
 * Every rule that applies to the page, in the order of the panel.
 *
 * @param {Object[]} blocks            Top-level blocks from `getBlocks()`.
 * @param {Object}   [options]
 * @param {Object}   [options.meta]    Page meta (`pw_schema_typ`, `pw_reguly_uklad`).
 * @param {Object}   [options.kontakt] `{ telefon, email }` from Dane strony (`window.pwDaneStrony`).
 * @return {Object[]} Warnings.
 */
export function sprawdzUklad(
	blocks,
	{ meta = {}, kontakt = KONTAKT_PELNY } = {}
) {
	const rytm = ! rytmWylaczony( meta );
	return [
		...navyNajwyzejRaz( blocks ),
		...unikalneH2CtaBar( blocks ),
		...( rytm ? rytmPunktowKontaktu( blocks, kontakt ) : [] ),
		...( rytm ? koniecPunktemKontaktu( blocks, kontakt ) : [] ),
		...ctaBarPodKontaktem( blocks ),
	];
}
