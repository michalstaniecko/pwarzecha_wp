<?php
/**
 * Hero (pw/hero, #57): texts by source and buttons from global data (pw_contact_target(), pw_kontakt()).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Button row of the Hero: primary CTA and the phone button (`sp-btn--phone`).
 *
 * The CTA target is pw_contact_target() for `ctaCel` `auto` (or empty), otherwise the URL typed by
 * the editor. The number always comes from Dane strony; no number = no phone button.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string Escaped `sp-btn-row`, '' without buttons.
 */
function pw_hero_buttons( array $attributes ): string {
	$buttons = '';
	$text    = trim( (string) ( $attributes['ctaTekst'] ?? '' ) );
	if ( false !== ( $attributes['ctaPokaz'] ?? true ) && '' !== $text ) {
		$target   = trim( (string) ( $attributes['ctaCel'] ?? 'auto' ) );
		$buttons .= pw_button(
			array(
				'text' => $text,
				'href' => '' === $target || 'auto' === $target ? pw_contact_target() : $target,
			)
		);
	}
	$telefon = trim( pw_kontakt_pole( 'telefon' ) );
	if ( false !== ( $attributes['telefonPokaz'] ?? true ) && '' !== pw_tel_href( $telefon ) ) {
		$buttons .= pw_button(
			array(
				'variant' => 'phone',
				'text'    => $telefon,
			)
		);
	}
	return '' === $buttons ? '' : '<div class="sp-btn-row">' . $buttons . '</div>';
}

/**
 * Inline tags allowed in the H1 (RichText bold/italic and a manual line break).
 */
const PW_HERO_TITLE_TAGS = array(
	'strong' => array(),
	'em'     => array(),
	'br'     => array(),
);

/**
 * H1 and lead of the Hero, escaped, by `zrodlo`:
 * - `wlasne` – the block's own texts;
 * - `strona-wpisow` – title and excerpt of the posts page (Aktualności list, `home.html`);
 *   own texts when no posts page is set, own lead when its excerpt is empty;
 * - `wyszukiwanie` – „Wyniki dla: {query}” (search template), own lead.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return array{tytul: string, lead: string} Escaped markup ('' = not rendered).
 */
function pw_hero_texts( array $attributes ): array {
	$tytul  = wp_kses( (string) ( $attributes['tytul'] ?? '' ), PW_HERO_TITLE_TAGS );
	$lead   = wp_kses_post( (string) ( $attributes['lead'] ?? '' ) );
	$zrodlo = (string) ( $attributes['zrodlo'] ?? 'wlasne' );

	if ( 'strona-wpisow' === $zrodlo ) {
		$page = get_post( (int) get_option( 'page_for_posts' ) );
		if ( $page && 'page' === $page->post_type ) {
			$tytul   = wp_kses( get_the_title( $page ), PW_HERO_TITLE_TAGS );
			$excerpt = trim( $page->post_excerpt );
			$lead    = '' === $excerpt ? $lead : esc_html( $excerpt );
		}
	} elseif ( 'wyszukiwanie' === $zrodlo ) {
		/* translators: %s: search query. */
		$tytul = esc_html( sprintf( __( 'Wyniki dla: %s', 'pw-theme' ), get_search_query( false ) ) );
	}

	return array(
		'tytul' => trim( $tytul ),
		'lead'  => trim( $lead ),
	);
}
