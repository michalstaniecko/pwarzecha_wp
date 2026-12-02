<?php
/**
 * Szablon oferty (#91, ADR 0013, #31): the 21 Sekcje a new Strona oferty starts from, composed
 * from the Biblioteka Sekcji (pw_sekcja(), #89) and the synced pattern Trener (#90). The pattern
 * theme/patterns/szablon-oferty.php echoes it; the seed (#93) may start pages from it too.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/sekcje.php';

/**
 * Markup of the Szablon oferty: Sekcje 1–21 of #31 joined in order (see pw_szablon_oferty_sekcje()).
 *
 * @param int|null $trener_id ID of the synced pattern Trener (pw_pattern_trener_id()); null
 *                            leaves Sekcja 13 out.
 * @return string Serialized blocks.
 */
function pw_szablon_oferty( ?int $trener_id ): string {
	return implode( "\n\n", array_filter( pw_szablon_oferty_sekcje( $trener_id ) ) );
}

/**
 * Sekcje of the Szablon oferty keyed by their number in #31 (1–21) – the contract for callers
 * that replace single Sekcje (the seed, #93), independent of how the Szablon is put together.
 * Optional Sekcje (8, 16, 18, 19, 20) are in – the editor deletes what a page does not need;
 * Sekcja 5 (Program) is there once – the editor copies it. Every CtaBar has its own H2.
 *
 * @param int|null $trener_id ID of the synced pattern Trener; null gives Sekcja 13 as ''.
 * @return array<int, string> Sekcja number => serialized block.
 */
function pw_szablon_oferty_sekcje( ?int $trener_id ): array {
	$sekcje = array(
		// 1 Hero: photo background, CTA → #kontakt, phone, „Pierwszy trening…” line (defaults).
		1  => pw_sekcja( 'hero', array( 'nadtytul' => '[Nadtytuł]' ) ),
		// 2 Kontakt: the first pw/contact of the page gets id="kontakt".
		2  => pw_sekcja( 'kontakt' ),
		// 3 Film.
		3  => pw_sekcja( 'film' ),
		// 4 Opis oferty (intro): photo right.
		4  => pw_sekcja( 'tekst-zdjecie', array( 'tytul' => '[Opis oferty]' ) ),
		// 5 Program with the age badge (×1, the editor copies it).
		5  => pw_sekcja( 'program' ),
		// 6 CtaBar #1.
		6  => pw_sekcja(
			'cta-bar',
			array(
				'tytul' => 'Pierwszy trening jest bezpłatny',
				'tekst' => '[...]',
			)
		),
		// 7 Wartości (CheckList), 8 Teaser ceny (optional).
		7  => pw_sekcja( 'wartosci' ),
		8  => pw_sekcja( 'teaser-ceny' ),
		// 9 Jak wyglądają zajęcia, variant A (Tekst ze zdjęciem).
		9  => pw_sekcja( 'tekst-zdjecie', array( 'tytul' => 'Jak wyglądają zajęcia' ) ),
		// 10 Galeria, 11 Kafelki zalet (PhotoTile ×6).
		10 => pw_sekcja( 'galeria' ),
		11 => pw_sekcja( 'kafelki-zdjec' ),
		// 12 CtaBar #2.
		12 => pw_sekcja(
			'cta-bar',
			array(
				'tytul' => 'Zadzwoń i zapytaj o wolne miejsca',
				'tekst' => '[...]',
			)
		),
		// 13 Trener: the synced pattern with a local H2 (Pattern Override).
		13 => null === $trener_id ? '' : pw_pattern_trener_block( $trener_id, 'Poznaj trenera' ),
		// 14 Najważniejsze informacje (navy, IconTile ×9 with „Jak się zapisać?”).
		14 => pw_sekcja(
			'kafelki-ikon',
			array(
				'tlo'     => 'navy',
				'tytul'   => 'Najważniejsze informacje',
				'kafelki' => pw_sekcja_kafelki_informacje(),
			)
		),
		// 15 FAQ, 16 CtaBar #3 (optional).
		15 => pw_sekcja( 'faq' ),
		16 => pw_sekcja(
			'cta-bar',
			array(
				'tytul' => 'Masz pytania? Porozmawiajmy',
				'tekst' => '[...]',
			)
		),
		// 17 Opinie, 18 Grafik of one Lokalizacja, 19 Lokalizacja (one) – both optional.
		17 => pw_sekcja( 'opinie' ),
		18 => pw_sekcja( 'grafik', array( 'tryb' => 'jedna' ) ),
		19 => pw_sekcja( 'lokalizacje', array( 'tryb' => 'jedna' ) ),
		// 20 Zobacz też (OfferCard ×3, optional).
		20 => pw_sekcja(
			'karty-ofert',
			array(
				'tytul' => 'Zobacz też',
				'slugi' => array_slice( PW_OFFER_PAGE_SLUGS, 0, 3 ),
			)
		),
		// 21 CtaBar końcowy.
		21 => pw_sekcja(
			'cta-bar',
			array(
				'tytul' => 'Umów pierwszy trening',
				'tekst' => '[...]',
			)
		),
	);

	return $sekcje;
}
