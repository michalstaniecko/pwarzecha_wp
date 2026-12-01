<?php
/**
 * Markup builders for the page content of the seed (#93), used by theme/inc/cli/seed-content/.
 * Built on the pattern serializers (theme/inc/patterns/, #89), so the markup is what the editor's
 * save() emits and the pages open without block validation errors. Texts come from the page
 * tickets (#15–#22, #31) with their placeholders `[...]`; no invented facts.
 *
 * Inline HTML (links, `<strong>`) is allowed in paragraphs and list items (wp_kses_post); links
 * are root-relative (`/cennik/`), so they survive a change of the host.
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/szablon-oferty.php' );

/**
 * Any block (see pw_pattern_block()).
 *
 * @param string               $name  Block name.
 * @param array<string, mixed> $attrs Non-default attributes.
 * @param string               $inner Serialized inner blocks / inner HTML.
 */
function blok( string $name, array $attrs = array(), string $inner = '' ): string {
	return \pw_pattern_block( $name, $attrs, $inner );
}

/**
 * `core/paragraph` with inline HTML.
 *
 * @param string $html      Text with inline HTML (links, strong).
 * @param string $css_class Optional class (e.g. `is-style-sp-link`).
 */
function akapit( string $html, string $css_class = '' ): string {
	$attrs = '' === $css_class ? array() : array( 'className' => $css_class );
	$open  = '' === $css_class ? '<p>' : '<p class="' . esc_attr( $css_class ) . '">';
	return blok( 'core/paragraph', $attrs, $open . wp_kses_post( $html ) . '</p>' );
}

/**
 * Several paragraphs.
 *
 * @param string ...$html Paragraph texts with inline HTML.
 */
function akapity( string ...$html ): string {
	return implode( '', array_map( __NAMESPACE__ . '\akapit', $html ) );
}

/**
 * `core/heading` (h2 by default) – headings inside prose, e.g. the Polityka prywatności.
 *
 * @param string $text  Plain text.
 * @param int    $level 2–4.
 */
function naglowek_tresci( string $text, int $level = 2 ): string {
	return blok(
		'core/heading',
		2 === $level ? array() : array( 'level' => $level ),
		sprintf( '<h%1$d class="wp-block-heading">%2$s</h%1$d>', $level, esc_html( $text ) )
	);
}

/**
 * `core/list` with inline HTML items; `$styl` `check-yes` / `check-no` for the CheckList.
 *
 * @param array<int, string> $items Items with inline HTML.
 * @param string             $styl  Optional block style name.
 */
function lista( array $items, string $styl = '' ): string {
	$css_class = '' === $styl ? '' : 'is-style-' . $styl;
	$li        = '';
	foreach ( $items as $item ) {
		$li .= blok( 'core/list-item', array(), '<li>' . wp_kses_post( $item ) . '</li>' );
	}
	return blok(
		'core/list',
		'' === $css_class ? array() : array( 'className' => $css_class ),
		'<ul class="' . esc_attr( trim( 'wp-block-list ' . $css_class ) ) . '">' . $li . '</ul>'
	);
}

/**
 * `pw/section-heading`.
 *
 * @param string $tytul    H2.
 * @param string $nadtytul Nadtytuł.
 * @param string $lead     Lead.
 * @param bool   $srodek   Centred.
 */
function naglowek( string $tytul, string $nadtytul = '', string $lead = '', bool $srodek = false ): string {
	return \pw_pattern_heading(
		$tytul,
		array(
			'nadtytul'   => $nadtytul,
			'lead'       => $lead,
			'wyrownanie' => $srodek ? 'center' : '',
		)
	);
}

/**
 * `pw/section` around inner blocks.
 *
 * @param string $tlo       base|light|navy.
 * @param string $inner     Serialized inner blocks.
 * @param string $kotwica   Anchor (`kontakt`, `grafik`).
 * @param string $szerokosc wide|content.
 */
function sekcja( string $tlo, string $inner, string $kotwica = '', string $szerokosc = 'wide' ): string {
	return \pw_pattern_section(
		array(
			'tlo'       => $tlo,
			'kotwica'   => $kotwica,
			'szerokosc' => $szerokosc,
		),
		$inner
	);
}

/**
 * `pw/hero` (the only H1 of a page).
 *
 * @param array<string, mixed> $attrs Non-default attributes (`nadtytul`, `tytul`, `lead`, `media`…).
 */
function hero( array $attrs ): string {
	return blok( 'pw/hero', $attrs );
}

/**
 * `pw/cta-bar`.
 *
 * @param string               $tytul H2.
 * @param string               $tekst Sentence.
 * @param array<string, mixed> $attrs Other attributes (`umowPokaz`, `umowTekst`).
 */
function cta( string $tytul, string $tekst, array $attrs = array() ): string {
	return blok(
		'pw/cta-bar',
		array(
			'tytul' => $tytul,
			'tekst' => $tekst,
		) + $attrs
	);
}

/**
 * Sekcja with a Tekst ze zdjęciem: heading inside pw/text-media, then the content.
 *
 * @param array<string, mixed> $a     `tlo`, `kotwica`, `nadtytul`, `tytul`, `lead`, `media`
 *                                    (prawo|lewo|brak), `proporcja` (4:3|1:1).
 * @param string               $tresc Serialized blocks after the heading.
 */
function tekst_zdjecie( array $a, string $tresc ): string {
	$attrs = array();
	if ( 'prawo' !== ( $a['media'] ?? 'prawo' ) ) {
		$attrs['media'] = (string) $a['media'];
	}
	if ( '1:1' === ( $a['proporcja'] ?? '' ) ) {
		$attrs['proporcja'] = '1:1';
	}
	$heading = naglowek( (string) ( $a['tytul'] ?? '' ), (string) ( $a['nadtytul'] ?? '' ), (string) ( $a['lead'] ?? '' ) );
	return sekcja( (string) ( $a['tlo'] ?? 'base' ), blok( 'pw/text-media', $attrs, $heading . $tresc ), (string) ( $a['kotwica'] ?? '' ) );
}

/**
 * CheckList pair „Czego unikamy” / „Co robimy”.
 *
 * @param array<int, string> $nie   Items of the `check-no` list.
 * @param array<int, string> $tak   Items of the `check-yes` list.
 * @param string             $h_nie H3 of the first column.
 * @param string             $h_tak H3 of the second column.
 */
function checklista( array $nie, array $tak, string $h_nie = 'Czego unikamy', string $h_tak = 'Co robimy' ): string {
	return blok(
		'pw/checklist-pair',
		array(),
		\pw_pattern_h3( $h_nie ) . lista( $nie, 'check-no' ) . \pw_pattern_h3( $h_tak ) . lista( $tak, 'check-yes' )
	);
}

/**
 * `pw/faq`: question => answer (one paragraph or a list of paragraphs, inline HTML allowed).
 *
 * @param array<string, string|array<int, string>> $pytania Questions and answers.
 */
function faq( array $pytania ): string {
	$items = '';
	foreach ( $pytania as $pytanie => $odpowiedz ) {
		$items .= blok( 'pw/faq-item', array( 'pytanie' => (string) $pytanie ), akapity( ...(array) $odpowiedz ) );
	}
	return blok( 'pw/faq', array(), $items );
}

/**
 * `pw/tiles` of IconTiles: each `[ikona, tytul, tekst]` or an attribute array; the string
 * `zapisy` is the „Jak się zapisać?” tile with phone and e-mail actions.
 *
 * @param array<int, mixed> $kafelki Tiles.
 * @param string            $kolumny '3' or '4'.
 */
function kafelki_ikon( array $kafelki, string $kolumny = '3' ): string {
	$tiles = '';
	foreach ( $kafelki as $kafelek ) {
		if ( is_array( $kafelek ) && array_is_list( $kafelek ) ) {
			$kafelek = array(
				'ikona' => $kafelek[0],
				'tytul' => $kafelek[1],
				'tekst' => $kafelek[2],
			);
		}
		$tiles .= blok( 'pw/icon-tile', (array) $kafelek );
	}
	return blok( 'pw/tiles', '4' === $kolumny ? array( 'kolumny' => '4' ) : array(), $tiles );
}

/**
 * The „Jak się zapisać?” IconTile with phone and e-mail actions from Dane strony.
 *
 * @param string $tekst Text.
 * @return array<string, mixed> pw/icon-tile attributes.
 */
function kafelek_zapisy( string $tekst ): array {
	return array(
		'ikona' => 'phone',
		'tytul' => 'Jak się zapisać?',
		'tekst' => $tekst,
		'akcje' => array( array( 'typ' => 'telefon' ), array( 'typ' => 'email' ) ),
	);
}

/**
 * `pw/tiles` of PhotoTiles (no photo yet): each `[tytul, tekst]`.
 *
 * @param array<int, array{0: string, 1: string}> $kafelki Tiles.
 */
function kafelki_zdjec( array $kafelki ): string {
	$tiles = '';
	foreach ( $kafelki as list( $tytul, $tekst ) ) {
		$tiles .= blok(
			'pw/photo-tile',
			array(
				'tytul' => $tytul,
				'tekst' => $tekst,
			)
		);
	}
	return blok( 'pw/tiles', array(), $tiles );
}

/**
 * `pw/offer-cards`: a card per published Strona oferty, page by slug (stored as `stronaId`),
 * place line from its Lokalizacja or the area line (pw_pattern_offer_card_attrs()), texts from
 * the ticket over the defaults.
 *
 * @param array<string, array<string, mixed>> $karty Slug => attributes (`tytul`, `tekst`, `przyciskTekst`…).
 */
function karty_ofert( array $karty ): string {
	$cards = '';
	foreach ( $karty as $slug => $attrs ) {
		$base = \pw_pattern_offer_card_attrs( $slug );
		if ( null !== $base ) {
			$cards .= blok( 'pw/offer-card', $attrs + $base );
		}
	}
	return blok( 'pw/offer-cards', array(), $cards );
}

/**
 * Empty `core/gallery` (photos from the Zleceniodawca).
 */
function galeria(): string {
	return \pw_pattern_gallery();
}

/**
 * The synced pattern „Trener” (#90) with a local H2 (Pattern Override); '' without the pattern.
 *
 * @param string $h2 Heading of the Sekcja.
 */
function trener( string $h2 ): string {
	$id = \pw_pattern_trener_id();
	if ( null === $id ) {
		return '';
	}
	return blok(
		'core/block',
		array(
			'ref'     => $id,
			'content' => array( PW_PATTERN_TRENER_HEADING => array( 'content' => $h2 ) ),
		)
	);
}

/**
 * A Strona oferty: the Szablon oferty (#91) Sekcja by Sekcja, numbered 1–21 as in #31. For
 * every number `$tresc` gives the page's markup (a string, or a list for a repeated Sekcja such
 * as the Program), `false` to leave an optional Sekcja out; a number not given keeps the Szablon
 * markup (e.g. 13, the Trener pattern).
 *
 * @param array<int, string|array<int, string>|false> $tresc Markup per Sekcja number.
 * @return string Serialized blocks.
 */
function oferta( array $tresc ): string {
	$trener = \pw_pattern_trener_id();
	$sekcje = array_values(
		array_filter(
			parse_blocks( \pw_szablon_oferty( $trener ) ),
			static fn( array $block ): bool => null !== $block['blockName']
		)
	);
	if ( null === $trener ) {
		array_splice( $sekcje, 12, 0, array( null ) );
	}

	$out = array();
	foreach ( $sekcje as $i => $block ) {
		$sekcja = $tresc[ $i + 1 ] ?? null;
		if ( false === $sekcja ) {
			continue;
		}
		if ( null === $sekcja ) {
			$out[] = null === $block ? '' : serialize_block( $block );
			continue;
		}
		$out = array_merge( $out, (array) $sekcja );
	}
	return implode( "\n\n", array_filter( $out ) );
}
