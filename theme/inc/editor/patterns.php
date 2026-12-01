<?php
/**
 * Inserter categories of the theme's patterns: „Sekcje” – the Biblioteka Sekcji (#34, #89) – and
 * „Szablony stron” – whole-page starters such as the Szablon oferty (#91). Registered
 * patterns live in theme/patterns/ (each file with a `Slug:` header – WordPress scans that
 * directory recursively); reusable Slug-less markup lives in theme/inc/patterns/.
 *
 * @package PW
 */

namespace PW\Editor;

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function (): void {
		register_block_pattern_category( 'pw-sekcje', array( 'label' => __( 'Sekcje', 'pw-theme' ) ) );
		register_block_pattern_category( 'pw-szablony', array( 'label' => __( 'Szablony stron', 'pw-theme' ) ) );
	}
);
