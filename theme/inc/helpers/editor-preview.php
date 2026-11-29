<?php
/**
 * Editor preview detection: blocks rendered by the REST block renderer (`ServerSideRender`,
 * `supports.autoRegister`) show hints instead of nothing (pw/contact, pw/social, pw/breadcrumbs).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether blocks are being rendered for the editor's server-side preview (REST block renderer,
 * used by `supports.autoRegister`). Set around that endpoint's callback only, so other REST
 * responses (e.g. `content.rendered` of a post) render like the front end.
 *
 * @param bool|null $state New state; null reads it.
 */
function pw_in_editor_preview( ?bool $state = null ): bool {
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
function pw_editor_preview_track( $response, array $handler, WP_REST_Request $request ) {
	unset( $handler );
	$before = 'rest_request_before_callbacks' === current_filter();
	if ( str_starts_with( $request->get_route(), '/wp/v2/block-renderer/' ) ) {
		pw_in_editor_preview( $before );
	}
	return $response;
}
add_filter( 'rest_request_before_callbacks', 'pw_editor_preview_track', 10, 3 );
add_filter( 'rest_request_after_callbacks', 'pw_editor_preview_track', 10, 3 );
