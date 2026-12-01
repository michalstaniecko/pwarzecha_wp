<?php
/**
 * The 6 Strony oferty for the 404 and search templates (#88): patterns `pw/offer-cards-6`
 * (Karty ofert) and `pw/offer-links` (links of the empty search list). Pages are found by slug
 * (PW_OFFER_PAGE_SLUGS, pw_page_id_by_path()) each time the pattern is read, so the templates store
 * no page IDs; a slug without a published page gives no card and no link.
 *
 * Self-contained on purpose: the Biblioteka Sekcji (#89) builds the same cards for its patterns;
 * once both are merged, pw_offer_cards_6_markup() can delegate to that shared partial.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Card content per Strona oferty, in the order of PW_OFFER_PAGE_SLUGS (#17, #30,
 * decyzje-ds-i-layoutow §3 Strona główna; by position, so a renamed slug [ZL] needs no change
 * here): H3 = menu label, nadtytuł = offer group, group trainings get the „Pierwszy trening
 * gratis” badge. Texts are placeholders for the Zleceniodawca.
 */
const PW_OFFER_CARDS_6 = array(
	array(
		'tytul'     => 'Chorzów',
		'nadtytul'  => 'Treningi grupowe',
		'plakietka' => 'Pierwszy trening gratis',
	),
	array(
		'tytul'     => 'Katowice',
		'nadtytul'  => 'Treningi grupowe',
		'plakietka' => 'Pierwszy trening gratis',
	),
	array(
		'tytul'    => 'Treningi 1:1 dla dorosłych',
		'nadtytul' => 'Treningi indywidualne',
	),
	array(
		'tytul'    => 'Treningi 1:1 dla dzieci',
		'nadtytul' => 'Treningi indywidualne',
	),
	array(
		'tytul'    => 'Przedszkola',
		'nadtytul' => 'Dla firm i instytucji',
	),
	array(
		'tytul'    => 'Szkoły i instytucje',
		'nadtytul' => 'Dla firm i instytucji',
	),
);

/**
 * Attributes of the pw/offer-card per published Strona oferty, in menu order. Place line: the
 * Lokalizacja whose Strona oferty is this page → its address; none → the area line [ZL].
 *
 * @return array<int, array<string, mixed>> Block attributes.
 */
function pw_offer_cards_6_attrs(): array {
	$cards = array();
	foreach ( PW_OFFER_PAGE_SLUGS as $i => $slug ) {
		$page_id = pw_page_id_by_path( $slug );
		if ( 0 === $page_id ) {
			continue;
		}
		$attrs = PW_OFFER_CARDS_6[ $i ] + array(
			'tekst'       => '[...]',
			'stronaId'    => $page_id,
			'miejsce'     => 'obszar',
			'obszarTekst' => 'Chorzów, Katowice i okolice',
		);
		$url   = pw_page_url( $page_id );
		foreach ( pw_lokalizacje() as $lokalizacja ) {
			if ( '' !== $url && ( $lokalizacja['stronaOfertyUrl'] ?? '' ) === $url ) {
				unset( $attrs['obszarTekst'] );
				$attrs['miejsce']       = 'lokalizacja';
				$attrs['lokalizacjaId'] = (int) $lokalizacja['id'];
				break;
			}
		}
		$cards[] = $attrs;
	}
	return $cards;
}

/**
 * `pw/offer-cards` with a card per published Strona oferty; '' when there is none.
 */
function pw_offer_cards_6_markup(): string {
	$cards = '';
	foreach ( pw_offer_cards_6_attrs() as $attrs ) {
		$cards .= get_comment_delimited_block_content( 'pw/offer-card', $attrs, '' );
	}
	return '' === $cards ? '' : get_comment_delimited_block_content( 'pw/offer-cards', array(), $cards );
}

/**
 * `core/list` (`sp-empty__links`) of links to the published Strony oferty, labelled like the
 * cards; '' when there is none.
 */
function pw_offer_links_markup(): string {
	$items = '';
	foreach ( pw_offer_cards_6_attrs() as $attrs ) {
		$link   = '<li><a href="' . esc_url( pw_page_url( $attrs['stronaId'] ) ) . '">' . esc_html( $attrs['tytul'] ) . '</a></li>';
		$items .= get_comment_delimited_block_content( 'core/list-item', array(), $link );
	}
	if ( '' === $items ) {
		return '';
	}
	return get_comment_delimited_block_content(
		'core/list',
		array( 'className' => 'sp-empty__links' ),
		'<ul class="wp-block-list sp-empty__links">' . $items . '</ul>'
	);
}
