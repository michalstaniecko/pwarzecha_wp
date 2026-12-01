<?php
/**
 * Title: Grafik pełny
 * Slug: pw/sekcja-grafik
 * Categories: pw-sekcje
 * Keywords: grafik, plan zajęć, godziny, lokalizacje
 * Description: Grafik wszystkich Lokalizacji; kotwica #grafik.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'grafik' );
