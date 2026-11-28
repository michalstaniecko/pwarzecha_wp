<?php
/**
 * Galeria (#65): native core/gallery with the theme look (DS bundle B:692–695), no own block
 * (#29). The render gets `.sp-gallery`; frame, columns and gap come from CSS
 * (theme/src/styles/blocks/gallery.css, loaded only with a gallery), independent of what the
 * editor saved.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds the DS class to a rendered core/gallery and `loading="lazy"` to images without a
 * loading attribute. The core structure stays unchanged.
 *
 * @param string $html Rendered gallery.
 */
function pw_gallery_markup( string $html ): string {
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag() ) {
		return $html;
	}
	$tags->add_class( 'sp-gallery' );
	while ( $tags->next_tag( array( 'tag_name' => 'img' ) ) ) {
		if ( null === $tags->get_attribute( 'loading' ) ) {
			$tags->set_attribute( 'loading', 'lazy' );
		}
	}
	return $tags->get_updated_html();
}

/**
 * Drops a lightbox saved in a core/image block of a gallery (`render_block_data`): theme.json
 * turns it off globally, but core still honours `lightbox.enabled` stored in the block attributes.
 * Standalone images are left alone.
 *
 * @param array<string, mixed> $parsed_block Parsed block.
 * @param array<string, mixed> $source_block Parsed block before filtering (unused).
 * @param WP_Block|null        $parent_block Parent block.
 * @return array<string, mixed>
 */
function pw_image_without_lightbox( array $parsed_block, array $source_block = array(), ?WP_Block $parent_block = null ): array {
	unset( $source_block );
	if ( 'core/image' === ( $parsed_block['blockName'] ?? null ) && isset( $parsed_block['attrs']['lightbox'] )
		&& null !== $parent_block && 'core/gallery' === $parent_block->name ) {
		unset( $parsed_block['attrs']['lightbox'] );
	}
	return $parsed_block;
}

/**
 * Narrows core/gallery metadata (`block_type_metadata`): no gap, spacing, border or colour
 * controls (they break the DS grid), only the wide alignment of a Sekcja, photos not linked by
 * default, and a consent note in the description. The same is mirrored in the editor
 * (theme/src/editor/block-settings.js), where core registers from its bundled block.json.
 *
 * @param array<string, mixed> $metadata Block metadata.
 * @return array<string, mixed>
 */
function pw_gallery_metadata( array $metadata ): array {
	if ( 'core/gallery' !== ( $metadata['name'] ?? null ) ) {
		return $metadata;
	}
	$supports = (array) ( $metadata['supports'] ?? array() );
	unset( $supports['spacing'], $supports['__experimentalBorder'], $supports['color'] );
	$supports['align']    = array( 'wide' );
	$metadata['supports'] = $supports;

	$metadata['attributes']['linkTo']['default'] = 'none';
	$metadata['description']                     = pw_gallery_description();
	return $metadata;
}

/**
 * Description of core/gallery in the inserter and the block inspector.
 */
function pw_gallery_description(): string {
	return __( 'Siatka zdjęć 4:3 (3 kolumny, na telefonie 2). Zdjęcia dzieci tylko za zgodą rodziców. Każde zdjęcie potrzebuje tekstu alternatywnego.', 'pw-theme' );
}

add_filter( 'block_type_metadata', 'pw_gallery_metadata' );
add_filter( 'render_block_core/gallery', 'pw_gallery_markup' );
add_filter( 'render_block_data', 'pw_image_without_lightbox', 10, 3 );

/**
 * Gallery stylesheet (build/styles/blocks/gallery.css) only where a core/gallery renders.
 */
function pw_gallery_enqueue_style(): void {
	$file = get_theme_file_path( 'build/styles/blocks/gallery.css' );
	if ( ! file_exists( $file ) ) {
		return; // Theme not built (`npm run build`).
	}
	wp_enqueue_block_style(
		'core/gallery',
		array(
			'handle' => 'pw-gallery',
			'src'    => get_theme_file_uri( 'build/styles/blocks/gallery.css' ),
			'path'   => $file,
			'deps'   => array( 'pw-styles' ),
			'ver'    => (string) filemtime( $file ),
		)
	);
}
add_action( 'init', 'pw_gallery_enqueue_style' );
