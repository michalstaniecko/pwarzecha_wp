import { describe, expect, it } from 'vitest';
import { sprawdzUklad } from './rules.js';
import { STRONY, szablonOferty } from './szablon-oferty.fixture.js';

let nextId = 0;
const block = ( name, attributes = {}, innerBlocks = [] ) => ( {
	clientId: `b${ ++nextId }`,
	name,
	attributes,
	innerBlocks,
} );
const sekcja = ( attributes = {}, innerBlocks = [] ) =>
	block( 'pw/section', attributes, innerBlocks );

const regula = ( warnings, name ) =>
	warnings.filter( ( warning ) => warning.regula === name );

describe( 'navyNajwyzejRaz', () => {
	it( 'accepts one navy Sekcja', () => {
		const blocks = [
			sekcja( { tlo: 'light' } ),
			sekcja( { tlo: 'navy' } ),
		];

		expect( regula( sprawdzUklad( blocks ), 'navyNajwyzejRaz' ) ).toEqual(
			[]
		);
	} );

	it( 'warns on every navy Sekcja after the first', () => {
		const first = sekcja( { tlo: 'navy' } );
		const second = sekcja( { tlo: 'navy' } );
		const third = sekcja( { tlo: 'navy' } );

		const warnings = regula(
			sprawdzUklad( [ first, sekcja(), second, third ] ),
			'navyNajwyzejRaz'
		);

		expect( warnings.map( ( w ) => w.clientId ) ).toEqual( [
			second.clientId,
			third.clientId,
		] );
		expect( warnings[ 0 ].komunikat ).toMatch( /navy/ );
	} );
} );

const ctaBar = ( tytul, attributes = {} ) =>
	block( 'pw/cta-bar', { tytul, ...attributes } );

describe( 'unikalneH2CtaBar', () => {
	it( 'accepts CtaBars with different H2', () => {
		const blocks = [ ctaBar( 'Zapisz dziecko' ), ctaBar( 'Zadzwoń' ) ];

		expect( regula( sprawdzUklad( blocks ), 'unikalneH2CtaBar' ) ).toEqual(
			[]
		);
	} );

	it( 'warns on a later CtaBar repeating an H2, ignoring case, spaces and markup', () => {
		const first = ctaBar( 'Pierwszy trening  jest bezpłatny' );
		const copy = ctaBar(
			' <strong>pierwszy</strong>&nbsp;Trening jest BEZPŁATNY '
		);

		const warnings = regula(
			sprawdzUklad( [ first, sekcja(), copy, ctaBar( 'Inny' ) ] ),
			'unikalneH2CtaBar'
		);

		expect( warnings.map( ( w ) => w.clientId ) ).toEqual( [
			copy.clientId,
		] );
		expect( warnings[ 0 ].komunikat ).toContain(
			'„Pierwszy trening jest bezpłatny”'
		);
	} );

	it( 'ignores CtaBars without an H2', () => {
		const blocks = [ ctaBar( '' ), ctaBar( ' ' ), ctaBar( undefined ) ];

		expect( regula( sprawdzUklad( blocks ), 'unikalneH2CtaBar' ) ).toEqual(
			[]
		);
	} );
} );

const sekcje = ( n ) => Array.from( { length: n }, () => sekcja() );
const hero = ( attributes = {} ) => block( 'pw/hero', attributes );
const heroBezKontaktu = () => hero( { ctaPokaz: false, telefonPokaz: false } );
const sekcjaKontakt = () => sekcja( {}, [ block( 'pw/contact' ) ] );
const kafelki = ( ...akcje ) =>
	sekcja( { tlo: 'navy' }, [
		block( 'pw/tiles', {}, [
			block( 'pw/icon-tile', { tytul: 'Grafik', akcje: [] } ),
			block( 'pw/icon-tile', { tytul: 'Jak się zapisać?', akcje } ),
		] ),
	] );

describe( 'rytmPunktowKontaktu', () => {
	const rytm = ( blocks, options ) =>
		regula( sprawdzUklad( blocks, options ), 'rytmPunktowKontaktu' );

	it( 'accepts exactly 6 Sekcje between contact points', () => {
		expect(
			rytm( [ hero(), ...sekcje( 6 ), ctaBar( 'A' ), ...sekcje( 6 ) ] )
		).toEqual( [] );
	} );

	it( 'warns on the 7th Sekcja after a contact point', () => {
		const run = sekcje( 7 );

		const warnings = rytm( [ hero(), ...run, ctaBar( 'A' ) ] );

		expect( warnings.map( ( w ) => w.clientId ) ).toEqual( [
			run[ 6 ].clientId,
		] );
		expect( warnings[ 0 ].komunikat ).toMatch( /punkt/ );
	} );

	it( 'counts from the top of the page, with the Hero as a Sekcja when it has no CTA', () => {
		const run = sekcje( 6 );

		expect(
			rytm( [ heroBezKontaktu(), ...run, ctaBar( 'A' ) ] ).map(
				( w ) => w.clientId
			)
		).toEqual( [ run[ 5 ].clientId ] );
		expect(
			rytm( [ hero( { ctaPokaz: false } ), ...run, ctaBar( 'A' ) ] )
		).toEqual( [], 'the phone button alone is a contact point' );
		expect(
			rytm( [ hero( { telefonPokaz: false } ), ...run, ctaBar( 'A' ) ] )
		).toEqual( [], 'the CTA alone is a contact point' );
	} );

	it( 'treats a Hero with default attributes as a contact point', () => {
		expect(
			rytm( [ block( 'pw/hero', {} ), ...sekcje( 6 ), ctaBar( 'A' ) ] )
		).toEqual( [] );
	} );

	it( 'counts a Sekcja with the Contact block and a „Jak się zapisać?” tile as contact points', () => {
		const blocks = [
			hero(),
			...sekcje( 5 ),
			sekcjaKontakt(),
			...sekcje( 5 ),
			kafelki( { typ: 'telefon' }, { typ: 'email' } ),
			...sekcje( 6 ),
		];

		expect( rytm( blocks ) ).toEqual( [] );
	} );

	it( 'does not count a tile with only a link as a contact point', () => {
		const run = [
			...sekcje( 3 ),
			kafelki( { typ: 'link', url: '/' } ),
			...sekcje( 3 ),
		];

		expect( rytm( [ hero(), ...run ] ).map( ( w ) => w.clientId ) ).toEqual(
			[ run[ 6 ].clientId ]
		);
	} );

	it( 'counts a synced pattern (Trener) as a Sekcja', () => {
		const trener = block( 'core/block', { ref: 12 } );

		expect(
			rytm( [ hero(), ...sekcje( 6 ), trener ] ).map(
				( w ) => w.clientId
			)
		).toEqual( [ trener.clientId ] );
	} );

	it( 'counts contact points by the blocks alone, whatever Dane strony hold (#92)', () => {
		const pusty = { telefon: '', email: '' };
		const poprawna = [
			hero( { ctaPokaz: false } ),
			...sekcje( 3 ),
			kafelki( { typ: 'telefon' } ),
			...sekcje( 6 ),
			ctaBar( 'A' ),
			...sekcje( 6 ),
			sekcjaKontakt(),
		];

		expect( sprawdzUklad( poprawna, { kontakt: pusty } ) ).toEqual( [] );
		expect( sprawdzUklad( poprawna ) ).toEqual( [] );
	} );

	it( 'does not count a Hero with neither the CTA nor the phone, whatever its CTA text', () => {
		const run = sekcje( 6 );

		expect(
			rytm( [
				hero( {
					ctaPokaz: false,
					telefonPokaz: false,
					ctaTekst: 'Zapisz się',
				} ),
				...run,
				ctaBar( 'A' ),
			] ).map( ( w ) => w.clientId )
		).toEqual( [ run[ 5 ].clientId ] );
		expect(
			rytm( [
				hero( { ctaTekst: '', telefonPokaz: false } ),
				...run,
				ctaBar( 'A' ),
			] )
		).toEqual( [], 'ctaPokaz alone makes the Hero a contact point' );
	} );
} );

describe( 'koniecPunktemKontaktu', () => {
	const koniec = ( blocks, options ) =>
		regula( sprawdzUklad( blocks, options ), 'koniecPunktemKontaktu' );

	it( 'accepts a page ending with a CtaBar or the Contact Sekcja', () => {
		expect( koniec( [ hero(), sekcja(), ctaBar( 'A' ) ] ) ).toEqual( [] );
		expect( koniec( [ hero(), sekcja(), sekcjaKontakt() ] ) ).toEqual( [] );
	} );

	it( 'warns on the last Sekcja when it is not a contact point', () => {
		const last = sekcja();

		const warnings = koniec( [
			hero(),
			ctaBar( 'A' ),
			last,
			block( 'core/paragraph' ),
		] );

		expect( warnings.map( ( w ) => w.clientId ) ).toEqual( [
			last.clientId,
		] );
	} );

	it( 'says nothing about an empty page', () => {
		expect( koniec( [] ) ).toEqual( [] );
		expect( koniec( [ block( 'core/paragraph' ) ] ) ).toEqual( [] );
	} );
} );

describe( 'ctaBarPodKontaktem', () => {
	const podKontaktem = ( blocks ) =>
		regula( sprawdzUklad( blocks ), 'ctaBarPodKontaktem' );

	it( 'warns on a CtaBar right below a Sekcja with the Contact block', () => {
		const bar = ctaBar( 'A' );

		const warnings = podKontaktem( [
			hero(),
			sekcja( {}, [
				block( 'core/group', {}, [ block( 'pw/contact' ) ] ),
			] ),
			bar,
		] );

		expect( warnings.map( ( w ) => w.clientId ) ).toEqual( [
			bar.clientId,
		] );
	} );

	it( 'accepts a CtaBar with a Sekcja between it and the Contact block', () => {
		expect(
			podKontaktem( [ sekcjaKontakt(), sekcja(), ctaBar( 'A' ) ] )
		).toEqual( [] );
		expect( podKontaktem( [ ctaBar( 'A' ), sekcjaKontakt() ] ) ).toEqual(
			[]
		);
	} );
} );

describe( 'exceptions: Kontakt and Polityka prywatności', () => {
	const zlamane = () => [
		heroBezKontaktu(),
		sekcja( { tlo: 'navy' } ),
		sekcja( { tlo: 'navy' } ),
		...sekcje( 6 ),
	];
	const reguly = ( options ) =>
		sprawdzUklad( zlamane(), options ).map( ( w ) => w.regula );

	it( 'applies every rule to a regular page', () => {
		expect( reguly( { meta: { pw_schema_typ: 'oferta' } } ) ).toEqual( [
			'navyNajwyzejRaz',
			'rytmPunktowKontaktu',
			'koniecPunktemKontaktu',
		] );
	} );

	it( 'skips the rhythm rules on the Kontakt page (schema type)', () => {
		expect( reguly( { meta: { pw_schema_typ: 'kontakt' } } ) ).toEqual( [
			'navyNajwyzejRaz',
		] );
	} );

	it( 'skips the rhythm rules when the page turns them off (Polityka prywatności)', () => {
		expect( reguly( { meta: { pw_reguly_uklad: 'wylaczone' } } ) ).toEqual(
			[ 'navyNajwyzejRaz' ]
		);
	} );
} );

describe( 'Szablon oferty (#31)', () => {
	it.each( Object.entries( STRONY ) )(
		'produces no warnings on %s',
		( _, strona ) => {
			expect(
				sprawdzUklad( szablonOferty( strona ), {
					meta: { pw_schema_typ: 'oferta' },
				} )
			).toEqual( [] );
		}
	);

	it( 'warns once the second Sekcja turns navy', () => {
		const blocks = szablonOferty( STRONY.CHO );
		blocks[ 1 ].attributes.tlo = 'navy';
		const informacje = blocks.filter(
			( b ) => b.attributes.tlo === 'navy'
		);

		expect( informacje ).toHaveLength( 2 );
		expect(
			sprawdzUklad( blocks ).map( ( w ) => [ w.regula, w.clientId ] )
		).toEqual( [ [ 'navyNajwyzejRaz', informacje[ 1 ].clientId ] ] );
	} );
} );
