<?php
/**
 * Pure helpers of the pw/contact block (#62), kept out of render.php (included on every render).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contact items of the block in display order: phone (accent), e-mail, Messenger. An item
 * without a usable value in Dane strony is left out (empty = hidden).
 *
 * @param array<string, string> $kontakt          pw_kontakt().
 * @param bool                  $pokaz_messenger  `pokazMessenger` attribute.
 * @return array<int, array{typ: string, ikona: string, etykieta: string, wartosc: string, href: string, wskazowka: string}>
 */
function pw_contact_items( array $kontakt, bool $pokaz_messenger ): array {
	$items   = array();
	$telefon = trim( (string) ( $kontakt['telefon'] ?? '' ) );
	$tel     = pw_tel_href( $telefon );
	if ( '' !== $tel ) {
		$items[] = array(
			'typ'       => 'phone',
			'ikona'     => 'phone',
			'etykieta'  => __( 'Telefon', 'pw-theme' ),
			'wartosc'   => $telefon,
			'href'      => $tel,
			'wskazowka' => trim( (string) ( $kontakt['godzinyTelefonu'] ?? '' ) ),
		);
	}

	$mailto = pw_mailto_href( (string) ( $kontakt['email'] ?? '' ) );
	if ( '' !== $mailto ) {
		$items[] = array(
			'typ'       => 'email',
			'ikona'     => 'mail',
			'etykieta'  => __( 'E-mail', 'pw-theme' ),
			'wartosc'   => substr( $mailto, strlen( 'mailto:' ) ),
			'href'      => $mailto,
			'wskazowka' => '',
		);
	}

	$messenger = trim( (string) ( $kontakt['messenger'] ?? '' ) );
	if ( $pokaz_messenger && preg_match( '#^https://(m\.me|www\.messenger\.com)/[^/\s]#', $messenger ) ) {
		$items[] = array(
			'typ'       => 'messenger',
			'ikona'     => 'message-circle',
			'etykieta'  => __( 'Messenger', 'pw-theme' ),
			'wartosc'   => untrailingslashit( substr( $messenger, strlen( 'https://' ) ) ),
			'href'      => $messenger,
			'wskazowka' => '',
		);
	}
	return $items;
}

/**
 * Claims the `#kontakt` anchor: true only for the first caller since the last reset, so only
 * the first pw/contact on a page gets `id="kontakt"` (no duplicate ids). Reset on `wp`.
 *
 * @param bool $reset Release the anchor instead of claiming it.
 */
function pw_contact_anchor_claim( bool $reset = false ): bool {
	static $claimed = false;
	if ( $reset ) {
		$claimed = false;
		return false;
	}
	if ( $claimed ) {
		return false;
	}
	$claimed = true;
	return true;
}

/**
 * Releases the `#kontakt` anchor (start of every front-end request; tests).
 */
function pw_contact_anchor_reset(): void {
	pw_contact_anchor_claim( true );
}
add_action( 'wp', 'pw_contact_anchor_reset' );

/**
 * Whether blocks are being rendered for the editor's server-side preview (REST block renderer,
 * used by `supports.autoRegister`). Set around that endpoint's callback only, so other REST
 * responses (e.g. `content.rendered` of a post) render like the front end.
 *
 * @param bool|null $state New state; null reads it.
 */
function pw_contact_in_preview( ?bool $state = null ): bool {
	static $in_preview = false;
	if ( null !== $state ) {
		$in_preview = $state;
	}
	return $in_preview;
}

/**
 * `rest_request_before_callbacks` / `rest_request_after_callbacks`: marks the block renderer request.
 *
 * @param mixed           $response Response (passed through).
 * @param array<mixed>    $handler  Route handler.
 * @param WP_REST_Request $request  Request.
 * @return mixed
 */
function pw_contact_track_preview( $response, array $handler, WP_REST_Request $request ) {
	unset( $handler );
	$before = 'rest_request_before_callbacks' === current_filter();
	if ( str_starts_with( $request->get_route(), '/wp/v2/block-renderer/' ) ) {
		pw_contact_in_preview( $before );
	}
	return $response;
}
add_filter( 'rest_request_before_callbacks', 'pw_contact_track_preview', 10, 3 );
add_filter( 'rest_request_after_callbacks', 'pw_contact_track_preview', 10, 3 );
