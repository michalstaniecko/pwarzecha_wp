<?php
/**
 * REST `POST pw/v1/youtube-thumbnail` (#64, Q10): imports a film's YouTube thumbnail into the
 * media library for `pw/video`, so the front serves it from our server and never requests
 * i.ytimg.com (ADR 0008). One attachment per film (meta `_pw_youtube_id`).
 *
 * @package PW
 */

namespace PW\Editor;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

defined( 'ABSPATH' ) || exit;

/**
 * Thumbnail files tried in order (`maxresdefault` is missing for some films).
 */
const YOUTUBE_THUMBNAILS = array( 'maxresdefault.jpg', 'hqdefault.jpg' );

/**
 * Registers the route.
 */
function register_youtube_thumbnail_route(): void {
	register_rest_route(
		'pw/v1',
		'/youtube-thumbnail',
		array(
			'methods'             => 'POST',
			'callback'            => __NAMESPACE__ . '\youtube_thumbnail',
			'permission_callback' => static fn(): bool => current_user_can( 'upload_files' ),
			'args'                => array(
				'youtubeId' => array(
					'type'     => 'string',
					'required' => true,
					'pattern'  => '^[A-Za-z0-9_-]{11}$',
				),
				'tytul'     => array(
					'type'    => 'string',
					'default' => '',
				),
			),
		)
	);
}
add_action( 'rest_api_init', __NAMESPACE__ . '\register_youtube_thumbnail_route' );

/**
 * Returns `{ id, url }` of the film's thumbnail attachment, importing it on first use.
 *
 * @param WP_REST_Request $request Request with `youtubeId`, `tytul`.
 * @phpstan-param WP_REST_Request<array<string, mixed>> $request
 * @return WP_REST_Response|WP_Error
 */
function youtube_thumbnail( WP_REST_Request $request ) {
	$youtube_id = (string) $request->get_param( 'youtubeId' );
	$title      = sanitize_text_field( (string) $request->get_param( 'tytul' ) );

	$id = find_youtube_thumbnail( $youtube_id );
	if ( 0 === $id ) {
		$id = import_youtube_thumbnail( $youtube_id, $title );
	}
	if ( 0 === $id ) {
		return new WP_Error( 'pw_youtube_thumbnail', __( 'Nie udało się pobrać miniatury z YouTube.', 'pw-theme' ), array( 'status' => 502 ) );
	}

	return new WP_REST_Response(
		array(
			'id'  => $id,
			'url' => (string) wp_get_attachment_image_url( $id, 'pw-wide' ),
		)
	);
}

/**
 * Attachment already imported for the film, 0 when none.
 *
 * @param string $youtube_id Film ID.
 */
function find_youtube_thumbnail( string $youtube_id ): int {
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_pw_youtube_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- editor-only request, one lookup.
			'meta_value'     => $youtube_id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- as above.
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * Downloads the first available thumbnail into the media library.
 *
 * @param string $youtube_id Film ID.
 * @param string $title      Film title: attachment description and alt text.
 * @return int Attachment ID, 0 when YouTube had none.
 */
function import_youtube_thumbnail( string $youtube_id, string $title ): int {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	foreach ( YOUTUBE_THUMBNAILS as $file ) {
		$id = media_sideload_image(
			'https://i.ytimg.com/vi/' . $youtube_id . '/' . $file,
			0,
			'' !== $title ? $title : null,
			'id'
		);
		if ( is_int( $id ) ) {
			update_post_meta( $id, '_pw_youtube_id', $youtube_id );
			update_post_meta( $id, '_wp_attachment_image_alt', $title );
			return $id;
		}
	}
	return 0;
}
