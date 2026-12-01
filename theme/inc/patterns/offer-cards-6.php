<?php
/**
 * The 6 Strony oferty for the 404 and search templates (#88): patterns `pw/offer-cards-6`
 * (Karty ofert) and `pw/offer-links` (links of the empty search list). Pages are found by slug
 * (PW_OFFER_PAGE_SLUGS, pw_page_id_by_path()) each time the pattern is read, so the templates store
 * no page IDs; a slug without a published page gives no card and no link.
 *
 * The card content comes from the Biblioteka Sekcji partial (#89, inc/patterns/offer-cards.php).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/offer-cards.php';

/**
 * Attributes of the pw/offer-card per published Strona oferty, in menu order. Place line: the
 * Lokalizacja whose Strona oferty is this page → its address; none → the area line [ZL].
 *
 * @return array<int, array<string, mixed>> Block attributes.
 */
function pw_offer_cards_6_attrs(): array {
	return array_values( array_filter( array_map( 'pw_pattern_offer_card_attrs', PW_OFFER_PAGE_SLUGS ) ) );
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
