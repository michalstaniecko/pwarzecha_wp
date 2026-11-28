<?php
/**
 * Film `pw/video` (#64, ADR 0008): view data of the YouTube facade.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Note under the facade: the click is the consent (ADR 0008).
 */
const PW_VIDEO_NOTE = 'Po kliknięciu film załaduje się z YouTube (Google), który może zapisać pliki cookie.';

/**
 * Address of the iframe that replaces the facade after the click.
 *
 * @param string $youtube_id Valid 11-character film ID.
 */
function pw_video_embed_url( string $youtube_id ): string {
	return 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $youtube_id ) . '?autoplay=1';
}

/**
 * View data of the facade; null when the film ID is missing or invalid (nothing on the front).
 *
 * @param array<string, mixed> $attributes Block attributes (`youtubeId`, `tytul`, `meta`, `miniaturaId`).
 * @return array{src: string, tytul: string, meta: string, label: string, iframeTitle: string, miniaturaId: int}|null
 */
function pw_video_facade( array $attributes ): ?array {
	$id = pw_youtube_id( (string) ( $attributes['youtubeId'] ?? '' ) );
	if ( '' === $id ) {
		return null;
	}
	$tytul = trim( (string) ( $attributes['tytul'] ?? '' ) );
	return array(
		'src'         => pw_video_embed_url( $id ),
		'tytul'       => $tytul,
		'meta'        => trim( (string) ( $attributes['meta'] ?? '' ) ),
		'label'       => '' !== $tytul ? 'Odtwórz film: ' . $tytul : 'Odtwórz film',
		'iframeTitle' => '' !== $tytul ? $tytul : 'Film YouTube',
		'miniaturaId' => max( 0, (int) ( $attributes['miniaturaId'] ?? 0 ) ),
	);
}
