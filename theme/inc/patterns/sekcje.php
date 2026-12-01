<?php
/**
 * Sekcje of the Biblioteka Sekcji as markup (#89): `pw_sekcja( $rodzaj, $args )` returns one
 * Sekcja (pw/section + heading + component, or the Hero / CtaBar band) ready to echo from a
 * pattern file. The registered patterns in theme/patterns/sekcja-*.php and the Szablon oferty
 * (#91) compose from it. Texts are placeholders `[...]` and working copy from #31 (no invented
 * facts); images stay empty (`zdjecieId` 0 – the editor shows the „no photo” state).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/markup.php';
require_once __DIR__ . '/offer-cards.php';

/**
 * Kinds of pw_sekcja() and their default arguments.
 *
 * Every Sekcja in a pw/section takes `tlo` (base|light|navy), `kotwica`, `nadtytul`, `tytul`,
 * `lead`, `wyrownanie` (left|center). Extra arguments per kind:
 * - `hero`: `atrybuty` (any pw/hero attributes, e.g. `media` => 'brak', `rozmiar` => 'duzy');
 * - `tekst-zdjecie`: `media` (prawo|lewo|brak), `proporcja` (4:3|1:1), `tresc` (serialized
 *   blocks after the heading); `program` and `wartosci` are tekst-zdjecie with a set `tresc`;
 * - `kafelki-ikon`: `kolumny` ('3'|'4'), `kafelki` (list of pw/icon-tile attributes);
 * - `kafelki-zdjec`: `liczba` (PhotoTiles); `faq`: `pytania` (number of questions);
 * - `cta-bar`: `tytul`, `tekst`; `karty-ofert`: `slugi` (page paths, see pw_pattern_offer_cards());
 * - `grafik`: `tryb` (pelny|jedna); `lokalizacje`: `tryb` (wszystkie|jedna);
 * - `teaser-ceny`: no pw/section-heading – pw/price-teaser holds the H2 (`tytul` = its title).
 */
const PW_SEKCJE = array(
	'hero'          => array(
		'tytul'    => '[Tytuł strony]',
		'lead'     => '[...]',
		'atrybuty' => array(),
	),
	'tekst-zdjecie' => array(
		'tytul'     => '[Nagłówek Sekcji]',
		'media'     => 'prawo',
		'proporcja' => '4:3',
	),
	'program'       => array(
		'tlo'   => 'light',
		'tytul' => '[Program – nazwa Grupy]',
		'media' => 'lewo',
	),
	'wartosci'      => array(
		'tytul' => 'Czego unikamy, a co robimy',
		'media' => 'prawo',
	),
	'kafelki-zdjec' => array(
		'tytul'  => '[Dlaczego warto]',
		'lead'   => '[...]',
		'liczba' => 6,
	),
	'kafelki-ikon'  => array(
		'tytul'   => '[Nagłówek Sekcji]',
		'kolumny' => '3',
		'kafelki' => array(),
	),
	'kontakt'       => array(
		'tlo'   => 'light',
		'tytul' => '[Zapisz się na pierwszy trening]',
		'lead'  => '[...]',
	),
	'cta-bar'       => array(
		'tytul' => '[Nagłówek paska CTA]',
		'tekst' => '[...]',
	),
	'film'          => array(
		'tytul' => '[Zobacz, jak wyglądają zajęcia]',
		'lead'  => '[...]',
	),
	'galeria'       => array(
		'tlo'   => 'light',
		'tytul' => '[Zdjęcia z zajęć]',
	),
	'opinie'        => array(
		'tlo'        => 'light',
		'tytul'      => '[Opinie rodziców]',
		'wyrownanie' => 'center',
	),
	'faq'           => array(
		'tytul'   => 'Najczęściej zadawane pytania',
		'pytania' => 3,
	),
	'karty-ofert'   => array(
		'tytul' => '[Nasza oferta]',
		'slugi' => PW_OFFER_PAGE_SLUGS,
	),
	'karnety'       => array( 'tytul' => 'Karnety' ),
	'teaser-ceny'   => array( 'tlo' => 'light' ),
	'grafik'        => array(
		'tytul'   => 'Grafik zajęć',
		'kotwica' => 'grafik',
		'tryb'    => 'pelny',
	),
	'lokalizacje'   => array(
		'tlo'   => 'light',
		'tytul' => 'Gdzie trenujemy',
		'tryb'  => 'wszystkie',
	),
	'aktualnosci'   => array(
		'tlo'   => 'light',
		'tytul' => 'Aktualności',
	),
	'dane-firmy'    => array( 'tytul' => 'Dane firmy' ),
);

/**
 * One Sekcja of the library as block markup.
 *
 * @param string               $rodzaj Kind, a key of PW_SEKCJE.
 * @param array<string, mixed> $args   Arguments over the kind's defaults (see PW_SEKCJE).
 * @return string Serialized blocks.
 * @throws InvalidArgumentException For an unknown kind.
 */
function pw_sekcja( string $rodzaj, array $args = array() ): string {
	if ( ! isset( PW_SEKCJE[ $rodzaj ] ) ) {
		throw new InvalidArgumentException( esc_html( "Unknown Sekcja kind: {$rodzaj}" ) );
	}
	$a = $args + PW_SEKCJE[ $rodzaj ] + array(
		'tlo'        => 'base',
		'kotwica'    => '',
		'nadtytul'   => '',
		'tytul'      => '',
		'lead'       => '',
		'wyrownanie' => '',
	);

	switch ( $rodzaj ) {
		case 'hero':
			return pw_pattern_block(
				'pw/hero',
				array_filter(
					array(
						'nadtytul' => $a['nadtytul'],
						'tytul'    => $a['tytul'],
						'lead'     => $a['lead'],
					)
				) + $a['atrybuty']
			);
		case 'cta-bar':
			return pw_pattern_block(
				'pw/cta-bar',
				array_filter(
					array(
						'tytul' => $a['tytul'],
						'tekst' => $a['tekst'],
					)
				)
			);
		case 'teaser-ceny':
			// pw/price-teaser carries the H2 of its Sekcja (PW_SECTION_HEADING_BLOCKS).
			return pw_pattern_section( pw_sekcja_attrs( $a ), pw_pattern_block( 'pw/price-teaser', array_filter( array( 'tytul' => $a['tytul'] ) ) ) );
		case 'tekst-zdjecie':
		case 'program':
		case 'wartosci':
		case 'dane-firmy':
			return pw_pattern_section( pw_sekcja_attrs( $a ), pw_sekcja_tekst_zdjecie( $rodzaj, $a ) );
	}

	return pw_pattern_section( pw_sekcja_attrs( $a ), pw_sekcja_heading( $a ) . pw_sekcja_component( $rodzaj, $a ) );
}

/**
 * Section attributes from the arguments.
 *
 * @param array<string, mixed> $a Arguments.
 * @return array{tlo: string, kotwica: string}
 */
function pw_sekcja_attrs( array $a ): array {
	return array(
		'tlo'     => (string) $a['tlo'],
		'kotwica' => (string) $a['kotwica'],
	);
}

/**
 * The pw/section-heading of a Sekcja.
 *
 * @param array<string, mixed> $a Arguments.
 */
function pw_sekcja_heading( array $a ): string {
	return pw_pattern_heading(
		(string) $a['tytul'],
		array(
			'nadtytul'   => (string) $a['nadtytul'],
			'lead'       => (string) $a['lead'],
			'wyrownanie' => 'center' === $a['wyrownanie'] ? 'center' : '',
		)
	);
}

/**
 * The pw/text-media with the heading inside (Tekst ze zdjęciem and its variants).
 *
 * @param string               $rodzaj Kind.
 * @param array<string, mixed> $a      Arguments.
 */
function pw_sekcja_tekst_zdjecie( string $rodzaj, array $a ): string {
	$items = array_fill( 0, 5, '[...]' );
	switch ( $rodzaj ) {
		case 'program':
			$tresc = pw_pattern_paragraph( '[wiek, np. 7–12 lat]', 'is-style-badge-quiet' ) . pw_pattern_paragraph( '[...]' );
			break;
		case 'wartosci':
			$tresc = pw_pattern_block(
				'pw/checklist-pair',
				array(),
				pw_pattern_h3( 'Czego unikamy' ) . pw_pattern_list( $items, 'check-no' )
					. pw_pattern_h3( 'Co robimy' ) . pw_pattern_list( $items, 'check-yes' )
			);
			break;
		case 'dane-firmy':
			$a['media'] = 'brak';
			$tresc      = pw_pattern_block( 'pw/company-data' ) . pw_pattern_block( 'pw/social' );
			break;
		default:
			$tresc = (string) ( $a['tresc'] ?? pw_pattern_paragraph( '[...]' ) );
	}

	$attrs = array();
	if ( 'prawo' !== ( $a['media'] ?? 'prawo' ) ) {
		$attrs['media'] = (string) $a['media'];
	}
	if ( '1:1' === ( $a['proporcja'] ?? '' ) ) {
		$attrs['proporcja'] = '1:1';
	}
	return pw_pattern_block( 'pw/text-media', $attrs, pw_sekcja_heading( $a ) . $tresc );
}

/**
 * The component block under the heading of a Sekcja.
 *
 * @param string               $rodzaj Kind.
 * @param array<string, mixed> $a      Arguments.
 * @throws InvalidArgumentException For a kind without a component.
 */
function pw_sekcja_component( string $rodzaj, array $a ): string {
	switch ( $rodzaj ) {
		case 'kafelki-zdjec':
			$tile = pw_pattern_block(
				'pw/photo-tile',
				array(
					'tytul' => '[Zaleta]',
					'tekst' => '[...]',
				)
			);
			return pw_pattern_block( 'pw/tiles', array(), str_repeat( $tile, (int) $a['liczba'] ) );
		case 'kafelki-ikon':
			$tiles = '';
			foreach ( (array) $a['kafelki'] as $kafelek ) {
				$tiles .= pw_pattern_block( 'pw/icon-tile', (array) $kafelek + array( 'tekst' => '[...]' ) );
			}
			return pw_pattern_block( 'pw/tiles', '4' === (string) $a['kolumny'] ? array( 'kolumny' => '4' ) : array(), $tiles );
		case 'kontakt':
			return pw_pattern_block( 'pw/contact' );
		case 'film':
			return pw_pattern_block( 'pw/video' );
		case 'galeria':
			return pw_pattern_gallery();
		case 'opinie':
			return pw_pattern_block( 'pw/reviews' );
		case 'faq':
			$items = '';
			for ( $i = 1; $i <= (int) $a['pytania']; $i++ ) {
				$items .= pw_pattern_block( 'pw/faq-item', array( 'pytanie' => "[Pytanie {$i}]" ), pw_pattern_paragraph( '[...]' ) );
			}
			return pw_pattern_block( 'pw/faq', array(), $items );
		case 'karty-ofert':
			return pw_pattern_offer_cards( (array) $a['slugi'] );
		case 'karnety':
			return pw_pattern_block( 'pw/passes' );
		case 'grafik':
			return pw_pattern_block( 'pw/schedule', 'jedna' === $a['tryb'] ? array( 'tryb' => 'jedna' ) : array() );
		case 'lokalizacje':
			return pw_pattern_block( 'pw/locations', 'jedna' === $a['tryb'] ? array() : array( 'tryb' => 'wszystkie' ) );
		case 'aktualnosci':
			return pw_pattern_block( 'pw/news-grid' );
	}
	throw new InvalidArgumentException( esc_html( "Sekcja kind without a component: {$rodzaj}" ) );
}

/**
 * IconTile „Jak się zapisać?” with phone and e-mail from Dane strony (#31, #61).
 *
 * @return array<string, mixed> pw/icon-tile attributes.
 */
function pw_sekcja_kafelek_zapisy(): array {
	return array(
		'ikona' => 'phone',
		'tytul' => 'Jak się zapisać?',
		'tekst' => '[...]',
		'akcje' => array( array( 'typ' => 'telefon' ), array( 'typ' => 'email' ) ),
	);
}

/**
 * The nine IconTiles of „Najważniejsze informacje” (#31 Sekcja 14), „Jak się zapisać?” second.
 *
 * @return array<int, array<string, mixed>> pw/icon-tile attributes.
 */
function pw_sekcja_kafelki_informacje(): array {
	return array(
		array(
			'ikona' => 'gift',
			'tytul' => 'Pierwszy trening jest bezpłatny',
		),
		pw_sekcja_kafelek_zapisy(),
		array(
			'ikona' => 'wallet',
			'tytul' => 'Ile kosztują zajęcia?',
		),
		array(
			'ikona' => 'user-check',
			'tytul' => 'Czy trzeba mieć doświadczenie?',
		),
		array(
			'ikona' => 'shield-check',
			'tytul' => 'Kiedy można dołączyć?',
		),
		array(
			'ikona' => 'shield-check',
			'tytul' => 'Jak często są treningi?',
		),
		array(
			'ikona' => 'backpack',
			'tytul' => 'Co zabrać na trening?',
		),
		array(
			'ikona' => 'file-text',
			'tytul' => 'Ubezpieczenie',
		),
		array(
			'ikona' => 'ticket',
			'tytul' => 'Multisport',
		),
	);
}
