<?php
/**
 * Biblioteka Sekcji (#34, #89): the inserter category of the theme's Sekcje. Registered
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
	}
);
