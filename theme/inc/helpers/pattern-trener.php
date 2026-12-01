<?php
/**
 * Synced pattern „Trener” (#90, ADR 0013): one bio of the Trener for the whole site (home page,
 * Strony oferty), a `wp_block` with the slug `trener`. A theme file cannot ship a synced pattern,
 * so migration 0002-wzorzec-trener and the seed part `trener` create it with
 * pw_ensure_pattern_trener(). The H2 is a Pattern Override, so every page sets its own heading.
 *
 * Loaded on every request (not only under WP-CLI): the migration runs on `after_switch_theme` and
 * `admin_init`, and the Sekcja pattern `pw/sekcja-trener` is registered only when the
 * `wp_block` exists (a file in theme/patterns/ would always register).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

const PW_PATTERN_TRENER_SLUG = 'trener';

/**
 * Name of the overridable H2 (`metadata.name`): the key of `core/block` `content` overrides.
 */
const PW_PATTERN_TRENER_HEADING = 'Nagłówek Sekcji';

/**
 * Creates the synced pattern „Trener” when missing, restores it from the trash, and never
 * overwrites its content (the Zleceniodawca may have edited it). The only update: an empty
 * `linkStronaId` of the „Więcej o trenerze” link gets the `/trener/` page once it exists
 * (the pattern is created before the pages; the seed part `strony` calls this again).
 *
 * @return int ID of the `wp_block`.
 * @throws RuntimeException When the post cannot be saved.
 */
function pw_ensure_pattern_trener(): int {
	$id = pw_pattern_trener_find();

	if ( 0 === $id ) {
		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'wp_block',
					'post_name'    => PW_PATTERN_TRENER_SLUG,
					'post_title'   => 'Trener',
					'post_status'  => 'publish',
					'post_content' => pw_pattern_trener_content( pw_page_id_by_path( PW_PATTERN_TRENER_SLUG ) ),
				)
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( esc_html( 'wp_block trener: ' . $id->get_error_message() ) );
		}
		return $id;
	}

	if ( 'trash' === get_post_status( $id ) ) {
		wp_untrash_post( $id );
		wp_update_post(
			array(
				'ID'          => $id,
				'post_status' => 'publish',
				'post_name'   => PW_PATTERN_TRENER_SLUG,
			)
		);
	}

	pw_pattern_trener_fill_link( $id );
	return $id;
}

/**
 * ID of the published synced pattern „Trener”, null when there is none (missing, trashed).
 * Cached for the request; the cached ID is re-checked, so a deleted pattern is never returned.
 */
function pw_pattern_trener_id(): ?int {
	static $cached = 0;

	$post = $cached > 0 ? get_post( $cached ) : null;
	if ( ! $post instanceof WP_Post || 'wp_block' !== $post->post_type || 'publish' !== $post->post_status || PW_PATTERN_TRENER_SLUG !== $post->post_name ) {
		$cached = pw_pattern_trener_find( 'publish' );
	}
	return $cached > 0 ? $cached : null;
}

/**
 * Registers the Sekcja pattern `pw/sekcja-trener` (category „Sekcje”) inserting the synced
 * pattern, only when it exists – otherwise nothing.
 */
function pw_register_pattern_trener(): void {
	$id = pw_pattern_trener_id();
	if ( null === $id ) {
		return;
	}
	register_block_pattern(
		'pw/sekcja-trener',
		array(
			'title'      => __( 'Trener', 'pw-theme' ),
			'categories' => array( 'pw-sekcje' ),
			'content'    => pw_pattern_trener_block( $id ),
		)
	);
}
add_action( 'init', 'pw_register_pattern_trener' );

/**
 * The synced pattern „Trener” in page content: `core/block` with its `ref` and, when given, a
 * local H2 (Pattern Override of PW_PATTERN_TRENER_HEADING). The one builder of this reference –
 * the Sekcja pattern, the Szablon oferty (#91) and the seed (#93) all use it.
 *
 * @param int    $id ID of the `wp_block` (pw_pattern_trener_id()).
 * @param string $h2 Local heading; '' keeps the pattern's own.
 * @return string Serialized block.
 */
function pw_pattern_trener_block( int $id, string $h2 = '' ): string {
	pw_pattern_trener_require_markup();
	$attrs = array( 'ref' => $id );
	if ( '' !== $h2 ) {
		$attrs['content'] = array( PW_PATTERN_TRENER_HEADING => array( 'content' => $h2 ) );
	}
	return pw_pattern_block( 'core/block', $attrs );
}

/**
 * Loads the block serializers (theme/inc/patterns/markup.php, not loaded on every request).
 */
function pw_pattern_trener_require_markup(): void {
	require_once get_theme_file_path( 'inc/patterns/markup.php' );
}

/**
 * ID of the `wp_block` with the slug `trener`, 0 when missing.
 *
 * @param string $status `any` (also trashed) or one status.
 */
function pw_pattern_trener_find( string $status = 'any' ): int {
	$query = array(
		'post_type'        => 'wp_block',
		'post_status'      => 'any' === $status ? array( 'publish', 'draft', 'pending', 'private', 'future' ) : $status,
		'posts_per_page'   => 1,
		'orderby'          => 'ID',
		'order'            => 'ASC',
		'fields'           => 'ids',
		'suppress_filters' => true,
	);

	$ids = get_posts( $query + array( 'name' => PW_PATTERN_TRENER_SLUG ) );
	if ( array() === $ids && 'any' === $status ) {
		// wp_trash_post() renames the slug to `trener__trashed`.
		$query['post_status'] = 'trash';
		$ids                  = get_posts( $query + array( 'name' => PW_PATTERN_TRENER_SLUG . '__trashed' ) );
	}
	return (int) ( $ids[0] ?? 0 );
}

/**
 * Starting content: Sekcja (tło base) → Tekst ze zdjęciem (photo right, 1:1, link „Więcej
 * o trenerze”) → overridable H2 + bio placeholders `[...]`.
 *
 * @param int $link_page_id ID of the `/trener/` page, 0 = no link target yet.
 */
function pw_pattern_trener_content( int $link_page_id ): string {
	pw_pattern_trener_require_markup();

	$text_media = array(
		'media'     => 'prawo',
		'proporcja' => '1:1',
		'linkTekst' => 'Więcej o trenerze',
	);
	if ( $link_page_id > 0 ) {
		$text_media['linkStronaId'] = $link_page_id;
	}

	$heading = pw_pattern_block(
		'core/heading',
		array(
			'metadata' => array(
				'name'     => PW_PATTERN_TRENER_HEADING,
				'bindings' => array( '__default' => array( 'source' => 'core/pattern-overrides' ) ),
			),
		),
		'<h2 class="wp-block-heading">Trener</h2>'
	);
	$bio     = pw_pattern_paragraph( '[...]' ) . pw_pattern_paragraph( '[...]' );

	return pw_pattern_block(
		'pw/section',
		array( 'tlo' => 'base' ),
		pw_pattern_block( 'pw/text-media', $text_media, $heading . $bio )
	);
}

/**
 * Sets an empty `linkStronaId` of the pw/text-media blocks in the pattern to the `/trener/`
 * page, when that page exists. Any other content and a chosen link stay untouched.
 *
 * @param int $id Pattern ID.
 */
function pw_pattern_trener_fill_link( int $id ): void {
	$page_id = pw_page_id_by_path( PW_PATTERN_TRENER_SLUG );
	if ( 0 === $page_id ) {
		return;
	}

	$changed = false;
	$fill    = static function ( array $blocks ) use ( &$fill, &$changed, $page_id ): array {
		foreach ( $blocks as $i => $block ) {
			if ( 'pw/text-media' === $block['blockName'] && 0 === (int) ( $block['attrs']['linkStronaId'] ?? 0 ) ) {
				$blocks[ $i ]['attrs']['linkStronaId'] = $page_id;
				$changed                               = true;
			}
			$blocks[ $i ]['innerBlocks'] = $fill( $block['innerBlocks'] );
		}
		return $blocks;
	};

	$blocks = $fill( parse_blocks( (string) get_post_field( 'post_content', $id, 'raw' ) ) );
	if ( $changed ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $id,
					'post_content' => serialize_blocks( $blocks ),
				)
			)
		);
	}
}
