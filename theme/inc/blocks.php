<?php
/**
 * Block registration from the wp-scripts manifest and the `pw` block category (#36, ADR 0013).
 *
 * @package PW
 */

namespace PW\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Registers every block built into build/blocks/ (manifest: build/blocks-manifest.php).
 */
function register(): void {
	register_collection( get_theme_file_path( 'build/blocks' ), get_theme_file_path( 'build/blocks-manifest.php' ) );
}
add_action( 'init', __NAMESPACE__ . '\register' );

/**
 * Registers the blocks of a wp-scripts manifest; nothing when the manifest is missing (theme
 * not built, `npm run build`).
 *
 * @param string $dir      Directory holding one sub-directory per block (manifest keys).
 * @param string $manifest Path of the manifest (`<?php return [ dir => block.json ];`).
 */
function register_collection( string $dir, string $manifest ): void {
	if ( ! file_exists( $manifest ) ) {
		return;
	}
	wp_register_block_types_from_metadata_collection( $dir, $manifest );
}

/**
 * Adds the "Samoobrona Przemek" category (slug `pw`) in front of the core ones.
 *
 * @param array<int, array<string, mixed>> $categories Registered block categories.
 * @return array<int, array<string, mixed>>
 */
function add_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'pw',
			'title' => __( 'Samoobrona Przemek', 'pw-theme' ),
			'icon'  => null,
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', __NAMESPACE__ . '\add_category' );

/**
 * Registers the shared script module `pw/facade` (build/facade/, source src/facade/index.js,
 * #64, ADR 0008). Blocks load it with `"viewScriptModule": "pw/facade"` in block.json, so it
 * is printed only on pages that render such a block. Nothing in an unbuilt theme.
 */
function register_facade_module(): void {
	$asset_file = get_theme_file_path( 'build/facade/index.asset.php' );
	if ( ! file_exists( $asset_file ) ) {
		return;
	}
	$asset = require $asset_file;
	wp_register_script_module(
		'pw/facade',
		get_theme_file_uri( 'build/facade/index.js' ),
		array(),
		(string) ( $asset['version'] ?? '' )
	);
}
add_action( 'init', __NAMESPACE__ . '\register_facade_module', 5 );
