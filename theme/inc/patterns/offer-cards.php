<?php
/**
 * Karty ofert for patterns (#89; reused by #88 `pw/offer-cards-6` and #91 „Zobacz też”): one
 * pw/offer-card per Strona oferty found by slug (pw_page_id_by_path(), PW_OFFER_PAGE_SLUGS), so
 * the cards store page IDs and survive a slug change. A slug without a published page gives no
 * card.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/markup.php';

/**
 * Card content per Strona oferty slug (#17, #30): H3 = menu label, nadtytuł = offer group,
 * group trainings get the „Pierwszy trening gratis” badge and the address of their Lokalizacja,
 * 1:1 and B2B an area line [ZL]. Texts are placeholders for the Zleceniodawca.
 */
const PW_PATTERN_OFFER_CARDS = array(
	'samoobrona-dla-dzieci-i-mlodziezy-chorzow'  => array(
		'tytul'     => 'Chorzów',
		'nadtytul'  => 'Treningi grupowe',
		'plakietka' => 'Pierwszy trening gratis',
	),
	'samoobrona-dla-dzieci-i-mlodziezy-katowice' => array(
		'tytul'     => 'Katowice',
		'nadtytul'  => 'Treningi grupowe',
		'plakietka' => 'Pierwszy trening gratis',
	),
	'treningi-indywidualne-dla-doroslych'        => array(
		'tytul'    => 'Treningi 1:1 dla dorosłych',
		'nadtytul' => 'Treningi indywidualne',
	),
	'treningi-indywidualne-dla-dzieci'           => array(
		'tytul'    => 'Treningi 1:1 dla dzieci',
		'nadtytul' => 'Treningi indywidualne',
	),
	'zajecia-w-przedszkolach'                    => array(
		'tytul'    => 'Przedszkola',
		'nadtytul' => 'Dla firm i instytucji',
	),
	'zajecia-z-samoobrony-dla-dzieci'            => array(
		'tytul'    => 'Szkoły i instytucje',
		'nadtytul' => 'Dla firm i instytucji',
	),
);

/**
 * Area line of cards without an own Lokalizacja (decyzje-ds-i-layoutow §3) [ZL].
 */
const PW_PATTERN_OFFER_AREA = 'Chorzów, Katowice i okolice';

/**
 * Attributes of the pw/offer-card for one Strona oferty, null when the page is not published.
 * Place line: the Lokalizacja pointing at this page (`stronaOfertyUrl`, set in the Lokalizacja
 * panel) → its address; none → the area line.
 *
 * @param string $slug Page path (one of PW_OFFER_PAGE_SLUGS or any other page).
 * @return array<string, mixed>|null Block attributes.
 */
function pw_pattern_offer_card_attrs( string $slug ): ?array {
	$page_id = pw_page_id_by_path( $slug );
	if ( 0 === $page_id ) {
		return null;
	}
	$card  = PW_PATTERN_OFFER_CARDS[ trim( $slug, '/' ) ] ?? array( 'tytul' => get_the_title( $page_id ) );
	$attrs = $card + array(
		'tekst'    => '[...]',
		'stronaId' => $page_id,
	);

	$url = pw_page_url( $page_id );
	foreach ( pw_lokalizacje() as $lokalizacja ) {
		if ( '' !== $url && $url === $lokalizacja['stronaOfertyUrl'] ) {
			return $attrs + array(
				'miejsce'       => 'lokalizacja',
				'lokalizacjaId' => (int) $lokalizacja['id'],
			);
		}
	}
	return $attrs + array(
		'miejsce'     => 'obszar',
		'obszarTekst' => PW_PATTERN_OFFER_AREA,
	);
}

/**
 * `pw/offer-cards` with a card per published page, in the order of `$slugs`.
 *
 * @param array<int, string> $slugs Page paths; default all 6 Strony oferty.
 */
function pw_pattern_offer_cards( array $slugs = PW_OFFER_PAGE_SLUGS ): string {
	$cards = '';
	foreach ( $slugs as $slug ) {
		$attrs = pw_pattern_offer_card_attrs( $slug );
		if ( null !== $attrs ) {
			$cards .= pw_pattern_block( 'pw/offer-card', $attrs );
		}
	}
	return pw_pattern_block( 'pw/offer-cards', array(), $cards );
}
