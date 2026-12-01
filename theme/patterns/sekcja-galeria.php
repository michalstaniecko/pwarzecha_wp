<?php
/**
 * Title: Galeria
 * Slug: pw/sekcja-galeria
 * Categories: pw-sekcje
 * Keywords: galeria, zdjęcia
 * Description: Siatka zdjęć 4:3 z H2.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'galeria' );
